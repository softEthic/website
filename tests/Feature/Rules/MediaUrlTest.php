<?php

use App\Rules\MediaUrl;
use Illuminate\Support\Facades\Validator;

it('accepts web links and site paths and refuses anything else', function (mixed $src, bool $passes) {
    expect(Validator::make(['src' => $src], ['src' => [new MediaUrl]])->passes())->toBe($passes);
})->with([
    'https link' => ['https://example.org/photo.jpg', true],
    'http link' => ['http://localhost:8000/storage/media/a.jpg', true],
    'site path' => ['/images/hero.jpg', true],
    'protocol-relative link' => ['//evil.example/x.js', false],
    'javascript link' => ['javascript:alert(1)', false],
    'data URI' => ['data:image/png;base64,AAAA', false],
    'plain text' => ['photo.jpg', false],
    'not a string' => [['src' => 'x'], false],
]);
