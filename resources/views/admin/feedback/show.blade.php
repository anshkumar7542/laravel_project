@extends('layouts.app')

@section('title', 'Feedback Details')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4">Feedback from {{ $feedback->user->name }}</h1>
            <p class="text-muted mb-2">
                Email: {{ $feedback->user->email }} |
                Product: {{ $feedback->product }} |
                Rating: {{ $feedback->rating }}/5 |
                Sentiment: {{ ucfirst($feedback->sentiment) }}
            </p>
            <p>{{ $feedback->comment }}</p>
            <a class="btn btn-secondary" href="{{ route('admin.feedback.index') }}">Back</a>
        </div>
    </div>
@endsection
