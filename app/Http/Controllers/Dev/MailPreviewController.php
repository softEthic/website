<?php

namespace App\Http\Controllers\Dev;

use App\Http\Controllers\Controller;
use App\Support\EmailPreviews;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Local-only previews of every email (routes/dev.php), for working on the
 * templates without signing in. Admins have the same in settings (ADM-SET-05).
 */
class MailPreviewController extends Controller
{
    public function index(): View
    {
        abort_unless(app()->isLocal(), 404);

        return view('dev.mail', ['emails' => EmailPreviews::all(), 'locales' => config('app.supported_locales')]);
    }

    public function show(Request $request, string $email): MailMessage
    {
        abort_unless(app()->isLocal() && EmailPreviews::exists($email), 404);

        return EmailPreviews::render($email, EmailPreviews::locale($request->query('locale')));
    }
}
