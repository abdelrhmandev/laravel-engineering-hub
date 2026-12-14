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
                Solutions
            </div>


            <h1 class="hero__heading hero__heading--page" id="hero-heading">

                <span class="hero__heading-plain" data-tw-plain="Our" data-tw-accent="solutions"
                    aria-label="Our solutions">

                </span>
                <noscript>
                    <span>Our</span>
                    <em class="hero__heading-accent"> solutions</em>
                </noscript>
                <span class="hero__caret" aria-hidden="true"></span>
            </h1>


            <div class="hero__accent-bar" aria-hidden="true"></div>





        </div>


        <nav class="hero__breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hero__breadcrumb-link">{{ __('Home') }}</a>
            <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>
            <a href="#"
                class="hero__breadcrumb-link">{{ $page->translate->sub_title ?? '' }}</a>
            <span class="hero__breadcrumb-sep" aria-hidden="true">/</span>
            <span class="hero__breadcrumb-current" aria-current="page">{{ $page->translate->title ?? '' }}</span>
        </nav>

    </div>

</section>
<div class="content-page-wrap no-sidebar">




    <article class="content-page-body">
        <div class="sol-content">


            <div class="sol-content__eyebrow">{{ $page->translate->sub_title ?? '' }}</div>
            <h2 class="sol-content__heading">{{ $page->translate->title ?? '' }}</h2>


            <p class="sol-content__lead">{{ strip_tags($page->translate->description ?? '') }}</p>


            <div class="sol-content__img-wrap">

                @if ($page->image)
                    <img src="{{ Storage::url($page->image) }}"
                        alt="Our HR operations team, Cairo" class="sol-content__img" loading="lazy">
                @endif


                <div class="sol-content__img-caption">{{ $page->translate->title ?? '' }}</div>
            </div>

            <hr class="sol-content__divider">


            @include('partials.frontend.blocks', ['page' => $page])







        </div>

    </article>

</div>
@endsection
