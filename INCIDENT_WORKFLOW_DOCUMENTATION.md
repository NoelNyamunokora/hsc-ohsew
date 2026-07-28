# Incident Workflow: From Logging to Provincial Level

## Executive Summary

This document describes how occupational health and safety incidents flow through the system from initial reporting by a worker or supervisor, through facility-level verification, HR processing, medical assessment, and finally escalation to provincial authorities.

---

## 1. INCIDENT LOGGING (Initial Submission)

### Who Reports?
- Workers (self-reported, public form)
- Supervisors or health & safety personnel
- Any facility staff

### Data Captured
When an incident is logged, the system records:

**Incident Core Data:**
- Incident number (auto-generated)
- Date and time of incident
- Location within facility
- Type of injury (e.g., cut, burn, exposure)
- Body part affected
- Detailed description
- Immediate actions taken
- Witnesses and their details

**Reporter Information:**
- Name, phone, email
- Whether reporter is the injured worker

**Worker Information:**
- Full name
- Employee ID
- Phone number
- Department and designation

**Facility Assignment:**
- Facility (where incident occurred)
- Department
- Supervisor (automatically assigned based on hierarchy)

### Initial Status
- Status: `submitted`
- Escalation Level: `1`
- Verification Deadline: Set (typically 48 hours)
- Created via: IncidentReport Livewire component

---

## 2. SUPERVISOR VERIFICATION PHASE

### What Supervisors Do

**Task 1: Initial Review & Verification**
- Review incident details reported
- Confirm accuracy
- Add verification notes
- Mark as verified

Changes after verification:
- Status → `verified`
- Verified by user ID recorded
- Timestamp set

**Task 2: Medical Referral Decision**
If medical attention needed:
- Mark as requiring medical referral
- Assign medical practitioner
- Status → `awaiting_medical_report`
- Worker uploads medical documentation

**Task 3: Acknowledge Medical Report**
When worker uploads documents:
- Supervisor reviews
- Adds acknowledgment notes
- Status → `acknowledged`

**Task 4: Forward to HR**
- Assign HR officer
- Create investigator assignment
- Status → `hr_acknowledged`
- Set forwarding notes

---

## 3. HR PROCESSING PHASE

### HR Officer Tasks

**Step 1: Document Review**
- Review all incident documentation
- Check leave history
- Add processing notes
- Flag missing documents if needed

**Step 2: Request Additional Documents (if needed)**
- Create list of missing documents
- Set deadline for worker
- Status → `awaiting_additional_documents`
- Worker uploads via public portal

**Step 3: Request Clinical Assessment (if needed)**
- Decide if professional medical assessment required
- Set flag: `clinical_assessment_requested`
- Timestamp recorded
- Status → `clinical_assessment_requested`

**Step 4: Forward to DMO (District Medical Officer)**
- Assign DMO for clinical assessment
- Set assessment deadline
- DMO receives notification

---

## 4. MEDICAL ASSESSMENT PHASES

### DMO (District Medical Officer)

**Clinical Assessment Task:**
- Review worker's medical condition
- Conduct examination if needed
- Document findings
- Determine fitness status
- Add assessment notes

Status changes:
- Status → `dmo_assessed`
- `clinical_assessment_completed_at` set
- Assessment recorded

### PMD (Provincial Medical Director) Review

**Step 1: Receive Case**
- PMD receives case from DMO
- Status → `pmd_review`
- Review deadline set

**Step 2: Review Medical Assessment**
- Review DMO's clinical assessment
- Request additional info if needed
- Make preliminary fitness decision
- Add review notes

**Step 3: Decision**
- Decision recorded: fitness category
- Status → `pmd_reviewed`

---

## 5. ESCALATION MECHANISM

### How Escalation Works

The system uses an automatic escalation process via the `incidents:escalate` command.

**Escalation Triggers:**
- Incident status is `submitted` OR `escalated`
- Verification deadline has passed
- Command runs (typically scheduled daily)

**Escalation Levels:**

Level 1 → Facility Supervisor
Level 2 → District/Department Head
Level 3 → Provincial Authority
Level 4 → Ministry Head Office

### Escalation Process

**Step 1: Check Supervisory Hierarchy**
- System looks up supervisory hierarchy table
- Finds designated superior of current assignee
- Searches for active user with that designation
- Checks same facility, then district, then province

**Step 2: Search Strategy**
If hierarchy doesn't yield result, falls back to escalation rules:
- Looks up facility type escalation rules
- Finds rule for next escalation level
- Searches for user with designated role at facility level or higher

**Step 3: Update Incident**
- New supervisor assigned
- Escalation level incremented
- New verification deadline set (typically +48 hours)
- Notification sent to new assignee
- Escalation history updated with:
  - Level number
  - Timestamp
  - Assigned supervisor name
  - Hours before next escalation

**Step 4: Maximum Escalation**
- If escalation reaches maximum level for facility type
- Status set to `escalated` (terminal state)
- No further automatic escalation

---

## 6. PROVINCIAL LEVEL TRACKING

### Provincial Dashboard

When incident reaches provincial level:

**Provincial Officer Can See:**
- All incidents in their province
- Incidents still in verification (status: `submitted`)
- Incidents already escalated (status: `escalated`)
- Escalated incidents awaiting provincial action

**Provincial Actions:**
- Review escalated cases
- Determine next steps (formal investigation, remedial action, etc.)
- Log provincial review notes
- Forward to ministry if needed

### Provincial Statistics Tracked
- Total facilities in province
- Total incidents reported
- Pending verifications
- Escalated incidents awaiting action
- Pending claims processing
- Active users by status

---

## 7. KEY STATUS STATES

| Status | Meaning | Actor |
|--------|---------|-------|
| submitted | Waiting for supervisor verification | Supervisor |
| verified | Supervisor verified, needs medical assessment | HR/Medical |
| awaiting_medical_report | Waiting for worker medical docs | Worker |
| acknowledged | Medical report reviewed, forwarding | Supervisor |
| hr_acknowledged | HR received case | HR Officer |
| awaiting_additional_documents | HR requesting more documents | Worker |
| clinical_assessment_requested | DMO assessment needed | DMO |
| dmo_assessed | DMO completed assessment | PMD |
| pmd_reviewed | PMD completed review | Provincial |
| escalated | Reached max escalation level | Provincial Authority |

---

## 8. SUPERVISORY HIERARCHY & ESCALATION RULES

### Supervisory Hierarchy Table
Defines:
- Current designation → Superior designation
- Department-specific or global rules
- Used for finding next escalation target

### Escalation Rules Table
Defines by facility type:
- Level number
- Designation to escalate to
- Hours before next escalation
- Conditions for escalation

### Facility Type Configuration
Each facility type has:
- Number of escalation levels
- Escalation rules for each level
- Hours between escalation attempts

---

## 9. DATA FLOW DIAGRAM

```
INCIDENT REPORTED
        ↓
   SUBMITTED (L1 - Facility Supervisor)
        ↓
   [Supervisor Verifies]
        ↓
   VERIFIED → AWAITING MEDICAL REPORT
        ↓
   [Worker Uploads Medical Docs]
        ↓
   ACKNOWLEDGED → HR ACKNOWLEDGED
        ↓
   [HR Reviews & Processes]
        ↓
   CLINICAL ASSESSMENT REQUESTED
        ↓
   [DMO Performs Assessment]
        ↓
   DMO ASSESSED → PMD REVIEW
        ↓
   [PMD Reviews]
        ↓
   PMD REVIEWED → PROVINCIAL LEVEL
        ↓
   [Auto Escalation if Deadline Passed]
        ↓
   ESCALATED (L2/L3/L4)
        ↓
   [Provincial Authority Acts]
        ↓
   RESOLVED/CLOSED
```

---

## 10. AUTOMATIC ESCALATION EXAMPLE

**Scenario:** Facility supervisor doesn't verify incident within 48 hours

**What Happens:**

1. Incident remains in `submitted` status with verification_deadline in past
2. Command `incidents:escalate` runs (scheduled)
3. System identifies overdue incidents
4. For each incident:
   - Looks up facility type escalation levels
   - Checks supervisory hierarchy for superior of current assignee
   - Or falls back to escalation rules for the facility type
   - Finds next designated supervisor (at district or provincial level)
   - Updates incident:
     - Escalation level incremented (1 → 2)
     - Status set to `escalated`
     - New supervisor assigned (district head, etc.)
     - New deadline set (+48 hours from now)
     - Escalation history logged
   - Notification sent to new supervisor

5. Process repeats if new deadline is missed (escalates further)

---

## 11. ROLES INVOLVED IN WORKFLOW

| Role | Level | Responsibilities |
|------|-------|------------------|
| Worker | Facility | Report incident, upload medical docs |
| Supervisor | Facility | Verify incident, refer for medical assessment |
| HR Officer | Facility | Process documents, request assessments |
| Investigator | Facility/District | Investigate workplace incident |
| DMO | District | Perform clinical assessment |
| PMD | Provincial | Review medical assessment |
| Provincial Officer | Provincial | Oversee escalated cases |
| Ministry HR | National | Final authority, policy enforcement |

---

## 12. KEY SYSTEM COMPONENTS

**Livewire Components:**
- `IncidentReport` - Initial incident logging form

**Controllers:**
- `SupervisorDashboardController` - Verification & actions
- `HRDashboardController` - HR processing
- `ProvincialDashboardController` - Provincial tracking
- `PublicIncidentTrackingController` - Worker portal for docs

**Commands:**
- `incidents:escalate` - Automatic escalation scheduler

**Models:**
- `Incident` - Main incident record
- `SupervisoryHierarchy` - Escalation hierarchy
- `EscalationRule` - Escalation rules by facility type

---

## 13. NOTIFICATIONS

Users are notified at key points:
- Incident assigned to them
- Incident escalated to them
- Medical report uploaded
- Additional documents requested
- Assessment completed
- Case status changes

Notification class: `IncidentEscalated`, `IncidentAssignedToSupervisor`, etc.

---

## 14. IMPORTANT NOTES

1. **No Direct Provincial Column:** Users don't have direct `province_id`. They access provincial data through their facility's province relationship.

2. **Soft Deletes:** Incidents use soft deletes - deleted incidents are marked but not removed from database.

3. **Audit Trail:** Escalation history is maintained as JSON array documenting each escalation event.

4. **Flexible Hierarchy:** Uses both supervisory hierarchy (preferred) and escalation rules (fallback) for flexibility.

5. **Deadline Enforcement:** All deadlines are enforced via the scheduled escalation command, not real-time checks.
