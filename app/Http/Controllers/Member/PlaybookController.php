<?php

namespace App\Http\Controllers\Member;

use App\Cms\Cms;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

/**
 * "How we work" for members, from the CMS `playbook` page.
 */
class PlaybookController extends Controller
{
    public function __invoke(Cms $cms): Response
    {
        return Inertia::render('member/playbook', ['content' => $cms->page('playbook')]);
    }
}
