@extends('layouts.admin')

@section('title', 'Banners & Website Content')
@section('admin_title', 'Banners & Website Content')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'banners' }">

    <!-- Top Action Bar & Tabs Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Website Management</h3>
            <p class="text-xs text-slate-500 mt-0.5">Manage homepage banner sliders, promotional banners, and official store policy pages.</p>
        </div>

        <div class="flex items-center gap-2">
            <div class="bg-slate-100 p-0.5 rounded-xl flex text-xs font-semibold text-slate-600">
                <button type="button"
                        @click="activeTab = 'banners'"
                        :class="activeTab === 'banners' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                        class="px-3 py-1.5 rounded-lg transition font-bold">
                    Banners & Sliders
                </button>
                <button type="button"
                        @click="activeTab = 'content'"
                        :class="activeTab === 'content' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                        class="px-3 py-1.5 rounded-lg transition font-bold">
                    Website Policies & Content
                </button>
            </div>

            <a x-show="activeTab === 'banners'" href="{{ route('admin.banners.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Add Banner
            </a>
        </div>
    </div>

    <!-- Tab 1: Homepage Banners & Sliders -->
    <div x-show="activeTab === 'banners'" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($banners as $b)
                <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs flex flex-col justify-between hover:shadow-md transition">
                    <div class="relative h-44 bg-slate-50 flex items-center justify-center overflow-hidden border-b border-slate-100">
                        @if($b->image_url)
                            <img src="{{ $b->image_url }}" alt="{{ $b->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col justify-center items-center p-6 text-center {{ $b->bg_gradient ?? 'bg-gradient-to-r from-emerald-600 to-teal-700' }}">
                                @if($b->badge)
                                    <span class="bg-white/20 backdrop-blur-xs text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full mb-2">{{ $b->badge }}</span>
                                @endif
                                <h4 class="text-base font-extrabold text-white leading-tight font-heading">{{ $b->title }}</h4>
                                <p class="text-xs text-white/90 mt-1 line-clamp-2">{{ $b->subtitle }}</p>
                            </div>
                        @endif

                        <div class="absolute top-3 right-3 flex items-center gap-1">
                            @if($b->is_active)
                                <span class="bg-emerald-600 text-white font-bold text-[10px] px-2.5 py-0.5 rounded-full shadow-xs">Active</span>
                            @else
                                <span class="bg-slate-700 text-white font-bold text-[10px] px-2.5 py-0.5 rounded-full shadow-xs">Hidden</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between text-[11px] text-slate-400">
                            <span class="uppercase font-mono font-semibold tracking-wider text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ str_replace('_', ' ', $b->position) }}</span>
                            <span>Order: <strong>{{ $b->sort_order }}</strong></span>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-sm truncate font-heading">{{ $b->title }}</div>
                            <div class="text-xs text-slate-500 truncate mt-0.5">{{ $b->button_link }}</div>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-emerald-700 font-bold">Button: {{ $b->button_text }}</span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.banners.edit', $b) }}" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition" title="Edit">
                                    Edit
                                </a>
                                <form action="{{ route('admin.banners.destroy', $b) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold transition" title="Delete">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-white border border-slate-200/80 rounded-2xl p-12 text-center text-slate-400">
                    No promotional banners created yet. Click "+ Add Banner" to create your first slider.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Tab 2: Website Content & Policy Pages (Module 8 Requirements) -->
    <div x-show="activeTab === 'content'" x-cloak class="space-y-6">
        <form action="{{ route('admin.banners.content') }}" method="POST" class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h4 class="font-extrabold text-base text-slate-900 font-heading">Store Information & Policy Pages</h4>
                <p class="text-xs text-slate-500 mt-0.5">Update the legal, informational, and contact terms rendered on the storefront.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                <!-- About Us -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        About Us Page Content
                    </label>
                    <textarea name="about_us" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('about_us', $websiteContent['about_us']) }}</textarea>
                </div>

                <!-- Contact Us -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Contact Us Page Summary
                    </label>
                    <textarea name="contact_us" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('contact_us', $websiteContent['contact_us']) }}</textarea>
                </div>

                <!-- Privacy Policy -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Privacy Policy
                    </label>
                    <textarea name="privacy_policy" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('privacy_policy', $websiteContent['privacy_policy']) }}</textarea>
                </div>

                <!-- Terms & Conditions -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Terms & Conditions
                    </label>
                    <textarea name="terms_conditions" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('terms_conditions', $websiteContent['terms_conditions']) }}</textarea>
                </div>

                <!-- Return & Refund Policy -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                        Return & Refund Policy
                    </label>
                    <textarea name="refund_policy" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('refund_policy', $websiteContent['refund_policy']) }}</textarea>
                </div>

                <!-- Shipping Policy -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Shipping Policy
                    </label>
                    <textarea name="shipping_policy" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('shipping_policy', $websiteContent['shipping_policy']) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs transition text-xs">
                    Save Website Content & Policies
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
