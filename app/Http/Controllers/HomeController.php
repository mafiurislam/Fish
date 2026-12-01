<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $heroBanners = Banner::active()->where('position', 'hero_slider')->get();
        $categories = Category::parentsOnly()->active()->withCount('products')->orderBy('sort_order')->get();

        $freshVegetables = Product::with('primaryImage', 'variants')
            ->whereHas('category', fn($q) => $q->whereIn('slug', ['betta-fish', 'fresh-vegetables']))
            ->active()
            ->latest()
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $freshFruits = Product::with('primaryImage', 'variants')
            ->whereHas('category', fn($q) => $q->whereIn('slug', ['goldfish', 'guppy-fish', 'fresh-fruits']))
            ->active()
            ->latest()
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $dailyEssentials = Product::with('primaryImage', 'variants')
            ->whereHas('category', fn($q) => $q->whereIn('slug', ['tetra-fish', 'angelfish', 'molly-fish', 'gourami-fish']))
            ->active()
            ->latest()
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $bestSellers = Product::with('primaryImage', 'variants')
            ->bestSellers()
            ->active()
            ->latest()
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $todaysOffers = Product::with('primaryImage', 'variants')
            ->todaysOffers()
            ->active()
            ->latest()
            ->orderByDesc('id')
            ->take(8)
            ->get();

        // Recently viewed products stored in session
        $recentIds = session()->get('recently_viewed_product_ids', []);
        $recentlyViewed = empty($recentIds)
            ? collect()
            : Product::with('primaryImage', 'variants')->whereIn('id', $recentIds)->active()->take(6)->get();

        return view('pages.home', compact(
            'heroBanners',
            'categories',
            'freshVegetables',
            'freshFruits',
            'dailyEssentials',
            'bestSellers',
            'todaysOffers',
            'recentlyViewed'
        ));
    }
}
