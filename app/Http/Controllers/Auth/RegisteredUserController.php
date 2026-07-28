<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\District;
use App\Models\Facility;
use App\Models\Designation;
use App\Models\User;
use App\Services\RegistrationRoleService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    protected RegistrationRoleService $roleService;

    public function __construct(RegistrationRoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $provinces = Province::orderBy('name')->get();
        $districts = District::orderBy('name')->get();
        $designations = Designation::orderBy('name')->get();

        // Join with provinces to get the province name for each facility
        $facilities = Facility::join('provinces', 'facilities.province_id', '=', 'provinces.id')
            ->select('facilities.id', 'facilities.name', 'provinces.name as province_name')
            ->orderBy('facilities.name')
            ->get();

        return view('auth.register', compact('provinces', 'districts', 'facilities', 'designations'));
    }

    /**
     * Show registration success page with auto-redirect to login.
     */
    public function registerSuccess(): View
    {
        return view('auth.register-success');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Get designation to determine role type
        $designation = Designation::find($request->designation_id);
        if (!$designation) {
            throw ValidationException::withMessages(['designation_id' => 'Invalid designation selected']);
        }

        // Get validation rules based on designation
        $rules = $this->roleService->getValidationRules($designation->name);
        $validated = $request->validate($rules);

        // Prepare user data
        $userData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization' => $request->organization,
            'designation_id' => $request->designation_id,
            'ec_number' => $request->ec_number,
            'status' => 'pending',
        ];

        // Add assignment type based on role
        $requirements = $this->roleService->getAssignmentRequirements($designation->name);
        $userData['assignment_type'] = $requirements['assignment_type'];

        // Add conditional fields
        if ($this->roleService->isFacilityBased($designation->name)) {
            $userData['facility_id'] = $request->facility_id;
            $userData['department_id'] = $request->department_id ?? null;
        } elseif ($this->roleService->isProvinceBased($designation->name)) {
            $userData['province_id'] = $request->province_id;
        } elseif ($this->roleService->isDistrictBased($designation->name)) {
            $userData['district_id'] = $request->district_id;
        }
        // National level users don't need geographic assignment

        $user = User::create($userData);

        // Assign roles based on designation
        $this->assignRolesByDesignation($user);

        event(new Registered($user));

        return redirect(route('register-success', absolute: false));
    }

    /**
     * Assign roles to user based on their designation.
     */
    private function assignRolesByDesignation(User $user): void
    {
        if (!$user->designation_id) {
            return;
        }

        $designation = Designation::find($user->designation_id);
        if (!$designation) {
            return;
        }

        // Map designation names to actual roles
        $roleMap = [
            'supervisor' => 'Supervisor',
            'matron' => 'Supervisor',
            'sister' => 'Supervisor',
            'medical doctor' => 'Medical Practitioner',
            'doctor' => 'Medical Practitioner',
            'dmo' => 'District Medical Officer',
            'district medical officer' => 'District Medical Officer',
            'pmd' => 'Provincial Medical Director',
            'provincial medical director' => 'Provincial Medical Director',
            'admin' => 'Hospital Administrator',
            'hospital administrator' => 'Hospital Administrator',
            'nssa' => 'NSSA Officer',
            'claimed officer' => 'NSSA Officer',
            'oh officer' => 'Occupational Health Officer',
            'occupational health' => 'Occupational Health Officer',
            'hr officer' => 'Human Resources Officer',
            'human resources' => 'Human Resources Officer',
            'labour inspector' => 'Labour Inspector',
            'labor inspector' => 'Labour Inspector',
            'social welfare' => 'Social Welfare Officer',
        ];

        $designationName = strtolower($designation->name);
        $assignedRole = null;
        
        foreach ($roleMap as $pattern => $role) {
            if (strpos($designationName, $pattern) !== false) {
                $assignedRole = $role;
                break;
            }
        }

        if ($assignedRole) {
            $user->syncRoles($assignedRole);
            
            // Mark as supervisor if supervisor role is assigned
            if ($assignedRole === 'Supervisor') {
                $user->update(['is_supervisor' => true]);
            }
        }
    }
}