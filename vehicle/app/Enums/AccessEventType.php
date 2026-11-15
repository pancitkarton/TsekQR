<?php

namespace App\Enums;

enum AccessEventType: string
{
    case Entry = 'entry';
    case Exit = 'exit';
}
