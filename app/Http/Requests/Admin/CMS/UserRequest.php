<?php

namespace App\Http\Requests\Admin\CMS;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $Id = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($Id)],
            'mobile' => ['nullable', 'string', Rule::unique('users', 'mobile')->ignore($Id)],
            'password' => [$Id ? 'nullable' : 'required', 'string', 'min:8'],
            'avatar' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:2048'],

            'selectedRoles' => [
                'required',
                'array',
                'min:1',
                function ($attribute, $value, $fail) {
                    $roles = \Spatie\Permission\Models\Role::query()
                        ->whereIn('id', $value)
                        ->where('guard_name', 'admin')
                        ->get();

                    if ($roles->count() !== count(array_unique($value))) {
                        $fail('One or more selected roles are invalid for the admin guard.');
                        return;
                    }

                    if (
                        $roles->contains('name', 'super-admin') &&
                        $roles->count() > 1
                    ) {
                        $fail('Super Admin cannot be combined with other roles.');
                    }
                },
            ],
            'selectedRoles.*' => [
                'required',
                'integer',
                'distinct',
                'exists:roles,id',
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already taken by another user.',
            'mobile.unique' => 'This mobile number is already taken by another user.',
            'selectedRoles.required' => 'Please select at least one role for the user.',
            'selectedRoles.*.exists' => 'The selected role is invalid.',
        ];
    }
}
