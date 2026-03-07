<?php

namespace App\Enum;

enum RequestStatus: int
{
    case SUBMITTED = 1;
    case ACCEPTED = 2;
    case REJECTED = 3;
    case CONFIRMED = 4;
    case PENDING_SIGNATURE = 5;
    case SIGNED = 6;

    public function label(): string
    {
        return match($this) {
            self::SUBMITTED => 'Soumise',
            self::ACCEPTED => 'Acceptée',
            self::REJECTED => 'Rejetée',
            self::CONFIRMED => 'Confirmée',
            self::PENDING_SIGNATURE => 'En attente de signature',
            self::SIGNED => 'Signée',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::SUBMITTED => 'info',
            self::ACCEPTED => 'success',
            self::REJECTED => 'danger',
            self::CONFIRMED => 'primary',
            self::PENDING_SIGNATURE => 'warning',
            self::SIGNED => 'success',
        };
    }
}
