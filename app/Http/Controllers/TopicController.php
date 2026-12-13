<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TopicController extends Controller
{
    // CUSTOMIZATION 2: Change these values to your domain categories and conditions.
    private const CATEGORIES = ['Category A', 'Category B', 'Category C', 'Category D'];
    private const CONDITIONS = ['Good', 'Faded', 'Peeling', 'Damaged'];

    public function index(Request $request)
    {
        $query = Topic::query();
        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('topic_code', 'like', "%{$search}%")
                    ->orWhere('topic_name', 'like', "%{$search}%");
            });
        }

        $topics = $query->latest('record_date')->latest('id')->paginate(10)->withQueryString();
        return view('topics.index', compact('topics'));
    }

    public function create()
    {
        return view('topics.create', [
            'categories' => self::CATEGORIES,
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateTopic($request);
        $data['user_id'] = $request->user()->id;
        $data['topic_code'] = strtoupper(trim($data['topic_code']));

        // Calculate this server-side so clients cannot alter the follow-up priority.
        $data['follow_up_priority'] = Topic::calculatePriority(
            $data['condition'],
            (int) $data['affected_percent']
        );

        Topic::create($data);
        return redirect()->route('topics.index')->with('success', 'Topic record added successfully.');
    }

    public function show(Topic $topic)
    {
        return view('topics.show', compact('topic'));
    }

    public function edit(Topic $topic)
    {
        return view('topics.edit', [
            'topic' => $topic,
            'categories' => self::CATEGORIES,
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function update(Request $request, Topic $topic)
    {
        $data = $this->validateTopic($request, $topic);
        $data['topic_code'] = strtoupper(trim($data['topic_code']));
        $data['follow_up_priority'] = Topic::calculatePriority(
            $data['condition'],
            (int) $data['affected_percent']
        );

        $topic->update($data);
        return redirect()->route('topics.show', $topic)->with('success', 'Topic record updated successfully.');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();
        return redirect()->route('topics.index')->with('success', 'Topic record deleted successfully.');
    }

    private function validateTopic(Request $request, ?Topic $topic = null): array
    {
        return $request->validate([
            'topic_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('topics', 'topic_code')
                    ->where(fn ($query) => $query->where('record_date', $request->input('record_date')))
                    ->ignore($topic?->id),
            ],
            'topic_name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'record_date' => ['required', 'date', 'before_or_equal:today'],
            'condition' => ['required', Rule::in(self::CONDITIONS)],
            'affected_percent' => ['required', 'integer', 'between:0,100'],
            'record_notes' => ['required', 'string', 'max:5000'],
        ]);
    }
}
