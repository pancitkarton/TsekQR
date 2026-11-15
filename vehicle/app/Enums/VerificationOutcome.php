<?php

namespace App\Enums;

enum VerificationOutcome: string
{
    case Allowed = 'allowed';
    case Denied = 'denied';
}
