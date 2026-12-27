<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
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
        $post = $this->route('post');
        $postId = $post instanceof Post ? $post->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique(Post::class, 'slug')->ignore($postId),
            ],
            'type' => ['required', Rule::in([Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT])],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'expired_at' => [
                'nullable',
                'date',
                Rule::when($this->filled('published_at'), ['after_or_equal:published_at']),
            ],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            'expired_at.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh lebih awal dari tanggal terbit.',
        ];
    }
}
