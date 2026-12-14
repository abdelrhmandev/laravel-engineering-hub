<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $isValidLink ? __('Unsubscribed') : __('Invalid unsubscribe link') }} - {{ $appTitle }}</title>
    <style>
        body {
            margin: 0;
            padding: 24px;
            background: #f4f4f7;
            color: #27232d;
            font-family: Arial, Helvetica, sans-serif;
        }

        main {
            box-sizing: border-box;
            width: 100%;
            max-width: 560px;
            margin: 7vh auto;
            padding: 36px;
            border-radius: 12px;
            background: #fff;
            text-align: center;
        }

        img {
            width: 150px;
            max-width: 100%;
            height: auto;
        }

        h1 {
            margin: 28px 0 12px;
            color: #5b2a90;
            font-size: 26px;
        }

        p {
            line-height: 1.6;
        }

        a {
            color: #5b2a90;
        }

        footer {
            margin-top: 32px;
            color: #706b75;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            main {
                padding: 28px 20px;
            }
        }
    </style>
</head>
<body>
    <main>
        <a href="{{ route('home') }}" aria-label="{{ $appTitle }}">
            <img src="{{ $logoUrl }}" alt="{{ $appTitle }}">
        </a>

        @if ($isValidLink)
            <h1>{{ __('You have been unsubscribed') }}</h1>
            <p>{{ __('Your email address has been removed from future newsletter updates.') }}</p>
        @else
            <h1>{{ __('Invalid unsubscribe link') }}</h1>
            <p>{{ __('This unsubscribe link is invalid or no longer available. Please contact us if you need help.') }}</p>
        @endif

        <p><a href="{{ route('home') }}">{{ __('Return to the website') }}</a></p>

        <footer>
            <p>{{ $appTitle }}</p>
            <p>{{ $copyright }}</p>
        </footer>
    </main>
</body>
</html>
