@component('mail::message')
#  Your School is Live

Dear <b>{{ $subschool['sub_sch_name'] }},</b><br />

<p>
    Congratulations and welcome onboard, to where we create seamless environment and provide support to administrator,
    teacher-student interaction. Start exploring our easy-to-use, friendly and powerful modules listed below
    <ul>
        <li><b>Admissions:</b> Allows schools to manage entire admission process</li>
        <li><b>Bursary:</b> manage fees collection and online payments</li> 
        <li><b>Result:</b> manage school results from upload to report card generation</li> 
        <li><b>Quiz:</b> assess students online and get their performance report</li> 
        <li><b>Digital class:</b> leverage on our online digital platform to deliver top notch class contents 
            and assess students immediately
        </li> 
        and many more
    </ul>
</p>

Thanks,<br>
{{ config('app.name') }}
@endcomponent
