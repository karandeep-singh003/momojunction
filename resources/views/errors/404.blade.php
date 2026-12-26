@extends('layout')
@section('title', 'Page not found')
@section('content')
    <section class="section page">
        <div class="wrap">
            <h1>This page isn’t on the menu</h1>
            <p>The link may be old or mistyped.</p>
            <p><a class="button dark" href="{{ route('home') }}">Go to the home page</a></p>
        </div>
    </section>
@endsection
