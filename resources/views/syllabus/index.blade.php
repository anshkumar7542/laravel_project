@extends('layouts.app')

@section('title', 'Syllabus Mapping')

@section('content')
    {{-- Unit I + III: Blade layout inheritance and output display. --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h3">Academic Syllabus Demonstration</h1>
            <p class="text-muted mb-0">
                {{ __('messages.welcome') }} This page maps the CXM project to Laravel MVC, routing,
                validation, sessions, mail, localization, database, and API syllabus topics.
            </p>
            <div class="mt-3 small text-muted">
                Current URL: {{ url()->current() }} |
                Route URL: {{ route('syllabus.index') }} |
                Asset URL: {{ asset('favicon.ico') }}
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Unit I: MVC Structure</div>
                <div class="card-body">
                    <ul class="mb-0">
                        @foreach($laravelFeatures as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <p class="text-muted mt-3 mb-0">
                        Composer installs Laravel packages. Artisan commands such as
                        <code>php artisan migrate</code> and <code>php artisan make:controller</code>
                        support project setup and generation.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Unit II-IV Examples</div>
                <div class="card-body d-grid gap-2">
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.json') }}">JSON Response</a>
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.header-cookie') }}">Header + Cookie Response</a>
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.redirect.named') }}">Redirect to Named Route</a>
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.redirect.action') }}">Redirect to Controller Action</a>
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.contact') }}">Request/File/Mail Demo</a>
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.session') }}">Session Demo</a>
                    <a class="btn btn-outline-primary" href="{{ route('syllabus.query-builder') }}">Query Builder CRUD Demo</a>
                    <div class="btn-group">
                        <a class="btn btn-outline-secondary" href="{{ route('syllabus.locale', 'en') }}">English</a>
                        <a class="btn btn-outline-secondary" href="{{ route('syllabus.locale', 'hi') }}">Hindi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Latest Feedback</div>
                <div class="list-group list-group-flush">
                    @forelse($latestFeedback as $item)
                        <div class="list-group-item">
                            <strong>{{ $item->user->name }}</strong> rated {{ $item->rating }}/5
                            <span class="badge text-bg-secondary">{{ $item->sentiment }}</span>
                            <div class="text-muted small">{{ Str::limit($item->comment, 80) }}</div>
                        </div>
                    @empty
                        <div class="list-group-item text-muted">No feedback yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Latest Tickets</div>
                <div class="list-group list-group-flush">
                    @forelse($latestTickets as $ticket)
                        <a class="list-group-item list-group-item-action" href="{{ route('syllabus.ticket.show', $ticket) }}">
                            <strong>{{ $ticket->subject }}</strong>
                            <span class="badge text-bg-light">{{ $ticket->priority }}</span>
                            <div class="text-muted small">{{ $ticket->user->name }} | {{ $ticket->status }}</div>
                        </a>
                    @empty
                        <div class="list-group-item text-muted">No tickets yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
