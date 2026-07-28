<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Province;
use App\Models\District;
use App\Models\FacilityType;

class ImportFacilitiesFromCSVSeeder extends Seeder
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

        $count = 0;
        $errors = 0;
        $errorDetails = [];
        
        while (($row = fgetcsv($file)) !== false) {
            // Skip empty rows or rows with blank province
            if (empty(array_filter($row)) || empty(trim($row[0]))) {
                continue;
            }
            
            // Map CSV columns to variables
            $provinceName = trim($row[0]);
            $districtName = trim($row[1]);
            $facilityName = trim($row[2]);
            $facilityTypeName = trim($row[3]);
            $ownership = trim($row[4]);
            $location = trim($row[5]);
            $level = trim($row[6]);

            try {
                // Find province (case-insensitive)
                $province = Province::whereRaw('LOWER(name) = ?', [strtolower($provinceName)])->first();
                if (!$province) {
                    $errors++;
                    $errorDetails[] = "Province not found: {$provinceName}";
                    continue;
                }

                // Find district (case-insensitive)
                $district = District::where('province_id', $province->id)
                    ->whereRaw('LOWER(name) = ?', [strtolower($districtName)])
                    ->first();
                if (!$district) {
                    $errors++;
                    $errorDetails[] = "District not found: {$districtName} in {$provinceName}";
                    continue;
                }

                // Map facility type
                $mappedType = $this->mapFacilityType($facilityTypeName);
                $facilityType = FacilityType::where('name', $mappedType)->first();
                if (!$facilityType) {
                    // Default to Clinic
                    $facilityType = FacilityType::where('name', 'Clinic')->first();
                }
                if (!$facilityType) {
                    $errors++;
                    $errorDetails[] = "No facility types available in database";
                    continue;
                }

                // Check if facility already exists (avoid duplicates)
                $existingFacility = Facility::where('name', $facilityName)
                    ->where('district_id', $district->id)
                    ->first();
                    
                if ($existingFacility) {
                    // Skip duplicate
                    continue;
                }

                // Create facility with only the columns that exist
                $facilityData = [
                    'name' => $facilityName,
                    'province_id' => $province->id,
                    'district_id' => $district->id,
                    'facility_type_id' => $facilityType->id,
                    'ownership' => $ownership,
                    'level' => $level,
                ];

                // Add optional fields if they exist in the table
                if (\Schema::hasColumn('facilities', 'location')) {
                    $facilityData['location'] = $location;
                }
                if (\Schema::hasColumn('facilities', 'is_active')) {
                    $facilityData['is_active'] = true;
                }

                Facility::create($facilityData);
                $count++;
                
            } catch (\Exception $e) {
                $errors++;
                $errorDetails[] = "Error with {$facilityName}: " . $e->getMessage();
            }
        }

        fclose($file);
        
        $this->command->info("Imported {$count} facilities from CSV ({$errors} errors)");
        
        // Show first few errors for debugging
        if (!empty($errorDetails)) {
            $this->command->warn("Sample errors:");
            foreach (array_slice($errorDetails, 0, 10) as $error) {
                $this->command->line("  - {$error}");
            }
        }
    }

    /**
     * Map facility types from CSV to database - comprehensive mapping
     */
    private function mapFacilityType(string $csvType): string
    {
        $mapping = [
            'Clinic' => 'Clinic',
            'Rural Hospital' => 'Rural Hospital',
            'District Hospital' => 'District Hospital',
            'General Hospital' => 'General Hospital',
            'Provincial Hospital' => 'Provincial Hospital',
            'Central Hospital' => 'Central Hospital',
            'Hospital' => 'General Hospital',
            'Health Center' => 'Health Center',
            'Dispensary' => 'Clinic',
            'Maternity Clinic' => 'Clinic',
            'TB Hospital' => 'Rural Hospital',
            'Psychiatric Hospital' => 'Rural Hospital',
            'Mission Hospital' => 'Rural Hospital',
            'Specialized Hospital' => 'Rural Hospital',
        ];

        return $mapping[$csvType] ?? 'Clinic'; // Default to Clinic if type not found
    }
}