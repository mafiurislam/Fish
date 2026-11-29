@extends('layouts.app')

@section('title', 'Sign In - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 shadow-xl space-y-6">
        <div class="text-center space-y-1">
            <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" class="w-16 h-16 rounded-full object-cover mx-auto mb-2 border-2 border-emerald-500 shadow-md">
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Welcome Back</h1>
            <p class="text-xs text-slate-500">Sign in to your N.K.D Aquatic Fish account to access saved addresses and track orders.</p>
        </div>

        <!-- Quick Demo Credentials Selector -->
        <div class="bg-emerald-50/70 border border-emerald-200/70 rounded-2xl p-3.5 text-xs text-emerald-950 space-y-2"
             x-data="{
                 setAdmin() {
                     document.getElementById('email').value = 'admin@grambazar.com';
                     document.getElementById('password').value = 'Password@123';
                 },
                 setCustomer() {
                     document.getElementById('email').value = 'customer@example.com';
                     document.getElementById('password').value = 'Password@123';
                 }
             }">
            <div class="font-bold flex items-center gap-1.5">
                <span>🔑</span> Quick Demo Logins:
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" @click="setAdmin()" class="bg-white hover:bg-emerald-100 border border-emerald-300 rounded-xl p-2 text-left transition">
                    <div class="font-bold text-emerald-800">Store Admin</div>
                    <div class="text-[10px] text-slate-500">admin@grambazar.com</div>
                </button>
                <button type="button" @click="setCustomer()" class="bg-white hover:bg-emerald-100 border border-emerald-300 rounded-xl p-2 text-left transition">
                    <div class="font-bold text-emerald-800">Customer</div>
                    <div class="text-[10px] text-slate-500">customer@example.com</div>
                </button>
            </div>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div>
                <label for="email" class="block font-bold text-slate-700 mb-1">Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', 'customer@example.com') }}"
                       required
                       placeholder="you@example.com"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div>
                <label for="password" class="block font-bold text-slate-700 mb-1">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       value="Password@123"
                       required
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                    <span class="text-slate-600">Remember Me</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm py-3.5 rounded-2xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 transition">
                Sign In & Continue
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Don't have an account? 
            <a href="{{ route('register') }}" class="font-bold text-emerald-600 hover:underline">Create an account</a>
        </div>
    </div>

</div>
@endsection
