@extends('layouts.app')

@section('title', 'Edit Feedback')

@section('content')
    <h1 class="h3 mb-4">Edit Feedback</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('feedback.update', $feedback) }}">
                @csrf
                @method('PUT')
                @include('feedback.partials.form', ['buttonText' => 'Update Feedback'])
            </form>
        </div>
    </div>
@endsection
