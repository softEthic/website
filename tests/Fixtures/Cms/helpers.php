<?php

/**
 * The fixture page's default content (tests/Fixtures/Cms/content/example.json).
 *
 * @return array<string, mixed>
 */
function exampleCmsContent(): array
{
    return json_decode((string) file_get_contents(__DIR__.'/content/example.json'), true, flags: JSON_THROW_ON_ERROR);
}
