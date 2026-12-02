<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminCredentialController extends Controller
{
    public function index()
    {
        $adminUser = auth()->user();

        $recentCredentialLogs = ActivityLog::where('action', 'admin_credentials_updated')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.credentials.index', compact('adminUser', 'recentCredentialLogs'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        $request->merge([
            'username' => trim((string) $request->input('username', '')),
            'name' => $request->has('name') ? trim((string) $request->input('name', '')) : $user->name,
        ]);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:60',
                'regex:/^[A-Za-z0-9._@-]+$/',
                function (string $attribute, mixed $value, \Closure $fail) use ($user) {
                    $exists = User::whereRaw('LOWER(username) = ?', [strtolower((string) $value)])
                        ->where('id', '!=', $user->id)
                        ->exists();

                    if ($exists) {
                        $fail('This admin username / ID is already in use by another account.');
                    }
                },
            ],
            'new_password' => ['nullable', 'string', 'min:4', 'max:100', 'confirmed'],
            'logout_after_save' => ['nullable', 'boolean'],
        ], [
            'username.required' => 'Please enter a new Admin Username / ID.',
            'username.min' => 'Admin Username / ID must be at least 3 characters.',
            'username.regex' => 'Admin Username / ID may only contain letters, numbers, dots (.), underscores (_), hyphens (-), and @ (no spaces).',
            'new_password.min' => 'New password must be at least 4 characters.',
            'new_password.confirmed' => 'New password and Confirm New Password do not match.',
        ]);

        $oldUsername = $user->username ?: $user->email;
        $newUsername = $validated['username'];
        $newName = !empty($validated['name']) ? $validated['name'] : $user->name;
        $newPassword = $validated['new_password'] ?? null;

        $usernameChanged = $newUsername !== $user->username;
        $passwordChanged = !empty($newPassword);
        $nameChanged = $newName !== $user->name;

        if (!$usernameChanged && !$passwordChanged && !$nameChanged) {
            return back()->with('status', 'No changes were detected. Enter a new Username / ID or a New Password to update your login credentials.');
        }

        DB::transaction(function () use ($user, $newUsername, $newName, $newPassword, $passwordChanged) {
            $user->username = $newUsername;
            $user->name = $newName;

            if ($passwordChanged) {
                $user->password = Hash::make($newPassword);
            }

            // Invalidate any previous "Remember Me" cookies tied to old credentials
            $user->setRememberToken(Str::random(60));
            $user->save();
        });

        // Remove any other active sessions for this admin user when using database sessions
        try {
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }
        } catch (\Throwable $e) {
            // Non-fatal if sessions table is unavailable
        }

        $changes = [];
        if ($usernameChanged) {
            $changes[] = "Username/ID changed from '{$oldUsername}' to '{$newUsername}'";
        }
        if ($passwordChanged) {
            $changes[] = 'Password updated (old password removed)';
        }
        if ($nameChanged) {
            $changes[] = "Display name updated to '{$newName}'";
        }

        ActivityLog::record(
            'admin_credentials_updated',
            $user,
            'Admin login credentials updated: ' . implode('; ', $changes)
        );

        if ($request->boolean('logout_after_save')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('success', "Admin credentials updated! Old credentials removed. Please log in with your new Username/ID ({$user->username}) and Password.");
        }

        // Refresh active session cleanly with updated user record
        Auth::login($user, true);
        $request->session()->regenerate();

        return back()
            ->with('success', "Admin login credentials updated successfully! Active Username/ID is now '{$user->username}'. Old credentials have been permanently replaced.")
            ->with('credentials_updated_summary', [
                'new_username' => $user->username,
                'old_username' => $oldUsername,
                'username_changed' => $usernameChanged,
                'password_changed' => $passwordChanged,
                'updated_at' => now()->format('d M Y, h:i A'),
            ]);
    }
}
