<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['code' => 'AF', 'name' => 'Ahafo'],
            ['code' => 'AS', 'name' => 'Ashanti'],
            ['code' => 'BO', 'name' => 'Bono'],
            ['code' => 'BE', 'name' => 'Bono East'],
            ['code' => 'CE', 'name' => 'Central'],
            ['code' => 'EA', 'name' => 'Eastern'],
            ['code' => 'GA', 'name' => 'Greater Accra'],
            ['code' => 'NE', 'name' => 'North East'],
            ['code' => 'NO', 'name' => 'Northern'],
            ['code' => 'OT', 'name' => 'Oti'],
            ['code' => 'SV', 'name' => 'Savannah'],
            ['code' => 'UE', 'name' => 'Upper East'],
            ['code' => 'UW', 'name' => 'Upper West'],
            ['code' => 'VO', 'name' => 'Volta'],
            ['code' => 'WE', 'name' => 'Western'],
            ['code' => 'WN', 'name' => 'Western North'],
        ];

        foreach ($regions as $index => $region) {
            Region::updateOrCreate(
                ['code' => $region['code']],
                [
                    'name' => $region['name'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
