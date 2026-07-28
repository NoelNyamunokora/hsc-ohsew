<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SetupMedicalRoles extends Command
{
    protected $signature = 'setup:medical-roles';
    protected $description = 'Create Medical Doctor and District Medical Officer roles with their associated permissions';

    public function handle()
    {
        $this->info('Creating medical roles and permissions...');

        // Create roles
        $medicalDoctorRole = Role::firstOrCreate(['name' => 'Medical Doctor', 'guard_name' => 'web']);
        $dmoRole = Role::firstOrCreate(['name' => 'District Medical Officer', 'guard_name' => 'web']);

        // Create permissions for Medical Doctor
        $medicalDoctorPermissions = [
            'view_incidents',
            'assess_patient',
            'upload_medical_report',
            'view_clinical_assessment',
        ];

        foreach ($medicalDoctorPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            $medicalDoctorRole->givePermissionTo($permission);
        }

        // Create permissions for DMO (has all medical doctor permissions plus more)
        $dmoPermissions = array_merge($medicalDoctorPermissions, [
            'perform_dmo_assessment',
            'assign_clinical_assessment',
            'view_dmo_dashboard',
            'manage_district_assessments',
        ]);

        foreach ($dmoPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            $dmoRole->givePermissionTo($permission);
        }

        $this->info('✓ Medical Doctor role created with ' . count($medicalDoctorPermissions) . ' permissions');
        $this->info('✓ District Medical Officer role created with ' . count($dmoPermissions) . ' permissions');
        $this->info('Medical roles and permissions setup completed successfully!');

        return Command::SUCCESS;
    }
}
