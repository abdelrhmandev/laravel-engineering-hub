<?php

namespace App\Http\Requests\Admin\CMS;

use Illuminate\Foundation\Http\FormRequest;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $Id = null, $transTable = null, $transFkId = null): array
    {
        $rules = [];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $rules["translations.$localeCode.title"] = ['required', 'string', 'max:255'];
            $rules["translations.$localeCode.position"] = ['required', 'string', 'max:255'];
            $rules["translations.$localeCode.company"] = ['required', 'string', 'max:255'];
            $rules["translations.$localeCode.content"] = ['required', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $messages["translations.$localeCode.title.required"] = "Title ({$properties['name']}) is required";
            $messages["translations.$localeCode.position.required"] = "Position ({$properties['name']}) is required";
            $messages["translations.$localeCode.company.required"] = "Company ({$properties['name']}) is required";
            $messages["translations.$localeCode.content.required"] = "Content ({$properties['name']}) is required";

        }

        return $messages;
    }
}
