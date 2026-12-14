{{ __('Subscription Confirmed') }}

{{ __('Hello :name,', ['name' => $subscriberName]) }}

{{ __('Thank you for subscribing to :app. Your subscription is confirmed.', ['app' => $appTitle]) }}
{{ __('You will receive future newsletter updates from us at this email address.') }}

{{ __('Unsubscribe') }}: {{ $unsubscribeUrl }}

{{ $appTitle }}
{{ $copyright }}
