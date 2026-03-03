<?php

namespace App\Enum;

enum AvailabilityStatus: string
{
    case AVAILABLE = 'available';
    case BUSY = 'busy';
    case MAYBE = 'maybe';
}
