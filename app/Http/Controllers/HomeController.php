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

        // Top-level active categories ordered by sort_order (Aquatic Fish, Cosmetic, Grocery, + any dynamic admin categories)
        $categories = Category::parentsOnly()
            ->active()
            ->with('subcategories')
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Default to the first category (Aquatic Fish) whenever the homepage is opened or refreshed.
        // Users can still switch to another category (?category=slug) or view all (?category=all).
        $catSlug = trim((string) $request->query('category', ''));
        $isExplicitCategoryFilter = false;
        $selectedCategory = null;

        if ($catSlug === 'all') {
            $selectedCategory = null;
        } elseif ($catSlug !== '') {
            $selectedCategory = Category::active()
                ->where('slug', $catSlug)
                ->with('subcategories')
                ->first();
            $isExplicitCategoryFilter = $selectedCategory !== null;
        }

        if (!$selectedCategory && $catSlug !== 'all' && $categories->isNotEmpty()) {
            $selectedCategory = $categories->firstWhere('slug', 'aquatic-fish') ?? $categories->first();
        }

        // Direct product feed: newest uploaded products appear first, filtered by selected category if chosen
        $productsQuery = Product::with('images', 'primaryImage', 'variants', 'category')
            ->active();

        if ($selectedCategory) {
            $categoryIds = array_merge(
                [$selectedCategory->id],
                $selectedCategory->subcategories->pluck('id')->all()
            );
            $productsQuery->where(function ($q) use ($categoryIds) {
                $q->whereIn('category_id', $categoryIds)
                  ->orWhereIn('subcategory_id', $categoryIds);
            });
        }

        $latestProducts = $productsQuery
            ->latest()
            ->orderByDesc('id')
            ->paginate(24)
            ->withQueryString();

        // Recently viewed products stored in session
        $recentIds = session()->get('recently_viewed_product_ids', []);
        $recentlyViewed = empty($recentIds)
            ? collect()
            : Product::with('images', 'primaryImage', 'variants')->whereIn('id', $recentIds)->active()->take(6)->get();

        return view('pages.home', compact(
            'heroBanners',
            'categories',
            'selectedCategory',
            'isExplicitCategoryFilter',
            'latestProducts',
            'recentlyViewed'
        ));
    }
}
