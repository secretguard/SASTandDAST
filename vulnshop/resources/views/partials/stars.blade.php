@php([$stars, $total] = App\Support\Catalogue::rating($id))
@if($total)
<span class="stars" role="img" aria-label="{{ $stars }} out of 5 stars">★ {{ $stars }}</span> <span>({{ $total }} {{ $total === 1 ? 'review' : 'reviews' }})</span>
@endif
