@extends('layouts.app')
@section('title','Online store')
@section('content')
<section class="hero">
    <div>
        <h1>Good gear for your desk and home</h1>
        <p>Headphones, keyboards, cameras and chargers, picked to last and priced fairly.</p>
        <div class="row">
            <a href="/products" class="btn">Shop all products</a>
            @unless(session('user_id'))<a href="/register" class="btn line">Create an account</a>@endunless
        </div>
    </div>
    <img src="/images/hero.svg" alt="Headphones, a keyboard, a security camera and a fitness tracker">
</section>

<section class="perks" aria-label="Why shop here">
    <div><b>Free delivery</b><span class="muted">On orders over ₹999</span></div>
    <div><b>30-day returns</b><span class="muted">Changed your mind? Send it back</span></div>
    <div><b>Pay on delivery</b><span class="muted">Cash or UPI at your door</span></div>
</section>

<div class="head"><h2>Shop by category</h2></div>
<div class="tiles">
    @foreach(App\Support\Catalogue::CATEGORIES as $category => $picture)
    <a class="tile" href="/products?category={{ urlencode($category) }}"><img src="/images/products/{{ $picture }}.svg" alt="">{{ $category }}</a>
    @endforeach
</div>

<div class="head"><h2>Popular this week</h2><a href="/products">See all products</a></div>
<div class="grid">
    @foreach($products as $product) @include('partials.product') @endforeach
</div>
@endsection
