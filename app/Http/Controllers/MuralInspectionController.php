<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MuralInspectionController extends Controller
{
    private const SITE_TYPES = ['Park', 'School', 'Public Market', 'Community Center'];
    private const CONDITIONS = ['Good', 'Faded', 'Peeling', 'Damaged'];

    public function index(Request $request)
    {
        $query = MuralInspection::query();
        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('mural_code', 'like', "%{$search}%")
                    ->orWhere('mural_name', 'like', "%{$search}%");
            });
        }

        $inspections = $query->latest('inspection_date')->latest('id')->paginate(10)->withQueryString();
        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        return view('inspections.create', [
            'siteTypes' => self::SITE_TYPES,
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateInspection($request);
        $data['user_id'] = $request->user()->id;
        $data['mural_code'] = strtoupper(trim($data['mural_code']));

        // Calculate this server-side so clients cannot alter the follow-up priority.
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'],
            (int) $data['affected_area_percent']
        );

        MuralInspection::create($data);
        return redirect()->route('inspections.index')->with('success', 'Inspection record added successfully.');
    }

    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', [
            'inspection' => $inspection,
            'siteTypes' => self::SITE_TYPES,
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function update(Request $request, MuralInspection $inspection)
    {
        $data = $this->validateInspection($request, $inspection);
        $data['mural_code'] = strtoupper(trim($data['mural_code']));
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'],
            (int) $data['affected_area_percent']
        );

        $inspection->update($data);
        return redirect()->route('inspections.show', $inspection)->with('success', 'Inspection record updated successfully.');
    }

    public function destroy(MuralInspection $inspection)
    {
        $inspection->delete();
        return redirect()->route('inspections.index')->with('success', 'Inspection record deleted successfully.');
    }

    private function validateInspection(Request $request, ?MuralInspection $inspection = null): array
    {
        $muralCode = $request->input('mural_code');
        return $request->validate([
            'mural_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mural_inspections', 'mural_code')
                    ->where(fn ($query) => $query->where('inspection_date', $request->input('inspection_date')))
                    ->ignore($inspection?->id),
            ],
            'mural_name' => ['required', 'string', 'max:120'],
            'site_type' => ['required', Rule::in(self::SITE_TYPES)],
            'inspection_date' => ['required', 'date', 'before_or_equal:today'],
            'condition' => ['required', Rule::in(self::CONDITIONS)],
            'affected_area_percent' => ['required', 'integer', 'between:0,100'],
            'inspection_notes' => ['required', 'string', 'max:5000'],
        ]);
    }
}
