<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Support\PersistentStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::parentsOnly()
            ->with('subcategories')
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::parentsOnly()->orderBy('sort_order')->orderBy('id')->get();
        $nextSortOrder = ((int) Category::parentsOnly()->max('sort_order')) + 1;

        return view('admin.categories.create', compact('parentCategories', 'nextSortOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:5120',
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'category';
        $slug = $baseSlug;
        if (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . strtolower(Str::random(3));
        }

        $validated['slug'] = $slug;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? (((int) Category::parentsOnly()->max('sort_order')) + 1));

        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/categories');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $file = $request->file('image');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
            PersistentStorage::backupCategoryMedia($filename);
            $validated['image'] = 'uploads/categories/' . $filename;
        }

        $category = Category::create($validated);
        ActivityLog::record('category_created', $category, "Created category: {$category->name}");

        return redirect()->route('admin.categories.index')->with('success', "Category '{$category->name}' created successfully.");
    }

    public function edit(Category $category)
    {
        $parentCategories = Category::parentsOnly()
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:5120',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/categories');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $oldImage = $category->image;

            $file = $request->file('image');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . Str::random(8) . '.' . $ext;
            $file->move($uploadDir, $filename);
            PersistentStorage::backupCategoryMedia($filename);
            $validated['image'] = 'uploads/categories/' . $filename;

            if ($oldImage && str_starts_with($oldImage, 'uploads/categories/')) {
                $oldFullPath = public_path($oldImage);
                if (File::exists($oldFullPath)) {
                    @unlink($oldFullPath);
                }
                PersistentStorage::deleteCategoryMediaBackup($oldImage);
            }
        }

        $category->update($validated);
        ActivityLog::record('category_updated', $category, "Updated category: {$category->name}");

        return redirect()->route('admin.categories.index')->with('success', "Category '{$category->name}' updated successfully.");
    }

    public function toggleActive(Category $category)
    {
        $category->is_active = !$category->is_active;
        $category->save();

        ActivityLog::record(
            'category_status_toggle',
            $category,
            "Changed status of category {$category->name} to " . ($category->is_active ? 'Active' : 'Inactive')
        );

        return back()->with('success', "Category '{$category->name}' is now " . ($category->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function destroy(Category $category)
    {
        $name = $category->name;
        $oldImage = $category->image;

        if ($oldImage && str_starts_with($oldImage, 'uploads/categories/')) {
            $oldFullPath = public_path($oldImage);
            if (File::exists($oldFullPath)) {
                @unlink($oldFullPath);
            }
            PersistentStorage::deleteCategoryMediaBackup($oldImage);
        }

        ActivityLog::record('category_deleted', null, "Deleted category: {$name}");
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Category '{$name}' deleted.");
    }
}
