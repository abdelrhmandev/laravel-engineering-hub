@extends('layouts.frontend.app')
@section('seo', $page->seo)
@section('content')

    <section id="top" class="hero hero--page" aria-label=" {{ $page->translate->title ?? '' }}">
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

                    // Text before <em>
                    $plain = strip_tags(preg_replace('/<em\b[^>]*>.*?<\/em>/is', '', $subtitle));

                    // Text inside <em>
                    preg_match('/<em\b[^>]*>(.*?)<\/em>/is', $subtitle, $matches);

                    $accent = strip_tags($matches[1] ?? '');

                    // Full text without HTML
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
                        <em class="hero__heading-accent"> {{ $accent }}</em>
                    </noscript>

                    <span class="hero__caret" aria-hidden="true"></span>

                </h1>



                <div class="hero__accent-bar" aria-hidden="true"></div>
            </div>
            <nav class="hero__breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hero__breadcrumb-link">{{ __('Home') }}</a>
                <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>

                @if ($page->parent)
                    <a title="{{ $page->parent->translate->title ?? '' }}"
                        href="{{ route('pages.show', $page->parent->translate->slug) }}"
                        class="hero__breadcrumb-link">{{ $page->parent->translate->title ?? '' }}</a>
                    <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>
                @endif

                <span class="hero__breadcrumb-current" aria-current="page">{{ $page->translate->title ?? '' }}</span>
            </nav>
        </div>
    </section>


    <section class="faq-page">




        <div class="faq-page__inner">


            <nav class="faq-page__categories" aria-label="{{ __('FAQ categories') }}" data-reveal>
                <a href="#" class="faq-cat-tab faq-cat-tab--active" data-faq-category="all">
                    {{ __('All') }}
                    <span class="faq-cat-tab__count">
                        {{ $data['faqPages']->sum(fn($page) => $page->faqs->count()) }}
                    </span>
                </a>
                @foreach ($data['faqPages'] as $faqPage)
                    <a href="#" class="faq-cat-tab" data-faq-category="{{ $faqPage->id }}">

                        {{ $faqPage->translate->title ?? '' }}

                        <span class="faq-cat-tab__count">
                            {{ $faqPage->faqs->count() }}
                        </span>
                    </a>
                @endforeach
            </nav>


            <div class="faq-page__main">
                <div class="faq-page__header" data-reveal>
                    <h2 class="faq-page__heading" data-faq-heading>
                        {{ __('All') }}
                    </h2>
                    <span class="faq-page__count" data-faq-count>
                        {{ $data['faqPages']->sum(fn($page) => $page->faqs->count()) }}
                        {{ __('questions') }}
                    </span>
                </div>
                @php
                    $allFaqs = $data['faqPages']->flatMap->faqs;

                @endphp
                <div class="faq-page__list" id="faq-list" data-accordion data-reveal>
                    @include('partials.frontend.faq-list', [
                        'faqs' => $allFaqs,
                    ])
                </div>


                @include('partials.frontend.blocks', ['page' => $page])




            </div>
        </div>
    </section>
@endsection
