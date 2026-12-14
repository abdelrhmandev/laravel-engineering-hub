
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ __('Subscription Confirmed') }}</title>

    <style>
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
            }

            .email-content {
                padding: 28px 22px !important;
            }

            .email-footer {
                padding: 18px 12px !important;
            }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#f4f4f7; color:#27232d; font-family:Arial, Helvetica, sans-serif;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
        style="background:#f4f4f7; padding:32px 12px;">
        <tr>
            <td align="center">

                <table role="presentation" class="email-container" width="600"
                    cellspacing="0" cellpadding="0"
                    style="width:600px; max-width:600px; background:#ffffff; border-radius:12px; overflow:hidden;">

                    <!-- Logo -->
                    <tr>
                        <td align="center" style="padding:32px 24px 16px;">
                            @if($logoUrl)
                                <img src="{{ $message->embed($logoUrl) }}"
                                    alt="{{ $appTitle }}"
                                    width="150"
                                    style="display:block; width:150px; max-width:100%; height:auto; border:0;">
                            @else
                                <strong style="font-size:22px; color:#5b2a90;">
                                    {{ $appTitle }}
                                </strong>
                            @endif
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td class="email-content"
                            style="padding:24px 48px 40px; font-size:16px; line-height:1.65;">

                            <h1 style="margin:0 0 22px; color:#5b2a90; font-size:26px; line-height:1.25; text-align:center;">
                                {{ __('Subscription Confirmed') }}
                            </h1>

                            <p>
                                {{ __('Hello :name,', ['name' => $subscriberName]) }}
                            </p>

                            <p>
                                {{ __('Thank you for subscribing to :app. Your subscription is confirmed.', ['app' => $appTitle]) }}
                            </p>

                            <p>
                                {{ __('You will receive future newsletter updates from us at this email address.') }}
                            </p>

                            <!-- Unsubscribe Button -->
                            <p style="margin:30px 0; text-align:center;">
                                <a href="{{ $unsubscribeUrl }}"
                                    style="display:inline-block; padding:13px 30px; border-radius:6px; background:#5b2a90; color:#ffffff; text-decoration:none; font-weight:bold;">
                                    {{ __('Unsubscribe') }}
                                </a>
                            </p>

                            <p style="margin:0; font-size:13px; color:#77717d; text-align:center;">
                                {{ __('If you did not subscribe, you can use the link above to unsubscribe.') }}
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="email-footer" align="center"
                            style="padding:20px 24px; background:#f8f7fa; color:#706b75; font-size:12px; line-height:1.8;">

                            <p style="margin:0 0 6px; font-weight:bold;">
                                {{ $appTitle }}
                            </p>

                            <p style="margin:0;">
                                {{ $copyright }}
                                &nbsp;|&nbsp;
                                <a href="{{ config('app.url') }}"
                                    style="color:#5b2a90; text-decoration:none;">
                                    {{ __('Visit Website') }}
                                </a>
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
