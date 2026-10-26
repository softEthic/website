<?php

namespace App\Console\Commands;

use App\Cms\TypeScriptGenerator;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

#[Signature('cms:types {--check : Fail if the generated file is out of date instead of writing it}')]
#[Description('Generate TypeScript types for CMS content from the schema in app/Cms')]
class GenerateCmsTypes extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(TypeScriptGenerator $generator, Filesystem $files): int
    {
        $path = base_path(TypeScriptGenerator::PATH);
        $types = $generator->generate();

        if ($this->option('check')) {
            if (! $files->exists($path) || $files->get($path) !== $types) {
                $this->components->error(TypeScriptGenerator::PATH.' is out of date. Run `php artisan cms:types` and commit the result.');

                return self::FAILURE;
            }

            $this->components->info(TypeScriptGenerator::PATH.' is up to date.');

            return self::SUCCESS;
        }

        $files->put($path, $types);

        $this->components->info('Wrote '.TypeScriptGenerator::PATH.'.');

        return self::SUCCESS;
    }
}
