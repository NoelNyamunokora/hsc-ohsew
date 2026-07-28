# COMPLETE INCIDENT WORKFLOW DOCUMENTATION

## System Overview

This occupational health and safety incident management system tracks workplace injuries from initial reporting through compensation approval and national-level resolution. The workflow is multi-tiered with automatic escalation mechanisms, deadline-driven processes, and comprehensive documentation requirements.

---

## INCIDENT STATUS PROGRESSION

```
1. submitted
   ↓ (Supervisor verification within 48 hours)
2. verified (if incident confirmed on duty)
   ├─ Medical referral needed?
   │  ├─ YES → awaiting_medical_report → medical_report_received
   │  └─ NO → skip to hr stage
   ↓
3. hr_acknowledged (HR receives)
   ├─ Documents complete? 
   │  ├─ NO → awaiting_additional_documents → hr_acknowledged
   │  └─ YES → proceed
   ↓
4. hr_documents_complete (all docs verified)
   ↓ (HR forwards)
5. pending_dmo_review (DMO assessment within 5 days)
   ↓
6. dmo_assessed (DMO completed, escalates)
   ↓ (PMD assigned)
7. awaiting_medical_board (Medical Board assessment)
   ↓
8. awaiting_ministry_hr_processing (PMD forwards findings)
   ↓
9. ministry_documents_received (Ministry HR logs)
   ↓
10. awaiting_permanent_secretary_review
    ↓
11. [Resolution/Closure at National Level]
```

---

## DETAILED WORKFLOW BY ROLE

### **LEVEL 1: FACILITY SUPERVISOR (48-hour window)**

**What triggers this:**
- New incident reported (manually or public portal)
- Incident assigned to supervisor
- Status: `submitted`

**Supervisor's tasks:**
1. **Verify Incident**
   - Confirms it happened on duty
   - Reviews incident details: location, injury type, witnesses
   - Decides if medical referral needed
   - Sets `verified_at`, `verified_by_user_id`, `verification_notes`
   - Status → `verified`

2. **Medical Report Handling** (if referral needed)
   - Option A: Worker uploads medical documentation to public portal
     - Status: `awaiting_medical_report` → `medical_report_received`
   - Option B: Supervisor uploads on behalf of worker
   - Medical report files stored in `medical_report_files` (JSON array with path, name, size)

3. **Acknowledge & Forward**
   - Supervisor reviews uploaded medical documents
   - Acknowledges completeness: `supervisor_acknowledged_medical_report = true`
   - Adds forwarding notes
   - Sets: `forwarded_to_hr_with_medical = true`, `forwarded_to_hr_at = now()`
   - **Auto-assigns HR Officer**: Same facility, or if not available → same district
   - Status → `hr_acknowledged`

**If deadline missed (>48 hours):**
- Auto-escalation command runs
- Incident escalates to district/provincial supervisor
- New 48-hour deadline set
- `escalation_level` increments
- Supervisor notified of overdue case

---

### **LEVEL 2: HR OFFICER (5-7 day window)**

**What triggers this:**
- Status: `hr_acknowledged`
- Incident assigned to HR officer
- HR offi