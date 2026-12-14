<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>503 - Service Unavailable</title>

    <meta name="robots" content="noindex, nofollow">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family:
                Inter,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            background: #f8fafc;
            color: #111827;
        }

        .error-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .error-header {
            padding: 28px 40px;
        }

        .error-header img {
            height: 42px;
            width: auto;
            display: block;
        }

        .error-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
        }

        .error-container {
            width: 100%;
            max-width: 760px;
            text-align: center;
        }

        .error-code {
            font-size: clamp(120px, 20vw, 220px);
            line-height: .8;
            font-weight: 900;
            letter-spacing: -12px;
            color: #e5e7eb;
            margin-bottom: 35px;
            user-select: none;
        }

        .error-title {
            margin: 0;
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 700;
            color: #111827;
        }

        .error-description {
            max-width: 560px;
            margin: 16px auto 0;
            font-size: 17px;
            line-height: 1.7;
            color: #6b7280;
        }

        .error-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin-top: 32px;
        }

        .error-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            padding: 13px 22px;
            border-radius: 8px;

            font-size: 14px;
            font-weight: 600;

            text-decoration: none;
            cursor: pointer;

            transition: all .2s ease;
        }

        .error-button-primary {
            background: #111827;
            color: #fff;
        }

        .error-button-primary:hover {
            background: #1f2937;
        }

        .error-button-secondary {
            background: #fff;
            color: #374151;
            border: 1px solid #e5e7eb;
        }

        .error-button-secondary:hover {
            background: #f9fafb;
        }

        .error-button svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .error-footer {
            padding: 25px;
            text-align: center;
            color: #9ca3af;
            font-size: 13px;
        }

        @media (max-width: 640px) {
            .error-header {
                padding: 22px;
            }

            .error-content {
                padding: 40px 20px;
            }

            .error-code {
                letter-spacing: -7px;
            }

            .error-actions {
                flex-direction: column;
            }

            .error-button {
                width: 100%;
                max-width: 280px;
            }
        }
    </style>
</head>

<body>

<div class="error-page">

    {{-- Header --}}
    <header class="error-header">
        <a href="{{ url('/') }}">
            <img
                src="{{ $logoUrl ?? asset(config('project.app.logo')) }}"
                alt="{{ $appTitle ?? config('app.name') }}"
            >
        </a>
    </header>

    {{-- Content --}}
    <main class="error-content">

        <div class="error-container">

            <div class="error-code">
                503
            </div>

            <h1 class="error-title">
                Service Temporarily Unavailable
            </h1>

            <p class="error-description">
                We're currently performing maintenance or experiencing
                temporary technical difficulties. Please try again shortly.
            </p>

            <div class="error-actions">

                {{-- Home --}}
                <a
                    href="{{ url('/') }}"
                    class="error-button error-button-primary"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 10.5L12 3l9 7.5"/>
                        <path d="M5 9.5V21h14V9.5"/>
                        <path d="M9 21v-6h6v6"/>
                    </svg>

                    Back to Home
                </a>

                {{-- Retry --}}
                <button
                    type="button"
                    onclick="window.location.reload()"
                    class="error-button error-button-secondary"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M20 11a8 8 0 0 0-15.5-2"/>
                        <path d="M4 4v5h5"/>
                        <path d="M4 13a8 8 0 0 0 15.5 2"/>
                        <path d="M20 20v-5h-5"/>
                    </svg>

                    Try Again
                </button>

            </div>

        </div>

    </main>

    {{-- Footer --}}
    <footer class="error-footer">
        &copy; {{ date('Y') }} {{ $appTitle ?? config('app.name') }}.
        All rights reserved.
    </footer>

</div>

</body>
</html>
