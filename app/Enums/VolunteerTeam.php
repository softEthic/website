<?php

namespace App\Enums;

/**
 * CTM impact teams a volunteer can join (Join Us step 4).
 */
enum VolunteerTeam: string
{
    case It = 'it';
    case Marketing = 'marketing';
    case Governance = 'governance';
    case Pmo = 'pmo';
    case Other = 'other';
}
