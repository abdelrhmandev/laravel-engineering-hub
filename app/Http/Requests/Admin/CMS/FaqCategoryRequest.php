<?php

namespace App\Http\Requests\Admin\CMS;

use Illuminate\Foundation\Http\FormRequest;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class FaqCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $rules["translations.$localeCode.title"] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $messages["translations.$localeCode.title.required"] = __(
                'Title (:locale) is required',
                ['locale' => $properties['name']],
            );
        }

        return $messages;
    }
}
