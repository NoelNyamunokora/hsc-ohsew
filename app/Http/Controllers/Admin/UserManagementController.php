<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    /**
     * List all users with filters.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->with('roles')->latest()->paginate(20);
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show a single user (full profile).
     */
    public function show(User $user)
    {
        $user->load(['roles', 'facility', 'department', 'designation']);
        $roles = Role::all();

        if (request()->wantsJson()) {
            return response()->json([
                'id' => $user->id,
                'name' => "{$user->first_name} {$user->last_name}",
                'email' => $user->email,
                'status' => $user->status,
                'roles' => $user->roles->pluck('name')->toArray(),
                'facility' => $user->facility?->name
            ]);
        }

        return view('admin.users.show', compact('user', 'roles'));
    }

    /**
     * Update basic user information.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email,' . $user->id,
            'organization' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User information updated successfully.');
    }

    /**
     * Toggle user status (active, suspended, inactive).
     */
    public function toggleStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,suspended,inactive',
        ]);

        $user->status = $request->status;
        $user->save();

        return redirect()->route('admin.users.show', $user)
            ->with('success', "User status changed to " . ucfirst($request->status) . ".");
    }

    /**
     * Approve a pending user or update status (legacy).
     */
    public function approve(Request $request, User $user)
    {
        $request->validate([
            'status' => ['required', 'in:active,pending,rejected,suspended'],
        ]);

        $user->update(['status' => $request->status]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully.',
                'user' => $user
            ]);
        }

        return redirect()->back()->with('success', 'User status updated successfully.');
    }

    /**
     * Reject/suspend a user (legacy).
     */
    public function reject(Request $request, User $user)
    {
        $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update(['status' => 'rejected']);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User rejected successfully.'
            ]);
        }

        return redirect()->back()->with('success', 'User rejected.');
    }

    /**
     * Assign (sync) roles to a user – now accepts an array of roles.
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'roles'   => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        // Sync the given roles – this removes any roles not in the array.
        $user->syncRoles($request->roles ?? []);

        // Mark as supervisor if Supervisor role is assigned
        $isSupervisor = in_array('Supervisor', $request->roles ?? []);
        $user->update(['is_supervisor' => $isSupervisor]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Roles updated successfully.',
                'roles'   => $user->roles->pluck('name')
            ]);
        }

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Roles updated successfully.');
    }

    /**
     * Remove a single role from a user (still available).
     */
    public function removeRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'exists:roles,name'],
        ]);

        $user->removeRole($request->role);

        return redirect()->back()->with('success', 'Role removed.');
    }
}