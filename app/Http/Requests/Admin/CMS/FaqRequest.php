<?php

namespace App\Http\Requests\Admin\CMS;

use Illuminate\Foundation\Http\FormRequest;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $Id = null, $transTable = null, $transFkId = null): array
    {
        $rules = [
            'page_id' => ['required', 'exists:pages,id'],
            'faq_category_id' => ['nullable', 'integer', 'exists:faq_categories,id'],
        ];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $rules["translations.$localeCode.question"] = ['required', 'string', 'max:255'];
            $rules["translations.$localeCode.answer"] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [];

        foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties) {
            $messages["translations.$localeCode.question.required"] = "Question ({$properties['name']}) is required";
            $messages["translations.$localeCode.answer.required"] = "Answer ({$properties['name']}) is required";
        }

        return $messages;
    }
}
