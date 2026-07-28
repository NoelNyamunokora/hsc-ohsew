<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;
use App\Models\Province;
use Illuminate\Support\Facades\DB;

class ImportZimbabweDistrictsSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate districts table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        District::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $csvFile = public_path('zimbabwe_districts_provinces.csv');

        if (!file_exists($csvFile)) {
            $this->command->error("CSV file not found: $csvFile");
            return;
        }

        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Skip header row

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($file)) !== false) {
            if (empty($row[0]) || empty($row[1])) {
                continue;
            }

            $districtName = trim($row[0]);
            $provinceName = trim($row[1]);

            // Find province by name
            $province = Province::where('name', $provinceName)->first();

            if (!$province) {
                $this->command->warn("Province '$provinceName' not found for district '$districtName'. Skipping...");
                $skipped++;
                continue;
            }

            // Create district
            District::create([
                'name' => $districtName,
                'province_id' => $province->id,
            ]);

            $imported++;
        }

        fclose($file);

        $this->command->info("✓ Imported $imported districts");
        if ($skipped > 0) {
            $this->command->warn("⚠ Skipped $skipped districts due to missing provinces");
        }
    }
}
