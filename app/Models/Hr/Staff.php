<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'position',
        'description',
        'image',
        'is_management',
        'is_primary_contact',
    ];

    protected function casts(): array
    {
        return [
            'is_management' => 'boolean',
            'is_primary_contact' => 'boolean',
        ];
    }
}
