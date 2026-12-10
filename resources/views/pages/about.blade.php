@extends('layouts.app')

@section('title', __('Quiénes somos').' | '.config('app.name'))


@section('content')
<div class="wd-page-content main-page-wrapper">

			<link rel="stylesheet" id="wd-page-title-css"
				href="{{ asset('/wp-content/themes/woodmart/css/parts/page-title8833.css') }}" type="text/css"
				media="all" />
			<div class="wd-page-title page-title  page-title-default title-size-small title-design-default color-scheme-light"
				style="">
				<div class="wd-page-title-bg wd-fill">
					<img width="1920" height="410" src="/wp-content/uploads/2026/04/edc-hero-section-bg.jpg"
						class="attachment-full size-full" alt="" decoding="async" fetchpriority="high" />
				</div>
				<div class="container">
					<h1 class="entry-title title">{{ __('Quiénes somos') }}</h1>

					<nav class="wd-breadcrumbs"><a href="{{ route('home') }}">{{ __('Inicio') }}</a><span
							class="wd-delimiter">•</span><span class="wd-last">{{ __('Quiénes somos') }}</span></nav>
				</div>
			</div>

			<main id="main-content" class="wd-content-layout content-layout-wrapper container" role="main">

				<div class="wd-content-area site-content">
					<article id="post-about" class="entry-content post-about page type-page status-publish hentry">
						<div class="elementor elementor-about">
							<div class="e-con-inner">
								<div class="elementor-element color-scheme-inherit text-left elementor-widget elementor-widget-text-editor">

									<h2>{{ __('Tec Container Srl') }}</h2>
									<p>{{ __('Tec Container Srl es una sociedad italiana con sede en Génova que vende en línea materiales de construcción, contenedores, generadores, piscinas, productos de jardín y equipamiento profesional a clientes de Italia, Alemania y España.') }}</p>

									<h3>{{ __('Cómo trabajamos') }}</h3>
									<ul>
										<li>{{ __('Una parte de los productos se envía desde nuestro almacén en Génova (Italia).') }}</li>
										<li>{{ __('Otros productos se envían directamente desde el almacén de nuestros proveedores. En ese caso, le indicamos por correo electrónico el lugar de expedición y el plazo de entrega antes de que realice el pago, y puede anular el pedido sin coste si no le conviene.') }}</li>
										<li>{{ __('El transporte de casas prefabricadas y casas móviles se presupuesta según la dirección de entrega antes del pago.') }}</li>
										<li>{{ __('El único método de pago es la transferencia bancaria. El pedido se prepara cuando recibimos el importe.') }}</li>
									</ul>

									<h3>{{ __('Nuestros compromisos') }}</h3>
									<ul>
										<li>{{ __('Precios con IVA incluido y gastos de envío indicados en el carrito antes de confirmar el pedido.') }}</li>
										<li>{{ __('Derecho de desistimiento de 14 días naturales desde la recepción del pedido.') }}</li>
										<li>{{ __('Garantía legal de conformidad de 2 años para los consumidores.') }}</li>
										<li>{{ __('Respuesta a las consultas por correo electrónico en 24-48 horas laborables.') }}</li>
									</ul>

									<h3>{{ __('Datos de la empresa') }}</h3>
									<p><strong>{{ __('Razón social:') }}</strong> {{ __('Tec Container Srl') }}</p>
									<p><strong>{{ __('Partita IVA / Codice Fiscale:') }}</strong> 02877170106</p>
									<p><strong>{{ __('Domicilio social:') }}</strong> {{ __('Via Fieschi 1/7, 16121 Genova (GE), Italia.') }}</p>
									<p><strong>{{ __('Sede operativa y devoluciones:') }}</strong> {{ __('Via Rocca dei Corvi 7, 16161 Genova (GE), Italia.') }}</p>
									<p><strong>{{ __('Correo electrónico:') }}</strong> <a href="mailto:contatto@teccontainer.eu">contatto@teccontainer.eu</a></p>
									<p><strong>{{ __('Horario de atención:') }}</strong> {{ __('lunes a viernes, de 9:00 a 18:00.') }}</p>

									<p>
										<a href="{{ route('shop.contact') }}">{{ __('Contacto') }}</a> ·
										<a href="{{ route('shop.shipping-policy') }}">{{ __('Política de Envíos') }}</a> ·
										<a href="{{ route('shop.return-policy') }}">{{ __('Política de Devoluciones y Reembolsos') }}</a> ·
										<a href="{{ route('shop.legal-notice') }}">{{ __('Aviso Legal') }}</a>
									</p>

								</div>
							</div>
						</div>
					</article>
				</div>

			</main>

		</div>
@endsection
