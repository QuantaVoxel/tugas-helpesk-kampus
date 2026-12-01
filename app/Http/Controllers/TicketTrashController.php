<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketTrashController extends Controller
{
    /**
     * Display a paginated list of soft-deleted tickets in the trash.
     */
    public function index(): View
    {
        $tickets = Ticket::onlyTrashed()
            ->with('category')
            ->latest('deleted_at')
            ->paginate(10);

        return view('tickets.trash', compact('tickets'));
    }

    /**
     * Restore a soft-deleted ticket back to active status.
     */
    public function restore(Request $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->trashed()) {
            DB::transaction(function () use ($request, $ticket): void {
                $ticket->restore();

                TicketActivity::record(
                    $ticket,
                    $request->user(),
                    'restored',
                    "Tiket {$ticket->code} dipulihkan dari tempat sampah.",
                );
            });
        }

        return redirect()
            ->route('tickets.trash')
            ->with('success', "Tiket {$ticket->code} berhasil dipulihkan.");
    }

    /**
     * Permanently delete a soft-deleted ticket from the database.
     */
    public function forceDestroy(Ticket $ticket): RedirectResponse
    {
        $code = $ticket->code;
        $ticket->forceDelete();

        return redirect()
            ->route('tickets.trash')
            ->with('success', "Tiket {$code} berhasil dihapus permanen.");
    }
}
