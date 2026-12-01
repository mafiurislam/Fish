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
    /** No separate max limit in the simplified form — customers are capped by available stock. */
    private const UNLIMITED_MAX_ORDER = 9999;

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
        // Simplified upload: only Name, Thumbnail (image/video), Gallery (images/videos), Price, Quantity & Min Quantity
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'base_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'min_order_quantity' => 'required|numeric|min:1',
            'primary_image' => 'required|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
        ]);
        unset($validated['primary_image'], $validated['gallery_images']);

        // Auto-fill all internal fields (not shown in the form)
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

        $minOrder = (float) $validated['min_order_quantity'];

        $validated['category_id'] = $firstCat->id;
        $validated['sku'] = 'SKU-' . strtoupper(Str::random(8));
        $validated['product_type'] = 'countable';
        $validated['base_unit'] = 'piece';
        $validated['brand'] = 'N.K.D Aquatic Fish';
        $validated['low_stock_threshold'] = 5;
        $validated['min_order_quantity'] = $minOrder;
        $validated['max_order_quantity'] = self::UNLIMITED_MAX_ORDER; // real cap = available stock
        $validated['slug'] = (Str::slug($validated['name']) ?: 'product') . '-' . strtolower(Str::random(4));
        $validated['is_loose_weight'] = false;
        $validated['manage_stock'] = true;
        $validated['is_active'] = true;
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
        // Simplified edit: only Name, Thumbnail (image/video), Gallery (images/videos), Price, Quantity & Min Quantity.
        // All other existing product data (category, SKU, flags, etc.) is left untouched.
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'base_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'min_order_quantity' => 'required|numeric|min:1',
            'primary_image' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
        ]);
        unset($validated['primary_image'], $validated['gallery_images']);

        $validated['min_order_quantity'] = (float) $validated['min_order_quantity'];
        $validated['max_order_quantity'] = self::UNLIMITED_MAX_ORDER; // real cap = available stock
        $validated['manage_stock'] = true;
        $validated['in_stock'] = ($validated['stock_quantity'] > 0);

        // Old size/variant options are no longer used: the single Price & Quantity above apply to the product.
        ProductVariant::where('product_id', $product->id)->delete();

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
