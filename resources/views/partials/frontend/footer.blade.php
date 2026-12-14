<section class="newsletter-block" aria-label="Newsletter signup">
    <div class="newsletter-block__blob" aria-hidden="true"></div>
    <div class="newsletter-block__inner">
        <div class="newsletter-block__text">
            <h3 class="newsletter-block__heading">{!! app('settings')['site_footer_newsletter_title'] ?? '' !!}</h3>
            <p class="newsletter-block__body">
                {{ app('settings')['site_footer_newsletter_description'] ?? '' }}
            </p>
        </div>

        <form class="newsletter-block__form" method="POST" action="{{ route('newsletter.store') }}" data-ajax-form="">
            @csrf

            <div class="newsletter-block__fields">
                <div class="newsletter-block__field">
                    <input type="text" class="newsletter-block__input" name="name" placeholder="Name (*)"
                        aria-label="Name" aria-required="true" autocomplete="name">
                    <small class="form-field-error" data-error-for="name"></small>
                </div>

                <div class="newsletter-block__field">
                    <input type="tel" class="newsletter-block__input" name="phone" placeholder="Phone (Optional)"
                        aria-label="Phone" inputmode="tel" autocomplete="tel">
                    <small class="form-field-error" data-error-for="phone"></small>
                </div>

                <div class="newsletter-block__row--submit">
                    <div class="newsletter-block__field">
                        <input class="newsletter-block__input" type="email" name="email"
                            placeholder="Your Email Address (*)" aria-label="Email address" aria-required="true"
                            inputmode="email" autocomplete="email">
                        <small class="form-field-error" data-error-for="email"></small>
                    </div>

                    <button class="newsletter-block__btn" type="submit">
                        <span class="form-spinner" aria-hidden="true"></span>
                        <span class="btn-text">Subscribe</span>
                    </button>
                </div>
            </div>

            <div class="form-message" data-form-message="" role="status" aria-live="polite"></div>
        </form>
    </div>
</section>
 
<button class="scroll-top" id="scroll-top" aria-label="Back to top" type="button">
    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
        <path d="M9 15V3M9 3L3 9M9 3L15 9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
            stroke-linejoin="round" />
    </svg>
</button>
