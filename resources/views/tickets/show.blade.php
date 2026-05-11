@extends('layouts.app')

@section('title', 'Ticket Thread')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-3 align-items-start">
                        <div>
                            <h1 class="h4">{{ $ticket->subject }}</h1>
                            <p class="text-muted mb-0">Product: {{ $ticket->product }} | Priority: {{ ucfirst($ticket->priority) }} | Status: {{ str_replace('_', ' ', $ticket->status) }}</p>
                            @if($ticket->status === 'resolved')
                                @if($ticket->updated_at->greaterThan(now()->subHours(2)))
                                    <div class="alert alert-success mt-3 mb-0 py-2">
                                        This ticket can still be reopened for 2 hours after resolution.
                                    </div>
                                @else
                                    <div class="alert alert-secondary mt-3 mb-0 py-2">
                                        The 2-hour reopen window has expired.
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a class="btn btn-secondary" href="{{ route('tickets.index') }}">Back</a>
                            @if($ticket->status === 'resolved' && $ticket->updated_at->greaterThan(now()->subHours(2)))
                                <form method="POST" action="{{ route('tickets.reopen', $ticket) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">Reopen Ticket</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <p>{{ $ticket->message }}</p>
                    <div class="small text-muted">Opened by {{ $ticket->user->name }} on {{ $ticket->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>

            <h2 class="h5 mb-3">Replies</h2>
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
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Add Reply</h2>
                    <form method="POST" action="{{ route('tickets.replies.store', $ticket) }}">
                        @csrf
                        <textarea class="form-control mb-3" name="message" rows="5" required>{{ old('message') }}</textarea>
                        <button class="btn btn-primary w-100">Reply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
