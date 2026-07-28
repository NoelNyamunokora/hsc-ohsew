<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Incident;
use App\Models\ExposureIncident;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ==================== PUBLIC ROUTES (no auth) ====================

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Public incident reporting
Route::get('/report-incident', function () {
    return view('incidents.report');
})->name('incidents.create');

// Public incident confirmation (no auth required)
Route::get('/incidents/{incident}/confirmation', function (Incident $incident) {
    return view('incidents.confirmation', compact('incident'));
})->name('incidents.confirmation');

// Public exposure reporting
Route::get('/report-exposure', function () {
    return view('exposures.report');
})->name('exposures.create');

// Public exposure confirmation (no auth required)
Route::get('/exposures/{exposure}/confirmation', function (ExposureIncident $exposure) {
    return view('exposures.confirmation', compact('exposure'));
})->name('exposures.confirmation');

// ==================== PUBLIC INCIDENT TRACKING ====================
// Workers can track their case and upload medical reports without login

// Case tracking page
Route::get('/track-incident', [App\Http\Controllers\PublicIncidentTrackingController::class, 'showTrackingPage'])
    ->name('incidents.track');

// Track incident by case number
Route::post('/track-incident', [App\Http\Controllers\PublicIncidentTrackingController::class, 'trackIncident'])
    ->name('incidents.track.submit');

// Worker uploads medical report
Route::post('/incidents/{incidentNumber}/upload-medical-report', [App\Http\Controllers\PublicIncidentTrackingController::class, 'workerUploadMedicalReport'])
    ->name('incidents.worker-upload-medical');

// Download medical report
Route::get('/incidents/{incidentNumber}/download/{fileIndex}', [App\Http\Controllers\PublicIncidentTrackingController::class, 'downloadMedicalReport'])
    ->name('incidents.download-medical');

// Generic dashboard (fallback, also protected by active middleware)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'active'])->name('dashboard');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth', 'verified', 'active'])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Supervisor routes - Verification and medical report management only
    Route::prefix('supervisor')->name('supervisor.')->middleware(['role:Supervisor', 'no.cache'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\SupervisorDashboardController::class, 'index'])
            ->name('dashboard');
        
        // Incident listing pages
        Route::get('/incidents/pending-verification', [App\Http\Controllers\SupervisorDashboardController::class, 'pendingVerificationList'])
            ->name('incidents.pending-verification');
        
        Route::get('/incidents/awaiting-medical', [App\Http\Controllers\SupervisorDashboardController::class, 'awaitingMedicalList'])
            ->name('incidents.awaiting-medical');
        
        Route::get('/incidents/medical-reports', [App\Http\Controllers\SupervisorDashboardController::class, 'medicalReportsList'])
            ->name('incidents.medical-reports');
        
        Route::get('/incidents/forwarded', [App\Http\Controllers\SupervisorDashboardController::class, 'forwardedList'])
            ->name('incidents.forwarded');
        
        // Incident verification and management
        Route::get('/incidents/{incident}', [App\Http\Controllers\SupervisorDashboardController::class, 'showIncident'])
            ->name('incidents.show');
        
        Route::post('/incidents/{incident}/verify', [App\Http\Controllers\SupervisorDashboardController::class, 'verifyIncident'])
            ->name('incidents.verify');
        
        Route::post('/incidents/{incident}/upload-medical', [App\Http\Controllers\SupervisorDashboardController::class, 'uploadMedicalReport'])
            ->name('incidents.upload-medical');
        
        Route::post('/incidents/{incident}/acknowledge-medical', [App\Http\Controllers\SupervisorDashboardController::class, 'acknowledgeMedicalReport'])
            ->name('incidents.acknowledge-medical');
        
        // Case progress (read-only)
        Route::get('/incidents/{incident}/progress', [App\Http\Controllers\SupervisorDashboardController::class, 'viewCaseProgress'])
            ->name('incidents.progress');
    });

    // Notification routes (all authenticated users)
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{id}/mark-as-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])
        ->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllAsRead');

    // Medical Doctor routes
    Route::prefix('doctor')->name('doctor.')->middleware('role:Medical Doctor')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.medical-doctor');
        })->name('dashboard');
    });

    // District Medical Officer (DMO) routes
    Route::prefix('district')->name('district.')->middleware('role:District Medical Officer')->group(function () {
        // DMO Dashboard
        Route::get('/dashboard', [App\Http\Controllers\DMODashboardController::class, 'index'])->name('dashboard');

        // All Cases List
        Route::get('/incidents', [App\Http\Controllers\DMODashboardController::class, 'allCases'])->name('incidents.index');

        // DMO incident review workflow
        Route::get('/incidents/{incident}', [App\Http\Controllers\DMODashboardController::class, 'showIncident'])
            ->name('incidents.show');
        
        Route::post('/incidents/{incident}/acknowledge', [App\Http\Controllers\DMODashboardController::class, 'acknowledgeReceipt'])
            ->name('incidents.acknowledge');
        
        Route::post('/incidents/{incident}/complete-review', [App\Http\Controllers\DMODashboardController::class, 'completeReview'])
            ->name('incidents.complete-review');
    });

    // Medical Practitioner routes
    Route::prefix('medical')->name('medical.')->middleware('role:Medical Practitioner')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\MedicalDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/incidents/{incident}', [App\Http\Controllers\MedicalDashboardController::class, 'showIncident'])
            ->name('incidents.show');
        Route::post('/incidents/{incident}/assess', [App\Http\Controllers\MedicalDashboardController::class, 'storeClinicalAssessment'])
            ->name('incidents.assess');
        Route::get('/assessments/create/{incident}', [App\Http\Controllers\MedicalAssessmentController::class, 'create'])
            ->name('assessments.create');
        Route::post('/assessments/{incident}', [App\Http\Controllers\MedicalAssessmentController::class, 'store'])
            ->name('assessments.store');
        Route::get('/assessments/{medical_assessment}', [App\Http\Controllers\MedicalAssessmentController::class, 'show'])
            ->name('assessments.show');
    });

    // ============================================================
    // Ministry HR Director (MoHCC Head Office) Routes
    // Document Reception and Digital System Logging
    // ============================================================
    Route::prefix('ministry-hr')->name('ministry-hr.')->middleware('role:Director of HR')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\MinistryHRDirectorController::class, 'index'])
            ->name('dashboard');
        Route::get('/incidents/{incident}', [App\Http\Controllers\MinistryHRDirectorController::class, 'showIncident'])
            ->name('incidents.show');
        Route::post('/incidents/{incident}/receive-documents', [App\Http\Controllers\MinistryHRDirectorController::class, 'receiveDocuments'])
            ->name('incidents.receive-documents');
        Route::post('/incidents/{incident}/upload-scanned', [App\Http\Controllers\MinistryHRDirectorController::class, 'uploadScannedDocuments'])
            ->name('incidents.upload-scanned');
    });

    // Occupational Health Officer routes (single group with all features)
    Route::prefix('oh')->name('oh.')->middleware('role:Occupational Health Officer')->group(function () {
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\OHOfficerDashboardController::class, 'index'])->name('dashboard');

        // Exposure management
        Route::get('/exposures', [App\Http\Controllers\ExposureController::class, 'index'])->name('exposures.index');
        Route::get('/exposures/{exposure_incident}', [App\Http\Controllers\ExposureController::class, 'show'])->name('exposures.show');
        Route::post('/exposures/{exposure_incident}/pep', [App\Http\Controllers\ExposureController::class, 'updatePep'])->name('exposures.updatePep');

        // TB Exposure Management
        Route::get('/tb-exposures', [App\Http\Controllers\TBExposureController::class, 'index'])->name('tb-exposures.index');
        Route::get('/tb-exposures/{exposure}', [App\Http\Controllers\TBExposureController::class, 'show'])->name('tb-exposures.show');
        Route::post('/tb-exposures/{exposure}', [App\Http\Controllers\TBExposureController::class, 'update'])->name('tb-exposures.update');

        // Occupational Health Records
        Route::get('/records', [App\Http\Controllers\OccupationalHealthRecordController::class, 'index'])->name('records.index');
        Route::get('/records/create', [App\Http\Controllers\OccupationalHealthRecordController::class, 'create'])->name('records.create');
        Route::post('/records', [App\Http\Controllers\OccupationalHealthRecordController::class, 'store'])->name('records.store');
        Route::get('/records/{record}', [App\Http\Controllers\OccupationalHealthRecordController::class, 'show'])->name('records.show');
        Route::get('/records/{record}/edit', [App\Http\Controllers\OccupationalHealthRecordController::class, 'edit'])->name('records.edit');
        Route::put('/records/{record}', [App\Http\Controllers\OccupationalHealthRecordController::class, 'update'])->name('records.update');
        Route::delete('/records/{record}', [App\Http\Controllers\OccupationalHealthRecordController::class, 'destroy'])->name('records.destroy');

        // Vaccination Records
        Route::get('/vaccinations', [App\Http\Controllers\VaccinationRecordController::class, 'index'])->name('vaccinations.index');
        Route::get('/vaccinations/create', [App\Http\Controllers\VaccinationRecordController::class, 'create'])->name('vaccinations.create');
        Route::post('/vaccinations', [App\Http\Controllers\VaccinationRecordController::class, 'store'])->name('vaccinations.store');
        Route::get('/vaccinations/{vaccination}', [App\Http\Controllers\VaccinationRecordController::class, 'show'])->name('vaccinations.show');
        Route::get('/vaccinations/{vaccination}/edit', [App\Http\Controllers\VaccinationRecordController::class, 'edit'])->name('vaccinations.edit');
        Route::put('/vaccinations/{vaccination}', [App\Http\Controllers\VaccinationRecordController::class, 'update'])->name('vaccinations.update');
        Route::delete('/vaccinations/{vaccination}', [App\Http\Controllers\VaccinationRecordController::class, 'destroy'])->name('vaccinations.destroy');

        // Fitness Certificates
        Route::get('/certificates', [App\Http\Controllers\FitnessCertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/create', [App\Http\Controllers\FitnessCertificateController::class, 'create'])->name('certificates.create');
        Route::post('/certificates', [App\Http\Controllers\FitnessCertificateController::class, 'store'])->name('certificates.store');
        Route::get('/certificates/{certificate}', [App\Http\Controllers\FitnessCertificateController::class, 'show'])->name('certificates.show');
        Route::get('/certificates/{certificate}/edit', [App\Http\Controllers\FitnessCertificateController::class, 'edit'])->name('certificates.edit');
        Route::put('/certificates/{certificate}', [App\Http\Controllers\FitnessCertificateController::class, 'update'])->name('certificates.update');
        Route::delete('/certificates/{certificate}', [App\Http\Controllers\FitnessCertificateController::class, 'destroy'])->name('certificates.destroy');

        // Wellness Module (inside the OH group)
        Route::prefix('wellness')->name('wellness.')->group(function () {
            // Wellness Assessments
            Route::get('/assessments', [App\Http\Controllers\WellnessAssessmentController::class, 'index'])->name('assessments.index');
            Route::get('/assessments/create', [App\Http\Controllers\WellnessAssessmentController::class, 'create'])->name('assessments.create');
            Route::post('/assessments', [App\Http\Controllers\WellnessAssessmentController::class, 'store'])->name('assessments.store');
            Route::get('/assessments/{assessment}', [App\Http\Controllers\WellnessAssessmentController::class, 'show'])->name('assessments.show');
            Route::get('/assessments/{assessment}/edit', [App\Http\Controllers\WellnessAssessmentController::class, 'edit'])->name('assessments.edit');
            Route::put('/assessments/{assessment}', [App\Http\Controllers\WellnessAssessmentController::class, 'update'])->name('assessments.update');
            Route::delete('/assessments/{assessment}', [App\Http\Controllers\WellnessAssessmentController::class, 'destroy'])->name('assessments.destroy');

            // Counseling Sessions
            Route::get('/counseling', [App\Http\Controllers\CounselingSessionController::class, 'index'])->name('counseling.index');
            Route::get('/counseling/create', [App\Http\Controllers\CounselingSessionController::class, 'create'])->name('counseling.create');
            Route::post('/counseling', [App\Http\Controllers\CounselingSessionController::class, 'store'])->name('counseling.store');
            Route::get('/counseling/{session}', [App\Http\Controllers\CounselingSessionController::class, 'show'])->name('counseling.show');
            Route::get('/counseling/{session}/edit', [App\Http\Controllers\CounselingSessionController::class, 'edit'])->name('counseling.edit');
            Route::put('/counseling/{session}', [App\Http\Controllers\CounselingSessionController::class, 'update'])->name('counseling.update');
            Route::delete('/counseling/{session}', [App\Http\Controllers\CounselingSessionController::class, 'destroy'])->name('counseling.destroy');

            // Wellness Programs
            Route::get('/programs', [App\Http\Controllers\WellnessProgramController::class, 'index'])->name('programs.index');
            Route::get('/programs/create', [App\Http\Controllers\WellnessProgramController::class, 'create'])->name('programs.create');
            Route::post('/programs', [App\Http\Controllers\WellnessProgramController::class, 'store'])->name('programs.store');
            Route::get('/programs/{program}', [App\Http\Controllers\WellnessProgramController::class, 'show'])->name('programs.show');
            Route::get('/programs/{program}/edit', [App\Http\Controllers\WellnessProgramController::class, 'edit'])->name('programs.edit');
            Route::put('/programs/{program}', [App\Http\Controllers\WellnessProgramController::class, 'update'])->name('programs.update');
            Route::delete('/programs/{program}', [App\Http\Controllers\WellnessProgramController::class, 'destroy'])->name('programs.destroy');
        });
    });

    // Claims routes (District Administrator, HR Officer, National Administrator)
    Route::prefix('claims')->name('claims.')->middleware('role:District Administrator|HR Officer|Human Resources Officer|National Administrator')->group(function () {
        Route::get('/', [App\Http\Controllers\ClaimController::class, 'index'])->name('index');
        Route::get('/compile/{incident}', [App\Http\Controllers\ClaimController::class, 'compile'])->name('compile');
        Route::get('/{claim}', [App\Http\Controllers\ClaimController::class, 'show'])->name('show');
        Route::post('/{claim}/submit', [App\Http\Controllers\ClaimController::class, 'submit'])->name('submit');
    });

    // NSSA routes (NSSA Claims Officer)
    Route::prefix('nssa')->name('nssa.')->middleware('role:NSSA Claims Officer')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\NSSAController::class, 'dashboard'])->name('dashboard');
        Route::get('/claims/{claim}', [App\Http\Controllers\NSSAController::class, 'show'])->name('show');
        Route::post('/claims/{claim}', [App\Http\Controllers\NSSAController::class, 'update'])->name('update');
    });

    // Human Resources routes (HR Officer)
    Route::prefix('hr')->name('hr.')->middleware('role:HR Officer|Human Resources Officer')->group(function () {
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\HRDashboardController::class, 'index'])->name('dashboard');

        // Incidents List
        Route::get('/incidents', [App\Http\Controllers\HRDashboardController::class, 'incidentsList'])->name('incidents.index');

        // Incident List Pages (open in new tabs)
        Route::get('/incidents/awaiting-documents', [App\Http\Controllers\HRDashboardController::class, 'awaitingDocuments'])->name('incidents.awaiting-documents');
        Route::get('/incidents/ready-for-dmo', [App\Http\Controllers\HRDashboardController::class, 'readyForDmo'])->name('incidents.ready-for-dmo');
        Route::get('/incidents/recently-processed', [App\Http\Controllers\HRDashboardController::class, 'recentlyProcessed'])->name('incidents.recently-processed');

        // Incident HR Processing (NEW WORKFLOW)
        Route::get('/incidents/{incident}', [App\Http\Controllers\HRDashboardController::class, 'showIncident'])
            ->name('incidents.show');
        Route::post('/incidents/{incident}/acknowledge', [App\Http\Controllers\HRDashboardController::class, 'acknowledgeReceipt'])
            ->name('incidents.acknowledge');
        Route::post('/incidents/{incident}/request-documents', [App\Http\Controllers\HRDashboardController::class, 'requestAdditionalDocuments'])
            ->name('incidents.request-documents');
        Route::post('/incidents/{incident}/upload-documents', [App\Http\Controllers\HRDashboardController::class, 'uploadDocuments'])
            ->name('incidents.upload-documents');
        
        Route::post('/incidents/{incident}/verify-documents', [App\Http\Controllers\HRDashboardController::class, 'verifyDocuments'])
            ->name('incidents.verify-documents');
        
        Route::post('/incidents/{incident}/initiate-leave-and-claim', [App\Http\Controllers\HRDashboardController::class, 'initiateLeaveAndClaim'])
            ->name('incidents.initiate-leave-and-claim');
        
        Route::post('/claims/{claim}/submit-wcif', [App\Http\Controllers\HRDashboardController::class, 'submitWcifForm'])
            ->name('claims.submit-wcif');
        
        Route::post('/incidents/{incident}/forward-to-dmo', [App\Http\Controllers\HRDashboardController::class, 'forwardToDMO'])
            ->name('incidents.forward-to-dmo');

        // Employee Records
        Route::get('/employees', [App\Http\Controllers\EmployeeRecordController::class, 'index'])->name('employees.index');
        Route::get('/employees/{user}', [App\Http\Controllers\EmployeeRecordController::class, 'show'])->name('employees.show');

        // Injury Leaves
        Route::get('/leaves', [App\Http\Controllers\InjuryLeaveController::class, 'index'])->name('leaves.index');
        Route::get('/leaves/create', [App\Http\Controllers\InjuryLeaveController::class, 'create'])->name('leaves.create');
        Route::post('/leaves', [App\Http\Controllers\InjuryLeaveController::class, 'store'])->name('leaves.store');
        Route::get('/leaves/{leave}', [App\Http\Controllers\InjuryLeaveController::class, 'show'])->name('leaves.show');
        Route::get('/leaves/{leave}/edit', [App\Http\Controllers\InjuryLeaveController::class, 'edit'])->name('leaves.edit');
        Route::put('/leaves/{leave}', [App\Http\Controllers\InjuryLeaveController::class, 'update'])->name('leaves.update');
        Route::delete('/leaves/{leave}', [App\Http\Controllers\InjuryLeaveController::class, 'destroy'])->name('leaves.destroy');
    });

    // Provincial Medical Director (PMD) routes
    Route::prefix('provincial')->name('provincial.')->middleware('role:Provincial Medical Director')->group(function () {
        // PMD Dashboard
        Route::get('/dashboard', [App\Http\Controllers\PMDDashboardController::class, 'index'])
            ->name('dashboard');

        // PMD Incidents listing pages
        Route::get('/incidents', [App\Http\Controllers\PMDDashboardController::class, 'allIncidents'])
            ->name('incidents.index');
        
        Route::get('/incidents/pending-acknowledgment', [App\Http\Controllers\PMDDashboardController::class, 'pendingAcknowledgment'])
            ->name('incidents.pending-acknowledgment');
        
        Route::get('/incidents/escalated', [App\Http\Controllers\PMDDashboardController::class, 'escalatedCases'])
            ->name('incidents.escalated');

        // PMD incident review workflow
        Route::get('/incidents/{incident}', [App\Http\Controllers\PMDDashboardController::class, 'showIncident'])
            ->name('incidents.show');
        
        Route::post('/incidents/{incident}/acknowledge', [App\Http\Controllers\PMDDashboardController::class, 'acknowledgeReceipt'])
            ->name('incidents.acknowledge');
        
        Route::post('/incidents/{incident}/complete-review', [App\Http\Controllers\PMDDashboardController::class, 'completeReview'])
            ->name('incidents.complete-review');

        // PMD Medical Board findings handover workflow
        Route::post('/incidents/{incident}/upload-board-findings', [App\Http\Controllers\PMDDashboardController::class, 'uploadBoardFindings'])
            ->name('incidents.upload-board-findings');
        
        Route::post('/incidents/{incident}/acknowledge-board-findings', [App\Http\Controllers\PMDDashboardController::class, 'acknowledgeBoardFindings'])
            ->name('incidents.acknowledge-board-findings');
        
        Route::post('/incidents/{incident}/review-findings-completeness', [App\Http\Controllers\PMDDashboardController::class, 'reviewFindingsCompleteness'])
            ->name('incidents.review-findings-completeness');
        
        Route::post('/incidents/{incident}/forward-to-ministry-hr', [App\Http\Controllers\PMDDashboardController::class, 'forwardToMinistryHr'])
            ->name('incidents.forward-to-ministry-hr');
    });

    // National Administrator dashboard
    Route::get('/national/dashboard', [App\Http\Controllers\NationalDashboardController::class, 'index'])
        ->name('national.dashboard')
        ->middleware('role:National Administrator');

    // Reports (placeholder)
    Route::get('/reports/national', function () {
        return view('reports.national');
    })->name('reports.national')->middleware('role:National Administrator');

    // ============================================================
    // ADMIN ROUTES – User & Role Management
    // ============================================================
    Route::prefix('admin')->name('admin.')->middleware('role:National Administrator|District Administrator')->group(function () {
        // User Management
        Route::get('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])
            ->name('users.index');
        Route::get('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'show'])
            ->name('users.show');

        // ====== NEW ROUTES FOR USER PROFILE MANAGEMENT ======
        Route::put('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'update'])
            ->name('users.update');
        Route::post('/users/{user}/toggle-status', [App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        // Existing approval/rejection/role routes
        Route::post('/users/{user}/approve', [App\Http\Controllers\Admin\UserManagementController::class, 'approve'])
            ->name('users.approve');
        Route::post('/users/{user}/reject', [App\Http\Controllers\Admin\UserManagementController::class, 'reject'])
            ->name('users.reject');
        Route::post('/users/{user}/assign-role', [App\Http\Controllers\Admin\UserManagementController::class, 'assignRole'])
            ->name('users.assign-role');
        Route::post('/users/{user}/remove-role', [App\Http\Controllers\Admin\UserManagementController::class, 'removeRole'])
            ->name('users.remove-role');

        // Roles Management
        Route::get('/roles', [App\Http\Controllers\Admin\RolePermissionController::class, 'indexRoles'])
            ->name('roles.index');
        Route::get('/roles/create', [App\Http\Controllers\Admin\RolePermissionController::class, 'createRole'])
            ->name('roles.create');
        Route::post('/roles', [App\Http\Controllers\Admin\RolePermissionController::class, 'storeRole'])
            ->name('roles.store');
        Route::get('/roles/{role}/edit', [App\Http\Controllers\Admin\RolePermissionController::class, 'editRole'])
            ->name('roles.edit');
        Route::put('/roles/{role}', [App\Http\Controllers\Admin\RolePermissionController::class, 'updateRole'])
            ->name('roles.update');
        Route::delete('/roles/{role}', [App\Http\Controllers\Admin\RolePermissionController::class, 'deleteRole'])
            ->name('roles.delete');

        // Permissions Management
        Route::get('/permissions', [App\Http\Controllers\Admin\RolePermissionController::class, 'indexPermissions'])
            ->name('permissions.index');
        Route::get('/permissions/create', [App\Http\Controllers\Admin\RolePermissionController::class, 'createPermission'])
            ->name('permissions.create');
        Route::post('/permissions', [App\Http\Controllers\Admin\RolePermissionController::class, 'storePermission'])
            ->name('permissions.store');
        Route::get('/permissions/{permission}/edit', [App\Http\Controllers\Admin\RolePermissionController::class, 'editPermission'])
            ->name('permissions.edit');
        Route::put('/permissions/{permission}', [App\Http\Controllers\Admin\RolePermissionController::class, 'updatePermission'])
            ->name('permissions.update');
        Route::delete('/permissions/{permission}', [App\Http\Controllers\Admin\RolePermissionController::class, 'deletePermission'])
            ->name('permissions.delete');
    });

    // HSC Disability Claims routes (District Administrator, HR Officer, HSC Desk Officer)
    Route::prefix('hsc-claims')->name('hsc-claims.')->middleware('role:District Administrator|HR Officer|Human Resources Officer|HSC Desk Officer')->group(function () {
        Route::get('/', [App\Http\Controllers\HscDisabilityClaimController::class, 'index'])->name('index');
        Route::get('/compile/{incident}', [App\Http\Controllers\HscDisabilityClaimController::class, 'compile'])->name('compile');
        Route::get('/{claim}', [App\Http\Controllers\HscDisabilityClaimController::class, 'show'])->name('show');
        Route::post('/{claim}', [App\Http\Controllers\HscDisabilityClaimController::class, 'update'])->name('update');
    });

    // Medical Board Assessment routes (HSC Desk Officer)
    Route::prefix('medical-board')->name('medical-board.')->middleware('role:HSC Desk Officer')->group(function () {
        Route::get('/', [App\Http\Controllers\MedicalBoardAssessmentController::class, 'index'])->name('index');
        Route::get('/create/{incident}', [App\Http\Controllers\MedicalBoardAssessmentController::class, 'create'])->name('create');
        Route::post('/{incident}', [App\Http\Controllers\MedicalBoardAssessmentController::class, 'store'])->name('store');
        Route::get('/{assessment}', [App\Http\Controllers\MedicalBoardAssessmentController::class, 'show'])->name('show');
    });

    // ===== NOTE: The duplicate incidents.confirmation route has been removed.
    // The public route (outside auth) at the top of this file handles confirmation.
});

require __DIR__.'/auth.php';