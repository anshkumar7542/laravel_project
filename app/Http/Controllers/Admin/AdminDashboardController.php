<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Ticket;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $feedbackSentiments = Feedback::query()
            ->selectRaw('sentiment, COUNT(*) as total')
            ->groupBy('sentiment')
            ->pluck('total', 'sentiment');

        $ticketStatuses = Ticket::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ticketStatusCounts = [
            'open' => (int) ($ticketStatuses['open'] ?? 0),
            'in_progress' => (int) ($ticketStatuses['in_progress'] ?? 0),
            'resolved' => (int) ($ticketStatuses['resolved'] ?? 0),
        ];

        $feedbackSentimentCounts = [
            'positive' => (int) ($feedbackSentiments['positive'] ?? 0),
            'neutral' => (int) ($feedbackSentiments['neutral'] ?? 0),
            'negative' => (int) ($feedbackSentiments['negative'] ?? 0),
        ];

        $recentFeedback = Feedback::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Feedback $feedback) => [
                'type' => 'Feedback',
                'title' => $feedback->user->name.' submitted '.ucfirst($feedback->sentiment).' feedback',
                'description' => str($feedback->comment)->limit(80),
                'created_at' => $feedback->created_at,
                'url' => route('admin.feedback.show', $feedback),
            ]);

        $recentTickets = Ticket::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Ticket $ticket) => [
                'type' => 'Ticket',
                'title' => $ticket->user->name.' opened '.$ticket->subject,
                'description' => 'Priority: '.ucfirst($ticket->priority).' | Status: '.str_replace('_', ' ', $ticket->status),
                'created_at' => $ticket->created_at,
                'url' => route('admin.tickets.show', $ticket),
            ]);

        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalFeedbacks' => Feedback::count(),
            'positiveFeedbacks' => $feedbackSentimentCounts['positive'],
            'negativeFeedbacks' => $feedbackSentimentCounts['negative'],
            'totalTickets' => Ticket::count(),
            'ticketStatusCounts' => $ticketStatusCounts,
            'feedbackSentimentCounts' => $feedbackSentimentCounts,
            'latestTickets' => Ticket::with('user')->latest()->take(5)->get(),
            'recentActivities' => $recentFeedback->concat($recentTickets)->sortByDesc('created_at')->take(6),
        ]);
    }
}
