@extends('layouts.app')
@section('title','Search Results')
@section('content')
<div class="head"><div><h1>Search results for "{{ $query }}"</h1><span class="muted">{{ count($products) }} {{ count($products) === 1 ? 'product' : 'products' }}</span></div></div>
@if(count($products) > 0)
<div class="grid">
    @foreach($products as $product)
    @include('partials.product')
    @endforeach
</div>
@else
<div class="card empty"><h2>No products found</h2><p>Nothing matches "{{ $query }}". Try a shorter word, such as "wireless".</p><a href="/products" class="btn">See all products</a></div>
@endif
@endsection
