@extends('layouts.app')

@section('title', 'Manage Ticket')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h1 class="h4">{{ $ticket->subject }}</h1>
                    <p class="text-muted">From {{ $ticket->user->name }} | Product: {{ $ticket->product }} | Priority: {{ ucfirst($ticket->priority) }} | Status: {{ str_replace('_', ' ', $ticket->status) }}</p>
                    <p>{{ $ticket->message }}</p>
                </div>
            </div>

            <h2 class="h5 mb-3">Threaded Replies</h2>
            @forelse($ticket->replies as $reply)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>{{ $reply->user->name }}</strong>
                            <span class="text-muted small">{{ $reply->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <p class="mb-0">{{ $reply->message }}</p>
                    </div>
                </div>
            @empty
                <div class="alert alert-light border">No replies yet.</div>
            @endforelse
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
                        @csrf
                        @method('PUT')
                        <label class="form-label">Status</label>
                        <select class="form-select mb-3" name="status">
                            @foreach(['open', 'in_progress', 'resolved'] as $status)
                                <option value="{{ $status }}" @selected($ticket->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Reply to Customer</h2>
                    <form method="POST" action="{{ route('admin.tickets.replies.store', $ticket) }}">
                        @csrf
                        <textarea class="form-control mb-3" name="message" rows="5" required>{{ old('message') }}</textarea>
                        <button class="btn btn-primary w-100">Send Reply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
