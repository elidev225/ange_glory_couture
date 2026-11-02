<?php

namespace App\Support;

class Video
{
    /**
     * Turn a YouTube or Vimeo link into an embeddable URL. Returns null for other links.
     */
    public static function embedUrl(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([\w-]{11})~', $url, $matches)) {
            return 'https://www.youtube-nocookie.com/embed/'.$matches[1].'?rel=0';
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $matches)) {
            return 'https://player.vimeo.com/video/'.$matches[1];
        }

        return null;
    }

    public static function isFile(?string $url): bool
    {
        return filled($url) && preg_match('~\.(mp4|webm)(\?.*)?$~i', $url) === 1;
    }
}
