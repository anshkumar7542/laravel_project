@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    {{-- Unit II + III: Controller passes analytics arrays to this Blade view. --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Admin Dashboard</h1>
            <p class="text-muted mb-0">Academic dashboard using controller queries and Bootstrap cards.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card metric-card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Users</div>
                    <div class="display-6 fw-semibold">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card metric-card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Feedbacks</div>
                    <div class="display-6 fw-semibold">{{ $totalFeedbacks }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card metric-card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Positive Feedback</div>
                    <div class="display-6 fw-semibold text-success">{{ $positiveFeedbacks }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card metric-card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Negative Feedback</div>
                    <div class="display-6 fw-semibold text-danger">{{ $negativeFeedbacks }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-soft h-100">
                <div class="card-header bg-white fw-semibold">Feedback Sentiment</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Positive</span><strong>{{ $feedbackSentimentCounts['positive'] }}</strong></div>
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Neutral</span><strong>{{ $feedbackSentimentCounts['neutral'] }}</strong></div>
                    <div class="d-flex justify-content-between py-2"><span>Negative</span><strong>{{ $feedbackSentimentCounts['negative'] }}</strong></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-soft h-100">
                <div class="card-header bg-white fw-semibold">Ticket Status</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Total</span><strong>{{ $totalTickets }}</strong></div>
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Open</span><strong>{{ $ticketStatusCounts['open'] }}</strong></div>
                    <div class="d-flex justify-content-between border-bottom py-2"><span>In Progress</span><strong>{{ $ticketStatusCounts['in_progress'] }}</strong></div>
                    <div class="d-flex justify-content-between py-2"><span>Resolved</span><strong>{{ $ticketStatusCounts['resolved'] }}</strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card border-0 shadow-soft h-100">
                <div class="card-header bg-white fw-semibold">Latest Support Tickets</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Customer</th><th>Subject</th><th>Priority</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @forelse($latestTickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->user->name }}</td>
                                    <td>{{ $ticket->subject }}</td>
                                    <td><span class="badge {{ $ticket->priority === 'urgent' ? 'text-bg-danger' : 'text-bg-light' }}">{{ ucfirst($ticket->priority) }}</span></td>
                                    <td>{{ str_replace('_', ' ', $ticket->status) }}</td>
                                    <td class="text-end"><a href="{{ route('admin.tickets.show', $ticket) }}">Manage</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No tickets yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card border-0 shadow-soft h-100">
                <div class="card-header bg-white fw-semibold">Recent Activity</div>
                <div class="list-group list-group-flush">
                    @forelse($recentActivities as $activity)
                        <a class="list-group-item list-group-item-action" href="{{ $activity['url'] }}">
                            <div class="d-flex justify-content-between gap-3">
                                <strong>{{ $activity['title'] }}</strong>
                                <span class="text-muted small">{{ $activity['created_at']->diffForHumans() }}</span>
                            </div>
                            <div class="small text-muted">{{ $activity['type'] }} | {{ $activity['description'] }}</div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">No activity yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
