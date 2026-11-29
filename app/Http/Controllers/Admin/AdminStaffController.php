<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staffMembers = User::whereIn('role', ['admin', 'staff'])->latest()->get();
        return view('admin.staff.index', compact('staffMembers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'role' => 'required|string|in:admin,staff',
            'password' => ['required', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        ActivityLog::record('staff_created', $user, "Created new {$user->role}: {$user->name} ({$user->email})");

        return back()->with('success', "Staff member '{$user->name}' added.");
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'role' => 'required|string|in:admin,staff',
            'password' => ['nullable', Password::min(6)],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();
        ActivityLog::record('staff_updated', $user, "Updated staff member: {$user->name}");

        return back()->with('success', "Staff member updated.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();
        ActivityLog::record('staff_deleted', null, "Deleted staff member: {$name}");

        return back()->with('success', "Staff member '{$name}' removed.");
    }
}
