<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\District;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SetupDmoAndPmdUsers extends Seeder
{
    /**
     * Run the seeder.
     */
    public function run(): void
    {
        // Get or create a province
        $province = Province::orderBy('id')->first();
        if (!$province) {
            echo "❌ No provinces found. Run initial seeders first.\n";
            return;
        }

        // Get a district from the province
        $district = District::where('province_id', $province->id)->orderBy('id')->first();
        if (!$district) {
            echo "❌ No districts found in province. Run initial seeders first.\n";
            return;
        }

        echo "✓ Using Province: {$province->name} (ID: {$province->id})\n";
        echo "✓ Using District: {$district->name} (ID: {$district->id})\n\n";

        // Create or update DMO user
        $dmo = User::firstOrCreate(
            ['email' => 'dmo@hsc.org.zw'],
            [
                'first_name' => 'District',
                'last_name' => 'Medical Officer',
                'password' => Hash::make('password'),
                'organization' => 'MoHCC',
                'status' => 'active',
                'district_id' => $district->id,
                'province_id' => null,  // DMO is district-level
                'assignment_type' => 'district',
                'ec_number' => 'DMO-' . time(),
            ]
        );

        if ($dmo->wasRecentlyCreated) {
            echo "✓ Created DMO user: {$dmo->email}\n";
            echo "  - District: {$district->name}\n";
        } else {
            echo "✓ Updated existing DMO user: {$dmo->email}\n";
            // Update to ensure correct district
            $dmo->update([
                'district_id' => $district->id,
                'province_id' => null,
                'assignment_type' => 'district',
                'status' => 'active',
            ]);
            echo "  - District: {$district->name}\n";
        }

        // Sync DMO role (use existing or create)
        try {
            $dmo->syncRoles('District Medical Officer');
            echo "  - Role: District Medical Officer\n\n";
        } catch (\Exception $e) {
            echo "  - Note: District Medical Officer role may not exist yet\n\n";
        }

        // Create or update PMD user
        $pmd = User::firstOrCreate(
            ['email' => 'pmd@hsc.org.zw'],
            [
                'first_name' => 'Provincial',
                'last_name' => 'Medical Director',
                'password' => Hash::make('password'),
                'organization' => 'MoHCC',
                'status' => 'active',
                'district_id' => null,
                'province_id' => $province->id,  // PMD is province-level
                'assignment_type' => 'province',
                'ec_number' => 'PMD-' . time(),
            ]
        );

        if ($pmd->wasRecentlyCreated) {
            echo "✓ Created PMD user: {$pmd->email}\n";
            echo "  - Province: {$province->name}\n";
        } else {
            echo "✓ Updated existing PMD user: {$pmd->email}\n";
            // Update to ensure correct province
            $pmd->update([
                'district_id' => null,
                'province_id' => $province->id,
                'assignment_type' => 'province',
                'status' => 'active',
            ]);
            echo "  - Province: {$province->name}\n";
        }

        // Sync PMD role
        $pmd->syncRoles('Provincial Medical Director');
        echo "  - Role: Provincial Medical Director\n\n";

        echo "✓ Setup complete!\n";
        echo "  DMO ({$dmo->email}) is in District {$district->name}\n";
        echo "  District {$district->name} is in Province {$province->name}\n";
        echo "  PMD ({$pmd->email}) is in Province {$province->name}\n";
        echo "\n✓ DMO and PMD are in the SAME PROVINCE - escalation will work!\n";
    }
}
