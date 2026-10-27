<?php

namespace App\Enums;

/**
 * Where a member is in in-person verification (D1: no ID documents are
 * collected or stored; an organizer checks the person at a meetup).
 */
enum VerificationStatus: string
{
    case PendingVerification = 'pending_verification';

    /** An organizer verified them in person (`verified_by`, `verified_at`). */
    case VerifiedManual = 'verified_manual';

    /** An organizer declined the registration (`rejection_reason`). */
    case Rejected = 'rejected';
}
