<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        // Unit II + III: Nested route parameter /tickets/{ticket}/replies.
        $this->authorizeReply($request, $ticket);

        // Unit V: Validate reply input from a CSRF-protected form.
        $data = $request->validate([
            'message' => ['required', 'string'],
        ]);

        $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Reply added successfully.');
    }

    private function authorizeReply(Request $request, Ticket $ticket): void
    {
        if ($request->user()->isAdmin()) {
            return;
        }

        abort_unless($ticket->user_id === $request->user()->id, 403);
    }
}
