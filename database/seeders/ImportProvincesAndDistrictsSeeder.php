<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\District;

class ImportProvincesAndDistrictsSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = database_path('seeders/data/Facilities.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error("CSV file not found: {$csvFile}");
            return;
        }

        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Skip header row

        $provincesDistricts = [];

        // First pass: collect all provinces and their districts
        while (($row = fgetcsv($file)) !== false) {
            if (empty(array_filter($row))) continue;
            
            $prov = trim($row[0]);
            $dist = trim($row[1]);
            
            if (!isset($provincesDistricts[$prov])) {
                $provincesDistricts[$prov] = [];
            }
            
            if (!in_array($dist, $provincesDistricts[$prov])) {
                $provincesDistricts[$prov][] = $dist;
            }
        }
        fclose($file);

        // Second pass: insert provinces and districts
        $provinceCount = 0;
        $districtCount = 0;

        foreach ($provincesDistricts as $provName => $districts) {
            // Create or find province
            $province = Province::firstOrCreate(
                ['name' => $provName]
            );
            $provinceCount++;

            // Create districts for this province
            foreach ($districts as $distName) {
                District::firstOrCreate(
                    ['name' => $distName, 'province_id' => $province->id]
                );
                $districtCount++;
            }
        }

        $this->command->info("Imported {$provinceCount} provinces and {$districtCount} districts");
    }
}
