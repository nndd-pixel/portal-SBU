<?php

namespace App\Http\Requests\Admin;

use App\Models\Artwork;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArtworkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $artwork = $this->route('artwork');
        $artworkId = $artwork instanceof Artwork ? $artwork->getKey() : null;
        $isUpdate = $artworkId !== null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique(Artwork::class, 'slug')->ignore($artworkId),
            ],
            'artist' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'medium' => ['required', 'string', 'max:255'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'category' => ['required', Rule::in(Artwork::CATEGORIES)],
            'description' => ['required', 'string'],
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in([Artwork::STATUS_DRAFT, Artwork::STATUS_PUBLISHED])],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'year.max' => 'Tahun karya tidak boleh melebihi tahun berjalan.',
        ];
    }
}
