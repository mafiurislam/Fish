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

        // Direct product feed: newest uploaded products always appear first at the top
        $latestProducts = Product::with('images', 'primaryImage', 'variants')
            ->active()
            ->latest()
            ->orderByDesc('id')
            ->paginate(24)
            ->withQueryString();

        $todaysOffers = Product::with('images', 'primaryImage', 'variants')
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
            : Product::with('images', 'primaryImage', 'variants')->whereIn('id', $recentIds)->active()->take(6)->get();

        return view('pages.home', compact(
            'heroBanners',
            'latestProducts',
            'todaysOffers',
            'recentlyViewed'
        ));
    }
}
