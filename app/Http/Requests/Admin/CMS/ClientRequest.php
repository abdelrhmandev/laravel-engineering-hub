<?php

namespace App\Http\Requests\Admin\CMS;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $Id = null): array
    {
        $rules = [
            'client_category_id' => ['required', 'integer', 'exists:client_categories,id'],
            'page_id' => ['required', 'integer', 'exists:pages,id'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:2048'],
        ];

        $rules['title'] = ['required', 'string', 'max:255'];

        return $rules;
    }
}
