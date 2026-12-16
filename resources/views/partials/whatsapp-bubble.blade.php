@php
    $whatsapp = preg_replace('/\D+/', '', (string) config('company.whatsapp'));
    $phone = (string) config('company.phone');
@endphp

@if (filled($whatsapp))
    <a href="https://wa.me/{{ $whatsapp }}"
        class="tc-whatsapp-bubble"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="{{ __('Contactar por WhatsApp') }}{{ filled($phone) ? ' — '.$phone : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="28" height="28" aria-hidden="true" focusable="false">
            <path fill="#fff" d="M16.01 3C9.39 3 4.02 8.36 4.02 14.97c0 2.1.55 4.15 1.6 5.96L4 29l8.27-1.57a12.9 12.9 0 0 0 3.74.55h.01c6.62 0 11.99-5.36 11.99-11.97C28.01 8.36 22.63 3 16.01 3zm6.98 16.93c-.3.84-1.74 1.54-2.42 1.64-.62.09-1.4.13-2.26-.14-.52-.16-1.19-.39-2.05-.76-3.6-1.56-5.94-5.18-6.12-5.42-.18-.24-1.46-1.94-1.46-3.7 0-1.76.92-2.62 1.25-2.98.33-.36.72-.45.96-.45h.7c.22 0 .52-.08.81.62.3.72 1.02 2.49 1.11 2.67.09.18.15.39.03.63-.12.24-.18.39-.36.6-.18.21-.38.47-.54.63-.18.18-.36.37-.15.72.21.36.93 1.53 2 2.48 1.37 1.22 2.53 1.6 2.89 1.78.36.18.57.15.78-.09.21-.24.9-1.05 1.14-1.41.24-.36.48-.3.81-.18.33.12 2.1.99 2.46 1.17.36.18.6.27.69.42.09.15.09.87-.21 1.71z"/>
        </svg>
    </a>

    <style>
        .tc-whatsapp-bubble {
            position: fixed;
            right: 18px;
            bottom: 22px;
            z-index: 9999;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #25d366;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tc-whatsapp-bubble:hover,
        .tc-whatsapp-bubble:focus-visible {
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.28);
            color: #fff;
        }
        @media (max-width: 768px) {
            .tc-whatsapp-bubble {
                right: 14px;
                bottom: 72px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .tc-whatsapp-bubble {
                transition: none;
            }
        }
    </style>
@endif
