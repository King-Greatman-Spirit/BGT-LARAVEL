<?php

namespace App\Http\Requests\Admin\Gallery;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $itemId = $this->route('gallery_item');

        return [
            'title' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'string', \Illuminate\Validation\Rule::in([
                'Industry Awards & Recognitions',
                'Celebrating Our Excellence',
                'Site Visits & Field Operations',
                'BGT Executives at Conferences',
                'BGT Base Visit Highlights',
                'Celebrating Distinction',
            ])],
            'date' => ['required', 'date'],
            'image' => [
                $itemId ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:4096',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'A gallery image is required.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a JPEG, PNG, or WEBP file.',
            'image.max' => 'The image must not exceed 4MB in size.',
            'event_type.in' => 'Please select a valid event type.',
            'date.required' => 'Please select the event date.',
            'date.date' => 'Please provide a valid date.',
        ];
    }
}
