<?php

namespace App\Support;

use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SeoHelper
{
    public const DEFAULT_TITLE = 'NKD Aquatic Fish (N.K.D Aquatic Fish) | Buy Live Aquarium & Aqua Fish Online India';
    public const DEFAULT_DESCRIPTION = 'Shop live aquatic fish, aqua fish & freshwater aquarium fish online at NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar. Quarantined Betta, Goldfish, Guppy, Discus, Arowana & Koi with 100% Live Arrival Guarantee across India.';
    public const DEFAULT_KEYWORDS = 'NKD Aquatic Fish, N.K.D Aquatic Fish, NKD Aquatic, NKD Aqua Fish, Aquatic Fish, Aqua Fish, Aquarium Fish, Aquarium, Buy Live Fish Online India, Freshwater Aquarium Fish, Ornamental Fish, Betta Fish, Goldfish, Guppy Fish, Discus Fish, Arowana Fish, Cichlid Fish, Koi Fish, Angelfish, Aquarium Shop Alipurduar, Live Fish Store West Bengal';

    public static function setting(string $key, mixed $default = null): mixed
    {
        try {
            $value = StoreSetting::get($key, $default);
            return ($value === null || $value === '') ? $default : $value;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function absoluteUrl(?string $path): string
    {
        if (empty($path)) {
            return url('/');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return url('/' . ltrim($path, '/'));
    }

    public static function storeProfile(): array
    {
        $name = (string) self::setting('store_name', 'N.K.D Aquatic Fish');
        $tagline = (string) self::setting('store_tagline', 'Live Ornamental & Aquarium Fish Store • Alipurduar');
        $phone = (string) self::setting('store_phone', '8101606592');
        $whatsapp = (string) self::setting('store_whatsapp', '8101606592');
        $email = (string) self::setting('store_email', 'nilkumardas90@gmail.com');
        $address = (string) self::setting('store_address', 'Alipurduar, West Bengal - Pin 736207');
        $logoPath = (string) self::setting('store_logo', '/images/nkd-logo.jpg');
        $faviconPath = (string) self::setting('store_favicon', '/images/nkd-logo.jpg');
        $gbpUrl = trim((string) self::setting('google_business_profile_url', ''));

        $digitsPhone = preg_replace('/[^0-9]/', '', $phone);
        $e164Phone = strlen($digitsPhone) === 10 ? '+91-' . $digitsPhone : '+' . ltrim($digitsPhone, '+');

        $ogRelative = file_exists(public_path('images/nkd-og-banner.jpg'))
            ? '/images/nkd-og-banner.jpg'
            : $logoPath;

        $socialLinks = array_values(array_filter([
            trim((string) self::setting('social_facebook', '')),
            trim((string) self::setting('social_instagram', '')),
            trim((string) self::setting('social_youtube', '')),
            trim((string) self::setting('social_twitter', '')),
            $gbpUrl,
        ], fn ($u) => $u !== '' && filter_var($u, FILTER_VALIDATE_URL)));

        $defaultMapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('N.K.D Aquatic Fish Alipurduar West Bengal 736207');

        return [
            'name' => $name,
            'short_name' => 'NKD Aquatic Fish',
            'alternate_names' => [
                'NKD Aquatic Fish',
                'N.K.D Aquatic Fish',
                'NKD Aquatic',
                'N.K.D Aquatic',
                'NKD Aqua Fish',
                'NKD Aquarium Fish',
            ],
            'tagline' => $tagline,
            'founder' => 'Nilkumar Das',
            'phone' => $phone,
            'phone_e164' => $e164Phone,
            'whatsapp' => $whatsapp,
            'email' => $email,
            'address' => $address,
            'logo_url' => self::absoluteUrl($logoPath),
            'favicon_url' => self::absoluteUrl($faviconPath),
            'og_image_url' => self::absoluteUrl($ogRelative),
            'social_links' => $socialLinks,
            'gbp_url' => $gbpUrl,
            'maps_url' => $gbpUrl !== '' ? $gbpUrl : $defaultMapsUrl,
            'meta_title' => (string) self::setting('meta_title', self::DEFAULT_TITLE),
            'meta_description' => (string) self::setting('meta_description', self::DEFAULT_DESCRIPTION),
            'meta_keywords' => (string) self::setting('meta_keywords', self::DEFAULT_KEYWORDS),
            'google_site_verification' => trim((string) self::setting('google_site_verification', '')),
            'bing_site_verification' => trim((string) self::setting('bing_site_verification', '')),
            'google_analytics_id' => trim((string) self::setting('google_analytics_id', '')),
            'free_delivery_threshold' => (float) self::setting('free_delivery_threshold', 999),
            'default_delivery_fee' => (float) self::setting('default_delivery_fee', 99),
        ];
    }

    /**
     * Global JSON-LD @graph (Organization, LocalBusiness/PetStore, WebSite with SearchAction)
     */
    public static function globalGraph(): array
    {
        $store = self::storeProfile();
        $baseUrl = rtrim(url('/'), '/');
        $siteUrl = url('/');

        $organization = [
            '@type' => 'Organization',
            '@id' => $baseUrl . '/#organization',
            'name' => $store['name'],
            'alternateName' => $store['alternate_names'],
            'legalName' => $store['name'],
            'url' => $siteUrl,
            'description' => $store['meta_description'],
            'founder' => [
                '@type' => 'Person',
                'name' => $store['founder'],
            ],
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => $baseUrl . '/#logo',
                'url' => $store['logo_url'],
                'contentUrl' => $store['logo_url'],
                'caption' => $store['name'],
            ],
            'image' => [
                $store['og_image_url'],
                $store['logo_url'],
            ],
            'email' => $store['email'],
            'telephone' => $store['phone_e164'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $store['address'],
                'addressLocality' => 'Alipurduar',
                'addressRegion' => 'West Bengal',
                'postalCode' => '736207',
                'addressCountry' => 'IN',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => $store['phone_e164'],
                    'contactType' => 'customer service',
                    'email' => $store['email'],
                    'areaServed' => 'IN',
                    'availableLanguage' => ['English', 'Bengali', 'Hindi'],
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => $store['phone_e164'],
                    'contactType' => 'sales',
                    'areaServed' => 'IN',
                    'availableLanguage' => ['English', 'Bengali', 'Hindi'],
                ],
            ],
        ];

        if (!empty($store['social_links'])) {
            $organization['sameAs'] = $store['social_links'];
        }

        $localBusiness = [
            '@type' => ['PetStore', 'LocalBusiness', 'Store'],
            '@id' => $baseUrl . '/#localbusiness',
            'name' => $store['name'],
            'alternateName' => $store['alternate_names'],
            'description' => 'NKD Aquatic Fish (N.K.D Aquatic Fish) is a premier live aquatic fish, aqua fish, and freshwater aquarium fish store in Alipurduar, West Bengal delivering quarantined Betta, Goldfish, Guppy, Discus, Arowana, Cichlid, and Koi fish across India with 100% Live Arrival Guarantee.',
            'url' => $siteUrl,
            'telephone' => $store['phone_e164'],
            'email' => $store['email'],
            'priceRange' => '₹₹',
            'currenciesAccepted' => 'INR',
            'paymentAccepted' => 'Cash, UPI, Google Pay, PhonePe, Credit Card, Debit Card, NetBanking, Cash on Delivery',
            'image' => [
                $store['og_image_url'],
                $store['logo_url'],
            ],
            'logo' => $store['logo_url'],
            'hasMap' => $store['maps_url'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $store['address'],
                'addressLocality' => 'Alipurduar',
                'addressRegion' => 'West Bengal',
                'postalCode' => '736207',
                'addressCountry' => 'IN',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 26.4892,
                'longitude' => 89.5271,
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Alipurduar'],
                ['@type' => 'State', 'name' => 'West Bengal'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => [
                        'Monday',
                        'Tuesday',
                        'Wednesday',
                        'Thursday',
                        'Friday',
                        'Saturday',
                        'Sunday',
                    ],
                    'opens' => '06:00',
                    'closes' => '22:00',
                ],
            ],
            'knowsAbout' => [
                'NKD Aquatic Fish',
                'Aquatic Fish',
                'Aqua Fish',
                'Aquarium Fish',
                'Freshwater Aquarium Fish',
                'Ornamental Fish',
                'Live Fish Online',
                'Betta Fish',
                'Fancy Goldfish',
                'Guppy Fish',
                'Discus Fish',
                'Arowana Fish',
                'Cichlid Fish',
                'Koi Fish',
                'Angelfish',
                'Aquarium Care',
            ],
            'parentOrganization' => [
                '@id' => $baseUrl . '/#organization',
            ],
        ];

        if (!empty($store['social_links'])) {
            $localBusiness['sameAs'] = $store['social_links'];
        }

        $website = [
            '@type' => 'WebSite',
            '@id' => $baseUrl . '/#website',
            'url' => $siteUrl,
            'name' => 'NKD Aquatic Fish',
            'alternateName' => $store['alternate_names'],
            'description' => $store['meta_description'],
            'inLanguage' => 'en-IN',
            'publisher' => [
                '@id' => $baseUrl . '/#organization',
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => route('products.index') . '?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organization,
                $localBusiness,
                $website,
            ],
        ];
    }

    /**
     * BreadcrumbList JSON-LD
     *
     * @param array<int, array{name: string, url?: string}> $items
     */
    public static function breadcrumbSchema(array $items): array
    {
        $elements = [];
        foreach (array_values($items) as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = $item['url'];
            }
            $elements[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    /**
     * Rich Product JSON-LD (Google Shopping & Product Rich Snippet compliant)
     */
    public static function productSchema(Product $product): array
    {
        $store = self::storeProfile();
        $baseUrl = rtrim(url('/'), '/');
        $productUrl = route('products.show', $product->slug);

        $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
        $price = $defaultVariant ? (float) $defaultVariant->price : (float) $product->base_price;
        $inStock = (bool) ($product->in_stock && $product->stock_quantity > 0);

        $images = $product->images
            ->filter(fn ($img) => !$img->is_video && !empty($img->url))
            ->map(fn ($img) => self::absoluteUrl($img->url))
            ->values()
            ->all();

        if (empty($images)) {
            $images = [self::absoluteUrl($product->main_image_url)];
        }

        $description = trim(strip_tags((string) ($product->description ?: $product->short_description ?: "Buy {$product->name} online from NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar with 100% Live Arrival Guarantee.")));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            '@id' => $productUrl . '#product',
            'name' => $product->name,
            'description' => Str::limit($description, 500),
            'sku' => $product->sku ?: ('NKD-' . $product->id),
            'mpn' => $product->sku ?: ('NKD-' . $product->id),
            'image' => $images,
            'url' => $productUrl,
            'category' => $product->category?->name ?: 'Aquatic Fish',
            'brand' => [
                '@type' => 'Brand',
                'name' => $product->brand ?: $store['name'],
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => $productUrl,
                'priceCurrency' => 'INR',
                'price' => number_format($price, 2, '.', ''),
                'priceValidUntil' => now()->addYear()->toDateString(),
                'availability' => $inStock
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
                'seller' => [
                    '@type' => 'Organization',
                    '@id' => $baseUrl . '/#organization',
                    'name' => $store['name'],
                ],
                'shippingDetails' => [
                    '@type' => 'OfferShippingDetails',
                    'shippingRate' => [
                        '@type' => 'MonetaryAmount',
                        'value' => $price >= $store['free_delivery_threshold'] ? '0' : (string) $store['default_delivery_fee'],
                        'currency' => 'INR',
                    ],
                    'shippingDestination' => [
                        '@type' => 'DefinedRegion',
                        'addressCountry' => 'IN',
                    ],
                    'deliveryTime' => [
                        '@type' => 'ShippingDeliveryTime',
                        'handlingTime' => [
                            '@type' => 'QuantitativeValue',
                            'minValue' => 1,
                            'maxValue' => 2,
                            'unitCode' => 'DAY',
                        ],
                        'transitTime' => [
                            '@type' => 'QuantitativeValue',
                            'minValue' => 1,
                            'maxValue' => 4,
                            'unitCode' => 'DAY',
                        ],
                    ],
                ],
                'hasMerchantReturnPolicy' => [
                    '@type' => 'MerchantReturnPolicy',
                    'applicableCountry' => 'IN',
                    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                    'merchantReturnDays' => 1,
                    'returnMethod' => 'https://schema.org/ReturnByMail',
                    'returnFees' => 'https://schema.org/FreeReturn',
                ],
            ],
        ];

        $reviews = $product->relationLoaded('reviews') ? $product->reviews : collect();
        if ($reviews->count() > 0) {
            $avgRating = round((float) $reviews->avg('rating'), 1);
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) $avgRating,
                'reviewCount' => (string) $reviews->count(),
                'bestRating' => '5',
                'worstRating' => '1',
            ];
            $schema['review'] = $reviews->take(5)->map(fn ($rev) => [
                '@type' => 'Review',
                'author' => [
                    '@type' => 'Person',
                    'name' => $rev->customer_name,
                ],
                'datePublished' => $rev->created_at?->toDateString(),
                'reviewBody' => $rev->review_text,
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => (string) $rev->rating,
                    'bestRating' => '5',
                    'worstRating' => '1',
                ],
            ])->values()->all();
        }

        return $schema;
    }

    /**
     * ItemList JSON-LD for catalog, homepage, and category listings
     */
    public static function itemListSchema(string $name, iterable $products, ?string $url = null): array
    {
        $items = [];
        $pos = 1;
        foreach ($products as $prod) {
            if ($pos > 24) {
                break;
            }
            $items[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'url' => route('products.show', $prod->slug),
                'name' => $prod->name,
                'image' => self::absoluteUrl($prod->main_image_url),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => $name,
            'url' => $url ?: url()->current(),
            'numberOfItems' => count($items),
            'itemListElement' => $items,
        ];
    }

    /**
     * FAQPage JSON-LD
     *
     * @param array<int, array{q: string, a: string}> $faqs
     */
    public static function faqSchema(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ], $faqs),
        ];
    }

    /**
     * Safely encode JSON-LD for embedding inside <script type="application/ld+json">
     */
    public static function encodeJsonLd(array $data): string
    {
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        return $json !== false ? $json : '{}';
    }
}
