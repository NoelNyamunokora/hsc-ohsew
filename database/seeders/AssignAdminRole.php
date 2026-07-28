<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignAdminRole extends Seeder
{
    public function run(): void
    {
        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        $user = User::where('email', 'admin@hsc.org.zw')->first();
        if ($user) {
            $user->syncRoles(['National Administrator']);
            $this->command->info('Role assigned to admin user');
        } else {
            $this->command->error('Admin user not found');
        }
    }
}
