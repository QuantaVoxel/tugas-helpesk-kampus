<?php

namespace App\Services;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

class DashboardMetricsService
{
    /**
     * Aggregate KPI metrics, recent tickets, and status distribution for the dashboard.
     *
     * @return array{
     *     metrics: array{
     *         total: int,
     *         needs_action: int,
     *         new_count: int,
     *         in_progress_count: int,
     *         resolved_count: int,
     *         completion_rate: int,
     *         needs_attention: int,
     *         high_priority_count: int,
     *         overdue_count: int
     *     },
     *     recentTickets: Collection<int, Ticket>,
     *     statusDistribution: array<int, array{
     *         status: string,
     *         label: string,
     *         count: int,
     *         percentage: int,
     *         color: string,
     *         bar: string
     *     }>
     * }
     */
    public function getDashboardData(): array
    {
        $now = now()->toDateTimeString();

        $summary = Ticket::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as new_count', [TicketStatus::Baru->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as in_progress_count', [TicketStatus::Diproses->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as waiting_count', [TicketStatus::Menunggu->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as resolved_count', [TicketStatus::Selesai->value])
            ->selectRaw('SUM(CASE WHEN status != ? AND priority = ? THEN 1 ELSE 0 END) as high_priority_count', [
                TicketStatus::Selesai->value,
                TicketPriority::Tinggi->value,
            ])
            ->selectRaw('SUM(CASE WHEN status != ? AND due_at IS NOT NULL AND due_at < ? THEN 1 ELSE 0 END) as overdue_count', [
                TicketStatus::Selesai->value,
                $now,
            ])
            ->selectRaw('SUM(CASE WHEN status != ? AND (priority = ? OR (due_at IS NOT NULL AND due_at < ?)) THEN 1 ELSE 0 END) as needs_attention', [
                TicketStatus::Selesai->value,
                TicketPriority::Tinggi->value,
                $now,
            ])
            ->toBase()
            ->first();

        $total = (int) ($summary->total ?? 0);
        $newCount = (int) ($summary->new_count ?? 0);
        $inProgressCount = (int) ($summary->in_progress_count ?? 0);
        $waitingCount = (int) ($summary->waiting_count ?? 0);
        $resolvedCount = (int) ($summary->resolved_count ?? 0);

        $metrics = [
            'total' => $total,
            'needs_action' => $newCount + $inProgressCount,
            'new_count' => $newCount,
            'in_progress_count' => $inProgressCount,
            'resolved_count' => $resolvedCount,
            'completion_rate' => $total > 0 ? (int) round(($resolvedCount / $total) * 100) : 0,
            'needs_attention' => (int) ($summary->needs_attention ?? 0),
            'high_priority_count' => (int) ($summary->high_priority_count ?? 0),
            'overdue_count' => (int) ($summary->overdue_count ?? 0),
        ];

        $countsByStatus = [
            TicketStatus::Baru->value => $newCount,
            TicketStatus::Diproses->value => $inProgressCount,
            TicketStatus::Menunggu->value => $waitingCount,
            TicketStatus::Selesai->value => $resolvedCount,
        ];

        return [
            'metrics' => $metrics,
            'recentTickets' => $this->getRecentTickets(),
            'statusDistribution' => $this->buildStatusDistribution($countsByStatus, $total),
        ];
    }

    /**
     * Fetch the latest six non-trashed tickets with their category eager-loaded.
     *
     * @return Collection<int, Ticket>
     */
    private function getRecentTickets(): Collection
    {
        return Ticket::query()
            ->with('category')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();
    }

    /**
     * Build ordered status distribution rows for the dashboard chart card.
     *
     * @param  array<string, int>  $countsByStatus
     * @return array<int, array{
     *     status: string,
     *     label: string,
     *     count: int,
     *     percentage: int,
     *     color: string,
     *     bar: string
     * }>
     */
    private function buildStatusDistribution(array $countsByStatus, int $total): array
    {
        $distribution = [];

        foreach (TicketStatus::cases() as $status) {
            $count = $countsByStatus[$status->value] ?? 0;
            $style = $status->badgeStyle();

            $distribution[] = [
                'status' => $status->value,
                'label' => $status->label(),
                'count' => $count,
                'percentage' => $total > 0 ? (int) round(($count / $total) * 100) : 0,
                'color' => $style['color'],
                'bar' => $style['bar'],
            ];
        }

        return $distribution;
    }
}
