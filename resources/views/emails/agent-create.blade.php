@component('mail::message')
# Agent Account Creation Notification

Dear <b>{{ $agent['name'] }},</b><br />

<p>
    Your request for being an agent on EDUTAMS Portal is received, find your login details below :<br />
</p>
<p>
    URL: {{ config('app.url') }}/agent<br />
    Email Address: {{$agent['email']}} <br />
    Password: 12345 <br />
</p>
<p>
    However, an admin will contact you prior to the approval of your account.
</p>

Thanks,<br>
{{ config('app.name') }}
@endcomponent