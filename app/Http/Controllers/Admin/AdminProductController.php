<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ActivityLog;
use App\Models\InventoryLog;
use App\Support\PersistentStorage;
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
        $categories = Category::parentsOnly()->orderBy('sort_order')->orderBy('id')->get();

        $query = Product::with('category', 'variants', 'primaryImage', 'images')->latest()->orderByDesc('id');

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
        $categories = Category::parentsOnly()->with('subcategories')->orderBy('sort_order')->orderBy('id')->get();
        return view('admin.products.create', compact('categories'));
    }

    private const ALLOWED_MEDIA_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'webp', 'svg', 'gif',
        'mp4', 'webm', 'ogg', 'mov', 'm4v', 'avi',
    ];

    private const VIDEO_EXTENSIONS = [
        'mp4', 'webm', 'ogg', 'mov', 'm4v', 'avi',
    ];

    /**
     * Handle immediate background (single or chunked) media upload for product forms.
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:204800',
            'original_name' => 'nullable|string|max:255',
            'role' => 'nullable|in:primary,gallery',
            'upload_id' => 'nullable|string|max:80',
            'chunk_index' => 'nullable|integer|min:0',
            'total_chunks' => 'nullable|integer|min:1|max:2000',
        ]);

        $file = $request->file('file');
        $originalName = $request->input('original_name') ?: $file->getClientOriginalName();
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION) ?: $file->getClientOriginalExtension());

        if (!in_array($ext, self::ALLOWED_MEDIA_EXTENSIONS, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported file type. Allowed: JPG, PNG, WEBP, GIF, SVG, MP4, WEBM, MOV, OGG, M4V, AVI.',
            ], 422);
        }

        $uploadDir = public_path('uploads/products');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $role = $request->input('role', 'gallery') === 'primary' ? 'prim' : 'gal';
        $chunkIndex = (int) $request->input('chunk_index', 0);
        $totalChunks = (int) $request->input('total_chunks', 1);

        if ($totalChunks <= 1) {
            $filename = time() . '_' . $role . '_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
            PersistentStorage::backupProductMedia($filename);
            $path = 'uploads/products/' . $filename;

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset($path),
                'is_video' => in_array($ext, self::VIDEO_EXTENSIONS, true),
            ]);
        }

        $uploadId = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $request->input('upload_id'));
        if ($uploadId === '') {
            return response()->json(['success' => false, 'message' => 'Invalid upload ID.'], 422);
        }

        $tempDir = storage_path('app/temp_uploads');
        if (!File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $tempPath = $tempDir . DIRECTORY_SEPARATOR . $uploadId . '.part';
        $mode = $chunkIndex === 0 ? 'wb' : 'ab';
        $out = fopen($tempPath, $mode);
        $in = fopen($file->getRealPath(), 'rb');
        if (!$out || !$in) {
            if ($out) fclose($out);
            if ($in) fclose($in);
            return response()->json(['success' => false, 'message' => 'Failed to write upload chunk.'], 500);
        }

        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        if (filesize($tempPath) > 209715200) {
            @unlink($tempPath);
            return response()->json(['success' => false, 'message' => 'File exceeds 200MB limit.'], 422);
        }

        if ($chunkIndex + 1 < $totalChunks) {
            return response()->json([
                'success' => true,
                'partial' => true,
                'chunk_index' => $chunkIndex,
            ]);
        }

        $filename = time() . '_' . $role . '_' . Str::random(8) . '.' . $ext;
        $finalFullPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
        File::move($tempPath, $finalFullPath);
        PersistentStorage::backupProductMedia($filename);
        $path = 'uploads/products/' . $filename;

        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => asset($path),
            'is_video' => in_array($ext, self::VIDEO_EXTENSIONS, true),
        ]);
    }

    private function resolvePreuploadedPath(?string $path): ?string
    {
        if (!is_string($path) || $path === '') {
            return null;
        }
        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if (str_contains($clean, '..') || str_contains($clean, "\0") || !str_starts_with($clean, 'uploads/products/')) {
            return null;
        }
        return File::exists(public_path($clean)) ? $clean : null;
    }

    public function store(Request $request)
    {
        // Simplified upload: Name, Category, Thumbnail (image/video), Gallery (images/videos), Price, Quantity & Min Quantity
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'base_price' => 'required|numeric|min:0',
            'per_piece_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'min_order_quantity' => 'required|numeric|min:1',
            'uploaded_primary_path' => 'nullable|string|max:255',
            'uploaded_gallery_paths' => 'nullable|array',
            'uploaded_gallery_paths.*' => 'nullable|string|max:255',
            'primary_image' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
        ]);

        $preuploadedPrimary = $this->resolvePreuploadedPath($validated['uploaded_primary_path'] ?? null);
        if (!$preuploadedPrimary && !$request->hasFile('primary_image')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Please upload a Thumbnail image or video.',
                    'errors' => ['primary_image' => ['Please upload a Thumbnail image or video.']],
                ], 422);
            }
            return back()->withErrors(['primary_image' => 'Please upload a Thumbnail image or video.'])->withInput();
        }

        unset($validated['primary_image'], $validated['gallery_images'], $validated['uploaded_primary_path'], $validated['uploaded_gallery_paths']);

        // Use selected category or fall back to first category
        $selectedCat = !empty($validated['category_id'])
            ? Category::find($validated['category_id'])
            : Category::parentsOnly()->orderBy('sort_order')->orderBy('id')->first();
        if (!$selectedCat) {
            $selectedCat = Category::first() ?? Category::create([
                'name' => 'Aquatic Fish',
                'slug' => 'aquatic-fish',
                'icon' => '🐟',
                'is_active' => true,
                'sort_order' => 1,
            ]);
        }

        $minOrder = (float) $validated['min_order_quantity'];

        $validated['category_id'] = $selectedCat->id;
        $validated['per_piece_price'] = (isset($validated['per_piece_price']) && $validated['per_piece_price'] !== '')
            ? (float) $validated['per_piece_price']
            : null;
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

        // Attach primary media (pre-uploaded or direct file)
        $primaryPath = $preuploadedPrimary;
        if (!$primaryPath && $request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = time() . '_prim_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
            $primaryPath = 'uploads/products/' . $filename;
        }

        if ($primaryPath) {
            // Remove auto-created placeholder if we have an actual primary media upload
            ProductImage::where('product_id', $product->id)->delete();

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $primaryPath,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Attach gallery media (pre-uploaded paths and/or direct files)
        $galleryPaths = [];
        foreach ((array) $request->input('uploaded_gallery_paths', []) as $rawPath) {
            $resolved = $this->resolvePreuploadedPath($rawPath);
            if ($resolved) {
                $galleryPaths[] = $resolved;
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = time() . '_gal_' . ($idx + 1) . '_' . Str::random(8) . '.' . $ext;
                $file->move($uploadDir, $filename);
                $galleryPaths[] = 'uploads/products/' . $filename;
            }
        }

        if (!empty($galleryPaths)) {
            $hasPrimary = ProductImage::where('product_id', $product->id)
                ->where('is_primary', true)
                ->where('image_path', 'like', 'uploads/%')
                ->exists();

            foreach ($galleryPaths as $idx => $path) {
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

        $message = "Product '{$product->name}' uploaded successfully!";
        if ($request->expectsJson()) {
            session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('admin.products.index'),
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', $message);
    }

    public function edit(Product $product)
    {
        $categories = Category::parentsOnly()->with('subcategories')->orderBy('sort_order')->orderBy('id')->get();
        $product->load('variants', 'images', 'category');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // Simplified edit: Name, Category, Thumbnail (image/video), Gallery (images/videos), Price, Quantity & Min Quantity.
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'base_price' => 'required|numeric|min:0',
            'per_piece_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'min_order_quantity' => 'required|numeric|min:1',
            'uploaded_primary_path' => 'nullable|string|max:255',
            'uploaded_gallery_paths' => 'nullable|array',
            'uploaded_gallery_paths.*' => 'nullable|string|max:255',
            'primary_image' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,ogg,mov,m4v,avi|max:102400',
        ]);

        if (empty($validated['category_id'])) {
            unset($validated['category_id']);
        }

        $preuploadedPrimary = $this->resolvePreuploadedPath($validated['uploaded_primary_path'] ?? null);
        unset($validated['primary_image'], $validated['gallery_images'], $validated['uploaded_primary_path'], $validated['uploaded_gallery_paths']);

        if ($request->exists('per_piece_price')) {
            $validated['per_piece_price'] = (isset($validated['per_piece_price']) && $validated['per_piece_price'] !== '')
                ? (float) $validated['per_piece_price']
                : null;
        }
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

        // Attach new primary media (pre-uploaded or direct file) if provided
        $primaryPath = $preuploadedPrimary;
        if (!$primaryPath && $request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = time() . '_prim_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
            $primaryPath = 'uploads/products/' . $filename;
        }

        if ($primaryPath) {
            // Unset old primary
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $primaryPath,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        // Attach gallery media (pre-uploaded paths and/or direct files)
        $galleryPaths = [];
        foreach ((array) $request->input('uploaded_gallery_paths', []) as $rawPath) {
            $resolved = $this->resolvePreuploadedPath($rawPath);
            if ($resolved) {
                $galleryPaths[] = $resolved;
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = time() . '_gal_' . ($idx + 1) . '_' . Str::random(8) . '.' . $ext;
                $file->move($uploadDir, $filename);
                $galleryPaths[] = 'uploads/products/' . $filename;
            }
        }

        if (!empty($galleryPaths)) {
            $sortOrder = $product->images()->count();
            foreach ($galleryPaths as $path) {
                $sortOrder++;
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => "{$product->name} media",
                    'is_primary' => false,
                    'sort_order' => $sortOrder,
                ]);
            }
        }

        ActivityLog::record('product_updated', $product, "Updated product: {$product->name}");

        $message = "Product '{$product->name}' updated successfully!";
        if ($request->expectsJson()) {
            session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('admin.products.index'),
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', $message);
    }

    public function destroy(Product $product)
    {
        $name = $product->name;

        // Clean up uploaded media files only when admin explicitly deletes the product
        foreach ($product->images as $img) {
            if ($img->image_path && str_starts_with($img->image_path, 'uploads/')) {
                $fullPath = public_path($img->image_path);
                if (File::exists($fullPath)) {
                    @unlink($fullPath);
                }
                PersistentStorage::deleteProductMediaBackup($img->image_path);
            }
        }

        ActivityLog::record('product_deleted', null, "Deleted product: {$name} (SKU: {$product->sku})");
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product '{$name}' deleted.");
    }

    public function toggleActive(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        ActivityLog::record('product_status_toggle', $product, "Changed status of {$product->name} to " . ($product->is_active ? 'Active' : 'Inactive'));

        return back()->with('success', "Product status changed to: " . ($product->is_active ? 'Active' : 'Inactive'));
    }

    public function setPrimaryImage(ProductImage $image)
    {
        ProductImage::where('product_id', $image->product_id)->update(['is_primary' => false]);
        $image->is_primary = true;
        $image->sort_order = 0;
        $image->save();

        return back()->with('success', 'Main thumbnail updated successfully!');
    }

    public function deleteImage(ProductImage $image)
    {
        $product = $image->product;
        $wasPrimary = $image->is_primary;

        if (!str_starts_with($image->image_path, 'images/')) {
            if (file_exists(public_path($image->image_path))) {
                @unlink(public_path($image->image_path));
            }
            PersistentStorage::deleteProductMediaBackup($image->image_path);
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

        return back()->with('success', 'Gallery file deleted.');
    }
}
