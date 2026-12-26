{{-- Plain text email. {!! !!} is safe here because nothing is rendered as HTML. --}}
New message from the Momos Junction website

@foreach(['topic' => 'Topic', 'name' => 'Name', 'phone' => 'Phone', 'email' => 'Email', 'city' => 'City', 'space' => 'Has a space', 'timeline' => 'Wants to open'] as $key => $label)
@if($enquiry[$key])
{!! $label !!}: {!! $key === 'phone' ? '+91 ' : '' !!}{!! $enquiry[$key] !!}
@endif
@endforeach

Message:
{!! $enquiry['message'] ?: '(no message)' !!}
