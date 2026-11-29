@extends('layouts.app')

@section('title', 'My Saved Wishlist - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-xs text-slate-400 gap-2 mb-1">
                <a href="{{ route('account.dashboard') }}" class="hover:text-emerald-600">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Wishlist</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">My Wishlist & Saved Grocery</h1>
        </div>
    </div>

    @if($wishlistProducts->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($wishlistProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="mt-8">
            {{ $wishlistProducts->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center text-xs text-slate-500">
            <div class="text-4xl mb-3">❤️</div>
            <h2 class="text-base font-bold text-slate-800">Your wishlist is empty</h2>
            <p class="mt-1">Save your favourite farm veggies, fruits, and pantry essentials for quick reordering.</p>
            <div class="mt-4">
                <a href="{{ route('products.index') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl transition">
                    Explore Products
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
