<?php

namespace App\Enums;

enum Affiliation: string
{
    case Student = 'student';
    case Faculty = 'faculty';
    case Staff = 'staff';
}
