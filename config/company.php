<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Company identity — Container Rubiera Service Srl (CRS Srl)
    |--------------------------------------------------------------------------
    */

    'name' => env('COMPANY_NAME', 'Container Rubiera Service Srl'),

    'short_name' => env('COMPANY_SHORT_NAME', 'CRS Srl'),

    'legal_form' => env('COMPANY_LEGAL_FORM', 'Società a Responsabilità Limitata (Srl)'),

    'display_name' => env('COMPANY_DISPLAY_NAME', 'Container Rubiera Service Srl (CRS Srl)'),

    'vat' => env('COMPANY_VAT', '02232141206'),

    'vat_label' => env('COMPANY_VAT_LABEL', 'Partita IVA'),

    'address' => [
        'street' => env('COMPANY_STREET', 'Via Andrea Costa 16'),
        'city' => env('COMPANY_CITY', 'Castel Maggiore (BO)'),
        'postal_code' => env('COMPANY_POSTAL_CODE', '40013'),
        'region' => env('COMPANY_REGION', 'Emilia-Romagna'),
        'country' => env('COMPANY_COUNTRY', 'Italia'),
        'country_code' => env('COMPANY_COUNTRY_CODE', 'IT'),
        'full' => env(
            'COMPANY_ADDRESS_FULL',
            'Via Andrea Costa 16, 40013 Castel Maggiore (BO) — Italia'
        ),
    ],

    'email' => env('COMPANY_EMAIL', env('MAIL_FROM_ADDRESS', 'info@containerrubieraservice.it')),

    'phone' => env('COMPANY_PHONE', ''),

    'phone_href' => env('COMPANY_PHONE_HREF', env('COMPANY_PHONE', '')),

    'phone_e164' => env('COMPANY_PHONE_E164', env('COMPANY_PHONE_HREF', env('COMPANY_PHONE', ''))),

    'whatsapp' => env('COMPANY_WHATSAPP', ''),

    'website' => env('COMPANY_WEBSITE', 'https://www.containerrubieraservice.it'),

    'activity' => env(
        'COMPANY_ACTIVITY',
        'Vendita e noleggio di containers marittimi, ufficio, magazzino, edili, monoblocchi, moduli igienici, agricoli, box auto e containers personalizzati.'
    ),

];
