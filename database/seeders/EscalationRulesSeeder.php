<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EscalationRule;
use App\Models\FacilityType;
use App\Models\Designation;
use Illuminate\Support\Facades\DB;

class EscalationRulesSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== SEEDING ESCALATION RULES ===\n";

        // Get facility types
        $facilityTypes = FacilityType::all();

        if ($facilityTypes->isEmpty()) {
            echo "⚠️  No facility types found. Skipping seeder.\n";
            return;
        }

        // Common designations that might exist (fallback to generic if not)
        $designations = Designation::pluck('id')->take(3)->toArray();

        if (empty($designations)) {
            echo "⚠️  No designations found. Creating sample rules without designations.\n";
        }

        $count = 0;

        // Create escalation rules for each facility type
        foreach ($facilityTypes as $type) {
            // Level 0 -> Level 1 (escalate after 48 hours)
            $existing = EscalationRule::where('facility_type_id', $type->id)
                ->where('escalation_level', 1)
                ->first();

            if (!$existing) {
                EscalationRule::create([
                    'facility_type_id' => $type->id,
                    'escalation_level' => 1,
                    'designation_id' => $designations[0] ?? null,
                    'hours_before_escalation' => 48,
                ]);
                $count++;
            }

            // Level 1 -> Level 2
            $existing = EscalationRule::where('facility_type_id', $type->id)
                ->where('escalation_level', 2)
                ->first();

            if (!$existing) {
                EscalationRule::create([
                    'facility_type_id' => $type->id,
                    'escalation_level' => 2,
                    'designation_id' => $designations[1] ?? null,
                    'hours_before_escalation' => 48,
                ]);
                $count++;
            }

            // Level 2 -> Level 3
            $existing = EscalationRule::where('facility_type_id', $type->id)
                ->where('escalation_level', 3)
                ->first();

            if (!$existing) {
                EscalationRule::create([
                    'facility_type_id' => $type->id,
                    'escalation_level' => 3,
                    'designation_id' => $designations[2] ?? null,
                    'hours_before_escalation' => 48,
                ]);
                $count++;
            }

            echo "✓ Created escalation rules for {$type->name}\n";
        }

        echo "✓ Seeded {$count} escalation rules\n";
        echo "=== SEEDING COMPLETE ===\n\n";
    }
}
