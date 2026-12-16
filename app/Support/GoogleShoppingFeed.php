<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Builds one Google Merchant Center item per product, in a single language.
 *
 * Products without a title and description in that language are left out:
 * falling back to Spanish inside an Italian, German or Portuguese feed is a
 * language mismatch. Duplicate listings that share a SKU, price and title
 * are collapsed so Merchant Center does not reject them as duplicates.
 */
class GoogleShoppingFeed
{
    /**
     * Standard delivery to Italy is free when the merchandise total is under
     * 1,500 EUR. From that amount, and for Germany and Spain, the flat rate is 400 EUR.
     */
    public const FREE_ITALY_THRESHOLD = 1500.0;

    public const STANDARD_SHIPPING = 400.0;

    /** @var list<string> */
    public const SHIPPING_COUNTRIES = ['IT', 'DE', 'ES'];

    /** Merchant Center rejects images under 500 x 500 from 31 January 2027. */
    public const MIN_IMAGE_SIDE = 500;

    public const PRODUCT_IMAGE_DIR = 'assets/images/products';

    public const PADDED_IMAGE_DIR = 'assets/images/feed';

    /**
     * Categories (Spanish slug) whose transport is quoted per order, so the
     * flat rate never applies. They stay on the site but are kept out of the
     * Merchant Center feed, which requires a known shipping cost.
     *
     * @var list<string>
     */
    public const QUOTED_SHIPPING_CATEGORY_SLUGS = ['casas-m-viles-y-prefabricadas'];

    /**
     * Categories (Spanish slug) whose titles state a floor area ("– 7,68 m²").
     * Merchant Center reads that area as the sold quantity and requires a
     * unit price, so the area is declared as the unit pricing measure.
     *
     * @var list<string>
     */
    public const AREA_PRICED_CATEGORY_SLUGS = ['casetas-de-jard-n'];

    /**
     * Handling and transit days per destination, as published in the
     * shipping policy and declared in the feed and structured data.
     *
     * @return array{handling: array{0: int, 1: int}, transit: array{0: int, 1: int}}
     */
    public static function deliveryDays(string $country): array
    {
        if (strtoupper($country) === 'IT') {
            return ['handling' => [1, 2], 'transit' => [2, 3]];
        }

        return ['handling' => [1, 3], 'transit' => [3, 7]];
    }

    public static function requiresShippingQuote(Product $product): bool
    {
        $slug = $product->category?->getTranslation('slug', 'es', false);

        return is_string($slug) && in_array($slug, self::QUOTED_SHIPPING_CATEGORY_SLUGS, true);
    }

    /**
     * Second-hand items are described as such in the Spanish source copy
     * ("de segunda mano", "de ocasión", "estado usado", "plataforma usada, del año…").
     */
    public static function isUsed(Product $product): bool
    {
        $text = mb_strtolower(strip_tags(
            $product->getTranslation('name', 'es', false).' '.$product->getTranslation('description', 'es', false)
        ));

        return preg_match('/\b(?:de segunda mano|de ocasi[oó]n|estado usado|solo usad[oa]|usad[oa] solo)\b|\busad[oa],|\busad[oa] del año/u', $text) === 1;
    }

    /**
     * Public path of the 500 x 500 padded copy of a product image, relative
     * to the product image directory (see catalog:pad-feed-images).
     */
    public static function paddedImagePath(string $relative): string
    {
        return self::PADDED_IMAGE_DIR.'/'.ltrim($relative, '/').'.jpg';
    }

    /**
     * The padded copy when one was generated, otherwise the original image.
     */
    public static function feedImagePath(string $path): string
    {
        $path = ltrim($path, '/');
        $prefix = self::PRODUCT_IMAGE_DIR.'/';

        if (! str_starts_with($path, $prefix)) {
            return $path;
        }

        $padded = self::paddedImagePath(substr($path, strlen($prefix)));

        return is_file(public_path($padded)) ? $padded : $path;
    }

    public static function amountForCountry(string $country, float $merchandise = 0.0): float
    {
        if (strtoupper($country) === 'IT' && $merchandise < self::FREE_ITALY_THRESHOLD) {
            return 0.0;
        }

        return self::STANDARD_SHIPPING;
    }

    public static function shippingPriceLabel(string $country, float $merchandise): string
    {
        return number_format(self::amountForCountry($country, $merchandise), 2, '.', '').' EUR';
    }

    /**
     * Google product taxonomy ids. Categories with no safe leaf (mobile homes,
     * modified containers, minidumpers) are omitted rather than mislabeled.
     *
     * @var array<int, string>
     */
    private const GOOGLE_CATEGORY_BY_ID = [
        1 => '7030',
        2 => '2985',
        4 => '720',
        5 => '716',
        6 => '3311',
        7 => '1218',
        8 => '1218',
        9 => '1218',
        11 => '4299',
        12 => '703',
        15 => '716',
        16 => '2810',
        17 => '2810',
        18 => '503767',
        19 => '4044',
        20 => '4044',
        21 => '4037',
        22 => '4044',
        23 => '4044',
        24 => '4044',
        25 => '4044',
        26 => '3811',
        27 => '4044',
        28 => '499907',
        29 => '3311',
        30 => '2072',
        31 => '5831',
        32 => '5831',
        33 => '1218',
        37 => '4027',
    ];

    /**
     * Stable slug map for categories whose numeric id is not a safe key
     * (containers were added after the original id map). 5831 is the leaf
     * "Business & Industrial > Industrial Storage > Shipping Containers".
     *
     * @var array<string, string>
     */
    private const GOOGLE_CATEGORY_BY_SLUG = [
        'contenedore-modificado' => '5831',
        'contenedore-sanitario' => '5831',
    ];

    /**
     * "Available immediately" wording copied from the supplier. Stock is not
     * guaranteed for every item, so it is never shown as a promise.
     */
    private const AVAILABILITY_CLAIM = '(?:disponibile immediatamente|disponible de inmediato|sofort verfügbar|disponível de imediato)';

    /** Regex alternation of the supplier store whose links and logos are removed. */
    private const SUPPLIER_STORE_HOSTS = '(?:intermaquinas\.es)';

    /**
     * Manufacturer names that appear as a whole word in scraped titles.
     * Used only when the product has no Marca attribute. The store name is
     * never submitted as the brand.
     *
     * @var list<string>
     */
    private const KNOWN_BRANDS = [
        'Intex',
        'Bestway',
        'Honda',
        'Hyundai',
        'Yamaha',
        'Lifan',
        'Deleks',
        'Lombardini',
        'Zeppelin',
        'Wenovus',
        'Generac',
        'Pramac',
        'Kohler',
        'Kipor',
    ];

    /**
     * @param  Collection<int, Product>  $products
     * @return list<array<string, mixed>>
     */
    public function items(Collection $products, string $locale): array
    {
        $items = [];
        $seen = [];

        foreach ($products->sortBy('id') as $product) {
            $item = $this->item($product, $locale);

            if ($item === null) {
                continue;
            }

            if (isset($seen[$item['dedupe_key']])) {
                continue;
            }

            $seen[$item['dedupe_key']] = true;
            unset($item['dedupe_key']);
            $items[] = $item;
        }

        return $items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function item(Product $product, string $locale): ?array
    {
        $name = $product->getTranslation('name', $locale, false);
        $description = $product->getTranslation('description', $locale, false);
        $short = $product->getTranslation('short_description', $locale, false);

        if (! filled($name) || (! filled($description) && ! filled($short))) {
            return null;
        }

        if (self::requiresShippingQuote($product)) {
            return null;
        }

        $images = collect($product->images ?? [])
            ->pluck('path')
            ->filter(fn ($path) => filled($path))
            ->values();

        if ($images->isEmpty()) {
            return null;
        }

        $title = $this->landingTitle($product, $locale);
        $body = $this->description(filled($description) ? (string) $description : (string) $short);

        if ($body === '') {
            $body = $title;
        }

        $current = $product->price;
        $currency = $product->prices['currency_code'] ?? 'EUR';
        $gtin = $this->gtin(strip_tags((string) $description.' '.(string) $short));
        $brand = $this->brand($product, $locale);
        $mpn = $this->mpn($product);
        $slug = $product->urlSlug($locale);
        $categoryName = $product->category?->getTranslation('name', $locale, false);
        $hasBrandAndMpn = $brand !== null && $mpn !== null;

        return [
            'id' => (string) $product->id,
            'dedupe_key' => mb_strtolower($title).'|'.$product->sku.'|'.number_format($current, 2, '.', ''),
            'title' => $title,
            'description' => $body,
            'link' => route('product', [
                'locale' => $locale,
                LocalizedSegments::paramName('product') => LocalizedSegments::segment('product', $locale),
                'slug' => $slug,
            ]),
            'image_link' => asset(self::feedImagePath((string) $images->first())),
            'additional_image_links' => $images->slice(1, 10)
                ->map(fn ($path) => asset(self::feedImagePath((string) $path)))
                ->all(),
            'availability' => 'in_stock',
            'condition' => self::isUsed($product) ? 'used' : 'new',
            'price' => number_format($current, 2, '.', '').' '.$currency,
            'price_amount' => $current,
            'sale_price' => null,
            'brand' => $brand,
            'mpn' => $mpn,
            'gtin' => $gtin,
            'identifier_exists' => ($gtin === null && ! $hasBrandAndMpn) ? 'no' : null,
            'product_type' => filled($categoryName) ? $categoryName : null,
            'google_product_category' => $this->googleProductCategory($product),
            'unit_pricing_measure' => $this->unitPricingMeasure($product),
        ];
    }

    /**
     * Floor area stated in the Spanish title ("– 7,68 m²", "y 9.48 m2"),
     * formatted for unit_pricing_measure, for area-priced categories only.
     */
    public function unitPricingMeasure(Product $product): ?string
    {
        $slug = $product->category?->getTranslation('slug', 'es', false);

        if (! is_string($slug) || ! in_array($slug, self::AREA_PRICED_CATEGORY_SLUGS, true)) {
            return null;
        }

        $title = (string) $product->getTranslation('name', 'es', false);

        if (! preg_match('/(\d+(?:[.,]\d+)?)\s*m(?:²|2)(?!\p{L})/u', $title, $match)) {
            return null;
        }

        $area = (float) str_replace(',', '.', $match[1]);

        return $area > 0 ? rtrim(rtrim(number_format($area, 2, '.', ''), '0'), '.').'sqm' : null;
    }

    /**
     * Point route() and asset() at the public shop origin for this request.
     * Feed and sitemap links must be the URLs Google can crawl.
     */
    public static function usePublicUrl(): void
    {
        $url = rtrim((string) config('services.merchant.public_url'), '/');

        if ($url === '') {
            return;
        }

        URL::forceRootUrl($url);

        $scheme = parse_url($url, PHP_URL_SCHEME);

        if (is_string($scheme) && $scheme !== '') {
            URL::forceScheme($scheme);
        }
    }

    /**
     * Title shown on the landing page and submitted in the feed. Two
     * different products that share a name get the SKU appended, so
     * Merchant Center does not treat them as the same item and the page
     * still matches the feed.
     */
    public function landingTitle(Product $product, string $locale): string
    {
        $raw = (string) $product->getTranslation('name', $locale, false);
        $title = $this->title($raw);

        $shared = Product::query()
            ->listedInLocale($locale)
            ->whereKeyNot($product->id)
            ->where("name->{$locale}", $raw)
            ->exists();

        if (! $shared) {
            return $title;
        }

        $suffix = filled($product->sku) ? (string) $product->sku : (string) $product->id;

        return Str::limit(trim($title.' '.$suffix), 150, '');
    }

    /**
     * Manufacturer brand. The shop name is not a brand: Google disapproves
     * a store name submitted for a product the store did not manufacture.
     */
    public function brand(Product $product, ?string $locale = null): ?string
    {
        $fromAttribute = $this->attributeTerm($product, ['Marca', 'Brand']);

        if ($fromAttribute !== null) {
            return $this->presentBrand($fromAttribute);
        }

        $locale = $locale ?: app()->getLocale();
        $title = (string) $product->getTranslation('name', $locale, false);
        $found = null;
        $position = PHP_INT_MAX;

        foreach (self::KNOWN_BRANDS as $brand) {
            $offset = mb_stripos($title, $brand);

            if ($offset === false || $offset >= $position) {
                continue;
            }

            $before = $offset === 0 ? '' : mb_substr($title, $offset - 1, 1);
            $after = mb_substr($title, $offset + mb_strlen($brand), 1);
            $touchesWord = ($before !== '' && preg_match('/\p{L}/u', $before) === 1)
                || ($after !== '' && preg_match('/\p{L}/u', $after) === 1);

            if ($touchesWord) {
                continue;
            }

            $found = $brand;
            $position = $offset;
        }

        return $found;
    }

    /**
     * Manufacturer part number, only when the catalog stored one.
     * The shop SKU is not an MPN.
     */
    public function mpn(Product $product): ?string
    {
        $mpn = $this->attributeTerm($product, ['MPN']);

        if ($mpn === null) {
            return null;
        }

        return Str::limit($mpn, 70, '');
    }

    public function googleProductCategory(Product $product): ?string
    {
        $slug = $product->category?->getTranslation('slug', 'es', false);

        if (is_string($slug) && isset(self::GOOGLE_CATEGORY_BY_SLUG[$slug])) {
            return self::GOOGLE_CATEGORY_BY_SLUG[$slug];
        }

        return self::GOOGLE_CATEGORY_BY_ID[$product->category_id] ?? null;
    }

    /**
     * @param  list<string>  $names
     */
    private function attributeTerm(Product $product, array $names): ?string
    {
        $attribute = collect($product->attributes ?? [])
            ->first(fn ($row) => is_array($row) && in_array($row['name'] ?? null, $names, true));

        if (! is_array($attribute)) {
            return null;
        }

        $term = collect($attribute['terms'] ?? [])
            ->pluck('name')
            ->first(fn ($name) => is_string($name) && filled(trim($name)));

        if (! is_string($term)) {
            return null;
        }

        $term = trim($term);
        $blocked = ['n/a', 'na', 'generic', 'no brand', 'sin marca', 'senza marca', 'crs srl', 'tec container srl', 'tec container'];

        if (in_array(mb_strtolower($term, 'UTF-8'), $blocked, true)) {
            return null;
        }

        return $term;
    }

    private function presentBrand(string $brand): string
    {
        $letters = preg_replace('/[^\p{L}]+/u', '', $brand) ?? '';

        if ($letters !== '' && mb_strtoupper($letters, 'UTF-8') === $letters) {
            $brand = mb_convert_case(mb_strtolower($brand, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }

        return Str::limit($brand, 70, '');
    }

    public function title(string $title): string
    {
        $title = $this->plain($title);
        $title = trim(preg_replace('/'.self::AVAILABILITY_CLAIM.'/iu', ' ', $title) ?? $title);
        $title = preg_replace('/\s{2,}/u', ' ', $title) ?? $title;
        $letters = preg_replace('/[^\p{L}]+/u', '', $title) ?? '';

        if ($letters !== '' && mb_strlen($letters) > 8 && mb_strtoupper($letters, 'UTF-8') === $letters) {
            $title = mb_convert_case(mb_strtolower($title, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }

        return Str::limit($title, 150, '');
    }

    public function description(string $html): string
    {
        $plain = $this->plain($this->cleanStoredDescription($html));

        if ($plain === '') {
            return '';
        }

        $sentences = preg_split('/(?<=[\.\!\?])\s+/u', $plain) ?: [];
        $kept = [];

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);

            if ($sentence === '' || $this->isMisleadingShippingClaim($sentence)) {
                continue;
            }

            $kept[] = $sentence;
        }

        return Str::limit(trim(implode(' ', $kept)), 5000, '');
    }

    /**
     * Remove supplier copy that does not describe this shop: free shipping
     * or 3–15 day delivery in Spain, "buy in Spanish territory" sections,
     * limited-time promotions, immediate-availability claims, links and
     * logos pointing to the supplier's store, and raw catalog data dumps.
     */
    public function cleanStoredDescription(string $html): string
    {
        $html = preg_replace('#<p>[^<]*»attr»[^<]*</p>#u', '', $html) ?? $html;
        $html = preg_replace(
            '#<h[1-6][^>]*>[^<]*(?:territorio spagnolo|territorio español|território espanhol|spanischen Hoheitsgebiet)[^<]*</h[1-6]>.*?</ul>#isu',
            '',
            $html
        ) ?? $html;
        $html = preg_replace('#<img[^>]+src="https?://(?:www\.)?'.self::SUPPLIER_STORE_HOSTS.'[^"]*"[^>]*>#iu', '', $html) ?? $html;
        $html = preg_replace('#<a[^>]+href="https?://(?:www\.)?'.self::SUPPLIER_STORE_HOSTS.'[^"]*"[^>]*>(.*?)</a>#isu', '$1', $html) ?? $html;
        $html = preg_replace('#<p>r\s*</p>#u', '', $html) ?? $html;
        $html = preg_replace('#<p>r\s*(</ul>)#u', '$1', $html) ?? $html;
        $html = preg_replace('#(<ul[^>]*>)r\s*</p>#u', '$1', $html) ?? $html;
        $html = preg_replace(
            '/\s*(?:Consegna in tutta la Spagna|Entrega en toda España|Lieferung in ganz Spanien|Entrega em toda a Espanha)\.?/u',
            '',
            $html
        ) ?? $html;
        $html = preg_replace(
            '/\s*\((?:solo durante questa promozione|solo durante esta promoción|nur während dieser Aktion|apenas durante esta promoção)\)/u',
            '',
            $html
        ) ?? $html;
        $html = preg_replace('#<p>\s*'.self::AVAILABILITY_CLAIM.'\s*(?:<br\s*/?>)?#iu', '<p>', $html) ?? $html;

        $paragraphs = [
            '<p><em>Envío gratis en España (Península). Entrega de 3 a 15 días.</em></p>',
            '<p><em>Spedizione gratuita in Spagna (Penisola). Consegna da 3 a 15 giorni.</em></p>',
            '<p><em>Kostenloser Versand in Spanien (Festland). Lieferung in 3 bis 15 Tagen.</em></p>',
            '<p><em>Envio grátis em Espanha (Península). Entrega de 3 a 15 dias.</em></p>',
            '<p><em>Envio gratuito em Espanha (Península). Entrega de 3 a 15 dias.</em></p>',
            '<p>Haga su pedido antes de que finalice esta promoción y disfrute de envío e instalación gratuitos en toda España para su minicasa Vagabundo de diseño personalizado.</p>',
            '<p>Effettuate il vostro ordine prima che termini questa promozione e godetevi la spedizione e l\'installazione gratuite in tutta la Spagna per la vostra minicasa Vagabundo dal design personalizzato.</p>',
            '<p>Bestellen Sie vor Ablauf dieser Aktion und genießen Sie kostenlosen Versand und kostenlose Installation in ganz Spanien für Ihr individuell gestaltetes Vagabundo-Minihaus.</p>',
            '<p>Faça a sua encomenda antes de terminar esta promoção e desfrute de envio e instalação gratuitos em toda a Espanha para a sua minicasa Vagabundo de design personalizado.</p>',
        ];

        return str_replace($paragraphs, '', $html);
    }

    public function gtin(string $text): ?string
    {
        if (! preg_match_all('/(?:EAN|GTIN|UPC)(?:\s*[-:]?\s*1[234])?[\s:]*(\d{8,14})/iu', $text, $matches)) {
            return null;
        }

        foreach ($matches[1] as $candidate) {
            if ($this->isValidGtin($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    public function isValidGtin(string $digits): bool
    {
        if (! preg_match('/^\d{8}$|^\d{12}$|^\d{13}$|^\d{14}$/', $digits)) {
            return false;
        }

        $body = substr($digits, 0, -1);
        $sum = 0;

        foreach (str_split(strrev($body)) as $index => $digit) {
            $sum += (int) $digit * ($index % 2 === 0 ? 3 : 1);
        }

        $check = (10 - ($sum % 10)) % 10;

        return $check === (int) substr($digits, -1);
    }

    private function isMisleadingShippingClaim(string $sentence): bool
    {
        $value = mb_strtolower($sentence, 'UTF-8');

        if (preg_match('/3\s*a\s*15\s*d[ií]as|de\s*3\s*a\s*15\s*dias|da\s*3\s*a\s*15\s*giorni|3\s*bis\s*15\s*tagen/u', $value) === 1) {
            return true;
        }

        $free = preg_match('/gratis|gratuita|gratuito|gratuitos|gratuite|grátis|kostenlos/u', $value) === 1;
        $shipping = preg_match('/env[ií]o|envio|spedizione|versand|instal/u', $value) === 1;
        $spain = preg_match('/espa[nñ]a|spagna|spanien|espanha|pen[ií]nsula|penisola|festland/u', $value) === 1;

        return $free && $shipping && $spain;
    }

    private function plain(string $value): string
    {
        $withSpaces = preg_replace('/<[^>]+>/', ' ', $value) ?? $value;
        $plain = html_entity_decode($withSpaces, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = str_replace("\xc2\xa0", ' ', $plain);
        $plain = preg_replace('/\s+/u', ' ', $plain) ?? $plain;

        return trim($plain);
    }
}
