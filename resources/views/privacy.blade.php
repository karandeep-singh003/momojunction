@extends('layout')
@section('title', 'Privacy')
@section('content')
    {{-- Explain what the form stores and how visitors can reach the restaurant. --}}
    <section class="section page">
        <div class="wrap">
            <h1>How we use your details</h1>
            @if(config('restaurant.static'))
            <p>This page does not store anything. The form opens WhatsApp on your phone or computer with your message, and nothing is sent until you press send there.</p>
            @else
            <p>When you send a message, we store everything you fill in on the form and the time you agreed to be contacted. We also email a copy to the owner through our email provider. The Momos Junction team uses these details only to reply to you.</p>
            @endif
            <p>To correct or delete your details, call <a href="tel:+918699470013">86994 70013</a>. Please do not send payment details or identity documents through the form.</p>
            <p>@unless(config('restaurant.static'))This site uses cookies to protect the form and remember form errors. @endunless Google Maps, Instagram, Swiggy and Zomato have their own privacy practices.</p>
            <p><a class="button dark" href="{{ route('contact') }}">Back to the form</a></p>
        </div>
    </section>
@endsection
