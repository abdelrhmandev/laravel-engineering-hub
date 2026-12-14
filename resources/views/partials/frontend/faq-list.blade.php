@foreach ($faqs as $faq)
    <div class="faq-page__item">

        <button class="faq-page__question" type="button" data-accordion-trigger="faq-page-{{ $faq->id }}">

            <span>
                {{ $faq->translate->question ?? '' }}
            </span>

            <span class="faq-page__icon" aria-hidden="true"></span>

        </button>

        <div class="faq-page__answer hidden" data-accordion-panel="faq-page-{{ $faq->id }}" aria-hidden="true">

            {!! $faq->translate->answer ?? '' !!}

        </div>

    </div>
@endforeach
