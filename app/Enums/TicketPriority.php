<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';

    /**
     * Get the human-readable Indonesian label for the priority.
     */
    public function label(): string
    {
        return match ($this) {
            self::Rendah => 'Rendah',
            self::Sedang => 'Sedang',
            self::Tinggi => 'Tinggi',
        };
    }

    /**
     * Get badge styling metadata for the priority.
     *
     * @return array{bg: string, text: string, dot: string, border: string, color: string}
     */
    public function badgeStyle(): array
    {
        return match ($this) {
            self::Rendah => [
                'bg' => 'bg-slate-100',
                'text' => 'text-slate-700',
                'dot' => 'bg-slate-500',
                'border' => 'border-slate-200',
                'color' => '#64748B',
            ],
            self::Sedang => [
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-700',
                'dot' => 'bg-amber-500',
                'border' => 'border-amber-200',
                'color' => '#F59E0B',
            ],
            self::Tinggi => [
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-700',
                'dot' => 'bg-rose-600',
                'border' => 'border-rose-200',
                'color' => '#E11D48',
            ],
        };
    }

    /**
     * Get numeric weight for priority sorting (highest priority first).
     */
    public function sortWeight(): int
    {
        return match ($this) {
            self::Tinggi => 3,
            self::Sedang => 2,
            self::Rendah => 1,
        };
    }
}
