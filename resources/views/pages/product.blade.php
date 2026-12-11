@extends('layouts.app')

@php
    $merchantFeed = app(\App\Support\GoogleShoppingFeed::class);
    $landingLocale = app()->getLocale();
    $landingTitle = $merchantFeed->landingTitle($product, $landingLocale);
    $landingBrand = $merchantFeed->brand($product, $landingLocale);
    $landingMpn = $merchantFeed->mpn($product);
    $landingDescription = $merchantFeed->description((string) (
        $product->getTranslation('description', $landingLocale, false)
        ?: $product->getTranslation('short_description', $landingLocale, false)
        ?: $landingTitle
    ));
    $landingHtml = $merchantFeed->cleanStoredDescription((string) (
        $product->getTranslation('description', $landingLocale, false)
        ?: $product->getTranslation('short_description', $landingLocale, false)
    ));
    $returnPolicies = collect(['IT', 'DE', 'ES'])->map(fn (string $country) => [
        '@type' => 'MerchantReturnPolicy',
        'applicableCountry' => $country,
        'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
        'merchantReturnDays' => 14,
        'returnMethod' => 'https://schema.org/ReturnByMail',
        'returnFees' => 'https://schema.org/ReturnFeesCustomerResponsibility',
    ])->all();
    $gallery = $product->gallery;
    $cover = $product->cover_image ? asset($product->cover_image) : '';
    $requiresShippingQuote = \App\Support\GoogleShoppingFeed::requiresShippingQuote($product);
    $isUsed = \App\Support\GoogleShoppingFeed::isUsed($product);
    $formatPrice = fn (float $amount): string => number_format($amount, 2, ',', '.').' €';
    $cartData = [
        'data-product_id' => $product->source_id,
        'data-product_sku' => $product->sku,
        'data-product_name' => $landingTitle,
        'data-product_price' => $product->price,
        'data-product_image' => $cover,
        'data-product_slug' => route('product', $product->urlSlug()),
        'data-shipping_quote' => $requiresShippingQuote ? '1' : '0',
    ];
@endphp

@section('title', $landingTitle.' | '.config('app.name'))
@section('meta_description', $landingDescription)
@section('body_class', 'single-product single product page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('omniva/assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/icon/icomoon/style.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/bootstrap.min.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/swiper-bundle.min.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/styles.scoped.css') }}">
    <style>
        .omniva-pdp {
            background: #fff;
            padding-bottom: 48px;
        }
        .omniva-pdp .product-infor-name {
            font-size: inherit;
        }
        .omniva-pdp .tf-product-media-main .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            aspect-ratio: 1 / 1.15;
        }
        @media (min-width: 768px) {
            .omniva-pdp .product-thumbs-slider.style-row {
                display: flex;
                flex-direction: row;
                gap: 12px;
                align-items: stretch;
            }
            .omniva-pdp .product-thumbs-slider.style-row.row_left .flat-wrap-media-product {
                order: 1;
                width: calc(100% - 96px);
            }
            .omniva-pdp .product-thumbs-slider.style-row .tf-product-media-thumbs {
                width: 84px;
                height: 520px;
                max-height: 520px;
            }
        }
    </style>
@endpush

@push('scripts')
    @php
        $jsonLdImages = $gallery->map(fn ($image) => asset($image->path))->values();
        $offerSlug = $product->urlSlug($landingLocale);
    @endphp
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $landingTitle,
            'description' => $landingDescription,
            'sku' => $product->sku,
            'image' => $jsonLdImages,
            ...($landingBrand ? ['brand' => [
                '@type' => 'Brand',
                'name' => $landingBrand,
            ]] : []),
            ...($landingMpn ? ['mpn' => $landingMpn] : []),
            'seller' => [
                '@type' => 'Organization',
                'name' => 'Tec Container Srl',
                'email' => 'contatto@teccontainer.eu',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Via Fieschi 1/7',
                    'postalCode' => '16121',
                    'addressLocality' => 'Genova',
                    'addressRegion' => 'GE',
                    'addressCountry' => 'IT',
                ],
            ],
            ...($product->price > 0 ? ['offers' => [
                '@type' => 'Offer',
                'url' => route('product', $offerSlug),
                'priceCurrency' => $product->prices['currency_code'] ?? 'EUR',
                'price' => number_format($product->price, 2, '.', ''),
                'priceValidUntil' => now()->addMonths(3)->toDateString(),
                'availability' => $product->is_in_stock
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => $isUsed ? 'https://schema.org/UsedCondition' : 'https://schema.org/NewCondition',
                'hasMerchantReturnPolicy' => $returnPolicies,
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'Tec Container Srl',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Via Fieschi 1/7',
                        'postalCode' => '16121',
                        'addressLocality' => 'Genova',
                        'addressRegion' => 'GE',
                        'addressCountry' => 'IT',
                    ],
                ],
                ...($requiresShippingQuote ? [] : ['shippingDetails' => collect(\App\Support\GoogleShoppingFeed::SHIPPING_COUNTRIES)->map(fn (string $country) => [
                    '@type' => 'OfferShippingDetails',
                    'shippingRate' => [
                        '@type' => 'MonetaryAmount',
                        'value' => number_format(\App\Support\GoogleShoppingFeed::amountForCountry($country, (float) $product->price), 2, '.', ''),
                        'currency' => $product->prices['currency_code'] ?? 'EUR',
                    ],
                    'shippingDestination' => [
                        '@type' => 'DefinedRegion',
                        'addressCountry' => $country,
                    ],
                    'deliveryTime' => [
                        '@type' => 'ShippingDeliveryTime',
                        'handlingTime' => [
                            '@type' => 'QuantitativeValue',
                            'minValue' => \App\Support\GoogleShoppingFeed::deliveryDays($country)['handling'][0],
                            'maxValue' => \App\Support\GoogleShoppingFeed::deliveryDays($country)['handling'][1],
                            'unitCode' => 'DAY',
                        ],
                        'transitTime' => [
                            '@type' => 'QuantitativeValue',
                            'minValue' => \App\Support\GoogleShoppingFeed::deliveryDays($country)['transit'][0],
                            'maxValue' => \App\Support\GoogleShoppingFeed::deliveryDays($country)['transit'][1],
                            'unitCode' => 'DAY',
                        ],
                    ],
                ])->values()->all()]),
            ]] : []),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
    </script>
    <script src="{{ asset('omniva/swiper-bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.querySelector('.omniva-pdp');
            if (!root || typeof Swiper === 'undefined') {
                return;
            }

            var mainEl = root.querySelector('.tf-product-media-main');
            var thumbsEl = root.querySelector('.tf-product-media-thumbs');
            var thumbs = null;
            if (thumbsEl && thumbsEl.querySelectorAll('.swiper-slide').length > 1) {
                thumbs = new Swiper(thumbsEl, {
                    direction: window.matchMedia('(min-width: 768px)').matches ? 'vertical' : 'horizontal',
                    spaceBetween: 10,
                    slidesPerView: 5,
                    watchSlidesProgress: true,
                });
            }
            if (mainEl) {
                new Swiper(mainEl, {
                    spaceBetween: 0,
                    thumbs: thumbs ? { swiper: thumbs } : undefined,
                });
            }

            var related = root.querySelector('.omniva-related');
            if (related && related.querySelectorAll('.swiper-slide').length) {
                new Swiper(related, {
                    spaceBetween: 16,
                    slidesPerView: 2,
                    breakpoints: {
                        768: { slidesPerView: 3 },
                        1100: { slidesPerView: 4 },
                    },
                });
            }

            root.querySelectorAll('.accordion-action').forEach(function (action) {
                action.addEventListener('click', function () {
                    var panel = document.querySelector(action.getAttribute('data-target'));
                    if (!panel) {
                        return;
                    }
                    var open = panel.classList.toggle('show');
                    action.classList.toggle('collapsed', !open);
                    action.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            });
        });
    </script>
@endpush

@section('content')
    <div class="omniva-pdp">
        <div class="tf-page-title single">
            <div class="container">
                <div class="content">
                    <ul class="breadcrumb text-extra-small fw-medium">
                        <li>
                            <a href="{{ route('home') }}" class="link-black link-underline">{{ __('Inicio') }}</a>
                        </li>
                        @if ($product->category)
                            <li class="br-dot"></li>
                            <li>
                                <a href="{{ route('category', $product->category->translatedValue('slug')) }}" class="link-black link-underline">
                                    {{ $product->category->translatedValue('name') }}
                                </a>
                            </li>
                        @endif
                        <li class="br-dot"></li>
                        <li class="cl-text-main">{{ $landingTitle }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <section class="section-product-single tf-main-product">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="tf-product-media-wrap sticky-top">
                            <div class="product-thumbs-slider style-row row_left">
                                <div class="flat-wrap-media-product">
                                    <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started" data-spacing="0">
                                        <div class="swiper-wrapper">
                                            @forelse ($gallery as $image)
                                                <div class="swiper-slide">
                                                    <a href="{{ asset($image->path) }}" target="_blank" class="item">
                                                        <img loading="lazy" width="538" height="670" src="{{ asset($image->path) }}" alt="{{ $landingTitle }}">
                                                    </a>
                                                </div>
                                            @empty
                                                <div class="swiper-slide">
                                                    <div class="item">
                                                        <img loading="lazy" width="538" height="670" src="{{ asset('wp-content/uploads/2026/07/banner-side-1024x683.png') }}" alt="{{ $landingTitle }}">
                                                    </div>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                @if ($gallery->count() > 1)
                                    <div dir="ltr" class="swiper tf-product-media-thumbs" data-direction="vertical" data-preview="5">
                                        <div class="swiper-wrapper">
                                            @foreach ($gallery as $image)
                                                <div class="swiper-slide">
                                                    <div class="item">
                                                        <img loading="lazy" width="105" height="130" src="{{ asset($image->path) }}" alt="{{ $landingTitle }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="tf-product-info-wrap position-relative mt-md-0">
                            <div class="tf-product-info-list">
                                <div class="tf-product-info-heading">
                                    @if ($landingBrand)
                                        <p class="product-infor-badge text-caption cl-text-main fw-medium">{{ $landingBrand }}</p>
                                    @endif
                                    <h1 class="product-infor-name h3">{{ $landingTitle }}</h1>
                                    <p class="text-caption cl-text-main fw-medium mb-0">{{ __('Estado:') }} {{ $isUsed ? __('Usado') : __('Nuevo') }}</p>
                                    <div class="product-infor-price">
                                        @if ($product->price > 0)
                                            <span class="price-on-sale h4 text-primary">{{ $formatPrice((float) $product->price) }}</span>
                                        @else
                                            <span class="price-on-sale h4 text-primary">{{ __('Precio a consultar') }}</span>
                                        @endif
                                    </div>
                                    <div class="tf-product-shipping cl-text-main">
                                        @if ($requiresShippingQuote)
                                            <a href="{{ route('shop.shipping-policy') }}" class="text-decoration-underline link">{{ __('Envío') }}</a>
                                            {{ __('no incluido: se presupuesta según la dirección de entrega y se comunica por correo electrónico antes del pago.') }}
                                        @else
                                            <a href="{{ route('shop.shipping-policy') }}" class="text-decoration-underline link">{{ __('Envío') }}</a>
                                            {{ __('calculado en el pago.') }}
                                        @endif
                                    </div>
                                    @if ($landingDescription !== '')
                                        <div class="tf-product-description cl-text-7 letter-space--2">
                                            {{ \Illuminate\Support\Str::limit($landingDescription, 320) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="tf-product-variant">
                                    @if ($product->price > 0)
                                        <div class="tf-product-total-quantity">
                                            <form action="{{ route('product', $product->urlSlug()) }}" method="post">
                                                <div class="group-action">
                                                    <div class="wg-quantity quantity">
                                                        <button class="btn-quantity btn-decrease minus" type="button" aria-label="{{ __('Disminuir cantidad') }}">
                                                            <i class="icon icon-Minus fs-10"></i>
                                                        </button>
                                                        <input class="quantity-product qty" type="text" name="quantity" value="1" inputmode="numeric" aria-label="{{ __('Cantidad de productos') }}">
                                                        <button class="btn-quantity btn-increase plus" type="button" aria-label="{{ __('Aumentar cantidad') }}">
                                                            <i class="icon icon-Plus fs-10"></i>
                                                        </button>
                                                    </div>
                                                    <a href="{{ route('shop.checkout') }}" class="js-buy-now btn-action-price tf-btn style-2 size3 animate-btn w-100"
                                                        @foreach ($cartData as $attribute => $value) {{ $attribute }}="{{ $value }}" @endforeach>
                                                        {{ __('Comprar Ahora') }}
                                                    </a>
                                                </div>
                                                <a href="#" class="js-add-to-cart tf-btn style-2 style-stroke-2 size3 w-100"
                                                    @foreach ($cartData as $attribute => $value) {{ $attribute }}="{{ $value }}" @endforeach
                                                    data-success_message="{{ __('«:product» se ha añadido a tu carrito', ['product' => $landingTitle]) }}">
                                                    {{ __('Añadir Al Carrito') }}
                                                </a>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                                <div class="tf-product-delivery">
                                    @if ($requiresShippingQuote)
                                        <div class="product-delivery">
                                            <i class="icon icon-Truck cl-text-main"></i>
                                            <p class="text-caption">
                                                <span class="cl-text-main fw-medium">{{ __('Transporte e instalación bajo presupuesto.') }}</span>
                                                {{ __('El coste y el plazo de entrega se le confirman por correo electrónico antes del pago. Si no los acepta, puede anular el pedido sin coste.') }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="product-delivery">
                                            <i class="icon icon-Truck cl-text-main"></i>
                                            <p class="text-caption">
                                                {{ __('Tiempo de entrega estimado:') }}
                                                <span class="cl-text-main fw-medium">{{ __('3 a 5 días laborables en Italia') }}</span>
                                            </p>
                                        </div>
                                        <span class="br-line type-vertical"></span>
                                        <div class="product-delivery">
                                            <i class="icon icon-Box2 cl-text-main"></i>
                                            <p class="text-caption">
                                                <span class="cl-text-main fw-medium">{{ __('Envío gratuito en Italia para pedidos de menos de 1.500 €') }}.</span>
                                                {{ __('A partir de 1.500 € en Italia, y para Alemania y España: 400 €.') }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                                <div class="tf-product-accordion" id="prdDes">
                                    <div class="accordion-item">
                                        <div class="accordion-action h6" data-target="#faq-description" role="button" aria-expanded="true">
                                            <span>{{ __('Descripción') }}</span>
                                            <span class="icon ic-accordion-custom"></span>
                                        </div>
                                        <div id="faq-description" class="collapse show">
                                            <div class="accordion-content">
                                                {!! $landingHtml !!}
                                            </div>
                                        </div>
                                    </div>
                                    @if (! empty($product->attributes))
                                        <div class="accordion-item">
                                            <div class="accordion-action h6 collapsed" data-target="#faq-attributes" role="button" aria-expanded="false">
                                                <span>{{ __('Additional information​') }}</span>
                                                <span class="icon ic-accordion-custom"></span>
                                            </div>
                                            <div id="faq-attributes" class="collapse">
                                                <div class="accordion-content">
                                                    <ul class="list text-caption">
                                                        @foreach ($product->attributes as $attribute)
                                                            <li>
                                                                <span class="br-dot"></span>
                                                                {{ $attribute['name'] }}: {{ collect($attribute['terms'] ?? [])->pluck('name')->join(', ') }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="accordion-item">
                                        <div class="accordion-action h6 collapsed" data-target="#faq-shipping" role="button" aria-expanded="false">
                                            <span>{{ __('Envío e información de devoluciones') }}</span>
                                            <span class="icon ic-accordion-custom"></span>
                                        </div>
                                        <div id="faq-shipping" class="collapse">
                                            <div class="accordion-content">
                                                <p class="text-caption">
                                                    @if ($requiresShippingQuote)
                                                        {{ __('El transporte de este producto se presupuesta según la dirección y las condiciones de acceso. Le comunicamos el importe y el plazo por correo electrónico antes del pago; si no los acepta, puede anular el pedido sin coste.') }}
                                                    @else
                                                        {{ __('Envío gratuito en Italia para pedidos de menos de 1.500 €. A partir de 1.500 € en Italia, y para Alemania y España, el envío estándar cuesta 400 €. La entrega estimada en Italia es de 3 a 5 días laborables (consulte la Política de Envíos para la entrega con grúa o instalación).') }}
                                                    @endif
                                                    {{ __('Si desea devolver un producto, dispone de') }}
                                                    <strong>{{ __('14 días naturales') }}</strong>
                                                    {{ __('desde la entrega para ejercer su derecho de desistimiento. Los gastos de devolución corren a cargo del cliente y no se aplican gastos de reposición.') }}
                                                    <a href="{{ route('shop.return-policy') }}" class="text-decoration-underline">{{ __('Política de Devoluciones y Reembolsos') }}</a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($product->price > 0)
            <div class="tf-sticky-btn-atc">
                <div class="container">
                    <div class="tf-height-observer">
                        <div class="tf-sticky-atc-product">
                            <div class="atc-product-side">
                                @if ($cover !== '')
                                    <div class="prd_img">
                                        <img loading="lazy" width="60" height="80" src="{{ $cover }}" alt="{{ $landingTitle }}">
                                    </div>
                                @endif
                                <div class="prd_info d-none d-sm-grid">
                                    <p class="name__prd fw-medium cl-text-main lh-24">{{ $landingTitle }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="tf-sticky-atc-infos">
                            <form>
                                <div class="tf-product-info-quantity">
                                    <div class="wg-quantity quantity py-2">
                                        <button class="btn-quantity minus" type="button" aria-label="{{ __('Disminuir cantidad') }}">
                                            <i class="icon icon-Minus"></i>
                                        </button>
                                        <input class="quantity-product qty" type="text" name="quantity" value="1" inputmode="numeric">
                                        <button class="btn-quantity plus" type="button" aria-label="{{ __('Aumentar cantidad') }}">
                                            <i class="icon icon-Plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <a href="#" class="js-add-to-cart tf-btn size2 rounded-6 animate-btn btn-add-to-cart"
                                    @foreach ($cartData as $attribute => $value) {{ $attribute }}="{{ $value }}" @endforeach
                                    data-success_message="{{ __('«:product» se ha añadido a tu carrito', ['product' => $landingTitle]) }}">
                                    {{ __('Añadir Al Carrito') }}
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($relatedProducts->isNotEmpty())
            <div class="flat-spacing">
                <div class="container">
                    <h2 class="text-center spacing-bottom-2 h3">{{ __('También te puede interesar') }}</h2>
                    <div dir="ltr" class="swiper omniva-related">
                        <div class="swiper-wrapper">
                            @foreach ($relatedProducts as $related)
                                @php
                                    $relatedName = $merchantFeed->landingTitle($related, $landingLocale);
                                    $relatedImage = $related->cover_image ? asset($related->cover_image) : asset('wp-content/uploads/2026/07/banner-side-1024x683.png');
                                @endphp
                                <div class="swiper-slide">
                                    <div class="card-product">
                                        <div class="card-product_wrapper">
                                            <a href="{{ route('product', $related->urlSlug()) }}" class="product-img">
                                                <img class="img-product" loading="lazy" width="331" height="389" src="{{ $relatedImage }}" alt="{{ $relatedName }}">
                                            </a>
                                        </div>
                                        <div class="card-product_info">
                                            <a href="{{ route('product', $related->urlSlug()) }}" class="name-product">{{ $relatedName }}</a>
                                            @if ($related->price > 0)
                                                <div class="price-wrap">
                                                    <span class="price-new">{{ $formatPrice((float) $related->price) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
