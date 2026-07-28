# Workflow Safeguards & Oversight System

## Overview
To ensure no stage of the incident workflow is missed, we've implemented multiple layers of protection, validation, and alerts. This document explains each safeguard and how to use them.

---

## 1. WORKFLOW VALIDATION SERVICE

**File:** `app/Services/WorkflowValidationService.php`

### What it does:
- Defines all workflow stages with prerequisites and completion indicators
- Tracks which fields must be filled for each stage
- Identifies incomplete stages, overdue cases, and stuck incidents
- Provides workflow progress percentage and timeline

### Key Methods:

#### `hasCompletedStage($incident, $stage)`
Checks if a specific workflow stage is complete.
```php
$isComplete = WorkflowValidationService::hasCompletedStage($incident, 'pmd_review');
```

#### `getIncompleteStages($incident)`
Returns all stages that haven't been completed yet.
```php
$incomplete = WorkflowValidationService::getIncompleteStages($incident);
// Returns: stage name, required fields, dependencies, timeout days
```

#### `getOverdueStages($incident)`
Identifies stages that are past their deadline.
```php
$overdue = WorkflowValidationService::getOverdueStages($incident);
// Returns: stage, deadline, days_overdue, assigned_to user
```

#### `getNextStages($incident)`
Gets the immediate next stage(s) that can be worked on.
```php
$next = WorkflowValidationService::getNextStages($incident);
// Respects dependencies - won't return a stage if prerequisites aren't met
```

#### `getCompletionPercentage($incident)`
Returns how far through the workflow an incident is (0-100%).
```php
$completion = WorkflowValidationService::getCompletionPercentage($incident);
```

#### `getProgressTimeline($incident)`
Gets a complete timeline of all stages with completion status.
```php
$timeline = WorkflowValidationService::getProgressTimeline($incident);
// Shows: all stages, which are complete, completion timestamps
```

---

## 2. CONSOLE COMMAND FOR MONITORING

**File:** `app/Console/Commands/CheckWorkflowProgress.php`

### Usage:
```bash
# Check all overdue cases
php artisan workflow:check-progress --overdue-only

# Check specific incident
php artisan workflow:check-progress --incident-id=123

# Verbose output with details
php artisan workflow:check-progress --verbose

# Schedule this command daily
# Add to app/Console/Kernel.php:
$schedule->command('workflow:check-progress --overdue-only')
    ->dailyAt('08:00')
    ->sendOutputTo(storage_path('logs/workflow-check.log'));
```

### What it reports:
- Total incidents checked
- Number of overdue cases with stage details
- Stuck cases (incomplete for extended time)
- Responsible user assignments
- Detailed logs to `/storage/logs/workflow-check.log`

---

## 3. WORKFLOW STATUS COMPONENT (Visual Overview)

**File:** `resources/views/components/incident-workflow-status.blade.php`

### Usage in views:
```blade
<x-incident-workflow-status :incident="$incident" />
```

### Displays:
- **Progress bar** — Visual percentage completion
- **Overdue alerts** — Red alert with overdue stages and responsible users
- **Slow progress warning** — Orange alert if case is <50% complete
- **Timeline view** — All stages with checkmarks and timestamps
- **Responsible users** — Who needs to act next for incomplete stages

### Where to add it:
- Incident detail pages
- Dashboard overview sections
- Admin monitoring pages

---

## 4. PMD HANDOVER CHECKLIST COMPONENT

**File:** `resources/views/components/pmd-handover-checklist.blade.php`

### Usage in views:
```blade
<x-pmd-handover-checklist :incident="$incident" />
```

### Already integrated into:
- `resources/views/incidents/pmd-review.blade.php` (Step 6)

### Verifies:
✓ Medical Board findings received (hard copies)
✓ Findings uploaded to system  
✓ Files are legible and complete
✓ Receipt acknowledged in system
✓ Reviewed for completeness
✓ Marked as "Complete"
✓ Worker details verified
✓ Medical Board findings summary reviewed
✓ No missing documentation
✓ Ready for Ministry HR processing

### Features:
- Shows progress (X/10 items checked)
- Blocks forwarding until all items complete
- Provides clear warnings if incomplete
- Guides user through final verification step

---

## 5. INCIDENT MODEL HELPER METHODS

**File:** `app/Models/Incident.php`

### New methods added:

#### `getResponsibleUser($stage)`
Returns the user responsible for a workflow stage.
```php
$responsible = $incident->getResponsibleUser('pmd_review');
// Returns: User object for PMD assigned to this case
```

#### `getStageCompletedAt($stage)`
Returns formatted timestamp of when stage was completed.
```php
$completedAt = $incident->getStageCompletedAt('supervisor_verification');
// Returns: "27 Jul 2026 10:30" or null if not completed
```

---

## 6. WORKFLOW STAGES & TIMEOUTS

Each stage has defined timeouts and escalation rules. If a stage isn't completed by deadline:
- System logs the overdue status
- Responsible user can be notified
- Admin dashboard flags for attention

### Key timeouts:
| Stage | Timeout | Escalation |
|-------|---------|-----------|
| Supervisor Verification | 2 days | Yes |
| Medical Referral | 7 days | No |
| HR Receipt | 1 day | Yes |
| HR Document Review | 5 days | Yes |
| DMO Clinical Assessment | 5 days | Yes |
| PMD Review | 7 days | Yes |
| PMD Board Findings Upload | 14 days | Yes |
| PMD Findings Acknowledgment | 1 day | No |
| PMD Completeness Review | 3 days | Yes |
| PMD Forward to Ministry HR | 1 day | No |
| Ministry HR Processing | 5 days | Yes |

---

## 7. IMPLEMENTATION CHECKLIST

### For Developers:
- ✓ WorkflowValidationService created
- ✓ CheckWorkflowProgress command created
- ✓ Workflow Status component created
- ✓ PMD Handover Checklist component created
- ✓ Incident model helper methods added
- ✓ PMD review view updated with components

### For System Admins:
- Schedule daily workflow check: `php artisan workflow:check-progress --overdue-only`
- Configure email notifications for overdue cases
- Monitor logs at: `/storage/logs/workflow-check.log`
- Review overdue cases daily
- Use incident dashboard to spot-check progress

### For Users:
- Check "Workflow Progress" section on incident pages
- See next steps clearly labeled
- Use checklists before forwarding cases
- Follow highlighted alerts for stuck/overdue cases

---

## 8. USAGE EXAMPLES

### Check if incident is complete
```php
$timeline = WorkflowValidationService::getProgressTimeline($incident);
if ($timeline[count($timeline)-1]['completed']) {
    // Incident fully processed
}
```

### Get pending work for a user
```php
$incidents = Incident::all();
foreach ($incidents as $incident) {
    $next = WorkflowValidationService::getNextStages($incident);
    $responsible = $incident->getResponsibleUser($next->first()['stage'] ?? null);
    
    if ($responsible?->id === Auth::id()) {
        // This user has pending work
    }
}
```

### Alert for overdue cases
```php
$allIncidents = Incident::whereNull('deleted_at')->get();
foreach ($allIncidents as $incident) {
    $overdue = WorkflowValidationService::getOverdueStages($incident);
    if ($overdue->isNotEmpty()) {
        // Send notification to responsible user
    }
}
```

### Dashboard metric
```php
$incidents = Incident::whereNull('deleted_at')->get();
$avgCompletion = $incidents->average(function ($incident) {
    return WorkflowValidationService::getCompletionPercentage($incident);
});
```

---

## 9. MONITORING DASHBOARD (Recommended Addition)

### Create a new dashboard view that shows:
- Total incidents: {{ count }}
- Average completion: {{ percentage }}%
- Overdue this week: {{ count }}
- Stuck cases (>2 weeks, <50%): {{ count }}
- Next 5 overdue stages
- Top responsible users with pending cases

---

## 10. ALERTS & NOTIFICATIONS (Next Steps)

### Recommended implementations:
1. **Email notifications** — Alert responsible users when they have pending work
2. **SMS alerts** — Critical overdue cases (>7 days)
3. **Slack integration** — Daily summary to admin channel
4. **Dashboard alerts** — Prominent alerts on login
5. **Report generation** — Weekly/monthly workflow status reports

---

## Summary

These safeguards work together to:
✅ **Prevent skipped stages** — Dependencies ensure prerequisites are met
✅ **Catch delays early** — Timeout tracking and alerts
✅ **Show progress clearly** — Visual timelines and completion percentage
✅ **Guide users** — Checklists and component help at each stage
✅ **Enable monitoring** — Admin oversight and reporting tools
✅ **Track accountability** — Clear assignment of responsible users

Use these tools to ensure a smooth, complete workflow from incident reporting through administrative resolution.
