@extends('layouts.app')

@section('title', 'Session Demo')

@section('content')
    {{-- Unit IV: Access and delete session data. --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4">Session Demo</h1>
            <p>Stored session value: <strong>{{ $lastContactName }}</strong></p>
            <form method="POST" action="{{ route('syllabus.session.clear') }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete Session Value</button>
            </form>
        </div>
    </div>
@endsection
