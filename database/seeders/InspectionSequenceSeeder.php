<?php

namespace Database\Seeders;

use App\Models\InspectionSequence;
use Illuminate\Database\Seeder;

class InspectionSequenceSeeder extends Seeder
{
    public function run(): void
    {
        $sequences = [
            // Piping
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pra-Welding',
                'activity' => 'Check Fitup',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 10,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'Dimensi',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 15,
                'item_check_minutes' => 45,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pasca-Assy',
                'activity' => 'Borescope',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 20,
                'item_check_minutes' => 60,
            ],
            // Frame
            [
                'main_category' => 'Frame',
                'sub_category' => 'Pra-Welding',
                'activity' => 'Check Fitup',
                'unit' => 'Batch',
                'preparation_minutes' => 10,
                'item_check_minutes' => 20,
            ],
            [
                'main_category' => 'Frame',
                'sub_category' => 'After Welding',
                'activity' => 'Dimensi',
                'unit' => 'Skid Unit',
                'preparation_minutes' => 15,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Frame',
                'sub_category' => 'Pasca-Assy',
                'activity' => 'Visual & Dimensi',
                'unit' => 'Skid Unit',
                'preparation_minutes' => 20,
                'item_check_minutes' => 40,
            ],
        ];

        foreach ($sequences as $seq) {
            InspectionSequence::create($seq);
        }
    }
}
