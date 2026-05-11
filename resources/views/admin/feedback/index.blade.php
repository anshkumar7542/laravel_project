@extends('layouts.app')

@section('title', 'All Feedback')

@section('content')
    <h1 class="h3 mb-4">All Customer Feedback</h1>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form class="row g-3" method="GET" action="{{ route('admin.feedback.index') }}">
                <div class="col-md-5">
                    <label class="form-label">Search</label>
                    <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Customer, email, or comment">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sentiment</label>
                    <select class="form-select" name="sentiment">
                        <option value="">All sentiments</option>
                        @foreach(['positive', 'neutral', 'negative'] as $sentiment)
                            <option value="{{ $sentiment }}" @selected(request('sentiment') === $sentiment)>{{ ucfirst($sentiment) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Rating</label>
                    <select class="form-select" name="rating">
                        <option value="">All</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((string) request('rating') === (string) $i)>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button class="btn btn-primary w-100">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.feedback.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Sentiment</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($feedback as $item)
                    <tr>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->product }}</td>
                        <td>{{ $item->rating }}/5</td>
                        <td>{{ Str::limit($item->comment, 70) }}</td>
                        <td><span class="badge text-bg-secondary">{{ ucfirst($item->sentiment) }}</span></td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td class="text-end"><a href="{{ route('admin.feedback.show', $item) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No feedback found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $feedback->links() }}</div>
@endsection
