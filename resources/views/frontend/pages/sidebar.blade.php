@extends('layouts.frontend.app')
@section('seo', $page->seo)

@push('head')
    <style>
        /* Company Structure - Responsive Horizontal Scroll */
        @media (max-width: 1024px) {

            .org-block__inner {
                width: 100%;
                overflow: visible;
            }

            /* Keep heading centered and stationary */
            .org-block__header {
                width: 100%;
                text-align: center;
                position: relative;
                z-index: 2;
            }

            .org-block__heading {
                width: 100%;
                text-align: center;
                margin-inline: auto;
            }

            /* Only the organizational chart scrolls */
            .org-block__tree {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
                overscroll-behavior-x: contain;
            }

            .org-block__tree .org-tree {
                width: max-content;
                min-width: 100%;
            }

            .org-tree__branches {
                width: max-content;
                min-width: 100%;
            }

        }

        /* Scoped to this page only */
        @media (max-width: 1024px) {
            .cp-page .hero__inner--spread {
                grid-template-columns: 1fr;
                align-items: start;
                gap: 24px;
            }

            .cp-page .hero__breadcrumb {
                justify-self: start;
                padding-bottom: 0;
            }
        }

        @media (max-width: 768px) {
            .cp-page .hero__heading--page {
                max-width: 100%;
                min-height: 0;
            }

            .cp-page .content-page-wrap.has-sidebar {
                grid-template-columns: 1fr;
            }

            /* Sidebar: normal block above content, chips instead of a tall list */
            .cp-page .content-sidebar {
                position: static;
                top: auto;
                z-index: auto;
                width: 100%;
            }

            .cp-page .content-sidebar__nav {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 6px;
                padding: 8px;
                border-radius: 16px;
            }

            .cp-page .content-sidebar__row {
                padding: 9px 14px;
                gap: 8px;
                border-radius: 100px;
            }

            .cp-page .content-sidebar__arrow,
            .cp-page .content-sidebar__bar {
                display: none;
            }

            .cp-page .content-sidebar__promo {
                margin-top: 12px;
                padding: 20px;
            }

            .cp-page .about-content__h2 {
                font-size: 26px;
            }

            .cp-page .about-content__lead {
                font-size: 16px;
                margin-bottom: 28px;
            }

            .cp-page .about-vm-card {
                padding: 22px 20px;
            }

            .cp-page .about-vm-card__text {
                font-size: 15.5px;
            }

            .cp-page .about-sol-row {
                padding: 14px;
            }

            .cp-page .about-sol-row__title {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .cp-page .hero--page {
                padding: 48px 0 56px;
            }

            .cp-page .hero__inner {
                padding: 0 16px;
            }

            .cp-page .hero__heading--page {
                font-size: 30px;
            }

            .cp-page .hero__badge {
                font-size: 11.5px;
            }

            .cp-page .content-page-wrap.has-sidebar {
                padding: 28px 16px 48px;
            }

            .cp-page .content-sidebar__label {
                font-size: 13px;
            }

            .cp-page .content-sidebar__num {
                display: none;
            }
        }

        /* Prevent horizontal scroll from block content */
        .cp-page .content-page-body img,
        .cp-page .content-page-body iframe,
        .cp-page .content-page-body video {
            max-width: 100%;
            height: auto;
        }

        .cp-page .content-page-body table {
            display: block;
            max-width: 100%;
            overflow-x: auto;
        }

        .cp-page .content-page-body {
            overflow-wrap: anywhere;
        }

        .cp-page .hero__heading--page {
            max-width: 700px;
        }

        @media (max-width: 768px) {
            .cp-page .hero__heading--page {
                max-width: 100%;
            }
        }
    </style>
@endpush
@section('content')
    <div class="cp-page">

        <section id="top" class="hero hero--page" aria-label="Page hero">

            <div class="tb-mesh hero__mesh hero__mesh--a" aria-hidden="true"></div>
            <div class="tb-mesh2 hero__mesh hero__mesh--b" aria-hidden="true"></div>
            <div class="hero__grid-overlay" aria-hidden="true"></div>

            <div class="hero__inner hero__inner--spread">

                <div class="hero__content">

                    <div class="hero__badge" data-hero-reveal>
                        <span class="hero__badge-dot" aria-hidden="true"></span>
                        {{ $page->translate->title }}
                    </div>

                    @php
                        $subtitle = $page->translate->sub_title ?? '';

                        // Text before <em>
                        $plain = strip_tags(preg_replace('/<em\b[^>]*>.*?<\/em>/is', '', $subtitle));

                        // Text inside <em>
                        preg_match('/<em\b[^>]*>(.*?)<\/em>/is', $subtitle, $matches);
                        $accent = strip_tags($matches[1] ?? '');

                        // Full text without HTML
                        $fullText = trim(strip_tags($subtitle));
                    @endphp

                    <h1 class="hero__heading hero__heading--page" id="hero-heading">

                        <span class="hero__heading-plain" data-tw-plain="{{ $plain }}"
                            data-tw-accent="{{ $accent }}" aria-label="{{ $fullText }}">
                            <span class="hero__tw-plain">{{ $plain }}</span>
                            <em class="hero__tw-accent">{{ $accent }}</em>
                        </span>

                        <noscript>
                            <span>{{ $plain }}</span>
                            <em class="hero__heading-accent"> {{ $accent }}</em>
                        </noscript>

                        <span class="hero__caret" aria-hidden="true"></span>

                    </h1>

                    <div class="hero__accent-bar" aria-hidden="true"></div>

                </div>

                <nav class="hero__breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hero__breadcrumb-link">{{ __('home') }}</a>
                    <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>

                    @if ($page->parent)
                        <a href="#" class="hero__breadcrumb-link">{{ $page->parent->translate->title ?? '' }}</a>
                        <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>
                    @endif

                    <span class="hero__breadcrumb-current" aria-current="page">{{ $page->translate->title ?? '' }}</span>
                </nav>

            </div>

        </section>

        <div class="content-page-wrap has-sidebar">

            <aside class="content-sidebar">

                <nav class="content-sidebar__nav" aria-label="Section navigation">

                    @foreach ($data['sidebarChildPages'] as $value)
                        @php($isActive = $value->translate->slug === $page->translate->slug)
                        <a href="{{ route('pages.show', $value->translate->slug) }}" @class([
                            'tb-side-row content-sidebar__row',
                            'content-sidebar__row--active' => $isActive,
                        ])
                            @if ($isActive) aria-current="page" @endif>
                            <span class="content-sidebar__bar" aria-hidden="true"></span>
                            <span class="tb-side-num content-sidebar__num">
                                {{ sprintf('%02d', $loop->iteration) }}
                            </span>
                            <span class="tb-side-label content-sidebar__label">
                                {{ $value->translate->title }}
                            </span>
                            <span class="tb-side-arrow content-sidebar__arrow" aria-hidden="true">→</span>
                        </a>
                    @endforeach

                </nav>

                @include('partials.frontend.blocks-sidebar', ['page' => $page])

            </aside>

            <article class="content-page-body">
                <h2 class="about-content__h2">{{ $page->translate->title ?? '' }}</h2>
                <div class="about-content__accent-bar"></div>

                <p class="about-content__lead">
                    {{ strip_tags($page->translate->description ?? '') }}
                </p>

                @include('partials.frontend.blocks-without-sidebar', ['page' => $page])

            </article>

        </div>

    </div>
@endsection
