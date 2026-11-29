<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ActivityLog;
use App\Models\InventoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::parentsOnly()->get();

        $query = Product::with('category', 'variants', 'primaryImage')->latest();

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        if ($request->input('stock_status') === 'low') {
            $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
        } elseif ($request->input('stock_status') === 'out') {
            $query->where('stock_quantity', '<=', 0);
        }

        $products = $query->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::parentsOnly()->with('subcategories')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'sku' => 'required|string|max:50|unique:products,sku',
            'product_type' => 'required|string|in:loose,packaged,countable',
            'base_unit' => 'required|string|max:30',
            'base_price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'is_loose_weight' => 'nullable|boolean',
            'weight_increment_kg' => 'nullable|numeric|min:0.05|max:10',
            'min_weight_kg' => 'nullable|numeric|min:0.05',
            'max_weight_kg' => 'nullable|numeric|max:50',
            'stock_quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|numeric|min:0',
            'manage_stock' => 'nullable|boolean',
            'freshness_info' => 'nullable|string|max:255',
            'storage_tips' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
            'is_todays_offer' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'primary_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string|max:100',
            'variants.*.sku' => 'required_with:variants|string|max:50',
            'variants.*.unit_label' => 'required_with:variants|string|max:50',
            'variants.*.price' => 'required_with:variants|numeric|min:0',
            'variants.*.compare_price' => 'nullable|numeric|min:0',
            'variants.*.stock_quantity' => 'required_with:variants|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . strtolower(Str::random(4));
        $validated['is_loose_weight'] = $request->boolean('is_loose_weight');
        $validated['manage_stock'] = $request->boolean('manage_stock', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        $validated['is_todays_offer'] = $request->boolean('is_todays_offer');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['in_stock'] = ($validated['stock_quantity'] > 0);

        $product = Product::create($validated);

        // Upload primary image
        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $filename = time() . '_prim_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $path = 'uploads/products/' . $filename;
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Upload gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $filename = time() . '_gal_' . ($idx + 1) . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/products'), $filename);
                $path = 'uploads/products/' . $filename;
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => "{$product->name} photo " . ($idx + 1),
                    'is_primary' => false,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // Create Variants
        if ($request->has('variants') && is_array($request->input('variants'))) {
            foreach ($request->input('variants') as $index => $vData) {
                if (!empty($vData['name']) && !empty($vData['sku'])) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $vData['name'],
                        'sku' => $vData['sku'],
                        'unit_label' => $vData['unit_label'] ?? $vData['name'],
                        'price' => (float) $vData['price'],
                        'compare_price' => !empty($vData['compare_price']) ? (float) $vData['compare_price'] : null,
                        'stock_quantity' => (float) ($vData['stock_quantity'] ?? 0),
                        'is_default' => ($index === 0),
                        'is_active' => true,
                    ]);
                }
            }
        }

        // Initial inventory log
        InventoryLog::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => 'inward',
            'quantity_change' => $product->stock_quantity,
            'stock_after' => $product->stock_quantity,
            'reason' => 'Initial product inward stock',
        ]);

        ActivityLog::record('product_created', $product, "Created new product: {$product->name}");

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' created successfully.");
    }

    public function edit(Product $product)
    {
        $categories = Category::parentsOnly()->with('subcategories')->get();
        $product->load('variants', 'images', 'category');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'product_type' => 'required|string|in:loose,packaged,countable',
            'base_unit' => 'required|string|max:30',
            'base_price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'is_loose_weight' => 'nullable|boolean',
            'weight_increment_kg' => 'nullable|numeric|min:0.05|max:10',
            'min_weight_kg' => 'nullable|numeric|min:0.05',
            'max_weight_kg' => 'nullable|numeric|max:50',
            'stock_quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|numeric|min:0',
            'manage_stock' => 'nullable|boolean',
            'freshness_info' => 'nullable|string|max:255',
            'storage_tips' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
            'is_todays_offer' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'primary_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);

        $validated['is_loose_weight'] = $request->boolean('is_loose_weight');
        $validated['manage_stock'] = $request->boolean('manage_stock', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        $validated['is_todays_offer'] = $request->boolean('is_todays_offer');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['in_stock'] = ($validated['stock_quantity'] > 0);

        $product->update($validated);

        // Upload new primary image if provided
        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $filename = time() . '_prim_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $path = 'uploads/products/' . $filename;
            // Unset old primary
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Upload gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $filename = time() . '_gal_' . ($idx + 1) . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/products'), $filename);
                $path = 'uploads/products/' . $filename;
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => "{$product->name} photo",
                    'is_primary' => false,
                    'sort_order' => $product->images()->count() + 1,
                ]);
            }
        }

        ActivityLog::record('product_updated', $product, "Updated product: {$product->name}");

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' updated.");
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        ActivityLog::record('product_deleted', null, "Deleted product: {$name} (SKU: {$product->sku})");
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product '{$name}' deleted.");
    }

    public function toggleActive(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        ActivityLog::record('product_status_toggle', $product, "Changed status of {$product->name} to " . ($product->is_active ? 'Active' : 'Inactive'));

        return back()->with('success', "Product status changed to " . ($product->is_active ? 'Active' : 'Inactive'));
    }

    public function deleteImage(ProductImage $image)
    {
        $product = $image->product;
        // Don't delete local public preset svgs
        if (!str_starts_with($image->image_path, 'images/')) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return back()->with('success', 'Image removed.');
    }
}
