<?php

namespace App\Enums;

/**
 * Types d'institutions
 */
enum InstitutionType: string
{
    case COMMISSION = 'commission';
    case MINISTRY = 'ministry';
    case AGENCY = 'agency';
    case BASIN_ORG = 'basin_org';
    case PARTNER = 'partner';
    case RESEARCH = 'research';
    case NGO = 'ngo';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::COMMISSION => 'Commission régionale',
            self::MINISTRY => 'Ministère',
            self::AGENCY => 'Agence nationale',
            self::BASIN_ORG => 'Organisme de bassin',
            self::PARTNER => 'Partenaire technique',
            self::RESEARCH => 'Institut de recherche',
            self::NGO => 'ONG',
            self::OTHER => 'Autre',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::COMMISSION => 'purple',
            self::MINISTRY => 'blue',
            self::AGENCY => 'green',
            self::BASIN_ORG => 'cyan',
            self::PARTNER => 'yellow',
            self::RESEARCH => 'indigo',
            self::NGO => 'pink',
            self::OTHER => 'gray',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
