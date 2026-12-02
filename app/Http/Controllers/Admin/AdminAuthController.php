<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($request->input('username'));
        $password = $request->input('password');

        // 1. Primary lookup: exact match on admin/staff username (ID)
        $user = User::where('username', $login)
            ->whereIn('role', ['admin', 'staff'])
            ->first();

        // 2. Fallback to email or phone ONLY for accounts that do not have a username set yet
        if (!$user) {
            $user = User::where(function ($q) {
                    $q->whereNull('username')
                      ->orWhere('username', '');
                })
                ->where(function ($q) use ($login) {
                    $q->where('email', $login)
                      ->orWhere('phone', $login);
                })
                ->whereIn('role', ['admin', 'staff'])
                ->first();
        }

        if ($user && Hash::check($password, $user->password)) {
            if (!$user->is_active) {
                return back()->with('error', 'Your admin account has been deactivated. Please contact system administrator.');
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'username' => 'Invalid username or password. Please verify credentials and try again.',
        ])->withInput($request->only('username', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'You have been logged out of the Admin Console.');
    }
}
