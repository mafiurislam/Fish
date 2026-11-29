@extends('layouts.app')

@section('title', 'Farm Fresh Vegetables - GramBazar')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Hero Header Banner -->
    <div class="rounded-3xl bg-gradient-to-r from-emerald-800 via-teal-800 to-emerald-950 p-6 sm:p-10 text-white relative overflow-hidden shadow-lg flex items-center justify-between">
        <div class="relative z-10 max-w-xl space-y-2">
            <span class="inline-block bg-emerald-500/30 text-emerald-200 text-xs font-bold uppercase tracking-wider px-3 py-0.5 rounded-full border border-emerald-400/20">
                100% Farm Harvested
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold font-heading">Farm Fresh Vegetables</h1>
            <p class="text-xs sm:text-sm text-emerald-100 leading-relaxed">
                Crisp leafy greens, juicy tomatoes, Nashik onions, and nutritious root vegetables. We support fractional weight orders like 250g, 500g, 1kg with live pricing.
            </p>
        </div>
        <div class="hidden sm:block text-8xl opacity-80 select-none">
            🥦
        </div>
    </div>

    <!-- Subcategories Horizontal Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <a href="{{ route('products.vegetables') }}" 
           class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ !request('subcategory') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            <span>All Vegetables</span>
        </a>
        @foreach($subcategories as $sub)
            <a href="{{ route('products.vegetables', ['subcategory' => $sub->slug]) }}" 
               class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ request('subcategory') === $sub->slug ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" class="w-5 h-5 rounded-full object-cover border border-white/40 shadow-xs flex-shrink-0" onerror="this.style.display='none'">
                <span>{{ $sub->name }}</span>
            </a>
        @endforeach
    </div>

    <!-- Product Cards Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>

</div>
@endsection
