# Incident Reporting - Final Supervisor Selection Flow

## How It Works

### Registration Flow (Background)
When a user registers:
1. They select a Designation (e.g., "Matron (Maternity)", "Sister-in-Charge", etc.)
2. They select a Facility (e.g., Tafara)
3. They select a Department (e.g., Maternity)
4. If the designation is supervisory, they're assigned the "Supervisor" role
5. Their user record is saved with `facility_id`, `department_id`, and `designation_id`

### Incident Reporting Flow (User-Controlled)

**Step 1: Select Facility Type**
- Choose Central Hospital, Provincial Hospital, District Hospital, etc.

**Step 2: Select Location**
- Select Province → District → Facility

**Step 3: Select Department**
- Choose which department the incident occurred in
- Form loads all designations linked to that department

**Step 4: Select Supervisor Designation** ⭐
- Shows all hierarchical levels for that department
- Example: For Maternity, shows: "Senior Midwife", "Sister-in-Charge (Maternity)", "Matron (Maternity)"
- User selects the designation level of their direct supervisor

**Step 5: Select Your Supervisor** ⭐
- After designation selected, form queries for all users who match:
  - Same facility
  - Same department
  - Same designation
  - Have "Supervisor" role
  - Status is "active"
- Shows list of supervisors by name
- **User manually selects their actual immediate supervisor**

**Step 6: Submit Incident**
- Incident is created with:
  - `assigned_supervisor_id` → Links to supervisor user
  - `designation_id` → Stores supervisor's designation
  - `supervisor_first_name` & `supervisor_last_name` → Stores supervisor's name
  - `facility_id`, `department_id` → Stores where incident occurred
- Supervisor is notified
- Incident appears in supervisor's portal for verification

## Data Query Logic

```php
// Find supervisors matching:
User::where('status', 'active')
    ->where('facility_id', $selected_facility)
    ->where('department_id', $selected_department)
    ->where('designation_id', $selected_designation)
    ->whereHas('roles', fn($q) => $q->where('name', 'Supervisor'))
    ->get()
```

## Example: Makanaka (Test User)

- **Name**: Makanaka Soraidema
- **Email**: supervisor@hsc.org.zw
- **Facility**: Tafara (ID: 626)
- **Department**: Maternity (ID: 14)
- **Designation**: Matron (Maternity) (ID: 34)
- **Role**: Supervisor

### To Report Incident to Makanaka:
1. Select Facility Type → (any type)
2. Select Facility → "Tafara"
3. Select Department → "Maternity"
4. Select Supervisor Designation → "Matron (Maternity)"
5. **Makanaka will appear in the supervisor dropdown**
6. Select Makanaka
7. Submit → Incident assigned to Makanaka
8. Makanaka sees incident in their portal

## Key Changes

1. **Removed DepartmentSupervisor dependency** for form display
   - Old: Required supervisor to have DepartmentSupervisor record
   - New: Query user directly by facility + department + designation

2. **Direct user query approach**
   - More intuitive
   - Works with any supervisor who has the right attributes
   - No need for separate assignment table for display

3. **Supervisor control**
   - User manually selects their actual supervisor
   - No auto-assignment
   - Prevents incidents going to wrong person

## Troubleshooting

If supervisor not showing in dropdown:
- ✓ Check they registered with Supervisor role
- ✓ Check they're in same facility as incident
- ✓ Check they're in same department as incident  
- ✓ Check they selected the correct designation
- ✓ Check their account status is "active"

## Database Tables Used

- `users` - Stores supervisor info (facility_id, department_id, designation_id, status)
- `incidents` - Stores incident info (assigned_supervisor_id, designation_id, etc.)
- `model_has_roles` - Links users to "Supervisor" role
- `designations` - Stores designation types and hierarchy levels
- `departments` - Stores department information
- `facilities` - Stores facility information
