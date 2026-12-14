<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'videos';

    protected $fillable = [
        'iframe',
        'title',
    ];

    public function getYoutubeVideoId(): ?string
    {
        $url = $this->iframe;

        if (! $url) {
            return null;
        }

        $patterns = [
            '/youtube\.com\/watch\?v=([^&]+)/',
            '/youtu\.be\/([^?&]+)/',
            '/youtube\.com\/shorts\/([^?&]+)/',
            '/youtube\.com\/embed\/([^?&]+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    public function getEmbedUrl(): ?string
    {
        $videoId = $this->getYoutubeVideoId();

        return $videoId
            ? "https://www.youtube.com/embed/{$videoId}"
            : null;
    }
}
