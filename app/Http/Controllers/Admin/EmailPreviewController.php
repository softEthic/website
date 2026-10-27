<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\EmailPreviews;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Email previews for organizers (ADM-SET-05): every email the platform
 * sends, in English and French, rendered with sample people. Nothing is
 * saved or sent.
 */
class EmailPreviewController extends Controller
{
    public function show(Request $request, string $email): Response
    {
        abort_unless(EmailPreviews::exists($email), 404);

        $locale = EmailPreviews::locale($request->query('locale', app()->getLocale()));

        return Inertia::render('admin/emails/show', [
            'email' => collect(EmailPreviews::all())->firstWhere('key', $email),
            'emails' => EmailPreviews::all(),
            'previewLocale' => $locale,
            'previewUrl' => route('admin.emails.render', ['email' => $email, 'locale' => $locale]),
        ]);
    }

    /**
     * The email's HTML, shown in the preview frame.
     */
    public function render(Request $request, string $email): MailMessage
    {
        abort_unless(EmailPreviews::exists($email), 404);

        return EmailPreviews::render($email, EmailPreviews::locale($request->query('locale')));
    }
}
