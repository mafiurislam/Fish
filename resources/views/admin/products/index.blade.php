@extends('layouts.admin')

@section('title', 'Manage Products')
@section('admin_title', 'Products')

@section('content')
<div class="space-y-6">

    <!-- Action Bar & Filter Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Add New Product
            </a>
            <a href="{{ route('admin.products.import.view') }}" class="bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-2.5 rounded-xl border border-slate-200 shadow-2xs transition">
                📥 Bulk CSV Import
            </a>
            <a href="{{ route('admin.products.export.csv') }}" class="bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-2.5 rounded-xl border border-slate-200 shadow-2xs transition">
                📤 Export CSV
            </a>
        </div>

        <!-- Search & Filter Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, SKU..."
                       class="bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            <select name="category_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="stock_status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden">
                <option value="">All Stock</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">SKU / Type</th>
                        <th class="py-3.5 px-4">Regular / Discount Price</th>
                        <th class="py-3.5 px-4">Variants</th>
                        <th class="py-3.5 px-4">Stock Level</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Product Details with Image -->
                            <td class="py-4 px-4 min-w-[220px]">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod->main_image_url }}" alt="{{ $prod->name }}" onerror="this.onerror=null;this.src='/images/nkd-logo.jpg';" class="w-10 h-10 rounded-xl object-cover bg-slate-50 p-0.5 border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-emerald-600 transition block truncate max-w-xs">
                                            {{ $prod->name }}
                                        </a>
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            @if($prod->is_loose_weight)
                                                <span class="text-emerald-600 font-medium">⚖️ Loose produce ({{ $prod->weight_increment_kg * 1000 }}g)</span>
                                            @else
                                                <span>Unit: {{ $prod->base_unit }}</span>
                                            @endif
                                            @if($prod->is_featured)
                                                <span class="ml-1 px-1.5 py-0.2 bg-amber-50 text-amber-700 border border-amber-200 rounded text-[9px] font-bold">Featured</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $prod->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <td class="py-4 px-4 font-mono text-[11px] whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $prod->sku }}</div>
                                <div class="text-[10px] text-slate-400 uppercase">{{ $prod->product_type }}</div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 text-sm font-heading">
                                    ₹{{ number_format($prod->base_price, 2) }}
                                </div>
                                @if($prod->compare_price && $prod->compare_price > $prod->base_price)
                                    <div class="text-[10px] text-slate-400 line-through">
                                        MRP: ₹{{ number_format($prod->compare_price, 2) }}
                                    </div>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="bg-slate-100 px-2 py-0.5 rounded text-[11px] text-slate-700 font-semibold">
                                    {{ $prod->variants->count() }} variants
                                </span>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-bold {{ $prod->stock_quantity <= 0 ? 'text-rose-600' : ($prod->stock_quantity <= $prod->low_stock_threshold ? 'text-amber-600' : 'text-emerald-600') }}">
                                    {{ $prod->stock_quantity }} {{ $prod->base_unit }}
                                </div>
                                <div class="text-[10px] text-slate-400">Low alert: {{ $prod->low_stock_threshold }}</div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <form action="{{ route('admin.products.toggle-active', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition {{ $prod->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $prod->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-4 px-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="inline-flex items-center gap-1 text-slate-700 hover:text-emerald-700 font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-700 font-bold ml-2 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">No products found matching filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
