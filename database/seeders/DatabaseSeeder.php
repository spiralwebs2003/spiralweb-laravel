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
        $admin = User::updateOrCreate(
            ['email' => 'admin@mural.local'],
            [
                'name' => 'Mural Administrator',
                'username' => 'admin',
                'password' => 'Admin123!',
            ]
        );

        $records = [
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-02', 'Good', 0, 'The mural is clean and fully legible.'],
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-16', 'Peeling', 55, 'Paint is peeling along the lower central panel.'],
            ['MUR-002', 'The Reading Tree', 'School', '2026-11-03', 'Faded', 19, 'Moderate color fading is visible in direct sunlight.'],
            ['MUR-003', 'Market Morning', 'Public Market', '2026-11-04', 'Faded', 20, 'The eastern section shows fading and needs color restoration.'],
            ['MUR-004', 'Hands of the Community', 'Community Center', '2026-11-05', 'Damaged', 8, 'A damaged section was found near the bottom edge.'],
            ['MUR-005', 'Birds Over Davao', 'Park', '2026-11-06', 'Faded', 50, 'More than half of the painted surface has severe fading.'],
            ['MUR-006', 'Our Shared Garden', 'School', '2026-11-09', 'Peeling', 12, 'Small peeling areas are developing around the border.'],
            ['MUR-007', 'Colors of the Coast', 'Public Market', '2026-11-10', 'Good', 0, 'No significant deterioration observed.'],
        ];

        foreach ($records as [$code, $name, $site, $date, $condition, $area, $notes]) {
            $priority = \App\Models\MuralInspection::calculatePriority($condition, $area);
            \App\Models\MuralInspection::updateOrCreate(
                ['mural_code' => $code, 'inspection_date' => $date],
                [
                    'user_id' => $admin->id,
                    'mural_name' => $name,
                    'site_type' => $site,
                    'condition' => $condition,
                    'affected_area_percent' => $area,
                    'inspection_notes' => $notes,
                    'follow_up_priority' => $priority,
                ]
            );
        }
    }
}
