@component('mail::message')
# Institution Account Creation Notification


Dear <b>{{ $institution->tenant_name }},</b><br />,
<p>
    Your Institution has been created and your account details is stated below
</p>
<p>
    <b>Institution Name:</b> {{ $institution->tenant_name }} <br />
    <b>Institution Short Name:</b> {{ $institution->tenant_short_name }}<br />
    <b>Institution Address:</b> {{ $institution->address }}<br />
    <b>URL:</b> <a href="https://{{ $institution->domains[0]->domain }}" target="tabs">https://{{ $institution->domains[0]->domain }}</a><br />
    <br />
    <b>Administrator Full Name:</b> {{ $institution->admin_fname }} {{$institution->admin_lname}}<br />
    <b>Administrator Email:</b> {{ $institution->admin_email }}<br />
    <b>Administrator Phone:</b> {{ $institution->admin_phone }}<br />
    <b>Password:</b> 12345 <br />
</p>
<p>
    However, an admin will contact you prior to the approval of your account.
</p>
<p>
    If your school is not activated within 48 hours, please contact support on 
    <a href="support@edutams.net">support@edutams.net</a>
</p>




Thanks,<br>
{{ config('app.name') }}
@endcomponent