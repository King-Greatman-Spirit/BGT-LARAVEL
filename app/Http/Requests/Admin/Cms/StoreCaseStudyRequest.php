<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCaseStudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $caseStudyId = $this->route('caseStudy') ?? $this->route('case_study');

        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('case_studies', 'slug')->ignore($caseStudyId),
            ],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:4096',
            ],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'outcome' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->has('is_published') ? (bool) $this->is_published : false,
        ]);
    }

    public function messages(): array
    {
        return [
            'project_id.required' => 'Please select a project.',
            'project_id.exists' => 'The selected project does not exist.',
            'service_id.exists' => 'The selected service does not exist.',
            'title.required' => 'Please enter a title for the case study.',
            'slug.required' => 'Please enter a unique URL slug.',
            'slug.unique' => 'This slug is already in use by another case study.',
            'cover_image.image' => 'The cover file must be a valid image.',
            'cover_image.mimes' => 'The image must be a JPEG, PNG, or WEBP file.',
            'cover_image.max' => 'The image must not exceed 4MB in size.',
            'summary.required' => 'Please provide a short summary for listing cards.',
            'summary.max' => 'The summary must not exceed 500 characters.',
        ];
    }
}
