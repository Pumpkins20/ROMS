<?php

namespace Database\Seeders;

use App\Models\Bean;
use App\Models\RoastBatch;
use Illuminate\Database\Seeder;

class RoastBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some beans to create roast batches for
        $ethiopiaBean = Bean::where('name', 'Ethiopia Yirgacheffe')->first();
        $colombiaBean = Bean::where('name', 'Colombia Supremo')->first();
        $kenyaBean = Bean::where('name', 'Kenya AA')->first();

        if (!$ethiopiaBean || !$colombiaBean || !$kenyaBean) {
            $this->command->warn('Please seed beans first before seeding roast batches.');
            return;
        }

        $roastBatches = [
            [
                'bean_id' => $ethiopiaBean->id,
                'batch_code' => 'RB-20251001-0001',
                'roast_date' => '2025-10-01',
                'weight_in' => 5.00,
                'weight_out' => 4.25,
                'duration' => 14,
                'temperature_log' => [
                    ['time' => 0, 'temp' => 150],
                    ['time' => 60, 'temp' => 165],
                    ['time' => 120, 'temp' => 178],
                    ['time' => 180, 'temp' => 188],
                    ['time' => 240, 'temp' => 195],
                    ['time' => 300, 'temp' => 200],
                    ['time' => 360, 'temp' => 204],
                    ['time' => 420, 'temp' => 208],
                    ['time' => 480, 'temp' => 210],
                    ['time' => 540, 'temp' => 212],
                    ['time' => 600, 'temp' => 213],
                    ['time' => 660, 'temp' => 214],
                    ['time' => 720, 'temp' => 215],
                    ['time' => 780, 'temp' => 215],
                    ['time' => 840, 'temp' => 214],
                ],
                'first_crack_time' => 540,
                'second_crack_time' => null,
                'status' => 'done',
                'notes' => 'Perfect light roast. Floral notes preserved nicely. First crack at 9 minutes. Drop at 14 minutes for City roast.',
                'report_path' => null,
            ],
            [
                'bean_id' => $colombiaBean->id,
                'batch_code' => 'RB-20251005-0001',
                'roast_date' => '2025-10-05',
                'weight_in' => 6.50,
                'weight_out' => 5.40,
                'duration' => 16,
                'temperature_log' => [
                    ['time' => 0, 'temp' => 145],
                    ['time' => 60, 'temp' => 160],
                    ['time' => 120, 'temp' => 172],
                    ['time' => 180, 'temp' => 183],
                    ['time' => 240, 'temp' => 192],
                    ['time' => 300, 'temp' => 198],
                    ['time' => 360, 'temp' => 203],
                    ['time' => 420, 'temp' => 207],
                    ['time' => 480, 'temp' => 210],
                    ['time' => 540, 'temp' => 213],
                    ['time' => 600, 'temp' => 216],
                    ['time' => 660, 'temp' => 218],
                    ['time' => 720, 'temp' => 220],
                    ['time' => 780, 'temp' => 221],
                    ['time' => 840, 'temp' => 222],
                    ['time' => 900, 'temp' => 222],
                    ['time' => 960, 'temp' => 220],
                ],
                'first_crack_time' => 570,
                'second_crack_time' => 840,
                'status' => 'done',
                'notes' => 'Medium roast. Nice body development. Second crack started at 14 minutes. Dropped at 16 minutes for Full City roast. Good for espresso.',
                'report_path' => null,
            ],
            [
                'bean_id' => $kenyaBean->id,
                'batch_code' => 'RB-20251010-0001',
                'roast_date' => '2025-10-10',
                'weight_in' => 4.00,
                'weight_out' => null,
                'duration' => null,
                'temperature_log' => null,
                'first_crack_time' => null,
                'second_crack_time' => null,
                'status' => 'roasting',
                'notes' => 'Roast in progress. Targeting light-medium for bright acidity.',
                'report_path' => null,
            ],
            [
                'bean_id' => $ethiopiaBean->id,
                'batch_code' => 'RB-20251012-0001',
                'roast_date' => '2025-10-12',
                'weight_in' => 3.50,
                'weight_out' => null,
                'duration' => null,
                'temperature_log' => null,
                'first_crack_time' => null,
                'second_crack_time' => null,
                'status' => 'pending',
                'notes' => 'Scheduled roast. Planning for light roast profile to highlight origin character.',
                'report_path' => null,
            ],
            [
                'bean_id' => $colombiaBean->id,
                'batch_code' => 'RB-20251008-0001',
                'roast_date' => '2025-10-08',
                'weight_in' => 7.00,
                'weight_out' => 5.90,
                'duration' => 15,
                'temperature_log' => [
                    ['time' => 0, 'temp' => 150],
                    ['time' => 60, 'temp' => 163],
                    ['time' => 120, 'temp' => 175],
                    ['time' => 180, 'temp' => 186],
                    ['time' => 240, 'temp' => 194],
                    ['time' => 300, 'temp' => 200],
                    ['time' => 360, 'temp' => 205],
                    ['time' => 420, 'temp' => 209],
                    ['time' => 480, 'temp' => 212],
                    ['time' => 540, 'temp' => 215],
                    ['time' => 600, 'temp' => 217],
                    ['time' => 660, 'temp' => 219],
                    ['time' => 720, 'temp' => 220],
                    ['time' => 780, 'temp' => 221],
                    ['time' => 840, 'temp' => 221],
                    ['time' => 900, 'temp' => 219],
                ],
                'first_crack_time' => 555,
                'second_crack_time' => null,
                'status' => 'done',
                'notes' => 'Medium roast. Stopped just before second crack. Balanced sweetness and acidity. Great for pour-over.',
                'report_path' => null,
            ],
        ];

        foreach ($roastBatches as $roastBatch) {
            RoastBatch::create($roastBatch);
        }

        $this->command->info('Roast batches seeded successfully!');
    }
}
