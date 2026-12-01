<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Baru = 'baru';
    case Diproses = 'diproses';
    case Menunggu = 'menunggu';
    case Selesai = 'selesai';

    /**
     * Get the human-readable Indonesian label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru',
            self::Diproses => 'Diproses',
            self::Menunggu => 'Menunggu',
            self::Selesai => 'Selesai',
        };
    }

    /**
     * Get badge and chart styling metadata for the status.
     *
     * @return array{bg: string, text: string, dot: string, border: string, bar: string, color: string}
     */
    public function badgeStyle(): array
    {
        return match ($this) {
            self::Baru => [
                'bg' => 'bg-blue-50',
                'text' => 'text-blue-700',
                'dot' => 'bg-blue-600',
                'border' => 'border-blue-200',
                'bar' => 'bg-blue-600',
                'color' => '#2563EB',
            ],
            self::Diproses => [
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-700',
                'dot' => 'bg-amber-500',
                'border' => 'border-amber-200',
                'bar' => 'bg-amber-500',
                'color' => '#F59E0B',
            ],
            self::Menunggu => [
                'bg' => 'bg-purple-50',
                'text' => 'text-purple-700',
                'dot' => 'bg-purple-600',
                'border' => 'border-purple-200',
                'bar' => 'bg-purple-600',
                'color' => '#9333EA',
            ],
            self::Selesai => [
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-700',
                'dot' => 'bg-emerald-600',
                'border' => 'border-emerald-200',
                'bar' => 'bg-emerald-500',
                'color' => '#10B981',
            ],
        };
    }
}
