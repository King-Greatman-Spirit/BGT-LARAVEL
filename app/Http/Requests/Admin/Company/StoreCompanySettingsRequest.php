<?php

namespace App\Http\Requests\Admin\Company;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanySettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'website_address' => ['required', 'url', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:50'],
            'vision' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'social_platforms' => ['nullable', 'array'],
            'social_platforms.*' => ['required_with:social_platforms', 'string', 'max:50'],
            'social_urls' => ['nullable', 'array'],
            'social_urls.*' => ['required_with:social_urls', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'logo.image' => 'The logo must be an image.',
            'logo.mimes' => 'The logo must be a JPEG, PNG, or WEBP file.',
            'logo.max' => 'The logo must not exceed 2MB in size.',
        ];
    }
}
