@extends('layout')
@section('title', 'Something broke')
@section('content')
    <section class="section page">
        <div class="wrap">
            <h1>The page didn’t load</h1>
            <p>Try again in a minute, or call the shop on 86994 70013.</p>
            <p><a class="button dark" href="{{ route('home') }}">Go to the home page</a></p>
        </div>
    </section>
@endsection
