<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        // Unit II + IV: Request data is used for search/filter.
        // Unit VI: Eloquent query retrieves customer tickets.
        $tickets = Ticket::where('user_id', $request->user()->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('subject', 'like', '%'.$request->search.'%')
                        ->orWhere('message', 'like', '%'.$request->search.'%')
                        ->orWhere('product', 'like', '%'.$request->search.'%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('priority'), function ($query) use ($request) {
                $query->where('priority', $request->priority);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        // Unit V: Validate request data before creating a ticket.
        $data = $request->validate([
            'product' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'priority' => ['required', 'in:urgent,normal,low'],
        ]);

        // Unit VI: Eloquent create operation.
        $ticket = $request->user()->tickets()->create($data);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Support ticket created successfully.');
    }

    public function show(Request $request, Ticket $ticket)
    {
        // Unit II: {ticket} route parameter is resolved through route model binding.
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $ticket->load(['user', 'replies.user']);

        return view('tickets.show', compact('ticket'));
    }

    public function reopen(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        abort_unless($ticket->status === 'resolved', 403);
        abort_unless($ticket->updated_at->greaterThan(now()->subHours(2)), 403);

        $ticket->update(['status' => 'open']);

        return back()->with('success', 'Ticket reopened successfully. Our support team will review it again.');
    }
}
