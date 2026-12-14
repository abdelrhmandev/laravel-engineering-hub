<?php

namespace App\Http\Requests\Admin\CMS;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $Id = null, $transTable = null, $transFkId = null): array
    {
        $rules = [
            'country_id' => ['required', 'exists:countries,id'],
        ];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $rules["translations.$localeCode.title"] = ['required', 'string', 'max:255'];
            $rules["translations.$localeCode.slug"] = ['required', 'string', 'max:255', Rule::unique($transTable, 'slug')->ignore($Id, $transFkId)];
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $messages["translations.$localeCode.title.required"] = "Title ({$properties['name']}) is required";
            $messages["translations.$localeCode.slug.required"] = "Slug ({$properties['name']}) is required";
        }

        return $messages;
    }
}
