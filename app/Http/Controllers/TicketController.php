<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketNoteRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    /**
     * Display a paginated, filterable, and sortable list of active tickets.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'status' => (string) $request->input('status', ''),
            'priority' => (string) $request->input('priority', ''),
            'category' => (string) $request->input('category', ''),
            'sort' => (string) $request->input('sort', 'terbaru'),
        ];

        $query = Ticket::query()->with('category');

        if ($filters['search'] !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $term = "%{$filters['search']}%";

            $query->where(function (Builder $searchQuery) use ($operator, $term): void {
                $searchQuery
                    ->where('code', $operator, $term)
                    ->orWhere('title', $operator, $term)
                    ->orWhere('reporter_name', $operator, $term)
                    ->orWhere('location', $operator, $term);
            });
        }

        if ($filters['status'] !== '' && TicketStatus::tryFrom($filters['status']) !== null) {
            $query->where('status', $filters['status']);
        }

        if ($filters['priority'] !== '' && TicketPriority::tryFrom($filters['priority']) !== null) {
            $query->where('priority', $filters['priority']);
        }

        if ($filters['category'] !== '' && ctype_digit($filters['category'])) {
            $query->where('category_id', (int) $filters['category']);
        }

        match ($filters['sort']) {
            'terlama' => $query->orderBy('created_at')->orderBy('id'),
            'prioritas_tertinggi' => $query
                ->orderByRaw(
                    'CASE priority WHEN ? THEN 1 WHEN ? THEN 2 WHEN ? THEN 3 ELSE 4 END ASC',
                    [
                        TicketPriority::Tinggi->value,
                        TicketPriority::Sedang->value,
                        TicketPriority::Rendah->value,
                    ],
                )
                ->orderByDesc('created_at')
                ->orderByDesc('id'),
            'target_terdekat' => $query
                ->orderByRaw('CASE WHEN due_at IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('due_at')
                ->orderByDesc('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $tickets = $query->paginate(10)->withQueryString();
        $categories = Category::query()->active()->orderBy('name')->get();
        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();
        $trashCount = Ticket::onlyTrashed()->count();

        return view('tickets.index', compact(
            'tickets',
            'categories',
            'statuses',
            'priorities',
            'filters',
            'trashCount',
        ));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create(): View
    {
        $categories = Category::query()->active()->orderBy('name')->get();
        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();

        return view('tickets.create', compact('categories', 'statuses', 'priorities'));
    }

    /**
     * Store a newly created ticket and record its creation activity.
     */
    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = DB::transaction(function () use ($request): Ticket {
            $data = $request->validated();
            $data['status'] = $data['status'] ?? TicketStatus::Baru->value;
            $data['created_by'] = $request->user()?->id;

            $ticket = Ticket::create($data);

            TicketActivity::record(
                $ticket,
                $request->user(),
                'created',
                "Tiket {$ticket->code} dibuat untuk pelapor {$ticket->reporter_name}.",
                [
                    'status' => $ticket->status->value,
                    'priority' => $ticket->priority->value,
                ],
            );

            return $ticket;
        });

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', "Tiket {$ticket->code} berhasil dibuat.");
    }

    /**
     * Display the specified ticket with its category and chronological activity log.
     */
    public function show(Ticket $ticket): View
    {
        $ticket->load([
            'category',
            'creator',
            'activities' => fn ($query) => $query->with('user')->latest('created_at')->latest('id'),
        ]);

        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();

        return view('tickets.show', compact('ticket', 'statuses', 'priorities'));
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit(Ticket $ticket): View
    {
        $categories = Category::query()->active()->orderBy('name')->get();
        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();

        return view('tickets.edit', compact('ticket', 'categories', 'statuses', 'priorities'));
    }

    /**
     * Update the specified ticket and log any status or attribute changes.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        DB::transaction(function () use ($request, $ticket): void {
            $previousStatus = $ticket->status;

            $ticket->fill($request->validated());
            $dirtyFields = array_keys($ticket->getDirty());
            $ticket->save();

            if (in_array('status', $dirtyFields, true) && $previousStatus !== $ticket->status) {
                TicketActivity::record(
                    $ticket,
                    $request->user(),
                    'status_changed',
                    "Status tiket diubah dari {$previousStatus->label()} menjadi {$ticket->status->label()}.",
                    [
                        'from' => $previousStatus->value,
                        'to' => $ticket->status->value,
                    ],
                );
            }

            $nonStatusFields = array_values(array_diff($dirtyFields, ['status']));
            if ($nonStatusFields !== []) {
                TicketActivity::record(
                    $ticket,
                    $request->user(),
                    'updated',
                    'Detail tiket diperbarui.',
                    ['fields' => $nonStatusFields],
                );
            }
        });

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', "Tiket {$ticket->code} berhasil diperbarui.");
    }

    /**
     * Quickly update only the status of the specified ticket.
     */
    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $newStatus = TicketStatus::from($request->validated('status'));
        $previousStatus = $ticket->status;

        if ($previousStatus !== $newStatus) {
            DB::transaction(function () use ($request, $ticket, $previousStatus, $newStatus): void {
                $ticket->update(['status' => $newStatus]);

                TicketActivity::record(
                    $ticket,
                    $request->user(),
                    'status_changed',
                    "Status tiket diubah dari {$previousStatus->label()} menjadi {$newStatus->label()}.",
                    [
                        'from' => $previousStatus->value,
                        'to' => $newStatus->value,
                    ],
                );
            });
        }

        return redirect()
            ->back(fallback: route('tickets.show', $ticket))
            ->with('success', "Status tiket {$ticket->code} diperbarui menjadi {$newStatus->label()}.");
    }

    /**
     * Store an internal staff note on the specified ticket's activity timeline.
     */
    public function storeNote(StoreTicketNoteRequest $request, Ticket $ticket): RedirectResponse
    {
        TicketActivity::record(
            $ticket,
            $request->user(),
            'note',
            $request->validated('note'),
        );

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Catatan internal berhasil ditambahkan.');
    }

    /**
     * Soft-delete the specified ticket and move it to trash.
     */
    public function destroy(Request $request, Ticket $ticket): RedirectResponse
    {
        DB::transaction(function () use ($request, $ticket): void {
            $ticket->delete();

            TicketActivity::record(
                $ticket,
                $request->user(),
                'deleted',
                "Tiket {$ticket->code} dipindahkan ke tempat sampah.",
            );
        });

        return redirect()
            ->route('tickets.index')
            ->with('success', "Tiket {$ticket->code} dipindahkan ke tempat sampah.");
    }
}
