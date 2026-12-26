{{-- Edit shops in config/restaurant.php. Directions show once a shop's 'map' link is filled in. --}}
<section id="visit" class="section visit">
    <div class="wrap">
        <div class="visit-head">
            <h2>{{ config('restaurant.headlines.visit') }}</h2>
            @include('sections.open-status')
        </div>
        <div class="shops">
            @foreach(config('restaurant.outlets') as $shop)
                <article>
                    <h3>{{ $shop['name'] }}</h3>
                    <p>{{ $shop['address'] }}</p>
                    <div class="actions">
                        <a class="button dark" href="tel:+91{{ str_replace(' ', '', $shop['phone']) }}">Call {{ $shop['phone'] }}</a>
                        @if($shop['map'])
                            <a class="button outline" href="{{ $shop['map'] }}">Get directions</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
