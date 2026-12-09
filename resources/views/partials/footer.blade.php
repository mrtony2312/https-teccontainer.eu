<div class="omniva-pdp">
    <link rel="stylesheet" href="{{ asset('omniva/assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/icon/icomoon/style.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/bootstrap.min.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/styles.scoped.css') }}">
    <style>
        .omniva-pdp .tf-footer {
            background: #fff;
            color: #1a1a1a;
        }
        .omniva-pdp .method-list img {
            display: block;
            width: 38px;
            height: 24px;
            object-fit: contain;
        }
        @media (max-width: 575px) {
            .omniva-pdp .footer-col-block.open .tf-collapse-content {
                display: block;
            }
        }
    </style>
    <footer class="tf-footer">
        <span class="br-line fake-class top-0"></span>
        <div class="footer-inner">
            <div class="container">
                <div class="footer-inner_wrap">
                    <div class="ft-infor">
                        <a href="{{ route('home') }}" class="logo-site">
                            <img loading="lazy" width="153" height="36" src="{{ asset('assets/images/logo/tec-container-logo.png') }}" alt="{{ config('app.name') }}">
                        </a>
                        <ul class="list-infor-contact tf-list vertical gap-15">
                            <li class="infor-contact_item">
                                <span class="ic-w">
                                    <i class="icon icon-DotLocation"></i>
                                </span>
                                <a href="https://www.google.com/maps/search/?api=1&amp;query=Via+Fieschi+1%2F7+16121+Genova" class="text-caption fw-medium link-underline link-black" target="_blank" rel="noopener noreferrer">
                                    {{ __('Via Fieschi 1/7') }}, {{ __('16121 Genova (GE), Italia') }}
                                </a>
                            </li>
                            <li class="infor-contact_item">
                                <span class="ic-w">
                                    <i class="icon icon-LetterEnvelope"></i>
                                </span>
                                <a href="mailto:contatto@teccontainer.eu" class="text-caption fw-medium link-underline link-black">
                                    contatto@teccontainer.eu
                                </a>
                            </li>
                            <li class="infor-contact_item">
                                <span class="ic-w">
                                    <i class="icon icon-Phone"></i>
                                </span>
                                <a href="{{ route('shop.contact') }}" class="text-caption fw-medium link-underline link-black">
                                    {{ __('Contacto') }}
                                </a>
                            </li>
                        </ul>
                        <p class="text-caption fw-medium">
                            {{ __('Tec Container Srl') }} · {{ __('Partita IVA / Codice Fiscale') }}: 02877170106
                        </p>
                        <a href="https://www.google.com/maps/search/?api=1&amp;query=Via+Fieschi+1%2F7+16121+Genova" class="tf-btn-line gap-6" target="_blank" rel="noopener noreferrer">
                            <span class="text-caption fw-medium">{{ __('Cómo llegar') }}</span>
                            <i class="icon icon-ArrowUpRight"></i>
                        </a>
                        <div class="social-list social-color">
                            <a href="{{ route('shop.contact') }}" class="social-facebook" aria-label="Facebook">
                                <span class="icon"><i class="icon-FacebookLogo" aria-hidden="true"></i></span>
                            </a>
                            <a href="{{ route('shop.contact') }}" class="social-instagram" aria-label="Instagram">
                                <span class="icon"><i class="icon-InstagramLogo" aria-hidden="true"></i></span>
                            </a>
                            <a href="{{ route('shop.contact') }}" class="social-linkin" aria-label="LinkedIn">
                                <span class="icon"><i class="icon-LinkinLogo" aria-hidden="true"></i></span>
                            </a>
                            <a href="{{ route('shop.contact') }}" class="social-x" aria-label="X">
                                <span class="icon"><i class="icon-XLogo" aria-hidden="true"></i></span>
                            </a>
                        </div>
                    </div>
                    <div class="footer-col-block foot-col-link-1 ms-auto">
                        <p class="footer-heading footer-heading-mobile">{{ __('Atención al Cliente') }}</p>
                        <div class="tf-collapse-content">
                            <ul class="footer-menu-list">
                                <li><a href="{{ route('shop.contact') }}" class="text-caption fw-medium link-black link-underline">{{ __('Contacto') }}</a></li>
                                <li><a href="{{ route('shop.shipping-policy') }}" class="text-caption fw-medium link-black link-underline">{{ __('Política de Envíos') }}</a></li>
                                <li><a href="{{ route('shop.return-policy') }}" class="text-caption fw-medium link-black link-underline">{{ __('Política de Devoluciones y Reembolsos') }}</a></li>
                                <li><a href="{{ route('shop.payment-policy') }}" class="text-caption fw-medium link-black link-underline">{{ __('Política de Pago') }}</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="footer-col-block foot-col-link-2">
                        <p class="footer-heading footer-heading-mobile">{{ __('Información Legal') }}</p>
                        <div class="tf-collapse-content">
                            <ul class="footer-menu-list">
                                <li><a href="{{ route('shop.legal-notice') }}" class="text-caption fw-medium link-black link-underline">{{ __('Aviso Legal') }}</a></li>
                                <li><a href="{{ route('shop.terms-of-use') }}" class="text-caption fw-medium link-black link-underline">{{ __('Condiciones Generales de Uso') }}</a></li>
                                <li><a href="{{ route('shop.terms-of-sale') }}" class="text-caption fw-medium link-black link-underline">{{ __('Condiciones Generales de Venta') }}</a></li>
                                <li><a href="{{ route('shop.privacy-policy') }}" class="text-caption fw-medium link-black link-underline">{{ __('Política de Privacidad') }}</a></li>
                                <li><a href="{{ route('shop.cookie-policy') }}" class="text-caption fw-medium link-black link-underline">{{ __('Política de Cookies') }}</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="footer-col-block foot-col-contact">
                        <p class="footer-heading footer-heading-mobile">{{ __('Contacto') }}</p>
                        <div class="tf-collapse-content">
                            <div class="ft-contact">
                                <p class="desc text-caption fw-medium">
                                    {!! __('En <strong>:app</strong> encontrará una amplia selección de materiales de construcción, productos para jardín, pérgolas, piscinas, barbacoas, pellet, mobiliario de exterior y equipamiento profesional. Trabajamos para ofrecer productos de calidad y precios competitivos. <strong>Envío gratuito en Italia para pedidos de menos de 1.500 €</strong>. A partir de 1.500 € en Italia, y para Alemania y España, el envío estándar tiene un coste de <strong>400 €</strong>. Este coste se muestra siempre en el carrito antes de confirmar el pedido. La entrega con grúa y la instalación no están incluidas.', ['app' => config('app.name')]) !!}
                                </p>
                                <form action="{{ route('shop.contact') }}" method="get" class="form-subscribe-v2">
                                    <fieldset class="form-field">
                                        <label for="iptSubEmail" class="d-none">{{ __('Email') }}</label>
                                        <input id="iptSubEmail" type="email" name="email" class="text-caption" placeholder="{{ __('Email') }}" aria-label="{{ __('Email') }}" required>
                                        <button type="submit" class="btn-action_submit tf-btn animate-btn" aria-label="{{ __('Contacto') }}">
                                            <i class="icon icon-ArrowRight" aria-hidden="true"></i>
                                        </button>
                                    </fieldset>
                                </form>
                                <p class="text-caption">
                                    {{ __('Al continuar aceptas las') }}
                                    <a href="{{ route('shop.terms-of-sale') }}" class="cl-text-main text-decoration-underline d-inline-block">{{ __('Condiciones Generales de Venta') }}</a>
                                    {{ __('y la') }}
                                    <a href="{{ route('shop.privacy-policy') }}" class="cl-text-main text-decoration-underline d-inline-block">{{ __('Política de Privacidad') }}</a>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom_wrap">
                    <span class="br-line fake-class top-0"></span>
                    <div class="tf-list gap-15">
                        <div class="tf-languages">
                            <select class="tf-dropdown-select style-default type-languages text-extra-small" aria-label="{{ __('Idioma') }}" onchange="if (this.value) window.location.href = this.value">
                                @foreach ($availableLocales as $code => $label)
                                    <option value="{{ $localizedUrls[$code] ?? route('home', ['locale' => $code]) }}" @selected($code === $currentLocale)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tf-currencies">
                            <select class="tf-dropdown-select style-default type-currencies text-extra-small" aria-label="EUR" disabled>
                                <option selected>Euro (EUR €)</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-nocopy text-caption cl-text-main">
                        {{ __('© 2026 Tec Container Srl Todos los derechos reservados.') }}
                    </div>
                    <ul class="method-list">
                        @foreach ([
                            'assets/images/payments/es/visa.svg' => 'Visa',
                            'assets/images/payments/es/master.svg' => 'Mastercard',
                            'assets/images/payments/es/american_express.svg' => 'American Express',
                            'assets/images/payments/es/maestro.svg' => 'Maestro',
                            'assets/images/payments/es/paypal.svg' => 'PayPal',
                            'assets/images/payments/es/apple_pay.svg' => 'Apple Pay',
                            'assets/images/payments/es/google_pay.svg' => 'Google Pay',
                            'assets/images/payments/es/unionpay.svg' => 'UnionPay',
                            'wp-content/plugins/woocommerce-gateway-stripe/assets/images/diners.svg' => 'Diners',
                        ] as $paymentIcon => $paymentName)
                            <li class="img-method">
                                <img loading="lazy" width="38" height="24" src="{{ asset($paymentIcon) }}" alt="{{ $paymentName }}">
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script>
        document.querySelectorAll('.omniva-pdp .footer-heading-mobile').forEach(function (heading) {
            heading.addEventListener('click', function () {
                heading.parentElement.classList.toggle('open');
            });
        });
    </script>
</div>







<div class="wd-close-side wd-fill"></div>
<link rel="stylesheet" id="wd-scroll-top-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/opt-scrolltotop8833.css') }} type="text/css" media="all" /> <a
    href="#" class="scrollToTop" aria-label="{{ __('Botón de desplazamiento hacia arriba') }}"></a>
<link rel="stylesheet" id="wd-header-search-fullscreen-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-el-search-fullscreen-general8833.css') }}
    type="text/css" media="all" />
<link rel="stylesheet" id="wd-header-search-fullscreen-1-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-el-search-fullscreen-18833.css') }} type="text/css"
    media="all" />
<link rel="stylesheet" id="wd-wd-search-form-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/wd-search-form8833.css') }} type="text/css" media="all" />
<link rel="stylesheet" id="wd-wd-search-results-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/wd-search-results8833.css') }} type="text/css" media="all" />
<link rel="stylesheet" id="wd-search-style-default-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/el-search-style-default8833.css') }} type="text/css"
    media="all" />
<div class="wd-search-full-screen wd-scroll wd-fill" role="complementary" aria-label="{{ __('Buscar') }}">
    <span class="wd-close-search wd-action-btn wd-style-icon wd-cross-icon">
        <a href="#" rel="nofollow" aria-label="{{ __('Cerrar formulario de búsqueda') }}">
            <span class="wd-action-icon"></span>
        </a>
    </span>


    <form role="search" method="get" class="searchform  wd-style-default woodmart-ajax-search"
        action="{{ route('shop.search') }}" data-thumbnail="1" data-price="1" data-post_type="product"
        data-count="20" data-sku="0" data-symbols_count="3" data-include_cat_search="no" autocomplete="off">
        <input type="text" class="s" placeholder="{{ __('Buscar productos') }}" value="{{ request('q') }}" name="q" aria-label="{{ __('Buscar') }}"
            title="{{ __('Buscar productos') }}" required />



        <button type="submit" class="searchsubmit">
            <span>
                {{ __('Buscar') }} </span>
        </button>
    </form>

    <div class="wd-search-loader wd-fill"></div>




    <div class="wd-search-results  wd-scroll-content"></div>

    <div class="wd-search-info-text">{{ __('Empiece a escribir para ver los productos que busca.') }}</div>

</div>
<div class="mobile-nav wd-side-hidden wd-side-hidden-nav wd-left wd-opener-arrow" role="navigation"
    aria-label="{{ __('Navegación móvil') }}">
    <div class="wd-search-form ">
        <link rel="stylesheet" id="wd-wd-search-dropdown-css"
            href={{ asset('/wp-content/themes/woodmart/css/parts/wd-search-dropdown8833.css') }} type="text/css"
            media="all" />
        <form role="search" method="get" class="searchform  wd-style-default woodmart-ajax-search"
            action="{{ route('shop.search') }}" data-thumbnail="1" data-price="1" data-post_type="product"
            data-count="20" data-sku="0" data-symbols_count="3" data-include_cat_search="no" autocomplete="off">
            <input type="text" class="s" placeholder="{{ __('Buscar productos') }}" value="{{ request('q') }}" name="q" aria-label="{{ __('Buscar') }}"
                title="{{ __('Buscar productos') }}" required />

            <span tabindex="0" aria-label="{{ __('Borrar búsqueda') }}" class="wd-clear-search wd-role-btn wd-hide"></span>


            <button type="submit" class="searchsubmit">
                <span>
                    {{ __('Buscar') }} </span>
            </button>
        </form>

        <div class="wd-search-results-wrapper">
            <div class="wd-search-results wd-dropdown-results wd-dropdown wd-scroll">
                <div class="wd-scroll-content">


                </div>
            </div>
        </div>

    </div>
    <ul id="menu-main-menu-edc-1"
        class="mobile-pages-menu menu wd-nav wd-nav-mobile wd-dis-hover wd-layout-dropdown wd-active">
        <li
            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home page_item page-item-120 menu-item-6034 item-level-0 {{ request()->routeIs('home') ? 'current-menu-item current_page_item' : '' }}">
            <a href="{{ route('home') }}" class="woodmart-nav-link"><span class="nav-link-text">{{ __('Inicio') }}</span></a>
        </li>
        @foreach ($navTree as $entry)
            <li class="menu-item menu-item-type-taxonomy menu-item-object-product_cat item-level-0 {{ $entry['active'] ? 'current-menu-item current_page_item' : '' }}">
                <a href="{{ $entry['href'] }}" class="woodmart-nav-link"><span
                        class="nav-link-text">{{ $entry['label'] }}</span></a>
                @if ($entry['children']->isNotEmpty())
                    <ul class="wd-sub-menu">
                        @foreach ($entry['children'] as $child)
                            <li class="menu-item menu-item-type-taxonomy menu-item-object-product_cat item-level-1 {{ $child['active'] ? 'current-menu-item current_page_item' : '' }}">
                                <a href="{{ $child['href'] }}"
                                    class="woodmart-nav-link">{{ $child['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
        <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6056 item-level-0"><a
                href="{{ route('shop.contact') }}" class="woodmart-nav-link"><span
                    class="nav-link-text">{{ __('Contáctanos') }}</span></a></li>
    </ul>
</div>
<link rel="stylesheet" id="wd-widget-general-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/widget-general8833.css') }} type="text/css" media="all" />
<link rel="stylesheet" id="wd-widget-shopping-cart-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/woo-widget-shopping-cart8833.css') }} type="text/css"
    media="all" />
<div class="cart-widget-side wd-side-hidden wd-right" role="complementary"
    aria-label="{{ __('Barra lateral del carrito de compra') }}">
    <div class="wd-heading">
        <span class="title">{{ __('Carrito de compra') }}</span>
        <div class="close-side-widget wd-action-btn wd-style-text wd-cross-icon">
            <a href="#" rel="nofollow">
                <span class="wd-action-icon"></span>
                <span class="wd-action-text">
                    {{ __('Cerrar') }} </span>
            </a>
        </div>
    </div>
    <div class="widget woocommerce widget_shopping_cart">
        <div class="widget_shopping_cart_content"></div>
    </div>
</div>
<link rel="stylesheet" id="wd-bottom-toolbar-css"
    href={{ asset('/wp-content/themes/woodmart/css/parts/opt-bottom-toolbar8833.css') }} type="text/css" media="all" />
<div class="wd-toolbar wd-toolbar-label-show" role="complementary" aria-label="{{ __('Barra de herramientas fija') }}">
    <div class="wd-toolbar-shop wd-toolbar-item wd-tools-element">
        <a href="{{ route('shop.index') }}">
            <span class="wd-tools-icon"></span>
            <span class="wd-toolbar-label">
                {{ __('Tienda') }} </span>
        </a>
    </div>
    <div class="wd-header-cart wd-tools-element wd-design-5 cart-widget-opener" title="{{ __('Mi carrito') }}">
        <a href="{{ route('shop.carrito') }}">
            <span class="wd-tools-icon">
                <span class="wd-cart-number wd-tools-count">380 <span>{{ __('artículos') }}</span></span>
            </span>
            <span class="wd-toolbar-label">
                {{ __('Carrito') }} </span>
        </a>
    </div>
    <div class="wd-header-my-account wd-tools-element wd-style-icon ">
        <a href="{{ route('shop.my-account') }}">
            <span class="wd-tools-icon"></span>
            <span class="wd-toolbar-label">
                {{ __('Mi cuenta') }} </span>
        </a>
    </div>
</div>


<link rel='stylesheet' id='wd-style-base-deferred-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/base-deferred8833.css') }} media='all' />
<link rel='stylesheet' id='wd-woocommerce-base-deferred-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/woocommerce-base-deferred8833.css') }} media='all' />
<link rel='stylesheet' id='wd-mod-notices-general-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/mod-notices-general8833.css') }} media='all' />
<link rel='stylesheet' id='wd-woocommerce-block-notices-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/woo-mod-block-notices8833.css') }} media='all' />
<link rel='stylesheet' id='wd-header-opt-sticky-shadow-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-opt-sticky-shadow8833.css') }} media='all' />
<link rel='stylesheet' id='wd-header-opt-scroll-stick-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-opt-scroll-stick8833.css') }} media='all' />
<link rel='stylesheet' id='wd-header-my-account-dropdown-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-el-my-account-dropdown8833.css') }} media='all' />
<link rel='stylesheet' id='wd-woo-mod-login-form-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/woo-mod-login-form8833.css') }} media='all' />
<link rel='stylesheet' id='wd-swiper-arrows-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/lib-swiper-arrows8833.css') }} media='all' />
<link rel='stylesheet' id='wd-header-mobile-nav-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-el-mobile-nav8833.css') }} media='all' />
<link rel='stylesheet' id='wd-nav-opener-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/mod-nav-opener8833.css') }} media='all' />
<link rel='stylesheet' id='wd-header-cart-side-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/header-el-cart-side8833.css') }} media='all' />
<link rel='stylesheet' id='wd-widget-product-list-css'
    href={{ asset('/wp-content/themes/woodmart/css/parts/woo-widget-product-list8833.css') }} media='all' />




<script id="fluentform-elementor-js"
    src={{ asset('/wp-content/plugins/fluentform/assets/js/fluent-forms-elementor-widgetd7df.js') }}></script>
<script id="wp-hooks-js" src="wp-includes/js/dist/hooks.min4ce2.js"></script>
<script id="wp-i18n-js" src="wp-includes/js/dist/i18n.min99af.js"></script>

<script id="sourcebuster-js-js"
    src={{ asset('/wp-content/plugins/woocommerce/assets/js/sourcebuster/sourcebuster.min345d.js') }}></script>


<script id="disco-plugin-script-js" src={{ asset('/wp-content/plugins/disco/assets/build/plugin-publicf896.js') }}
    async="async"></script>
<script id="elementor-webpack-runtime-js"
    src={{ asset('/wp-content/plugins/elementor/assets/js/webpack.runtime.min4189.js') }}></script>
<script id="elementor-frontend-modules-js"
    src={{ asset('/wp-content/plugins/elementor/assets/js/frontend-modules.min4189.js') }}></script>

<script id="jquery-ui-core-js" src="wp-includes/js/jquery/ui/core.min0a10.js"></script>

<script id="woodmart-theme-js"
    src={{ asset('/wp-content/themes/woodmart/js/scripts/global/helpers.min8833.js') }}></script>
<script id="wd-elementor-integration-js"
    src={{ asset('/wp-content/themes/woodmart/js/scripts/global/elementor-integration.min8833.js') }}></script>


<script id="wd-swiper-library-js" src={{ asset('/wp-content/themes/woodmart/js/libs/swiper.min8833.js')}}></script>




<script id="wd-scroll-top-js"
    src={{ asset('/wp-content/themes/woodmart/js/scripts/global/scrollTop.min8833.js') }}></script>
<script id="wd-search-full-screen-js"
    src={{ asset('/wp-content/themes/woodmart/js/scripts/global/searchFullScreen.min8833.js') }}></script>


<script id="wd-mobile-navigation-js"
    src={{ asset('/wp-content/themes/woodmart/js/scripts/menu/mobileNavigation.min8833.js') }}></script>

<script id="wd-cart-widget-js"
    src={{ asset('/wp-content/themes/woodmart/js/scripts/wc/cartWidget.min8833.js') }}></script>

<script data-wp-strategy="defer" defer id="wc-cart-fragments-js"
    src={{ asset('/wp-content/plugins/woocommerce/assets/js/frontend/cart-fragments.min345d.js') }}></script>