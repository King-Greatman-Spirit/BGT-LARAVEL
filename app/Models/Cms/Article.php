<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'content',
        'image',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * Scope a query to only include articles matching the given search term.
     * Case-insensitive, partial-match search over the title and content.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<\App\Models\Cms\Article>  $query
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Cms\Article>
     */
    public function scopeSearch($query, $term)
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term);
        $needle = '%'.mb_strtolower($escaped).'%';

        return $query->where(function ($builder) use ($needle) {
            $builder->whereRaw('LOWER(title) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(content) LIKE ?', [$needle]);
        });
    }
}
