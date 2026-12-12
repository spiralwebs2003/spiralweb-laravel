<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);
        $inspections = $query->latest('inspection_date')->latest('id')->get();

        $muralCodes = MuralInspection::query()->distinct()->orderBy('mural_code')->pluck('mural_code');
        $siteTypes = ['Park', 'School', 'Public Market', 'Community Center'];
        $priorities = ['Routine', 'Scheduled', 'Urgent'];

        return view('reports.index', compact('inspections', 'muralCodes', 'siteTypes', 'priorities'));
    }

    public function exportPdf(Request $request)
    {
        $inspections = $this->filteredQuery($request)->latest('inspection_date')->latest('id')->get();
        $pdf = Pdf::loadView('reports.pdf', ['inspections' => $inspections])
            ->setPaper('a4', 'landscape');

        return $pdf->download('mural-inspection-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        $inspections = $this->filteredQuery($request)->latest('inspection_date')->latest('id')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Inspection Report');
        $headers = ['Mural Code', 'Mural Name', 'Site Type', 'Inspection Date', 'Condition', 'Affected Area (%)', 'Follow-up Priority'];
        $sheet->fromArray([$headers], null, 'A1');

        $row = 2;
        foreach ($inspections as $inspection) {
            $sheet->fromArray([[
                $inspection->mural_code,
                $inspection->mural_name,
                $inspection->site_type,
                $inspection->inspection_date->format('Y-m-d'),
                $inspection->condition,
                $inspection->affected_area_percent,
                $inspection->follow_up_priority,
            ]], null, 'A' . $row++);
        }

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, 'mural-inspection-report.xlsx')->deleteFileAfterSend(true);
    }

    private function filteredQuery(Request $request)
    {
        // One shared filter pipeline keeps the screen and both exports in sync.
        $query = MuralInspection::query();

        if ($request->filled('site_type')) {
            $query->where('site_type', $request->string('site_type')->toString());
        }
        if ($request->filled('priority')) {
            $query->where('follow_up_priority', $request->string('priority')->toString());
        }
        if ($request->filled('mural_code')) {
            $query->where('mural_code', $request->string('mural_code')->toString());
        }

        return $query;
    }
}
