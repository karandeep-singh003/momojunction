@extends('layout')
@section('title', 'Momos, tandoori and rolls in Phase 3B2')

@section('metadata')
    {{-- Google reads this for the address, phone and hours shown in search. --}}
    @php
        $restaurants = [];
        foreach (config('restaurant.outlets') as $shop) {
            $restaurants[] = [
                '@type' => 'Restaurant',
                'name' => 'Momos Junction, '.$shop['name'],
                'telephone' => '+91'.str_replace(' ', '', $shop['phone']),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $shop['name'].', '.$shop['address'],
                    'addressLocality' => 'Mohali',
                    'addressRegion' => 'Punjab',
                    'addressCountry' => 'IN',
                ],
                'openingHoursSpecification' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => config('restaurant.hours.opens'),
                    'closes' => config('restaurant.hours.closes'),
                ],
                'image' => asset('images/share.jpg'),
                'menu' => route('home').'#menu',
            ];
        }
    @endphp
    <script type="application/ld+json">@json(['@context' => 'https://schema.org', '@graph' => $restaurants])</script>
@endsection

{{-- Each section has its own file. Change the order of the page here. --}}
@section('content')
    @include('sections.hero')
    @include('sections.menu')
    @include('sections.reviews')
    @include('sections.visit')
@endsection
