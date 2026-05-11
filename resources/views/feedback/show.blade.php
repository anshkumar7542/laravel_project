@extends('layouts.app')

@section('title', 'Feedback Details')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4">Feedback Details</h1>
            <p class="text-muted mb-2">
                Product: {{ $feedback->product }} |
                Rating: {{ $feedback->rating }}/5 |
                Sentiment: {{ ucfirst($feedback->sentiment) }} |
                Submitted: {{ $feedback->created_at->format('d M Y H:i') }}
            </p>
            <p>{{ $feedback->comment }}</p>
            <a class="btn btn-primary" href="{{ route('feedback.edit', $feedback) }}">Edit</a>
            <a class="btn btn-secondary" href="{{ route('feedback.index') }}">Back</a>
        </div>
    </div>
@endsection
