@extends('layouts.admin')

@section('title', 'Add New Product')
@section('admin_title', 'Upload Product')

@section('content')
<div class="max-w-3xl mx-auto space-y-5"
     x-data="productMediaUploader({
         uploadUrl: '{{ route('admin.products.media.upload') }}',
         csrfRefreshUrl: '{{ route('admin.products.media.csrf') }}',
         csrfToken: '{{ csrf_token() }}',
         isEdit: false
     })">

    <!-- Top Back Bar -->
    <div class="flex items-center justify-between bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-700 hover:underline font-bold flex items-center gap-1">
                <span>&larr; Back to All Products</span>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading mt-0.5">Upload New Product</h1>
        </div>
        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-2.5 py-1 rounded-xl">
            Image &amp; Video Supported
        </span>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" @submit.prevent="submitForm" class="space-y-5 text-xs">
        @csrf
        <input type="hidden" name="uploaded_primary_path" :value="primary.path">
        <template x-for="item in gallery.filter(g => g.path)" :key="item.id">
            <input type="hidden" name="uploaded_gallery_paths[]" :value="item.path">
        </template>

        <!-- 1. Product Name & Category -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-4">
            <div class="space-y-2">
                <label class="block font-extrabold text-slate-900 text-sm sm:text-base font-heading">
                    1. Product Name <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="e.g. Red Cap Oranda Goldfish / Vitamin C Serum / Basmati Rice"
                       class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-bold text-sm focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
                <div class="flex items-center justify-between gap-2">
                    <label class="block font-extrabold text-slate-900 text-xs sm:text-sm">
                        Category <span class="text-rose-500">*</span>
                    </label>
                    <a href="{{ route('admin.categories.create') }}" class="text-[11px] font-bold text-emerald-700 hover:underline">
                        + Add New Category
                    </a>
                </div>
                <select name="category_id"
                        required
                        class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-bold text-xs sm:text-sm focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $categories->first()?->id) === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-slate-500">Product will appear when customers click this category circle on the website.</p>
            </div>
        </div>

        <!-- 2. Thumbnail (Image or Video) + Gallery (Images & Videos) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">2. Product Image / Video</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Upload a thumbnail image or video. You can also add multiple images and videos to the gallery below.</p>
            </div>

            <!-- Thumbnail (Image OR Video) -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 space-y-3">
                <label class="block font-extrabold text-slate-900 text-xs sm:text-sm">
                    Thumbnail Image or Video <span class="text-rose-500">*</span>
                </label>

                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <div class="w-36 h-36 sm:w-40 sm:h-40 rounded-2xl bg-white border-2 border-dashed border-emerald-400 p-2 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-xs relative">
                        <template x-if="primary.url && !primary.isVideo">
                            <img :src="primary.url" class="w-full h-full object-contain rounded-xl">
                        </template>
                        <template x-if="primary.url && primary.isVideo">
                            <div class="w-full h-full relative">
                                <video :src="primary.url" class="w-full h-full object-cover rounded-xl" controls muted playsinline></video>
                                <span class="absolute top-1.5 left-1.5 bg-rose-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full shadow">▶ VIDEO</span>
                            </div>
                        </template>
                        <template x-if="!primary.url">
                            <div class="text-center p-2 space-y-1">
                                <span class="text-3xl block">📸 / 🎬</span>
                                <span class="text-[11px] text-slate-500 font-bold block">Thumbnail Preview</span>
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
                            <span class="bg-white border border-slate-200 px-2 py-0.5 rounded-md">✅ MP4, WEBM, MOV Video</span>
                        </div>

                        <!-- Instant Background Upload Progress -->
                        <template x-if="primary.status === 'uploading'">
                            <div class="bg-white border border-emerald-200 rounded-xl p-2.5 space-y-1.5">
                                <div class="flex items-center justify-between text-[11px] font-bold text-emerald-700">
                                    <span>⏳ Uploading in background...</span>
                                    <span x-text="primary.progress + '%'"></span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 transition-all duration-150" :style="`width: ${primary.progress}%`"></div>
                                </div>
                            </div>
                        </template>
                        <template x-if="primary.status === 'done'">
                            <div class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold px-2.5 py-1 rounded-lg">
                                <span>✅ Ready for instant submit</span>
                            </div>
                        </template>
                        <template x-if="primary.status === 'error'">
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-bold px-2.5 py-1.5 rounded-lg" x-text="primary.error"></div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Gallery (Images & Videos) -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 space-y-3">
                <div>
                    <label class="block font-extrabold text-slate-900 text-xs sm:text-sm">
                        Gallery Images &amp; Videos
                    </label>
                    <p class="text-[11px] text-slate-500 mt-0.5">Displayed as small thumbnails below the main thumbnail. You can select multiple images and videos at once.</p>
                </div>

                <input type="file"
                       name="gallery_images[]"
                       multiple
                       accept="image/*,video/*"
                       @change="handleGalleryFiles"
                       class="w-full bg-white border border-slate-300 rounded-xl p-2.5 text-slate-700 file:bg-slate-800 file:hover:bg-slate-900 file:text-white file:border-0 file:rounded-lg file:px-3.5 file:py-2 file:font-bold file:mr-3 cursor-pointer">

                <template x-if="gallery.length > 0">
                    <div class="pt-2">
                        <div class="text-[11px] font-bold text-emerald-700 mb-2">
                            Gallery Files (<span x-text="gallery.length"></span>):
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <template x-for="item in gallery" :key="item.id">
                                <div class="w-24 h-24 rounded-xl bg-white border-2 p-1 flex items-center justify-center overflow-hidden relative shadow-2xs"
                                     :class="item.status === 'error' ? 'border-rose-400' : (item.status === 'done' ? 'border-emerald-500' : 'border-amber-400')">
                                    <template x-if="!item.isVideo">
                                        <img :src="item.url" class="w-full h-full object-cover rounded-lg">
                                    </template>
                                    <template x-if="item.isVideo">
                                        <div class="w-full h-full relative">
                                            <video :src="item.url" class="w-full h-full object-cover rounded-lg" muted playsinline></video>
                                            <span class="absolute inset-0 flex items-center justify-center bg-slate-900/35 text-white text-xs font-black rounded-lg pointer-events-none">▶</span>
                                        </div>
                                    </template>
                                    <button type="button"
                                            @click="removeGalleryItem(item.id)"
                                            class="absolute top-1 right-1 w-5 h-5 rounded-full bg-slate-900/75 hover:bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center z-10 cursor-pointer"
                                            title="Remove">&times;</button>
                                    <template x-if="item.status === 'uploading'">
                                        <div class="absolute inset-x-1 bottom-1 bg-slate-900/80 text-white text-[9px] font-bold px-1.5 py-0.5 rounded text-center">
                                            <span x-text="item.progress + '%'"></span>
                                        </div>
                                    </template>
                                    <template x-if="item.status === 'done'">
                                        <span class="absolute bottom-1 left-1 bg-emerald-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow">✓</span>
                                    </template>
                                    <template x-if="item.status === 'error'">
                                        <span class="absolute bottom-1 left-1 bg-rose-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow">!</span>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- 3. Price & Quantity -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">3. Price &amp; Quantity</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        Price (₹) <span class="text-rose-500">*</span>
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
                        Per Piece Price (₹)
                    </label>
                    <div class="flex bg-slate-50 border border-slate-300 rounded-xl overflow-hidden">
                        <span class="px-3 flex items-center font-black text-slate-500 text-sm bg-slate-100 border-r border-slate-200 select-none">₹</span>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="per_piece_price"
                               value="{{ old('per_piece_price') }}"
                               placeholder="25"
                               class="w-full min-w-0 bg-slate-50 focus:bg-white px-3 py-3 text-slate-900 font-black text-base focus:outline-hidden">
                        <span class="px-3 flex items-center font-extrabold text-emerald-700 text-xs bg-emerald-50 border-l border-emerald-200 whitespace-nowrap select-none">
                            per pieces
                        </span>
                    </div>
                    <span class="text-[10px] text-slate-500 block mt-1">Enter only the price number — "per pieces" is added automatically</span>
                </div>

                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        Quantity / Stock <span class="text-rose-500">*</span>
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

                <div>
                    <label class="block font-extrabold text-slate-800 text-xs sm:text-sm mb-1.5">
                        Min Order Quantity <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           step="1"
                           min="1"
                           name="min_order_quantity"
                           value="{{ old('min_order_quantity', 1) }}"
                           required
                           class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    <span class="text-[10px] text-slate-500 block mt-1">Minimum quantity a customer must order</span>
                </div>
            </div>
        </div>

        <template x-if="submitError">
            <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-bold" x-text="submitError"></div>
        </template>

        <!-- Submit Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto text-center px-5 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 font-bold transition">
                Cancel
            </a>
            <button type="submit"
                    :disabled="submitting"
                    class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 active:scale-[0.99] text-white font-extrabold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                <span x-show="!submitting">✅ Upload Product</span>
                <span x-show="submitting && isUploading" x-cloak>⏳ Finishing Upload (<span x-text="overallProgress"></span>%)...</span>
                <span x-show="submitting && !isUploading" x-cloak>⚡ Saving Product...</span>
            </button>
        </div>
    </form>
</div>
@include('admin.products._media-uploader-script')
@endsection
