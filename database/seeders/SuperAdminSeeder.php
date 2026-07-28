<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@hsc.org.zw'],
            [
                'first_name' => 'System',
                'last_name'  => 'Admin',
                'password'   => bcrypt('password123'),
                'organization' => 'HSC',
                'status'     => 'active',
            ]
        );

        // Assign the National Administrator role
        if (!$superAdmin->hasRole('National Administrator')) {
            $superAdmin->assignRole('National Administrator');
        }
    }
}