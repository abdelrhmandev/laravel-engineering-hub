@php
    $locale = app()->getLocale();

    $officeAddressLabel = $pageBlock->getValueForKey('office_address_label') ?? '';
    $officeTitleDubai = $pageBlock->getValueForKey('office_title_dubai') ?? '';
    $officeTitleEgypt = $pageBlock->getValueForKey('office_title_egypt') ?? '';

    $officeEmailDubai = $pageBlock->getValueForKey('office_email_dubai') ?? '';
    $officeEmailEgypt = $pageBlock->getValueForKey('office_email_egypt') ?? '';

    $officeLabelBeforeEmail = $pageBlock->getValueForKey('office_label_before_email') ?? '';

    $headOfficeLabel = $pageBlock->getValueForKey('head_office_label') ?? '';
    $headOfficeAddress = $pageBlock->getValueForKey('head_office_address') ?? '';

    $officePhoneEgypt = $pageBlock->getValueForKey('office_phone_egypt') ?? '';

    $mapX = app('settings')['site_google_map_location_latitude'] ?? '';
    $mapY = app('settings')['site_google_map_location_longitude'] ?? '';

@endphp

<section class="offices-block" aria-label="{{ $block->title[$locale] ?? '' }}">
    <div class="offices-block__grid">

        <div class="offices-block__map">
            <iframe class="offices-block__iframe" title="{{ $appTitle }}"
                src="https://www.google.com/maps?q={{ $mapX }},{{ $mapY }}&amp;output=embed"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <div class="offices-block__panel">

            <div class="offices-block__eyebrow" data-reveal>
                Our Offices
            </div>

            {{-- Egypt --}}
            <div class="offices-block__office" data-reveal>

                @if ($officeTitleEgypt[$locale] ?? false)
                    <h3 class="offices-block__city">
                        {{ $officeTitleEgypt[$locale] }}
                    </h3>
                @endif

                <div class="offices-block__fields">

                    @if (($headOfficeLabel[$locale] ?? false) || ($headOfficeAddress[$locale] ?? false))
                        <div>
                            <p class="offices-block__field-label">
                                {{ $headOfficeLabel[$locale] ?? 'ADDRESS' }}
                            </p>

                            <p class="offices-block__field-value">
                                {{ $headOfficeAddress[$locale] ?? '' }}
                            </p>
                        </div>
                    @endif

                    @if ($officePhoneEgypt)
                        <div>
                            <p class="offices-block__field-label">
                                PHONE
                            </p>

                            <p class="offices-block__field-value">
                                {{ $officePhoneEgypt }}
                            </p>
                        </div>
                    @endif

                    @if ($officeEmailEgypt)
                        <div>
                            <p class="offices-block__field-label">
                                EMAIL
                            </p>

                            <p class="offices-block__field-value">
                                {{ $officeEmailEgypt }}
                            </p>
                        </div>
                    @endif

                </div>
            </div>

            {{-- UAE --}}
            <div class="offices-block__office offices-block__office--uae" data-reveal>

                @if ($officeAddressLabel[$locale] ?? false)
                    <h3 class="offices-block__city offices-block__city--sm">
                        {{ $officeAddressLabel[$locale] }}
                    </h3>
                @endif

                <div class="offices-block__fields">

                    @if ($officeEmailDubai)
                        <div>
                            <p class="offices-block__field-label">
                                {{ $officeLabelBeforeEmail[$locale] ?? 'EMAIL' }}
                            </p>

                            <p class="offices-block__field-value">
                                {{ $officeEmailDubai }}
                            </p>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</section>
