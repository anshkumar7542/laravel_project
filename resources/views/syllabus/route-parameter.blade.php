@extends('layouts.app')

@section('title', 'Route Parameter Demo')

@section('content')
    {{-- Unit II: Route parameter and route model binding output. --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4">Ticket Route Parameter Demo</h1>
            <p class="mb-1"><strong>ID:</strong> {{ $ticket->id }}</p>
            <p class="mb-1"><strong>Subject:</strong> {{ $ticket->subject }}</p>
            <p class="mb-1"><strong>Customer:</strong> {{ $ticket->user->name }}</p>
            <p class="mb-0"><strong>Status:</strong> {{ str_replace('_', ' ', $ticket->status) }}</p>
        </div>
    </div>
@endsection
