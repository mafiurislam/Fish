@extends('layouts.app')

@section('title', 'Saved Addresses - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6" x-data="{ showModal: false }">

    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-xs text-slate-400 gap-2 mb-1">
                <a href="{{ route('account.dashboard') }}" class="hover:text-emerald-600">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Addresses</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">My Saved Addresses</h1>
        </div>
        <button type="button" @click="showModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-sm transition">
            + Add New Address
        </button>
    </div>

    <!-- Address Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($addresses as $addr)
            <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs flex flex-col justify-between space-y-4 {{ $addr->is_default ? 'ring-2 ring-emerald-500' : '' }}">
                <div>
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <span class="font-bold text-sm text-slate-900">{{ $addr->recipient_name }}</span>
                        <div class="flex items-center gap-1.5">
                            @if($addr->is_default)
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Default</span>
                            @endif
                            <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">{{ $addr->address_type }}</span>
                        </div>
                    </div>

                    <div class="text-xs text-slate-600 mt-3 space-y-1 leading-relaxed">
                        <p>{{ $addr->address_line1 }}</p>
                        @if($addr->address_line2) <p>{{ $addr->address_line2 }}</p> @endif
                        @if($addr->landmark) <p class="text-slate-500">Landmark: {{ $addr->landmark }}</p> @endif
                        <p class="font-bold text-slate-800">{{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}</p>
                        <p class="text-slate-500 font-mono pt-1">Phone: {{ $addr->phone }}</p>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    @if(!$addr->is_default)
                        <form action="{{ route('account.addresses.default', $addr->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-emerald-600 hover:text-emerald-800 font-bold hover:underline">
                                Set as Default
                            </button>
                        </form>
                    @else
                        <span class="text-slate-400 font-semibold text-[11px]">Primary delivery address</span>
                    @endif

                    <form action="{{ route('account.addresses.destroy', $addr->id) }}" method="POST" onsubmit="return confirm('Remove this address?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold hover:underline">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white rounded-3xl border border-slate-200 p-8 text-center text-slate-400 text-xs">
                No addresses saved yet. Click "+ Add New Address" above.
            </div>
        @endforelse
    </div>

    <!-- Add Address Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 p-4 text-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="showModal = false"></div>
            
            <div class="inline-block bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg sm:w-full z-10 p-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-base font-bold text-slate-900 font-heading">Add New Delivery Address</h3>
                    <button type="button" @click="showModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
                </div>

                <form action="{{ route('account.addresses.store') }}" method="POST" class="space-y-3.5 text-xs">
                    @csrf

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Recipient Name *</label>
                            <input type="text" name="recipient_name" required placeholder="Name" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Phone Number *</label>
                            <input type="tel" name="phone" required placeholder="Phone" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Address Line 1 *</label>
                        <input type="text" name="address_line1" required placeholder="House / Flat / Street" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Area / Society</label>
                            <input type="text" name="address_line2" placeholder="Colony / Area" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Landmark</label>
                            <input type="text" name="landmark" placeholder="Near Metro / Park" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">PIN Code *</label>
                            <input type="text" name="pincode" required placeholder="560001" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">City *</label>
                            <input type="text" name="city" value="Bangalore" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">State *</label>
                            <input type="text" name="state" value="Karnataka" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Address Type</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="address_type" value="home" checked class="text-emerald-600">
                                <span>Home</span>
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="address_type" value="work" class="text-emerald-600">
                                <span>Work</span>
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="address_type" value="other" class="text-emerald-600">
                                <span>Other</span>
                            </label>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer pt-1">
                        <input type="checkbox" name="is_default" value="1" class="text-emerald-600 rounded">
                        <span>Make this my default delivery address</span>
                    </label>

                    <div class="pt-4 flex justify-end gap-2">
                        <button type="button" @click="showModal = false" class="px-4 py-2 border rounded-xl">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
