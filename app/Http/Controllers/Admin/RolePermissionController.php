<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    /**
     * Display all roles.
     */
    public function indexRoles(Request $request)
    {
        $query = Role::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $roles = $query->withCount('permissions')->latest()->paginate(20);
        $totalPermissions = Permission::count();

        return view('admin.roles-permissions.roles.index', compact('roles', 'totalPermissions'));
    }

    /**
     * Show create role form.
     */
    public function createRole()
    {
        $permissions = Permission::orderBy('name')->get()->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        });

        return view('admin.roles-permissions.roles.create', compact('permissions'));
    }

    /**
     * Store a new role.
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Show edit role form.
     */
    public function editRole(Role $role)
    {
        $permissions = Permission::orderBy('name')->get()->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        });

        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('admin.roles-permissions.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update a role.
     */
    public function updateRole(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required', 'string', 'unique:roles,name,' . $role->id],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $role->update([
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Delete a role.
     */
    public function deleteRole(Role $role)
    {
        // Prevent deleting system roles
        $systemRoles = [
            'National Administrator',
            'Provincial Administrator',
            'District Administrator',
            'Supervisor',
            'Medical Practitioner',
            'Provincial Medical Director',
            'HR Officer',
            'Director of HR',
            'Investigator',
            'NSSA Claims Officer',
            'HSC Desk Officer',
            'Occupational Health Officer',
        ];
        if (in_array($role->name, $systemRoles)) {
            return redirect()->back()->with('error', 'Cannot delete system roles.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

    /**
     * Display all permissions.
     */
    public function indexPermissions(Request $request)
    {
        $query = Permission::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $category = $request->category;
            $query->where('name', 'like', "$category.%");
        }

        $permissions = $query->withCount('roles')->latest()->paginate(20);
        
        $categories = Permission::pluck('name')
            ->map(function ($name) {
                return explode('.', $name)[0];
            })
            ->unique()
            ->sort()
            ->values();

        return view('admin.roles-permissions.permissions.index', compact('permissions', 'categories'));
    }

    /**
     * Show create permission form.
     */
    public function createPermission()
    {
        return view('admin.roles-permissions.permissions.create');
    }

    /**
     * Store a new permission.
     */
    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'unique:permissions,name', 'regex:/^[a-z]+\.[a-z_]+$/'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Permission::create([
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Permission created successfully.');
    }

    /**
     * Show edit permission form.
     */
    public function editPermission(Permission $permission)
    {
        return view('admin.roles-permissions.permissions.edit', compact('permission'));
    }

    /**
     * Update a permission.
     */
    public function updatePermission(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => ['required', 'string', 'unique:permissions,name,' . $permission->id, 'regex:/^[a-z]+\.[a-z_]+$/'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $permission->update([
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Permission updated successfully.');
    }

    /**
     * Delete a permission.
     */
    public function deletePermission(Permission $permission)
    {
        if ($permission->roles()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete permission that is assigned to roles.');
        }

        $permission->delete();

        return redirect()->route('admin.permissions.index')->with('success', 'Permission deleted successfully.');
    }
}
