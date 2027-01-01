@extends('layouts.app')
@section('title', $product->name)
@section('content')
<p class="crumbs"><a href="/">Home</a> / <a href="/products">Products</a> / {{ $product->name }}</p>
<div class="detail">
    <div class="pic"><img src="{{ App\Support\Catalogue::picture($product->name) }}" alt="{{ $product->name }}"></div>
    <div>
        <span class="cat">{{ App\Support\Catalogue::category($product->name) }}</span>
        <h1>{{ $product->name }}</h1>
        <div class="rate">@include('partials.stars', ['id' => $product->id])</div>
        <p class="price">₹{{ number_format($product->price, 2) }}</p>
        <p class="desc">{{ $product->description }}</p>
        <p class="stock">In stock: {{ $product->stock }} available</p>
        <div class="row">
            <div class="qty"><button type="button" data-step="-1" aria-label="One fewer">−</button><input id="qty" type="number" value="1" min="1" aria-label="Quantity"><button type="button" data-step="1" aria-label="One more">+</button></div>
            <button type="button" class="btn" data-qty data-add="cart" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price ?? 0 }}" data-pic="{{ App\Support\Catalogue::picture($product->name) }}">Add to cart</button>
            <button type="button" class="btn gold" data-qty data-add="buy" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price ?? 0 }}" data-pic="{{ App\Support\Catalogue::picture($product->name) }}">Buy now</button>
        </div>
        <ul class="facts"><li>Free delivery on orders over ₹999</li><li>30-day returns</li><li>Pay on delivery, by cash or UPI</li></ul>
    </div>
</div>

<div class="two">
    <section class="card">
        <h2>Customer reviews</h2>
        @forelse($product->reviews as $review)
        <div class="review">
            <div class="review-h">
                <strong>{{ $review->user->name ?? 'Anonymous' }}</strong>
                <span class="stars" role="img" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', max(0, min(5, (int) $review->rating))) }}</span>
                <span>{{ $review->created_at->diffForHumans() }}</span>
            </div>
            <p>{!! $review->comment !!}</p>
        </div>
        @empty
        <p class="muted" style="margin-top:12px">No reviews yet. Be the first to write one.</p>
        @endforelse
    </section>
    <section class="card">
        <h2 style="margin-bottom:16px">Write a review</h2>
        <form method="POST" action="/products/{{ $product->id }}/review">
            @csrf
            <div class="field"><label for="rating">Your rating</label>
            <select name="rating" id="rating">
                <option value="5">5 stars</option>
                <option value="4">4 stars</option>
                <option value="3">3 stars</option>
                <option value="2">2 stars</option>
                <option value="1">1 star</option>
            </select></div>
            <div class="field"><label for="comment">Your review</label>
            <textarea name="comment" id="comment" rows="4" placeholder="What did you like or dislike?" required></textarea></div>
            <button type="submit" class="btn">Submit review</button>
            @unless(session('user_id'))
            <p class="muted small" style="margin-top:12px"><a href="/login">Sign in</a> first, so we can add your name to the review.</p>
            @endunless
        </form>
    </section>
</div>
@endsection
