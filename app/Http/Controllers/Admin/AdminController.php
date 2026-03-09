<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function adminDashboard(): View
    {
        return view('admin.admin_master');
    }

    public function usersList(): View
    {
        $usersData = User::where('role', 'user')->latest()->get();

        return view('admin.admin_users_list', compact('usersData'));
    }

    public function viewUser(User $user): View
    {
        $this->ensureUserRole($user);

        return view('admin.admin_user_view', compact('user'));
    }

    public function editUser(User $user): View
    {
        $this->ensureUserRole($user);

        return view('admin.admin_user_edit', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $this->ensureUserRole($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:0,1'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->address = $validated['address'] ?? null;
        $user->status = $validated['status'];
        $user->save();

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user): View
    {
        $this->ensureUserRole($user);

        return view('admin.admin_user_delete', compact('user'));
    }

    public function destroyUser(User $user): RedirectResponse
    {
        $this->ensureUserRole($user);

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    private function ensureUserRole(User $user): void
    {
        abort_if($user->role !== 'user', 404);
    }
}
