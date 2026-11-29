@extends('layouts.app')

@section('title', ($searchQuery ? "Search: '{$searchQuery}' - " : ($currentCategory ? "{$currentCategory->name} - " : 'All Products - ')) . 'N.K.D Aquatic Fish')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6">

    <!-- Breadcrumb -->
    <nav class="flex text-xs text-slate-400 mb-6 gap-2 items-center">
        <a href="{{ route('home') }}" class="hover:text-emerald-600 transition">Home</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">
            {{ $searchQuery ? "Search: '{$searchQuery}'" : ($currentCategory ? $currentCategory->name : 'All Products') }}
        </span>
    </nav>

    <!-- Page Header & Sort Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading">
                {{ $searchQuery ? "Search Results for '{$searchQuery}'" : ($currentCategory ? $currentCategory->name : 'All Products') }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} items</p>
        </div>

        <!-- Sorting Dropdown -->
        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-3">
            @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
            @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
            @if(request('min_price')) <input type="hidden" name="min_price" value="{{ request('min_price') }}"> @endif
            @if(request('max_price')) <input type="hidden" name="max_price" value="{{ request('max_price') }}"> @endif

            <label for="sort" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Sort by:</label>
            <select name="sort" id="sort" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
                <option value="popular" {{ request('sort', 'popular') === 'popular' ? 'selected' : '' }}>Popularity</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                <option value="discount" {{ request('sort') === 'discount' ? 'selected' : '' }}>Biggest Discount</option>
            </select>
        </form>
    </div>

    <!-- Main Content Layout: Sidebar Filters + Products Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mt-8">
        
        <!-- Filters Sidebar -->
        <aside class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-slate-900 font-heading">Filters</h3>
                    @if(request()->hasAny(['category', 'subcategory', 'min_price', 'max_price', 'in_stock', 'type']))
                        <a href="{{ route('products.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Clear All</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('products.index') }}" class="space-y-6">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                    <!-- Categories Filter -->
                    <div>
                        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Categories</h4>
                        <div class="space-y-2 max-h-56 overflow-y-auto text-xs text-slate-600 pr-1">
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-2 cursor-pointer hover:text-emerald-700">
                                    <input type="radio" 
                                           name="category" 
                                           value="{{ $cat->slug }}"
                                           onchange="this.form.submit()"
                                           {{ request('category') === $cat->slug ? 'checked' : '' }}
                                           class="text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                                    <span class="flex-1">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Price Range (₹)</h4>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <label class="text-[10px] text-slate-400">Min</label>
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400">Max</label>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="1000" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs">
                            </div>
                        </div>
                        <button type="submit" class="mt-2.5 w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-1.5 rounded-lg transition">
                            Apply Price
                        </button>
                    </div>

                    <!-- Stock Availability -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" 
                                   name="in_stock" 
                                   value="1" 
                                   onchange="this.form.submit()"
                                   {{ request('in_stock') ? 'checked' : '' }}
                                   class="text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                            <span>In Stock Only</span>
                        </label>
                    </div>

                    <!-- Product Type -->
                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Produce Type</h4>
                        <div class="space-y-1.5 text-xs text-slate-600">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="" onchange="this.form.submit()" {{ !request('type') ? 'checked' : '' }} class="text-emerald-600">
                                <span>All Types</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="loose" onchange="this.form.submit()" {{ request('type') === 'loose' ? 'checked' : '' }} class="text-emerald-600">
                                <span>Loose Farm Produce (kg)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="packaged" onchange="this.form.submit()" {{ request('type') === 'packaged' ? 'checked' : '' }} class="text-emerald-600">
                                <span>Packaged Grocery</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </aside>

        <!-- Product Cards Listing -->
        <main class="lg:col-span-3">
            @if($products->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-2 sm:gap-4 xl:gap-6">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center">
                    <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">
                        🔍
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 font-heading">No products found</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">We couldn't find items matching your criteria. Try adjusting your filters or search keywords.</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-block bg-emerald-600 text-white text-xs font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-700 transition">
                        Reset Filters
                    </a>
                </div>
            @endif
        </main>

    </div>

</div>
@endsection
