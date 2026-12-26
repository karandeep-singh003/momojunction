<span class="mark {{ $veg ? 'veg' : 'nonveg' }}" role="img" aria-label="{{ $veg ? 'Veg' : 'Non-veg' }}"></span>
<span class="name">{{ $name }} @if($dish[3] ?? false)<small>Bestseller</small>@endif</span>
<span class="price">{{ $price === null ? 'Ask us' : '₹'.$price }}</span>
