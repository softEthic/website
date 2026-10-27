<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Cms;
use App\Http\Controllers\Controller;
use App\Models\CmsDocument;
use App\Support\EmailPreviews;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin settings (ADM-SET). The site settings card (ADM-SET-01) summarizes
 * the published `site` global; it's edited in the CMS editor (ADM-CMS-05).
 * The emails card (ADM-SET-05) links to previews of every email. Admins,
 * audit log and system health cards come with ADM-SET-02…04.
 */
class SettingsController extends Controller
{
    public function __invoke(Cms $cms): Response
    {
        $site = $cms->global('site');
        $document = CmsDocument::query()->with('publisher:id,name')->where('key', 'site')->first();

        return Inertia::render('admin/settings', [
            'site' => [
                'meetup' => $site['meetup'],
                'contactEmail' => $site['contactEmail'],
                'hasSlackInvite' => filled($site['slackInviteUrl']),
                'socials' => count($site['socials']),
                'publishedAt' => $document?->published_at?->toIso8601String(),
                'publishedBy' => $document?->publisher?->name,
                'hasDraftChanges' => $document?->hasUnpublishedChanges() ?? false,
            ],
            'emails' => EmailPreviews::all(),
        ]);
    }
}
