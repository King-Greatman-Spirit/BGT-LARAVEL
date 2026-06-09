<?php

namespace App\Models\Faq;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(FaqQuestion::class, 'category_id')->orderBy('order');
    }
}
