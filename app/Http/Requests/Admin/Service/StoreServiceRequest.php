<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $serviceId = $this->route('service');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services', 'slug')->ignore($serviceId),
            ],
            'description' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
            'processes' => ['nullable', 'array'],
            'processes.*.first_name' => ['required_with:processes', 'string', 'max:255'],
            'processes.*.last_name' => ['required_with:processes', 'string', 'max:255'],
            'processes.*.description' => ['required_with:processes', 'string'],
            'processes.*.image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'processes.*.order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'This slug is already in use.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a JPEG, PNG, or WEBP file.',
            'image.max' => 'The image must not exceed 2MB in size.',
            'processes.*.first_name.required_with' => 'Each process step requires a headline.',
            'processes.*.last_name.required_with' => 'Each process step requires a subtitle.',
            'processes.*.description.required_with' => 'Each process step requires a description.',
        ];
    }
}
