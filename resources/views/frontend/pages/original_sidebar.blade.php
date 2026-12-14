@extends('layouts.frontend.app')
@section('seo', $page->seo)
@section('content')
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
                    <a href="{{ route('pages.show', $value->translate->slug) }}"
                        class="tb-side-row content-sidebar__row content-sidebar__row{{ $value->translate->slug === $page->translate->slug ? '--active' : '' }}"
                        aria-current="page">
                        <span class="content-sidebar__bar" aria-hidden="true"></span>
                        <span class="tb-side-num content-sidebar__num">
                            {{ sprintf('%02d', $loop->index + 1) }}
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

@endsection
