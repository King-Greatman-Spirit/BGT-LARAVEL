<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $articleId = $this->route('post');

        return [
            'author_id' => ['required', 'integer', 'exists:authors,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('articles', 'slug')->ignore($articleId),
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
            'paragraphs' => ['nullable', 'array'],
            'paragraphs.*.paragraph_content' => ['required_with:paragraphs', 'string'],
            'paragraphs.*.order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'author_id.required' => 'Please select an author.',
            'author_id.exists' => 'The selected author does not exist.',
            'slug.unique' => 'This slug is already in use.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a JPEG, PNG, or WEBP file.',
            'image.max' => 'The image must not exceed 2MB in size.',
            'paragraphs.*.paragraph_content.required_with' => 'Each paragraph requires content.',
        ];
    }
}
