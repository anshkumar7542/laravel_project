<div class="mb-3">
    <label class="form-label">Product</label>
    @php
        $products = ['Order Tracking', 'Live Chat', 'Knowledge Center', 'Subscription Billing', 'Mobile Wallet'];
    @endphp
    <select class="form-select" name="product" required>
        <option value="">Choose a product</option>
        @foreach($products as $product)
            <option value="{{ $product }}" @selected(old('product', $feedback->product ?? '') === $product)>{{ $product }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Rating</label>
    <select class="form-select" name="rating" required>
        @for($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}" @selected((int) old('rating', $feedback->rating ?? 5) === $i)>{{ $i }}</option>
        @endfor
    </select>
    <div class="form-text">4-5 is positive, 3 is neutral, and 1-2 is negative.</div>
</div>

<div class="mb-3">
    <label class="form-label">Comment</label>
    <textarea class="form-control" name="comment" rows="5" required>{{ old('comment', $feedback->comment ?? '') }}</textarea>
</div>

<button class="btn btn-primary">{{ $buttonText }}</button>
<a class="btn btn-link" href="{{ route('feedback.index') }}">Cancel</a>
