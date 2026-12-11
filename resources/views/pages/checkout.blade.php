@extends('layouts.app')

@section('title', __('Finalizar compra').' | '.config('app.name'))
@section('robots', 'noindex, follow')
@section('body_class', 'woocommerce-checkout page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('omniva/assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/icon/icomoon/style.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/bootstrap.min.scoped.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/styles.scoped.css') }}">
    <style>
        .omniva-checkout {
            background: #fff;
            padding-bottom: 48px;
        }
        .omniva-checkout .tf-checkout-cart-main textarea.tf-field-input {
            min-height: 110px;
            resize: vertical;
        }
        .omniva-checkout #js-checkout-errors {
            margin-bottom: 16px;
            color: #b42318;
        }
    </style>
@endpush

@section('content')
    <div class="omniva-pdp omniva-checkout">
        <div class="tf-page-title-2 flat-spacing-2">
            <div class="container">
                <div class="content">
                    <ul class="breadcrumb h5 fs-15">
                        <li>
                            <a href="{{ route('home') }}" class="link-underline">{{ __('Inicio') }}</a>
                        </li>
                        <li>/</li>
                        <li>
                            <a href="{{ route('shop.carrito') }}" class="link-underline">{{ __('Carrito') }}</a>
                        </li>
                        <li>/</li>
                        <li>{{ __('Finalizar compra') }}</li>
                    </ul>
                    <h3 class="text-center lh_100">{{ __('Finalizar compra') }}</h3>
                </div>
            </div>
        </div>

        <div class="flat-spacing pt-0">
            <div class="container">
                <p id="js-checkout-empty" class="text-caption" style="display:none;">
                    {{ __('Tu carrito está vacío.') }}
                    <a href="{{ route('shop.index') }}" class="link-underline">{{ __('Ver productos') }}</a>
                </p>

                <form name="checkout" method="POST" class="checkout woocommerce-checkout" action="{{ route('shop.checkout.store') }}" aria-label="{{ __('Finalizar compra') }}">
                    @csrf
                    <div class="row gy-30">
                        <div class="col-lg-8">
                            <div class="tf-checkout-cart-main">
                                <div id="js-checkout-errors" hidden></div>
                                <div class="box-ip-checkout">
                                    <h6 class="title">{{ __('Finalizar compra') }}</h6>
                                    <div class="form-content gap-15">
                                        <div class="tf-grid-layout gap-16 sm-col-2">
                                            <div class="tf-field style-2">
                                                <input class="tf-field-input tf-input" id="billing_first_name" placeholder=" " type="text" name="billing_first_name" autocomplete="given-name" required value="{{ old('billing_first_name') }}">
                                                <label class="tf-field-label" for="billing_first_name">{{ __('Nombre') }}</label>
                                            </div>
                                            <div class="tf-field style-2">
                                                <input class="tf-field-input tf-input" id="billing_last_name" placeholder=" " type="text" name="billing_last_name" autocomplete="family-name" required value="{{ old('billing_last_name') }}">
                                                <label class="tf-field-label" for="billing_last_name">{{ __('Apellidos') }}</label>
                                            </div>
                                        </div>
                                        <fieldset class="tf-field style-2">
                                            <input class="tf-field-input tf-input" id="billing_company" placeholder=" " type="text" name="billing_company" autocomplete="organization" value="{{ old('billing_company') }}">
                                            <label class="tf-field-label" for="billing_company">{{ __('Nombre de la empresa') }} ({{ __('opcional') }})</label>
                                        </fieldset>
                                        <div class="tf-select text-caption">
                                            <select name="billing_country" id="billing_country" class="h-100 rounded-4" autocomplete="country" required>
                                                <option value="IT" @selected(old('billing_country', 'IT') === 'IT')>{{ __('Italia') }}</option>
                                                <option value="DE" @selected(old('billing_country') === 'DE')>{{ __('Alemania') }}</option>
                                                <option value="ES" @selected(old('billing_country') === 'ES')>{{ __('España') }}</option>
                                            </select>
                                        </div>
                                        <fieldset class="tf-field style-2">
                                            <input class="tf-field-input tf-input" id="billing_address_1" placeholder=" " type="text" name="billing_address_1" autocomplete="address-line1" required value="{{ old('billing_address_1') }}">
                                            <label class="tf-field-label" for="billing_address_1">{{ __('Dirección de la calle') }}</label>
                                        </fieldset>
                                        <fieldset class="tf-field style-2">
                                            <input class="tf-field-input tf-input" id="billing_address_2" placeholder=" " type="text" name="billing_address_2" autocomplete="address-line2" value="{{ old('billing_address_2') }}">
                                            <label class="tf-field-label" for="billing_address_2">{{ __('Apartamento, habitación, escalera, etc.') }} ({{ __('opcional') }})</label>
                                        </fieldset>
                                        <div class="tf-grid-layout gap-16 sm-col-3">
                                            <fieldset class="tf-field style-2">
                                                <input class="tf-field-input tf-input" id="billing_city" placeholder=" " type="text" name="billing_city" autocomplete="address-level2" required value="{{ old('billing_city') }}">
                                                <label class="tf-field-label" for="billing_city">{{ __('Población') }}</label>
                                            </fieldset>
                                            <fieldset class="tf-field style-2">
                                                <input class="tf-field-input tf-input" id="billing_state" placeholder=" " type="text" name="billing_state" autocomplete="address-level1" value="{{ old('billing_state') }}">
                                                <label class="tf-field-label" for="billing_state">{{ __('Provincia') }}</label>
                                            </fieldset>
                                            <fieldset class="tf-field style-2">
                                                <input class="tf-field-input tf-input" id="billing_postcode" placeholder=" " type="text" name="billing_postcode" autocomplete="postal-code" required value="{{ old('billing_postcode') }}">
                                                <label class="tf-field-label" for="billing_postcode">{{ __('Código postal / ZIP') }}</label>
                                            </fieldset>
                                        </div>
                                        <fieldset class="tf-field style-2">
                                            <input class="tf-field-input tf-input" id="billing_phone" placeholder=" " type="tel" name="billing_phone" autocomplete="tel" value="{{ old('billing_phone') }}">
                                            <label class="tf-field-label" for="billing_phone">{{ __('Teléfono') }}</label>
                                        </fieldset>
                                    </div>
                                </div>

                                <div class="box-ip-contact">
                                    <div class="title">
                                        <div class="text-lg fw-medium cl-text-main">{{ __('Información de contacto') }}</div>
                                        @guest
                                            <a href="{{ route('shop.my-account') }}" class="tf-btn-line text-caption">{{ __('Iniciar sesión') }}</a>
                                        @endguest
                                    </div>
                                    <fieldset class="tf-field style-2">
                                        <input class="tf-field-input tf-input" id="billing_email" placeholder=" " type="email" name="billing_email" autocomplete="email" required value="{{ old('billing_email', auth()->user()->email ?? '') }}">
                                        <label class="tf-field-label" for="billing_email">{{ __('Dirección de correo electrónico') }}</label>
                                    </fieldset>
                                </div>

                                <div class="box-ip-shipping">
                                    <h6 class="title">{{ __('Método de envío') }}</h6>
                                    <fieldset>
                                        <label for="checkout-shipping" class="check-ship">
                                            <input type="radio" id="checkout-shipping" class="tf-check-rounded style-small" checked>
                                            <span class="text text-caption">
                                                <span id="js-checkout-shipping-label">{{ __('Envío gratuito en Italia para pedidos de menos de 1.500 €') }}</span>
                                                <span class="price">
                                                    <span class="woocommerce-Price-currencySymbol" translate="no">€</span><span id="js-checkout-shipping-amount">0,00</span>
                                                </span>
                                            </span>
                                        </label>
                                    </fieldset>
                                    <p class="text-caption cl-text-4">{{ __('A partir de 1.500 € en Italia, y para Alemania y España: 400 €.') }}</p>
                                    <p class="text-caption cl-text-4">{{ __('Entrega estimada: de 3 a 5 días laborables en Italia y de 4 a 10 días laborables en Alemania y España.') }}</p>
                                    <p class="text-caption cl-text-4">{{ __('Casas prefabricadas y móviles: el transporte se presupuesta aparte y se le confirma por correo electrónico antes del pago.') }}</p>
                                </div>

                                <div class="box-ip-payment">
                                    <div class="title">
                                        <h6 class="mb-4">{{ __('Pago') }}</h6>
                                        <p class="text-caption cl-text-4">{{ __('El único método de pago es la transferencia bancaria. No se solicitan datos de tarjeta.') }}</p>
                                    </div>
                                    <fieldset class="mb-12">
                                        <label for="payment_method_bacs" class="check-payment">
                                            <input type="radio" id="payment_method_bacs" class="tf-check-rounded style-small" name="payment_method" value="bacs" checked>
                                            <span class="text-payment text-caption">{{ __('Transferencia bancaria directa') }}</span>
                                        </label>
                                    </fieldset>
                                    <p class="text-caption cl-text-4 mb-16">
                                        {{ __('Realiza tu pago mediante transferencia bancaria. Usa el número de tu pedido como concepto o referencia. Tu pedido se preparará y enviará una vez confirmemos la recepción del importe. Recibirás un email con todos los datos bancarios al finalizar la compra.') }}
                                    </p>
                                    <fieldset class="tf-field style-2">
                                        <textarea class="tf-field-input tf-input" id="order_comments" name="order_comments" placeholder=" "></textarea>
                                        <label class="tf-field-label" for="order_comments">{{ __('Notas del pedido') }} ({{ __('opcional') }})</label>
                                    </fieldset>
                                    <p class="text-caption cl-text-main">
                                        {{ __('Tus datos personales se usarán para procesar tu pedido, tal como se describe en nuestra') }}
                                        <a href="{{ route('shop.privacy-policy') }}" class="link-underline">{{ __('Política de Privacidad') }}</a>.
                                    </p>
                                    <div class="checkbox-wrap d-flex gap-8 align-items-start text-caption cl-text-main">
                                        <input type="checkbox" class="tf-check" id="terms" name="terms" value="1" required>
                                        <label for="terms">
                                            {{ __('He leído y acepto las') }}
                                            <a href="{{ route('shop.terms-of-sale') }}" class="link-underline" target="_blank">{{ __('Condiciones Generales de Venta') }}</a>
                                            {{ __('y la información sobre el derecho de desistimiento de la') }}
                                            <a href="{{ route('shop.return-policy') }}" class="link-underline" target="_blank">{{ __('Política de Devoluciones y Reembolsos') }}</a>.
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="tf-page-cart-sidebar sticky-top">
                                <div class="cart-box order-box">
                                    <h6 class="title cl-text-main">{{ __('En tu carrito') }}</h6>
                                    <ul class="list-order-product" id="js-checkout-items"></ul>
                                    <ul class="list-total cl-text-main">
                                        <li class="total-item text-caption d-flex justify-content-between">
                                            <span>{{ __('Subtotal') }}:</span>
                                            <span class="price-sub fw-medium">€<span id="js-checkout-subtotal-amount">0,00</span></span>
                                        </li>
                                        <li class="total-item text-caption d-flex justify-content-between">
                                            <span>{{ __('Envío') }}:</span>
                                            <span class="price-ship fw-medium"><span class="woocommerce-Price-currencySymbol" translate="no">€</span><span id="js-checkout-shipping-sidebar">0,00</span></span>
                                        </li>
                                    </ul>
                                    <div class="subtotal h6 d-flex justify-content-between cl-text-main">
                                        <span>{{ __('Total') }}:</span>
                                        <span class="total-price-order">€<span id="js-checkout-total-amount">0,00</span></span>
                                    </div>
                                    <div class="btn-order">
                                        <button type="submit" id="place_order" class="tf-btn animate-btn size3 rounded-6 w-100">{{ __('Pedido con obligación de pago') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                @include('partials.featured-products', ['products' => $featuredProducts])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
window.mmCheckoutLabels = {
    genericError: @json(__('Ha ocurrido un error. Inténtalo de nuevo.')),
    processing: @json(__('Procesando...')),
};
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('form.woocommerce-checkout');
    var itemsBody = document.getElementById('js-checkout-items');
    var emptyNotice = document.getElementById('js-checkout-empty');

    function destinationCountry() {
        if (form && form.elements['billing_country'] && form.elements['billing_country'].value) {
            return form.elements['billing_country'].value;
        }

        return 'IT';
    }

    function renderCheckoutReview() {
        var items = window.Shop.readCart();

        if (emptyNotice) {
            emptyNotice.style.display = items.length ? 'none' : '';
        }
        if (form) {
            form.style.display = items.length ? '' : 'none';
        }

        if (!items.length) {
            return;
        }

        if (itemsBody) {
            itemsBody.innerHTML = items.map(function (item) {
                var lineTotal = window.Shop.formatPrice(item.price * item.qty);
                var image = item.image
                    ? '<img src="' + window.Shop.escapeHtml(item.image) + '" alt="' + window.Shop.escapeHtml(item.name) + '">'
                    : '';

                return '<li class="order-item">' +
                    '<figure class="img-product">' + image + '<span class="quantity">' + item.qty + '</span></figure>' +
                    '<div class="content">' +
                        '<div class="info"><p class="name text-caption fw-medium cl-text-main">' + window.Shop.escapeHtml(item.name) + '</p></div>' +
                        '<span class="price text-caption fw-medium">€' + lineTotal + '</span>' +
                    '</div>' +
                '</li>';
            }).join('');
        }

        var totals = window.Shop.totals(items, destinationCountry());
        var subtotalEl = document.getElementById('js-checkout-subtotal-amount');
        var shippingEl = document.getElementById('js-checkout-shipping-amount');
        var shippingSidebar = document.getElementById('js-checkout-shipping-sidebar');
        var totalEl = document.getElementById('js-checkout-total-amount');
        if (subtotalEl) {
            subtotalEl.textContent = window.Shop.formatPrice(totals.subtotal);
        }
        if (shippingEl) {
            window.Shop.paintShippingAmount(shippingEl, totals.shipping, totals.shippingQuote);
        }
        if (shippingSidebar) {
            window.Shop.paintShippingAmount(shippingSidebar, totals.shipping, totals.shippingQuote);
        }
        var shippingLabel = document.getElementById('js-checkout-shipping-label');
        if (shippingLabel && window.mmShippingLabels) {
            shippingLabel.textContent = window.Shop.shippingLabelFor(totals);
        }
        if (totalEl) {
            totalEl.textContent = window.Shop.formatPrice(totals.total);
        }
    }

    renderCheckoutReview();
    document.addEventListener('cart:updated', renderCheckoutReview);
    if (form && form.elements['billing_country']) {
        form.elements['billing_country'].addEventListener('change', renderCheckoutReview);
    }

    if (!form) {
        return;
    }

    function showCheckoutError(html) {
        var box = document.getElementById('js-checkout-errors');
        box.hidden = false;
        box.innerHTML = html;
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function clearCheckoutError() {
        var box = document.getElementById('js-checkout-errors');
        box.hidden = true;
        box.innerHTML = '';
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearCheckoutError();

        var submitBtn = document.getElementById('place_order');
        var originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = window.mmCheckoutLabels.processing;
        }

        var stateField = form.elements['billing_state'];
        var noteField = document.getElementById('order_comments');
        var paymentField = form.querySelector('input[name="payment_method"]:checked');

        var payload = {
            billing_first_name: form.elements['billing_first_name'].value,
            billing_last_name: form.elements['billing_last_name'].value,
            billing_email: form.elements['billing_email'].value,
            billing_phone: form.elements['billing_phone'].value,
            billing_company: form.elements['billing_company'].value,
            billing_country: form.elements['billing_country'].value,
            billing_address_1: form.elements['billing_address_1'].value,
            billing_address_2: form.elements['billing_address_2'].value,
            billing_postcode: form.elements['billing_postcode'].value,
            billing_city: form.elements['billing_city'].value,
            billing_state: stateField ? stateField.value : '',
            customer_note: noteField ? noteField.value : '',
            payment_method: paymentField ? paymentField.value : 'bacs',
            destination_country: destinationCountry(),
            terms: form.elements['terms'].checked,
            items: window.Shop.readCart().map(function (item) {
                return { id: item.id, quantity: item.qty };
            }),
        };

        function restoreButton() {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(payload),
        }).then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        }).then(function (result) {
            if (result.ok && result.data && result.data.success) {
                window.Shop.clearCart();
                window.location.href = result.data.redirect;
                return;
            }

            restoreButton();

            if (result.data && result.data.errors) {
                var messages = [];
                Object.keys(result.data.errors).forEach(function (field) {
                    result.data.errors[field].forEach(function (msg) {
                        messages.push('<p>' + window.Shop.escapeHtml(msg) + '</p>');
                    });
                });
                showCheckoutError(messages.join(''));
            } else {
                showCheckoutError('<p>' + window.Shop.escapeHtml(window.mmCheckoutLabels.genericError) + '</p>');
            }
        }).catch(function () {
            restoreButton();
            showCheckoutError('<p>' + window.Shop.escapeHtml(window.mmCheckoutLabels.genericError) + '</p>');
        });
    });
});
</script>
@endpush
