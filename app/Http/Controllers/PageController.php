<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.info.about');
    }

    public function contact()
    {
        return view('pages.info.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you for reaching out! Our team will contact you shortly.');
    }

    public function faq()
    {
        return view('pages.info.faq');
    }

    public function privacy()
    {
        return view('pages.info.privacy');
    }

    public function terms()
    {
        return view('pages.info.terms');
    }

    public function shipping()
    {
        return view('pages.info.shipping');
    }

    public function sitemap()
    {
        $products = Product::active()->get();
        $categories = Category::active()->get();

        return response()->view('pages.info.sitemap', compact('products', 'categories'))
            ->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nDisallow: /admin\nDisallow: /account\nDisallow: /checkout\nAllow: /\n\nSitemap: " . url('/sitemap.xml');
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
