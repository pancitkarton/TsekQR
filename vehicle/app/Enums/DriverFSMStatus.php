<?php

namespace App\Enums;

enum DriverFSMStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';
}
