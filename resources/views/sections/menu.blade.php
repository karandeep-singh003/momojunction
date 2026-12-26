{{-- Tap a dish and its plate rolls onto the round table. site.js loads each photo only when it is tapped. --}}
@php
    // Put each group in the shorter column, so both sides stay about the same height.
    $columns = [[], []];
    $lengths = [0, 0];
    foreach (config('restaurant.menu') as $category => $dishes) {
        $side = $lengths[1] < $lengths[0] ? 1 : 0;
        $columns[$side][$category] = $dishes;
        $lengths[$side] += count($dishes) + 1;
    }
@endphp
<section id="menu" class="section">
    <div class="wrap">
        <div class="menu-head">
            <div>
                <h2>{{ config('restaurant.headlines.menu') }}</h2>
                <p class="menu-hint">Tap an item to see it live</p>
            </div>
            <label class="veg-only" hidden><input type="checkbox" id="veg-only"> Veg only</label>
        </div>
        <div class="menu-board">
            {{-- Hidden until someone taps a dish. site.js adds the class "open" to menu-board. --}}
            <div class="stage">
                <div class="turntable">
                    {{-- The dish name runs around the rim. site.js changes it. --}}
                    <svg class="rim" viewBox="0 0 200 200" aria-hidden="true">
                        <path id="rim-path" d="M100 9a91 91 0 1 1-.01 0" fill="none"/>
                        <text><textPath href="#rim-path" textLength="568"></textPath></text>
                    </svg>
                    <div class="table"></div>
                </div>
                <div class="stage-controls">
                    <button type="button" class="turn" data-step="-1" aria-label="Previous dish">‹</button>
                    <p class="stage-line" aria-live="polite"></p>
                    <button type="button" class="turn" data-step="1" aria-label="Next dish">›</button>
                </div>
            </div>
            @foreach($columns as $side => $groups)
                <div class="menu-side" data-side="{{ $side ? 'right' : 'left' }}">
                    @foreach($groups as $category => $dishes)
                        <div class="menu-group">
                            <h3>{{ $category }}</h3>
                            @foreach($dishes as $dish)
                                @php
                                    [$name, $veg, $price] = $dish;
                                    $photo = App\Support\DishPhoto::find($name);
                                @endphp
                                <button type="button" class="dish" aria-pressed="false" data-veg="{{ $veg ? 1 : 0 }}"
                                    data-name="{{ trim(explode('·', $name)[0]) }}"
                                    @if($photo) data-photo="{{ $photo['url'] }}" data-cutout="{{ $photo['cutout'] ? 1 : 0 }}" @endif>
                                    @include('sections.dish-line')
                                </button>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
     <p class="note">Prices excludes taxes. Shop prices may differ.</p>
        <p class="note">Can’t come over? We’re also on <a href="{{ config('restaurant.swiggy') }}">Swiggy</a> and <a href="{{ config('restaurant.zomato') }}">Zomato</a>.</p>
    </div>
</section>
