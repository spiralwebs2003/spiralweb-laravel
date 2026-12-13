<?php

namespace Tests\Feature;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class TopicImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_topics_can_be_imported_from_excel(): void
    {
        $user = User::factory()->create();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([[
            'Topic Code',
            'Topic Name',
            'Category',
            'Record Date',
            'Condition',
            'Affected (%)',
            'Record Notes',
        ]], null, 'A1');
        $sheet->fromArray([[
            'TOP-100',
            'Imported Topic',
            'Category A',
            '2026-11-02',
            'Damaged',
            60,
            'Imported through Excel',
        ]], null, 'A2');

        $path = tempnam(sys_get_temp_dir(), 'topic-import');
        (new Xlsx($spreadsheet))->save($path);

        $response = $this->actingAs($user)->post(route('reports.import'), [
            'import_file' => new UploadedFile(
                $path,
                'topics.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            ),
        ]);

        @unlink($path);

        $response->assertRedirect(route('reports.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('topics', [
            'topic_code' => 'TOP-100',
            'topic_name' => 'Imported Topic',
            'follow_up_priority' => 'Urgent',
        ]);

        $this->assertInstanceOf(Topic::class, Topic::first());
    }
}
