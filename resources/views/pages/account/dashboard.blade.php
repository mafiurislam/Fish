@extends('layouts.app')

@section('title', 'My Account - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Profile Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-2xl flex items-center justify-center shadow-md">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 font-heading">{{ $user->name }}</h1>
                <p class="text-xs text-slate-500">{{ $user->email }} • {{ $user->phone }}</p>
                <div class="mt-1 flex items-center gap-2">
                    <span class="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Verified Customer</span>
                    @if($user->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="inline-block bg-amber-100 text-amber-900 text-[10px] font-bold px-2 py-0.5 rounded-full hover:underline">
                            🛡️ Staff Access
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="flex items-center gap-2">
            <a href="{{ route('account.profile') }}" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                Edit Profile
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-xs font-bold text-slate-600 transition">
                    Sign Out
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('account.orders') }}" class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400">Total Orders</span>
                <div class="text-2xl font-extrabold text-slate-900 mt-1 font-heading">{{ $recentOrders->count() }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                📦
            </div>
        </a>

        <a href="{{ route('account.addresses') }}" class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400">Saved Addresses</span>
                <div class="text-2xl font-extrabold text-slate-900 mt-1 font-heading">{{ $addressesCount }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                📍
            </div>
        </a>

        <a href="{{ route('account.wishlist') }}" class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400">Wishlist Items</span>
                <div class="text-2xl font-extrabold text-slate-900 mt-1 font-heading">{{ $wishlistCount }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                ❤️
            </div>
        </a>
    </div>

    <!-- Recent Orders Section -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900 font-heading">Recent Orders</h2>
            <a href="{{ route('account.orders') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                View All Orders &rarr;
            </a>
        </div>

        @if($recentOrders->count() > 0)
            <div class="divide-y divide-slate-100">
                @foreach($recentOrders as $order)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-slate-900 font-mono">{{ $order->order_number }}</span>
                                <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase {{ $order->status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </div>
                            <div class="text-slate-500">
                                Placed on {{ $order->created_at->format('d M Y, h:i A') }} • {{ $order->items->count() }} items • Slot: {{ $order->delivery_slot }}
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="text-right sm:pr-4">
                                <div class="text-sm font-extrabold text-slate-900">₹{{ number_format($order->total_amount, 2) }}</div>
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">{{ $order->payment_method }} • {{ $order->payment_status }}</div>
                            </div>

                            <a href="{{ route('account.orders.track', $order->order_number) }}" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold transition">
                                Track Live
                            </a>
                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold transition">
                                Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-slate-400 text-xs">
                No orders yet. Start stocking your grocery pantry!
            </div>
        @endif
    </div>

</div>
@endsection
