<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\District;

$dmo = User::where('email', 'dmo@hsc.org.zw')->first();
$pmd = User::where('email', 'pmd@hsc.org.zw')->first();

echo "=== DMO AND PMD PROVINCE CHECK ===\n\n";

echo "DMO Details:\n";
if($dmo) {
    echo "  Email: " . $dmo->email . "\n";
    echo "  District ID: " . $dmo->district_id . "\n";
    echo "  Province ID: " . $dmo->province_id . "\n";
    echo "  Status: " . $dmo->status . "\n";
    echo "  Roles: " . implode(', ', $dmo->getRoleNames()->toArray()) . "\n";
    if($dmo->district_id) {
        $district = District::find($dmo->district_id);
        if($district) {
            echo "  District Name: " . $district->name . "\n";
            echo "  District's Province ID: " . $district->province_id . "\n";
        }
    }
} else {
    echo "  NOT FOUND\n";
}

echo "\nPMD Details:\n";
if($pmd) {
    echo "  Email: " . $pmd->email . "\n";
    echo "  District ID: " . $pmd->district_id . "\n";
    echo "  Province ID: " . $pmd->province_id . "\n";
    echo "  Status: " . $pmd->status . "\n";
    echo "  Roles: " . implode(', ', $pmd->getRoleNames()->toArray()) . "\n";
} else {
    echo "  NOT FOUND\n";
}

if($dmo && $pmd) {
    echo "\n=== PROVINCE COMPARISON ===\n";
    $dmoProvinceId = $dmo->district_id ? District::find($dmo->district_id)?->province_id : null;
    echo "DMO's Province ID (from district): " . ($dmoProvinceId ?? 'NULL') . "\n";
    echo "PMD's Province ID: " . $pmd->province_id . "\n";
    
    if($dmoProvinceId && $pmd->province_id && $dmoProvinceId == $pmd->province_id) {
        echo "\n✓ SUCCESS: Both are in the SAME PROVINCE\n";
        echo "✓ Escalation should work!\n";
    } else {
        echo "\n✗ ERROR: Different provinces or missing data\n";
        echo "✗ Escalation will fail\n";
    }
}
?>
