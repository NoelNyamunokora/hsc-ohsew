<?php

namespace App\Http\Controllers;

use App\Models\User;

class EmployeeRecordController extends Controller
{
    /**
     * List all employees (HR view).
     */
    public function index()
    {
        $employees = User::with(['facility', 'department', 'designation'])
            ->where('status', 'active')
            ->orderBy('last_name')
            ->paginate(20);

        return view('hr.employees.index', compact('employees'));
    }

    /**
     * Show a single employee.
     */
    public function show(User $user)
    {
        $user->load(['facility', 'department', 'designation', 'injuryLeaves', 'claims']);
        return view('hr.employees.show', compact('user'));
    }
}