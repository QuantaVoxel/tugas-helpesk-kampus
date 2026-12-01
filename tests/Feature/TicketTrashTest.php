<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTrashTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login_for_trash_routes(): void
    {
        $ticket = Ticket::factory()->create();
        $ticket->delete();

        $this->get(route('tickets.trash'))->assertRedirect(route('login'));
        $this->patch(route('tickets.restore', $ticket))->assertRedirect(route('login'));
        $this->delete(route('tickets.force-destroy', $ticket))->assertRedirect(route('login'));
    }

    public function test_trash_index_lists_only_soft_deleted_tickets_paginated(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Ticket::factory()->for($category)->create(['title' => 'Tiket Aktif']);

        $trashed = Ticket::factory()->count(12)->for($category)->create();
        foreach ($trashed as $item) {
            $item->delete();
        }

        $response = $this->actingAs($user)->get(route('tickets.trash'));

        $response->assertOk();
        $response->assertViewIs('tickets.trash');
        $response->assertViewHas('tickets', function ($tickets): bool {
            return $tickets->count() === 10 && $tickets->total() === 12;
        });
    }

    public function test_restore_recovers_soft_deleted_ticket_and_records_activity(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();
        $ticket->delete();

        $response = $this->actingAs($user)->patch(route('tickets.restore', $ticket));

        $response->assertRedirect(route('tickets.trash'));
        $response->assertSessionHas('success');
        $this->assertNotSoftDeleted($ticket);

        $this->assertDatabaseHas('ticket_activities', [
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'type' => 'restored',
        ]);
    }

    public function test_force_destroy_permanently_deletes_ticket_and_cascades_activities(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();
        TicketActivity::factory()->for($ticket)->for($user)->create();
        $ticketId = $ticket->id;

        $ticket->delete();

        $response = $this->actingAs($user)->delete(route('tickets.force-destroy', $ticket));

        $response->assertRedirect(route('tickets.trash'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('tickets', ['id' => $ticketId]);
        $this->assertDatabaseMissing('ticket_activities', ['ticket_id' => $ticketId]);
    }
}
