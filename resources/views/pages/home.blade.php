@extends('layouts.app')

@section('title', config('app.name').' | '.__('Materiales de Construcción, Jardín, Pérgolas, Piscinas y Equipamiento'))
@section('body_class', 'home page page-id-120 elementor-page elementor-page-120')


<style>

</style>

@section('content')
    <main id="main-content" class="wd-content-layout content-layout-wrapper container" role="main">


        <div class="wd-content-area site-content">
            <article id="post-120" class="entry-content post-120 page type-page status-publish hentry">
                <div data-elementor-type="wp-page" data-elementor-id="120" class="elementor elementor-120">
                    <div class="elementor-element elementor-element-2cfdb96 e-con-full e-flex e-con e-parent"
                        data-id="2cfdb96" data-element_type="container" data-e-type="container"
                        data-settings="{&quot;background_background&quot;:&quot;gradient&quot;}">
                        <div class="elementor-element elementor-element-9cbc35c e-con-full e-flex e-con e-child"
                            data-id="9cbc35c" data-element_type="container" data-e-type="container">
                            <div class="elementor-element elementor-element-0e8566d elementor-widget elementor-widget-html"
                                data-id="0e8566d" data-element_type="widget" data-e-type="widget"
                                data-widget_type="html.default">
                                <div class="mm-hero-left">

                                    <h1 class="mm-hero-title">
                                        {{ __('Calidad, innovación') }} <span class="mm-accent">{{ __('y confianza') }}</span> {{ __('para tu jardín') }}
                                    </h1>

                                    <p class="mm-hero-stat">
                                        {{ __('Entrega en') }} <strong>{{ __('3 a 5 días laborables') }}</strong> {{ __('en Italia') }}
                                    </p>

                                    <div class="mm-badges-row">
                                        <div class="mm-badge"><span class="mm-dot"></span>{{ __('Pago por transferencia bancaria') }}</div>
                                        <div class="mm-badge"><span class="mm-dot"></span>{{ __('Devolución en 14 días') }}</div>
                                        <div class="mm-badge"><span class="mm-dot"></span>{{ __('Garantía legal de conformidad') }}</div>
                                    </div>

                                    <div class="mm-cta-row">
                                        <a href="mailto:contatto@teccontainer.eu" class="mm-btn mm-btn-primary">{{ __('Escríbenos por email') }}</a>
                                        <a href="{{ route('shop.index') }}" class="mm-btn mm-btn-secondary">{{ __('Ver catálogo') }}</a>
                                    </div>

                                    <div class="mm-trust-row">
                                        <span>{{ __('✔ Envío a Italia, Alemania y España') }}</span>
                                        <span>{{ __('✔ Respuesta por correo electrónico en 24-48 horas laborables') }}</span>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-9c39916 e-con-full e-flex e-con e-child"
                            data-id="9c39916" data-element_type="container" data-e-type="container">
                            <div class="elementor-element elementor-element-f87accd elementor-widget elementor-widget-image"
                                data-id="f87accd" data-element_type="widget" data-e-type="widget"
                                data-widget_type="image.default">
                                <img fetchpriority="high" decoding="async" width="1024" height="683"
                                    src="/wp-content/uploads/2026/07/banner-side-1024x683.png"
                                    class="attachment-large size-large wp-image-5916" alt="" />
                            </div>
                        </div>
                    </div>
                    <div class="wd-negative-gap elementor-element elementor-element-4fad0d6 e-flex e-con-boxed e-con e-parent"
                        data-id="4fad0d6" data-element_type="container" data-e-type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-92974b6 elementor-widget elementor-widget-shortcode"
                                data-id="92974b6" data-element_type="widget" data-e-type="widget"
                                data-widget_type="shortcode.default">
                                <div class="elementor-shortcode">
                                    <div class="mm-trust-badges">
                                        <div class="mm-trust-badge">
                                            <span class="mm-trust-badge-icon">
                                                <svg viewBox="0 0 24 24" width="32" height="32" fill="none"
                                                    stroke="currentColor" stroke-width="1.5">
                                                    <path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5l8-3z" />
                                                </svg>
                                            </span>
                                            <div class="mm-trust-badge-text">
                                                <strong>{{ __('Garantía legal de conformidad') }}</strong>
                                                <span>{{ __('2 años para consumidores, según la ley') }}</span>
                                            </div>
                                        </div>
                                        <div class="mm-trust-badge">
                                            <span class="mm-trust-badge-icon">
                                                <svg viewBox="0 0 24 24" width="32" height="32" fill="none"
                                                    stroke="currentColor" stroke-width="1.5">
                                                    <path
                                                        d="M3 16V6a1 1 0 011-1h9v11M3 16h10M3 16v0a2 2 0 104 0M13 16a2 2 0 104 0m-4 0h4m0 0h3v-5l-3-4h-3v9z" />
                                                </svg>
                                            </span>
                                            <div class="mm-trust-badge-text">
                                                <strong>{{ __('Envío a Italia, Alemania y España') }}</strong>
                                                <span>{{ __('Rápido y con seguimiento') }}</span>
                                            </div>
                                        </div>
                                        <div class="mm-trust-badge">
                                            <span class="mm-trust-badge-icon">
                                                <svg viewBox="0 0 24 24" width="32" height="32" fill="none"
                                                    stroke="currentColor" stroke-width="1.5">
                                                    <path
                                                        d="M4 13a8 8 0 0116 0M4 13v4a2 2 0 002 2h1v-6H5a1 1 0 00-1 1zm16 0v4a2 2 0 01-2 2h-1v-6h1a1 1 0 011 1z" />
                                                </svg>
                                            </span>
                                            <div class="mm-trust-badge-text">
                                                <strong>{{ __('Atención al cliente') }}</strong>
                                                <span>{{ __('Lunes a viernes, 9:00–18:00, por correo electrónico') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wd-negative-gap elementor-element elementor-element-1b15809 e-flex e-con-boxed e-con e-parent"
                        data-id="1b15809" data-element_type="container" data-e-type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-37fe74c elementor-widget elementor-widget-html"
                                data-id="37fe74c" data-element_type="widget" data-e-type="widget"
                                data-widget_type="html.default">
                                <h2 class="mm-section-title">{{ __('Nuestras categorías') }}</h2>
                            </div>
                            <div class="elementor-element elementor-element-5a82be3 wd-width-100 elementor-widget elementor-widget-wd_product_categories"
                                data-id="5a82be3" data-element_type="widget" data-e-type="widget"
                                data-widget_type="wd_product_categories.default">
                                <div class="elementor-widget-container">
                                    <link rel="stylesheet" id="wd-woo-opt-products-bg-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-opt-products-bg8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-categories-loop-mask-subcat-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-categories-loop-mask-subcat8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-woo-categories-loop-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-categories-loop8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-swiper-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/lib-swiper8833.css') }}
                                        type="text/css" media="all" />
                                        <style>
                                            
                                        </style>
                                    <div class="wd-cats products columns-6 wd-products-with-bg wd-cats-element wd-carousel-container"
                                        id="carousel-6ac47ee6db0b1">
                                        <div class="wd-carousel-inner">
                                            <div class="wd-carousel wd-grid scroll-init" data-scroll_per_page="yes"
                                                style="--wd-col-lg:6;--wd-col-md:4;--wd-col-sm:2;--wd-gap-lg:20px;--wd-gap-sm:10px;">
                                                <div class="wd-carousel-wrap">
                                                @foreach ($heroCategories as $index => $entry)
                                                    @php
                                                        $cat = $entry['category'];
                                                        $catSlug = route('category', $cat->translatedValue('slug'));
                                                        $catName = $cat->translatedValue('name');
                                                    @endphp
                                                    <div class="wd-carousel-item">
                                                        <div class="wd-cat cat-design-mask-subcat without-product-count wd-with-subcat product-category product {{ $index === 0 ? 'first' : '' }} {{ $index === $heroCategories->count() - 1 ? 'last' : '' }}"
                                                            data-loop="{{ $index + 1 }}">
                                                            <div class="wd-cat-wrap" style="height: 180px;">
                                                                <div class="wd-cat-inner">
                                                                    <div class="wd-cat-thumb">
                                                                        <div class="wd-cat-image">
                                                                            <img decoding="async" width="150" height="150"
                                                                                src="{{ asset($entry['icon']) }}"
                                                                                class="attachment-thumbnail size-thumbnail"
                                                                                alt="{{ $catName }}" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="wd-cat-content wd-scroll wd-fill">
                                                                        <a class="wd-fill" href="{{ $catSlug }}"></a>
                                                                        <div class="wd-cat-header">
                                                                            <h3 class="wd-entities-title">
                                                                                <a href="{{ $catSlug }}">{{ $catName }} </a>
                                                                            </h3>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wd-negative-gap elementor-element elementor-element-927d859 e-flex e-con-boxed e-con e-parent"
                        data-id="927d859" data-element_type="container" data-e-type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-801bd4b elementor-widget elementor-widget-html"
                                data-id="801bd4b" data-element_type="widget" data-e-type="widget"
                                data-widget_type="html.default">
                                <h2 class="mm-section-title">{{ __('Nuestros productos destacados') }}</h2>
                            </div>
                            <div class="elementor-element elementor-element-8e31d6f wd-width-100 elementor-widget elementor-widget-wd_products"
                                data-id="8e31d6f" data-element_type="widget" data-e-type="widget"
                                data-widget_type="wd_products.default">
                                <div class="elementor-widget-container">
                                    <link rel="stylesheet" id="wd-product-loop-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-product-loop8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-woo-loop-prod-el-base-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-loop-prod-el-base8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-woo-loop-prod-predefined-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-loop-prod-predefined8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-product-loop-standard-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-product-loop-standard8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-woo-mod-loop-prod-add-btn-replace-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-mod-loop-prod-add-btn-replace8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-woo-opt-stretch-cont-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-opt-stretch-cont8833.css') }}
                                        type="text/css" media="all" />
                                    <link rel="stylesheet" id="wd-woo-opt-stretch-cont-predefined-css"
                                        href={{ asset('/wp-content/themes/woodmart/css/parts/woo-opt-stretch-cont-predefined8833.css') }}
                                        type="text/css" media="all" />
                                    <div class="wd-products-element">
                                        @include('partials.featured-products', ['products' => $featuredProducts, 'title' => ''])

                                        @include('partials.pagination', ['paginator' => $featuredProducts])

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wd-negative-gap elementor-element elementor-element-18e354a e-flex e-con-boxed e-con e-parent"
                        data-id="18e354a" data-element_type="container" data-e-type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-a7e9059 elementor-widget elementor-widget-html"
                                data-id="a7e9059" data-element_type="widget" data-e-type="widget"
                                data-widget_type="html.default">
                                <div class="mm-why-section">
                                    <h2 class="mm-section-title">{{ __('¿Por qué elegirnos?') }}</h2>

                                    <div class="mm-why-grid">

                                        <div class="mm-why-card">
                                            <div class="mm-why-icon">
                                                <svg viewBox="0 0 24 24" width="28" height="28"
                                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <rect x="3" y="3" width="7" height="7" rx="1" />
                                                    <rect x="14" y="3" width="7" height="7" rx="1" />
                                                    <rect x="3" y="14" width="7" height="7" rx="1" />
                                                    <rect x="14" y="14" width="7" height="7"
                                                        rx="1" />
                                                </svg>
                                            </div>
                                            <h3>{{ __('Amplio catálogo de productos') }}</h3>
                                            <p>{{ __('Más de una decena de categorías para la construcción, el jardín, las piscinas, las pérgolas, la calefacción, el taller y el equipamiento profesional.') }}</p>
                                        </div>

                                        <div class="mm-why-card">
                                            <div class="mm-why-icon">
                                                <svg viewBox="0 0 24 24" width="28" height="28"
                                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <path
                                                        d="M3 16V6a1 1 0 011-1h9v11M3 16h10M3 16v0a2 2 0 104 0M13 16a2 2 0 104 0m-4 0h4m0 0h3v-5l-3-4h-3v9z" />
                                                </svg>
                                            </div>
                                            <h3>{{ __('Envío a Italia, Alemania y España') }}</h3>
                                            <p>{{ __('Envío gratuito en Italia para pedidos de menos de 1.500 €. A partir de 1.500 € en Italia, y para Alemania y España, el envío estándar cuesta 400 €. Entrega con grúa e instalación disponibles mediante presupuesto personalizado.') }}
                                                {{ __('El transporte de casas prefabricadas y móviles se presupuesta aparte.') }}</p>
                                        </div>

                                        <div class="mm-why-card">
                                            <div class="mm-why-icon">
                                                <svg viewBox="0 0 24 24" width="28" height="28"
                                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <circle cx="9" cy="8" r="3" />
                                                    <path d="M2 20c0-3.3 3-6 7-6s7 2.7 7 6" />
                                                    <path d="M16 5.5a3 3 0 010 5.8M22 20c0-2.6-2.2-4.8-5-5.5" />
                                                </svg>
                                            </div>
                                            <h3>{{ __('Productos para particulares y profesionales') }}</h3>
                                            <p>{{ __('Soluciones adaptadas tanto a proyectos de bricolaje y mejora del hogar como a necesidades profesionales.') }}</p>
                                        </div>

                                        <div class="mm-why-card">
                                            <div class="mm-why-icon">
                                                <svg viewBox="0 0 24 24" width="28" height="28"
                                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <circle cx="12" cy="8" r="5" />
                                                    <path d="M8.5 13.5L7 21l5-3 5 3-1.5-7.5" />
                                                </svg>
                                            </div>
                                            <h3>{{ __('Calidad y selección de productos') }}</h3>
                                            <p>{{ __('Selección de materiales y equipos diseñados para ofrecer durabilidad, funcionalidad y una excelente relación calidad-precio.') }}</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wd-negative-gap elementor-element elementor-element-e93d885 e-flex e-con-boxed e-con e-parent"
                        data-id="e93d885" data-element_type="container" data-e-type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-da535f8 elementor-widget elementor-widget-html"
                                data-id="da535f8" data-element_type="widget" data-e-type="widget"
                                data-widget_type="html.default">
                                <div class="mm-faq-section">
                                    <h2 class="mm-section-title">{{ __('Preguntas Frecuentes (FAQ)') }}</h2>

                                    <div class="mm-faq-list">

                                        <details class="mm-faq-item">
                                            <summary>{{ __('¿Cuánto tarda en llegar mi pedido?') }}</summary>
                                            <p>{{ __('La entrega estimada es de 3 a 5 días laborables en Italia y de 4 a 10 días laborables en Alemania y España, desde la recepción de la transferencia. Algunos productos se envían directamente desde el almacén de nuestros proveedores: en ese caso le confirmamos el plazo por correo electrónico antes del pago. Recibirá el número de seguimiento en cuanto el paquete se entregue al transportista.') }}</p>
                                        </details>

                                        <details class="mm-faq-item">
                                            <summary>{{ __('¿Cuánto cuesta el envío?') }}</summary>
                                            <p>{{ __('El envío estándar es gratuito en Italia para los pedidos de menos de 1.500 €. A partir de 1.500 € con destino a Italia, y para Alemania y España, el envío estándar tiene un coste de 400 €. Este coste se muestra siempre en el carrito antes de confirmar el pedido. La entrega con grúa y la instalación no están incluidas en el envío estándar: contáctenos para recibir un presupuesto personalizado según la ciudad, la dirección y las condiciones de acceso.') }}</p>
                                            <p>{{ __('Excepción: el transporte de casas prefabricadas y casas móviles se presupuesta según la dirección de entrega y se comunica por correo electrónico antes del pago. Si no acepta el presupuesto, el pedido se anula sin coste.') }}</p>
                                        </details>

                                        <details class="mm-faq-item">
                                            <summary>{{ __('¿Puedo devolver un producto?') }}</summary>
                                            <p>{{ __('Sí. Si es consumidor, dispone de 14 días naturales desde la recepción del pedido para ejercer su derecho de desistimiento. Los gastos de devolución corren a su cargo y no se aplican gastos de reposición. El producto se devuelve a Via Rocca dei Corvi 7, 16161 Genova (Italia). Consulte nuestra Política de Devoluciones y Reembolsos para conocer las condiciones.') }}</p>
                                        </details>

                                        <details class="mm-faq-item">
                                            <summary>{{ __('¿Qué métodos de pago aceptan?') }}</summary>
                                            <p>{{ __('El único método de pago disponible es la transferencia bancaria. Recibirá los datos bancarios por correo electrónico al finalizar el pedido.') }}</p>
                                        </details>

                                        <details class="mm-faq-item">
                                            <summary>{{ __('¿Ofrecen instalación?') }}</summary>
                                            <p>{{ __('La instalación y la entrega con grúa no están incluidas en el precio. Pueden solicitarse bajo presupuesto personalizado antes de confirmar el pedido. Para cualquier duda sobre un producto, escríbanos por correo electrónico.') }}</p>
                                        </details>

                                        <details class="mm-faq-item">
                                            <summary>{{ __('¿Cómo puedo contactar con el servicio de atención al cliente?') }}</summary>
                                            <p>{{ __('Puede ponerse en contacto con nosotros en cualquier momento enviando un correo electrónico a') }} <a
                                                    href="mailto:contatto@teccontainer.eu">contatto@teccontainer.eu</a>{{ __('. Nuestro equipo responderá a su consulta en el menor tiempo posible.') }}</p>
                                        </details>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wd-negative-gap elementor-element elementor-element-c7ced1e e-flex e-con-boxed e-con e-parent"
                        data-id="c7ced1e" data-element_type="container" data-e-type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-5572096 elementor-widget elementor-widget-html"
                                data-id="5572096" data-element_type="widget" data-e-type="widget"
                                data-widget_type="html.default">
                                <div class="mm-final-cta">
                                    <h2>{{ __('¿Listo para equipar tu jardín y tu taller?') }}</h2>
                                    <p>{{ __('Envío a Italia, Alemania y España · Pago por transferencia bancaria · Devolución en 14 días') }}</p>
                                    <div class="mm-final-cta-buttons">
                                        <a href="mailto:contatto@teccontainer.eu" class="mm-btn mm-btn-primary">{{ __('Escríbenos por email') }}</a>
                                        <a href="{{ route('shop.index') }}" class="mm-btn mm-btn-secondary">{{ __('Ver catálogo') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </article>



        </div>



        <link rel="stylesheet" id="wd-widget-collapse-css"
            href={{ asset('/wp-content/themes/woodmart/css/parts/opt-widget-collapse8833.css') }} type="text/css"
            media="all" />
    </main>
@endsection
