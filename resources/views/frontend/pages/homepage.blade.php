@extends('layouts.frontend.app')
@section('seo', $page->seo)
@push('head')
    <style>
        /* Home Hero Responsive Fix */
        @media (max-width: 1024px) {
            .home-page .hero__cta-row {
                flex-direction: column;
                align-items: stretch;
                gap: 24px;
                width: 100%;
            }

            /* Keep both buttons in one row */
            .home-page .hero__ctas {
                display: flex;
                flex-direction: row;
                width: 100%;
                gap: 12px;
            }

            .home-page .hero__ctas a {
                flex: 1;
                min-width: 0;
                justify-content: center;
                text-align: center;
                box-sizing: border-box;
                padding: 14px 10px;
                font-size: 14px;
            }

            /* Keep both statistics in one row */
            .home-page .hero__stats {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
                gap: 12px;
            }

            .home-page .hero__stat-card {
                min-width: 0;
                box-sizing: border-box;
                text-align: center;
            }

            .home-page .hero--home {
                padding-bottom: 48px;
            }
        }

        @media (max-width: 480px) {
            .home-page .hero__ctas {
                gap: 8px;
            }

            .home-page .hero__ctas a {
                padding: 12px 6px;
                font-size: 12px;
            }

            .home-page .hero__stats {
                gap: 8px;
            }

            .home-page .hero__stat-card {
                padding: 12px 6px;
            }
        }

        /* Home page only: contact block mobile fixes */
        .home-page .contact-block__grid>* {
            min-width: 0;
        }

        .home-page .contact-block__info-value,
        .home-page .contact-block__uae-detail,
        .home-page .contact-block__map-address {
            overflow-wrap: anywhere;
        }

        @media (max-width: 900px) {
            .home-page .contact-block__grid {
                grid-template-columns: minmax(0, 1fr);
                padding: 0 20px;
            }

            .home-page .contact-block__intro {
                max-width: none;
            }

            .home-page .contact-block__info-row {
                grid-template-columns: 96px minmax(0, 1fr);
                gap: 12px;
                padding: 14px;
            }

            .home-page .contact-block__uae-card {
                padding: 24px 22px;
            }

            .home-page .contact-block__form-wrap {
                padding: 10px 10px 28px;
                border-radius: 20px;
            }

            .home-page .contact-block__form-inner {
                padding: 0 14px;
            }

            .home-page .contact-block__field {
                font-size: 16px;
            }

            .home-page .contact-block__submit {
                width: 100%;
            }

            .home-page .contact-block__map-wrap {
                margin-top: 24px;
                padding: 0 20px 52px;
            }

            .home-page .contact-block__map-overlay {
                left: 12px;
                right: 12px;
                bottom: 12px;
                max-width: none;
                padding: 12px 16px;
                border-radius: 14px;
            }
        }

        @media (max-width: 600px) {
            .home-page .contact-block__info-row {
                grid-template-columns: minmax(0, 1fr);
                gap: 4px;
            }
        }

        @media (max-width: 480px) {
            .home-page .contact-block__heading {
                font-size: 28px;
            }

            .home-page .contact-block__form-title {
                font-size: 20px;
            }

            .home-page .contact-block__map {
                height: 260px;
            }
        }
    </style>
@endpush
@section('content')
    <div class="home-page">
        @include('partials.frontend.blocks', ['page' => $page])
    </div>
@endsection
