@extends('layouts.admin')

@section('title', 'Add New Product')
@section('admin_title', 'Create Product')

@section('content')
<div class="max-w-5xl mx-auto space-y-6"
     x-data="{
         isLoose: false,
         productType: 'packaged',
         basePrice: 0,
         previewUrl: null,
         variants: [],
         addVariant() {
             this.variants.push({
                 name: '',
                 sku: 'SKU-' + Math.floor(Math.random() * 90000 + 10000),
                 unit_label: '',
                 price: this.basePrice || 0,
                 compare_price: '',
                 stock_quantity: 50
             });
         },
         removeVariant(idx) {
             this.variants.splice(idx, 1);
         },
         handleImage(e) {
             const file = e.target.files[0];
             if (file) {
                 this.previewUrl = URL.createObjectURL(file);
             }
         }
     }">

    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
        <div>
            <nav class="flex text-xs text-slate-500 gap-2 mb-1">
                <a href="{{ route('admin.products.index') }}" class="hover:text-emerald-700 font-bold">&larr; Back to Products</a>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 font-heading">New Product Details</h1>
        </div>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf

        <!-- 1. Basic Identification -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">1. General Information</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Red Cap Oranda Goldfish" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Unique SKU Code *</label>
                    <input type="text" name="sku" value="{{ old('sku', 'SKU-' . strtoupper(Str::random(6))) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 font-mono focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Brand / Breeder (Optional)</label>
                    <input type="text" name="brand" value="{{ old('brand', 'N.K.D Aquatic Fish') }}" placeholder="N.K.D Aquatic Fish / Hikari / Tetra" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Type *</label>
                    <select name="product_type" x-model="productType" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
                        <option value="packaged" selected>Standard / Packaged Item</option>
                        <option value="countable">Countable Unit (Piece, Pair)</option>
                        <option value="loose">Weight-Based Produce</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Short Description</label>
                <input type="text" name="short_description" placeholder="Brief 1-line product overview" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Full Description</label>
                <textarea name="description" rows="3" placeholder="Care requirements, water parameters, size, behavior, feeding guide..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden"></textarea>
            </div>
        </div>

        <!-- 2. Pricing & Base Units -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">2. Pricing & Currency (INR ₹)</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Discount / Selling Price (₹) *</label>
                    <input type="number" step="0.01" name="base_price" x-model="basePrice" required placeholder="180.00" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-900 font-bold text-sm focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Regular MRP Price (₹)</label>
                    <input type="number" step="0.01" name="compare_price" placeholder="220.00" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-900 font-bold text-sm focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Base Unit *</label>
                    <input type="text" name="base_unit" value="{{ old('base_unit', 'piece') }}" required placeholder="piece, pair, packet, kg" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-hidden">
                </div>
            </div>

            <!-- Loose Weight / Measurement Options -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_loose_weight" value="1" x-model="isLoose" class="text-emerald-600 rounded border-slate-300">
                    <span>Enable Weight-Based Measurement (for bulk feed, substrate, gravel)</span>
                </label>

                <div x-show="isLoose" class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div>
                        <label class="block text-[11px] text-slate-600 mb-1">Increment Step in Kg</label>
                        <input type="number" step="0.05" name="weight_increment_kg" value="0.250" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-600 mb-1">Min Weight (Kg)</label>
                        <input type="number" step="0.05" name="min_weight_kg" value="0.250" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-600 mb-1">Max Weight (Kg)</label>
                        <input type="number" step="1" name="max_weight_kg" value="10.000" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Product Variants (Size, Color, Weight) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 font-heading">3. Product Variants (Size, Color, Weight)</h3>
                    <p class="text-[11px] text-slate-500">Configure size (Small, Medium, Large), color variants, or pack sizes</p>
                </div>
                <button type="button" @click="addVariant()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-3 py-1.5 rounded-lg transition shadow-xs">
                    + Add Variant
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(v, index) in variants" :key="index">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-1 sm:grid-cols-6 gap-3 items-center">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] text-slate-500 mb-0.5">Variant Title (e.g. Medium / Blue / 500g)</label>
                            <input type="text" :name="'variants[' + index + '][name]'" x-model="v.name" placeholder="e.g. Large / Red Color" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-0.5">SKU</label>
                            <input type="text" :name="'variants[' + index + '][sku]'" x-model="v.sku" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800 font-mono">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-0.5">Attribute / Label</label>
                            <input type="text" :name="'variants[' + index + '][unit_label]'" x-model="v.unit_label" placeholder="Size: L" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-0.5">Price (₹)</label>
                            <input type="number" step="0.01" :name="'variants[' + index + '][price]'" x-model="v.price" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-900 font-bold">
                        </div>
                        <div class="flex items-end gap-2">
                            <div class="flex-1">
                                <label class="block text-[10px] text-slate-500 mb-0.5">Stock</label>
                                <input type="number" :name="'variants[' + index + '][stock_quantity]'" x-model="v.stock_quantity" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-slate-800">
                            </div>
                            <button type="button" @click="removeVariant(index)" class="p-2 text-rose-600 hover:text-rose-700" title="Remove variant">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
                <div x-show="variants.length === 0" class="text-slate-400 text-xs text-center py-4 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    No variants added. Click "+ Add Variant" above to add size, color, or weight choices.
                </div>
            </div>
        </div>

        <!-- 4. Stock & Inventory Management -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">4. Product Stock & Inventory</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Stock Quantity *</label>
                    <input type="number" step="0.1" name="stock_quantity" value="{{ old('stock_quantity', 100) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-900 font-bold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Low-Stock Alert Threshold *</label>
                    <input type="number" step="1" name="low_stock_threshold" value="{{ old('low_stock_threshold', 10) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Batch Number (Optional)</label>
                    <input type="text" name="batch_number" placeholder="BATCH-2026-X" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800">
                </div>
            </div>
        </div>

        <!-- 5. Product Images Upload -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-bold text-sm text-slate-900 font-heading border-b border-slate-100 pb-3">5. Product Images & Gallery</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Primary Product Image *</label>
                    <input type="file" name="primary_image" accept="image/*" @change="handleImage" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2 text-slate-600 file:bg-emerald-600 file:text-white file:border-0 file:rounded-lg file:px-3 file:py-1 file:font-bold">
                    <p class="text-[10px] text-slate-400 mt-1">Supports JPG, PNG, WEBP up to 5MB.</p>
                </div>

                <!-- Live Preview -->
                <div class="w-32 h-32 rounded-2xl bg-slate-50 border border-slate-200 p-2 flex items-center justify-center overflow-hidden">
                    <template x-if="previewUrl">
                        <img :src="previewUrl" class="w-full h-full object-contain">
                    </template>
                    <template x-if="!previewUrl">
                        <span class="text-xs text-slate-400">Image Preview</span>
                    </template>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Additional Gallery Photos (Multiple)</label>
                <input type="file" name="gallery_images[]" multiple accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2 text-slate-600 file:bg-slate-100 file:text-slate-700 file:border-0 file:rounded-lg file:px-3 file:py-1">
            </div>
        </div>

        <!-- 6. Display Flags & Status -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs flex flex-wrap items-center gap-6">
            <label class="flex items-center gap-2 cursor-pointer text-slate-700">
                <input type="checkbox" name="is_featured" value="1" class="text-emerald-600 rounded border-slate-300">
                <span class="font-semibold">Featured Product</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer text-slate-700">
                <input type="checkbox" name="is_best_seller" value="1" class="text-emerald-600 rounded border-slate-300">
                <span class="font-semibold">Best-Selling Product</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer text-slate-700 ml-auto">
                <input type="checkbox" name="is_active" value="1" checked class="text-emerald-600 rounded border-slate-300">
                <span class="font-bold text-emerald-700">Active / Published</span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold transition">Cancel</a>
            <button type="submit" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-xs transition">
                Save & Publish Product
            </button>
        </div>

    </form>

</div>
@endsection
