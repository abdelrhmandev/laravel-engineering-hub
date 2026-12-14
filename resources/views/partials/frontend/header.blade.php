    <div class="navbar-topbar">
        <div class="navbar-topbar__inner">
            <div class="navbar-topbar__contact">
            </div>
            <div class="navbar-topbar__social">
                @include('partials.frontend.social', ['class' => 'navbar-topbar__social-link'])
            </div>
        </div>
    </div>
    @php
        $locale = app()->getLocale();
        $headerMenuCol = \App\Services\MenuService::get(1);

        $currentSlug = request()->route('slug');
        $currentPath = rtrim('/' . ltrim(request()->path(), '/'), '/');

        $mTitle = fn($m) => filled(data_get($m, "title.{$locale}"))
            ? data_get($m, "title.{$locale}")
            : data_get($m, 'page.translate.title', 'Untitled');

        $mHref = fn($m) => $m->page_id
            ? route('pages.show', ['slug' => data_get($m, 'page.translate.slug', '#')])
            : data_get($m, "url.{$locale}", '#');

        $mActive = function ($m) use ($locale, $currentSlug, $currentPath) {
            if ($m->page_id) {
                return filled($currentSlug) && $currentSlug === data_get($m, 'page.translate.slug');
            }
            $u = data_get($m, "url.{$locale}");
            if (blank($u) || $u === '#' || str_starts_with($u, 'javascript')) {
                return false;
            }
            return rtrim(parse_url($u, PHP_URL_PATH) ?? '', '/') === $currentPath;
        };

        $mGroupActive = fn($m) => $mActive($m) || ($m->children ?? collect())->contains(fn($c) => $mActive($c));
    @endphp

    <header id="site-header" class="navbar">
        <div class="navbar__inner">

            <a href="{{ route('home') }}" title="{{ $appTitle }}" class="navbar__logo"
                aria-label="{{ $appTitle }}">
                <img src="{{ $logoUrl }}" alt="{{ $appTitle }}" class="navbar__logo-img">
            </a>

            {{-- Desktop nav --}}
            @if ($headerMenuCol?->items?->isNotEmpty())
                <nav class="navbar__nav" aria-label="Main navigation">
                    @foreach ($headerMenuCol->items as $item)
                        @php
                            $children = $item->children ?? collect();
                            $dropdownId = 'menu-dropdown-' . $item->id;
                        @endphp

                        @if ($children->isNotEmpty())
                            <div class="navbar__dropdown-wrap" data-dropdown="{{ $dropdownId }}">
                                <button type="button"
                                    class="tb-nav-link navbar__nav-link navbar__dropdown-trigger {{ $mGroupActive($item) ? 'navbar__nav-link--active' : '' }}"
                                    aria-haspopup="true" aria-expanded="false" aria-controls="{{ $dropdownId }}">
                                    {{ $mTitle($item) }}
                                    <svg class="navbar__caret" viewBox="0 0 10 6" width="10" height="6"
                                        aria-hidden="true">
                                        <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>

                                <div id="{{ $dropdownId }}" class="navbar__dropdown hidden" role="menu">
                                    <span class="navbar__dropdown-caret" aria-hidden="true"></span>
                                    <div class="navbar__dropdown-inner">
                                        @foreach ($children as $child)
                                            @php $childActive = $mActive($child); @endphp
                                            <a href="{{ $mHref($child) }}"
                                                class="tb-drop-row navbar__drop-row {{ $childActive ? 'tb-drop-row--active' : '' }}"
                                                role="menuitem"
                                                @if ($childActive) aria-current="page" @endif>
                                                <span class="tb-drop-dot navbar__drop-dot"></span>
                                                <span
                                                    class="tb-drop-title navbar__drop-title">{{ $mTitle($child) }}</span>
                                                <span class="tb-drop-arrow navbar__drop-arrow"
                                                    aria-hidden="true">→</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            @php $active = $mActive($item); @endphp
                            <a href="{{ $mHref($item) }}"
                                class="tb-nav-link navbar__nav-link {{ $active ? 'navbar__nav-link--active' : '' }} {{ $loop->last ? 'navbar__cta-btn' : '' }}"
                                @if ($active) aria-current="page" @endif>
                                {{ $mTitle($item) }}
                            </a>
                        @endif
                    @endforeach
                </nav>
            @endif

            <button id="menu-toggle" class="navbar__hamburger" aria-label="Open menu" aria-expanded="false"
                aria-controls="mobile-menu">
                <span class="navbar__hamburger-bar"></span>
                <span class="navbar__hamburger-bar"></span>
                <span class="navbar__hamburger-bar"></span>
            </button>
        </div>

        {{-- Mobile nav --}}
        <div id="mobile-menu" class="navbar__mobile hidden" aria-label="Mobile navigation">
            @if ($headerMenuCol?->items?->isNotEmpty())
                <nav class="navbar__mobile-nav">
                    @foreach ($headerMenuCol->items as $item)
                        @php $children = $item->children ?? collect(); @endphp

                        @if ($children->isNotEmpty())
                            <span
                                class="navbar__mobile-group-label {{ $mGroupActive($item) ? 'navbar__mobile-group-label--active' : '' }}">
                                {{ $mTitle($item) }}
                            </span>

                            @foreach ($children as $child)
                                @php $childActive = $mActive($child); @endphp
                                <a href="{{ $mHref($child) }}"
                                    class="navbar__mobile-sublink {{ $childActive ? 'navbar__mobile-sublink--active' : '' }}"
                                    @if ($childActive) aria-current="page" @endif>
                                    {{ $mTitle($child) }}
                                </a>
                            @endforeach
                        @else
                            @php $active = $mActive($item); @endphp
                            <a href="{{ $mHref($item) }}"
                                class="navbar__mobile-link {{ $active ? 'navbar__mobile-link--active' : '' }} {{ $loop->last ? 'navbar__mobile-link--cta' : '' }}"
                                @if ($active) aria-current="page" @endif>
                                {{ $mTitle($item) }}
                            </a>
                        @endif
                    @endforeach
                </nav>
            @endif
        </div>
    </header>
