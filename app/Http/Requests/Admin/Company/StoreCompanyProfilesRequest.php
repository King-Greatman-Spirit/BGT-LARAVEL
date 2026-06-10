<?php

namespace App\Http\Requests\Admin\Company;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyProfilesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profiles' => ['nullable', 'array'],
            'profiles.*.id' => ['nullable', 'integer', 'exists:company_profiles,id'],
            'profiles.*.type' => ['required_with:profiles', 'string', 'in:mission,bio,ims'],
            'profiles.*.content' => ['required_with:profiles', 'string'],
            'profiles.*.order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'profiles.*.type.in' => 'Profile type must be mission, bio, or ims.',
            'profiles.*.type.required_with' => 'Each profile requires a type.',
            'profiles.*.content.required_with' => 'Each profile requires content.',
        ];
    }
}
