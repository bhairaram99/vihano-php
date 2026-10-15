<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = [
            User::ROLE_SUPER_ADMIN => 'Super Administrator (Full System Access)',
            User::ROLE_ADMIN => 'Administrator (CMS, Menus & Settings Access)',
            User::ROLE_EDITOR => 'Editor (Page Content & Media Management)',
            User::ROLE_SEO_MANAGER => 'SEO Manager (SEO, Indexing & Redirects)',
        ];

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_EDITOR, User::ROLE_SEO_MANAGER])],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            'is_active' => 'boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        AuditLog::record('user_created', "Created administrator user {$user->name} with role {$user->role}", $user);

        return redirect()->route('admin.users.index')->with('success', "Administrator {$user->name} created.");
    }

    public function edit(User $user)
    {
        $roles = [
            User::ROLE_SUPER_ADMIN => 'Super Administrator (Full System Access)',
            User::ROLE_ADMIN => 'Administrator (CMS, Menus & Settings Access)',
            User::ROLE_EDITOR => 'Editor (Page Content & Media Management)',
            User::ROLE_SEO_MANAGER => 'SEO Manager (SEO, Indexing & Redirects)',
        ];

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_EDITOR, User::ROLE_SEO_MANAGER])],
            'password' => ['nullable', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        AuditLog::record('user_updated', "Updated administrator user {$user->name} ({$user->role})", $user);

        return redirect()->route('admin.users.index')->with('success', "Administrator {$user->name} updated.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isSuperAdmin() && User::where('role', User::ROLE_SUPER_ADMIN)->count() <= 1) {
            return back()->with('error', 'Cannot delete the only Super Administrator in the system.');
        }

        $name = $user->name;
        $user->delete();

        AuditLog::record('user_deleted', "Deleted administrator {$name}");

        return back()->with('success', "User '{$name}' removed.");
    }
}
