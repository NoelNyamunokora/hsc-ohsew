# Migrations & Seeders Cleanup Analysis

## MIGRATIONS TO DELETE (Destructive/Temporary)

### ❌ TRUNCATE MIGRATIONS - DELETE THESE
These truncate/delete data and should NOT be in version control:
- `2026_07_27_999992_truncate_facilities.php` - Truncates facilities table
- `2026_07_27_999994_truncate_provinces_districts.php` - Truncates provinces/districts
- `2026_07_27_999998_truncate_facilities_table.php` - Truncates facilities again

### ❌ ONE-TIME SETUP MIGRATIONS - DELETE THESE
These were used for development/debugging only:
- `2026_07_27_999991_reseed_facility_types.php` - One-time reseed
- `2026_07_27_999999_create_test_admin_user.php` - Creates test user (use seeder instead)
- `2026_07_29_000000_debug_user_provinces.php` - Debug migration

### ❌ TEMPORARY FIXES - DELETE THESE
These were data cleanup operations:
- `2026_07_27_999993_make_code_nullable_in_provinces_districts.php` - One-time fix
- `2026_07_27_999995_seed_facility_types.php` - One-time seeding (move to seeder)
- `2026_07_27_999997_add_ec_number_to_users_table.php` - Development field

**Total to delete: 9 migrations**

---

## MIGRATIONS TO KEEP ✅

All remaining migrations are schema definition migrations and should be kept:
- All `create_*_table.php` files (58 total)
- All `add_*_fields_to_*_table.php` files (column additions)
- All schema modifications that are part of the permanent app structure

---

## SEEDERS TO DELETE ❌

### Test/Diagnostic Seeders - DELETE
- `CleanupTestUsersSeeder.php` - Cleanup only
- `DiagnoseDistrictMatching.php` - Diagnostic tool
- `DiagnosticIncidentsSupervisorsSeeder.php` - Diagnostic only
- `DiagnosticProvincesDistrictsSeeder.php` - Diagnostic only
- `IncidentsTestDataSeeder.php` - Test data for development

### Duplicate/Obsolete Seeders - DELETE
- `ImportFacilitiesFromCsvSeeder.php` - Use ImportDistrictsAndFacilitiesSeeder instead
- `ImportFacilitiesFromExcelSeeder.php` - Use ImportDistrictsAndFacilitiesSeeder instead
- `ImportHealthFacilitiesSeeder.php` - Duplicate of ImportDistrictsAndFacilitiesSeeder
- `ImportProvincesAndDistrictsSeeder.php` - Merged into ImportDistrictsAndFacilitiesSeeder
- `ImportZimbabweDistrictsSeeder.php` - Merged into ImportDistrictsAndFacilitiesSeeder
- `DistrictsSeeder.php` - Old version, use ImportDistrictsAndFacilitiesSeeder
- `FacilitiesSeeder.php` - Old version, use ImportDistrictsAndFacilitiesSeeder
- `ProvincesSeeder.php` - Old version, use ImportDistrictsAndFacilitiesSeeder
- `ComprehensiveSupervisorAssignmentSeeder.php` - Duplicate/old version
- `UpdateDesignationHierarchySeeder.php` - One-time update

**Total to delete: 15 seeders**

---

## SEEDERS TO KEEP ✅

### Essential System Seeders - KEEP
- `RolesAndPermissionsSeeder.php` - ✅ Creates all roles and permissions (critical)
- `FacilityTypesSeeder.php` - ✅ Creates facility types (system)
- `DepartmentsSeeder.php` - ✅ Creates departments (system)
- `DesignationsSeeder.php` - ✅ Creates job designations (system)
- `DepartmentDesignationSeeder.php` - ✅ Maps departments to designations
- `EscalationRulesSeeder.php` - ✅ Escalation workflow rules

### Data Import Seeders - KEEP
- `ImportDistrictsAndFacilitiesSeeder.php` - ✅ Imports 1,162 facilities from CSV
- `SetupDmoAndPmdUsers.php` - ✅ Creates test DMO/PMD users for workflow testing

### Administrative Seeders - KEEP
- `SuperAdminSeeder.php` - ✅ Creates initial super admin user
- `AssignAdminRole.php` - ✅ Assigns admin role
- `RolePermissionSeeder.php` - ✅ Links roles to permissions
- `SupervisoryHierarchySeeder.php` - ✅ Creates supervision structure

### Supporting Seeders - KEEP (if still used)
- `DatabaseSeeder.php` - ✅ Main seeder file (orchestrator)
- `AddMissingDepartmentsAndHierarchiesSeeder.php` - ✅ Fills in missing data
- `DepartmentSupervisorsSeeder.php` - ✅ Assigns supervisors to departments
- `AssignTestSupervisorsToFacilities.php` - ✅ Test data for workflow

---

## RECOMMENDED ACTIONS

### Step 1: Delete Destructive Migrations
```bash
# Remove truncate and temporary migrations
Remove: 2026_07_27_999992_truncate_facilities.php
Remove: 2026_07_27_999994_truncate_provinces_districts.php
Remove: 2026_07_27_999998_truncate_facilities_table.php
Remove: 2026_07_27_999991_reseed_facility_types.php
Remove: 2026_07_27_999999_create_test_admin_user.php
Remove: 2026_07_29_000000_debug_user_provinces.php
Remove: 2026_07_27_999993_make_code_nullable_in_provinces_districts.php
Remove: 2026_07_27_999995_seed_facility_types.php
Remove: 2026_07_27_999997_add_ec_number_to_users_table.php
```

### Step 2: Delete Duplicate/Old Seeders
```bash
Remove: CleanupTestUsersSeeder.php
Remove: DiagnoseDistrictMatching.php
Remove: DiagnosticIncidentsSupervisorsSeeder.php
Remove: DiagnosticProvincesDistrictsSeeder.php
Remove: IncidentsTestDataSeeder.php
Remove: ImportFacilitiesFromCsvSeeder.php
Remove: ImportFacilitiesFromExcelSeeder.php
Remove: ImportHealthFacilitiesSeeder.php
Remove: ImportProvincesAndDistrictsSeeder.php
Remove: ImportZimbabweDistrictsSeeder.php
Remove: DistrictsSeeder.php
Remove: FacilitiesSeeder.php
Remove: ProvincesSeeder.php
Remove: ComprehensiveSupervisorAssignmentSeeder.php
Remove: UpdateDesignationHierarchySeeder.php
```

### Step 3: Update DatabaseSeeder.php
Keep only essential seeders in the call() method:
```php
// Only call these
$this->call([
    RolesAndPermissionsSeeder::class,
    FacilityTypesSeeder::class,
    DepartmentsSeeder::class,
    DesignationsSeeder::class,
    DepartmentDesignationSeeder::class,
    EscalationRulesSeeder::class,
    SupervisoryHierarchySeeder::class,
    SuperAdminSeeder::class,
    ImportDistrictsAndFacilitiesSeeder::class,
    SetupDmoAndPmdUsers::class,
]);
```

### Step 4: Create Developer Setup Guide
Document how to reset database:
```bash
# For fresh development database
php artisan migrate:fresh --seed

# This automatically runs all migrations then seeds with DatabaseSeeder
```

---

## Summary

**Migrations:**
- ✅ Keep: ~51 schema definition migrations
- ❌ Delete: 9 destructive/temporary migrations

**Seeders:**
- ✅ Keep: 16 essential seeders
- ❌ Delete: 15 duplicate/old/diagnostic seeders

**Total cleanup:**
- 24 files to remove
- Result: Cleaner, production-ready codebase
- New developers can run `php artisan migrate:fresh --seed` and have a working system
