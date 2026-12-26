@extends('layout')
@section('title', 'Contact the owner and franchise enquiries')
@section('content')
@php
    use App\Http\Controllers\EnquiryController as Form;
    $topic = old('topic', request('about') === 'franchise' ? 'Franchise' : 'Feedback');
    $portrait = is_file(public_path('images/founder.jpg'));
    // Marks a field as wrong and links it to its error text for screen readers.
    $state = fn ($field) => $errors->has($field) ? new Illuminate\Support\HtmlString('aria-invalid="true" aria-describedby="'.$field.'-error"') : '';
@endphp
<section class="contact-page">
    @include('sections.sign-words', ['rows' => 40])
    <div class="wrap">
        <div class="owner">
            <h1>{{ config('restaurant.headlines.contact') }}</h1>
            <div class="owner-plates">
                @foreach(['Dahi ke kabab', 'Veggie momo', 'Malai paneer tikka'] as $dish)
                    @if($photo = App\Support\DishPhoto::find($dish))
                        <img src="{{ $photo['url'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" alt="{{ $dish }}">
                    @endif
                @endforeach
            </div>
            {{-- About the owner. Add public/images/founder.jpg (4:5) and the portrait appears here. --}}
            <div class="owner-card">
                @if($portrait)
                    <img src="{{ asset('images/founder.jpg') }}?v={{ filemtime(public_path('images/founder.jpg')) }}" width="400" height="500" alt="{{ config('restaurant.founder') }}">
                @endif
                <div>
                    <h2>{{ config('restaurant.founder') }}</h2>
                    <p>Mr.Amrit started Momos Junction and runs both shops in Phase 3B2.</p>
                    <p>Eating here for the first time? He’d point you to the tandoori momo platter.</p>
                </div>
                <p class="owner-line">Two Shops along with one central kitchen. {{ collect(config('restaurant.menu'))->flatten(1)->count() }} dishes.</p>
            </div>
            <dl>
                @foreach(config('restaurant.outlets') as $shop)
                    <div><dt>{{ $shop['name'] }}<small>{{ $shop['address'] }}</small></dt><dd><a href="tel:+91{{ str_replace(' ', '', $shop['phone']) }}">{{ $shop['phone'] }}</a></dd></div>
                @endforeach
                <div><dt>Open</dt><dd>{{ config('restaurant.hours.text') }}</dd></div>
            </dl>
        </div>

        <div class="panel" id="form">
            @if(session('received'))
                <div role="status" class="sent">
                    <h2>Message sent</h2>
                    <p>Thank you. The owner has your details and will reply on the number or email you gave.</p>
                    <p><a class="button dark" href="{{ route('home') }}">Go to the home page</a></p>
                </div>
            @else
                @if($errors->any())
                    <p role="alert" class="notice">{{ $errors->first('storage') ?: 'Check the fields marked in red, then send again.' }}</p>
                @endif
                {{-- The demo copy has no server, so its form opens WhatsApp with the message ready. --}}
                <form @if(config('restaurant.static')) data-whatsapp="{{ config('restaurant.whatsapp') }}" @else method="post" action="{{ route('enquiries.store') }}" @endif>
                    @unless(config('restaurant.static')) @csrf @endunless
                    {{-- Bot trap. Leave hidden from visitors and assistive technology. --}}
                    <input hidden name="website" autocomplete="off" tabindex="-1">
                    <fieldset>
                        <legend>What is this about?</legend>
                        <div class="choices">
                            @foreach(Form::TOPICS as $option)
                                <label><input type="radio" name="topic" value="{{ $option }}" required @checked($topic === $option)> <span>{{ $option }}</span></label>
                            @endforeach
                        </div>
                        @include('pages.field-error', ['field' => 'topic'])
                    </fieldset>

                    <div class="pair">
                        <label>Full name
                            <input name="name" required autocomplete="name" maxlength="100" value="{{ old('name') }}" {{ $state('name') }}>
                            @include('pages.field-error', ['field' => 'name'])
                        </label>
                        <label>Mobile number
                            <input name="phone" type="tel" required inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" title="10-digit Indian mobile number" placeholder="10 digits" value="{{ old('phone') }}" {{ $state('phone') }}>
                            @include('pages.field-error', ['field' => 'phone'])
                        </label>
                    </div>
                    <label>Email <em class="optional">(optional)</em>
                        <input name="email" type="email" autocomplete="email" maxlength="150" value="{{ old('email') }}" {{ $state('email') }}>
                        @include('pages.field-error', ['field' => 'email'])
                    </label>

                    {{-- Shown only for Franchise. --}}
                    <fieldset class="franchise">
                        <legend>Your franchise plan</legend>
                        <label>City or area
                            <input name="city" maxlength="100" value="{{ old('city') }}" {{ $state('city') }}>
                            @include('pages.field-error', ['field' => 'city'])
                        </label>
                        <div class="pair">
                            <label>Do you have a space?
                                <select name="space" {{ $state('space') }}>
                                    <option value="">Choose one</option>
                                    @foreach(Form::SPACES as $option)<option @selected(old('space') === $option)>{{ $option }}</option>@endforeach
                                </select>
                                @include('pages.field-error', ['field' => 'space'])
                            </label>
                            <label>When do you want to open?
                                <select name="timeline" {{ $state('timeline') }}>
                                    <option value="">Choose one</option>
                                    @foreach(Form::TIMELINES as $option)<option @selected(old('timeline') === $option)>{{ $option }}</option>@endforeach
                                </select>
                                @include('pages.field-error', ['field' => 'timeline'])
                            </label>
                        </div>
                    </fieldset>

                    <label><span>Message <em class="optional message-optional" hidden>(optional)</em></span>
                        <textarea name="message" rows="5" maxlength="1000" {{ $state('message') }}>{{ old('message') }}</textarea>
                        @include('pages.field-error', ['field' => 'message'])
                    </label>
                    <div>
                        <label class="consent"><input type="checkbox" name="consent" required> <span>You can contact me about this message.</span></label>
                        @include('pages.field-error', ['field' => 'consent'])
                    </div>
                    <div class="send">
                        <button type="submit" class="button dark">{{ config('restaurant.static') ? 'Send on WhatsApp' : 'Send message' }}</button>
                        <a href="{{ route('privacy') }}">How we use your details</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
@endsection
