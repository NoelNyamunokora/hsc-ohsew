<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Facility;
use App\Models\FacilityType;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportDistrictsAndFacilitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Import districts and provinces from CSV
        $this->importDistrictsAndProvinces();
        
        // Import facilities from CSV
        $this->importFacilities();
    }

    private function importDistrictsAndProvinces(): void
    {
        $csvPath = public_path('zimbabwe_districts_provinces.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error("File not found: $csvPath");
            return;
        }

        $file = fopen($csvPath, 'r');
        $header = fgetcsv($file); // Skip header
        
        $imported = 0;
        $updated = 0;

        while (($row = fgetcsv($file)) !== false) {
            if (empty($row[0]) || empty($row[1])) {
                continue; // Skip empty rows
            }

            $districtName = trim($row[0]);
            $provinceName = trim($row[1]);

            // Find or create province
            $province = Province::where('name', $provinceName)->first();
            if (!$province) {
                $province = Province::create([
                    'name' => $provinceName,
                    'code' => strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $provinceName), 0, 3)),
                ]);
                $this->command->info("Created province: $provinceName");
            }

            // Find or create district
            $district = District::where('name', $districtName)
                ->where('province_id', $province->id)
                ->first();

            if (!$district) {
                District::create([
                    'name' => $districtName,
                    'province_id' => $province->id,
                ]);
                $imported++;
            } else {
                $updated++;
            }
        }

        fclose($file);
        
        $this->command->info("Districts import complete. Created: $imported, Already existed: $updated");
    }

    private function importFacilities(): void
    {
        $csvPath = public_path('health_facility_list_geocodes.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error("File not found: $csvPath");
            return;
        }

        $file = fopen($csvPath, 'r');
        $header = fgetcsv($file); // Skip header
        
        // Get or create facility types
        $facilityTypes = $this->getFacilityTypes();
        
        $imported = 0;
        $updated = 0;
        $skipped = 0;

        while (($row = fgetcsv($file)) !== false) {
            // Skip empty rows and malformed data
            if (empty($row[0]) || empty($row[1]) || empty($row[4])) {
                $skipped++;
                continue;
            }

            $provinceName = trim($row[0]);
            $districtName = trim($row[1]);
            $longitude = trim($row[2]);
            $latitude = trim($row[3]);
            $facilityName = trim($row[4]);
            $facilityTypeName = trim($row[5]);

            // Validate and parse coordinates
            if (!is_numeric($longitude) || !is_numeric($latitude)) {
                $skipped++;
                continue;
            }

            // Find province and district
            $province = Province::where('name', $provinceName)->first();
            if (!$province) {
                $skipped++;
                continue;
            }

            $district = District::where('name', $districtName)
                ->where('province_id', $province->id)
                ->first();
            if (!$district) {
                $skipped++;
                continue;
            }

            // Try to match facility type (handle variations)
            $facilityType = $facilityTypes[$facilityTypeName] ?? null;
            
            // If exact match not found, try to map variations
            if (!$facilityType && !empty($facilityTypeName)) {
                $normalized = $this->normalizeTypeName($facilityTypeName);
                foreach ($facilityTypes as $typeName => $type) {
                    if (strtolower($typeName) === $normalized) {
                        $facilityType = $type;
                        break;
                    }
                }
            }
            
            if (!$facilityType) {
                $skipped++;
                continue;
            }

            // Check if facility already exists
            $facility = Facility::where('name', $facilityName)
                ->where('district_id', $district->id)
                ->first();

            if (!$facility) {
                Facility::create([
                    'facility_type_id' => $facilityType->id,
                    'province_id' => $province->id,
                    'district_id' => $district->id,
                    'name' => $facilityName,
                    'longitude' => $longitude,
                    'latitude' => $latitude,
                    'is_active' => true,
                ]);
                $imported++;
            } else {
                // Update coordinates if they've changed
                if ($facility->longitude != $longitude || $facility->latitude != $latitude) {
                    $facility->update([
                        'longitude' => $longitude,
                        'latitude' => $latitude,
                    ]);
                }
                $updated++;
            }
        }

        fclose($file);
        
        $this->command->info("Facilities import complete. Created: $imported, Updated: $updated, Skipped: $skipped");
    }

    private function normalizeTypeName(string $name): string
    {
        $name = strtolower(trim($name));
        // Remove variations like "(construction)", "(Not Open)", etc
        $name = preg_replace('/\s*\([^)]+\)\s*/', ' ', $name);
        $name = preg_replace('/\s+/', ' ', $name);
        return trim($name);
    }

    private function getFacilityTypes(): array
    {
        $typeMap = [];

        // Get existing facility types by slug
        $existingTypes = FacilityType::all()->keyBy('slug');

        // Standard facility type slug mappings for CSV variations
        $commonTypes = [
            'District Hospital' => 'district_hospital',
            'Rural Hospital' => 'rural_hospital',
            'Rural Hosp' => 'rural_hospital',
            'Rural Hosp.' => 'rural_hospital',
            'Clinic' => 'clinic',
            'clinic' => 'clinic',
            'Rural Health Centre' => 'rural_health_centre',
            'Rural Health centre' => 'rural_health_centre',
            'RHC' => 'rural_health_centre',
            'Council Clinic' => 'clinic',
            'Mission Clinic' => 'clinic',
            'Private Clinic' => 'clinic',
            'Hospital' => 'hospital',
            'Central Hospital' => 'central_hospital',
            'Provincial Hospital' => 'provincial_hospital',
        ];

        foreach ($commonTypes as $typeName => $slug) {
            if (isset($existingTypes[$slug])) {
                $typeMap[$typeName] = $existingTypes[$slug];
            }
        }

        return $typeMap;
    }
}
