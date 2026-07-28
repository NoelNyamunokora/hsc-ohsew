<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // User Permissions
            ['name' => 'users.view', 'description' => 'View users'],
            ['name' => 'users.create', 'description' => 'Create new users'],
            ['name' => 'users.edit', 'description' => 'Edit users'],
            ['name' => 'users.delete', 'description' => 'Delete users'],
            ['name' => 'users.approve', 'description' => 'Approve pending users'],

            // Incident Permissions
            ['name' => 'incidents.view', 'description' => 'View incidents'],
            ['name' => 'incidents.create', 'description' => 'Report incidents'],
            ['name' => 'incidents.edit', 'description' => 'Edit incidents'],
            ['name' => 'incidents.verify', 'description' => 'Verify incidents'],
            ['name' => 'incidents.escalate', 'description' => 'Escalate incidents'],

            // Investigation Permissions
            ['name' => 'investigations.view', 'description' => 'View investigations'],
            ['name' => 'investigations.create', 'description' => 'Create investigations'],
            ['name' => 'investigations.edit', 'description' => 'Edit investigations'],
            ['name' => 'investigations.approve', 'description' => 'Approve investigations'],

            // Claims Permissions
            ['name' => 'claims.view', 'description' => 'View claims'],
            ['name' => 'claims.create', 'description' => 'Create claims'],
            ['name' => 'claims.edit', 'description' => 'Edit claims'],
            ['name' => 'claims.approve', 'description' => 'Approve claims'],

            // Medical Permissions
            ['name' => 'medical.view', 'description' => 'View medical records'],
            ['name' => 'medical.create', 'description' => 'Create medical records'],
            ['name' => 'medical.edit', 'description' => 'Edit medical records'],

            // Reports Permissions
            ['name' => 'reports.view', 'description' => 'View reports'],
            ['name' => 'reports.export', 'description' => 'Export reports'],
            ['name' => 'reports.generate', 'description' => 'Generate reports'],

            // Role & Permission Permissions
            ['name' => 'roles.view', 'description' => 'View roles'],
            ['name' => 'roles.create', 'description' => 'Create roles'],
            ['name' => 'roles.edit', 'description' => 'Edit roles'],
            ['name' => 'roles.delete', 'description' => 'Delete roles'],
            ['name' => 'permissions.view', 'description' => 'View permissions'],
            ['name' => 'permissions.create', 'description' => 'Create permissions'],
            ['name' => 'permissions.edit', 'description' => 'Edit permissions'],
            ['name' => 'permissions.delete', 'description' => 'Delete permissions'],

            // Facility Permissions
            ['name' => 'facilities.view', 'description' => 'View facilities'],
            ['name' => 'facilities.create', 'description' => 'Create facilities'],
            ['name' => 'facilities.edit', 'description' => 'Edit facilities'],

            // Dashboard Permissions
            ['name' => 'dashboard.national', 'description' => 'Access national dashboard'],
            ['name' => 'dashboard.provincial', 'description' => 'Access provincial dashboard'],
            ['name' => 'dashboard.supervisor', 'description' => 'Access supervisor dashboard'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission['name']]);
        }

        // Create roles
        $roles = [
            'National Administrator',
            'Provincial Administrator',
            'District Administrator',
            'Supervisor',
            'Medical Practitioner',
            'District Medical Officer', // Added for DMO users
            'Provincial Medical Director',
            'HR Officer',
            'Investigator',
            'NSSA Claims Officer',
            'Health Worker',
            'Occupational Health Officer',
            'HSC Desk Officer',
            'Director of HR',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    private function assignPermissionsToRoles(): void
    {
        // National Administrator - Full access
        $nationalAdminRole = Role::firstOrCreate(['name' => 'National Administrator']);
        $nationalAdminRole->syncPermissions(Permission::all());

        // Provincial Administrator - Provincial-level access
        $provAdminRole = Role::firstOrCreate(['name' => 'Provincial Administrator']);
        $provAdminRole->syncPermissions(Permission::whereIn('name', [
            'users.view', 'users.edit',
            'incidents.view',
            'reports.view', 'reports.export',
            'roles.view', 'permissions.view',
        ])->pluck('name')->toArray());

        // District Administrator - Facility-level access
        $districtAdminRole = Role::firstOrCreate(['name' => 'District Administrator']);
        $districtAdminRole->syncPermissions(Permission::whereIn('name', [
            'users.view', 'users.create', 'users.edit', 'users.approve',
            'incidents.view', 'incidents.verify',
            'claims.view', 'claims.create', 'claims.edit',
            'medical.view', 'medical.create',
            'reports.view', 'reports.export',
            'facilities.view', 'facilities.edit',
            'investigations.view', 'investigations.create', 'investigations.edit',
        ])->pluck('name')->toArray());

        // Supervisor - Verification officer only
        $supervisorRole = Role::firstOrCreate(['name' => 'Supervisor']);
        $supervisorRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view', 'incidents.edit', 'incidents.verify',
            'medical.view',
            'reports.view',
        ])->pluck('name')->toArray());

        // Medical Practitioner (Doctor)
        $medicalRole = Role::firstOrCreate(['name' => 'Medical Practitioner']);
        $medicalRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view',
            'medical.view', 'medical.create', 'medical.edit',
            'reports.view', 'reports.generate',
            'dashboard.national',
        ])->pluck('name')->toArray());

        // District Medical Officer (DMO - Administrative role)
        $dmoRole = Role::firstOrCreate(['name' => 'District Medical Officer']);
        $dmoRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view',
            'medical.view', 'medical.edit',
            'reports.view', 'reports.export', 'reports.generate',
            'facilities.view',
            'users.view',
            'dashboard.national',
        ])->pluck('name')->toArray());

        // Provincial Medical Director
        $pmdRole = Role::firstOrCreate(['name' => 'Provincial Medical Director']);
        $pmdRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view',
            'medical.view', 'medical.edit',
            'reports.view', 'reports.export',
        ])->pluck('name')->toArray());

        // HR Officer
        $hrRole = Role::firstOrCreate(['name' => 'HR Officer']);
        $hrRole->syncPermissions(Permission::whereIn('name', [
            'users.view',
            'incidents.view',
            'claims.view', 'claims.create', 'claims.edit',
            'reports.view',
        ])->pluck('name')->toArray());

        // Director of HR (Ministry HR)
        $ministryHrRole = Role::firstOrCreate(['name' => 'Director of HR']);
        $ministryHrRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view',
            'reports.view', 'reports.export',
        ])->pluck('name')->toArray());

        // Investigator
        $investigatorRole = Role::firstOrCreate(['name' => 'Investigator']);
        $investigatorRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view',
            'investigations.view', 'investigations.create', 'investigations.edit',
            'reports.view',
        ])->pluck('name')->toArray());

        // NSSA Claims Officer
        $nssaRole = Role::firstOrCreate(['name' => 'NSSA Claims Officer']);
        $nssaRole->syncPermissions(Permission::whereIn('name', [
            'claims.view', 'claims.edit', 'claims.approve',
            'reports.view', 'reports.export',
        ])->pluck('name')->toArray());

        // HSC Desk Officer
        $hscRole = Role::firstOrCreate(['name' => 'HSC Desk Officer']);
        $hscRole->syncPermissions(Permission::whereIn('name', [
            'incidents.view',
            'claims.view', 'claims.edit',
            'reports.view',
        ])->pluck('name')->toArray());

        // Health Worker
        $workerRole = Role::firstOrCreate(['name' => 'Health Worker']);
        $workerRole->syncPermissions(Permission::whereIn('name', [
            'incidents.create', 'incidents.view',
        ])->pluck('name')->toArray());

        // Occupational Health Officer
        $ohRole = Role::firstOrCreate(['name' => 'Occupational Health Officer']);
        $ohRole->syncPermissions(Permission::whereIn('name', [
            'medical.view', 'medical.create', 'medical.edit',
            'reports.view', 'reports.generate',
        ])->pluck('name')->toArray());
    }
}
