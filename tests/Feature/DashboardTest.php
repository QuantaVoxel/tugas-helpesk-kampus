<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_handles_zero_tickets_cleanly(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard');
        $response->assertViewHasAll(['metrics', 'recentTickets', 'statusDistribution']);

        $metrics = $response->viewData('metrics');
        $recentTickets = $response->viewData('recentTickets');
        $statusDistribution = $response->viewData('statusDistribution');

        $this->assertSame([
            'total' => 0,
            'needs_action' => 0,
            'new_count' => 0,
            'in_progress_count' => 0,
            'resolved_count' => 0,
            'completion_rate' => 0,
            'needs_attention' => 0,
            'high_priority_count' => 0,
            'overdue_count' => 0,
        ], $metrics);

        $this->assertCount(0, $recentTickets);
        $this->assertCount(4, $statusDistribution);

        foreach ($statusDistribution as $row) {
            $this->assertSame(0, $row['count']);
            $this->assertSame(0, $row['percentage']);
        }
    }

    public function test_dashboard_computes_exact_kpis_and_excludes_trashed_tickets(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $user = User::factory()->create();
        $category = Category::factory()->create();

        // 1. Baru + Tinggi + upcoming due
        Ticket::factory()->for($category)->create([
            'status' => TicketStatus::Baru,
            'priority' => TicketPriority::Tinggi,
            'due_at' => now()->addDay(),
        ]);

        // 2. Diproses + Tinggi + overdue (must count once in needs_attention)
        Ticket::factory()->for($category)->create([
            'status' => TicketStatus::Diproses,
            'priority' => TicketPriority::Tinggi,
            'due_at' => now()->subHour(),
        ]);

        // 3. Menunggu + Sedang + overdue
        Ticket::factory()->for($category)->create([
            'status' => TicketStatus::Menunggu,
            'priority' => TicketPriority::Sedang,
            'due_at' => now()->subDays(2),
        ]);

        // 4. Selesai + Tinggi + past due (must NOT count as overdue/high-priority/attention)
        Ticket::factory()->for($category)->create([
            'status' => TicketStatus::Selesai,
            'priority' => TicketPriority::Tinggi,
            'due_at' => now()->subDays(3),
        ]);

        // 5. Soft-deleted ticket (must be excluded everywhere)
        $trashed = Ticket::factory()->for($category)->create([
            'status' => TicketStatus::Baru,
            'priority' => TicketPriority::Tinggi,
            'due_at' => now()->subHour(),
        ]);
        $trashed->delete();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();

        $metrics = $response->viewData('metrics');
        $statusDistribution = $response->viewData('statusDistribution');

        $this->assertSame([
            'total' => 4,
            'needs_action' => 2,
            'new_count' => 1,
            'in_progress_count' => 1,
            'resolved_count' => 1,
            'completion_rate' => 25,
            'needs_attention' => 3,
            'high_priority_count' => 2,
            'overdue_count' => 2,
        ], $metrics);

        $this->assertSame(['baru', 'diproses', 'menunggu', 'selesai'], array_column($statusDistribution, 'status'));
        $this->assertSame(['Baru', 'Diproses', 'Menunggu', 'Selesai'], array_column($statusDistribution, 'label'));
        $this->assertSame([1, 1, 1, 1], array_column($statusDistribution, 'count'));
        $this->assertSame([25, 25, 25, 25], array_column($statusDistribution, 'percentage'));
    }

    public function test_dashboard_returns_six_latest_active_tickets_with_eager_loaded_category(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Jaringan']);

        $created = [];
        for ($i = 1; $i <= 8; $i++) {
            $ticket = Ticket::factory()->for($category)->create([
                'title' => "Tiket {$i}",
            ]);
            $ticket->forceFill([
                'created_at' => now()->subHours(10 - $i),
                'updated_at' => now()->subHours(10 - $i),
            ])->saveQuietly();
            $created[] = $ticket;
        }

        $trashedLatest = Ticket::factory()->for($category)->create([
            'title' => 'Tiket Terhapus Terbaru',
        ]);
        $trashedLatest->forceFill(['created_at' => now()->addMinute()])->saveQuietly();
        $trashedLatest->delete();

        $wasPreventingLazyLoading = Model::preventsLazyLoading();
        Model::preventLazyLoading();

        try {
            $response = $this->actingAs($user)->get(route('dashboard'));
            $response->assertOk();

            $recentTickets = $response->viewData('recentTickets');

            $this->assertCount(6, $recentTickets);
            $this->assertSame(
                ['Tiket 8', 'Tiket 7', 'Tiket 6', 'Tiket 5', 'Tiket 4', 'Tiket 3'],
                $recentTickets->pluck('title')->all(),
            );

            foreach ($recentTickets as $recentTicket) {
                $this->assertTrue($recentTicket->relationLoaded('category'));
                $this->assertSame('Jaringan', $recentTicket->category->name);
            }
        } finally {
            Model::preventLazyLoading($wasPreventingLazyLoading);
        }
    }
}
