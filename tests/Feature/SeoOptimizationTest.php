<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoOptimizationTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::firstOrCreate(
            ['slug' => 'aquatic-fish'],
            [
                'name' => 'Aquatic Fish',
                'description' => 'Quarantined freshwater aquarium fish and exotic aqua fish.',
                'image' => 'images/categories/betta-fish.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Blue Halfmoon Betta Fish',
            'slug' => 'blue-halfmoon-betta-fish',
            'sku' => 'NKD-BETTA-001',
            'brand' => 'N.K.D Aquatic Fish',
            'short_description' => 'Show-grade quarantined Blue Halfmoon Betta aquarium fish.',
            'description' => 'Vibrant live Blue Halfmoon Betta fish conditioned for 14 days at N.K.D Aquatic Fish.',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 399.00,
            'compare_price' => 499.00,
            'stock_quantity' => 15,
            'min_order_quantity' => 1,
            'max_order_quantity' => 10,
            'manage_stock' => true,
            'in_stock' => true,
            'is_active' => true,
        ]);
    }

    public function test_homepage_outputs_complete_meta_tags_and_json_ld_schemas(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();

        $this->assertStringContainsString('<html lang="en-IN"', $html);
        $this->assertStringContainsString('NKD Aquatic Fish', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<meta name="keywords"', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">', $html);
        $this->assertStringContainsString('<link rel="canonical" href="' . url('/') . '">', $html);
        $this->assertStringContainsString('<link rel="alternate" hreflang="en-IN"', $html);
        $this->assertStringContainsString('<link rel="manifest"', $html);
        $this->assertStringContainsString('<meta name="geo.region" content="IN-WB">', $html);
        $this->assertStringContainsString('<meta property="og:title"', $html);
        $this->assertStringContainsString('<meta property="og:image"', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);
        $this->assertStringContainsString('<h1 ', $html);

        // Extract and validate all JSON-LD blocks
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $this->assertGreaterThanOrEqual(3, count($matches[1]), 'Homepage should include Global @graph, ItemList, and FAQPage JSON-LD');

        $typesFound = [];
        foreach ($matches[1] as $rawJson) {
            $decoded = json_decode($rawJson, true);
            $this->assertIsArray($decoded, 'Each JSON-LD script must be valid JSON');
            if (isset($decoded['@graph'])) {
                foreach ($decoded['@graph'] as $node) {
                    foreach ((array) ($node['@type'] ?? []) as $t) {
                        $typesFound[] = $t;
                    }
                }
            } elseif (isset($decoded['@type'])) {
                $typesFound[] = $decoded['@type'];
            }
        }

        $this->assertContains('Organization', $typesFound);
        $this->assertContains('PetStore', $typesFound);
        $this->assertContains('LocalBusiness', $typesFound);
        $this->assertContains('WebSite', $typesFound);
        $this->assertContains('ItemList', $typesFound);
        $this->assertContains('FAQPage', $typesFound);
    }

    public function test_product_page_outputs_product_schema_og_product_tags_and_breadcrumbs(): void
    {
        $response = $this->get(route('products.show', $this->product->slug));
        $response->assertOk();

        $html = $response->getContent();

        $this->assertStringContainsString('<meta property="og:type" content="product">', $html);
        $this->assertStringContainsString('<meta property="product:price:amount" content="399.00">', $html);
        $this->assertStringContainsString('<meta property="product:price:currency" content="INR">', $html);
        $this->assertStringContainsString('<meta property="product:availability" content="in stock">', $html);
        $this->assertStringContainsString('<link rel="canonical" href="' . route('products.show', $this->product->slug) . '">', $html);

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $foundProduct = false;
        $foundBreadcrumb = false;
        foreach ($matches[1] as $rawJson) {
            $decoded = json_decode($rawJson, true);
            $this->assertIsArray($decoded);
            if (($decoded['@type'] ?? null) === 'Product') {
                $foundProduct = true;
                $this->assertSame('Blue Halfmoon Betta Fish', $decoded['name']);
                $this->assertSame('INR', $decoded['offers']['priceCurrency']);
                $this->assertSame('399.00', $decoded['offers']['price']);
                $this->assertSame('https://schema.org/InStock', $decoded['offers']['availability']);
            }
            if (($decoded['@type'] ?? null) === 'BreadcrumbList') {
                $foundBreadcrumb = true;
            }
        }

        $this->assertTrue($foundProduct, 'Product JSON-LD must exist on product page');
        $this->assertTrue($foundBreadcrumb, 'BreadcrumbList JSON-LD must exist on product page');
    }

    public function test_category_and_faq_pages_output_structured_data(): void
    {
        $catRes = $this->get(route('categories.show', $this->category->slug));
        $catRes->assertOk();
        $catRes->assertSee('BreadcrumbList');
        $catRes->assertSee('ItemList');
        $catRes->assertSee(route('categories.show', $this->category->slug));

        $faqRes = $this->get(route('page.faq'));
        $faqRes->assertOk();
        $faqRes->assertSee('FAQPage');
        $faqRes->assertSee('BreadcrumbList');
    }

    public function test_sitemap_xml_is_valid_with_image_tags_and_no_legacy_grocery_routes(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xml = $response->getContent();
        $parsed = simplexml_load_string($xml);
        $this->assertNotFalse($parsed, 'sitemap.xml must be valid XML');

        $this->assertStringContainsString('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"', $xml);
        $this->assertStringContainsString(route('categories.show', $this->category->slug), $xml);
        $this->assertStringContainsString(route('products.show', $this->product->slug), $xml);
        $this->assertStringNotContainsString('/fresh-vegetables', $xml);
        $this->assertStringNotContainsString('/fresh-fruits', $xml);
    }

    public function test_robots_txt_has_proper_directives_and_sitemap(): void
    {
        $this->assertFileDoesNotExist(public_path('robots.txt'));

        $response = $this->get('/robots.txt');
        $response->assertOk();
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
        $response->assertSee('User-agent: *');
        $response->assertSee('Allow: /');
        $response->assertSee('Disallow: /admin');
        $response->assertSee('Disallow: /checkout');
        $response->assertSee('Sitemap: ' . url('/sitemap.xml'));
    }

    public function test_transactional_and_search_pages_are_noindex(): void
    {
        $this->get('/cart')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/login')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/products?q=betta')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_google_verification_and_business_profile_settings_render_in_head(): void
    {
        StoreSetting::set('google_site_verification', 'test-gsc-token-123', 'seo');
        StoreSetting::set('google_business_profile_url', 'https://maps.app.goo.gl/nkdaquaticfish', 'seo');
        StoreSetting::set('google_analytics_id', 'G-TEST123456', 'seo');

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('<meta name="google-site-verification" content="test-gsc-token-123">', false);
        $response->assertSee('https://maps.app.goo.gl/nkdaquaticfish', false);
        $response->assertSee('G-TEST123456', false);
    }

    public function test_static_seo_favicon_manifest_and_og_image_assets_exist(): void
    {
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertGreaterThan(100, filesize(public_path('favicon.ico')));
        $this->assertFileExists(public_path('images/favicon-32x32.png'));
        $this->assertFileExists(public_path('images/favicon-192x192.png'));
        $this->assertFileExists(public_path('images/favicon-512x512.png'));
        $this->assertFileExists(public_path('images/apple-touch-icon.png'));
        $this->assertFileExists(public_path('images/nkd-og-banner.jpg'));
        $this->assertFileExists(public_path('site.webmanifest'));

        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true);
        $this->assertIsArray($manifest);
        $this->assertStringContainsString('NKD Aquatic', $manifest['name']);
    }
}
