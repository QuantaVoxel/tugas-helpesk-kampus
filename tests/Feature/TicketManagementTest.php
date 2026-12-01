<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login_for_ticket_routes(): void
    {
        $ticket = Ticket::factory()->create();

        $this->get(route('tickets.index'))->assertRedirect(route('login'));
        $this->get(route('tickets.create'))->assertRedirect(route('login'));
        $this->post(route('tickets.store'), [])->assertRedirect(route('login'));
        $this->get(route('tickets.show', $ticket))->assertRedirect(route('login'));
        $this->get(route('tickets.edit', $ticket))->assertRedirect(route('login'));
        $this->put(route('tickets.update', $ticket), [])->assertRedirect(route('login'));
        $this->patch(route('tickets.update-status', $ticket), [])->assertRedirect(route('login'));
        $this->post(route('tickets.notes.store', $ticket), [])->assertRedirect(route('login'));
        $this->delete(route('tickets.destroy', $ticket))->assertRedirect(route('login'));
    }

    public function test_index_paginates_ten_active_tickets_with_eager_loaded_category_and_trash_count(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Jaringan']);

        Ticket::factory()->count(12)->for($category)->create();
        Ticket::factory()->create()->delete();

        $wasPreventingLazyLoading = Model::preventsLazyLoading();
        Model::preventLazyLoading();

        try {
            $response = $this->actingAs($user)->get(route('tickets.index', ['sort' => 'terbaru']));

            $response->assertOk();
            $response->assertViewIs('tickets.index');
            $response->assertViewHasAll([
                'tickets',
                'categories',
                'statuses',
                'priorities',
                'filters',
                'trashCount',
            ]);

            $tickets = $response->viewData('tickets');
            $this->assertCount(10, $tickets);
            $this->assertSame(12, $tickets->total());
            $this->assertSame(1, $response->viewData('trashCount'));
            $this->assertStringContainsString('sort=terbaru', $tickets->nextPageUrl());

            foreach ($tickets as $ticket) {
                $this->assertTrue($ticket->relationLoaded('category'));
                $this->assertSame('Jaringan', $ticket->category->name);
            }
        } finally {
            Model::preventLazyLoading($wasPreventingLazyLoading);
        }
    }

    public function test_index_filters_by_search_status_priority_and_category(): void
    {
        $user = User::factory()->create();
        $network = Category::factory()->create(['name' => 'Jaringan', 'slug' => 'jaringan']);
        $app = Category::factory()->create(['name' => 'Aplikasi', 'slug' => 'aplikasi']);

        $matching = Ticket::factory()->for($network)->create([
            'title' => 'WiFi Gedung Rektorat Terputus',
            'status' => TicketStatus::Baru,
            'priority' => TicketPriority::Tinggi,
            'reporter_name' => 'Salman',
            'location' => 'Gedung Rektorat',
        ]);

        Ticket::factory()->for($app)->create([
            'title' => 'Portal SIAKAD Error',
            'status' => TicketStatus::Selesai,
            'priority' => TicketPriority::Rendah,
            'reporter_name' => 'Budi',
            'location' => 'Lab Komputer',
        ]);

        // Search by title (case-insensitive)
        $this->actingAs($user)
            ->get(route('tickets.index', ['search' => 'rektorat']))
            ->assertOk()
            ->assertViewHas('tickets', fn ($tickets): bool => $tickets->pluck('id')->all() === [$matching->id]);

        // Search by ticket code
        $this->actingAs($user)
            ->get(route('tickets.index', ['search' => strtolower($matching->code)]))
            ->assertOk()
            ->assertViewHas('tickets', fn ($tickets): bool => $tickets->pluck('id')->all() === [$matching->id]);

        // Search by reporter_name & combined filters
        $this->actingAs($user)
            ->get(route('tickets.index', [
                'search' => 'salman',
                'status' => TicketStatus::Baru->value,
                'priority' => TicketPriority::Tinggi->value,
                'category' => $network->id,
            ]))
            ->assertOk()
            ->assertViewHas('tickets', fn ($tickets): bool => $tickets->pluck('id')->all() === [$matching->id]);
    }

    public function test_index_supports_all_sort_modes_including_target_terdekat_nulls_last(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $oldestLowNoDue = Ticket::factory()->for($category)->create([
            'title' => 'Oldest Low',
            'priority' => TicketPriority::Rendah,
            'due_at' => null,
        ]);
        $oldestLowNoDue->forceFill(['created_at' => now()->subDays(3)])->saveQuietly();

        $middleHighFarDue = Ticket::factory()->for($category)->create([
            'title' => 'Middle High',
            'priority' => TicketPriority::Tinggi,
            'due_at' => now()->addDays(5),
        ]);
        $middleHighFarDue->forceFill(['created_at' => now()->subDays(2)])->saveQuietly();

        $newestMediumNearDue = Ticket::factory()->for($category)->create([
            'title' => 'Newest Medium',
            'priority' => TicketPriority::Sedang,
            'due_at' => now()->addHour(),
        ]);
        $newestMediumNearDue->forceFill(['created_at' => now()->subDay()])->saveQuietly();

        // terlama
        $this->actingAs($user)
            ->get(route('tickets.index', ['sort' => 'terlama']))
            ->assertOk()
            ->assertViewHas('tickets', fn ($tickets): bool => $tickets->pluck('title')->all() === [
                'Oldest Low',
                'Middle High',
                'Newest Medium',
            ]);

        // prioritas_tertinggi
        $this->actingAs($user)
            ->get(route('tickets.index', ['sort' => 'prioritas_tertinggi']))
            ->assertOk()
            ->assertViewHas('tickets', fn ($tickets): bool => $tickets->pluck('title')->all() === [
                'Middle High',
                'Newest Medium',
                'Oldest Low',
            ]);

        // target_terdekat (null due_at must come last)
        $this->actingAs($user)
            ->get(route('tickets.index', ['sort' => 'target_terdekat']))
            ->assertOk()
            ->assertViewHas('tickets', fn ($tickets): bool => $tickets->pluck('title')->all() === [
                'Newest Medium',
                'Middle High',
                'Oldest Low',
            ]);
    }

    public function test_create_and_edit_pages_render_with_active_categories_statuses_and_priorities(): void
    {
        $user = User::factory()->create();
        $activeCategory = Category::factory()->create(['name' => 'Aktif']);
        Category::factory()->inactive()->create(['name' => 'Nonaktif']);
        $ticket = Ticket::factory()->for($activeCategory)->create();

        $this->actingAs($user)
            ->get(route('tickets.create'))
            ->assertOk()
            ->assertViewIs('tickets.create')
            ->assertViewHas('categories', fn ($categories): bool => $categories->pluck('name')->all() === ['Aktif'])
            ->assertViewHasAll(['categories', 'statuses', 'priorities']);

        $this->actingAs($user)
            ->get(route('tickets.edit', $ticket))
            ->assertOk()
            ->assertViewIs('tickets.edit')
            ->assertViewHasAll(['ticket', 'categories', 'statuses', 'priorities']);
    }

    public function test_store_validates_with_indonesian_messages(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('tickets.create'))
            ->post(route('tickets.store'), []);

        $response->assertRedirect(route('tickets.create'));
        $response->assertSessionHasErrors([
            'title' => 'Judul tiket wajib diisi.',
            'description' => 'Deskripsi masalah wajib diisi.',
            'category_id' => 'Kategori wajib dipilih.',
            'priority' => 'Prioritas tiket wajib dipilih.',
            'reporter_name' => 'Nama pelapor wajib diisi.',
        ]);
    }

    public function test_store_creates_ticket_generates_code_and_records_created_activity(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($user)->post(route('tickets.store'), [
            'code' => 'SHOULD-BE-IGNORED',
            'title' => 'Proyektor kelas R302 mati total',
            'description' => 'Tidak ada daya meskipun kabel listrik terhubung.',
            'category_id' => $category->id,
            'priority' => TicketPriority::Tinggi->value,
            'status' => TicketStatus::Baru->value,
            'due_at' => '2026-12-05 15:00:00',
            'reporter_name' => 'Dr. Ratna',
            'reporter_email' => 'ratna@kampus.test',
            'location' => 'Gedung C R302',
            'assignee_name' => 'Rizky Pratama',
        ]);

        $ticket = Ticket::firstOrFail();

        $response->assertRedirect(route('tickets.show', $ticket));
        $response->assertSessionHas('success');

        $this->assertNotSame('SHOULD-BE-IGNORED', $ticket->code);
        $this->assertMatchesRegularExpression('/^TKT-\d{6}-[A-Z0-9]{5}$/', $ticket->code);
        $this->assertSame($user->id, $ticket->created_by);
        $this->assertNull($ticket->resolved_at);

        $this->assertDatabaseHas('ticket_activities', [
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'type' => 'created',
        ]);
    }

    public function test_show_displays_ticket_with_category_and_latest_activities(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $older = TicketActivity::factory()->for($ticket)->for($user)->create([
            'type' => 'created',
            'description' => 'Aktivitas pertama',
        ]);
        $older->forceFill(['created_at' => now()->subHour()])->saveQuietly();

        $newer = TicketActivity::factory()->for($ticket)->for($user)->create([
            'type' => 'note',
            'description' => 'Aktivitas terbaru',
        ]);

        $response = $this->actingAs($user)->get(route('tickets.show', $ticket));

        $response->assertOk();
        $response->assertViewIs('tickets.show');
        $response->assertViewHasAll(['ticket', 'statuses', 'priorities']);

        $loadedTicket = $response->viewData('ticket');
        $this->assertTrue($loadedTicket->relationLoaded('category'));
        $this->assertTrue($loadedTicket->relationLoaded('activities'));
        $this->assertSame([$newer->id, $older->id], $loadedTicket->activities->pluck('id')->all());
    }

    public function test_update_modifies_ticket_manages_resolved_at_and_logs_activities(): void
    {
        $this->travelTo('2026-12-02 15:00:00');
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $ticket = Ticket::factory()->for($category)->create([
            'status' => TicketStatus::Baru,
            'resolved_at' => null,
        ]);

        $response = $this->actingAs($user)->put(route('tickets.update', $ticket), [
            'title' => 'Judul Tiket Diperbarui',
            'description' => $ticket->description,
            'category_id' => $category->id,
            'priority' => TicketPriority::Tinggi->value,
            'status' => TicketStatus::Selesai->value,
            'due_at' => null,
            'reporter_name' => $ticket->reporter_name,
            'reporter_email' => $ticket->reporter_email,
            'location' => $ticket->location,
            'assignee_name' => 'Administrator Helpdesk',
        ]);

        $response->assertRedirect(route('tickets.show', $ticket));
        $response->assertSessionHas('success');

        $ticket->refresh();
        $this->assertSame('Judul Tiket Diperbarui', $ticket->title);
        $this->assertSame(TicketStatus::Selesai, $ticket->status);
        $this->assertSame('2026-12-02 15:00:00', $ticket->resolved_at?->format('Y-m-d H:i:s'));

        $this->assertDatabaseHas('ticket_activities', [
            'ticket_id' => $ticket->id,
            'type' => 'status_changed',
        ]);
        $this->assertDatabaseHas('ticket_activities', [
            'ticket_id' => $ticket->id,
            'type' => 'updated',
        ]);
    }

    public function test_update_status_validates_and_toggles_resolved_at_with_activity_log(): void
    {
        $this->travelTo('2026-12-02 16:00:00');
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'status' => TicketStatus::Diproses,
            'resolved_at' => null,
        ]);

        $this->actingAs($user)
            ->from(route('tickets.show', $ticket))
            ->patch(route('tickets.update-status', $ticket), ['status' => 'tidak-valid'])
            ->assertRedirect(route('tickets.show', $ticket))
            ->assertSessionHasErrors(['status' => 'Status tiket tidak valid.']);

        $this->actingAs($user)
            ->from(route('tickets.show', $ticket))
            ->patch(route('tickets.update-status', $ticket), ['status' => TicketStatus::Selesai->value])
            ->assertRedirect(route('tickets.show', $ticket))
            ->assertSessionHas('success');

        $ticket->refresh();
        $this->assertSame(TicketStatus::Selesai, $ticket->status);
        $this->assertNotNull($ticket->resolved_at);

        // Reopen clears resolved_at
        $this->actingAs($user)
            ->from(route('tickets.show', $ticket))
            ->patch(route('tickets.update-status', $ticket), ['status' => TicketStatus::Menunggu->value])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame(TicketStatus::Menunggu, $ticket->status);
        $this->assertNull($ticket->resolved_at);
        $this->assertSame(2, $ticket->activities()->where('type', 'status_changed')->count());
    }

    public function test_store_note_validates_and_appends_note_activity(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($user)
            ->from(route('tickets.show', $ticket))
            ->post(route('tickets.notes.store', $ticket), ['note' => ''])
            ->assertRedirect(route('tickets.show', $ticket))
            ->assertSessionHasErrors(['note' => 'Catatan internal wajib diisi.']);

        $response = $this->actingAs($user)
            ->post(route('tickets.notes.store', $ticket), [
                'note' => 'Sudah dicek ke ruang server, switch perlu restart.',
            ]);

        $response->assertRedirect(route('tickets.show', $ticket));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ticket_activities', [
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'type' => 'note',
            'description' => 'Sudah dicek ke ruang server, switch perlu restart.',
        ]);
    }

    public function test_destroy_soft_deletes_ticket_and_logs_deleted_activity(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($user)->delete(route('tickets.destroy', $ticket));

        $response->assertRedirect(route('tickets.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted($ticket);
        $this->assertDatabaseHas('ticket_activities', [
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'type' => 'deleted',
        ]);
    }
}
