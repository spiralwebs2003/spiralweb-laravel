<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);
        $topics = $query->latest('record_date')->latest('id')->get();

        $topicCodes = Topic::query()->distinct()->orderBy('topic_code')->pluck('topic_code');
        $categories = ['Category A', 'Category B', 'Category C', 'Category D'];
        $priorities = ['Routine', 'Scheduled', 'Urgent'];

        return view('reports.index', compact('topics', 'topicCodes', 'categories', 'priorities'));
    }

    public function exportPdf(Request $request)
    {
        $topics = $this->filteredQuery($request)->latest('record_date')->latest('id')->get();
        $pdf = Pdf::loadView('reports.pdf', ['topics' => $topics])
            ->setPaper('a4', 'landscape');

        return $pdf->download('topic-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        $topics = $this->filteredQuery($request)->latest('record_date')->latest('id')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Topic Report');
        $headers = ['Topic Code', 'Topic Name', 'Category', 'Record Date', 'Condition', 'Affected (%)', 'Follow-up Priority'];
        $sheet->fromArray([$headers], null, 'A1');

        $row = 2;
        foreach ($topics as $topic) {
            $sheet->fromArray([[
                $topic->topic_code,
                $topic->topic_name,
                $topic->category,
                $topic->record_date->format('Y-m-d'),
                $topic->condition,
                $topic->affected_percent,
                $topic->follow_up_priority,
            ]], null, 'A' . $row++);
        }

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, 'topic-report.xlsx')->deleteFileAfterSend(true);
    }

    private function filteredQuery(Request $request)
    {
        // One shared filter pipeline keeps the screen and both exports in sync.
        $query = Topic::query();

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }
        if ($request->filled('priority')) {
            $query->where('follow_up_priority', $request->string('priority')->toString());
        }
        if ($request->filled('topic_code')) {
            $query->where('topic_code', $request->string('topic_code')->toString());
        }

        return $query;
    }
}
