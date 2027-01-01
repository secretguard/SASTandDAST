@extends('layouts.app')
@section('title','Cart')
@section('content')
<h1>Your cart</h1>
<div id="cart-empty" class="card empty" style="margin-top:24px">
    <h2>Your cart is empty</h2><p>Add something you like and it will show up here.</p>
    <a href="/products" class="btn">Browse products</a>
</div>
<div id="cart-full" class="two" style="margin-top:24px" hidden>
    <section class="card" id="cart-items" aria-label="Items in your cart"></section>
    <section class="card">
        <h2 style="margin-bottom:12px">Order summary</h2>
        <div class="sum"><span>Subtotal</span><span id="cart-sub"></span></div>
        <div class="sum"><span>Delivery</span><span>Free</span></div>
        <div class="sum total"><span>Total</span><span id="cart-total"></span></div>
        @if(session('user_id'))
        <form method="POST" action="/checkout" style="margin-top:20px">
            @csrf
            <div id="checkout-items"></div>
            <div class="field"><label for="shipping_name">Full name</label><input type="text" id="shipping_name" name="shipping_name" autocomplete="name" value="{{ session('user_name') }}" required></div>
            <div class="field"><label for="shipping_address">Delivery address</label><input type="text" id="shipping_address" name="shipping_address" autocomplete="street-address" required></div>
            <div class="field"><label for="phone">Phone number</label><input type="text" id="phone" name="phone" autocomplete="tel" required></div>
            <button type="submit" class="btn full">Place order</button>
            <p class="muted small" style="margin-top:12px">You pay on delivery.</p>
        </form>
        @else
        <a href="/login" class="btn full" style="margin-top:20px">Sign in to check out</a>
        <p class="muted small" style="margin-top:12px">Your cart will still be here.</p>
        @endif
    </section>
</div>
@endsection
