@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')
    <h1 class="h3 mb-4">Create Support Ticket</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('tickets.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Product</label>
                    @php
                        $products = ['Order Tracking', 'Live Chat', 'Knowledge Center', 'Subscription Billing', 'Mobile Wallet'];
                    @endphp
                    <select class="form-select" name="product" required>
                        <option value="">Choose a product</option>
                        @foreach($products as $product)
                            <option value="{{ $product }}" @selected(old('product') === $product)>{{ $product }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input class="form-control" name="subject" value="{{ old('subject') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" name="priority" required>
                        <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normal</option>
                        <option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option>
                        <option value="low" @selected(old('priority') === 'low')>Low</option>
                    </select>
                    <div class="form-text">Urgent tickets are easier for support teams to identify quickly.</div>
                </div>
                <button class="btn btn-primary">Create Ticket</button>
                <a class="btn btn-link" href="{{ route('tickets.index') }}">Cancel</a>
            </form>
        </div>
    </div>
@endsection
