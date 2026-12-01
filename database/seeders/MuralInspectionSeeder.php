<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MuralInspection;
use Illuminate\Database\Seeder;

class MuralInspectionSeeder extends Seeder
{
    public function run(): void
    {
        // Assign all demonstration inspections to the administrator.
        $admin = User::where(
            'email',
            env('ADMIN_EMAIL', 'admin@mural.test')
        )->firstOrFail();

        $inspections = [

            [
                'mural_code' => 'MUR-001',
                'mural_name' => 'Rivers of Home',
                'site_type' => 'Park',
                'inspection_date' => '2026-11-02',
                'condition' => 'Good',
                'affected_area_percent' => 0,
                'inspection_notes' => 'The mural is in good condition with no visible paint damage.',
                'follow_up_priority' => 'Routine',
            ],

            [
                'mural_code' => 'MUR-001',
                'mural_name' => 'Rivers of Home',
                'site_type' => 'Park',
                'inspection_date' => '2026-11-16',
                'condition' => 'Peeling',
                'affected_area_percent' => 55,
                'inspection_notes' => 'Significant peeling paint was observed in several sections.',
                'follow_up_priority' => 'Urgent',
            ],

            [
                'mural_code' => 'MUR-002',
                'mural_name' => 'The Reading Tree',
                'site_type' => 'School',
                'inspection_date' => '2026-11-03',
                'condition' => 'Faded',
                'affected_area_percent' => 19,
                'inspection_notes' => 'Some colors have faded due to prolonged sun exposure.',
                'follow_up_priority' => 'Routine',
            ],

            [
                'mural_code' => 'MUR-003',
                'mural_name' => 'Market Morning',
                'site_type' => 'Public Market',
                'inspection_date' => '2026-11-04',
                'condition' => 'Faded',
                'affected_area_percent' => 20,
                'inspection_notes' => 'Paint fading affects approximately twenty percent of the mural.',
                'follow_up_priority' => 'Scheduled',
            ],

            [
                'mural_code' => 'MUR-004',
                'mural_name' => 'Hands of the Community',
                'site_type' => 'Community Center',
                'inspection_date' => '2026-11-05',
                'condition' => 'Damaged',
                'affected_area_percent' => 8,
                'inspection_notes' => 'Visible surface damage requires immediate assessment.',
                'follow_up_priority' => 'Urgent',
            ],

            [
                'mural_code' => 'MUR-005',
                'mural_name' => 'Birds Over Davao',
                'site_type' => 'Park',
                'inspection_date' => '2026-11-06',
                'condition' => 'Faded',
                'affected_area_percent' => 50,
                'inspection_notes' => 'Half of the mural surface shows noticeable fading.',
                'follow_up_priority' => 'Urgent',
            ],

            [
                'mural_code' => 'MUR-006',
                'mural_name' => 'Our Shared Garden',
                'site_type' => 'School',
                'inspection_date' => '2026-11-09',
                'condition' => 'Peeling',
                'affected_area_percent' => 12,
                'inspection_notes' => 'Minor peeling is visible near the lower section.',
                'follow_up_priority' => 'Scheduled',
            ],

            [
                'mural_code' => 'MUR-007',
                'mural_name' => 'Colors of the Coast',
                'site_type' => 'Public Market',
                'inspection_date' => '2026-11-10',
                'condition' => 'Good',
                'affected_area_percent' => 0,
                'inspection_notes' => 'The mural remains in good condition.',
                'follow_up_priority' => 'Routine',
            ],

            // Additional eighth inspection
            [
                'mural_code' => 'MUR-008',
                'mural_name' => 'Unity in Colors',
                'site_type' => 'Community Center',
                'inspection_date' => '2026-11-12',
                'condition' => 'Faded',
                'affected_area_percent' => 10,
                'inspection_notes' => 'Slight color fading is visible along the upper portion.',
                'follow_up_priority' => 'Routine',
            ],
        ];

        foreach ($inspections as $data) {

            // Use mural code and date to avoid duplicate records.
            MuralInspection::updateOrCreate(
                [
                    'mural_code' => $data['mural_code'],
                    'inspection_date' => $data['inspection_date'],
                ],
                array_merge($data, [
                    'user_id' => $admin->id,
                ])
            );
        }
    }
}
