<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('role')->latest()->paginate(10);
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('admin.users.create', [
            'roles' => Role::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        DB::transaction(function () use ($validated, $request) {

            $validated['password'] = Hash::make($validated['password']);
            $validated['is_active'] = $request->boolean('is_active');

            $user = User::create($validated);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'create',
                'target_type' => User::class,
                'target_id' => $user->id,
                'metadata' => ['name' => $user->name],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        return redirect()->route('users.index')->with('success', 'User created');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => Role::all()
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request, $user, $validated) {

            if ($request->filled('password')) {
                $validated['password'] = Hash::make($request->password);
            } else {
                unset($validated['password']);
            }

            $validated['is_active'] = $request->boolean('is_active');

            $user->update($validated);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'update',
                'target_type' => User::class,
                'target_id' => $user->id,
                'metadata' => ['name' => $user->name],
            ]);
        });

        return redirect()->route('users.index')->with('success', 'Updated');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete yourself');
        }

        $user->delete();

        return back()->with('success', 'Deleted');
    }
}