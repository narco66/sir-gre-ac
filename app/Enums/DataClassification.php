<?php

namespace App\Enums;

/**
 * Classification des données selon le niveau de sensibilité
 */
enum DataClassification: string
{
    case PUBLIC = 'public';
    case SHARED = 'shared';
    case SENSITIVE = 'sensitive';
    case RESTRICTED = 'restricted';

    public function label(): string
    {
        return match ($this) {
            self::PUBLIC => 'Public',
            self::SHARED => 'Partagé',
            self::SENSITIVE => 'Sensible',
            self::RESTRICTED => 'Restreint',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PUBLIC => 'green',
            self::SHARED => 'blue',
            self::SENSITIVE => 'orange',
            self::RESTRICTED => 'red',
        };
    }

    public function canExport(): bool
    {
        return match ($this) {
            self::PUBLIC, self::SHARED => true,
            self::SENSITIVE, self::RESTRICTED => false,
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::PUBLIC => 'Données diffusables librement',
            self::SHARED => 'Accès restreint entre institutions',
            self::SENSITIVE => 'Accès contrôlé avec justification',
            self::RESTRICTED => 'Accès très limité',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
