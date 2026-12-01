{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
@php
    $latestUpdate = $products->max('updated_at') ?? now();
@endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ $latestUpdate->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
        <image:image>
            <image:loc>{{ \App\Support\SeoHelper::absoluteUrl('/images/nkd-og-banner.jpg') }}</image:loc>
            <image:title>NKD Aquatic Fish - Live Aquarium and Aqua Fish Online Store</image:title>
        </image:image>
    </url>
    <url>
        <loc>{{ route('products.index') }}</loc>
        <lastmod>{{ $latestUpdate->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('products.offers') }}</loc>
        <lastmod>{{ $latestUpdate->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('page.about') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('page.contact') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('page.faq') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('page.shipping') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    <url>
        <loc>{{ route('page.privacy') }}</loc>
        <changefreq>yearly</changefreq>
        <priority>0.3</priority>
    </url>
    <url>
        <loc>{{ route('page.terms') }}</loc>
        <changefreq>yearly</changefreq>
        <priority>0.3</priority>
    </url>

    @foreach($categories as $cat)
    <url>
        <loc>{{ route('categories.show', $cat->slug) }}</loc>
        @if($cat->updated_at)
        <lastmod>{{ $cat->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.85</priority>
        @if($cat->image_url)
        <image:image>
            <image:loc>{{ \App\Support\SeoHelper::absoluteUrl($cat->image_url) }}</image:loc>
            <image:title>{{ $cat->name }} - NKD Aquatic Fish</image:title>
        </image:image>
        @endif
    </url>
    @endforeach

    @foreach($products as $prod)
    <url>
        <loc>{{ route('products.show', $prod->slug) }}</loc>
        @if($prod->updated_at)
        <lastmod>{{ $prod->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        @if(!$prod->main_media_is_video && $prod->main_image_url)
        <image:image>
            <image:loc>{{ \App\Support\SeoHelper::absoluteUrl($prod->main_image_url) }}</image:loc>
            <image:title>{{ $prod->name }} - NKD Aquatic Fish</image:title>
        </image:image>
        @endif
    </url>
    @endforeach
</urlset>
