<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // =============================================
        // 1. Define All Permissions
        // =============================================
        $permissions = [
            // Incident permissions
            'view own incidents',
            'create incidents',
            'verify incidents',
            'escalate incidents',
            'view all incidents',

            // Medical permissions
            'perform medical assessments',
            'view medical assessments',
            'issue return-to-work certificates',

            // Investigation permissions
            'create investigations',
            'view investigations',
            'assign investigations',

            // Claims & Compensation
            'submit claims',
            'process claims',
            'view claims',

            // Occupational Health
            'manage exposure incidents',
            'track pep',
            'manage medical surveillance',
            'manage occupational diseases',

            // HR & Employee Records
            'manage employee records',
            'manage leave',
            'view hr reports',

            // Reporting & Dashboards
            'view facility reports',
            'view provincial reports',
            'view national reports',

            // System Administration
            'manage users',
            'approve user accounts',
            'assign roles',
            'manage facilities',
            'system configuration',
        ];

        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }

        // =============================================
        // 2. Create Roles & Assign Permissions
        // =============================================

        // National Administrator (HSC Super Admin)
        $nationalAdmin = Role::create(['name' => 'National Administrator']);
        $nationalAdmin->givePermissionTo(Permission::all());

        // Provincial Medical Director (PMD)
        $pmd = Role::create(['name' => 'Provincial Medical Director']);
        $pmd->givePermissionTo([
            'view all incidents', 'escalate incidents',
            'view investigations', 'view claims',
            'view provincial reports', 'view medical assessments',
        ]);

        // District Medical Officer (DMO)
        $dmo = Role::create(['name' => 'District Medical Officer']);
        $dmo->givePermissionTo([
            'view all incidents', 'escalate incidents',
            'view investigations', 'view claims',
            'view facility reports', 'view medical assessments',
        ]);

        // Labour Inspector (Ministry/District level)
        $labourInspector = Role::create(['name' => 'Labour Inspector']);
        $labourInspector->givePermissionTo([
            'view all incidents', 'escalate incidents',
            'view investigations', 'view claims',
            'view facility reports', 'create investigations',
        ]);

        // NSSA Officer (National Social Security Authority)
        $nssaOfficer = Role::create(['name' => 'NSSA Officer']);
        $nssaOfficer->givePermissionTo([
            'view claims', 'process claims', 'view investigations',
            'view medical assessments', 'view all incidents',
        ]);

        // Social Welfare Officer (Ministry level)
        $socialWelfareOfficer = Role::create(['name' => 'Social Welfare Officer']);
        $socialWelfareOfficer->givePermissionTo([
            'view all incidents', 'view investigations', 'view claims',
            'view medical assessments', 'manage employee records',
        ]);

        // Hospital Administrator
        $hospitalAdmin = Role::create(['name' => 'Hospital Administrator']);
        $hospitalAdmin->givePermissionTo([
            'view all incidents', 'view investigations', 'create investigations', 'assign investigations',
            'view claims', 'submit claims',
            'view facility reports', 'view medical assessments',
            'manage employee records', 'manage leave',
        ]);

        // Supervisor (Matron, Sister-in-Charge, etc.)
        $supervisor = Role::create(['name' => 'Supervisor']);
        $supervisor->givePermissionTo([
            'verify incidents', 'escalate incidents',
            'view all incidents', 'view investigations', 'assign investigations',
            'view facility reports',
        ]);

        // Medical Practitioner (Doctor)
        $doctor = Role::create(['name' => 'Medical Practitioner']);
        $doctor->givePermissionTo([
            'perform medical assessments', 'view medical assessments',
            'issue return-to-work certificates', 'view own incidents',
        ]);

        // Occupational Health Officer
        $ohOfficer = Role::create(['name' => 'Occupational Health Officer']);
        $ohOfficer->givePermissionTo([
            'manage exposure incidents', 'track pep',
            'manage medical surveillance', 'manage occupational diseases',
            'view all incidents', 'view medical assessments',
            'view facility reports',
        ]);

        // Human Resources Officer
        $hrOfficer = Role::create(['name' => 'Human Resources Officer']);
        $hrOfficer->givePermissionTo([
            'submit claims', 'view claims', 'process claims',
            'manage employee records', 'manage leave',
            'view hr reports', 'view all incidents',
        ]);

        // Employee (basic health worker)
        $employee = Role::create(['name' => 'Employee']);
        $employee->givePermissionTo([
            'create incidents', 'view own incidents',
        ]);
    }
}