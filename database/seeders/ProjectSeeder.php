<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'project_code' => 'PRJ-2026-001',
            'project_name' => 'Fabrikasi Piping Plant A',
            'client_name' => 'PT. Minyak Nasional',
            'status' => 'active',
        ]);

        Project::create([
            'project_code' => 'PRJ-2026-002',
            'project_name' => 'Fabrikasi Frame Conveyor',
            'client_name' => 'PT. Logistik Indonesia',
            'status' => 'active',
        ]);

        Project::create([
            'project_code' => 'PRJ-2025-003',
            'project_name' => 'Piping System Terminal B',
            'client_name' => 'PT. Gas Negara',
            'status' => 'completed',
        ]);
    }
}
