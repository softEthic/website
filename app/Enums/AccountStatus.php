<?php

namespace App\Enums;

/**
 * Whether a member can use the member portal (DATA-USER-01).
 */
enum AccountStatus: string
{
    /** Registered, waiting to be verified in person at a meetup. */
    case Pending = 'pending';

    /** Verified and allowed in. */
    case Active = 'active';

    /** Blocked by an organizer. */
    case Suspended = 'suspended';
}
