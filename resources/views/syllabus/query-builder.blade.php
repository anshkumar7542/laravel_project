@extends('layouts.app')

@section('title', 'Query Builder CRUD')

@section('content')
    {{-- Unit VI: Query Builder CRUD demonstration. --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Query Builder Feedback CRUD</h1>
        <form method="POST" action="{{ route('syllabus.query-builder.create') }}">
            @csrf
            <button class="btn btn-primary">Create Demo Row</button>
        </form>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table mb-0">
            <thead><tr><th>ID</th><th>Rating</th><th>Sentiment</th><th>Created</th><th></th></tr></thead>
            <tbody>
                @forelse($feedbackRows as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->rating }}</td>
                        <td>{{ $row->sentiment }}</td>
                        <td>{{ $row->created_at }}</td>
                        <td class="text-end">
                            <form class="d-inline" method="POST" action="{{ route('syllabus.query-builder.update', $row->id) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary">Update</button>
                            </form>
                            <form class="d-inline" method="POST" action="{{ route('syllabus.query-builder.delete', $row->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No feedback rows.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
