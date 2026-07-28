<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Province;
use App\Models\District;
use App\Models\FacilityType;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportFacilitiesFromExcelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = database_path('seeders/data/Facilities.xlsx');

        if (!file_exists($filePath)) {
            $this->command->error('Excel file not found: ' . $filePath);
            return;
        }

        $this->command->info('Reading Excel file...');

        // Load the Excel file
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        // Get header row (first row)
        $headers = array_shift($rows);

        $this->command->info('Found ' . count($rows) . ' rows to process.');
        $this->command->info('Headers: ' . implode(', ', $headers));

        $imported = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($rows as $index => $row) {
            try {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Map columns (adjust indices based on your Excel structure)
                // Assuming: Province | District | Facility | Type | Ownership | Location | Level
                $provinceName = trim($row[0] ?? '');
                $districtName = trim($row[1] ?? '');
                $facilityName = trim($row[2] ?? '');
                $facilityType = trim($row[3] ?? '');
                $ownership = strtolower(trim($row[4] ?? ''));
                $location = trim($row[5] ?? '');
                $level = strtolower(trim($row[6] ?? ''));

                // Skip if facility name is empty
                if (empty($facilityName)) {
                    $skipped++;
                    continue;
                }

                // Find or skip province
                $province = Province::where('name', 'LIKE', '%' . $provinceName . '%')->first();
                if (!$province && !empty($provinceName)) {
                    $this->command->warn("Province not found: {$provinceName} (row " . ($index + 2) . ")");
                }

                // Find or skip district
                $district = District::where('name', 'LIKE', '%' . $districtName . '%')->first();
                if (!$district && !empty($districtName)) {
                    $this->command->warn("District not found: {$districtName} (row " . ($index + 2) . ")");
                }

                // Find or create facility type
                $facilityTypeRecord = null;
                if (!empty($facilityType)) {
                    $facilityTypeRecord = FacilityType::firstOrCreate(
                        ['name' => $facilityType],
                        ['description' => 'Imported from Excel']
                    );
                } else {
                    // Default facility type
                    $facilityTypeRecord = FacilityType::where('name', 'Health Center')->first();
                    if (!$facilityTypeRecord) {
                        $facilityTypeRecord = FacilityType::first();
                    }
                }

                // Normalize ownership
                $ownershipValues = ['government', 'mission', 'private', 'council', 'other'];
                if (!in_array($ownership, $ownershipValues)) {
                    if (stripos($ownership, 'gov') !== false) {
                        $ownership = 'government';
                    } elseif (stripos($ownership, 'mission') !== false || stripos($ownership, 'church') !== false) {
                        $ownership = 'mission';
                    } elseif (stripos($ownership, 'private') !== false) {
                        $ownership = 'private';
                    } elseif (stripos($ownership, 'council') !== false || stripos($ownership, 'municipality') !== false) {
                        $ownership = 'council';
                    } else {
                        $ownership = 'other';
                    }
                }

                // Normalize level
                $levelValues = ['primary', 'secondary', 'tertiary'];
                if (!in_array($level, $levelValues)) {
                    if (stripos($level, 'primary') !== false || stripos($level, '1') !== false) {
                        $level = 'primary';
                    } elseif (stripos($level, 'secondary') !== false || stripos($level, '2') !== false) {
                        $level = 'secondary';
                    } elseif (stripos($level, 'tertiary') !== false || stripos($level, '3') !== false || stripos($level, 'central') !== false) {
                        $level = 'tertiary';
                    } else {
                        $level = 'primary'; // default
                    }
                }

                // Create or update facility
                Facility::updateOrCreate(
                    ['name' => $facilityName],
                    [
                        'facility_type_id' => $facilityTypeRecord->id,
                        'province_id' => $province->id ?? null,
                        'district_id' => $district->id ?? null,
                        'ownership' => $ownership,
                        'level' => $level,
                        'location_details' => $location,
                        'is_active' => true,
                    ]
                );

                $imported++;

                if ($imported % 10 == 0) {
                    $this->command->info("Processed {$imported} facilities...");
                }

            } catch (\Exception $e) {
                $errors++;
                $this->command->error("Error on row " . ($index + 2) . ": " . $e->getMessage());
            }
        }

        $this->command->info("\n=== Import Complete ===");
        $this->command->info("✓ Imported: {$imported}");
        $this->command->info("⊘ Skipped: {$skipped}");
        $this->command->error("✗ Errors: {$errors}");
    }
}
