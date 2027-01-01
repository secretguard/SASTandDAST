<article class="item" data-category="{{ App\Support\Catalogue::category($product->name) }}" data-price="{{ $product->price ?? 0 }}" data-name="{{ $product->name }}">
    <a class="pic" href="/products/{{ $product->id }}" tabindex="-1" aria-hidden="true"><img src="{{ App\Support\Catalogue::picture($product->name) }}" alt="" loading="lazy"></a>
    <div class="in">
        <span class="cat">{{ App\Support\Catalogue::category($product->name) }}</span>
        <h3><a href="/products/{{ $product->id }}">{{ $product->name }}</a></h3>
        <div class="rate">@include('partials.stars', ['id' => $product->id])</div>
        <p>{{ Str::limit($product->description ?? '', 80) }}</p>
        <div class="buy">
            <span class="price">₹{{ number_format($product->price ?? 0, 2) }}</span>
            <button type="button" class="btn sm line" data-add="cart" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price ?? 0 }}" data-pic="{{ App\Support\Catalogue::picture($product->name) }}">Add to cart</button>
        </div>
    </div>
</article>
