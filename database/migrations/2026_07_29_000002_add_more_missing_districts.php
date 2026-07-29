<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fetch province IDs
        $midlands = DB::table('provinces')->where('name', 'Midlands')->value('id');
        $mashonalandCentral = DB::table('provinces')->where('name', 'Mashonaland Central')->value('id');
        $mashonalandEast = DB::table('provinces')->where('name', 'Mashonaland East')->value('id');
        $matabelelandSouth = DB::table('provinces')->where('name', 'Matabeleland South')->value('id');
        $matabelelandNorth = DB::table('provinces')->where('name', 'Matabeleland North')->value('id');

        // Add alternative district names/spellings found in CSV
        $districts = [
            // Gokwe variations - map to Gokwe North for now
            ['name' => 'Gokwe', 'province_id' => $midlands],
            // Mount Darwin variation
            ['name' => 'Mt Darwin', 'province_id' => $mashonalandCentral],
            // Chirumhanzu variation
            ['name' => 'Chirumanzu', 'province_id' => $midlands],
            // UMP variations for Uzumba-Maramba-Pfungwe
            ['name' => 'Ump', 'province_id' => $mashonalandEast],
            ['name' => 'UMP', 'province_id' => $mashonalandEast],
            // Maphisa
            ['name' => 'Maphisa', 'province_id' => $matabelelandSouth],
            // Esigodini
            ['name' => 'Esigodini', 'province_id' => $matabelelandSouth],
            // Bulilimamangwe variations
            ['name' => 'Bulilimamangwe', 'province_id' => $matabelelandSouth],
            ['name' => 'Bulilimamangwe North', 'province_id' => $matabelelandSouth],
            ['name' => 'Bulilimamangwe South', 'province_id' => $matabelelandSouth],
            ['name' => 'Bulilima', 'province_id' => $matabelelandSouth],
            // Umzingwane is real but also listed under Matabeleland North in CSV
            ['name' => 'Umzingwane', 'province_id' => $matabelelandNorth],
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
