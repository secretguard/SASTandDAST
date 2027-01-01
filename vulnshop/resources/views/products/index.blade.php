@extends('layouts.app')
@section('title','Products')
@section('content')
<div class="head">
    <div><h1 id="products-title">All products</h1><span class="muted" id="products-count">{{ count($products) }} products</span></div>
    <div class="sort"><label for="sort">Sort by</label>
        <select id="sort"><option value="">Featured</option><option value="low">Price, low to high</option><option value="high">Price, high to low</option><option value="name">Name</option></select>
    </div>
</div>
<div class="grid" id="products">
    @foreach($products as $product)
    @include('partials.product')
    @endforeach
</div>
@endsection
