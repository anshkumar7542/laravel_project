@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
    <div class="card border-0 shadow-soft mb-4 overflow-hidden">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="page-kicker mb-2">Customer workspace</div>
                    <h1 class="h2 mb-2">Welcome back, {{ auth()->user()->name }}</h1>
                    <p class="text-muted mb-0">Track support requests, send feedback, and review recent activity from one place.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-primary btn-lg" href="{{ route('tickets.create') }}">New Ticket</a>
                    <a class="btn btn-outline-primary btn-lg mt-2 mt-sm-0 ms-sm-2" href="{{ route('feedback.create') }}">Send Feedback</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card metric-card shadow-sm h-100"><div class="card-body"><div class="text-muted">Feedback Sent</div><div class="display-6 fw-semibold">{{ $feedbackCount }}</div></div></div>
        </div>
        <div class="col-md-4">
            <div class="card metric-card shadow-sm h-100"><div class="card-body"><div class="text-muted">Open Tickets</div><div class="display-6 fw-semibold">{{ $openTickets }}</div></div></div>
        </div>
        <div class="col-md-4">
            <div class="card metric-card shadow-sm h-100"><div class="card-body"><div class="text-muted">Account Type</div><div class="display-6 fw-semibold">Customer</div></div></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-soft h-100">
                <div class="card-header bg-white fw-semibold">Latest Tickets</div>
                <div class="card-body p-0 table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Subject</th><th>Priority</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @forelse($latestTickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->subject }}</td>
                                    <td><span class="badge {{ $ticket->priority === 'urgent' ? 'text-bg-danger' : 'text-bg-light' }}">{{ ucfirst($ticket->priority) }}</span></td>
                                    <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $ticket->status) }}</span></td>
                                    <td class="text-end"><a href="{{ route('tickets.show', $ticket) }}">View</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No tickets yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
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
