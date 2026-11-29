@extends('layouts.app')

@section('title', 'Profile Settings - GramBazar')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="flex items-center gap-2">
        <a href="{{ route('account.dashboard') }}" class="text-slate-400 hover:text-slate-600">&larr; Back to Dashboard</a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="pb-4 border-b border-slate-100">
            <h1 class="text-xl font-bold text-slate-900 font-heading">Personal Information</h1>
            <p class="text-xs text-slate-500">Update your account name, mobile number, and password.</p>
        </div>

        <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div>
                <label for="name" class="block font-bold text-slate-700 mb-1">Full Name</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div>
                <label for="email" class="block font-bold text-slate-700 mb-1">Email Address (Read-only)</label>
                <input type="email"
                       id="email"
                       value="{{ $user->email }}"
                       disabled
                       class="w-full bg-slate-100 border border-slate-200 rounded-xl p-3 text-xs text-slate-500 outline-hidden font-medium cursor-not-allowed">
            </div>

            <div>
                <label for="phone" class="block font-bold text-slate-700 mb-1">Mobile Phone Number</label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $user->phone) }}"
                       required
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h3 class="text-sm font-bold text-slate-800">Change Password (Optional)</h3>
                
                <div>
                    <label for="current_password" class="block font-bold text-slate-700 mb-1">Current Password</label>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           placeholder="Enter current password to change"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_password" class="block font-bold text-slate-700 mb-1">New Password</label>
                        <input type="password"
                               id="new_password"
                               name="new_password"
                               placeholder="Minimum 6 characters"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block font-bold text-slate-700 mb-1">Confirm New Password</label>
                        <input type="password"
                               id="new_password_confirmation"
                               name="new_password_confirmation"
                               placeholder="Repeat new password"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs py-3 px-6 rounded-xl shadow-md shadow-emerald-600/20 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
