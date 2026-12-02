<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->paginate(25),
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ]);

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = (bool) $validated['is_active'];
        $user->password = Hash::make($validated['password']);
        $user->email_verified_at = now();
        $user->save();

        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(User::ROLES)],
            'is_active' => ['required', 'boolean'],
        ]);

        $changesRoleOrActiveState = $user->role === User::ROLE_ADMIN_IT
            && ($validated['role'] !== User::ROLE_ADMIN_IT || ! (bool) $validated['is_active']);

        if ($changesRoleOrActiveState && User::where('role', User::ROLE_ADMIN_IT)->where('is_active', true)->count() <= 1) {
            return back()->withErrors([
                'role' => 'Admin IT aktif terakhir tidak dapat dinonaktifkan atau diganti rolenya.',
            ])->withInput();
        }

        if ($user->is(auth()->user()) && ($validated['role'] !== User::ROLE_ADMIN_IT || ! (bool) $validated['is_active'])) {
            return back()->withErrors([
                'role' => 'Anda tidak dapat menurunkan role atau menonaktifkan akun sendiri.',
            ])->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = (bool) $validated['is_active'];
        $user->save();

        return back()->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->password = Hash::make($validated['password']);
        $user->setRememberToken(null);
        $user->save();

        return back()->with('success', 'Password pengguna berhasil direset.');
    }
}
