{{-- The shop's green and yellow signboard. Pick the plates in config/restaurant.php under 'hero'. --}}
<section class="hero">
    @include('sections.sign-words')
    <div class="wrap">
        <div class="hero-copy">
            <h1>{{ config('restaurant.headlines.hero') }}</h1>
            <p>Best Momos in Phase 3B2, Mohali. Opens from  {{ preg_replace('/ (am|pm)/', "\u{A0}$1", config('restaurant.hours.text')) }}.</p>
            <div class="actions">
                <a class="button" href="#menu">See the menu</a>
                <a class="button outline" href="#visit">Find us</a>
            </div>
            @include('sections.open-status')
        </div>
        <div class="plates">
            @foreach(config('restaurant.hero') as $dish)
                @if($photo = App\Support\DishPhoto::find($dish))
                    <img src="{{ $photo['url'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}"
                         class="{{ $photo['cutout'] ? '' : 'round' }}" alt="{{ $dish }}" @if($loop->first) fetchpriority="high" @endif>
                @endif
            @endforeach
        </div>
    </div>
</section>
