<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Mews\Purifier\Facades\Purifier;

class HtmlSanitizer
{
    public function clean(?string $html): HtmlString
    {
        if (blank($html)) {
            return new HtmlString('');
        }

        return new HtmlString(
            Purifier::clean($html, 'safe_content')
        );
    }
}
