@extends('layouts.app')

@section('title', 'Support Tickets')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Support Tickets</h1>
        <a class="btn btn-primary" href="{{ route('tickets.create') }}">Create Ticket</a>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form class="row g-3" method="GET" action="{{ route('tickets.index') }}">
                <div class="col-md-5">
                    <label class="form-label">Search</label>
                    <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Subject or message">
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
                <div class="col-md-2">
                    <label class="form-label">Priority</label>
                    <select class="form-select" name="priority">
                        <option value="">All</option>
                        @foreach(['urgent', 'normal', 'low'] as $priority)
                            <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button class="btn btn-primary w-100">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('tickets.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table mb-0">
            <thead><tr><th>Subject</th><th>Priority</th><th>Status</th><th>Created</th><th></th></tr></thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->subject }}</td>
                        <td><span class="badge {{ $ticket->priority === 'urgent' ? 'text-bg-danger' : 'text-bg-light' }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $ticket->status) }}</span></td>
                        <td>{{ $ticket->created_at->format('d M Y') }}</td>
                        <td class="text-end"><a href="{{ route('tickets.show', $ticket) }}">Open Thread</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $tickets->links() }}</div>
@endsection
