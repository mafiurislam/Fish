@extends('layouts.app')

@php
    $catTitle = "{$category->name} — Buy Live Online at NKD Aquatic Fish (N.K.D Aquatic Fish)";
    $catDesc = Str::limit(
        trim(strip_tags((string) ($category->description ?: "Explore {$category->name} at NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar. Order healthy live aquatic fish, aqua fish & aquarium essentials with 100% Live Arrival Guarantee across India."))),
        160
    );
    $catKeywords = "{$category->name}, Buy {$category->name} Online, NKD Aquatic Fish, N.K.D Aquatic Fish, Aquatic Fish, Aqua Fish, Aquarium Fish, Alipurduar, West Bengal";
    $catBreadcrumbs = [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'All Products', 'url' => route('products.index')],
        ['name' => $category->name, 'url' => route('categories.show', $category->slug)],
    ];
@endphp

@section('title', $catTitle)
@section('meta_description', $catDesc)
@section('meta_keywords', $catKeywords)
@section('canonical_url', route('categories.show', $category->slug))
@section('og_image', \App\Support\SeoHelper::absoluteUrl($category->image_url))
@section('og_image_alt', "{$category->name} - NKD Aquatic Fish")

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema($catBreadcrumbs)) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::itemListSchema($category->name . ' - NKD Aquatic Fish', $products, route('categories.show', $category->slug))) !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Category Header Card -->
    <div class="rounded-3xl bg-white border border-slate-200/80 p-5 sm:p-8 flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-4 sm:gap-6">
            <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 rounded-2xl sm:rounded-3xl bg-slate-50 p-1.5 sm:p-2 border border-slate-200/80 shadow-xs flex items-center justify-center flex-shrink-0 overflow-hidden">
                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover rounded-xl sm:rounded-2xl" onerror="this.onerror=null; this.src='{{ asset('images/placeholders/grocery-default.svg') }}';">
            </div>
            <div>
                <nav class="flex text-xs text-slate-400 mb-1 gap-1 items-center">
                    <a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('products.index') }}" class="hover:text-emerald-600">Categories</a>
                    <span>/</span>
                    <span class="text-slate-700 font-semibold">{{ $category->name }}</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading">{{ $category->name }}</h1>
                <p class="text-xs text-slate-500 mt-1 max-w-xl">{{ $category->description }}</p>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <span class="text-xs font-semibold text-slate-400">Total Items</span>
            <div class="text-2xl font-black text-emerald-700">{{ $products->total() }}</div>
        </div>
    </div>

    <!-- Subcategory Tabs if existing -->
    @if($subcategories->count() > 0)
        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
            <a href="{{ route('categories.show', $category->slug) }}" 
               class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ !request('subcategory') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <span>All {{ $category->name }}</span>
            </a>
            @foreach($subcategories as $sub)
                <a href="{{ route('categories.show', [$category->slug, 'subcategory' => $sub->slug]) }}" 
                   class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ request('subcategory') === $sub->slug ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" class="w-5 h-5 rounded-full object-cover border border-white/40 shadow-xs flex-shrink-0" onerror="this.style.display='none'">
                    <span>{{ $sub->name }}</span>
                </a>
            @endforeach
        </div>
    @endif

    <!-- Product Cards Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center">
            <p class="text-slate-500 text-sm">No products found in this category right now.</p>
        </div>
    @endif

</div>
@endsection
