<?php

use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\ContentPublishController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailPreviewController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Auth\ConfirmEmailController;
use App\Http\Controllers\Auth\PendingAccountController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Landing\ContactController;
use App\Http\Controllers\Landing\PageController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Member\PlaybookController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route map
|--------------------------------------------------------------------------
|
| Every page from docs/PROJECT_PLAN.md §3 has a route here. Most still render
| a placeholder page; the task ID in the comment is the GitHub issue that
| builds it. When you build a page, swap Route::inertia() for a controller
| in app/Http/Controllers/{Landing,Auth,Member,Admin}.
|
*/

Route::post('/locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');

/*
| Landing (public website): LND-*
*/
Route::get('/', [PageController::class, 'home'])->name('home');                                   // LND-HOME
Route::get('/about', [PageController::class, 'about'])->name('about');                            // LND-ABOUT
Route::inertia('/projects', 'landing/projects/index')->name('projects.index');        // LND-PROJ
Route::inertia('/projects/{project}', 'landing/projects/show')->name('projects.show'); // LND-PROJ
Route::inertia('/events', 'landing/events/index')->name('events.index');              // LND-EVT
Route::inertia('/events/{event}', 'landing/events/show')->name('events.show');        // LND-EVT
Route::get('/volunteer', [PageController::class, 'volunteer'])->name('volunteer');                 // LND-VOL
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');                  // LND-CONTACT
Route::get('/code-of-conduct', [PageController::class, 'codeOfConduct'])->name('legal.code-of-conduct'); // LND-LEGAL
Route::get('/privacy', [PageController::class, 'privacy'])->name('legal.privacy');                         // LND-LEGAL
Route::get('/intellectual-property', [PageController::class, 'intellectualProperty'])->name('legal.intellectual-property'); // LND-LEGAL
Route::get('/nda', [PageController::class, 'nda'])->name('legal.nda');                                     // LND-LEGAL
Route::get('/membership-terms', [PageController::class, 'membershipTerms'])->name('legal.membership-terms'); // LND-LEGAL

/*
| Auth: AUTH-*. Fortify (PLT-AUTH-01) defines login, logout, password reset,
| email verification and password confirmation; their screens are set in
| App\Providers\FortifyServiceProvider. Registration is our own Join Us flow.
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');                   // AUTH-REG-01
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware([HandlePrecognitiveRequests::class, 'throttle:registration'])->name('register.store'); // AUTH-REG-06
    Route::inertia('/register/complete', 'auth/register-complete')->name('register.complete');           // AUTH-REG-05
});
Route::get('/account/pending', PendingAccountController::class)->name('account.pending');  // AUTH-LOGIN-02
Route::inertia('/account/unavailable', 'auth/account-unavailable')->name('account.unavailable'); // AUTH-LOGIN-03
Route::get('/email/confirm/{user}/{hash}', ConfirmEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])->name('email.confirm');                                   // AUTH-PWD-03

/*
| Member portal: MBR-*
*/
Route::middleware(['auth', 'active'])->prefix('member')->name('member.')->group(function () {
    Route::inertia('/', 'member/dashboard')->name('dashboard');                    // MBR-DASH
    Route::inertia('/check-in/{session}', 'member/check-in')->name('check-in');    // MBR-CHECKIN
    Route::inertia('/hours', 'member/hours')->name('hours');                       // MBR-HOURS
    Route::inertia('/profile', 'member/profile')->name('profile');                 // MBR-PROFILE
    Route::inertia('/skills', 'member/skills')->name('skills');                    // MBR-PROFILE
    Route::inertia('/projects', 'member/projects')->name('projects');              // MBR-PROJ
    Route::inertia('/explore', 'member/explore')->name('explore');                 // MBR-PROJ
    Route::inertia('/roster', 'member/roster')->name('roster');                    // MBR-ROSTER
    Route::get('/playbook', PlaybookController::class)->name('playbook');              // MBR-PLAYBOOK-01
    Route::inertia('/settings', 'member/settings')->name('settings');              // MBR-SETTINGS-01
});

/*
| Admin console: ADM-*
*/
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');                 // ADM-DASH
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');  // ADM-MEM-01
    Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');                    // ADM-VER-01
    Route::post('/verifications/{member}/verify', [VerificationController::class, 'verify'])->name('verifications.verify');   // ADM-VER-02
    Route::post('/verifications/{member}/reject', [VerificationController::class, 'reject'])->name('verifications.reject');   // ADM-VER-02
    Route::inertia('/attendance', 'admin/attendance')->name('attendance');     // ADM-ATT
    Route::inertia('/hours', 'admin/hours')->name('hours');                    // ADM-HRS
    Route::inertia('/events', 'admin/events')->name('events');                 // ADM-EVT
    Route::inertia('/projects', 'admin/projects')->name('projects');           // ADM-PROJ

    /*
    | Website content (ADM-CMS). `{path}` walks down the document's schema, e.g.
    | /admin/content/home/howWeOperate/blocks/chapter (see App\Cms\Editor\CmsPath).
    | Document actions start with `_`, which field names never do.
    */
    Route::prefix('content')->name('content.')->group(function () {
        Route::get('/', [ContentController::class, 'index'])->name('index');                       // ADM-CMS-01
        Route::put('/{cmsDocument}/_sections', [ContentController::class, 'sections'])->name('sections'); // ADM-CMS-02
        Route::get('/{cmsDocument}/_preview', [ContentPublishController::class, 'preview'])->name('preview'); // ADM-CMS-03
        Route::post('/{cmsDocument}/_publish', [ContentPublishController::class, 'publish'])->name('publish'); // ADM-CMS-03
        Route::post('/{cmsDocument}/_discard', [ContentPublishController::class, 'discard'])->name('discard'); // ADM-CMS-03
        Route::get('/{cmsDocument}/{path?}', [ContentController::class, 'show'])->where('path', '[^_].*')->name('show'); // ADM-CMS-02
        Route::put('/{cmsDocument}/{path?}', [ContentController::class, 'update'])->where('path', '[^_].*')
            ->middleware(HandlePrecognitiveRequests::class)->name('update');                       // ADM-CMS-02
        Route::post('/{cmsDocument}/{path}', [ContentController::class, 'store'])->where('path', '[^_].*')->name('items.store'); // ADM-CMS-02
        Route::delete('/{cmsDocument}/{path}', [ContentController::class, 'destroy'])->where('path', '[^_].*')->name('items.destroy'); // ADM-CMS-02
    });

    Route::prefix('media')->name('media.')->group(function () {
        Route::redirect('/', '/admin/content?section=media')->name('index');                          // ADM-MEDIA-01 lives in /admin/content
        Route::get('/library', [MediaLibraryController::class, 'index'])->name('library');           // ADM-CMS-04
        Route::post('/', [MediaLibraryController::class, 'store'])->name('store');                   // ADM-CMS-04
        Route::post('/embeds', [MediaLibraryController::class, 'embed'])->name('embeds.store');      // ADM-CMS-04
        Route::patch('/{media}', [MediaLibraryController::class, 'update'])->name('update');         // ADM-MEDIA-01
        Route::delete('/{media}', [MediaLibraryController::class, 'destroy'])->name('destroy');      // ADM-MEDIA-01
    });
    Route::inertia('/skills', 'admin/skills')->name('skills');                 // ADM-SKILL-01
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');        // ADM-MSG-01
    Route::post('/messages/{message}/read', [MessageController::class, 'markRead'])
        ->name('messages.read');

    Route::post('/messages/{message}/unread', [MessageController::class, 'markUnread'])
        ->name('messages.unread');

    Route::post('/messages/{message}/archive', [MessageController::class, 'archive'])
        ->name('messages.archive');
    Route::get('/settings', SettingsController::class)->name('settings');           // ADM-SET-01
    Route::get('/settings/emails/{email}', [EmailPreviewController::class, 'show'])->name('emails.show');          // ADM-SET-05
    Route::get('/settings/emails/{email}/render', [EmailPreviewController::class, 'render'])->name('emails.render'); // ADM-SET-05
});

if (app()->isLocal()) {
    require __DIR__.'/dev.php';
}
