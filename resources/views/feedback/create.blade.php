@extends('layouts.app')

@section('title', 'Submit Feedback')

@section('content')
    <h1 class="h3 mb-4">Submit Feedback</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('feedback.store') }}">
                @csrf
                @include('feedback.partials.form', ['buttonText' => 'Submit Feedback'])
            </form>
        </div>
    </div>
@endsection
