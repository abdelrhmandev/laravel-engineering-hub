@extends('layouts.frontend.app')
@section('seo', $page->seo)

@push('head')
    <style>
        /* =====================================================
               CONTACT US - PAGE LEVEL RESPONSIVE FIXES
               No changes to master CSS
            ===================================================== */

        .contact-us-page,
        .contact-us-page * {
            box-sizing: border-box;
        }

        .contact-us-page {
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }

        /* ---------------- HERO ---------------- */

        .contact-us-page .hero__inner {
            min-width: 0;
        }

        .contact-us-page .hero__content {
            min-width: 0;
            max-width: 100%;
        }

        .contact-us-page .hero__heading--page {
            max-width: 700px;
            overflow-wrap: anywhere;
        }

        .contact-us-page .hero__heading-plain {
            max-width: 100%;
        }

        .contact-us-page .hero__breadcrumb {
            min-width: 0;
            max-width: 100%;
            flex-wrap: wrap;
            overflow-wrap: anywhere;
        }

        /* ---------------- CONTACT BLOCK ---------------- */

        .contact-us-page .contact-block {
            width: 100%;
            overflow: hidden;
        }

        .contact-us-page .contact-block__grid {
            width: 100%;
            min-width: 0;
        }

        .contact-us-page .contact-block__left,
        .contact-us-page .contact-block__form-wrap {
            min-width: 0;
            max-width: 100%;
        }

        /* Contact information */

        .contact-us-page .contact-block__info-card {
            min-width: 0;
            width: 100%;
        }

        .contact-us-page .contact-block__info-row {
            min-width: 0;
            grid-template-columns: 112px minmax(0, 1fr);
        }

        .contact-us-page .contact-block__info-label {
            min-width: 0;
        }

        .contact-us-page .contact-block__info-value {
            min-width: 0;
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .contact-us-page .contact-block__info-value a {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        /* Form */

        .contact-us-page .contact-block__form-wrap {
            width: 100%;
        }

        .contact-us-page .contact-block__form-grid {
            min-width: 0;
        }

        .contact-us-page .contact-block__field {
            min-width: 0;
            max-width: 100%;
            width: 100%;
        }

        /* Dubai office card */

        .contact-us-page .contact-block__uae-card {
            min-width: 0;
            overflow: hidden;
        }

        .contact-us-page .contact-block__uae-detail {
            overflow-wrap: anywhere;
        }

        /* Map */

        .contact-us-page .contact-block__map-wrap {
            width: 100%;
            min-width: 0;
        }

        .contact-us-page .contact-block__map {
            width: 100%;
            min-width: 0;
        }

        .contact-us-page .contact-block__map-overlay {
            max-width: calc(100% - 32px);
        }

        /* ---------------- TABLET ---------------- */

        @media (max-width: 900px) {

            .contact-us-page .hero--page {
                padding: 60px 0 64px;
            }

            .contact-us-page .hero__inner--spread {
                grid-template-columns: minmax(0, 1fr);
                gap: 28px;
                padding-left: 24px;
                padding-right: 24px;
            }

            .contact-us-page .hero__breadcrumb {
                justify-self: start;
                padding-bottom: 0;
            }

            .contact-us-page .contact-block {
                padding-top: 52px;
            }

            .contact-us-page .contact-block__grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 30px;
                padding-left: 24px;
                padding-right: 24px;
            }

            .contact-us-page .contact-block__heading {
                font-size: clamp(28px, 5vw, 36px);
            }

            .contact-us-page .contact-block__form-wrap {
                position: static;
                top: auto;
            }

            .contact-us-page .contact-block__map-wrap {
                padding-left: 24px;
                padding-right: 24px;
                padding-bottom: 52px;
            }

            .contact-us-page .contact-block__map {
                height: 320px;
            }
        }

        /* ---------------- MOBILE ---------------- */

        @media (max-width: 600px) {

            .contact-us-page .hero--page {
                padding: 48px 0 52px;
            }

            .contact-us-page .hero__inner--spread {
                padding-left: 20px;
                padding-right: 20px;
                gap: 24px;
            }

            .contact-us-page .hero__badge {
                margin-bottom: 20px;
                max-width: 100%;
                white-space: normal;
            }

            .contact-us-page .hero__heading--page {
                font-size: clamp(32px, 9vw, 44px);
                line-height: 1.12;
                min-height: 0;
                margin: 0;
            }

            .contact-us-page .hero__accent-bar {
                margin-top: 18px;
            }

            .contact-us-page .hero__breadcrumb {
                font-size: 12px;
                gap: 7px 9px;
            }

            .contact-us-page .contact-block {
                padding-top: 42px;
            }

            .contact-us-page .contact-block__grid {
                padding-left: 20px;
                padding-right: 20px;
                gap: 28px;
            }

            .contact-us-page .contact-block__heading {
                font-size: clamp(27px, 7vw, 32px);
                line-height: 1.12;
                margin-bottom: 14px;
            }

            .contact-us-page .contact-block__intro {
                font-size: 15px;
                line-height: 1.7;
                margin-bottom: 24px;
            }

            /* Stack contact labels above their values */

            .contact-us-page .contact-block__info-row {
                grid-template-columns: minmax(0, 1fr);
                gap: 6px;
                padding: 13px 14px;
                align-items: start;
            }

            .contact-us-page .contact-block__info-label {
                font-size: 10px;
                letter-spacing: .12em;
            }

            .contact-us-page .contact-block__info-value {
                font-size: 14px;
                line-height: 1.6;
            }

            .contact-us-page .contact-block__dept-heading {
                padding-left: 14px;
                padding-right: 14px;
            }

            .contact-us-page .contact-block__uae-card {
                padding: 24px 20px;
                border-radius: 18px;
            }

            .contact-us-page .contact-block__uae-title {
                font-size: 18px;
            }

            .contact-us-page .contact-block__uae-detail {
                font-size: 14px;
            }

            /* Form */

            .contact-us-page .contact-block__form-wrap {
                padding: 10px 10px 24px;
                border-radius: 20px;
            }

            .contact-us-page .contact-block__form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .contact-us-page .contact-block__submit {
                width: 100%;
                max-width: 100%;
            }

            /* Map */

            .contact-us-page .contact-block__map-wrap {
                margin-top: 28px;
                padding: 0 20px 44px;
            }

            .contact-us-page .contact-block__map {
                height: 280px;
                border-radius: 18px;
            }

            .contact-us-page .contact-block__map-overlay {
                left: 12px;
                bottom: 12px;
                max-width: calc(100% - 24px);
                padding: 14px 16px;
                border-radius: 12px;
            }

            .contact-us-page .contact-block__map-address {
                font-size: 13px;
            }
        }

        /* ---------------- SMALL MOBILE ---------------- */

        @media (max-width: 380px) {

            .contact-us-page .hero__inner--spread {
                padding-left: 16px;
                padding-right: 16px;
            }

            .contact-us-page .hero__heading--page {
                font-size: 32px;
            }

            .contact-us-page .contact-block__grid {
                padding-left: 16px;
                padding-right: 16px;
            }

            .contact-us-page .contact-block__info-card {
                padding: 5px;
            }

            .contact-us-page .contact-block__info-row {
                padding: 12px 10px;
            }

            .contact-us-page .contact-block__form-wrap {
                padding: 8px 8px 20px;
            }

            .contact-us-page .contact-block__map-wrap {
                padding-left: 16px;
                padding-right: 16px;
            }
        }
    </style>
@endpush

@section('content')

    <div class="contact-us-page">

        <section id="top" class="hero hero--page" aria-label="Page hero">

            <div class="tb-mesh hero__mesh hero__mesh--a" aria-hidden="true"></div>
            <div class="tb-mesh2 hero__mesh hero__mesh--b" aria-hidden="true"></div>
            <div class="hero__grid-overlay" aria-hidden="true"></div>

            <div class="hero__inner hero__inner--spread">

                <div class="hero__content">

                    <div class="hero__badge" data-hero-reveal>
                        <span class="hero__badge-dot" aria-hidden="true"></span>
                        {{ $page->translate->title ?? '' }}
                    </div>

                    @php
                        $subtitle = $page->translate->sub_title ?? '';

                        $plain = strip_tags(preg_replace('/<em\b[^>]*>.*?<\/em>/is', '', $subtitle));

                        preg_match('/<em\b[^>]*>(.*?)<\/em>/is', $subtitle, $matches);

                        $accent = strip_tags($matches[1] ?? '');

                        $fullText = trim(strip_tags($subtitle));
                    @endphp

                    <h1 class="hero__heading hero__heading--page" style="max-width:700px" id="hero-heading">

                        <span class="hero__heading-plain" data-tw-plain="{{ $plain }}"
                            data-tw-accent="{{ $accent }}" aria-label="{{ $fullText }}">

                            <span class="hero__tw-plain">{{ $plain }}</span>
                            <em class="hero__tw-accent">{{ $accent }}</em>

                        </span>

                        <noscript>
                            <span>{{ $plain }}</span>
                            <em class="hero__heading-accent">{{ $accent }}</em>
                        </noscript>

                        <span class="hero__caret" aria-hidden="true"></span>

                    </h1>

                    <div class="hero__accent-bar" aria-hidden="true"></div>

                </div>

                <nav class="hero__breadcrumb" aria-label="Breadcrumb">

                    <a href="{{ route('home') }}" class="hero__breadcrumb-link">
                        {{ __('Home') }}
                    </a>

                    <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>

                    @if ($page->parent)
                        <a title="{{ $page->parent->translate->title ?? '' }}"
                            href="{{ route('pages.show', $page->parent->translate->slug) }}" class="hero__breadcrumb-link">
                            {{ $page->parent->translate->title ?? '' }}
                        </a>

                        <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>
                    @endif

                    <span class="hero__breadcrumb-current" aria-current="page">
                        {{ $page->translate->title ?? '' }}
                    </span>

                </nav>

            </div>

        </section>

        @include('partials.frontend.blocks', ['page' => $page])

    </div>

@endsection
