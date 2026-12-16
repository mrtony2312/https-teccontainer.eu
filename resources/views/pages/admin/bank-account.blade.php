@extends('layouts.app')

@section('title', __('Cuenta bancaria').' | '.config('app.name'))
@section('robots', 'noindex, nofollow')
@section('body_class', 'woocommerce-account page')

@push('styles')
    <style>
        .tc-admin-box { max-width: 720px; margin: 0 auto 40px; }
        .tc-admin-box .form-row { margin-bottom: 16px; }
        .tc-admin-box label { display: block; font-weight: 600; margin-bottom: 6px; }
        .tc-admin-box input[type="text"] { width: 100%; }
        .tc-admin-actions { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; margin-top: 8px; }
        .tc-admin-delete { background: #8a1f11; border-color: #8a1f11; color: #fff; }
        .tc-admin-preview { margin-top: 24px; padding: 16px; background: #fffaf6; border: 1px solid #e6d2c4; border-radius: 8px; }
        .tc-admin-preview code { word-break: break-all; }
    </style>
@endpush

@section('content')
    <div class="wd-page-content main-page-wrapper">
        <div class="wd-page-title page-title page-title-default title-size-small title-design-default color-scheme-light">
            <div class="wd-page-title-bg wd-fill">
                <img width="1920" height="410" src="{{ asset('wp-content/uploads/2026/04/edc-hero-section-bg.jpg') }}"
                    class="attachment-full size-full" alt="" decoding="async" fetchpriority="high" />
            </div>
            <div class="container">
                <h1 class="entry-title title">{{ __('Cuenta bancaria') }}</h1>
                <nav class="wd-breadcrumbs">
                    <a href="{{ route('home') }}">{{ __('Inicio') }}</a><span class="wd-delimiter">•</span>
                    <a href="{{ route('shop.my-account') }}">{{ __('Mi cuenta') }}</a><span class="wd-delimiter">•</span>
                    <span class="wd-last">{{ __('Cuenta bancaria') }}</span>
                </nav>
            </div>
        </div>

        <main id="main-content" class="wd-content-layout content-layout-wrapper container wd-builder-off" role="main">
            <div class="wd-content-area site-content">
                <article class="entry-content page type-page status-publish hentry">
                    <div class="woocommerce tc-admin-box">
                        <div class="woocommerce-notices-wrapper">
                            @if (session('status'))
                                <p class="woocommerce-message" role="status">{{ session('status') }}</p>
                            @endif
                            @if ($errors->any())
                                <ul class="woocommerce-error" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <p>{{ __('Esta cuenta se muestra a los clientes en la página de confirmación del pedido y en el correo de confirmación, para que puedan hacer la transferencia.') }}</p>

                        <form method="POST" action="{{ route('admin.bank-account.update') }}">
                            @csrf
                            @method('PUT')

                            <p class="form-row">
                                <label for="holder">{{ __('Titular de la cuenta') }}</label>
                                <input type="text" id="holder" name="holder" class="input-text" value="{{ old('holder', $details['holder']) }}" autocomplete="organization">
                            </p>

                            <p class="form-row">
                                <label for="iban">{{ __('IBAN') }} <span class="required" aria-hidden="true">*</span></label>
                                <input type="text" id="iban" name="iban" class="input-text" value="{{ old('iban', $details['iban']) }}" required autocomplete="off">
                            </p>

                            <p class="form-row">
                                <label for="bic">{{ __('BIC / SWIFT') }}</label>
                                <input type="text" id="bic" name="bic" class="input-text" value="{{ old('bic', $details['bic']) }}" autocomplete="off">
                            </p>

                            <p class="form-row">
                                <label for="bank_name">{{ __('Banco') }}</label>
                                <input type="text" id="bank_name" name="bank_name" class="input-text" value="{{ old('bank_name', $details['name']) }}" autocomplete="organization">
                            </p>

                            <div class="tc-admin-actions">
                                <button type="submit" class="button">{{ __('Guardar cuenta bancaria') }}</button>
                                <a href="{{ route('shop.my-account') }}" class="button">{{ __('Volver a mi cuenta') }}</a>
                            </div>
                        </form>

                        @if ($fromDatabase)
                            <form method="POST" action="{{ route('admin.bank-account.destroy') }}" class="tc-admin-actions" onsubmit="return confirm(@json(__('¿Eliminar la cuenta bancaria? Los clientes dejarán de ver el IBAN hasta que añada otra.')));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button tc-admin-delete">{{ __('Eliminar cuenta bancaria') }}</button>
                            </form>
                        @elseif (filled($details['iban']))
                            <p class="tc-admin-preview">{{ __('Ahora mismo se muestra el IBAN definido en el servidor (.env). Al guardar aquí, esa cuenta pasará a gestionarse desde esta página.') }}</p>
                        @endif

                        @if (filled($details['iban']))
                            <div class="tc-admin-preview">
                                <h2>{{ __('Vista previa para el cliente') }}</h2>
                                @if (filled($details['holder']))
                                    <p><strong>{{ __('Titular de la cuenta') }}:</strong> {{ $details['holder'] }}</p>
                                @endif
                                <p><strong>{{ __('IBAN') }}:</strong> <code>{{ $details['iban'] }}</code></p>
                                @if (filled($details['bic']))
                                    <p><strong>{{ __('BIC / SWIFT') }}:</strong> {{ $details['bic'] }}</p>
                                @endif
                                @if (filled($details['name']))
                                    <p><strong>{{ __('Banco') }}:</strong> {{ $details['name'] }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            </div>
        </main>
    </div>
@endsection
