
# Dear {{$user}}

{{-- {{$user['message']}} --}}
{!! html_entity_decode($message['message'])!!}

{{-- @component('mail::button', ['url' => ''])
Button Text
@endcomponent --}}

Thanks,<br>

