@extends('layouts.app')

@section('title', 'Request and Mail Demo')

@section('content')
    {{-- Unit IV + V: Request data, old input, file upload, CSRF, validation errors. --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4">Request Data, File Upload, Mail and Validation</h1>
            <p class="text-muted">Cookie value: {{ $cookieValue }}</p>

            <form method="POST" action="{{ route('syllabus.contact.submit') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name') }}" required>
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" name="message" rows="4" required>{{ old('message') }}</textarea>
                    @error('message') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Attachment</label>
                    <input class="form-control" type="file" name="attachment">
                    @error('attachment') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-primary">Submit Demo Form</button>
            </form>
        </div>
    </div>
@endsection
