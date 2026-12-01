<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::parentsOnly()->active()->with('subcategories')->get();

        $query = Product::with('primaryImage', 'variants', 'category')->active();

        // Search term
        if ($search = $request->input('q')) {
            $query->search($search);
        }

        // Category filter
        if ($catSlug = $request->input('category')) {
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug)->orWhere('parent_id', function ($subQ) use ($catSlug) {
                    $subQ->select('id')->from('categories')->where('slug', $catSlug);
                });
            });
        }

        // Subcategory filter
        if ($subCatSlug = $request->input('subcategory')) {
            $query->whereHas('subcategory', fn($q) => $q->where('slug', $subCatSlug));
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', (float) $request->input('max_price'));
        }

        // In Stock filter
        if ($request->boolean('in_stock')) {
            $query->where('in_stock', true)->where('stock_quantity', '>', 0);
        }

        // Product type / unit
        if ($pType = $request->input('type')) {
            $query->where('product_type', $pType);
        }

        // Sorting (default: newest uploaded first)
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('base_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('base_price', 'desc');
                break;
            case 'popular':
                $query->orderBy('is_best_seller', 'desc')->latest()->orderByDesc('id');
                break;
            case 'discount':
                $query->whereNotNull('compare_price')
                    ->orderByRaw('((compare_price - base_price) / compare_price) DESC');
                break;
            case 'newest':
            default:
                $query->latest()->orderByDesc('id');
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        return view('pages.catalog.index', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $catSlug ? Category::where('slug', $catSlug)->first() : null,
            'searchQuery' => $request->input('q'),
            'sort' => $sort,
            'pageTitle' => 'All Live Aquarium Fish & Species',
        ]);
    }

    public function vegetables(Request $request)
    {
        $category = Category::where('slug', 'fresh-vegetables')->first() 
            ?? Category::where('slug', 'betta-fish')->first() 
            ?? Category::first();

        if (!$category) {
            return redirect()->route('products.index');
        }

        if ($category->slug !== 'fresh-vegetables') {
            return redirect()->route('categories.show', $category->slug);
        }

        $subcategories = $category->subcategories;

        $query = Product::with('primaryImage', 'variants', 'category')
            ->whereHas('category', fn($q) => $q->where('slug', 'fresh-vegetables'))
            ->active();

        if ($subCatSlug = $request->input('subcategory')) {
            $query->whereHas('subcategory', fn($q) => $q->where('slug', $subCatSlug));
        }

        if ($sort = $request->input('sort')) {
            if ($sort === 'price_asc') $query->orderBy('base_price', 'asc');
            elseif ($sort === 'price_desc') $query->orderBy('base_price', 'desc');
            elseif ($sort === 'popular') $query->orderBy('is_best_seller', 'desc')->latest()->orderByDesc('id');
            else $query->latest()->orderByDesc('id');
        } else {
            $query->latest()->orderByDesc('id');
        }

        $products = $query->paginate(12)->withQueryString();

        return view('pages.catalog.vegetables', compact('category', 'subcategories', 'products'));
    }

    public function fruits(Request $request)
    {
        $category = Category::where('slug', 'fresh-fruits')->first() 
            ?? Category::where('slug', 'goldfish')->first() 
            ?? Category::first();

        if (!$category) {
            return redirect()->route('products.index');
        }

        if ($category->slug !== 'fresh-fruits') {
            return redirect()->route('categories.show', $category->slug);
        }

        $subcategories = $category->subcategories;

        $query = Product::with('primaryImage', 'variants', 'category')
            ->whereHas('category', fn($q) => $q->where('slug', 'fresh-fruits'))
            ->active();

        if ($subCatSlug = $request->input('subcategory')) {
            $query->whereHas('subcategory', fn($q) => $q->where('slug', $subCatSlug));
        }

        $products = $query->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('pages.catalog.fruits', compact('category', 'subcategories', 'products'));
    }

    public function category(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)->with('subcategories')->firstOrFail();
        $subcategories = $category->subcategories;

        $categoryIds = array_merge([$category->id], $subcategories->pluck('id')->all());

        $query = Product::with('primaryImage', 'variants', 'category')
            ->where(function ($q) use ($categoryIds) {
                $q->whereIn('category_id', $categoryIds)
                  ->orWhereIn('subcategory_id', $categoryIds);
            })
            ->active();

        if ($subCatSlug = $request->input('subcategory')) {
            $query->whereHas('subcategory', fn($q) => $q->where('slug', $subCatSlug));
        }

        $products = $query->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('pages.catalog.category', compact('category', 'subcategories', 'products'));
    }

    public function offers(Request $request)
    {
        $products = Product::with('primaryImage', 'variants', 'category')
            ->active()
            ->where(function ($q) {
                $q->where('is_todays_offer', true)
                  ->orWhereNotNull('compare_price');
            })
            ->orderByRaw('((compare_price - base_price) / compare_price) DESC')
            ->paginate(12);

        return view('pages.catalog.offers', compact('products'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'subcategory', 'variants', 'images', 'reviews'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Save to recently viewed session
        $recent = session()->get('recently_viewed_product_ids', []);
        $recent = array_diff($recent, [$product->id]);
        array_unshift($recent, $product->id);
        $recent = array_slice($recent, 0, 10);
        session()->put('recently_viewed_product_ids', $recent);

        // Related products in same category
        $relatedProducts = Product::with('primaryImage', 'variants')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->take(4)
            ->get();

        return view('pages.catalog.show', compact('product', 'relatedProducts'));
    }

    public function searchSuggestions(Request $request)
    {
        $term = trim($request->input('q', ''));
        if (strlen($term) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $products = Product::search($term)
            ->active()
            ->with('primaryImage', 'category')
            ->take(6)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'url' => route('products.show', $p->slug),
                    'price' => (float) $p->base_price,
                    'compare_price' => $p->compare_price ? (float) $p->compare_price : null,
                    'unit' => $p->base_unit,
                    'category' => $p->category?->name,
                    'image' => $p->main_image_url,
                    'is_loose' => $p->is_loose_weight,
                ];
            });

        return response()->json(['suggestions' => $products]);
    }
}
