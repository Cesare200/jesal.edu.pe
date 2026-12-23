<?php

namespace App;

enum VirtualDeskStatus: string
{
    case Received = 'received';
    case InProgress = 'in_progress';
    case Attended = 'attended';
    case Observed = 'observed';
    case Derived = 'derived';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Recibido',
            self::InProgress => 'En proceso',
            self::Attended => 'Atendido',
            self::Observed => 'Observado',
            self::Derived => 'Derivado',
            self::Rejected => 'Rechazado',
            self::Archived => 'Archivado',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }
}
