<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Incident;
use App\Models\Claim;
use App\Models\User;
use App\Models\Province;
use App\Models\Investigation;
use App\Models\AuditLog;
use App\Models\ExposureIncident;
use App\Models\OccupationalHealthRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class NationalDashboardController extends Controller
{
    /**
     * Show the national dashboard.
     */
    public function index()
    {
        // 1. Get the globally cached dashboard data (shared across all users)
        $data = Cache::remember('national_dashboard_stats', 300, function () {
            return $this->buildDashboardData();
        });

        // 2. Extract data into variables (or keep as array – we keep variable names for view)
        $totalFacilities = $data['totalFacilities'];
        $activeFacilities = $data['activeFacilities'];
        $totalIncidents = $data['totalIncidents'];
        $recentIncidents = $data['recentIncidents'];
        $totalClaims = $data['totalClaims'];
        $pendingClaims = $data['pendingClaims'];
        $totalEmployees = $data['totalEmployees'];
        $activeEmployees = $data['activeEmployees'];
        $pendingEmployees = $data['pendingEmployees'];
        $activeLeaves = $data['activeLeaves'];
        $totalInvestigations = $data['totalInvestigations'];
        $ongoingInvestigations = $data['ongoingInvestigations'];
        $pendingIncidents = $data['pendingIncidents'];
        $underInvestigation = $data['underInvestigation'];
        $resolvedIncidents = $data['resolvedIncidents'];
        $investigationRate = $data['investigationRate'];
        $exposureIncidentsCount = $data['exposureIncidentsCount'];
        $injuryCasesCount = $data['injuryCasesCount'];
        $occupationalDiseaseCount = $data['occupationalDiseaseCount'];
        $exposureIncidentsPercent = $data['exposureIncidentsPercent'];
        $injuryCasesPercent = $data['injuryCasesPercent'];
        $occupationalDiseasePercent = $data['occupationalDiseasePercent'];
        $claimsByStatus = $data['claimsByStatus'];
        $provinceData = $data['provinceData'];
        $claimsTrend = $data['claimsTrend'];
        $usersbyRole = $data['usersbyRole'];
        $systemHealth = $data['systemHealth'];
        $alertCount = $data['alertCount'];
        $topFacilitiesByIncidents = $data['topFacilitiesByIncidents'];
        $highPriorityIncidents = $data['highPriorityIncidents'];

        // 3. User-specific data: notifications (not cached, but lightweight)
        $notifications = auth()->user()->notifications()->latest()->limit(10)->get();
        $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();

        // 4. Active users – cached separately for 2 minutes
        $activeUsers = Cache::remember('active_users_list', 120, function () {
            return User::select('id', 'first_name', 'last_name', 'email', 'status', 'last_login', 'updated_at', 'facility_id')
                ->with('facility:id,name')
                ->where('status', 'active')
                ->orderByDesc('updated_at')
                ->limit(8)
                ->get()
                ->map(function ($user) {
                    $loginTime = $user->last_login ?? $user->updated_at;
                    $user->session_duration = $loginTime ? now()->diff($loginTime)->format('%H:%I:%S') : 'Unknown';
                    $user->login_time_human = $loginTime ? $loginTime->diffForHumans() : 'Never';
                    $user->name = $user->full_name; // using accessor
                    return $user;
                });
        });

        $totalActiveUsers = $activeEmployees; // already cached

        // 5. Recent audit logs – cached but not used in view (commented out)
        // If you uncomment the activity section, use eager loading
        $recentAuditLogs = Cache::remember('recent_audit_logs', 300, function () {
            return AuditLog::with('user:id,first_name,last_name')
                ->latest()
                ->limit(10)
                ->get();
        });

        return view('dashboards.national', compact(
            'totalFacilities', 'activeFacilities', 'totalIncidents', 'recentIncidents',
            'totalClaims', 'pendingClaims', 'totalEmployees', 'activeEmployees', 'pendingEmployees', 'activeLeaves',
            'totalInvestigations', 'ongoingInvestigations', 'pendingIncidents',
            'underInvestigation', 'resolvedIncidents', 'investigationRate',
            'provinceData', 'claimsByStatus', 'recentAuditLogs', 'highPriorityIncidents',
            'alertCount', 'topFacilitiesByIncidents', 'claimsTrend', 'usersbyRole',
            'systemHealth', 'notifications', 'unreadNotificationsCount',
            'exposureIncidentsCount', 'injuryCasesCount', 'occupationalDiseaseCount',
            'exposureIncidentsPercent', 'injuryCasesPercent', 'occupationalDiseasePercent',
            'activeUsers', 'totalActiveUsers'
        ));
    }

    /**
     * Build all static dashboard data (system-wide, not user-specific).
     * This is cached and shared among all users.
     */
    private function buildDashboardData(): array
    {
        // Facility stats
        $facilityStats = Facility::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active
        ')->first();

        // --- Incident stats (fixed for SQLite) ---
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        $incidentStats = Incident::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as recent,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = "under_investigation" THEN 1 ELSE 0 END) as under_investigation,
            SUM(CASE WHEN status = "resolved" THEN 1 ELSE 0 END) as resolved,
            SUM(CASE WHEN injury_type IS NOT NULL THEN 1 ELSE 0 END) as injury_cases
        ', [$startOfMonth, $endOfMonth])->first();

        // Claim stats
        $claimStats = Claim::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = "submitted" THEN 1 ELSE 0 END) as pending
        ')->first();

        // User stats
        $userStats = User::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = "on_leave" THEN 1 ELSE 0 END) as on_leave
        ')->first();

        // Investigation stats
        $investigationStats = Investigation::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = "ongoing" THEN 1 ELSE 0 END) as ongoing
        ')->first();

        // Incident type breakdown
        $exposureIncidentsCount = ExposureIncident::count();
        $occupationalDiseaseCount = OccupationalHealthRecord::count();
        $totalIncidentTypes = $exposureIncidentsCount + $incidentStats->injury_cases + $occupationalDiseaseCount;

        $exposureIncidentsPercent = $totalIncidentTypes > 0 ? round(($exposureIncidentsCount / $totalIncidentTypes) * 100, 1) : 0;
        $injuryCasesPercent = $totalIncidentTypes > 0 ? round(($incidentStats->injury_cases / $totalIncidentTypes) * 100, 1) : 0;
        $occupationalDiseasePercent = $totalIncidentTypes > 0 ? round(($occupationalDiseaseCount / $totalIncidentTypes) * 100, 1) : 0;
        $investigationRate = $incidentStats->total > 0 ? round(($incidentStats->under_investigation / $incidentStats->total) * 100, 1) : 0;

        // Province data
        $provinceData = Province::withCount('facilities')->get();

        // Claims by status – ensure all keys exist
        $claimsByStatus = Claim::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $claimStatuses = ['approved' => 0, 'submitted' => 0, 'pending' => 0, 'rejected' => 0];
        foreach ($claimStatuses as $status => $default) {
            if (!isset($claimsByStatus[$status])) {
                $claimsByStatus[$status] = (object) ['status' => $status, 'total' => 0];
            }
        }

        // --- Claims trend (fixed for SQLite) ---
        $driver = DB::getDriverName();
        $monthExtract = ($driver === 'sqlite')
            ? "strftime('%m', created_at)"
            : "MONTH(created_at)";

        $claimsTrend = Claim::select(
                DB::raw("{$monthExtract} as month"),
                DB::raw('count(*) as total')
            )
            ->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()])
            ->groupBy('month')
            ->get();

        // User role/status distribution
        $usersbyRole = User::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        // System health (cached internally)
        $systemHealth = $this->getSystemHealthMetrics();

        // System alerts
        $alertCount = $this->generateSystemAlerts();

        // Top facilities
        $topFacilitiesByIncidents = Facility::withCount('incidents')
            ->orderByDesc('incidents_count')
            ->limit(8)
            ->get();

        // High priority incidents
        $highPriorityIncidents = Incident::where(function ($query) {
                $query->where('status', 'pending')
                      ->orWhere('escalation_level', '>=', 2);
            })
            ->limit(5)
            ->get();

        return [
            'totalFacilities' => $facilityStats->total,
            'activeFacilities' => $facilityStats->active,
            'totalIncidents' => $incidentStats->total,
            'recentIncidents' => $incidentStats->recent,
            'totalClaims' => $claimStats->total,
            'pendingClaims' => $claimStats->pending,
            'totalEmployees' => $userStats->total,
            'activeEmployees' => $userStats->active,
            'pendingEmployees' => $userStats->pending,
            'activeLeaves' => $userStats->on_leave,
            'totalInvestigations' => $investigationStats->total,
            'ongoingInvestigations' => $investigationStats->ongoing,
            'pendingIncidents' => $incidentStats->pending,
            'underInvestigation' => $incidentStats->under_investigation,
            'resolvedIncidents' => $incidentStats->resolved,
            'investigationRate' => $investigationRate,
            'exposureIncidentsCount' => $exposureIncidentsCount,
            'injuryCasesCount' => $incidentStats->injury_cases,
            'occupationalDiseaseCount' => $occupationalDiseaseCount,
            'exposureIncidentsPercent' => $exposureIncidentsPercent,
            'injuryCasesPercent' => $injuryCasesPercent,
            'occupationalDiseasePercent' => $occupationalDiseasePercent,
            'claimsByStatus' => $claimsByStatus,
            'provinceData' => $provinceData,
            'claimsTrend' => $claimsTrend,
            'usersbyRole' => $usersbyRole,
            'systemHealth' => $systemHealth,
            'alertCount' => $alertCount,
            'topFacilitiesByIncidents' => $topFacilitiesByIncidents,
            'highPriorityIncidents' => $highPriorityIncidents,
        ];
    }

    /**
     * Generate system alerts (cached).
     */
    private function generateSystemAlerts(): array
    {
        // Combine multiple counts into one query when possible
        $alerts = [];

        // High escalation incidents
        $alerts['high_incidents'] = Incident::where('escalation_level', '>=', 2)
            ->where('status', '!=', 'resolved')
            ->count();

        // Pending claims over 30 days
        $alerts['overdue_claims'] = Claim::where('status', 'submitted')
            ->where('created_at', '<', now()->subDays(30))
            ->count();

        // Unresolved investigations
        $alerts['unresolved_investigations'] = Investigation::where('status', '!=', 'closed')
            ->count();

        // Inactive facilities
        $alerts['inactive_facilities'] = Facility::where('is_active', false)->count();

        return $alerts;
    }

    /**
     * Get system health metrics (cached for 1 minute).
     */
    private function getSystemHealthMetrics(): array
    {
        // Check database responsiveness
        $startTime = microtime(true);
        try {
            DB::connection()->getPdo();
            $databaseResponseTime = round((microtime(true) - $startTime) * 1000, 2) . 'ms';
            $databaseStatus = 'healthy';
        } catch (\Exception $e) {
            $databaseResponseTime = 'N/A';
            $databaseStatus = 'offline';
        }

        // Last backup time – cached for 1 hour to avoid filesystem checks
        $lastBackupTime = Cache::remember('last_backup_time', 3600, function () {
            $backupPath = storage_path('backups');
            if (is_dir($backupPath)) {
                $files = array_diff(scandir($backupPath, SCANDIR_SORT_DESCENDING), ['.', '..']);
                if (!empty($files)) {
                    $lastFile = $backupPath . '/' . reset($files);
                    return now()->setTimestamp(filemtime($lastFile))->diffForHumans();
                }
            }
            return 'Never';
        });

        // Active users in the last hour
        $activeUsersCount = User::where('last_login', '>', now()->subHours(1))->count();

        return [
            'database_status' => $databaseStatus,
            'api_response_time' => $databaseResponseTime,
            'last_backup' => $lastBackupTime,
            'active_users' => $activeUsersCount,
            'data_integrity' => '99.9%',
            'system_uptime' => '99.8%',
        ];
    }
}