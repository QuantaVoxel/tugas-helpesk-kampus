<?php

namespace Database\Factories;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(TicketStatus::cases());

        return [
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'category_id' => Category::factory(),
            'status' => $status,
            'priority' => fake()->randomElement(TicketPriority::cases()),
            'reporter_name' => fake()->name(),
            'reporter_email' => fake()->safeEmail(),
            'location' => fake()->randomElement([
                'Gedung Rektorat Lt. 2',
                'Lab Komputer Terpadu 1',
                'Perpustakaan Pusat',
                'Ruang Kuliah A204',
                'Fakultas Teknik Lt. 3',
                'Gedung Pascasarjana',
            ]),
            'assignee_name' => $status === TicketStatus::Baru ? null : 'Administrator Helpdesk',
            'created_by' => User::factory(),
            'due_at' => now()->addDays(fake()->numberBetween(1, 5)),
            'resolved_at' => $status === TicketStatus::Selesai ? now()->subHours(fake()->numberBetween(1, 48)) : null,
        ];
    }

    /**
     * Indicate that the ticket is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TicketStatus::Diproses,
            'due_at' => now()->subDays(2),
            'resolved_at' => null,
        ]);
    }

    /**
     * Indicate that the ticket is resolved.
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TicketStatus::Selesai,
            'resolved_at' => now()->subDay(),
        ]);
    }
}
