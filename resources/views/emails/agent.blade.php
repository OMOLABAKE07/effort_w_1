@component('mail::message')
# Agent Account Requisition


Dear <b>Admin,</b><br />
I {{$agent['name']}} wish to register as an agent under your company. My details are stated below:<br />
<div class="alert alert-info">
    <p>
        Full Name: {{$agent['name']}} <br />
        Email Address: {{$agent['email']}} <br />
        Phone Number: {{$agent['phone']}} <br />
        Contact Address: {{$agent['address']}} <br />
        Why I should be considered : {{$agent['consideration']}} <br />
    </p>
</div>



Thanks,<br>
{{$agent['name']}}
@endcomponent