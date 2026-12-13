<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // CUSTOMIZATION 5: Change the demo administrator credentials.
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.local'],
            [
                'name' => 'Template Administrator',
                'username' => 'admin',
                'password' => 'Admin123!',
            ]
        );

        // CUSTOMIZATION 6: Replace the sample records with your own seed data.
        $records = [
            ['TOP-001', 'Example Topic One', 'Category A', '2026-11-02', 'Good', 0, 'The first example record is complete.'],
            ['TOP-001', 'Example Topic One', 'Category A', '2026-11-16', 'Peeling', 55, 'This example record needs scheduled follow-up.'],
            ['TOP-002', 'Example Topic Two', 'Category B', '2026-11-03', 'Faded', 19, 'Replace this example with project data.'],
            ['TOP-003', 'Example Topic Three', 'Category C', '2026-11-04', 'Faded', 20, 'Replace this example with project data.'],
            ['TOP-004', 'Example Topic Four', 'Category D', '2026-11-05', 'Damaged', 8, 'This example demonstrates urgent priority.'],
            ['TOP-005', 'Example Topic Five', 'Category A', '2026-11-06', 'Faded', 50, 'This example demonstrates urgent priority.'],
            ['TOP-006', 'Example Topic Six', 'Category B', '2026-11-09', 'Peeling', 12, 'This example demonstrates scheduled priority.'],
            ['TOP-007', 'Example Topic Seven', 'Category C', '2026-11-10', 'Good', 0, 'This example demonstrates routine priority.'],
        ];

        foreach ($records as [$code, $name, $category, $date, $condition, $area, $notes]) {
            $priority = \App\Models\Topic::calculatePriority($condition, $area);
            \App\Models\Topic::updateOrCreate(
                ['topic_code' => $code, 'record_date' => $date],
                [
                    'user_id' => $admin->id,
                    'topic_name' => $name,
                    'category' => $category,
                    'condition' => $condition,
                    'affected_percent' => $area,
                    'record_notes' => $notes,
                    'follow_up_priority' => $priority,
                ]
            );
        }
    }
}
