@extends('layouts.app')

@section('title', __('Contáctanos').' | '.config('app.name'))


@section('content')
    <div class="wd-page-content main-page-wrapper">

      
        <div class="wd-page-title page-title  page-title-default title-size-small title-design-default color-scheme-light"
            style="">
            <div class="wd-page-title-bg wd-fill">
                <img width="1920" height="410" src="/wp-content/uploads/2026/04/edc-hero-section-bg.jpg"
                    class="attachment-full size-full" alt="" decoding="async" fetchpriority="high" />
            </div>
            <div class="container">
                <h1 class="entry-title title">
                    {{ __('Contáctanos') }} </h1>


                <nav class="wd-breadcrumbs"><a href="../">{{ __('Inicio') }}</a><span class="wd-delimiter">•</span><span
                        class="wd-last">{{ __('Contáctanos') }}</span></nav>
            </div>
        </div>

        <main id="main-content" class="wd-content-layout content-layout-wrapper container" role="main">


            <div class="wd-content-area site-content">
                <article id="post-73" class="entry-content post-73 page type-page status-publish hentry">
                    <div data-elementor-type="wp-page" data-elementor-id="73" class="elementor elementor-73">
                        <div class="wd-negative-gap elementor-element elementor-element-6e896e5 e-flex e-con-boxed e-con e-parent"
                            data-id="6e896e5" data-element_type="container" data-e-type="container">
                            <div class="e-con-inner">
                                <div class="elementor-element elementor-element-2da4d08 e-con-full e-flex e-con e-child"
                                    data-id="2da4d08" data-element_type="container" data-e-type="container">
                                    <div class="elementor-element elementor-element-0cfd6c4 wd-width-100 elementor-widget elementor-widget-wd_title"
                                        data-id="0cfd6c4" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="wd_title.default">
                                        <div class="elementor-widget-container">
                                            <link rel="stylesheet" id="wd-section-title-css"
                                                href={{ asset('/wp-content/themes/woodmart/css/parts/el-section-title8833.css') }}
                                                type="text/css" media="all" />
                                            <div
                                                class="title-wrapper wd-set-mb reset-last-child wd-title-color-default wd-title-style-default wd-title-size-default text-left">


                                                <div class="liner-continer">
                                                    <h4 class="woodmart-title-container title wd-fontsize-l">{{ __('Estamos aquí para ayudarle') }}</h4>
                                                </div>

                                                <div class="title-after_title reset-last-child wd-fontsize-xs">
                                                    <p>{{ __('Si tiene alguna pregunta sobre nuestros productos, un pedido, un envío, una devolución o cualquier otro asunto relacionado con nuestros servicios, nuestro equipo de atención al cliente estará encantado de ayudarle.') }}</p>
                                                    <p>{{ __('Puede ponerse en contacto con nosotros a través de los siguientes medios:') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-e445546 e-con-full e-flex e-con e-child"
                                        data-id="e445546" data-element_type="container" data-e-type="container">
                                        <div class="elementor-element elementor-element-6140cbc wd-width-100 elementor-widget elementor-widget-wd_title"
                                            data-id="6140cbc" data-element_type="widget" data-e-type="widget"
                                            data-widget_type="wd_title.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="title-wrapper wd-set-mb reset-last-child wd-title-color-default wd-title-style-default wd-title-size-default text-left">


                                                    <div class="liner-continer">
                                                        <h4 class="woodmart-title-container title wd-fontsize-l">
                                                            {{ __('Datos de contacto') }}</h4>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-fb57b36 e-con-full e-flex e-con e-child"
                                            data-id="fb57b36" data-element_type="container" data-e-type="container">
                                            <div class="elementor-element elementor-element-00f504e elementor-widget__width-initial elementor-widget elementor-widget-wd_text_block"
                                                data-id="00f504e" data-element_type="widget" data-e-type="widget"
                                                data-widget_type="wd_text_block.default">
                                                <div class="elementor-widget-container">
                                                    <link rel="stylesheet" id="wd-text-block-css"
                                                        href={{ asset('/wp-content/themes/woodmart/css/parts/el-text-block8833.css') }}
                                                        type="text/css" media="all" />
                                                    <div class="wd-text-block reset-last-child text-left">

                                                        <p>{{ __('Correo electrónico:') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-a8d91a9 e-con-full e-flex e-con e-child"
                                                data-id="a8d91a9" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-13d93f0 elementor-widget elementor-widget-wd_text_block"
                                                    data-id="13d93f0" data-element_type="widget" data-e-type="widget"
                                                    data-widget_type="wd_text_block.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="wd-text-block reset-last-child text-left">

                                                            <p><a
                                                                    href="mailto:contatto@teccontainer.eu">contatto@teccontainer.eu</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if (filled(config('company.phone')))
                                            <div class="elementor-element e-con-full e-flex e-con e-child" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-widget__width-initial elementor-widget elementor-widget-wd_text_block" data-element_type="widget" data-e-type="widget" data-widget_type="wd_text_block.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="wd-text-block reset-last-child text-left">
                                                            <p>{{ __('Teléfono:') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element e-con-full e-flex e-con e-child" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-widget elementor-widget-wd_text_block" data-element_type="widget" data-e-type="widget" data-widget_type="wd_text_block.default">
                                                        <div class="elementor-widget-container">
                                                            <div class="wd-text-block reset-last-child text-left">
                                                                <p><a href="tel:{{ config('company.phone_href') }}">{{ config('company.phone') }}</a></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (filled(config('company.whatsapp')))
                                            <div class="elementor-element e-con-full e-flex e-con e-child" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-widget__width-initial elementor-widget elementor-widget-wd_text_block" data-element_type="widget" data-e-type="widget" data-widget_type="wd_text_block.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="wd-text-block reset-last-child text-left">
                                                            <p>{{ __('WhatsApp:') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element e-con-full e-flex e-con e-child" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-widget elementor-widget-wd_text_block" data-element_type="widget" data-e-type="widget" data-widget_type="wd_text_block.default">
                                                        <div class="elementor-widget-container">
                                                            <div class="wd-text-block reset-last-child text-left">
                                                                <p>
                                                                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', (string) config('company.whatsapp')) }}" target="_blank" rel="noopener noreferrer">
                                                                        {{ config('company.phone') ?: '+'.preg_replace('/\D+/', '', (string) config('company.whatsapp')) }}
                                                                    </a>
                                                                    — {{ __('Contactar por WhatsApp') }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="elementor-element elementor-element-1f385a8 e-con-full e-flex e-con e-child"
                                            data-id="1f385a8" data-element_type="container" data-e-type="container">
                                            <div class="elementor-element elementor-element-35eabb6 elementor-widget__width-initial elementor-widget elementor-widget-wd_text_block"
                                                data-id="35eabb6" data-element_type="widget" data-e-type="widget"
                                                data-widget_type="wd_text_block.default">
                                                <div class="elementor-widget-container">
                                                    <div class="wd-text-block reset-last-child text-left">

                                                        <p>{{ __('Dirección:') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-3943699 e-con-full e-flex e-con e-child"
                                                data-id="3943699" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-dd30907 elementor-widget elementor-widget-wd_text_block"
                                                    data-id="dd30907" data-element_type="widget" data-e-type="widget"
                                                    data-widget_type="wd_text_block.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="wd-text-block reset-last-child text-left">

                                                            <p>{{ __('Via Fieschi 1/7, 16121 Genova (GE), Italia') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-6f0c1ef wd-width-100 elementor-widget elementor-widget-wd_title"
                                        data-id="6f0c1ef" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="wd_title.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="title-wrapper wd-set-mb reset-last-child wd-title-color-default wd-title-style-default wd-title-size-default text-left">


                                                <div class="liner-continer">
                                                    <h4 class="woodmart-title-container title wd-fontsize-l">{{ __('Horario de atención') }}</h4>
                                                </div>

                                                <div class="title-after_title reset-last-child wd-fontsize-xs">
                                                    <p>{{ __('Nuestro servicio de atención al cliente está disponible en el siguiente horario:') }}</p>
                                                    <ul>
                                                        <li><strong>{{ __('Lunes a viernes:') }}</strong> 09:00 – 18:00</li>
                                                        <li><strong>{{ __('Sábados, domingos y festivos:') }}</strong> {{ __('Cerrado') }}
                                                        </li>
                                                    </ul>
                                                    <p>{{ __('Intentamos responder a todas las consultas en un plazo de') }}
                                                        <strong>{{ __('24 a 48 horas laborables') }}</strong>.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-1fb57e4 e-con-full e-flex e-con e-child"
                                    data-id="1fb57e4" data-element_type="container" data-e-type="container">
                                    <div class="elementor-element elementor-element-825ca20 wd-width-100 elementor-widget elementor-widget-wd_title"
                                        data-id="825ca20" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="wd_title.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="title-wrapper wd-set-mb reset-last-child wd-title-color-default wd-title-style-default wd-title-size-default text-left">


                                                <div class="liner-continer">
                                                    <h4 class="woodmart-title-container title wd-fontsize-l">
                                                        {{ __('Formulario de contacto') }}</h4>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-ad0080c fluentform-widget-submit-button-full-width elementor-widget elementor-widget-fluent-form-widget"
                                        data-id="ad0080c" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="fluent-form-widget.default">
                                        <div class="elementor-widget-container">

                                            <div class="fluentform-widget-wrapper fluentform-widget-align-default">


                                                <div class='fluentform ff-default fluentform_wrapper_3 ffs_default_wrap'>
                                                    @if (session('status'))
                                                        <div class="ff-message-success">{{ session('status') }}</div>
                                                    @endif
                                                    <form data-form_id="3" id="fluentform_3"
                                                        class="frm-fluent-form fluent_form_3 ff-el-form-top ff_form_instance_3_1 ffs_default"
                                                        data-form_instance="ff_form_instance_3_1" method="POST" action="{{ route('shop.contact.send') }}">
                                                        @csrf
                                                        @if ($errors->any())
                                                            <div class="ff-errors-in-stack">
                                                                <ul>
                                                                    @foreach ($errors->all() as $error)
                                                                        <li>{{ $error }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                        <fieldset
                                                            style="border: none!important;margin: 0!important;padding: 0!important;background-color: transparent!important;box-shadow: none!important;outline: none!important; min-inline-size: 100%;">
                                                            <legend class="ff_screen_reader_title"
                                                                style="display: block; margin: 0!important;padding: 0!important;height: 0!important;text-indent: -999999px;width: 0!important;overflow:hidden;">
                                                                {{ __('Formulario de contacto') }}</legend>
                                                            <div data-type="name-element" data-name="names"
                                                                class=" ff-field_container ff-name-field-wrapper">
                                                                <div class='ff-t-container'>
                                                                    <div class='ff-t-cell '>
                                                                        <div class='ff-el-group ff-el-form-top'>
                                                                            <div
                                                                                class="ff-el-input--label ff-el-is-required asterisk-right">
                                                                                <label for='ff_3_names_first_name_'
                                                                                    id='label_ff_3_names_first_name_'>{{ __('Nombre') }}</label>
                                                                            </div>
                                                                            <div class='ff-el-input--content'><input
                                                                                    type="text"
                                                                                    name="names[first_name]"
                                                                                    id="ff_3_names_first_name_"
                                                                                    class="ff-el-form-control"
                                                                                    placeholder="{{ __('Nombre') }}"
                                                                                    value="{{ old('names.first_name') }}"
                                                                                    aria-invalid="false"
                                                                                    aria-required=true></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class='ff-t-cell '>
                                                                        <div class='ff-el-group ff-el-form-top'>
                                                                            <div
                                                                                class="ff-el-input--label ff-el-is-required asterisk-right">
                                                                                <label for='ff_3_names_last_name_'
                                                                                    id='label_ff_3_names_last_name_'>{{ __('Apellidos') }}</label>
                                                                            </div>
                                                                            <div class='ff-el-input--content'><input
                                                                                    type="text" name="names[last_name]"
                                                                                    id="ff_3_names_last_name_"
                                                                                    class="ff-el-form-control"
                                                                                    placeholder="{{ __('Apellidos') }}"
                                                                                    value="{{ old('names.last_name') }}"
                                                                                    aria-invalid="false"
                                                                                    aria-required=true></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class='ff-el-group ff-el-form-top'>
                                                                <div
                                                                    class="ff-el-input--label ff-el-is-required asterisk-right">
                                                                    <label for='ff_3_email' id='label_ff_3_email'
                                                                        aria-label="{{ __('Correo electrónico') }}">{{ __('Correo electrónico') }}</label>
                                                                </div>
                                                                <div class='ff-el-input--content'><input type="email"
                                                                        name="email" id="ff_3_email"
                                                                        class="ff-el-form-control"
                                                                        placeholder="{{ __('correo@ejemplo.com') }}" data-name="email"
                                                                        value="{{ old('email') }}"
                                                                        aria-invalid="false" aria-required=true></div>
                                                            </div>
                                                            <div class='ff-el-group ff-el-form-top'>
                                                                <div
                                                                    class="ff-el-input--label ff-el-is-required asterisk-right">
                                                                    <label for='ff_3_subject' id='label_ff_3_subject'
                                                                        aria-label="{{ __('Asunto') }}">{{ __('Asunto') }}</label>
                                                                </div>
                                                                <div class='ff-el-input--content'><input type="text"
                                                                        name="subject" class="ff-el-form-control"
                                                                        placeholder="{{ __('¿En qué podemos ayudarte?') }}"
                                                                        data-name="subject" id="ff_3_subject"
                                                                        value="{{ old('subject') }}"
                                                                        aria-invalid="false" aria-required=true>
                                                                </div>
                                                            </div>
                                                            <div class='ff-el-group ff-el-form-top'>
                                                                <div
                                                                    class="ff-el-input--label ff-el-is-required asterisk-right">
                                                                    <label for='ff_3_message' id='label_ff_3_message'
                                                                        aria-label="{{ __('Mensaje') }}">{{ __('Mensaje') }}</label>
                                                                </div>
                                                                <div class='ff-el-input--content'>
                                                                    <textarea aria-required="true" aria-labelledby="label_ff_3_message" name="message" id="ff_3_message"
                                                                        class="ff-el-form-control" placeholder="{{ __('Escribe tu mensaje aquí...') }}" rows="5" cols="2"
                                                                        data-name="message">{{ old('message') }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class='ff-el-group    ff-el-input--content'>
                                                                <div class='ff-el-form-check ff-el-tc'><label
                                                                        aria-label="{{ __('Consiento que este sitio web almacene mi información enviada para que puedan responder a mi consulta.') }}"
                                                                        class='ff-el-form-check-label ff_tc_label'
                                                                        for='gdpr-agreement_3a90edae93adc615272434d5e2740f6d'><span
                                                                            class='ff_tc_checkbox'><input type="checkbox"
                                                                                name="gdpr-agreement"
                                                                                class="ff-el-form-check-input ff_gdpr_field"
                                                                                data-name="gdpr-agreement"
                                                                                id="gdpr-agreement_3a90edae93adc615272434d5e2740f6d"
                                                                                value='on' aria-invalid='false'
                                                                                aria-required=true></span>
                                                                        <div class='ff_t_c'>{{ __('Consiento que este sitio web almacene mi información enviada para que puedan responder a mi consulta.') }}
                                                                        </div>
                                                                    </label></div>
                                                            </div>
                                                            <div class='ff-el-group ff-text-left ff_submit_btn_wrapper'>
                                                                <button type="submit"
                                                                    class="ff-btn ff-btn-submit ff-btn-md ff_btn_style"
                                                                    aria-label="{{ __('Enviar') }}">{{ __('Enviar') }}</button>
                                                            </div>
                                                        </fieldset>
                                                    </form>
                                                    <div id='fluentform_3_errors'
                                                        class='ff-errors-in-stack ff_form_instance_3_1 ff-form-loading_errors ff_form_instance_3_1_errors'>
                                                    </div>
                                                </div>
                                       
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </article>



            </div>



           
        </main>

    </div>
@endsection
