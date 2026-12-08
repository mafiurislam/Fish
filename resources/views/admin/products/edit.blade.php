@extends('layouts.admin')

@section('title', "Edit Product: {$product->name}")
@section('admin_title', 'Edit Product')

@section('content')
<div class="max-w-3xl mx-auto space-y-5"
     x-data="productMediaUploader({
         uploadUrl: '{{ route('admin.products.media.upload') }}',
         csrfRefreshUrl: '{{ route('admin.products.media.csrf') }}',
         csrfToken: '{{ csrf_token() }}',
         isEdit: true
     })">

    <!-- Top Action Header -->
    <div class="flex flex-wrap items-center justify-between gap-2 bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-700 hover:underline font-bold flex items-center gap-1">
                <span>&larr; Back to All Products</span>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading mt-0.5 truncate max-w-xs sm:max-w-md">
                Edit: {{ $product->name }}
            </h1>
        </div>
        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="px-3 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-100 transition">
            <span>🌐 View Live Page</span>
            <span>↗</span>
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          @submit.prevent="submitForm"
          class="space-y-5 text-xs">
        @csrf
        @method('PUT')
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
                       value="{{ old('name', $product->name) }}"
                       required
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
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- 2. Thumbnail + Gallery (Images & Videos) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">2. Product Image / Video</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Manage current thumbnail and gallery media, or add new images and videos</p>
            </div>

            <!-- Current Media -->
            @if($product->images->count() > 0)
                <div class="space-y-2">
                    <label class="block font-bold text-slate-700 text-xs">Current Thumbnail &amp; Gallery ({{ $product->images->count() }}):</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($product->images as $img)
                            <div class="relative group rounded-2xl bg-slate-50 border-2 {{ $img->is_primary ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} p-2 flex flex-col justify-between gap-2">
                                <div class="w-full aspect-square rounded-xl bg-white overflow-hidden flex items-center justify-center relative">
                                    @if($img->is_video)
                                        <video src="{{ $img->url }}" preload="metadata" class="w-full h-full object-cover" controls muted playsinline></video>
                                        <span class="absolute top-1.5 right-1.5 bg-rose-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow">▶ VIDEO</span>
                                    @else
                                        <img src="{{ $img->url }}" class="w-full h-full object-contain" onerror="this.src='/images/nkd-logo.jpg'">
                                    @endif

                                    @if($img->is_primary)
                                        <span class="absolute top-1.5 left-1.5 bg-emerald-600 text-white text-[9px] font-black px-2 py-0.5 rounded-md shadow">
                                            ★ Thumbnail
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between gap-1 pt-1">
                                    @if(!$img->is_primary)
                                        <button type="submit"
                                                form="set-prim-{{ $img->id }}"
                                                class="flex-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[10px] font-bold py-1 px-2 rounded-lg transition text-center">
                                            Set Primary
                                        </button>
                                    @else
                                        <span class="text-[10px] font-bold text-emerald-700 px-1">Primary</span>
                                    @endif

                                    <button type="submit"
                                            form="del-img-{{ $img->id }}"
                                            class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[10px] font-bold py-1 px-2 rounded-lg transition"
                                            title="Delete">
                                        🗑️ Delete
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
                        New Thumbnail (Image or Video)
                    </label>
                    <input type="file"
                           name="primary_image"
                           accept="image/*,video/*"
                           @change="handlePrimaryFile"
                           class="w-full bg-white border border-slate-300 rounded-xl p-2 text-slate-700 file:bg-emerald-600 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1.5 file:font-bold file:mr-2 cursor-pointer">
                    <p class="text-[10px] text-slate-500">Image (JPG, PNG, WEBP) or Video (MP4, WEBM, MOV)</p>

                    <template x-if="primary.url">
                        <div class="mt-2 p-2 bg-white rounded-xl border border-emerald-400 space-y-2">
                            <div class="flex items-center gap-3">
                                <template x-if="!primary.isVideo">
                                    <img :src="primary.url" class="w-16 h-16 rounded-lg object-contain">
                                </template>
                                <template x-if="primary.isVideo">
                                    <video :src="primary.url" class="w-20 h-16 rounded-lg object-cover" controls muted playsinline></video>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[11px] font-bold text-emerald-700 block">New Thumbnail</span>
                                    <span x-show="primary.status === 'uploading'" class="text-[10px] font-bold text-amber-600" x-text="`Uploading ${primary.progress}%...`"></span>
                                    <span x-show="primary.status === 'done'" class="text-[10px] font-bold text-emerald-600">✅ Ready</span>
                                    <span x-show="primary.status === 'error'" class="text-[10px] font-bold text-rose-600" x-text="primary.error"></span>
                                </div>
                            </div>
                            <div x-show="primary.status === 'uploading'" class="w-full h-1 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 transition-all duration-150" :style="`width: ${primary.progress}%`"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Add Gallery Images/Videos -->
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2.5">
                    <label class="block font-extrabold text-slate-800 text-xs">
                        Add Gallery Images &amp; Videos
                    </label>
                    <input type="file"
                           name="gallery_images[]"
                           multiple
                           accept="image/*,video/*"
                           @change="handleGalleryFiles"
                           class="w-full bg-white border border-slate-300 rounded-xl p-2 text-slate-700 file:bg-slate-800 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1.5 file:font-bold file:mr-2 cursor-pointer">
                    <p class="text-[10px] text-slate-500">Displayed in the small gallery below the main thumbnail</p>

                    <template x-if="gallery.length > 0">
                        <div class="flex flex-wrap gap-2 pt-1">
                            <template x-for="item in gallery" :key="item.id">
                                <div class="w-16 h-16 rounded-lg bg-white border-2 p-0.5 overflow-hidden relative"
                                     :class="item.status === 'error' ? 'border-rose-400' : (item.status === 'done' ? 'border-emerald-500' : 'border-amber-400')">
                                    <template x-if="!item.isVideo">
                                        <img :src="item.url" class="w-full h-full object-cover rounded">
                                    </template>
                                    <template x-if="item.isVideo">
                                        <div class="w-full h-full relative">
                                            <video :src="item.url" class="w-full h-full object-cover rounded" muted playsinline></video>
                                            <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-white text-[10px] font-bold pointer-events-none">▶</span>
                                        </div>
                                    </template>
                                    <button type="button"
                                            @click="removeGalleryItem(item.id)"
                                            class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-slate-900/75 hover:bg-rose-600 text-white text-[9px] font-bold flex items-center justify-center z-10 cursor-pointer">&times;</button>
                                    <span x-show="item.status === 'uploading'" class="absolute inset-x-0.5 bottom-0.5 bg-slate-900/80 text-white text-[8px] font-bold text-center rounded" x-text="item.progress + '%'"></span>
                                    <span x-show="item.status === 'done'" class="absolute bottom-0.5 left-0.5 bg-emerald-600 text-white text-[8px] font-bold px-1 rounded">✓</span>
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
                               value="{{ old('base_price', (float)$product->base_price) }}"
                               required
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
                               value="{{ old('per_piece_price', $product->per_piece_price !== null ? (float)$product->per_piece_price : '') }}"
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
                           value="{{ old('stock_quantity', (float)$product->stock_quantity) }}"
                           required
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
                           value="{{ old('min_order_quantity', (int)max(1, $product->min_order_quantity ?? 1)) }}"
                           required
                           class="w-full bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-xl p-3 text-slate-900 font-black text-base focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    <span class="text-[10px] text-slate-500 block mt-1">Minimum quantity a customer must order</span>
                </div>
            </div>
        </div>

        <template x-if="submitError">
            <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-bold" x-text="submitError"></div>
        </template>

        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto text-center px-5 py-3 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 font-bold transition">
                Cancel
            </a>
            <button type="submit"
                    :disabled="submitting"
                    class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 active:scale-[0.99] text-white font-extrabold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                <span x-show="!submitting">💾 Save Changes</span>
                <span x-show="submitting && isUploading" x-cloak>⏳ Finishing Upload (<span x-text="overallProgress"></span>%)...</span>
                <span x-show="submitting && !isUploading" x-cloak>⚡ Saving Changes...</span>
            </button>
        </div>
    </form>

    <!-- Hidden Individual Media Action Forms -->
    @foreach($product->images as $img)
        <form id="del-img-{{ $img->id }}" action="{{ route('admin.products.images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this media file?');">
            @csrf
            @method('DELETE')
        </form>
        <form id="set-prim-{{ $img->id }}" action="{{ route('admin.products.images.primary', $img->id) }}" method="POST">
            @csrf
        </form>
    @endforeach

</div>
@include('admin.products._media-uploader-script')
@endsection
