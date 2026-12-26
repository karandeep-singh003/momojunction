@extends('layout')
@section('title', 'Form expired')
@section('content')
    <section class="section page">
        <div class="wrap">
            <h1>This form timed out</h1>
            <p>Go back to the form and send your message again.</p>
            <p><a class="button dark" href="{{ route('home') }}">Go to the home page</a></p>
        </div>
    </section>
@endsection
