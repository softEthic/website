<?php

namespace App\Enums;

/**
 * How long a volunteer expects to stay involved (Join Us step 2, D15).
 */
enum CommitmentDuration: string
{
    case ShortTerm = 'short_term';
    case LongTerm = 'long_term';
    case NotSure = 'not_sure';
}
