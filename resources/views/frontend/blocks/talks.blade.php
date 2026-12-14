@php
    $locale = app()->getLocale();
    $settings = app('settings');

    $title = $pageBlock->getValueForKey('title') ?? '';
    $description = $pageBlock->getValueForKey('description') ?? '';

    $sendanemailtitle = $pageBlock->getValueForKey('send_an_email_title') ?? '';
    $sendanemaildescription = $pageBlock->getValueForKey('send_an_email_description') ?? '';

    $mapX = $settings['site_google_map_location_latitude'] ?? '';
    $mapY = $settings['site_google_map_location_longitude'] ?? '';

    $dubai_office = $pageBlock->getValueForKey('dubai_office') ?? '';
    $head_office = $pageBlock->getValueForKey('head_office') ?? '';
@endphp

<section class="contact-block" aria-label="{{ $block->title[$locale] ?? '' }}">
    <div class="contact-block__grid">

        <div class="contact-block__left">

            @if ($title[$locale] ?? false)
                <h2 class="contact-block__heading" data-reveal>
                    {!! $title[$locale] !!}
                </h2>
            @endif

            @if ($description[$locale] ?? false)
                <p class="contact-block__intro" data-reveal>
                    {{ $description[$locale] }}
                </p>
            @endif

            <div class="contact-block__info-card" data-reveal>

                @if ($settings['site_address_en'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Address</span>
                        <span class="contact-block__info-value">
                            {{ $settings['site_address_en'] }}
                        </span>
                    </div>
                @endif

                @if ($settings['site_phone'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Phone</span>
                        <span class="contact-block__info-value">
                            <a href="tel:{{ $settings['site_phone'] }}">
                                {{ $settings['site_phone'] }}
                            </a>
                        </span>
                    </div>
                @endif

                @if ($settings['site_mobile'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Mobile</span>
                        <span class="contact-block__info-value">
                            <a href="tel:{{ $settings['site_mobile'] }}">
                                {{ $settings['site_mobile'] }}
                            </a>
                        </span>
                    </div>
                @endif

                @if ($settings['site_fax'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Fax</span>
                        <span class="contact-block__info-value">
                            {{ $settings['site_fax'] }}
                        </span>
                    </div>
                @endif

                @if ($settings['site_chairman_email'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Chairman</span>
                        <span class="contact-block__info-value">
                            <a href="mailto:{{ $settings['site_chairman_email'] }}">
                                {{ $settings['site_chairman_email'] }}
                            </a>
                        </span>
                    </div>
                @endif

                <div class="contact-block__info-divider"></div>

                <div class="contact-block__dept-heading">
                    Department Emails
                </div>

                @if ($settings['department_marketing'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Marketing</span>
                        <span class="contact-block__info-value">
                            <a href="mailto:{{ $settings['department_marketing'] }}">
                                {{ $settings['department_marketing'] }}
                            </a>
                        </span>
                    </div>
                @endif

                @if ($settings['department_training'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Training</span>
                        <span class="contact-block__info-value">
                            <a href="mailto:{{ $settings['department_training'] }}">
                                {{ $settings['department_training'] }}
                            </a>
                        </span>
                    </div>
                @endif

                @if ($settings['department_recruitment'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Recruitment</span>
                        <span class="contact-block__info-value">
                            <a href="mailto:{{ $settings['department_recruitment'] }}">
                                {{ $settings['department_recruitment'] }}
                            </a>
                        </span>
                    </div>
                @endif

                @if ($settings['department_payroll'] ?? false)
                    <div class="contact-block__info-row">
                        <span class="contact-block__info-label">Payroll</span>
                        <span class="contact-block__info-value">
                            <a href="mailto:{{ $settings['department_payroll'] }}">
                                {{ $settings['department_payroll'] }}
                            </a>
                        </span>
                    </div>
                @endif

            </div>

            @if ($dubai_office[$locale] ?? false)
                <div class="contact-block__uae-card" data-reveal>
                    <div class="contact-block__uae-mesh" aria-hidden="true"></div>
                    {!! $dubai_office[$locale] !!}
                </div>
            @endif

        </div>

        <div class="contact-block__form-wrap" data-reveal>

            <div class="contact-block__form-inner">

                <h3 class="contact-block__form-title">
                    {{ $sendanemailtitle[$locale] ?? '' }}
                </h3>

                <p class="contact-block__form-intro">
                    {{ $sendanemaildescription[$locale] ?? '' }}
                </p>

                <form class="contact-block__form-grid" method="POST" action="{{ route('contacts.store') }}"
                    data-ajax-form>
                    @csrf

                    <div data-form-message class="contact-block__message"></div>

                    <div class="contact-block__field-wrap contact-block__field-wrap-full">
                        <input type="text" name="name" placeholder="{{ __('Your Name') }}"
                            class="contact-block__field contact-block__field-full @error('name') is-invalid @enderror"
                            value="{{ old('name') }}">
                        <small class="form-field-error" data-error-for="name">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>

                    <div class="contact-block__field-wrap">
                        <input type="email" name="email" placeholder="{{ __('Your Email') }}"
                            class="contact-block__field @error('email') is-invalid @enderror"
                            value="{{ old('email') }}">
                        <small class="form-field-error" data-error-for="email">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>

                    <div class="contact-block__field-wrap">
                        <input type="tel" name="phone" placeholder="{{ __('Telephone') }}"
                            class="contact-block__field @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}">
                        <small class="form-field-error" data-error-for="phone">
                            @error('phone')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>

                    <div class="contact-block__field-wrap contact-block__field-wrap-full">
                        <input type="text" name="subject" placeholder="{{ __('Subject') }}"
                            class="contact-block__field contact-block__field-full @error('subject') is-invalid @enderror"
                            value="{{ old('subject') }}">
                        <small class="form-field-error" data-error-for="subject">
                            @error('subject')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>

                    <div class="contact-block__field-wrap contact-block__field-wrap-full">
                        <textarea name="message" placeholder="{{ __('Message') }}" rows="5"
                            class="contact-block__field contact-block__field--textarea contact-block__field-full @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        <small class="form-field-error" data-error-for="message">
                            @error('message')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>

                    <button type="submit" class="contact-block__submit">
                        {{ __('Send Message') }}
                        <span class="form-spinner"></span>
                    </button>
                </form>

            </div>

        </div>

    </div>

    <div class="contact-block__map-wrap">
        <div class="contact-block__map" data-reveal>

            @if ($mapX && $mapY)
                <iframe class="offices-block__iframe" title="{{ $appTitle ?? 'Office Location' }}"
                    src="https://www.google.com/maps?q={{ $mapX }},{{ $mapY }}&amp;output=embed"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @endif

            @if ($head_office[$locale] ?? false)
                {!! $head_office[$locale] !!}
            @endif

        </div>
    </div>
</section>
