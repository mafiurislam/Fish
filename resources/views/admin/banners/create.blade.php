@extends('layouts.admin')

@section('title', 'Add New Banner')
@section('admin_title', 'Create Banner')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.banners.index') }}" class="text-xs text-slate-500 hover:text-emerald-700 flex items-center gap-1 font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Banners
        </a>
    </div>

    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Banner Main Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Exotic Live Aquatic Fishes & Plant Setup" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                @error('title') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Subtitle / Description</label>
                <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="e.g. Pure bred healthy fishes delivered directly to your doorstep in Alipurduar." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Highlight Badge</label>
                <input type="text" name="badge" value="{{ old('badge') }}" placeholder="e.g. 100% HEALTHY GUARANTEE" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Placement Position *</label>
                <select name="position" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-700 focus:outline-hidden">
                    <option value="hero_slider" {{ old('position') === 'hero_slider' ? 'selected' : '' }}>Hero Carousel Slider (Homepage Top)</option>
                    <option value="promo_strip" {{ old('position') === 'promo_strip' ? 'selected' : '' }}>Middle Promotional Banner Strip</option>
                    <option value="featured_banner" {{ old('position') === 'featured_banner' ? 'selected' : '' }}>Featured Seasonal Banner</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Button Text *</label>
                <input type="text" name="button_text" value="{{ old('button_text', 'Shop Now') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Button URL / Link *</label>
                <input type="text" name="button_link" value="{{ old('button_link', '/products') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Background Gradient (Optional)</label>
                <input type="text" name="bg_gradient" value="{{ old('bg_gradient', 'from-emerald-700 to-teal-800') }}" placeholder="from-emerald-700 to-teal-800" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Display Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div class="md:col-span-2 p-4 bg-slate-50 rounded-2xl border border-slate-200" x-data="{ bannerPreview: null }">
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    ব্যানার ইমেজ (সরাসরি ছবি আপলোড করুন) *
                </label>
                <div class="space-y-3">
                    <input type="file" 
                           name="image" 
                           accept="image/*" 
                           required
                           @change="const f = $event.target.files[0]; if (f) bannerPreview = URL.createObjectURL(f)"
                           class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white cursor-pointer shadow-2xs">
                    <p class="text-[11px] text-slate-500">
                        💡 কোনো ইমেজ লিঙ্ক বা ইউআরএল দিতে হবে না। সরাসরি আপনার কম্পিউটার বা ফোন থেকে ব্যানার ছবি সিলেক্ট করুন (রীতিমতো 1200x450 বা ল্যান্ডস্কেপ ফরম্যাট)।
                    </p>

                    <template x-if="bannerPreview">
                        <div class="mt-3">
                            <span class="text-[11px] font-bold text-emerald-700 block mb-1">ব্যানার লাইভ প্রিভিউ:</span>
                            <div class="w-full h-44 rounded-2xl overflow-hidden border border-emerald-400 bg-slate-900 shadow-md">
                                <img :src="bannerPreview" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded-sm border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs font-bold text-slate-700">Active & Displayed on Storefront</span>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.banners.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold transition text-xs">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs transition text-xs">
                Create Banner
            </button>
        </div>
    </form>
</div>
@endsection
