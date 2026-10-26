<?php

namespace App\Http\Controllers\Landing;

use App\Cms\Cms;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Landing pages whose content comes from the CMS. Each page receives a
 * typed `content` prop (see resources/js/types/cms.generated.ts).
 */
class PageController extends Controller
{
    public function __construct(private readonly Cms $cms) {}

    public function home(): Response
    {
        return Inertia::render('landing/home', ['content' => $this->cms->page('home')]);
    }

    public function about(): Response
    {
        return Inertia::render('landing/about', ['content' => $this->cms->page('about')]);
    }

    public function volunteer(): Response
    {
        return Inertia::render('landing/volunteer', ['content' => $this->cms->page('volunteer')]);
    }

    public function contact(): Response
    {
        return Inertia::render('landing/contact', ['content' => $this->cms->page('contact')]);
    }

    public function codeOfConduct(): Response
    {
        return $this->legal('code-of-conduct', 'code_of_conduct');
    }

    public function privacy(): Response
    {
        return $this->legal('privacy', 'privacy');
    }

    public function intellectualProperty(): Response
    {
        return $this->legal('intellectual-property', 'intellectual_property');
    }

    public function nda(): Response
    {
        return $this->legal('nda', 'nda');
    }

    public function membershipTerms(): Response
    {
        return $this->legal('membership-terms', 'membership_terms');
    }

    /**
     * @param  string  $document  CMS document key.
     * @param  string  $page  Key of the page title in lang/{locale}/nav.php.
     */
    private function legal(string $document, string $page): Response
    {
        return Inertia::render('landing/legal', [
            'page' => $page,
            'content' => $this->cms->page($document),
        ]);
    }
}
