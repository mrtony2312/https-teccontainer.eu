<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class ShopController extends Controller
{
    /**
     * Catégories à afficher sur la page d'accueil, dans l'ordre exact de la
     * section "Nuestras categorías" du site de référence (box-modulares.es).
     *
     * On utilise les SLUGS comme clés (identiques dans toutes les langues),
     * ce qui garantit que la bonne image est toujours associée à la bonne catégorie,
     * peu importe la langue active (es, it, de, pt, en, fr).
     *
     * Les icônes sont des copies locales des images du site de référence.
     */
    private const HOME_CATEGORY_ICONS = [
        'tractores-cortac-sped' => 'assets/images/categories/autorportes-150x150.png',
        'piscinas-desmontables' => 'assets/images/categories/piscina-150x150.png',
        'pergolas-carpas-y-cenadores' => 'assets/images/categories/pergola-150x150.png',
        'generadores-el-ctricos' => 'assets/images/categories/groupo-150x150.png',
        'casetas-de-jard-n' => 'assets/images/categories/caseta-150x150.png',
        'astilladoras-de-le-a' => 'assets/images/categories/Astilladoras-de-Lena-150x150.png',
    ];

    public function home(string $locale, Request $request): View
    {
        // On récupère TOUTES les catégories, indexées par leur slug espagnol (référence)
        $categoriesBySlug = Category::query()
            ->where('is_visible', true)
            ->get()
            ->keyBy(fn (Category $category) => $category->translatedValue('slug', 'es'));

        // On construit la collection DANS L'ORDRE EXACT de HOME_CATEGORY_ICONS
        // pour éviter tout décalage entre l'image et le nom de la catégorie
        $heroCategories = collect();

        foreach (self::HOME_CATEGORY_ICONS as $slug => $iconPath) {
            if (! $categoriesBySlug->has($slug)) {
                continue;
            }

            $category = $categoriesBySlug->get($slug);

            if (! $category->products()->listedInLocale($locale)->exists()) {
                continue;
            }

            if ($iconPath === null) {
                $firstProductImage = $category->products()->orderBy('id')->first()?->coverImage;
                $iconPath = $firstProductImage ? ltrim($firstProductImage, '/') : null;
            }

            if ($iconPath === null) {
                continue;
            }

            $heroCategories->push([
                'category' => $category,
                'icon' => $iconPath,
            ]);
        }

        // Matches the reference site's "Nuestros productos destacados" widget:
        // its underlying query is orderby=rand (verified live — bypassing its
        // page cache gives a different sequence each time), but server-side
        // caching makes it look stable to an ordinary visitor refreshing the
        // page. We reproduce the visible behavior (a fixed, cross-category
        // shuffle that doesn't change on refresh) rather than the literal
        // mechanism: featured_position holds a one-time random shuffle
        // (see catalog:shuffle-featured) instead of re-randomizing per request.
        $featuredProducts = Product::query()
            ->with('category')
            ->listedInLocale($locale)
            ->whereHas('category', fn ($query) => $query->where('is_visible', true))
            ->orderByRaw('featured_position IS NULL')
            ->orderBy('featured_position')
            ->orderBy('id')
            ->paginate(24, ['*'], 'product-page')
            ->withQueryString();

        return view('pages.home', compact('heroCategories', 'featuredProducts'));
    }

    public function shopIndex(string $locale, string $indexSegment, Request $request): View
    {
        return $this->renderCatalog($request, null);
    }

    public function shop(string $locale, string $productSegment, string $slug): View
    {
        $product = Product::query()
            ->where(function (Builder $query) use ($slug) {
                foreach (SetLocale::SUPPORTED_LOCALES as $locale) {
                    $query->orWhere("slug->{$locale}", $slug);
                }
            })
            ->firstOrFail();
        $product->load('category');

        abort_unless($product->hasLocaleCopy($locale), 404);
        abort_unless($product->category?->is_visible, 404);

        $relatedProducts = Product::query()
            ->listedInLocale($locale)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        $previousProduct = Product::query()
            ->listedInLocale($locale)
            ->whereHas('category', fn ($query) => $query->where('is_visible', true))
            ->where('id', '<', $product->id)
            ->orderByDesc('id')
            ->first();
        $nextProduct = Product::query()
            ->listedInLocale($locale)
            ->whereHas('category', fn ($query) => $query->where('is_visible', true))
            ->where('id', '>', $product->id)
            ->orderBy('id')
            ->first();

        return view('pages.product', compact('product', 'relatedProducts', 'previousProduct', 'nextProduct'));
    }

    public function category(string $locale, string $categorySegment, string $slug, Request $request): View
    {
        $category = Category::query()
            ->where(function (Builder $query) use ($slug) {
                foreach (SetLocale::SUPPORTED_LOCALES as $locale) {
                    $query->orWhere("slug->{$locale}", $slug);
                }
            })
            ->where('is_visible', true)
            ->with('children')
            ->firstOrFail();

        abort_unless($category->hasLocaleCopy($locale), 404);

        $categoryIds = [$category->id, ...$category->children->pluck('id')];
        abort_unless(
            Product::query()->listedInLocale($locale)->whereIn('category_id', $categoryIds)->exists(),
            404,
        );

        return $this->renderCatalog($request, $category);
    }

    public function search(string $locale, string $searchSegment, Request $request): View
    {
        $term = trim((string) $request->query('q', ''));

        $query = Product::query()
            ->with('category')
            ->listedInLocale(app()->getLocale())
            ->whereHas('category', fn ($query) => $query->where('is_visible', true))
            ->when($term !== '', fn ($query) => $query->where('name->'.$this->activeLocale(), 'like', '%'.$term.'%'))
            ->orderByRaw($this->nameOrderExpression().' asc')
            ->orderBy('id');

        $this->applyPriceFilter($query, $request);

        $products = $query->paginate(24)->withQueryString();

        $categories = $this->visibleCategories();

        $priceFilters = $this->buildPriceFilters($request);

        return view('pages.shop', [
            'category' => null,
            'products' => $products,
            'categories' => $categories,
            'searchTerm' => $term,
            'priceFilters' => $priceFilters['filters'],
            'allPricesUrl' => $priceFilters['allUrl'],
            'allPricesActive' => $priceFilters['allActive'],
            'preservedFilterQuery' => $this->preservedFilterQuery($request),
            'pageTitle' => $term !== '' ? __('Resultados para «:term»', ['term' => $term]) : __('Buscar productos'),
        ]);
    }

    /**
     * Price brackets for the sidebar filter, in whole euros. A null max
     * means "no upper limit" (used for the last bracket).
     *
     * @var array<int, array{min: int, max: ?int}>
     */
    private const PRICE_BRACKETS = [
        ['min' => 0, 'max' => 3000],
        ['min' => 3000, 'max' => 6000],
        ['min' => 6000, 'max' => 9000],
        ['min' => 9000, 'max' => null],
    ];

    /**
     * The current price/sort/display filters as a query string, so that
     * switching category from the sidebar doesn't silently drop them —
     * picking a category and a price range should combine, not replace
     * each other.
     */
    private function preservedFilterQuery(Request $request): string
    {
        return http_build_query(array_filter([
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'orderby' => $request->query('orderby'),
            'per_page' => $request->query('per_page'),
        ], fn ($value) => $value !== null && $value !== ''));
    }

    /**
     * SQL fragment that sorts products by their name in the active locale
     * (falling back to Spanish when that translation is empty, matching
     * Category/Product::translatedValue()'s own fallback), so the listed
     * order follows whichever language the visitor is browsing in instead
     * of always following the Spanish alphabetical order.
     *
     * Wrapped in UNACCENT_LOWER (registered in AppServiceProvider) rather
     * than plain LOWER(): SQLite's LOWER() only folds ASCII A-Z, so an
     * ALL-CAPS product name like "CASA MÓVIL..." wouldn't sort next to
     * "Casa móvil..." — the accented capital Ó is left untouched.
     *
     * The locale is re-validated against the same whitelist SetLocale uses
     * before being interpolated into raw SQL, even though app()->getLocale()
     * is already set from a value SetLocale validated.
     */
    private function nameOrderExpression(): string
    {
        $locale = app()->getLocale();

        if (! in_array($locale, SetLocale::SUPPORTED_LOCALES, true)) {
            $locale = 'es';
        }

        return "UNACCENT_LOWER(COALESCE(NULLIF(json_extract(name, '$.{$locale}'), ''), json_extract(name, '$.es')))";
    }

    private function activeLocale(): string
    {
        $locale = app()->getLocale();

        return in_array($locale, SetLocale::SUPPORTED_LOCALES, true) ? $locale : SetLocale::DEFAULT_LOCALE;
    }

    /**
     * @return Collection<int, Category>
     */
    private function visibleCategories(): Collection
    {
        return Category::query()
            ->where('is_visible', true)
            ->withCount(['products as products_count' => fn (Builder $query) => $query->listedInLocale($this->activeLocale())])
            ->orderBy('name->es')
            ->get()
            ->filter(fn (Category $category) => $category->products_count > 0 && $category->hasLocaleCopy($this->activeLocale()))
            ->values();
    }

    /**
     * Scope a product query to the min_price/max_price query string, if present.
     */
    private function applyPriceFilter(Builder $query, Request $request): void
    {
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');

        if (is_numeric($minPrice)) {
            $query->whereRaw("CAST(json_extract(prices, '$.price') AS INTEGER) >= ?", [((int) $minPrice) * 100]);
        }

        if (is_numeric($maxPrice)) {
            $query->whereRaw("CAST(json_extract(prices, '$.price') AS INTEGER) <= ?", [((int) $maxPrice) * 100]);
        }
    }

    /**
     * Build the sidebar price-filter links (brackets + the "Todo" reset link)
     * for the current request, preserving every other active query param.
     *
     * @return array{filters: Collection, allUrl: string, allActive: bool}
     */
    private function buildPriceFilters(Request $request): array
    {
        $filters = collect(self::PRICE_BRACKETS)->map(function (array $bracket) use ($request) {
            $label = $bracket['max'] === null
                ? '€'.number_format($bracket['min'], 2, ',', '.').' +'
                : '€'.number_format($bracket['min'], 2, ',', '.').' - €'.number_format($bracket['max'], 2, ',', '.');

            $isActive = (string) $request->query('min_price') === (string) $bracket['min']
                && (string) $request->query('max_price') === (string) ($bracket['max'] ?? '');

            return [
                'label' => $label,
                'url' => $request->fullUrlWithQuery([
                    'min_price' => $bracket['min'],
                    'max_price' => $bracket['max'],
                    'page' => null,
                ]),
                'active' => $isActive,
            ];
        });

        return [
            'filters' => $filters,
            'allUrl' => $request->fullUrlWithQuery(['min_price' => null, 'max_price' => null, 'page' => null]),
            'allActive' => ! is_numeric($request->query('min_price')) && ! is_numeric($request->query('max_price')),
        ];
    }

    private function renderCatalog(Request $request, ?Category $category): View
    {
        $query = Product::query()->with('category')->listedInLocale($this->activeLocale());

        if ($category) {
            // A parent category's archive page aggregates its children's
            // products too (matching the reference site, e.g. "Nuestros
            // remolques" shows every trailer sub-category's products).
            $categoryIds = [$category->id, ...$category->children->pluck('id')];
            $query->whereIn('category_id', $categoryIds);
        } else {
            $query->whereHas('category', fn ($query) => $query->where('is_visible', true));
        }

        $this->applyPriceFilter($query, $request);

        match ($request->query('orderby')) {
            'price' => $query->orderByRaw("CAST(json_extract(prices, '$.price') AS INTEGER) asc"),
            'price-desc' => $query->orderByRaw("CAST(json_extract(prices, '$.price') AS INTEGER) desc"),
            'date' => $query->latest(),
            // SQLite's default collation is case-sensitive (ASCII uppercase
            // sorts before lowercase), which would put e.g. "Piscina
            // desmontable Ovalada..." before "Piscina desmontable de
            // acero..." — wrap in LOWER() to match the reference site's
            // case-insensitive alphabetical order.
            default => $query->orderByRaw($this->nameOrderExpression().' asc'),
        };

        // Several products share the exact same name; without a secondary
        // key, ties have no stable order and can shuffle between requests.
        $query->orderBy('id');

        $perPage = (int) $request->query('per_page', 24);
        $perPage = in_array($perPage, [9, 12, 18, 24], true) ? $perPage : 24;

        $products = $query->paginate($perPage)->withQueryString();

        $categories = $this->visibleCategories();

        $priceFilters = $this->buildPriceFilters($request);

        return view('pages.shop', [
            'category' => $category,
            'products' => $products,
            'categories' => $categories,
            'searchTerm' => null,
            'priceFilters' => $priceFilters['filters'],
            'allPricesUrl' => $priceFilters['allUrl'],
            'allPricesActive' => $priceFilters['allActive'],
            'preservedFilterQuery' => $this->preservedFilterQuery($request),
            'pageTitle' => $category?->translatedValue('name') ?? 'Tienda',
        ]);
    }

    public function myAccount(string $locale, string $myAccountSegment): View
    {
        if (Auth::check()) {
            $orders = Auth::user()->orders()->with('items')->get();

            return view('pages.account', compact('orders'));
        }

        return view('pages.my-account');
    }

    public function lostPassword(string $locale, string $myAccountSegment, string $lostPasswordSegment): View
    {
        return view('pages.lost-password');
    }

    public function sendLostPassword(string $locale, string $myAccountSegment, string $lostPasswordSegment, Request $request): RedirectResponse
    {
        $request->validate(['user_login' => ['required', 'string']]);

        $email = $request->string('user_login')->toString();

        Password::sendResetLink(['email' => $email]);

        return back()->with('status', 'Si ese correo existe en nuestro sistema, recibirás un enlace para restablecer tu contraseña.');
    }

    public function carrito(string $locale, string $cartSegment): View
    {
        $featuredProducts = $this->featuredProductSelection($locale);

        return view('pages.carrito', compact('featuredProducts'));
    }

    public function checkout(string $locale, string $checkoutSegment): View
    {
        $featuredProducts = $this->featuredProductSelection($locale);

        return view('pages.checkout', compact('featuredProducts'));
    }

    private function featuredProductSelection(string $locale, int $limit = 12): Collection
    {
        return Product::query()
            ->with('category')
            ->listedInLocale($locale)
            ->whereHas('category', fn (Builder $query) => $query->where('is_visible', true))
            ->orderByRaw('featured_position IS NULL')
            ->orderBy('featured_position')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    public function orderConfirmation(string $locale, string $checkoutSegment, string $orderConfirmationSegment, string $orderNumber): View
    {
        $order = Order::query()->where('order_number', $orderNumber)->with('items')->firstOrFail();

        return view('pages.order-confirmation', compact('order'));
    }

    public function contact(string $locale, string $contactSegment): View
    {
        return view('pages.contact');
    }

    public function about(string $locale, string $aboutSegment): View
    {
        return view('pages.about');
    }

    public function shippingPolicy(string $locale, string $shippingPolicySegment): View
    {
        return view('pages.shipping-policy');
    }

    public function returnPolicy(string $locale, string $returnPolicySegment): View
    {
        return view('pages.return-policy');
    }

    public function paymentPolicy(string $locale, string $paymentPolicySegment): View
    {
        return view('pages.payment-policy');
    }

    // --- Legal Information ---
    public function legalNotice(string $locale, string $legalNoticeSegment): View
    {
        return view('pages.legal-notice');
    }

    public function termsOfUse(string $locale, string $termsOfUseSegment): View
    {
        return view('pages.terms-of-use');
    }

    public function termsOfSale(string $locale, string $termsOfSaleSegment): View
    {
        return view('pages.terms-of-sale');
    }

    public function privacyPolicy(string $locale, string $privacyPolicySegment): View
    {
        return view('pages.privacy-policy');
    }

    public function cookiePolicy(string $locale, string $cookiePolicySegment): View
    {
        return view('pages.cookie-policy');
    }
}
