@extends('layouts.admin')

@section('title', 'Admin Login & Security')
@section('admin_title', 'Admin Login & Password')

@section('content')
<div class="max-w-4xl space-y-5"
     x-data="{
         showNewPass: false,
         showConfirmPass: false,
         newPassword: '',
         confirmPassword: '',
         copied: false,
         copyUsername(val) {
             if (navigator.clipboard) {
                 navigator.clipboard.writeText(val);
                 this.copied = true;
                 setTimeout(() => this.copied = false, 2000);
             }
         },
         get passwordStrength() {
             const p = this.newPassword || '';
             if (!p) return { label: '', color: 'bg-slate-200', width: '0%', text: 'text-slate-400' };
             let score = 0;
             if (p.length >= 6) score++;
             if (p.length >= 10) score++;
             if (/[A-Z]/.test(p) && /[a-z]/.test(p)) score++;
             if (/[0-9]/.test(p)) score++;
             if (/[^A-Za-z0-9]/.test(p)) score++;
             if (score <= 2) return { label: 'Weak', color: 'bg-rose-500', width: '35%', text: 'text-rose-600' };
             if (score <= 3) return { label: 'Medium', color: 'bg-amber-500', width: '68%', text: 'text-amber-600' };
             return { label: 'Strong', color: 'bg-emerald-500', width: '100%', text: 'text-emerald-600' };
         },
         get passwordsMatch() {
             return this.newPassword.length > 0 && this.confirmPassword.length > 0 && this.newPassword === this.confirmPassword;
         },
         get passwordsMismatch() {
             return this.confirmPassword.length > 0 && this.newPassword !== this.confirmPassword;
         }
     }">

    <!-- Page Intro & Active Admin Account Overview -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center text-xl flex-shrink-0">
                    🔐
                </div>
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg text-slate-900 font-heading">Admin Login ID, Username &amp; Password</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Change your Admin Panel Username / ID and Password anytime. Saving new credentials permanently replaces and removes the previous login details.
                    </p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 self-start sm:self-center px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-extrabold whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Active Admin</span>
            </span>
        </div>

        <!-- Current Active Login Credentials Summary -->
        @php
            $activeLoginId = $adminUser->username ?: $adminUser->email;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5 pt-4 border-t border-slate-100 text-xs">
            <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Current Login Username / ID</div>
                <div class="mt-1.5 flex items-center justify-between gap-2">
                    <span class="font-mono font-extrabold text-sm text-slate-900 truncate">{{ $activeLoginId }}</span>
                    <button type="button"
                            @click="copyUsername(@js($activeLoginId))"
                            class="px-2 py-1 rounded-lg bg-white border border-slate-200 hover:border-emerald-300 text-[10px] font-bold text-slate-600 hover:text-emerald-700 transition cursor-pointer flex-shrink-0">
                        <span x-text="copied ? 'Copied!' : 'Copy'">Copy</span>
                    </button>
                </div>
            </div>

            <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Admin Display Name</div>
                <div class="mt-1.5 font-extrabold text-sm text-slate-900 truncate">{{ $adminUser->name }}</div>
            </div>

            <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Password Status</div>
                <div class="mt-1.5 font-bold text-xs text-emerald-700 flex items-center gap-1.5">
                    <span>🛡️</span>
                    <span>Encrypted (Hidden)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Instant Post-Update Confirmation Banner -->
    @if(session('credentials_updated_summary'))
        @php $summary = session('credentials_updated_summary'); @endphp
        <div class="bg-emerald-50 border-2 border-emerald-300 rounded-2xl p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2 text-emerald-900 font-extrabold text-sm font-heading">
                        <span>✅</span>
                        <span>New Admin Credentials Are Now Live!</span>
                    </div>
                    <p class="text-xs text-emerald-800">
                        Your previous login credentials have been permanently removed. From now on, sign in to the Admin Console using:
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                        <span class="px-3 py-1 rounded-lg bg-white border border-emerald-200 font-mono font-extrabold text-slate-900">
                            Username / ID: {{ $summary['new_username'] }}
                        </span>
                        @if($summary['password_changed'])
                            <span class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-bold">
                                New Password Saved
                            </span>
                        @endif
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST" class="flex-shrink-0">
                    @csrf
                    <button type="submit"
                            class="w-full sm:w-auto px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        Logout &amp; Test New Login &rarr;
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Credentials Change Form -->
    <form action="{{ route('admin.credentials.update') }}" method="POST" class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-xs space-y-5">
        @csrf

        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                <span>Set New Admin Username / ID &amp; Password</span>
            </h4>
            <span class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800">
                Replaces Old Login
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <!-- Admin Username / ID -->
            <div>
                <label for="username" class="block font-bold text-slate-700 mb-1.5">
                    New Admin Username / ID <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username', $adminUser->username ?? '') }}"
                       required
                       autocomplete="off"
                       placeholder="e.g. nkd_admin_2026"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                <p class="text-[11px] text-slate-500 mt-1.5">
                    Use letters, numbers, <code class="font-mono">.</code>, <code class="font-mono">_</code>, <code class="font-mono">-</code>, or <code class="font-mono">@</code> (no spaces). Old Username/ID will stop working immediately.
                </p>
            </div>

            <!-- Admin Display Name -->
            <div>
                <label for="name" class="block font-bold text-slate-700 mb-1.5">
                    Admin Display Name
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $adminUser->name) }}"
                       placeholder="e.g. Store Owner"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                <p class="text-[11px] text-slate-500 mt-1.5">
                    Shown inside the Admin Dashboard header and sidebar.
                </p>
            </div>

            <!-- New Password -->
            <div>
                <label for="new_password" class="block font-bold text-slate-700 mb-1.5">
                    New Password
                </label>
                <div class="relative">
                    <input :type="showNewPass ? 'text' : 'password'"
                           id="new_password"
                           name="new_password"
                           x-model="newPassword"
                           autocomplete="new-password"
                           placeholder="Enter new password (min 4 chars)"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-3.5 pr-11 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                    <button type="button"
                            @click="showNewPass = !showNewPass"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer"
                            title="Show or hide password">
                        <span x-text="showNewPass ? '🙈' : '👁️'" class="text-sm"></span>
                    </button>
                </div>

                <!-- Live Password Strength Bar -->
                <div x-show="newPassword.length > 0" x-cloak class="mt-2 space-y-1">
                    <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300"
                             :class="passwordStrength.color"
                             :style="'width: ' + passwordStrength.width"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] font-bold">
                        <span class="text-slate-400">Strength:</span>
                        <span :class="passwordStrength.text" x-text="passwordStrength.label"></span>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">
                    Enter a new password to replace the old password (leave blank only if keeping current password).
                </p>
            </div>

            <!-- Confirm New Password -->
            <div>
                <label for="new_password_confirmation" class="block font-bold text-slate-700 mb-1.5">
                    Confirm New Password
                </label>
                <div class="relative">
                    <input :type="showConfirmPass ? 'text' : 'password'"
                           id="new_password_confirmation"
                           name="new_password_confirmation"
                           x-model="confirmPassword"
                           autocomplete="new-password"
                           placeholder="Re-enter new password"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-3.5 pr-11 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                    <button type="button"
                            @click="showConfirmPass = !showConfirmPass"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer"
                            title="Show or hide password">
                        <span x-text="showConfirmPass ? '🙈' : '👁️'" class="text-sm"></span>
                    </button>
                </div>

                <div class="mt-1.5 min-h-[16px]">
                    <p x-show="passwordsMatch" x-cloak class="text-[11px] font-bold text-emerald-600">
                        ✓ Passwords match
                    </p>
                    <p x-show="passwordsMismatch" x-cloak class="text-[11px] font-bold text-rose-600">
                        ✗ Passwords do not match
                    </p>
                    <p x-show="!passwordsMatch && !passwordsMismatch" class="text-[11px] text-slate-500">
                        Re-type your new password carefully so you don't lock yourself out.
                    </p>
                </div>
            </div>
        </div>

        <!-- Important Notice & Logout Option -->
        <div class="bg-amber-50/80 border border-amber-200/90 rounded-xl p-3.5 text-xs text-amber-900 space-y-2">
            <div class="font-bold flex items-center gap-1.5">
                <span>⚠️</span>
                <span>Important: Old Username &amp; Password Will Be Removed Immediately</span>
            </div>
            <p class="text-[11px] text-amber-800 leading-relaxed">
                Once you click <strong>Save New Login Credentials</strong>, your old username and password are permanently overwritten and can no longer be used to log in. Make sure you note down your new Username/ID and Password.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2 border-t border-slate-100">
            <label class="inline-flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer select-none">
                <input type="checkbox"
                       name="logout_after_save"
                       value="1"
                       class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500/30">
                <span>Log me out immediately after saving so I can sign in with the new credentials</span>
            </label>

            <button type="submit"
                    class="px-7 py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-extrabold text-xs rounded-xl shadow-sm shadow-emerald-600/20 transition flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>Save New Login Credentials</span>
            </button>
        </div>
    </form>

    <!-- Recent Credential Activity Audit Log -->
    @if($recentCredentialLogs->isNotEmpty())
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs space-y-3">
            <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <span>🕒</span>
                <span>Recent Credential Updates</span>
            </h4>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($recentCredentialLogs as $log)
                    <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <span class="text-slate-700 font-medium">{{ $log->description }}</span>
                        <span class="text-[11px] text-slate-400 font-mono whitespace-nowrap">{{ $log->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
