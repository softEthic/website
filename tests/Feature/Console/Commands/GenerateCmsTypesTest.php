<?php

use Tests\Fixtures\Cms\ExamplePage;

it('confirms the committed TypeScript types match the CMS schema', function () {
    $this->artisan('cms:types --check')->assertExitCode(0);
});

it('fails the check when the schema changed without regenerating the types', function () {
    config(['cms.documents' => [ExamplePage::class]]);

    $this->artisan('cms:types --check')
        ->expectsOutputToContain('is out of date')
        ->assertExitCode(1);
});
