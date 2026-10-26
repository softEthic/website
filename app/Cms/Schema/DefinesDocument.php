<?php

namespace App\Cms\Schema;

/**
 * Implemented by every page and global class registered in config/cms.php.
 */
interface DefinesDocument
{
    public static function document(): Document;
}
