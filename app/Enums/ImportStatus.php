<?php

namespace App\Enums;

/**
 * Statuts d'un lot d'import
 */
enum ImportStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case SUCCESS = 'success';
    case PARTIAL = 'partial';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::PROCESSING => 'En cours',
            self::SUCCESS => 'Succès',
            self::PARTIAL => 'Partiel',
            self::FAILED => 'Échec',
            self::CANCELLED => 'Annulé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::PROCESSING => 'blue',
            self::SUCCESS => 'green',
            self::PARTIAL => 'yellow',
            self::FAILED => 'red',
            self::CANCELLED => 'gray',
        };
    }

    public function isTerminal(): bool
    {
        return match ($this) {
            self::PENDING, self::PROCESSING => false,
            self::SUCCESS, self::PARTIAL, self::FAILED, self::CANCELLED => true,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
