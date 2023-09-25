{{-- @component('mail::message') --}}


Dear BICT,</b><br />
<p>
    kindly update the A Record for the underlisted school on the MOEST domain.
</p>
<p>
    <b>School Name:</b> {{$tenant_name}} <br />
    <b>School Subdomain:</b> {{ $school_short_name }} <br />
    <b>Full URL:</b> <a href="https://{{ $school_short_name }}.moest.ogunstate.gov.ng" target="tabs">https://{{ $school_short_name }}.moest.ogunstate.gov.ng</a><br />
</p><br />




Thanks,<br>
EduTAMS - OGMoEST
{{-- @endcomponent --}}
