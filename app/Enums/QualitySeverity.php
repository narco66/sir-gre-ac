<?php

namespace App\Enums;

/**
 * Niveaux de sévérité des règles de qualité
 */
enum QualitySeverity: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::INFO => 'Information',
            self::WARNING => 'Avertissement',
            self::CRITICAL => 'Critique',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::INFO => 'blue',
            self::WARNING => 'yellow',
            self::CRITICAL => 'red',
        };
    }

    public function weight(): int
    {
        return match ($this) {
            self::INFO => 1,
            self::WARNING => 5,
            self::CRITICAL => 10,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
