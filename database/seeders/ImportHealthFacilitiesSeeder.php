<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\FacilityType;
use App\Models\Province;
use App\Models\District;
use Illuminate\Support\Facades\DB;

class ImportHealthFacilitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate facilities table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Facility::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $csvFile = public_path('health_facility_list_geocodes.csv');

        if (!file_exists($csvFile)) {
            $this->command->error("File not found: $csvFile");
            return;
        }

        $file = fopen($csvFile, 'r');
        if (!$file) {
            $this->command->error("Could not open file");
            return;
        }

        $header = fgetcsv($file);
        
        if (!$header) {
            $this->command->error("Could not read header from file");
            fclose($file);
            return;
        }

        $this->command->info("Columns: " . implode(", ", $header));

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($file)) !== false) {
            if (empty($row[0]) || count($row) < 3) {
                $skipped++;
                continue;
            }

            try {
                // Map columns based on actual CSV structure:
                // Province, DISTRICT, LONGITUDE, LATITUDE, NAMEOFFACI, TYPEOFFACI
                $provinceName = trim($row[0] ?? '');
                $districtName = trim($row[1] ?? '');
                $longitude = isset($row[2]) && is_numeric($row[2]) ? floatval($row[2]) : null;
                $latitude = isset($row[3]) && is_numeric($row[3]) ? floatval($row[3]) : null;
                $facilityName = trim($row[4] ?? '');
                $facilityType = trim($row[5] ?? 'Clinic / Health Centre');
                $code = '';

                if (empty($facilityName)) {
                    $skipped++;
                    continue;
                }

                // Find province
                $province = Province::where('name', $provinceName)->first();
                if (!$province) {
                    $province = Province::first();
                    if (!$province) {
                        $this->command->warn("No provinces found");
                        $skipped++;
                        continue;
                    }
                }

                // Find district
                $district = null;
                if (!empty($districtName)) {
                    $district = District::where('name', $districtName)
                        ->where('province_id', $province->id)
                        ->first();
                }

                // Find facility type
                $type = FacilityType::where('name', $facilityType)->first();
                if (!$type) {
                    $type = FacilityType::first();
                    if (!$type) {
                        $this->command->warn("No facility types found");
                        $skipped++;
                        continue;
                    }
                }

                // Create facility
                Facility::create([
                    'name' => $facilityName,
                    'facility_type_id' => $type->id,
                    'province_id' => $province->id,
                    'district_id' => $district?->id,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'code' => $code ?: null,
                ]);

                $imported++;
            } catch (\Exception $e) {
                $this->command->warn("Error: " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($file);

        $this->command->info("✓ Imported $imported facilities");
        if ($skipped > 0) {
            $this->command->warn("⚠ Skipped $skipped rows");
        }
    }
}
