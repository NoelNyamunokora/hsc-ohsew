<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\District;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $dmo = User::where('email', 'dmo@hsc.org.zw')->first();
        $pmd = User::where('email', 'pmd@hsc.org.zw')->first();

        echo "\n=== CHECKING DMO AND PMD PROVINCES ===\n\n";

        if(!$dmo) {
            echo "✗ DMO user not found (email: dmo@hsc.org.zw)\n";
        } else {
            echo "✓ DMO found\n";
            echo "  - Email: " . $dmo->email . "\n";
            echo "  - District ID: " . ($dmo->district_id ?? 'NULL') . "\n";
            echo "  - Province ID: " . ($dmo->province_id ?? 'NULL') . "\n";
            echo "  - Status: " . $dmo->status . "\n";
            echo "  - Roles: " . implode(', ', $dmo->getRoleNames()->toArray()) . "\n";
            
            if($dmo->district_id) {
                $district = District::find($dmo->district_id);
                if($district) {
                    echo "  - District Name: " . $district->name . "\n";
                    echo "  - District's Province ID: " . $district->province_id . "\n";
                }
            }
        }

        if(!$pmd) {
            echo "\n✗ PMD user not found (email: pmd@hsc.org.zw)\n";
        } else {
            echo "\n✓ PMD found\n";
            echo "  - Email: " . $pmd->email . "\n";
            echo "  - District ID: " . ($pmd->district_id ?? 'NULL') . "\n";
            echo "  - Province ID: " . ($pmd->province_id ?? 'NULL') . "\n";
            echo "  - Status: " . $pmd->status . "\n";
            echo "  - Roles: " . implode(', ', $pmd->getRoleNames()->toArray()) . "\n";
        }

        if($dmo && $pmd) {
            echo "\n=== PROVINCE COMPARISON ===\n";
            $dmoProvinceId = $dmo->district_id ? (District::find($dmo->district_id)?->province_id) : null;
            echo "DMO's Province ID: " . ($dmoProvinceId ?? 'NULL') . "\n";
            echo "PMD's Province ID: " . ($pmd->province_id ?? 'NULL') . "\n";
            
            if($dmoProvinceId && $pmd->province_id && $dmoProvinceId == $pmd->province_id) {
                echo "\n✓ SUCCESS: Both in SAME PROVINCE (" . $dmoProvinceId . ")\n";
                echo "✓ Escalation SHOULD work\n";
            } else {
                echo "\n✗ ERROR: Different provinces or missing data\n";
                echo "✗ Escalation WILL FAIL\n";
                if(!$dmoProvinceId) echo "  - DMO has no province assignment\n";
                if(!$pmd->province_id) echo "  - PMD has no province assignment\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is just a debug migration, nothing to reverse
    }
};
