<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupervisoryHierarchySeeder extends Seeder
{
    public function run(): void
    {
        // Ensure the "Midwife" designation exists
        $midwifeId = DB::table('designations')->insertGetId([
            'name' => 'Midwife',
            'slug' => 'midwife',
            'hierarchy_level' => 1,
            'is_supervisor' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Fetch IDs for all designations needed
        $designation = function ($name) {
            return DB::table('designations')->where('name', $name)->value('id');
        };

        $dept = function ($slug) {
            return DB::table('departments')->where('slug', $slug)->value('id');
        };

        $entries = [
            // Global
            [$designation('Nurse'),                   $designation('Sister-in-Charge'),           null],
            [$designation('Sister-in-Charge'),        $designation('Matron'),                     null],
            [$designation('Matron'),                  $designation('Hospital Administrator'),     null],
            [$designation('Medical Officer'),         $designation('Senior Medical Officer'),     null],
            [$designation('Senior Medical Officer'),  $designation('Consultant'),                 null],
            [$designation('Consultant'),              $designation('Medical Superintendent'),     null],
            // Maternity
            [$designation('Midwife'),                 $designation('Senior Midwife'),             $dept('maternity')],
            [$designation('Senior Midwife'),          $designation('Matron (Maternity)'),         $dept('maternity')],
            [$designation('Matron (Maternity)'),      $designation('Hospital Administrator'),     $dept('maternity')],
            // Outpatients
            [$designation('Sister-in-Charge (OPD)'),  $designation('Matron'),                     $dept('outpatients')],
        ];

        foreach ($entries as $entry) {
            if ($entry[0] && $entry[1]) {
                DB::table('supervisory_hierarchies')->insertOrIgnore([
                    'designation_id'          => $entry[0],
                    'superior_designation_id' => $entry[1],
                    'department_id'           => $entry[2],
                    'created_at'              => now(),
                    'updated_at'              => now(),
                ]);
            }
        }
    }
}