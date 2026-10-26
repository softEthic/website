<?php

use App\Rules\VideoEmbedUrl;

it('turns YouTube and Vimeo links into embed URLs', function (string $link, ?string $embed) {
    expect(VideoEmbedUrl::toEmbedUrl($link))->toBe($embed);
})->with([
    'youtube watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
    'youtube short link' => ['https://youtu.be/dQw4w9WgXcQ', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
    'youtube mobile' => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
    'youtube embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
    'youtube shorts' => ['https://youtube.com/shorts/dQw4w9WgXcQ', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
    'vimeo' => ['https://vimeo.com/76979871', 'https://player.vimeo.com/video/76979871'],
    'vimeo player' => ['https://player.vimeo.com/video/76979871', 'https://player.vimeo.com/video/76979871'],
    'other site' => ['https://example.com/watch?v=dQw4w9WgXcQ', null],
    'youtube channel' => ['https://www.youtube.com/@civictech', null],
    'script injection' => ['https://www.youtube.com/watch?v="><script>', null],
    'not https' => ['javascript:alert(1)', null],
]);
