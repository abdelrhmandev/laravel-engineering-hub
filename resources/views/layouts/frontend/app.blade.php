<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    @include('partials.frontend.head')

    <script nonce="{{ Vite::cspNonce() }}">
        document.documentElement.classList.add('js-enabled');
    </script>

    @vite(['resources/css/frontend/app.css', 'resources/js/frontend/app.js'])
</head>

<body>
    @include('partials.frontend.header')

    <main id="main-content">
        <div id="page-skeleton" aria-hidden="true">
            <div class="skeleton-container">
                <div class="skeleton-hero">
                    <div class="skeleton-line skeleton-title"></div>
                    <div class="skeleton-line skeleton-text"></div>
                    <div class="skeleton-line skeleton-text skeleton-text-short"></div>
                    <div class="skeleton-button"></div>
                </div>

                <div class="skeleton-grid">
                    @foreach (range(1, 3) as $item)
                        <div class="skeleton-card">
                            <div class="skeleton-image"></div>
                            <div class="skeleton-line skeleton-card-title"></div>
                            <div class="skeleton-line skeleton-text"></div>
                            <div class="skeleton-line skeleton-text skeleton-text-short"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="page-content">
            @yield('content')
        </div>
    </main>

    @include('partials.frontend.footer')

    <script nonce="{{ Vite::cspNonce() }}">
        (() => {
            const revealPage = () => {
                document.documentElement.classList.remove('js-enabled');
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', revealPage, {
                    once: true,
                });
            } else {
                revealPage();
            }
        })();
    </script>

    {{-- Any inline <script> inside @push('scripts') must also use nonce="{{ Vite::cspNonce() }}" --}}
    @stack('scripts')

</body>

</html>
