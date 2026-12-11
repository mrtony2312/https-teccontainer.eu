<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Company identity — Tec Container Srl
    |--------------------------------------------------------------------------
    */

    'name' => env('COMPANY_NAME', 'Tec Container Srl'),

    'short_name' => env('COMPANY_SHORT_NAME', 'Tec Container'),

    'legal_form' => env('COMPANY_LEGAL_FORM', 'Società a Responsabilità Limitata (Srl)'),

    'display_name' => env('COMPANY_DISPLAY_NAME', 'Tec Container Srl'),

    'vat' => env('COMPANY_VAT', '02877170106'),

    'vat_label' => env('COMPANY_VAT_LABEL', 'Partita IVA'),

    'address' => [
        'street' => env('COMPANY_STREET', 'Via Fieschi 1/7'),
        'city' => env('COMPANY_CITY', 'Genova (GE)'),
        'postal_code' => env('COMPANY_POSTAL_CODE', '16121'),
        'region' => env('COMPANY_REGION', 'Liguria'),
        'country' => env('COMPANY_COUNTRY', 'Italia'),
        'country_code' => env('COMPANY_COUNTRY_CODE', 'IT'),
        'full' => env(
            'COMPANY_ADDRESS_FULL',
            'Via Fieschi 1/7, 16121 Genova (GE) — Italia'
        ),
    ],

    'email' => env('COMPANY_EMAIL', 'contatto@teccontainer.eu'),

    'phone' => env('COMPANY_PHONE', ''),

    'phone_href' => env('COMPANY_PHONE_HREF', env('COMPANY_PHONE', '')),

    'phone_e164' => env('COMPANY_PHONE_E164', env('COMPANY_PHONE_HREF', env('COMPANY_PHONE', ''))),

    'whatsapp' => env('COMPANY_WHATSAPP', ''),

    'website' => env('COMPANY_WEBSITE', 'https://teccontainer.eu'),

    'activity' => env(
        'COMPANY_ACTIVITY',
        'Vendita di materiali da costruzione, prodotti da giardino, pergole, piscine, generatori, rimorchi e attrezzature professionali.'
    ),

];
