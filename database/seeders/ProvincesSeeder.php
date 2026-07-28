<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvincesSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            ['name' => 'Harare', 'code' => 'HAR'],
            ['name' => 'Bulawayo', 'code' => 'BUL'],
            ['name' => 'Manicaland', 'code' => 'MAN'],
            ['name' => 'Mashonaland Central', 'code' => 'MSC'],
            ['name' => 'Mashonaland East', 'code' => 'MSE'],
            ['name' => 'Mashonaland West', 'code' => 'MSW'],
            ['name' => 'Masvingo', 'code' => 'MAS'],
            ['name' => 'Midlands', 'code' => 'MID'],
            ['name' => 'Matabeleland North', 'code' => 'MBN'],
            ['name' => 'Matabeleland South', 'code' => 'MBS'],
        ];

        foreach ($provinces as $province) {
            Province::create($province);
        }
    }
}