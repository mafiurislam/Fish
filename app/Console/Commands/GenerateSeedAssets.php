<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateSeedAssets extends Command
{
    protected $signature = 'grambazar:generate-assets';
    protected $description = 'Generate rich SVG assets for products, categories, banners, and placeholders';

    public function handle(): int
    {
        $this->info('Generating SVG assets for GramBazar across public and storage...');

        File::ensureDirectoryExists(public_path('images/categories'));
        File::ensureDirectoryExists(public_path('images/products'));
        File::ensureDirectoryExists(public_path('images/placeholders'));
        File::ensureDirectoryExists(storage_path('app/public/categories'));
        File::ensureDirectoryExists(storage_path('app/public/products'));
        File::ensureDirectoryExists(storage_path('app/public/placeholders'));
        File::ensureDirectoryExists(storage_path('app/public/images/categories'));
        File::ensureDirectoryExists(storage_path('app/public/images/products'));
        File::ensureDirectoryExists(storage_path('app/public/images/placeholders'));

        $categories = [
            'fresh-vegetables' => ['title' => 'Fresh Vegetables', 'bg1' => '#ecfdf5', 'bg2' => '#d1fae5', 'accent' => '#059669', 'emoji' => '🥦', 'sub' => 'Farm Fresh Daily'],
            'fresh-fruits' => ['title' => 'Fresh Fruits', 'bg1' => '#fff7ed', 'bg2' => '#ffedd5', 'accent' => '#ea580c', 'emoji' => '🍎', 'sub' => 'Juicy & Handpicked'],
            'dairy-bread-eggs' => ['title' => 'Dairy, Bread & Eggs', 'bg1' => '#eff6ff', 'bg2' => '#dbeafe', 'accent' => '#2563eb', 'emoji' => '🥛', 'sub' => 'Pure Milk & Breads'],
            'atta-rice-dal' => ['title' => 'Atta, Rice & Dal', 'bg1' => '#fefce8', 'bg2' => '#fef08a', 'accent' => '#ca8a04', 'emoji' => '🌾', 'sub' => 'Staples & Grains'],
            'cooking-oil-ghee' => ['title' => 'Cooking Oil & Ghee', 'bg1' => '#fef3c7', 'bg2' => '#fde68a', 'accent' => '#d97706', 'emoji' => '🛢️', 'sub' => 'Pure Desi Goodness'],
            'masala-spices' => ['title' => 'Masala & Spices', 'bg1' => '#fff1f2', 'bg2' => '#ffe4e6', 'accent' => '#e11d48', 'emoji' => '🌶️', 'sub' => 'Aromatic & Pure'],
            'snacks-beverages' => ['title' => 'Snacks & Beverages', 'bg1' => '#faf5ff', 'bg2' => '#f3e8ff', 'accent' => '#9333ea', 'emoji' => '☕', 'sub' => 'Tea, Biscuits & More'],
            'household-cleaning' => ['title' => 'Household & Cleaning', 'bg1' => '#f0fdfa', 'bg2' => '#ccfbf1', 'accent' => '#0d9488', 'emoji' => '🧼', 'sub' => 'Home Essentials'],
        ];

        foreach ($categories as $slug => $data) {
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" width="240" height="240">
  <defs>
    <linearGradient id="grad-{$slug}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$data['bg1']}" />
      <stop offset="100%" stop-color="{$data['bg2']}" />
    </linearGradient>
    <filter id="shadow-{$slug}" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="{$data['accent']}" flood-opacity="0.15" />
    </filter>
  </defs>
  <rect width="240" height="240" rx="32" fill="url(#grad-{$slug})" />
  <circle cx="120" cy="100" r="54" fill="#ffffff" filter="url(#shadow-{$slug})" />
  <text x="120" y="118" font-size="52" text-anchor="middle">{$data['emoji']}</text>
  <text x="120" y="180" font-family="system-ui, -apple-system, sans-serif" font-size="15" font-weight="700" fill="#1e293b" text-anchor="middle">{$data['title']}</text>
  <text x="120" y="200" font-family="system-ui, -apple-system, sans-serif" font-size="11" font-weight="500" fill="{$data['accent']}" text-anchor="middle">{$data['sub']}</text>
</svg>
SVG;
            File::put(public_path("images/categories/{$slug}.svg"), $svg);
            File::put(storage_path("app/public/images/categories/{$slug}.svg"), $svg);
            File::put(storage_path("app/public/categories/{$slug}.svg"), $svg);
        }

        $products = [
            'tomatoes' => ['title' => 'Desi Tomatoes (Hybrid Fresh)', 'tag' => 'Farm Fresh', 'color' => '#ef4444', 'bg' => '#fef2f2', 'symbol' => '🍅', 'unit' => 'per kg'],
            'onions' => ['title' => 'Nashik Red Onions', 'tag' => 'Daily Essential', 'color' => '#9333ea', 'bg' => '#faf5ff', 'symbol' => '🧅', 'unit' => 'per kg'],
            'potatoes' => ['title' => 'Pahari Desi Potatoes', 'tag' => 'Organic Pick', 'color' => '#b45309', 'bg' => '#fffbeb', 'symbol' => '🥔', 'unit' => 'per kg'],
            'cauliflower' => ['title' => 'Fresh Crisp Cauliflower', 'tag' => 'Fresh Cut', 'color' => '#15803d', 'bg' => '#f0fdf4', 'symbol' => '🥦', 'unit' => '1 Piece'],
            'broccoli' => ['title' => 'Exotic Green Broccoli', 'tag' => 'Nutri-Rich', 'color' => '#166534', 'bg' => '#f0fdf4', 'symbol' => '🥦', 'unit' => 'per kg'],
            'cucumber' => ['title' => 'Crisp English Cucumber', 'tag' => 'Hydrating', 'color' => '#15803d', 'bg' => '#f0fdf4', 'symbol' => '🥒', 'unit' => 'per kg'],
            'carrots' => ['title' => 'Ooty Fresh Red Carrots', 'tag' => 'Sweet & Crisp', 'color' => '#ea580c', 'bg' => '#fff7ed', 'symbol' => '🥕', 'unit' => 'per kg'],
            'coriander' => ['title' => 'Fresh Coriander (Kothmir)', 'tag' => 'Aromatic', 'color' => '#15803d', 'bg' => '#f0fdf4', 'symbol' => '🌿', 'unit' => '1 Bundle'],
            'palak' => ['title' => 'Palak (Spinach Leaves)', 'tag' => 'Iron Rich', 'color' => '#166534', 'bg' => '#f0fdf4', 'symbol' => '🥬', 'unit' => '1 Bunch (250g)'],
            'bananas' => ['title' => 'Robusta Fresh Bananas', 'tag' => 'Energy Booster', 'color' => '#ca8a04', 'bg' => '#fefce8', 'symbol' => '🍌', 'unit' => '1 Dozen'],
            'apples' => ['title' => 'Shimla Royal Apples', 'tag' => 'Premium Crisp', 'color' => '#dc2626', 'bg' => '#fef2f2', 'symbol' => '🍎', 'unit' => 'per kg'],
            'pomegranate' => ['title' => 'Kesar Red Pomegranate', 'tag' => 'Ruby Seeds', 'color' => '#b91c1c', 'bg' => '#fef2f2', 'symbol' => '🫐', 'unit' => 'per kg'],
            'basmati-rice' => ['title' => 'India Gate Basmati Rice', 'tag' => 'Aged Grain', 'color' => '#0284c7', 'bg' => '#f0f9ff', 'symbol' => '🍚', 'unit' => '5kg Pack'],
            'aashirvaad-atta' => ['title' => 'Aashirvaad Shudh Chakki Atta', 'tag' => '100% Whole Wheat', 'color' => '#b45309', 'bg' => '#fffbeb', 'symbol' => '🌾', 'unit' => '5kg Bag'],
            'toor-dal' => ['title' => 'Tata Sampann Toor Dal', 'tag' => 'Unpolished', 'color' => '#d97706', 'bg' => '#fffbeb', 'symbol' => '🥣', 'unit' => '1kg Pack'],
            'parle-g' => ['title' => 'Parle-G Gold Biscuits', 'tag' => 'Tea Time', 'color' => '#b45309', 'bg' => '#fffbeb', 'symbol' => '🍪', 'unit' => 'Pack of 5'],
            'good-day' => ['title' => 'Britannia Good Day Butter', 'tag' => 'Rich Butter', 'color' => '#ca8a04', 'bg' => '#fefce8', 'symbol' => '🍪', 'unit' => 'Pack of 4'],
            'fortune-oil' => ['title' => 'Fortune Sunflower Oil', 'tag' => 'Light & Pure', 'color' => '#ca8a04', 'bg' => '#fefce8', 'symbol' => '🛢️', 'unit' => '1L / 2L / 5L'],
            'amul-ghee' => ['title' => 'Amul Pure Desi Ghee', 'tag' => 'Traditional Aroma', 'color' => '#d97706', 'bg' => '#fffbeb', 'symbol' => '🧈', 'unit' => '1 Litre Tin'],
            'amul-milk' => ['title' => 'Amul Taaza Homogenised Milk', 'tag' => 'Fresh Daily', 'color' => '#2563eb', 'bg' => '#eff6ff', 'symbol' => '🥛', 'unit' => '1L Tetra'],
            'amul-paneer' => ['title' => 'Amul Fresh Malai Paneer', 'tag' => 'Soft & Creamy', 'color' => '#059669', 'bg' => '#ecfdf5', 'symbol' => '🧀', 'unit' => '200g / 400g'],
            'farm-eggs' => ['title' => 'Farm Fresh White Eggs', 'tag' => 'High Protein', 'color' => '#ea580c', 'bg' => '#fff7ed', 'symbol' => '🥚', 'unit' => 'Pack of 12'],
        ];

        foreach ($products as $slug => $data) {
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 360 360" width="360" height="360">
  <defs>
    <radialGradient id="grad-p-{$slug}" cx="50%" cy="40%" r="60%">
      <stop offset="0%" stop-color="#ffffff" />
      <stop offset="100%" stop-color="{$data['bg']}" />
    </radialGradient>
    <filter id="p-shadow-{$slug}" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="8" stdDeviation="12" flood-color="{$data['color']}" flood-opacity="0.18" />
    </filter>
  </defs>
  <rect width="360" height="360" rx="28" fill="url(#grad-p-{$slug})" stroke="#e2e8f0" stroke-width="1.5" />
  
  <!-- Subtle circular backdrop -->
  <circle cx="180" cy="155" r="95" fill="{$data['color']}" opacity="0.08" />
  <circle cx="180" cy="155" r="75" fill="#ffffff" filter="url(#p-shadow-{$slug})" />
  
  <!-- Main Illustration Symbol -->
  <text x="180" y="185" font-size="82" text-anchor="middle">{$data['symbol']}</text>
  
  <!-- Tag Pill -->
  <rect x="30" y="28" width="110" height="28" rx="14" fill="{$data['color']}" />
  <text x="85" y="47" font-family="system-ui, -apple-system, sans-serif" font-size="11" font-weight="700" fill="#ffffff" text-anchor="middle">{$data['tag']}</text>

  <!-- GramBazar Watermark / Verified Badge -->
  <g transform="translate(290, 24)">
    <circle cx="16" cy="16" r="16" fill="#10b981" opacity="0.15" />
    <path d="M11 16l3.5 3.5 7.5-7.5" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
  </g>

  <!-- Product Title & Unit -->
  <rect x="20" y="272" width="320" height="68" rx="18" fill="#ffffff" fill-opacity="0.9" />
  <text x="180" y="302" font-family="system-ui, -apple-system, sans-serif" font-size="16" font-weight="700" fill="#0f172a" text-anchor="middle">{$data['title']}</text>
  <text x="180" y="324" font-family="system-ui, -apple-system, sans-serif" font-size="13" font-weight="600" fill="{$data['color']}" text-anchor="middle">{$data['unit']}</text>
</svg>
SVG;
            File::put(public_path("images/products/{$slug}.svg"), $svg);
            File::put(storage_path("app/public/images/products/{$slug}.svg"), $svg);
            File::put(storage_path("app/public/products/{$slug}.svg"), $svg);
        }

        // Placeholder default
        $placeholder = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 320" width="320" height="320">
  <rect width="320" height="320" rx="24" fill="#f8fafc" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,6" />
  <circle cx="160" cy="135" r="50" fill="#e2e8f0" />
  <text x="160" y="152" font-size="44" text-anchor="middle">🛒</text>
  <text x="160" y="220" font-family="system-ui, -apple-system, sans-serif" font-size="16" font-weight="700" fill="#64748b" text-anchor="middle">GramBazar</text>
  <text x="160" y="244" font-family="system-ui, -apple-system, sans-serif" font-size="13" fill="#94a3b8" text-anchor="middle">Fresh & Daily Grocery</text>
</svg>
SVG;
        File::put(public_path('images/placeholders/grocery-default.svg'), $placeholder);
        File::put(storage_path('app/public/images/placeholders/grocery-default.svg'), $placeholder);
        File::put(storage_path('app/public/placeholders/grocery-default.svg'), $placeholder);

        $this->info('SVG assets created successfully in both public/ and storage/app/public/!');
        return self::SUCCESS;
    }
}
