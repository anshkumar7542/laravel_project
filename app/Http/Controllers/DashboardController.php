<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $recentFeedback = Feedback::where('user_id', $request->user()->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Feedback $feedback) => [
                'type' => 'Feedback',
                'title' => ucfirst($feedback->sentiment).' feedback submitted',
                'description' => str($feedback->comment)->limit(80),
                'created_at' => $feedback->created_at,
                'url' => route('feedback.show', $feedback),
            ]);

        $recentTickets = Ticket::where('user_id', $request->user()->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Ticket $ticket) => [
                'type' => 'Ticket',
                'title' => $ticket->subject,
                'description' => 'Priority: '.ucfirst($ticket->priority).' | Status: '.str_replace('_', ' ', $ticket->status),
                'created_at' => $ticket->created_at,
                'url' => route('tickets.show', $ticket),
            ]);

        return view('customer.dashboard', [
            'feedbackCount' => Feedback::where('user_id', $request->user()->id)->count(),
            'openTickets' => Ticket::where('user_id', $request->user()->id)->where('status', '!=', 'resolved')->count(),
            'latestTickets' => Ticket::where('user_id', $request->user()->id)->latest()->take(5)->get(),
            'recentActivities' => $recentFeedback->concat($recentTickets)->sortByDesc('created_at')->take(6),
        ]);
    }
}
