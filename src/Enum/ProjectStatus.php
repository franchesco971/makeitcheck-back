<?php

namespace App\Enum;

enum ProjectStatus: int
{
    case DRAFT = 1;
    case VALIDATE = 2;
    case PENDING = 3;
    case CANCEL = 4;
    case DONE = 5;

    public function label(): string
    {
        return match($this) {
            self::DRAFT => 'Brouillon',
            self::VALIDATE => 'Validé',
            self::PENDING => 'En attente',
            self::CANCEL => 'Annulé',
            self::DONE => 'Terminé',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::DRAFT => 'gray',
            self::VALIDATE => 'green',
            self::PENDING => 'yellow',
            self::CANCEL => 'red',
            self::DONE => 'blue',
        };
    }

    public static function fromInt(int $value): ?self
    {
        return self::tryFrom($value);
    }
}
