@extends('layouts.app')

@section('title', 'Manage Tickets')

@section('content')
    <h1 class="h3 mb-4">Manage Tickets</h1>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form class="row g-3" method="GET" action="{{ route('admin.tickets.index') }}">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Customer, subject, or message">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All statuses</option>
                        @foreach(['open', 'in_progress', 'resolved'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" name="priority">
                        <option value="">All priorities</option>
                        @foreach(['urgent', 'normal', 'low'] as $priority)
                            <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button class="btn btn-primary w-100">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.tickets.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table mb-0">
            <thead><tr><th>Customer</th><th>Subject</th><th>Priority</th><th>Status</th><th>Created</th><th></th></tr></thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->user->name }}</td>
                        <td>{{ $ticket->product }}</td>
                        <td>{{ $ticket->subject }}</td>
                        <td><span class="badge {{ $ticket->priority === 'urgent' ? 'text-bg-danger' : 'text-bg-light' }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td>{{ str_replace('_', ' ', $ticket->status) }}</td>
                        <td>{{ $ticket->created_at->format('d M Y') }}</td>
                        <td class="text-end"><a href="{{ route('admin.tickets.show', $ticket) }}">Manage Thread</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $tickets->links() }}</div>
@endsection
