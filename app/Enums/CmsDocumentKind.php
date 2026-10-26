<?php

namespace App\Enums;

/**
 * A CMS document is either a page (Home, About…) or a global shared by every
 * page (site settings, announcement). Both are single documents.
 */
enum CmsDocumentKind: string
{
    case Page = 'page';
    case Global = 'global';
}
