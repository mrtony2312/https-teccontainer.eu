@extends('layouts.app')

@section('title', __('Pedido recibido')." #{$order->order_number} | ".config('app.name'))
@section('robots', 'noindex, follow')
@section('body_class', 'woocommerce-order-received page')

@push('styles')
    <style>
        .tc-payment-box { margin: 24px 0 32px; padding: 20px; border: 2px solid #b5542e; border-radius: 8px; background: #fffaf6; }
        .tc-payment-box h2 { margin-top: 0; }
        .tc-bank-table th { width: 40%; }
        .tc-copy { word-break: break-all; user-select: all; }
        .tc-payment-note { font-size: 13px; color: #555; }
        .tc-receipt-form { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .tc-receipt-form label { width: 100%; font-weight: 600; margin: 0; }
        .tc-receipt-form input[type="file"] { flex: 1 1 260px; }
    </style>
@endpush

@section('content')
    <div class="wd-page-content main-page-wrapper">
        <main id="main-content" class="wd-content-layout content-layout-wrapper container" role="main">
            <div class="wd-content-area site-content">
                <article class="entry-content page type-page status-publish hentry">
                    <div class="woocommerce">
                        <p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received">
                            {{ __('¡Gracias! Tu pedido ha sido recibido correctamente.') }}
                        </p>

                        <ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">
                            <li class="woocommerce-order-overview__order order">
                                {{ __('Número de pedido:') }} <strong>{{ $order->order_number }}</strong>
                            </li>
                            <li class="woocommerce-order-overview__date date">
                                {{ __('Fecha:') }} <strong>{{ $order->created_at->format('d/m/Y') }}</strong>
                            </li>
                            <li class="woocommerce-order-overview__email email">
                                {{ __('Correo electrónico:') }} <strong>{{ $order->billing_email }}</strong>
                            </li>
                            <li class="woocommerce-order-overview__total total">
                                {{ __('Total:') }} <strong>{{ number_format((float) $order->total, 2, ',', '.') }} &euro;</strong>
                            </li>
                            <li class="woocommerce-order-overview__payment-method method">
                                {{ __('Método de pago:') }} <strong>{{ __('Transferencia bancaria directa') }}</strong>
                            </li>
                        </ul>

                        @php($bank = \App\Models\BankAccount::details())
                        <section id="payment-instructions" class="tc-payment-box">
                            @if ($order->requiresShippingQuote())
                                <h2>{{ __('Datos para la transferencia bancaria') }}</h2>
                                <p>{{ __('Su pedido incluye un producto cuyo transporte se presupuesta aparte. Le enviaremos por correo electrónico el coste y el plazo de entrega. No realice la transferencia hasta haber recibido y aceptado este presupuesto; si no lo acepta, el pedido se anula sin coste.') }}</p>
                            @else
                                <h2>{{ __('Realice ahora la transferencia bancaria') }}</h2>
                                <p>{{ __('Para confirmar su pedido, realice ya una transferencia del importe total a la cuenta indicada a continuación, con el número de pedido como concepto. Después, envíenos el justificante con el formulario de abajo.') }}</p>
                            @endif

                            @if (filled($bank['iban']))
                                <table class="shop_table tc-bank-table">
                                    <tbody>
                                        @if (filled($bank['holder']))
                                            <tr><th>{{ __('Titular de la cuenta') }}</th><td><strong>{{ $bank['holder'] }}</strong></td></tr>
                                        @endif
                                        <tr><th>{{ __('IBAN') }}</th><td><strong class="tc-copy">{{ $bank['iban'] }}</strong></td></tr>
                                        @if (filled($bank['bic']))
                                            <tr><th>{{ __('BIC / SWIFT') }}</th><td><strong>{{ $bank['bic'] }}</strong></td></tr>
                                        @endif
                                        @if (filled($bank['name']))
                                            <tr><th>{{ __('Banco') }}</th><td>{{ $bank['name'] }}</td></tr>
                                        @endif
                                        <tr><th>{{ __('Tipo de transferencia') }}</th><td><strong>{{ __('Transferencia instantánea') }}</strong></td></tr>
                                        @unless ($order->requiresShippingQuote())
                                            <tr><th>{{ __('Importe') }}</th><td><strong>{{ number_format((float) $order->total, 2, ',', '.') }} &euro;</strong></td></tr>
                                        @endunless
                                        <tr><th>{{ __('Concepto') }}</th><td><strong class="tc-copy">{{ $order->order_number }}</strong></td></tr>
                                    </tbody>
                                </table>
                                <p class="tc-payment-note">{{ __('Utilice una transferencia instantánea cuando su banco lo permita, e indique el número de pedido como concepto.') }}</p>
                                <p class="tc-payment-note">{{ __('El titular de la cuenta indicada es el único beneficiario legalmente autorizado a recibir los pagos de los pedidos realizados en este sitio web. No realice transferencias a ninguna otra cuenta.') }}</p>
                            @else
                                <p>{{ __('Le enviaremos los datos bancarios por correo electrónico.') }}</p>
                            @endif

                            <h3 id="payment-receipt">{{ __('Envíe el justificante de la transferencia') }}</h3>

                            @if (session('receipt_uploaded'))
                                <p class="woocommerce-notice woocommerce-notice--success" role="status">{{ __('¡Gracias! Hemos recibido su justificante. Comprobaremos el pago y le confirmaremos el pedido por correo electrónico.') }}</p>
                            @elseif ($order->hasPaymentReceipt())
                                <p>{{ __('Ya hemos recibido un justificante para este pedido. Puede enviar otro si es necesario.') }}</p>
                            @endif

                            @error('receipt')
                                <p class="woocommerce-error" role="alert">{{ $message }}</p>
                            @enderror

                            <form method="POST" action="{{ route('shop.order-confirmation.receipt', $order->order_number) }}#payment-receipt" enctype="multipart/form-data" class="tc-receipt-form">
                                @csrf
                                <label for="receipt">{{ __('Justificante (PDF o foto, máx. 10 MB)') }}</label>
                                <input type="file" id="receipt" name="receipt" accept="application/pdf,image/*" required>
                                <button type="submit" class="button">{{ __('Enviar justificante') }}</button>
                            </form>
                        </section>

                        <h2>{{ __('Detalles del pedido') }}</h2>
                        <table class="shop_table woocommerce-checkout-review-order-table">
                            <thead>
                                <tr>
                                    <th class="product-name">{{ __('Producto') }}</th>
                                    <th class="product-total">{{ __('Subtotal') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr class="cart_item">
                                        <td class="product-name" data-title="{{ __('Producto') }}">
                                            {{ $item->product_name }} <strong class="product-quantity">&times; {{ $item->quantity }}</strong>
                                        </td>
                                        <td class="product-total" data-title="{{ __('Subtotal') }}">
                                            <span class="woocommerce-Price-amount amount">{{ number_format((float) $item->line_total, 2, ',', '.') }} &euro;</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>{{ __('Subtotal') }}</th>
                                    <td><span class="woocommerce-Price-amount amount">{{ number_format((float) $order->subtotal, 2, ',', '.') }} &euro;</span></td>
                                </tr>
                                <tr>
                                    <th>{{ __('Envío') }}</th>
                                    <td>
                                        @if ($order->requiresShippingQuote())
                                            {{ __('A presupuestar') }}
                                        @else
                                            {{ number_format((float) $order->shipping_total, 2, ',', '.') }} €
                                        @endif
                                    </td>
                                </tr>
                                <tr class="order-total">
                                    <th>{{ __('Total') }}</th>
                                    <td><strong><span class="woocommerce-Price-amount amount">{{ number_format((float) $order->total, 2, ',', '.') }} &euro;</span></strong></td>
                                </tr>
                            </tfoot>
                        </table>

                        <p style="margin-top:24px;">
                            <a href="{{ route('shop.index') }}" class="button">{{ __('Seguir comprando') }}</a>
                        </p>
                    </div>
                </article>
            </div>
        </main>
    </div>
@endsection
