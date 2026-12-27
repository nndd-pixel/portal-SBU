<?php

namespace App\Http\Requests\Admin;

use App\Models\Exhibition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExhibitionRequest extends FormRequest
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
        $exhibition = $this->route('exhibition');
        $exhibitionId = $exhibition instanceof Exhibition ? $exhibition->getKey() : null;
        $isUpdate = $exhibitionId !== null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique(Exhibition::class, 'slug')->ignore($exhibitionId),
            ],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'location' => ['required', 'string', 'max:255'],
            'poster' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'status' => ['required', Rule::in([Exhibition::STATUS_DRAFT, Exhibition::STATUS_PUBLISHED])],
            'artworks' => ['nullable', 'array'],
            'artworks.*' => ['nullable', 'integer', 'exists:artworks,id'],
            'artwork_ids' => ['nullable', 'array'],
            'artwork_ids.*' => ['nullable', 'integer', 'exists:artworks,id'],
            'artworks_clear' => ['nullable', 'boolean'],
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
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }
}
