<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title',
    'description',
    'category_id',
    'status',
    'priority',
    'reporter_name',
    'reporter_email',
    'location',
    'assignee_name',
    'created_by',
    'due_at',
    'resolved_at',
])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => TicketStatus::Baru->value,
        'priority' => TicketPriority::Sedang->value,
    ];

    /**
     * Bootstrap the model to generate unique ticket codes and manage resolved_at.
     */
    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket): void {
            if (blank($ticket->code)) {
                $ticket->code = static::generateUniqueCode();
            }

            if ($ticket->status === null) {
                $ticket->status = TicketStatus::Baru;
            }

            if ($ticket->priority === null) {
                $ticket->priority = TicketPriority::Sedang;
            }

            if ($ticket->status === TicketStatus::Selesai && $ticket->resolved_at === null) {
                $ticket->resolved_at = now();
            }
        });

        static::updating(function (Ticket $ticket): void {
            if (! $ticket->isDirty('status')) {
                return;
            }

            if ($ticket->status === TicketStatus::Selesai) {
                if ($ticket->resolved_at === null) {
                    $ticket->resolved_at = now();
                }

                return;
            }

            $ticket->resolved_at = null;
        });
    }

    /**
     * Generate a unique ticket code in the format TKT-YYMMDD-XXXXX.
     */
    public static function generateUniqueCode(): string
    {
        $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $maxIndex = strlen($alphabet) - 1;
        $dateSegment = now()->format('ymd');

        do {
            $suffix = '';
            for ($i = 0; $i < 5; $i++) {
                $suffix .= $alphabet[random_int(0, $maxIndex)];
            }

            $code = "TKT-{$dateSegment}-{$suffix}";
        } while (static::withTrashed()->where('code', $code)->exists());

        return $code;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
            'due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * Determine whether the ticket is past its SLA due date and still unresolved.
     */
    public function isOverdue(): bool
    {
        return $this->due_at !== null
            && $this->due_at->isPast()
            && $this->status !== TicketStatus::Selesai;
    }

    /**
     * Get the category assigned to this ticket.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the staff user who created this ticket.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the activity history entries for this ticket.
     *
     * @return HasMany<TicketActivity, $this>
     */
    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class);
    }

    /**
     * Scope query to unresolved tickets past their due date.
     *
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    #[Scope]
    protected function overdue(Builder $query): Builder
    {
        return $query
            ->where('status', '!=', TicketStatus::Selesai->value)
            ->whereNotNull('due_at')
            ->where('due_at', '<', now());
    }

    /**
     * Scope query to unresolved tickets that are high priority or overdue.
     *
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    #[Scope]
    protected function needsAttention(Builder $query): Builder
    {
        return $query
            ->where('status', '!=', TicketStatus::Selesai->value)
            ->where(function (Builder $subQuery): void {
                $subQuery
                    ->where('priority', TicketPriority::Tinggi->value)
                    ->orWhere(function (Builder $overdueQuery): void {
                        $overdueQuery
                            ->whereNotNull('due_at')
                            ->where('due_at', '<', now());
                    });
            });
    }
}
