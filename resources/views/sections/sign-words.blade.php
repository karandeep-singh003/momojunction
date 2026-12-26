    {{-- Dish names painted into the green, as on the shop poster. --}}
    <div class="sign-words" aria-hidden="true">
        @php $names = collect(config('restaurant.menu'))->flatten(1)->map(fn ($dish) => trim(explode('·', $dish[0])[0])); @endphp
        @for($row = 0; $row < ($rows ?? 20); $row++)
            {{-- Start each row at a different dish. --}}
            <p>{{ $names->skip($row * 5 % $names->count())->concat($names)->take(14)->implode(' ') }}</p>
        @endfor
    </div>
