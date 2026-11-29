@extends('layouts.app')

@section('title', 'Create Account - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 shadow-xl space-y-6">
        <div class="text-center space-y-1">
            <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" class="w-16 h-16 rounded-full object-cover mx-auto mb-2 border-2 border-emerald-500 shadow-md">
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Join N.K.D Aquatic Fish</h1>
            <p class="text-xs text-slate-500">Sign up for healthy ornamental live fish delivery, order tracking, and aquatic hobbyist care.</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div>
                <label for="name" class="block font-bold text-slate-700 mb-1">Full Name *</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Rahul Sharma"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div>
                <label for="email" class="block font-bold text-slate-700 mb-1">Email Address *</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="rahul@example.com"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div>
                <label for="phone" class="block font-bold text-slate-700 mb-1">Mobile Phone *</label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       required
                       placeholder="9876543210"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="password" class="block font-bold text-slate-700 mb-1">Password *</label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="At least 6 chars"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                </div>
                <div>
                    <label for="password_confirmation" class="block font-bold text-slate-700 mb-1">Confirm Password *</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Confirm"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                </div>
            </div>

            <div class="text-[11px] text-slate-500">
                By creating an account, you agree to our 
                <a href="{{ route('page.terms') }}" class="text-emerald-600 underline">Terms of Service</a> & 
                <a href="{{ route('page.privacy') }}" class="text-emerald-600 underline">Privacy Policy</a>.
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm py-3.5 rounded-2xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 transition">
                Create My Account
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Already registered? 
            <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:underline">Log in here</a>
        </div>
    </div>

</div>
@endsection
