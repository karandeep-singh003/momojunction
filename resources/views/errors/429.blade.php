@extends('layout')
@section('title', 'Too many tries')
@section('content')
    <section class="section page">
        <div class="wrap">
            <h1>Too many messages at once</h1>
            <p>Wait a minute, then send your message again.</p>
            <p><a class="button dark" href="{{ route('home') }}">Go to the home page</a></p>
        </div>
    </section>
@endsection
