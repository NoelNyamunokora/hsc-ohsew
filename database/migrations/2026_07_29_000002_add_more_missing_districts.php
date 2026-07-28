<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add alternative district names/spellings found in CSV
        $districts = [
            // Gokwe variations - map to Gokwe North for now
            ['name' => 'Gokwe', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Midlands')")],
            // Mount Darwin variation
            ['name' => 'Mt Darwin', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Mashonaland Central')")],
            // Chirumhanzu variation
            ['name' => 'Chirumanzu', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Midlands')")],
            // UMP variations for Uzumba-Maramba-Pfungwe
            ['name' => 'Ump', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Mashonaland East')")],
            ['name' => 'UMP', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Mashonaland East')")],
            // Maphisa
            ['name' => 'Maphisa', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland South')")],
            // Esigodini
            ['name' => 'Esigodini', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland South')")],
            // Bulilimamangwe variations
            ['name' => 'Bulilimamangwe', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland South')")],
            ['name' => 'Bulilimamangwe North', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland South')")],
            ['name' => 'Bulilimamangwe South', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland South')")],
            ['name' => 'Bulilima', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland South')")],
            // Umzingwane is real but also listed under Matabeleland North in CSV
            ['name' => 'Umzingwane', 'province_id' => DB::raw("(SELECT id FROM provinces WHERE name = 'Matabeleland North')") . " LIMIT 1"],
            // Bulawayo should not be a district - it's a city, but CSV lists it
            // We'll add it as reference for Bulawayo city
        ];

        foreach ($districts as $district) {
            DB::table('districts')->insertOrIgnore($district);
        }
    }

    public function down(): void
    {
        $names = ['Gokwe', 'Mt Darwin', 'Chirumanzu', 'Ump', 'UMP', 'Maphisa', 'Esigodini', 
                  'Bulilimamangwe', 'Bulilimamangwe North', 'Bulilimamangwe South', 'Bulilima'];
        DB::table('districts')->whereIn('name', $names)->delete();
    }
};
