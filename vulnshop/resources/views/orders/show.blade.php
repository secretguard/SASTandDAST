@extends('layouts.app')
@section('title','Order Details')
@section('content')
<p class="crumbs"><a href="/orders">My Orders</a> / Order #{{ $order->id }}</p>
<div class="head">
    <div><h1>Order #{{ $order->id }}</h1><span class="muted">Placed on {{ $order->created_at->format('d M Y') }} at {{ $order->created_at->format('H:i') }}</span></div>
    <span class="tag {{ $order->status }}">{{ $order->status }}</span>
</div>
<div class="two" style="margin-top:0">
    <section class="card">
        <h2 style="margin-bottom:8px">Items</h2>
        <table>
            <tr><th>Product</th><th class="num">Qty</th><th class="num hide-s">Price</th><th class="num">Subtotal</th></tr>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'N/A' }}</td>
                <td class="num">{{ $item->quantity }}</td>
                <td class="num hide-s">₹{{ number_format($item->price, 2) }}</td>
                <td class="num">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
            @endforeach
        </table>
        <div class="sum total"><span>Total</span><span>₹{{ number_format($order->total, 2) }}</span></div>
    </section>
    <section class="card">
        <h2 style="margin-bottom:16px">Delivery</h2>
        <dl class="info">
            <dt>Ship to:</dt><dd>{{ $order->shipping_name }}</dd>
            <dt>Address:</dt><dd>{{ $order->shipping_address }}</dd>
            <dt>Phone:</dt><dd>{{ $order->phone }}</dd>
        </dl>
    </section>
</div>
@endsection
