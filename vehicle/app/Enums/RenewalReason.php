<?php

namespace App\Enums;

enum RenewalReason: string
{
    case AcademicCutoff = 'academic_cutoff';
    case OrExpiration = 'or_expiration';
}
