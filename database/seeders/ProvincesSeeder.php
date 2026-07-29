<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvincesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('provinces')->insertOrIgnore([
            ['code' => 'HAR', 'name' => 'Harare'],
            ['code' => 'MED', 'name' => 'Mashonaland East'],
            ['code' => 'MAC', 'name' => 'Mashonaland Central'],
            ['code' => 'MAW', 'name' => 'Mashonaland West'],
            ['code' => 'MAN', 'name' => 'Manicaland'],
            ['code' => 'MID', 'name' => 'Midlands'],
            ['code' => 'MAS', 'name' => 'Masvingo'],
            ['code' => 'MBN', 'name' => 'Matabeleland North'],
            ['code' => 'MBS', 'name' => 'Matabeleland South'],
            ['code' => 'BUL', 'name' => 'Bulawayo'],
        ]);
    }
}
