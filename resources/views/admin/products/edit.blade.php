@extends('layouts.admin')

@section('title', "Edit Product: {$product->name}")
@section('admin_title', 'Edit Product')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
        <div>
            <nav class="flex text-xs text-slate-500 gap-2 mb-1">
                <a href="{{ route('admin.products.index') }}" class="hover:text-emerald-700 font-bold">&larr; Back to Products</a>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 font-heading">Edit Product: {{ $product->name }}</h1>
        </div>
        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="text-xs text-emerald-700 hover:underline font-bold flex items-center gap-1">
            <span>View on Live Store</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" 
          method="POST" 
          enctype="multipart/form-data" 
          x-data="{ isLoose: {{ $product->is_loose_weight ? 'true' : 'false' }}, newPrimaryPreview: null }"
          class="space-y-6 text-xs">
        @csrf
        @method('PUT')

        <!-- 1. General Information -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">1. General Information</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Unique SKU Code *</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 font-mono focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Brand / Breeder</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Type *</label>
                    <select name="product_type" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
                        <option value="packaged" {{ $product->product_type === 'packaged' ? 'selected' : '' }}>Packaged / Standard Item</option>
                        <option value="countable" {{ $product->product_type === 'countable' ? 'selected' : '' }}>Countable Unit (Piece, Pair)</option>
                        <option value="loose" {{ $product->product_type === 'loose' ? 'selected' : '' }}>Weight-Based Produce</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Short Description</label>
                <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Full Description</label>
                <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <!-- 2. Pricing & Currency -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">2. Pricing & Currency (INR ₹)</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Discount / Selling Price (₹) *</label>
                    <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $product->base_price) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-900 font-bold text-sm">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Regular MRP Price (₹)</label>
                    <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-900 font-bold text-sm">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Base Unit *</label>
                    <input type="text" name="base_unit" value="{{ old('base_unit', $product->base_unit) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                </div>
            </div>

            <!-- Loose Produce Toggle -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_loose_weight" value="1" {{ $product->is_loose_weight ? 'checked' : '' }} class="text-emerald-600 rounded">
                    <span>Enable Weight-Based Measurement Pricing</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div>
                        <label class="block text-[11px] text-slate-600 mb-1">Increment Step in Kg</label>
                        <input type="number" step="0.05" name="weight_increment_kg" value="{{ $product->weight_increment_kg }}" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-600 mb-1">Min Weight (Kg)</label>
                        <input type="number" step="0.05" name="min_weight_kg" value="{{ $product->min_weight_kg }}" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-600 mb-1">Max Weight (Kg)</label>
                        <input type="number" step="1" name="max_weight_kg" value="{{ $product->max_weight_kg }}" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Existing Variants -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">3. Configured Product Variants</h3>
            <div class="divide-y divide-slate-100">
                @forelse($product->variants as $v)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-slate-900">{{ $v->name }}</span>
                            <span class="text-slate-400 ml-2 font-mono">SKU: {{ $v->sku }}</span>
                            <span class="text-slate-500 ml-2">({{ $v->unit_label }})</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-bold text-emerald-700">₹{{ number_format($v->price, 2) }}</span>
                            <span class="text-slate-500">Stock: {{ $v->stock_quantity }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-xs py-3">No variants created. This product sells in default base units.</p>
                @endforelse
            </div>
        </div>

        <!-- 4. Stock & Inventory Management -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">4. Stock, Freshness & Expiry</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Current Stock Quantity *</label>
                    <input type="number" step="0.1" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-900 font-bold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Low-Stock Alert Threshold *</label>
                    <input type="number" step="1" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Freshness / Batch Info</label>
                    <input type="text" name="freshness_info" value="{{ old('freshness_info', $product->freshness_info) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                </div>
            </div>
        </div>

        <!-- 5. Current Images & Uploads -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">5. Product Gallery</h3>

            <!-- Existing Photos -->
            <div class="flex flex-wrap gap-4">
                @foreach($product->images as $img)
                    <div class="relative group w-24 h-24 rounded-2xl bg-slate-50 border border-slate-200 p-2 flex items-center justify-center">
                        <img src="{{ $img->url }}" class="w-full h-full object-contain">
                        @if($img->is_primary)
                            <span class="absolute top-1 left-1 bg-emerald-600 text-white text-[8px] font-black px-1.5 py-0.5 rounded">PRIMARY</span>
                        @endif
                        <button type="submit" form="del-img-{{ $img->id }}" class="absolute top-1 right-1 bg-rose-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] opacity-0 group-hover:opacity-100 transition shadow">
                            &times;
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <label class="block font-bold text-slate-800 mb-1">প্রাইমারি ছবি পরিবর্তন করুন (সরাসরি আপলোড)</label>
                    <input type="file" 
                           name="primary_image" 
                           accept="image/*" 
                           @change="const f = $event.target.files[0]; if (f) newPrimaryPreview = URL.createObjectURL(f)"
                           class="w-full bg-white border border-slate-200 rounded-xl p-2 text-slate-600 file:bg-emerald-600 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">সরাসরি কম্পিউটার/মোবাইল থেকে নতুন ছবি আপলোড করুন</p>
                    <template x-if="newPrimaryPreview">
                        <div class="mt-2 flex items-center gap-2">
                            <img :src="newPrimaryPreview" class="w-16 h-16 rounded-xl object-contain border border-emerald-500 p-1 bg-white">
                            <span class="text-[11px] font-bold text-emerald-700">নতুন ছবির প্রিভিউ</span>
                        </div>
                    </template>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <label class="block font-bold text-slate-800 mb-1">আরো অতিরিক্ত গ্যালারি ছবি যোগ করুন</label>
                    <input type="file" 
                           name="gallery_images[]" 
                           multiple 
                           accept="image/*" 
                           class="w-full bg-white border border-slate-200 rounded-xl p-2 text-slate-600 file:bg-slate-700 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">একসাথে একাধিক ছবি নির্বাচন করে আপলোড করতে পারেন</p>
                </div>
            </div>
        </div>

        <!-- 6. Flags -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs flex flex-wrap items-center gap-6">
            <label class="flex items-center gap-2 cursor-pointer text-slate-700">
                <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="text-emerald-600 rounded">
                <span class="font-semibold">Featured</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer text-slate-700">
                <input type="checkbox" name="is_best_seller" value="1" {{ $product->is_best_seller ? 'checked' : '' }} class="text-emerald-600 rounded">
                <span class="font-semibold">Best Seller</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer text-slate-700 ml-auto">
                <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="text-emerald-600 rounded">
                <span class="font-bold text-emerald-700">Active</span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold transition">Cancel</a>
            <button type="submit" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-xs transition">
                Update Product
            </button>
        </div>
    </form>

    <!-- Hidden Individual Image Delete Forms -->
    @foreach($product->images as $img)
        <form id="del-img-{{ $img->id }}" action="{{ route('admin.products.images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Delete this image?');">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

</div>
@endsection
