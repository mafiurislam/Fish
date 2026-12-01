@extends('layouts.admin')

@section('title', 'Add New Category')
@section('admin_title', 'Create Category')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.categories.index') }}" class="text-xs text-slate-500 hover:text-emerald-700 flex items-center gap-1 font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Categories
        </a>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Category Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Aquatic Fish, Cosmetic, Grocery" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                @error('name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Parent Category</label>
                <select name="parent_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-700 focus:outline-hidden">
                    <option value="">-- Main / Top-Level Category (Homepage Circle) --</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Leave empty to show as a circular category on the homepage.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Icon / Emoji Symbol</label>
                <input type="text" name="icon" value="{{ old('icon', '🛍️') }}" placeholder="🐟, 💄, 🛒" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Display Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $nextSortOrder ?? 1) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
                <p class="text-[11px] text-slate-400 mt-1">Lower numbers appear first (e.g. 1, 2, 3).</p>
            </div>

            <!-- Direct Category Image Upload with Circular Preview -->
            <div class="md:col-span-2 p-4 bg-slate-50 rounded-2xl border border-slate-200" x-data="{ catPreview: null }">
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                    Category Image (Direct Upload)
                </label>
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <!-- Circular Live Preview -->
                    <div class="w-24 h-24 rounded-full border-2 border-emerald-500 ring-4 ring-emerald-100 bg-white p-1 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-md">
                        <template x-if="catPreview">
                            <img :src="catPreview" class="w-full h-full object-cover rounded-full">
                        </template>
                        <template x-if="!catPreview">
                            <div class="text-center p-2">
                                <span class="text-2xl block">🖼️</span>
                                <span class="text-[9px] text-slate-400 font-bold block mt-0.5">Circle Preview</span>
                            </div>
                        </template>
                    </div>

                    <div class="flex-1 w-full">
                        <input type="file" 
                               name="image" 
                               accept="image/*" 
                               @change="const file = $event.target.files[0]; if (file) catPreview = URL.createObjectURL(file)"
                               class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white cursor-pointer shadow-2xs">
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            💡 This image appears inside the circular round icon below the homepage banner with the category name underneath (JPG, PNG, WEBP up to 5MB).
                        </p>
                        @error('image') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Description</label>
                <textarea name="description" rows="3" placeholder="Brief summary of items in this category..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">{{ old('description') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded-sm border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs font-bold text-slate-700">Active & Visible in Storefront</span>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold transition text-xs">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs transition text-xs">
                Save Category
            </button>
        </div>
    </form>
</div>
@endsection
