<?php

namespace App\Enums;

use App\Cms\Cms;

/**
 * The documents members accept when they join (D17). Each is a CMS legal
 * page whose `version` field is the version members accept.
 */
enum Agreement: string
{
    case IntellectualProperty = 'intellectual_property';
    case CodeOfConduct = 'code_of_conduct';
    case Privacy = 'privacy';
    case Nda = 'nda';
    case MembershipTerms = 'membership_terms';

    /**
     * Key of the CMS page that holds the document (app/Cms/Pages/Legal).
     */
    public function documentKey(): string
    {
        return str_replace('_', '-', $this->value);
    }

    /**
     * The published version members accept now (empty when not published yet).
     */
    public function currentVersion(): string
    {
        $version = app(Cms::class)->page($this->documentKey())['version'] ?? '';

        return is_string($version) ? $version : '';
    }
}
