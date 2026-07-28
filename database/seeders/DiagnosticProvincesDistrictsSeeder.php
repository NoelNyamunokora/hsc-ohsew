<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\District;

class DiagnosticProvincesDistrictsSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== DIAGNOSTIC REPORT ===\n";
        
        // Show all provinces in database
        $provinces = Province::all();
        echo "\nProvinces in Database (" . $provinces->count() . "):\n";
        foreach ($provinces as $p) {
            echo "  - '{$p->name}'\n";
        }
        
        // Show all unique province/district names from CSV
        $csvFile = database_path('seeders/data/Facilities.csv');
        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file);
        
        $csvProvinces = [];
        $csvDistrictsByProvince = [];
        
        while (($row = fgetcsv($file)) !== false) {
            if (empty(array_filter($row))) continue;
            
            $prov = trim($row[0]);
            $dist = trim($row[1]);
            
            if (!in_array($prov, $csvProvinces)) {
                $csvProvinces[] = $prov;
            }
            
            if (!isset($csvDistrictsByProvince[$prov])) {
                $csvDistrictsByProvince[$prov] = [];
            }
            if (!in_array($dist, $csvDistrictsByProvince[$prov])) {
                $csvDistrictsByProvince[$prov][] = $dist;
            }
        }
        fclose($file);
        
        echo "\n\nProvinces in CSV (" . count($csvProvinces) . "):\n";
        foreach ($csvProvinces as $p) {
            echo "  - '{$p}'\n";
        }
        
        // Check for mismatches
        echo "\n\n=== MISMATCH ANALYSIS ===\n";
        foreach ($csvProvinces as $csvProv) {
            $dbProv = Province::whereRaw('LOWER(name) = ?', [strtolower($csvProv)])->first();
            if (!$dbProv) {
                echo "MISSING PROVINCE: '{$csvProv}'\n";
            } else {
                echo "Province OK: '{$csvProv}' -> DB: '{$dbProv->name}'\n";
                
                // Check districts for this province
                $districtCount = count($csvDistrictsByProvince[$csvProv] ?? []);
                echo "  Districts in CSV: {$districtCount}\n";
                
                foreach ($csvDistrictsByProvince[$csvProv] ?? [] as $csvDist) {
                    $dbDist = District::where('province_id', $dbProv->id)
                        ->whereRaw('LOWER(name) = ?', [strtolower($csvDist)])
                        ->first();
                    
                    if (!$dbDist) {
                        echo "    MISSING DISTRICT: '{$csvDist}'\n";
                    } else {
                        echo "    OK: '{$csvDist}'\n";
                    }
                }
            }
        }
    }
}
