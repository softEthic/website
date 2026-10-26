<?php

namespace App\Providers;

use App\Cms\Cms;
use App\Cms\CmsSchema;
use App\Cms\MediaUsage;
use App\Models\CmsDocument;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
