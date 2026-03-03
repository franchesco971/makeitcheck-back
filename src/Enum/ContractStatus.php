<?php

namespace App\Enum;

enum ContractStatus: int
{
    case SIGNED = 1;
    case UNSIGNED = 2;
    case PENDING = 3;
    case FULLY_SIGNED = 4;

    public function label(): string
    {
        return match($this) {
            self::SIGNED => 'Signé',
            self::UNSIGNED => 'Non signé',
            self::PENDING => 'En attente',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::SIGNED => 'green',
            self::UNSIGNED => 'gray',
            self::PENDING => 'yellow',
        };
    }

    public static function fromInt(int $value): ?self
    {
        return self::tryFrom($value);
    }
}
