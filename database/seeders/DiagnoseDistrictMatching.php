<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;

class DiagnoseDistrictMatching extends Seeder
{
    /**
     * Analyze CSV districts vs database districts to identify mapping issues
     */
    public function run(): void
    {
        $this->command->info('╔════════════════════════════════════════════════╗');
        $this->command->info('║   District Matching Diagnostic Report         ║');
        $this->command->info('╚════════════════════════════════════════════════╝');
        $this->command->newLine();

        // Read CSV file
        $csvPath = database_path('seeders/data/Facilities.csv');
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found: ' . $csvPath);
            return;
        }

        $file = fopen($csvPath, 'r');
        $headers = fgetcsv($file);
        
        // Find district column
        $districtColumnIndex = null;
        foreach ($headers as $index => $header) {
            if (strtolower(trim($header)) === 'districts' || strtolower(trim($header)) === 'district') {
                $districtColumnIndex = $index;
                break;
            }
        }

        if ($districtColumnIndex === null) {
            $this->command->error('Could not find Districts/District column in CSV');
            fclose($file);
            return;
        }

        // Collect all district names from CSV
        $csvDistricts = [];
        while (($row = fgetcsv($file)) !== false) {
            $districtName = trim($row[$districtColumnIndex] ?? '');
            if (!empty($districtName)) {
                if (!isset($csvDistricts[$districtName])) {
                    $csvDistricts[$districtName] = 0;
                }
                $csvDistricts[$districtName]++;
            }
        }
        fclose($file);

        // Get all districts from database
        $dbDistricts = District::orderBy('name')->pluck('name')->toArray();

        // Sort CSV districts by frequency (most common first)
        arsort($csvDistricts);

        // Analyze matches
        $this->command->info('📊 STATISTICS');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('CSV Districts (unique): ' . count($csvDistricts));
        $this->command->info('CSV Facilities (with districts): ' . array_sum($csvDistricts));
        $this->command->info('Database Districts: ' . count($dbDistricts));
        $this->command->newLine();

        // Check matches
        $exactMatches = [];
        $fuzzyMatches = [];
        $noMatches = [];

        foreach ($csvDistricts as $csvDistrict => $count) {
            // Check exact match
            if (in_array($csvDistrict, $dbDistricts)) {
                $exactMatches[$csvDistrict] = $count;
                continue;
            }

            // Check fuzzy match (case-insensitive, contains)
            $found = false;
            foreach ($dbDistricts as $dbDistrict) {
                if (stripos($dbDistrict, $csvDistrict) !== false || stripos($csvDistrict, $dbDistrict) !== false) {
                    $fuzzyMatches[$csvDistrict] = [
                        'count' => $count,
                        'db_match' => $dbDistrict
                    ];
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $noMatches[$csvDistrict] = $count;
            }
        }

        // Report exact matches
        $this->command->info('✅ EXACT MATCHES (' . count($exactMatches) . ' districts, ' . array_sum($exactMatches) . ' facilities)');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        foreach (array_slice($exactMatches, 0, 10, true) as $district => $count) {
            $this->command->info("  ✓ {$district} ({$count} facilities)");
        }
        if (count($exactMatches) > 10) {
            $this->command->info("  ... and " . (count($exactMatches) - 10) . " more");
        }
        $this->command->newLine();

        // Report fuzzy matches
        if (count($fuzzyMatches) > 0) {
            $facilityCount = array_sum(array_column($fuzzyMatches, 'count'));
            $this->command->info('🔍 FUZZY MATCHES (' . count($fuzzyMatches) . ' districts, ' . $facilityCount . ' facilities)');
            $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->command->info('These might match with normalization rules:');
            $this->command->newLine();
            
            foreach (array_slice($fuzzyMatches, 0, 10, true) as $csvDistrict => $data) {
                $this->command->warn("  CSV: '{$csvDistrict}' ({$data['count']} facilities)");
                $this->command->info("   DB: '{$data['db_match']}'");
                $this->command->info("   Suggested rule: '{$csvDistrict}' => '{$data['db_match']}',");
                $this->command->newLine();
            }
            if (count($fuzzyMatches) > 10) {
                $this->command->info("  ... and " . (count($fuzzyMatches) - 10) . " more");
            }
            $this->command->newLine();
        }

        // Report no matches
        if (count($noMatches) > 0) {
            $this->command->error('❌ NO MATCHES (' . count($noMatches) . ' districts, ' . array_sum($noMatches) . ' facilities)');
            $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->command->error('These districts need attention:');
            $this->command->newLine();
            
            foreach (array_slice($noMatches, 0, 20, true) as $district => $count) {
                $this->command->error("  ✗ '{$district}' ({$count} facilities)");
            }
            if (count($noMatches) > 20) {
                $this->command->info("  ... and " . (count($noMatches) - 20) . " more");
            }
            $this->command->newLine();
        }

        // Generate suggested normalization rules
        $this->command->info('📝 SUGGESTED NORMALIZATION RULES');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('Add these to normalizeDistrictName() in ImportFacilitiesFromCsvSeeder:');
        $this->command->newLine();
        $this->command->line('$normalizations = [');
        
        foreach (array_slice($fuzzyMatches, 0, 20, true) as $csvDistrict => $data) {
            $this->command->line("    '{$csvDistrict}' => '{$data['db_match']}',");
        }
        
        $this->command->line('];');
        $this->command->newLine();

        // Summary
        $totalFacilities = array_sum($csvDistricts);
        $matchedFacilities = array_sum($exactMatches) + array_sum(array_column($fuzzyMatches, 'count'));
        $unmatchedFacilities = array_sum($noMatches);
        $successRate = $totalFacilities > 0 ? round(($matchedFacilities / $totalFacilities) * 100, 2) : 0;

        $this->command->info('📈 SUMMARY');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info("Total Facilities: {$totalFacilities}");
        $this->command->info("Matched (exact): " . array_sum($exactMatches) . " facilities");
        $this->command->info("Matched (fuzzy): " . array_sum(array_column($fuzzyMatches, 'count')) . " facilities");
        $this->command->error("Unmatched: {$unmatchedFacilities} facilities");
        $this->command->newLine();
        $this->command->info("Potential Success Rate: {$successRate}%");
        $this->command->newLine();

        // Recommendations
        $this->command->info('💡 RECOMMENDATIONS');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        if ($successRate >= 95) {
            $this->command->info('✓ District matching is excellent! Apply suggested rules for 100% coverage.');
        } elseif ($successRate >= 75) {
            $this->command->warn('⚠ District matching is good but can be improved. Apply suggested rules.');
        } else {
            $this->command->error('✗ District matching needs significant work. Consider:');
            $this->command->error('  1. Updating DistrictsSeeder with missing districts');
            $this->command->error('  2. Adding normalization rules for common variations');
            $this->command->error('  3. Reviewing data quality in CSV file');
        }
        
        $this->command->newLine();
    }
}
