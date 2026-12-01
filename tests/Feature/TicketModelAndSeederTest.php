<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TicketModelAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_auto_generates_unique_code_and_ignores_mass_assigned_code(): void
    {
        $this->travelTo('2026-12-02 10:00:00');
        $category = Category::factory()->create();
        $user = User::factory()->create();

        $first = Ticket::create([
            'code' => 'CUSTOM-OVERRIDE',
            'title' => 'WiFi Gedung A lambat',
            'description' => 'Koneksi lambat sejak pagi.',
            'category_id' => $category->id,
            'reporter_name' => 'Salman',
            'created_by' => $user->id,
        ]);

        $second = Ticket::create([
            'title' => 'Printer ruang TU macet',
            'description' => 'Paper jam berulang.',
            'category_id' => $category->id,
            'reporter_name' => 'Dewi',
            'created_by' => $user->id,
        ]);

        $this->assertMatchesRegularExpression('/^TKT-261202-[A-Z0-9]{5}$/', $first->code);
        $this->assertNotSame('CUSTOM-OVERRIDE', $first->code);
        $this->assertMatchesRegularExpression('/^TKT-261202-[A-Z0-9]{5}$/', $second->code);
        $this->assertNotSame($first->code, $second->code);
    }

    public function test_ticket_sets_and_clears_resolved_at_on_status_transitions(): void
    {
        $this->travelTo('2026-12-02 14:30:00');
        $ticket = Ticket::factory()->create([
            'status' => TicketStatus::Baru,
            'resolved_at' => null,
        ]);

        $this->assertNull($ticket->resolved_at);

        $ticket->update(['status' => TicketStatus::Selesai]);

        $this->assertSame(TicketStatus::Selesai, $ticket->status);
        $this->assertSame('2026-12-02 14:30:00', $ticket->resolved_at?->format('Y-m-d H:i:s'));

        $ticket->update(['status' => TicketStatus::Diproses]);

        $this->assertSame(TicketStatus::Diproses, $ticket->status);
        $this->assertNull($ticket->resolved_at);
    }

    public function test_ticket_created_as_selesai_sets_resolved_at_automatically(): void
    {
        $this->travelTo('2026-12-02 09:15:00');

        $ticket = Ticket::factory()->create([
            'status' => TicketStatus::Selesai,
            'resolved_at' => null,
        ]);

        $this->assertSame('2026-12-02 09:15:00', $ticket->resolved_at?->format('Y-m-d H:i:s'));
    }

    public function test_ticket_is_overdue_respects_due_date_and_status(): void
    {
        $this->travelTo('2026-12-02 12:00:00');

        $overdueTicket = Ticket::factory()->make([
            'status' => TicketStatus::Diproses,
            'due_at' => now()->subMinute(),
        ]);

        $resolvedPastDueTicket = Ticket::factory()->make([
            'status' => TicketStatus::Selesai,
            'due_at' => now()->subDay(),
        ]);

        $upcomingTicket = Ticket::factory()->make([
            'status' => TicketStatus::Baru,
            'due_at' => now()->addHour(),
        ]);

        $noDueDateTicket = Ticket::factory()->make([
            'status' => TicketStatus::Menunggu,
            'due_at' => null,
        ]);

        $this->assertTrue($overdueTicket->isOverdue());
        $this->assertFalse($resolvedPastDueTicket->isOverdue());
        $this->assertFalse($upcomingTicket->isOverdue());
        $this->assertFalse($noDueDateTicket->isOverdue());
    }

    public function test_ticket_relationships_and_soft_delete_restore_work(): void
    {
        $user = User::factory()->create(['role_label' => 'Petugas Helpdesk']);
        $category = Category::factory()->create(['name' => 'Jaringan', 'slug' => 'jaringan']);
        $ticket = Ticket::factory()->for($category)->for($user, 'creator')->create();
        $activity = TicketActivity::factory()->for($ticket)->for($user)->create([
            'type' => 'created',
            'meta' => ['source' => 'portal'],
        ]);

        $this->assertSame($category->id, $ticket->category->id);
        $this->assertSame($user->id, $ticket->creator->id);
        $this->assertCount(1, $ticket->activities);
        $this->assertSame(['source' => 'portal'], $activity->meta);
        $this->assertSame('Petugas Helpdesk', $user->role_label);

        $ticket->delete();
        $this->assertSoftDeleted($ticket);

        $ticket->restore();
        $this->assertNotSoftDeleted($ticket);
    }

    /**
     * @return array<string, array{0: TicketStatus, 1: string}>
     */
    public static function statusProvider(): array
    {
        return [
            'baru' => [TicketStatus::Baru, 'Baru'],
            'diproses' => [TicketStatus::Diproses, 'Diproses'],
            'menunggu' => [TicketStatus::Menunggu, 'Menunggu'],
            'selesai' => [TicketStatus::Selesai, 'Selesai'],
        ];
    }

    #[DataProvider('statusProvider')]
    public function test_ticket_status_enum_exposes_label_and_badge_style(TicketStatus $status, string $expectedLabel): void
    {
        $style = $status->badgeStyle();

        $this->assertSame($expectedLabel, $status->label());
        $this->assertArrayHasKey('bg', $style);
        $this->assertArrayHasKey('text', $style);
        $this->assertArrayHasKey('dot', $style);
        $this->assertArrayHasKey('border', $style);
        $this->assertArrayHasKey('bar', $style);
        $this->assertArrayHasKey('color', $style);
    }

    /**
     * @return array<string, array{0: TicketPriority, 1: string}>
     */
    public static function priorityProvider(): array
    {
        return [
            'rendah' => [TicketPriority::Rendah, 'Rendah'],
            'sedang' => [TicketPriority::Sedang, 'Sedang'],
            'tinggi' => [TicketPriority::Tinggi, 'Tinggi'],
        ];
    }

    #[DataProvider('priorityProvider')]
    public function test_ticket_priority_enum_exposes_label_and_badge_style(TicketPriority $priority, string $expectedLabel): void
    {
        $style = $priority->badgeStyle();

        $this->assertSame($expectedLabel, $priority->label());
        $this->assertArrayHasKey('bg', $style);
        $this->assertArrayHasKey('text', $style);
        $this->assertArrayHasKey('dot', $style);
        $this->assertArrayHasKey('border', $style);
        $this->assertArrayHasKey('color', $style);
    }

    public function test_database_seeder_populates_admin_categories_and_tickets(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@kampus.test')->first();

        $this->assertNotNull($admin);
        $this->assertSame('Administrator Helpdesk', $admin->name);
        $this->assertSame('Petugas Helpdesk', $admin->role_label);

        $this->assertSame(6, Category::count());
        $this->assertSame(25, Ticket::count());
        $this->assertSame(1, Ticket::onlyTrashed()->count());
        $this->assertSame(6, Ticket::where('status', TicketStatus::Baru)->count());
        $this->assertSame(6, Ticket::where('status', TicketStatus::Diproses)->count());
        $this->assertSame(6, Ticket::where('status', TicketStatus::Menunggu)->count());
        $this->assertSame(7, Ticket::where('status', TicketStatus::Selesai)->count());
        $this->assertGreaterThan(0, Ticket::overdue()->count());
        $this->assertGreaterThan(0, TicketActivity::count());
    }
}
