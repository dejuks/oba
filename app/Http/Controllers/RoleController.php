<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $commonPermissions = [
            'dashboard.view' => 'View Dashboard',
            'dashboard.stats' => 'View Statistics',
            'users.view' => 'View Users',
            'users.create' => 'Create Users',
            'users.edit' => 'Edit Users',
            'users.delete' => 'Delete Users',
            'users.toggle' => 'Enable/Disable Users',
            'vacancies.view' => 'View Vacancies',
            'vacancies.create' => 'Create Vacancies',
            'vacancies.edit' => 'Edit Vacancies',
            'vacancies.delete' => 'Delete Vacancies',
            'vacancies.publish' => 'Publish Vacancies',
            'news.view' => 'View News',
            'news.create' => 'Create News',
            'news.edit' => 'Edit News',
            'news.delete' => 'Delete News',
            'news.publish' => 'Publish News',
            'reports.view' => 'View Reports',
            'reports.export' => 'Export Reports',
            'settings.view' => 'View Settings',
            'settings.manage' => 'Manage Settings',
        ];
        
        return view('admin.roles.create', compact('commonPermissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles|max:255',
            'display_name' => 'required|string|max:255',
            'permissions' => 'array',
        ]);
        
        $validated['permissions'] = $request->permissions ?? [];
        
        Role::create($validated);
        
        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $commonPermissions = [
            'dashboard.view' => 'View Dashboard',
            'dashboard.stats' => 'View Statistics',
            'users.view' => 'View Users',
            'users.create' => 'Create Users',
            'users.edit' => 'Edit Users',
            'users.delete' => 'Delete Users',
            'users.toggle' => 'Enable/Disable Users',
            'vacancies.view' => 'View Vacancies',
            'vacancies.create' => 'Create Vacancies',
            'vacancies.edit' => 'Edit Vacancies',
            'vacancies.delete' => 'Delete Vacancies',
            'vacancies.publish' => 'Publish Vacancies',
            'news.view' => 'View News',
            'news.create' => 'Create News',
            'news.edit' => 'Edit News',
            'news.delete' => 'Delete News',
            'news.publish' => 'Publish News',
            'reports.view' => 'View Reports',
            'reports.export' => 'Export Reports',
            'settings.view' => 'View Settings',
            'settings.manage' => 'Manage Settings',
        ];
        
        return view('admin.roles.edit', compact('role', 'commonPermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles')->ignore($role->id)],
            'display_name' => 'required|string|max:255',
            'permissions' => 'array',
        ]);
        
        $validated['permissions'] = $request->permissions ?? [];
        
        $role->update($validated);
        
        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        // Prevent deleting roles that have users
        if ($role->users()->count() > 0) {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete role with assigned users.');
        }
        
        // Prevent deleting super-admin role
        if ($role->name === 'super-admin') {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete Super Admin role.');
        }
        
        $role->delete();
        
        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}