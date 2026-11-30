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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::parentsOnly()->get();

        $query = Product::with('category', 'variants', 'primaryImage', 'images')->latest();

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
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'product_type' => 'nullable|string|in:loose,packaged,countable',
            'base_unit' => 'nullable|string|max:30',
            'base_price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'is_loose_weight' => 'nullable|boolean',
            'weight_increment_kg' => 'nullable|numeric|min:0.05|max:10',
            'min_weight_kg' => 'nullable|numeric|min:0.05',
            'max_weight_kg' => 'nullable|numeric|max:50',
            'min_order_quantity' => 'nullable|numeric|min:1',
            'max_order_quantity' => 'nullable|numeric|min:1',
            'stock_quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'nullable|numeric|min:0',
            'manage_stock' => 'nullable|boolean',
            'freshness_info' => 'nullable|string|max:255',
            'storage_tips' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
            'is_todays_offer' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'primary_image' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'gallery_images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string|max:100',
            'variants.*.sku' => 'required_with:variants|string|max:50',
            'variants.*.unit_label' => 'required_with:variants|string|max:50',
            'variants.*.price' => 'required_with:variants|numeric|min:0',
            'variants.*.compare_price' => 'nullable|numeric|min:0',
            'variants.*.stock_quantity' => 'required_with:variants|numeric|min:0',
        ]);

        // Auto-resolve category if omitted in simplified upload form
        if (empty($validated['category_id'])) {
            $firstCat = Category::first();
            if (!$firstCat) {
                $firstCat = Category::create([
                    'name' => 'Aquarium Fish',
                    'slug' => 'aquarium-fish',
                    'icon' => '🐟',
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
            }
            $validated['category_id'] = $firstCat->id;
        }

        if (empty($validated['sku'])) {
            $validated['sku'] = 'SKU-' . strtoupper(Str::random(6));
        }
        if (empty($validated['product_type'])) {
            $validated['product_type'] = 'countable';
        }
        if (empty($validated['base_unit'])) {
            $validated['base_unit'] = 'piece';
        }
        if (empty($validated['brand'])) {
            $validated['brand'] = 'N.K.D Aquatic Fish';
        }
        if (!isset($validated['low_stock_threshold']) || $validated['low_stock_threshold'] === null) {
            $validated['low_stock_threshold'] = 5;
        }

        $minOrder = isset($validated['min_order_quantity']) && $validated['min_order_quantity'] > 0
            ? (float) $validated['min_order_quantity']
            : 1;
        $maxOrder = isset($validated['max_order_quantity']) && $validated['max_order_quantity'] > 0
            ? (float) $validated['max_order_quantity']
            : max($minOrder, 20);
        if ($maxOrder < $minOrder) {
            $maxOrder = $minOrder;
        }
        $validated['min_order_quantity'] = $minOrder;
        $validated['max_order_quantity'] = $maxOrder;

        $validated['slug'] = (Str::slug($validated['name']) ?: 'product') . '-' . strtolower(Str::random(4));
        $validated['is_loose_weight'] = $request->boolean('is_loose_weight');
        $validated['manage_stock'] = $request->boolean('manage_stock', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        $validated['is_todays_offer'] = $request->boolean('is_todays_offer');
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $validated['in_stock'] = ($validated['stock_quantity'] > 0);

        $uploadDir = public_path('uploads/products');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $product = Product::create($validated);

        // Upload primary media (image or video)
        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = time() . '_prim_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
            $path = 'uploads/products/' . $filename;

            // Remove auto-created placeholder if we have an actual primary media upload
            ProductImage::where('product_id', $product->id)->delete();

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Upload gallery media (images and/or videos)
        if ($request->hasFile('gallery_images')) {
            $hasPrimary = ProductImage::where('product_id', $product->id)
                ->where('is_primary', true)
                ->where('image_path', 'like', 'uploads/%')
                ->exists();

            foreach ($request->file('gallery_images') as $idx => $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = time() . '_gal_' . ($idx + 1) . '_' . Str::random(8) . '.' . $ext;
                $file->move($uploadDir, $filename);
                $path = 'uploads/products/' . $filename;

                $makePrimary = false;
                if (!$hasPrimary && $idx === 0) {
                    ProductImage::where('product_id', $product->id)->delete();
                    $makePrimary = true;
                    $hasPrimary = true;
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => "{$product->name} media " . ($idx + 1),
                    'is_primary' => $makePrimary,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // Create Variants if provided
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
                        'min_order_qty' => $minOrder,
                        'max_order_qty' => $maxOrder,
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

        return redirect()->route('admin.products.index')->with('success', "প্রোডাক্ট '{$product->name}' সফলভাবে আপলোড হয়েছে!");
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
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'product_type' => 'nullable|string|in:loose,packaged,countable',
            'base_unit' => 'nullable|string|max:30',
            'base_price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'is_loose_weight' => 'nullable|boolean',
            'weight_increment_kg' => 'nullable|numeric|min:0.05|max:10',
            'min_weight_kg' => 'nullable|numeric|min:0.05',
            'max_weight_kg' => 'nullable|numeric|max:50',
            'min_order_quantity' => 'nullable|numeric|min:1',
            'max_order_quantity' => 'nullable|numeric|min:1',
            'stock_quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'nullable|numeric|min:0',
            'manage_stock' => 'nullable|boolean',
            'freshness_info' => 'nullable|string|max:255',
            'storage_tips' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
            'is_todays_offer' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'primary_image' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'gallery_images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
        ]);

        if (empty($validated['category_id'])) {
            $validated['category_id'] = $product->category_id ?: (Category::first()?->id);
        }
        if (empty($validated['sku'])) {
            $validated['sku'] = $product->sku ?: ('SKU-' . strtoupper(Str::random(6)));
        }
        if (empty($validated['product_type'])) {
            $validated['product_type'] = $product->product_type ?: 'countable';
        }
        if (empty($validated['base_unit'])) {
            $validated['base_unit'] = $product->base_unit ?: 'piece';
        }
        if (!isset($validated['low_stock_threshold']) || $validated['low_stock_threshold'] === null) {
            $validated['low_stock_threshold'] = $product->low_stock_threshold ?? 5;
        }

        $minOrder = isset($validated['min_order_quantity']) && $validated['min_order_quantity'] > 0
            ? (float) $validated['min_order_quantity']
            : ($product->min_order_quantity ?? 1);
        $maxOrder = isset($validated['max_order_quantity']) && $validated['max_order_quantity'] > 0
            ? (float) $validated['max_order_quantity']
            : max($minOrder, ($product->max_order_quantity ?? 20));
        if ($maxOrder < $minOrder) {
            $maxOrder = $minOrder;
        }
        $validated['min_order_quantity'] = $minOrder;
        $validated['max_order_quantity'] = $maxOrder;

        $validated['is_loose_weight'] = $request->boolean('is_loose_weight', $product->is_loose_weight);
        $validated['manage_stock'] = $request->boolean('manage_stock', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        $validated['is_todays_offer'] = $request->boolean('is_todays_offer');
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $validated['in_stock'] = ($validated['stock_quantity'] > 0);

        $uploadDir = public_path('uploads/products');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $product->update($validated);

        // Upload new primary media (image or video) if provided
        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = time() . '_prim_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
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

        // Upload gallery media (images and/or videos)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = time() . '_gal_' . ($idx + 1) . '_' . Str::random(8) . '.' . $ext;
                $file->move($uploadDir, $filename);
                $path = 'uploads/products/' . $filename;
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => "{$product->name} media",
                    'is_primary' => false,
                    'sort_order' => $product->images()->count() + 1,
                ]);
            }
        }

        ActivityLog::record('product_updated', $product, "Updated product: {$product->name}");

        return redirect()->route('admin.products.index')->with('success', "প্রোডাক্ট '{$product->name}' সফলভাবে আপডেট হয়েছে!");
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        ActivityLog::record('product_deleted', null, "Deleted product: {$name} (SKU: {$product->sku})");
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "প্রোডাক্ট '{$name}' ডিলিট করা হয়েছে।");
    }

    public function toggleActive(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        ActivityLog::record('product_status_toggle', $product, "Changed status of {$product->name} to " . ($product->is_active ? 'Active' : 'Inactive'));

        return back()->with('success', "প্রোডাক্ট স্ট্যাটাস পরিবর্তন করা হয়েছে: " . ($product->is_active ? 'Active' : 'Inactive'));
    }

    public function setPrimaryImage(ProductImage $image)
    {
        ProductImage::where('product_id', $image->product_id)->update(['is_primary' => false]);
        $image->is_primary = true;
        $image->sort_order = 0;
        $image->save();

        return back()->with('success', 'মেইন থাম্বনেইল পরিবর্তন করা হয়েছে!');
    }

    public function deleteImage(ProductImage $image)
    {
        $product = $image->product;
        $wasPrimary = $image->is_primary;

        if (!str_starts_with($image->image_path, 'images/')) {
            if (file_exists(public_path($image->image_path))) {
                @unlink(public_path($image->image_path));
            }
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        // If deleted image was primary, promote next remaining image to primary
        if ($wasPrimary && $product) {
            $next = $product->images()->orderBy('sort_order')->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'গ্যালারি ফাইলটি মুছে ফেলা হয়েছে।');
    }
}
