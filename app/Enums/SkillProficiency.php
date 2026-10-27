<?php

namespace App\Enums;

/**
 * How well a member knows a skill (DATA-SKILL-01).
 */
enum SkillProficiency: string
{
    case Basic = 'basic';
    case Intermediate = 'intermediate';
    case Advanced = 'advanced';
    case Expert = 'expert';
}
