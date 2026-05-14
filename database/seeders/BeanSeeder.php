<?php

namespace Database\Seeders;

use App\Models\Bean;
use Illuminate\Database\Seeder;

class BeanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beans = [
            [
                'name' => 'Ethiopia Yirgacheffe',
                'origin' => 'Ethiopia',
                'varietas' => 'Heirloom',
                'process' => 'Washed',
                'density' => 0.68,
                'moisture' => 11.5,
                'stock' => 50.00,
                'supplier' => 'East African Coffee Importers',
                'notes' => 'Floral and citrus notes. Best roasted to light-medium. First crack around 196°C.',
                'status' => 'active',
            ],
            [
                'name' => 'Colombia Supremo',
                'origin' => 'Colombia',
                'varietas' => 'Caturra',
                'process' => 'Washed',
                'density' => 0.70,
                'moisture' => 12.0,
                'stock' => 35.50,
                'supplier' => 'Colombian Coffee Network',
                'notes' => 'Balanced cup with chocolate and nutty undertones. Very versatile roasting profile.',
                'status' => 'active',
            ],
            [
                'name' => 'Brazil Santos',
                'origin' => 'Brazil',
                'varietas' => 'Bourbon',
                'process' => 'Natural',
                'density' => 0.72,
                'moisture' => 11.0,
                'stock' => 60.00,
                'supplier' => 'Brazilian Coffee Cooperative',
                'notes' => 'Low acidity, sweet, chocolatey. Great for espresso blends.',
                'status' => 'active',
            ],
            [
                'name' => 'Kenya AA',
                'origin' => 'Kenya',
                'varietas' => 'SL28',
                'process' => 'Washed',
                'density' => 0.69,
                'moisture' => 10.8,
                'stock' => 25.00,
                'supplier' => 'East African Coffee Importers',
                'notes' => 'Bright acidity, black currant, winey. Complex cup profile. Handle with care during roasting.',
                'status' => 'active',
            ],
            [
                'name' => 'Sumatra Mandheling',
                'origin' => 'Indonesia',
                'varietas' => 'Typica',
                'process' => 'Semi-Washed',
                'density' => 0.67,
                'moisture' => 12.5,
                'stock' => 40.00,
                'supplier' => 'Indonesian Coffee Trading',
                'notes' => 'Full body, earthy, herbal. Dark roast works well. Low acidity.',
                'status' => 'active',
            ],
            [
                'name' => 'Guatemala Antigua',
                'origin' => 'Guatemala',
                'varietas' => 'Bourbon',
                'process' => 'Washed',
                'density' => 0.71,
                'moisture' => 11.2,
                'stock' => 30.00,
                'supplier' => 'Central American Coffee Supply',
                'notes' => 'Smooth, cocoa, spice. Medium roast recommended.',
                'status' => 'active',
            ],
            [
                'name' => 'Costa Rica Tarrazu',
                'origin' => 'Costa Rica',
                'varietas' => 'Caturra',
                'process' => 'Honey',
                'density' => 0.70,
                'moisture' => 11.8,
                'stock' => 4.50,
                'supplier' => 'Central American Coffee Supply',
                'notes' => 'Bright, clean, citrus. Honey process adds body. Stock running low!',
                'status' => 'active',
            ],
            [
                'name' => 'Panama Geisha',
                'origin' => 'Panama',
                'varietas' => 'Geisha',
                'process' => 'Natural',
                'density' => 0.66,
                'moisture' => 10.5,
                'stock' => 2.00,
                'supplier' => 'Specialty Coffee Auctions',
                'notes' => 'Premium bean. Jasmine, bergamot, tropical fruit. Light roast only. Very expensive - use carefully.',
                'status' => 'active',
            ],
            [
                'name' => 'Rwanda Bourbon',
                'origin' => 'Rwanda',
                'varietas' => 'Red Bourbon',
                'process' => 'Washed',
                'density' => 0.69,
                'moisture' => 11.5,
                'stock' => 0.00,
                'supplier' => 'East African Coffee Importers',
                'notes' => 'Out of stock - reorder soon. Sweet, fruity, tea-like.',
                'status' => 'active',
            ],
            [
                'name' => 'India Monsooned Malabar',
                'origin' => 'India',
                'varietas' => 'Kent',
                'process' => 'Monsooned',
                'density' => 0.68,
                'moisture' => 13.0,
                'stock' => 15.00,
                'supplier' => 'Asian Coffee Traders',
                'notes' => 'Unique processing. Low acidity, heavy body, musty/spicy notes.',
                'status' => 'inactive',
            ],
        ];

        foreach ($beans as $bean) {
            Bean::create($bean);
        }
    }
}
