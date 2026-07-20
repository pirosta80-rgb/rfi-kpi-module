<?php

namespace Database\Seeders;

use App\Models\InspectionSequence;
use Illuminate\Database\Seeder;

class InspectionSequenceSeederV2 extends Seeder
{
    public function run(): void
    {
        // Hapus data lama
        InspectionSequence::truncate();

        $sequences = [
            // ==================== PIPING ====================
            // Pre-Welding
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pre-Welding',
                'activity' => 'Check Fitup',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 5,
                'item_check_minutes' => 5,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pre-Welding',
                'activity' => 'Dimensi',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 0,
                'item_check_minutes' => 15,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pre-Welding',
                'activity' => 'Slope',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 0,
                'item_check_minutes' => 10,
            ],

            // After Welding
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'Dimensi',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 5,
                'item_check_minutes' => 15,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'Slope',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 0,
                'item_check_minutes' => 10,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'Borescope',
                'unit' => 'each Spool dwg',
                'preparation_minutes' => 10,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'Passivating',
                'unit' => 'Batch',
                'preparation_minutes' => 15,
                'item_check_minutes' => 20,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'KOSLOW (Sample Piece)',
                'unit' => 'Batch',
                'preparation_minutes' => 10,
                'item_check_minutes' => 20,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'After Welding',
                'activity' => 'Roughness Test (Sample Piece)',
                'unit' => 'Batch',
                'preparation_minutes' => 10,
                'item_check_minutes' => 20,
            ],

            // Pasca-Assembly
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pasca-Assembly',
                'activity' => 'Check Ulang Slope',
                'unit' => 'Skid Unit',
                'preparation_minutes' => 15,
                'item_check_minutes' => 300,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pasca-Assembly',
                'activity' => 'Appearance/Completeness/Line Check',
                'unit' => 'Skid Unit',
                'preparation_minutes' => 15,
                'item_check_minutes' => 300,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pasca-Assembly',
                'activity' => 'Dead Leg',
                'unit' => 'Skid Unit',
                'preparation_minutes' => 15,
                'item_check_minutes' => 300,
            ],
            [
                'main_category' => 'Piping',
                'sub_category' => 'Pasca-Assembly',
                'activity' => 'Pressure Test',
                'unit' => 'Line/Skid Unit',
                'preparation_minutes' => 15,
                'item_check_minutes' => 60,
            ],

            // ==================== FRAME ====================
            [
                'main_category' => 'Frame',
                'sub_category' => 'Frame',
                'activity' => 'Frame Inspection',
                'unit' => 'Frame Unit',
                'preparation_minutes' => 10,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Frame',
                'sub_category' => 'Frame',
                'activity' => 'Frame Inspection',
                'unit' => 'Frame Unit',
                'preparation_minutes' => 0,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Frame',
                'sub_category' => 'Frame',
                'activity' => 'Frame Inspection',
                'unit' => 'Frame Unit',
                'preparation_minutes' => 0,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Frame',
                'sub_category' => 'Frame',
                'activity' => 'Frame Inspection',
                'unit' => 'Frame Unit',
                'preparation_minutes' => 0,
                'item_check_minutes' => 30,
            ],
            [
                'main_category' => 'Frame',
                'sub_category' => 'Frame',
                'activity' => 'Frame Inspection',
                'unit' => 'Frame Unit',
                'preparation_minutes' => 0,
                'item_check_minutes' => 30,
            ],
        ];

        foreach ($sequences as $seq) {
            InspectionSequence::create($seq);
        }
    }
}
