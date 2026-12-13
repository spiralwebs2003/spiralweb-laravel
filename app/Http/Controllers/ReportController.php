<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Shared\Date as SpreadsheetDate;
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

    public function downloadImportTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Topic Import');
        $headers = ['Topic Code', 'Topic Name', 'Category', 'Record Date', 'Condition', 'Affected (%)', 'Record Notes'];
        $sheet->fromArray([$headers], null, 'A1');
        $sheet->fromArray([['TOP-001', 'Example Topic', 'Category A', '2026-11-02', 'Good', 0, 'Example import row']], null, 'A2');

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, 'topic-import-template.xlsx')->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        // CUSTOMIZATION 10: Update accepted file types or change the import column names.
        $request->validate([
            'import_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('import_file')->getRealPath());
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'import_file' => 'The import file could not be read. Use an Excel or CSV file.',
            ]);
        }

        if (count($rows) < 2) {
            throw ValidationException::withMessages([
                'import_file' => 'The import file must contain a header row and at least one record.',
            ]);
        }

        $headerMap = [];
        foreach ($rows[1] as $column => $heading) {
            $normalized = strtolower(trim((string) $heading));
            $normalized = str_replace(['_', '-'], ' ', $normalized);
            $headerMap[$column] = match ($normalized) {
                'topic code', 'topic_code', 'code' => 'topic_code',
                'topic name', 'topic_name', 'name' => 'topic_name',
                'category', 'site type' => 'category',
                'record date', 'record_date', 'inspection date', 'date' => 'record_date',
                'condition' => 'condition',
                'affected', 'affected percent', 'affected (%)', 'affected_area_percent', 'affected percent (%)' => 'affected_percent',
                'record notes', 'record_notes', 'inspection notes', 'notes' => 'record_notes',
                default => null,
            };
        }

        $requiredHeaders = ['topic_code', 'topic_name', 'category', 'record_date', 'condition', 'affected_percent', 'record_notes'];
        $missingHeaders = array_diff($requiredHeaders, array_filter($headerMap));
        if ($missingHeaders) {
            throw ValidationException::withMessages([
                'import_file' => 'Missing required columns: ' . implode(', ', $missingHeaders) . '.',
            ]);
        }

        $categories = ['Category A', 'Category B', 'Category C', 'Category D'];
        $conditions = ['Good', 'Faded', 'Peeling', 'Damaged'];
        $imported = 0;
        $errors = [];

        DB::transaction(function () use ($rows, $headerMap, $categories, $conditions, $request, &$imported, &$errors) {
            foreach (array_slice($rows, 1) as $rowNumber => $row) {
                $data = [];
                foreach ($headerMap as $column => $field) {
                    if ($field) {
                        $data[$field] = trim((string) ($row[$column] ?? ''));
                    }
                }

                if (implode('', array_values($data)) === '') {
                    continue;
                }

                $line = $rowNumber + 2;
                $recordDate = $this->parseImportDate($data['record_date'] ?? '');
                $affectedPercent = filter_var($data['affected_percent'] ?? null, FILTER_VALIDATE_INT);

                if ($recordDate === null) {
                    $errors[] = "Row {$line}: invalid record date.";
                }
                if ($recordDate !== null && $recordDate > now()->toDateString()) {
                    $errors[] = "Row {$line}: record date cannot be in the future.";
                }
                if ($affectedPercent === false || $affectedPercent < 0 || $affectedPercent > 100) {
                    $errors[] = "Row {$line}: affected percent must be between 0 and 100.";
                }
                if (!in_array($data['category'] ?? '', $categories, true)) {
                    $errors[] = "Row {$line}: invalid category.";
                }
                if (!in_array($data['condition'] ?? '', $conditions, true)) {
                    $errors[] = "Row {$line}: invalid condition.";
                }
                if (trim($data['topic_code'] ?? '') === '' || trim($data['topic_name'] ?? '') === '' || trim($data['record_notes'] ?? '') === '') {
                    $errors[] = "Row {$line}: topic code, topic name, and record notes are required.";
                }
            }

            if ($errors) {
                throw ValidationException::withMessages(['import_file' => implode(' ', $errors)]);
            }

            foreach (array_slice($rows, 1) as $rowNumber => $row) {
                $data = [];
                foreach ($headerMap as $column => $field) {
                    if ($field) {
                        $data[$field] = trim((string) ($row[$column] ?? ''));
                    }
                }
                if (implode('', array_values($data)) === '') {
                    continue;
                }

                $recordDate = $this->parseImportDate($data['record_date']);
                $affectedPercent = (int) $data['affected_percent'];
                Topic::updateOrCreate(
                    [
                        'topic_code' => strtoupper($data['topic_code']),
                        'record_date' => $recordDate,
                    ],
                    [
                        'user_id' => $request->user()->id,
                        'topic_name' => $data['topic_name'],
                        'category' => $data['category'],
                        'condition' => $data['condition'],
                        'affected_percent' => $affectedPercent,
                        'record_notes' => $data['record_notes'],
                        'follow_up_priority' => Topic::calculatePriority($data['condition'], $affectedPercent),
                    ]
                );
                $imported++;
            }
        });

        return redirect()->route('reports.index')->with('success', "{$imported} topic record(s) imported successfully.");
    }

    private function parseImportDate(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return SpreadsheetDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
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
