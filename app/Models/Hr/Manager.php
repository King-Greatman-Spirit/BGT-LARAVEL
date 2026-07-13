<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Manager extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'position',
        'youtube_url',
    ];

    // Accessor for full name
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Accessor for YouTube embed URL
    public function getYoutubeEmbedAttribute()
    {
        if (!$this->youtube_url) {
            return null;
        }

        $videoId = $this->extractYouTubeId($this->youtube_url);
        return $videoId ? 'https://www.youtube.com/embed/' . $videoId : null;
    }

    // Helper function to extract YouTube ID
    private function extractYouTubeId($url)
    {
        $patterns = [
            '/(?:youtube\.com\/watch\?v=)([^&]+)/',
            '/(?:youtu\.be\/)([^?]+)/',
            '/(?:youtube\.com\/embed\/)([^?]+)/',
            '/(?:youtube\.com\/v\/)([^?])',
        ];

        foreach ($patterns as $pattern) {
            preg_match($pattern, $url, $matches);
            if ($matches) {
                return $matches[1];
            }
        }
        return null;
    }
}
