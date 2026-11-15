<?php

namespace App\Enums;

enum ViolationStatus: string
{
    case Reported = 'reported';
    case UnderReview = 'under_review';
    case Confirmed = 'confirmed';
    case Dismissed = 'dismissed';
}
