<?php

namespace App\Http\Middleware;

use App\Cms\Cms;
use App\Enums\VerificationStatus;
use App\Models\User;
use App\Support\Translations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $locale = App::currentLocale();
        $cms = app(Cms::class);

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user()?->only('id', 'name', 'email', 'role'),
            ],
            'locale' => $locale,
            'supportedLocales' => config('app.supported_locales'),
            'translations' => Inertia::once(fn () => Translations::forFrontend($locale))
                ->as("translations.{$locale}"),
            'cms' => Inertia::once(fn () => [
                'site' => $cms->global('site'),
                'announcement' => $cms->global('announcement'),
            ])->as("cms.{$locale}.v{$cms->version()}".($cms->previewing() !== null ? '.preview' : '')),
            'cmsPreview' => $cms->previewing() !== null,
            'adminCounts' => fn (): ?array => $request->user()?->isAdmin() ? $this->adminCounts() : null,
            'status' => fn (): mixed => $request->session()->get('status'),
            'sidebarOpen' => $request->cookie('sidebar_state') !== 'false',
        ];
    }

    /**
     * Pending work shown as admin sidebar badges (ADM-SHELL-01). Hours and
     * messages are added when their data exists.
     *
     * @return array{verifications: int}
     */
    private function adminCounts(): array
    {
        return [
            'verifications' => User::query()->where('verification_status', VerificationStatus::PendingVerification)->count(),
        ];
    }
}
