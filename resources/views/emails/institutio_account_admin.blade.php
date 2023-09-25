@component('mail::message')
# Institution Account Requisition


Dear <b>Admin,</b><br />
I {{ $institution->admin_fname }} {{$institution->admin_lname}} wish to register as an Instutution under your company. My details are stated below:<br />

<p>
    <b>Institution Name:</b> {{ $institution->tenant_name }} <br />
    <b>Institution Short Name:</b> {{ $institution->tenant_short_name }}<br />
    <b>Institution Address:</b> {{ $institution->address }}<br />
    <b>URL:</b> <a href="https://{{ $institution->domains[0]->domain }}" target="tabs">https://{{ $institution->domains[0]->domain }}</a><br />
    <br />
    <b>Administrator Full Name:</b> {{ $institution->admin_fname }} {{$institution->admin_lname}}<br />
    <b>Administrator Email:</b> {{ $institution->admin_email }}<br />
    <b>Administrator Phone:</b> {{ $institution->admin_phone }}<br />
</p>

Thanks,<br>
{{ $institution->admin_fname }}
@endcomponent