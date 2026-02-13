<?php

namespace App\Enums;

/**
 * Types de stations de mesure
 */
enum StationType: string
{
    case HYDROMETRIC = 'hydrometric';
    case PLUVIOMETRIC = 'pluviometric';
    case QUALITY = 'quality';
    case PIEZOMETRIC = 'piezometric';
    case METEOROLOGICAL = 'meteorological';
    case LIMNIMETRIC = 'limnimetric';
    case MULTI = 'multi';

    public function label(): string
    {
        return match ($this) {
            self::HYDROMETRIC => 'Hydrométrique',
            self::PLUVIOMETRIC => 'Pluviométrique',
            self::QUALITY => 'Qualité de l\'eau',
            self::PIEZOMETRIC => 'Piézométrique',
            self::METEOROLOGICAL => 'Météorologique',
            self::LIMNIMETRIC => 'Limnimétrique',
            self::MULTI => 'Multi-paramètres',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::HYDROMETRIC => 'water',
            self::PLUVIOMETRIC => 'cloud-rain',
            self::QUALITY => 'flask',
            self::PIEZOMETRIC => 'arrow-down',
            self::METEOROLOGICAL => 'sun',
            self::LIMNIMETRIC => 'waves',
            self::MULTI => 'layers',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::HYDROMETRIC => 'blue',
            self::PLUVIOMETRIC => 'indigo',
            self::QUALITY => 'emerald',
            self::PIEZOMETRIC => 'amber',
            self::METEOROLOGICAL => 'sky',
            self::LIMNIMETRIC => 'teal',
            self::MULTI => 'purple',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
