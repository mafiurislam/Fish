<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminBannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->get();
        $websiteContent = [
            'about_us' => \App\Models\StoreSetting::get('about_us_content', "Welcome to N.K.D Aquatic Fish, Alipurduar's trusted destination for ornamental fishes, aquarium setups, live aquatic plants, and premium fish food."),
            'contact_us' => \App\Models\StoreSetting::get('contact_us_content', "Contact us directly via Phone / WhatsApp at 8101606592 or email nilkumardas90@gmail.com. Located at Alipurduar, West Bengal - Pin 736207."),
            'privacy_policy' => \App\Models\StoreSetting::get('privacy_policy_content', "At N.K.D Aquatic Fish, we are committed to protecting your personal information and privacy."),
            'terms_conditions' => \App\Models\StoreSetting::get('terms_conditions_content', "All orders placed on N.K.D Aquatic Fish are subject to product availability and confirmation."),
            'refund_policy' => \App\Models\StoreSetting::get('refund_policy_content', "Live fish arrival guarantee: Please provide clear unboxing video within 2 hours of delivery for DOA (Dead on Arrival) replacements."),
            'shipping_policy' => \App\Models\StoreSetting::get('shipping_policy_content', "We ensure safe thermo-box oxygenated packaging for live fishes with fast dispatch across West Bengal and serviceable pin codes."),
        ];
        return view('admin.banners.index', compact('banners', 'websiteContent'));
    }

    public function saveContent(Request $request)
    {
        $fields = ['about_us', 'contact_us', 'privacy_policy', 'terms_conditions', 'refund_policy', 'shipping_policy'];
        foreach ($fields as $field) {
            if ($request->has($field)) {
                \App\Models\StoreSetting::set("{$field}_content", $request->input($field), 'content', 'string');
            }
        }
        return back()->with('success', 'Website content and policies updated successfully.');
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:300',
            'badge' => 'nullable|string|max:100',
            'button_text' => 'required|string|max:50',
            'button_link' => 'required|string|max:255',
            'bg_gradient' => 'nullable|string|max:100',
            'position' => 'required|string|in:hero_slider,promo_strip,featured_banner',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:3072',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banners'), $filename);
            $validated['image_path'] = 'uploads/banners/' . $filename;
        }

        $banner = Banner::create($validated);
        ActivityLog::record('banner_created', $banner, "Created homepage banner: {$banner->title}");

        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:300',
            'badge' => 'nullable|string|max:100',
            'button_text' => 'required|string|max:50',
            'button_link' => 'required|string|max:255',
            'bg_gradient' => 'nullable|string|max:100',
            'position' => 'required|string|in:hero_slider,promo_strip,featured_banner',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:3072',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banners'), $filename);
            $validated['image_path'] = 'uploads/banners/' . $filename;
        }

        $banner->update($validated);
        ActivityLog::record('banner_updated', $banner, "Updated homepage banner: {$banner->title}");

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }
}
