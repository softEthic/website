<?php

namespace App\Providers;

use App\Cms\Cms;
use App\Cms\CmsSchema;
use App\Cms\MediaUsage;
use App\Models\CmsDocument;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\DevCommands;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Process\ExecutableFinder;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(Cms::class);
        $this->app->scoped(MediaUsage::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRouteBindings();
        $this->configureDevCommands();
    }

    /**
     * `composer dev` also runs Mailpit (the local mail catcher, inbox at
     * http://localhost:8025) as the `mail` process when it's installed.
     */
    protected function configureDevCommands(): void
    {
        if ((new ExecutableFinder)->find('mailpit') !== null) {
            DevCommands::register('mailpit', 'mail')->pink();
        }
    }

    /**
     * `{cmsDocument}` in admin URLs is a document key from config/cms.php. A
     * registered document without a database row yet opens with an empty draft.
     */
    protected function configureRouteBindings(): void
    {
        Route::bind('cmsDocument', function (string $key): CmsDocument {
            $document = app(CmsSchema::class)->find($key) ?? abort(404);

            return CmsDocument::query()->firstOrNew(['key' => $key], ['kind' => $document->kind, 'draft' => []]);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(function (): Password {
            // D2: 8+ characters with upper and lower case letters and a number.
            $rule = Password::min(8)->mixedCase()->numbers();

            // The breach check calls an external API: production only, and not
            // on live (Precognition) validation, as the Precognition docs show.
            return app()->isProduction() && ! request()->isPrecognitive() ? $rule->uncompromised() : $rule;
        });
    }
}
