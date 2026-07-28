# Incident-Linked Worker Assistance Workflow

## Overview
All worker assistance records (leaves, compensation claims, etc.) are now centrally linked to the incident that triggered them. This ensures complete traceability and prevents orphaned records.

## Data Model Changes

### 1. InjuryLeave Model (Made Incident Required)
**Before:** `incident_id` was nullable  
**After:** `incident_id` is NOT NULL (required)

```
Migration: 2026_07_28_000002_make_incident_id_required_in_injury_leaves.php
```

**Effect:** Every leave record MUST be associated with an incident. Orphaned leaves cannot exist.

### 2. New Claim-to-Leave Link
**New Field:** `claim_id` added to `injury_leaves` table  
**Relationship:** One leave can have one claim (optional)

```
Migration: 2026_07_28_000003_add_claim_id_to_injury_leaves.php
```

**Relationships Created:**
- `Incident` → `hasMany(InjuryLeaves)` (one incident can have multiple leaves)
- `InjuryLeave` → `belongsTo(Claim)` (each leave can be linked to one compensation claim)
- `Claim` → `belongsTo(Incident)` (already existed, stays required)

## Workflow Overview

### Step 1: Supervisor Reports Incident
- Supervisor creates incident with worker details, injury type, dates
- Incident gets unique ID and status = `submitted`

### Step 2: HR Officer Reviews Incident
- HR officer views incident in "All Incidents" or categorized lists
- Reviews supervisor verification, medical reports, documents
- **Decides:** Can we initiate leave and/or compensation?

### Step 3: HR Creates Leave from Incident View
**When HR Officer clicks "Initiate Leave & Claim" on an incident:**

1. Form appears with incident pre-loaded
2. HR enters:
   - Leave start date
   - Leave end date (optional for ongoing)
   - Leave type (compensatory sick leave)
   - Notes on leave history
3. HR enters compensation details:
   - Compensation type (temporary_disability, permanent_disability, medical_expenses, income_replacement)
   - Compensation amount
   - Claim notes
4. System creates:
   - **InjuryLeave** record with `incident_id` set to current incident
   - **Claim** record with `incident_id` set to current incident
   - **Links them:** Leave.`claim_id` = Claim.id

### Step 4: Complete Audit Trail
Every record now has full traceability:

```
Incident #2 (July 28, 2026)
├── Worker: Nigel Chigoya
├── Injury: Maternity complication
├── Status: hr_documents_complete
│
├── InjuryLeave #1
│   ├── incident_id = 2
│   ├── claim_id = 5
│   ├── start_date = Aug 1, 2026
│   ├── end_date = Aug 28, 2026
│   └── status = active
│
└── Claim #5 (CLM-2026-00005)
    ├── incident_id = 2
    ├── claim_number = CLM-2026-00005
    ├── compensation_type = temporary_disability
    ├── compensation_amount = 5000
    ├── wcif_form_deadline = Aug 11, 2026
    └── status = submitted
```

## Database Query Examples

### Get All Assistance for an Incident
```php
$incident = Incident::find(2);

// Get all leaves for this incident
$leaves = $incident->injuryLeaves; // Multiple leaves possible

// Get the claim for this incident
$claim = $incident->claim; // One claim per incident

// Get a specific leave's claim
$leave = $incident->injuryLeaves->first();
$claimForThisLeave = $leave->claim; // Links to compensation
```

### Find Orphaned Records (Should not exist anymore)
```php
// These queries should return empty
$orphanedLeaves = InjuryLeave::whereNull('incident_id')->get(); // 0 results
$orphanedClaims = Claim::whereNull('incident_id')->get(); // 0 results
```

### Get Worker's Complete Case File
```php
// Get all incidents for a worker
$incidents = Incident::where('reported_by_user_id', $workerId)->get();

// Get all leaves associated with this worker's incidents
$allLeaves = InjuryLeave::whereIn('incident_id', $incidents->pluck('id'))->get();

// Get all claims associated with this worker's incidents
$allClaims = Claim::whereIn('incident_id', $incidents->pluck('id'))->get();
```

## HR Dashboard Changes

### Left Sidebar Navigation - Leave Management Section
**Old (Incorrect):**
- All Leave Records
- Create Leave Record ← Creates orphaned leaves!

**New (Correct):**
- All Incidents (Create from here) ← Directs to incidents
- All Leave Records ← View-only

**Message:** "Please create leaves from specific incidents to ensure proper linking"

## Key Benefits

### 1. **Complete Traceability**
Every leave and claim links back to the original incident, creating an auditable chain of custody.

### 2. **No Orphaned Records**
Cannot create a leave without an incident (incident_id is required).

### 3. **Worker Assistance Timeline**
Can view complete worker assistance from incident → leave → claim in one place.

### 4. **Compliance**
Meets legal requirements for injury documentation and compensation tracking.

### 5. **Audit Trail**
All records are connected, making audits and investigations complete.

## Migration Steps (Required Before Using)

Run these migrations to update the database:

```bash
php artisan migrate
# Runs:
# - 2026_07_28_000002_make_incident_id_required_in_injury_leaves.php
# - 2026_07_28_000003_add_claim_id_to_injury_leaves.php
```

## API/Query Changes

### Old Way (Don't Use)
```php
// Create leave without incident (NOT POSSIBLE ANYMORE)
InjuryLeave::create([
    'user_id' => 5,
    'start_date' => '2026-08-01',
    'end_date' => '2026-08-28',
    // incident_id missing - WILL FAIL
]);
```

### New Way (Required)
```php
// Create leave FROM an incident
$incident = Incident::find(2);
$leave = InjuryLeave::create([
    'user_id' => $incident->reported_by_user_id,
    'incident_id' => $incident->id, // REQUIRED
    'start_date' => '2026-08-01',
    'end_date' => '2026-08-28',
]);

// Optionally link to claim
$claim = Claim::where('incident_id', $incident->id)->first();
if ($claim) {
    $leave->update(['claim_id' => $claim->id]);
}
```

## Notes

- The Claim model already had `incident_id` as required (good!)
- InjuryLeave is now also required (gap filled)
- Direct leave-claim link via `claim_id` allows future extensions (payment tracking, denial history, etc.)
- Future: Can add worker notification tracking to the Claim model
- Future: Can add compensation calculation automation based on leave duration

