@extends('layouts.admin')

@section('title', "Edit Product: {$product->name}")
@section('admin_title', 'প্রোডাক্ট এডিট (Edit Product)')

@section('content')
<div class="max-w-3xl mx-auto space-y-5"
     x-data="{
         newPrimaryPreview: null,
         newPrimaryIsVideo: false,
         galleryPreviews: [],
         handlePrimaryFile(e) {
             const file = e.target.files[0];
             if (!file) {
                 this.newPrimaryPreview = null;
                 this.newPrimaryIsVideo = false;
                 return;
             }
             this.newPrimaryPreview = URL.createObjectURL(file);
             this.newPrimaryIsVideo = file.type.startsWith('video/');
         },
         handleGalleryFiles(e) {
             this.galleryPreviews = [];
             Array.from(e.target.files || []).forEach(file => {
                 this.galleryPreviews.push({
                     url: URL.createObjectURL(file),
                     isVideo: file.type.startsWith('video/'),
                     name: file.name
                 });
             });
         }
     }">

    <!-- Top Action Header -->
    <div class="flex flex-wrap items-center justify-between gap-2 bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-700 hover:underline font-bold flex items-center gap-1">
                <span>&larr; সব প্রোডাক্ট লিস্টে ফিরে যান</span>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading mt-0.5 truncate max-w-xs sm:max-w-md">
                এডিট: {{ $product->name }}
            </h1>
        </div>
        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="px-3 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-100 transition">
            <span>🌐 লাইভ পেজ দেখুন</span>
            <span>↗</span>
        </a>
    </div>


    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5 text-xs">
        @csrf
        @method('PUT')

        <!-- 1. Product Name -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-3">
            <label class="block font-extrabold text-slate-900 text-sm sm:text-base font-heading">
                ১. প্রোডাক্টের নাম (Product Name) <span class="text-rose-500">*</span>
            </label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $product->name) }}"
                   required
                   class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-bold text-sm focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
        </div>

        <!-- 2. Thumbnail + Gallery (Images & Videos) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">২. প্রোডাক্টের ছবি / ভিডিও</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">বর্তমান থাম্বনেইল ও গ্যালারি ম্যানেজ করুন অথবা নতুন ছবি / ভিডিও যোগ করুন</p>
            </div>

            <!-- Current Media -->
            @if($product->images->count() > 0)
                <div class="space-y-2">
                    <label class="block font-bold text-slate-700 text-xs">বর্তমান থাম্বনেইল ও গ্যালারি ({{ $product->images->count() }} টি):</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($product->images as $img)
                            <div class="relative group rounded-2xl bg-slate-50 border-2 {{ $img->is_primary ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} p-2 flex flex-col justify-between gap-2">
                                <div class="w-full aspect-square rounded-xl bg-white overflow-hidden flex items-center justify-center relative">
                                    @if($img->is_video)
                                        <video src="{{ $img->url }}" class="w-full h-full object-cover" controls muted playsinline></video>
                                        <span class="absolute top-1.5 right-1.5 bg-rose-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow">▶ VIDEO</span>
                                    @else
                                        <img src="{{ $img->url }}" class="w-full h-full object-contain" onerror="this.src='/images/nkd-logo.jpg'">
                                    @endif

                                    @if($img->is_primary)
                                        <span class="absolute top-1.5 left-1.5 bg-emerald-600 text-white text-[9px] font-black px-2 py-0.5 rounded-md shadow">
                                            ★ থাম্বনেইল
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between gap-1 pt-1">
                                    @if(!$img->is_primary)
                                        <button type="submit"
                                                form="set-prim-{{ $img->id }}"
                                                class="flex-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[10px] font-bold py-1 px-2 rounded-lg transition text-center">
                                            থাম্বনেইল করুন
                                        </button>
                                    @else
                                        <span class="text-[10px] font-bold text-emerald-700 px-1">থাম্বনেইল</span>
                                    @endif

                                    <button type="submit"
                                            form="del-img-{{ $img->id }}"
                                            class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[10px] font-bold py-1 px-2 rounded-lg transition"
                                            title="ডিলিট করুন">
                                        🗑️ মুছুন
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <!-- Replace Thumbnail (Image or Video) -->
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2.5">
                    <label class="block font-extrabold text-slate-800 text-xs">
                        নতুন থাম্বনেইল (ছবি অথবা ভিডিও)
                    </label>
                    <input type="file"
                           name="primary_image"
                           accept="image/*,video/*"
                           @change="handlePrimaryFile"
                           class="w-full bg-white border border-slate-300 rounded-xl p-2 text-slate-700 file:bg-emerald-600 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1.5 file:font-bold file:mr-2 cursor-pointer">
                    <p class="text-[10px] text-slate-500">ছবি (JPG, PNG, WEBP) অথবা ভিডিও (MP4, WEBM, MOV)</p>

                    <template x-if="newPrimaryPreview">
                        <div class="mt-2 p-2 bg-white rounded-xl border border-emerald-400 flex items-center gap-3">
                            <template x-if="!newPrimaryIsVideo">
                                <img :src="newPrimaryPreview" class="w-16 h-16 rounded-lg object-contain">
                            </template>
                            <template x-if="newPrimaryIsVideo">
                                <video :src="newPrimaryPreview" class="w-20 h-16 rounded-lg object-cover" controls muted playsinline></video>
                            </template>
                            <span class="text-[11px] font-bold text-emerald-700">নতুন থাম্বনেইল প্রিভিউ</span>
                        </div>
                    </template>
                </div>

                <!-- Add Gallery Images/Videos -->
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2.5">
                    <label class="block font-extrabold text-slate-800 text-xs">
                        গ্যালারিতে ছবি ও ভিডিও যোগ করুন
                    </label>
                    <input type="file"
                           name="gallery_images[]"
                           multiple
                           accept="image/*,video/*"
                           @change="handleGalleryFiles"
                           class="w-full bg-white border border-slate-300 rounded-xl p-2 text-slate-700 file:bg-slate-800 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1.5 file:font-bold file:mr-2 cursor-pointer">
                    <p class="text-[10px] text-slate-500">থাম্বনেইলের নিচে ছোট গ্যালারিতে দেখাবে</p>

                    <template x-if="galleryPreviews.length > 0">
                        <div class="flex flex-wrap gap-2 pt-1">
                            <template x-for="(item, idx) in galleryPreviews" :key="idx">
                                <div class="w-14 h-14 rounded-lg bg-white border border-emerald-400 p-0.5 overflow-hidden relative">
                                    <template x-if="!item.isVideo">
                                        <img :src="item.url" class="w-full h-full object-cover rounded">
                                    </template>
                                    <template x-if="item.isVideo">
                                        <div class="w-full h-full relative">
                                            <video :src="item.url" class="w-full h-full object-cover rounded" muted playsinline></video>
                                            <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-white text-[10px] font-bold">▶</span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- 3. Price & Quantity -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">৩. প্রাইস ও কোয়ান্টিটি</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        প্রাইস (Price ₹) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-black text-slate-500 text-sm">₹</span>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="base_price"
                               value="{{ old('base_price', (float)$product->base_price) }}"
                               required
                               class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl pl-8 pr-3.5 py-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        কোয়ান্টিটি / স্টক (Quantity) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           step="1"
                           min="0"
                           name="stock_quantity"
                           value="{{ old('stock_quantity', (float)$product->stock_quantity) }}"
                           required
                           class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        মিনিমাম কোয়ান্টিটি (Min Order) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           step="1"
                           min="1"
                           name="min_order_quantity"
                           value="{{ old('min_order_quantity', (int)max(1, $product->min_order_quantity ?? 1)) }}"
                           required
                           class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    <span class="text-[10px] text-slate-500 block mt-1">কাস্টমারকে কমপক্ষে এতগুলো কিনতে হবে</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto text-center px-5 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 font-bold transition">
                বাতিল করুন
            </a>
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-extrabold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                💾 পরিবর্তন সেভ করুন
            </button>
        </div>
    </form>

    <!-- Hidden Individual Media Action Forms -->
    @foreach($product->images as $img)
        <form id="del-img-{{ $img->id }}" action="{{ route('admin.products.images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('এই ফাইলটি ডিলিট করতে চান?');">
            @csrf
            @method('DELETE')
        </form>
        <form id="set-prim-{{ $img->id }}" action="{{ route('admin.products.images.primary', $img->id) }}" method="POST">
            @csrf
        </form>
    @endforeach

</div>
@endsection
