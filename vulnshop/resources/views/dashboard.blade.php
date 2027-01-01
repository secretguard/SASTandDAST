@extends('layouts.app')
@section('title','Your account')
@section('content')
<div class="account">
    @include('partials.account')
    <div>
        <h1 style="margin-bottom:20px">Hello, {{ session('user_name') }}</h1>
        <div class="card"><h2 style="margin-bottom:8px">Recent orders</h2>
        @if(count($orders) > 0)
        <table>
            <tr><th>Order</th><th class="hide-s">Date</th><th>Status</th><th class="num">Total</th><th></th></tr>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td class="hide-s">{{ $order->created_at->format('d M Y') }}</td>
                <td><span class="tag {{ $order->status }}">{{ $order->status }}</span></td>
                <td class="num">₹{{ number_format($order->total, 2) }}</td>
                <td class="num"><a href="/order/{{ $order->id }}">View</a></td>
            </tr>
            @endforeach
        </table>
        @else
        <div class="empty"><h2>No orders yet</h2><p>When you buy something, it will show up here.</p><a href="/products" class="btn">Browse products</a></div>
        @endif
        </div>
    </div>
</div>
<div class="head" style="margin-top:48px"><h2>You might like</h2><a href="/products">See all products</a></div>
<div class="grid">
    @foreach($products->take(4) as $product) @include('partials.product') @endforeach
</div>
@endsection
