@component('mail::message')
# Setup Completed Notification

Dear <b>Agent,</b><br />

<p>
    The school with the information below has completed its onboarding process and waiting for your approval. Please follow
    the steps below to set the school to live.
</p>
<p>
    School name: {{$tenant->tenant_name}}
    URL: https://{{$tenant->id}}.edutams.net<br />
    Email Address: {{$tenant->email}} <br />
    Admin Phone: {{$tenant->admin_phone}} <br />
</p>
<p>
    <h4>Steps to set school to live</h4>
    <ul>
        <li>Visit <a href="edutams.net/agent/login">your account</a>, login with your credentials</li>
        <li>Click on <b>Schools</b> from the sidemenu, search for the school, then click on the action button to show more details</li>
        <li>Select <b>View Schools</b> from the options to view the school info</li>
        <li>Click the action dropdown on the school info page and "Set to Live"</li>
    </ul>
</p>

Thanks,<br>
{{ config('app.name') }}
@endcomponent