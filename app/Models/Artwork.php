<?php

namespace App\Models;

use Database\Factories\ArtworkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['title', 'slug', 'artist', 'year', 'medium', 'dimensions', 'category', 'description', 'image', 'is_featured', 'status'])]
class Artwork extends Model
{
    /** @use HasFactory<ArtworkFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const CATEGORIES = [
        'Lukisan',
        'Patung',
        'Fotografi',
        'Desain',
        'Seni Pertunjukan',
        'Film',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Get the exhibitions featuring the artwork.
     *
     * @return BelongsToMany<Exhibition, $this>
     */
    public function exhibitions(): BelongsToMany
    {
        return $this->belongsToMany(Exhibition::class);
    }
}
