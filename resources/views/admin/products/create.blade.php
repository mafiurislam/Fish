@extends('layouts.admin')

@section('title', 'Add New Product')
@section('admin_title', 'নতুন প্রোডাক্ট আপলোড (Upload Product)')

@section('content')
<div class="max-w-3xl mx-auto space-y-5"
     x-data="{
         primaryPreviewUrl: null,
         primaryIsVideo: false,
         galleryPreviews: [],
         showExtraOptions: false,
         handlePrimaryFile(e) {
             const file = e.target.files[0];
             if (!file) {
                 this.primaryPreviewUrl = null;
                 this.primaryIsVideo = false;
                 return;
             }
             this.primaryPreviewUrl = URL.createObjectURL(file);
             this.primaryIsVideo = file.type.startsWith('video/');
         },
         handleGalleryFiles(e) {
             this.galleryPreviews = [];
             const files = Array.from(e.target.files || []);
             files.forEach(file => {
                 this.galleryPreviews.push({
                     url: URL.createObjectURL(file),
                     isVideo: file.type.startsWith('video/'),
                     name: file.name
                 });
             });
         }
     }">

    <!-- Top Back Bar -->
    <div class="flex items-center justify-between bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-700 hover:underline font-bold flex items-center gap-1">
                <span>&larr; সব প্রোডাক্ট লিস্টে ফিরে যান</span>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading mt-0.5">সিম্পল প্রোডাক্ট আপলোড</h1>
        </div>
        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-2.5 py-1 rounded-xl">
            ছবি ও ভিডিও সাপোর্টেড
        </span>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
        @csrf

        <!-- Main Simplified Card: Name, Price, Quantity & Min/Max Order Limits -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">১. প্রোডাক্টের নাম, প্রাইস ও কোয়ান্টিটি</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">শুধুমাত্র এই জরুরি তথ্যগুলো দিলেই প্রোডাক্ট আপলোড হয়ে যাবে</p>
            </div>

            <!-- 1. Product Name -->
            <div>
                <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                    প্রোডাক্টের নাম (Product Name) <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="যেমন: Red Cap Oranda Goldfish / Halfmoon Betta Pair"
                       class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-bold text-sm focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <!-- 2. Price & Stock Quantity -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        প্রাইস / দাম (Price ₹) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-black text-slate-500 text-sm">₹</span>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="base_price"
                               value="{{ old('base_price') }}"
                               required
                               placeholder="150"
                               class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl pl-8 pr-3.5 py-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        মোট স্টক কোয়ান্টিটি (Total Stock Quantity) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           step="1"
                           min="0"
                           name="stock_quantity"
                           value="{{ old('stock_quantity', 100) }}"
                           required
                           placeholder="100"
                           class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <!-- 3. Dynamic Customer Order Limits (Min & Max Quantity Set by Owner) -->
            <div class="p-4 bg-emerald-50/70 border border-emerald-200/80 rounded-2xl space-y-3">
                <div class="flex items-center gap-2">
                    <span class="text-base">🎯</span>
                    <div>
                        <h4 class="font-extrabold text-xs sm:text-sm text-emerald-950">কাস্টমার অর্ডার কোয়ান্টিটি লিমিট (Owner Dynamic Control)</h4>
                        <p class="text-[11px] text-emerald-800">কাস্টমারকে সর্বনিম্ন কটা কিনতে হবে এবং সর্বোচ্চ কটা কিনতে পারবে তা এখানে সেট করুন</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:gap-4 pt-1">
                    <div class="bg-white p-3 rounded-xl border border-emerald-200 shadow-2xs">
                        <label class="block font-extrabold text-slate-800 text-xs mb-1">
                            মিনিমাম কটা কিনতে হবে (Min Qty) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number"
                               step="1"
                               min="1"
                               name="min_order_quantity"
                               value="{{ old('min_order_quantity', 1) }}"
                               required
                               class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-2.5 text-slate-900 font-black text-sm focus:outline-hidden">
                        <span class="text-[10px] text-slate-500 block mt-1">ওয়েবসাইটে এই সংখ্যাটি অটো-সেট হয়ে থাকবে</span>
                    </div>

                    <div class="bg-white p-3 rounded-xl border border-emerald-200 shadow-2xs">
                        <label class="block font-extrabold text-slate-800 text-xs mb-1">
                            ম্যাক্সিমাম কটা কেনা যাবে (Max Qty) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number"
                               step="1"
                               min="1"
                               name="max_order_quantity"
                               value="{{ old('max_order_quantity', 20) }}"
                               required
                               class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-2.5 text-slate-900 font-black text-sm focus:outline-hidden">
                        <span class="text-[10px] text-slate-500 block mt-1">কাস্টমার এর বেশি সিলেক্ট করতে পারবে না</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Main Thumbnail & Gallery (Both Images & Videos Supported) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">২. প্রোডাক্টের ছবি ও ভিডিও (Thumbnail & Gallery Media)</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">মেইন থাম্বনেইল এবং নিচের গ্যালারিতে যেকোনো ছবি অথবা ভিডিও (MP4/WebM/MOV) আপলোড করতে পারবেন</p>
            </div>

            <!-- Main Thumbnail (Image OR Video) -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 space-y-3">
                <label class="block font-extrabold text-slate-900 text-xs sm:text-sm">
                    মেইন প্রোডাক্ট থাম্বনেইল — ছবি অথবা ভিডিও (Main Image or Video) <span class="text-rose-500">*</span>
                </label>

                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <!-- Main Media Live Preview Box -->
                    <div class="w-36 h-36 sm:w-40 sm:h-40 rounded-2xl bg-white border-2 border-dashed border-emerald-400 p-2 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-xs relative">
                        <template x-if="primaryPreviewUrl && !primaryIsVideo">
                            <img :src="primaryPreviewUrl" class="w-full h-full object-contain rounded-xl">
                        </template>
                        <template x-if="primaryPreviewUrl && primaryIsVideo">
                            <div class="w-full h-full relative">
                                <video :src="primaryPreviewUrl" class="w-full h-full object-cover rounded-xl" controls muted playsinline></video>
                                <span class="absolute top-1.5 left-1.5 bg-rose-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full shadow">▶ VIDEO</span>
                            </div>
                        </template>
                        <template x-if="!primaryPreviewUrl">
                            <div class="text-center p-2 space-y-1">
                                <span class="text-3xl block">📸 / 🎬</span>
                                <span class="text-[11px] text-slate-500 font-bold block">মেইন থাম্বনেইল প্রিভিউ</span>
                                <span class="text-[9px] text-slate-400 block">ছবি বা ভিডিও</span>
                            </div>
                        </template>
                    </div>

                    <div class="flex-1 w-full space-y-2">
                        <input type="file"
                               name="primary_image"
                               accept="image/*,video/*"
                               @change="handlePrimaryFile"
                               class="w-full bg-white border border-slate-300 rounded-xl p-2.5 text-slate-700 file:bg-emerald-600 file:hover:bg-emerald-700 file:text-white file:border-0 file:rounded-lg file:px-3.5 file:py-2 file:font-bold file:mr-3 cursor-pointer">
                        <div class="flex flex-wrap gap-1.5 text-[10px] text-slate-500 font-semibold">
                            <span class="bg-white border border-slate-200 px-2 py-0.5 rounded-md">✅ JPG, PNG, WEBP</span>
                            <span class="bg-white border border-slate-200 px-2 py-0.5 rounded-md">✅ MP4, WEBM, MOV ভিডিও</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Small Gallery Images & Videos Below Thumbnail -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 space-y-3">
                <div>
                    <label class="block font-extrabold text-slate-900 text-xs sm:text-sm">
                        গ্যালারি ছবি ও ভিডিও (Gallery Images & Videos — নিচে ছোট ছোট করে দেখাবে)
                    </label>
                    <p class="text-[11px] text-slate-500 mt-0.5">একসাথে একাধিক ছবি এবং ভিডিও সিলেক্ট করে আপলোড করতে পারেন</p>
                </div>

                <input type="file"
                       name="gallery_images[]"
                       multiple
                       accept="image/*,video/*"
                       @change="handleGalleryFiles"
                       class="w-full bg-white border border-slate-300 rounded-xl p-2.5 text-slate-700 file:bg-slate-800 file:hover:bg-slate-900 file:text-white file:border-0 file:rounded-lg file:px-3.5 file:py-2 file:font-bold file:mr-3 cursor-pointer">

                <!-- Live Preview of Selected Gallery Thumbnails -->
                <template x-if="galleryPreviews.length > 0">
                    <div class="pt-2">
                        <div class="text-[11px] font-bold text-emerald-700 mb-2">সিলেক্ট করা গ্যালারি ফাইল (<span x-text="galleryPreviews.length"></span> টি):</div>
                        <div class="flex flex-wrap gap-2.5">
                            <template x-for="(item, idx) in galleryPreviews" :key="idx">
                                <div class="w-20 h-20 rounded-xl bg-white border-2 border-emerald-400 p-1 flex items-center justify-center overflow-hidden relative shadow-2xs">
                                    <template x-if="!item.isVideo">
                                        <img :src="item.url" class="w-full h-full object-cover rounded-lg">
                                    </template>
                                    <template x-if="item.isVideo">
                                        <div class="w-full h-full relative">
                                            <video :src="item.url" class="w-full h-full object-cover rounded-lg" muted playsinline></video>
                                            <span class="absolute inset-0 flex items-center justify-center bg-slate-900/40 text-white text-xs font-black rounded-lg">▶</span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Optional Collapsible Extra Settings (Category / Description / Compare Price if owner ever wants) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs">
            <button type="button"
                    @click="showExtraOptions = !showExtraOptions"
                    class="w-full p-4 flex items-center justify-between text-left font-bold text-xs text-slate-700 hover:bg-slate-50 transition">
                <span class="flex items-center gap-2">
                    <span>⚙️</span>
                    <span>অতিরিক্ত অপশন (ক্যাটাগরি, ডেসক্রিপশন বা ডিসকাউন্ট — ঐচ্ছিক / Optional)</span>
                </span>
                <span class="text-emerald-600 font-extrabold" x-text="showExtraOptions ? 'বন্ধ করুন ▲' : 'খুলুন ▼'"></span>
            </button>

            <div x-show="showExtraOptions" x-cloak class="p-4 sm:p-6 pt-0 border-t border-slate-100 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">ক্যাটাগরি (Category)</label>
                        <select name="category_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">রেগুলার MRP প্রাইস (ঐচ্ছিক)</label>
                        <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price') }}" placeholder="যেমন: 200" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">প্রোডাক্টের বিবরণ (Description - ঐচ্ছিক)</label>
                    <textarea name="description" rows="2" placeholder="মাছের সাইজ, খাবার বা যত্ন সম্পর্কে কিছু লিখতে চাইলে..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto text-center px-5 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 font-bold transition">
                বাতিল করুন
            </a>
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-extrabold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                ✅ প্রোডাক্ট সেভ ও আপলোড করুন
            </button>
        </div>

    </form>

</div>
@endsection
