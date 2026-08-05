<?php

namespace App\Http\Requests\Admin\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('client');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clients', 'slug')->ignore($clientId),
            ],
            'description' => ['nullable', 'string'],
            'link' => ['nullable', 'url', 'max:255'],
            'logo' => [
                $clientId ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'logo.required' => 'A client logo is required.',
            'logo.image' => 'The file must be an image.',
            'logo.mimes' => 'The logo must be a JPEG, PNG, or WEBP file.',
            'logo.max' => 'The logo must not exceed 2MB in size.',
            'slug.unique' => 'This slug is already in use.',
        ];
    }
}
