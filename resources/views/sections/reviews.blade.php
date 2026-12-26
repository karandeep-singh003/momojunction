{{-- Add reviews in config/reviews.php. Never edit a guest's words. The whole card opens the Google review. --}}
<section id="reviews" class="section reviews">
    <div class="wrap">
        <h2>{{ config('restaurant.headlines.reviews') }}</h2>
        <div class="quotes">
            @foreach(config('reviews') as $review)
                <a class="quote" href="{{ $review['url'] }}" target="_blank" rel="noopener">
                    <span class="stars" role="img" aria-label="{{ $review['stars'] }} out of 5 stars">{{ str_repeat('★', $review['stars']) }}{{ str_repeat('☆', 5 - $review['stars']) }}</span>
                    <span class="words">{{ $review['quote'] }}</span>
                    <span class="guest">{{ $review['author'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
