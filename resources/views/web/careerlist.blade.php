@extends('web.Layout.web3')
@section('title')
    Career List
@endsection
@section('content')
<section class="jointeam mb-3">
    <section class="impact">
        <h1 class="text-white text-center p-3">Career</h1>
    </section>
    <div class="vacancy container mt-4">
        <div class="container">
            <h3 class="pt-2">Vacancies</h3>
            <h6>We're always looking for catalyst of positive change to join us in our quest to delivering a unique digital experience across every educational sector in  Nigeria and other African countries.
           </h6>
           <h6 class="pt-4 pb-3"> See the list of available post below. </h6>
        </div>
    </div>
    <div class=" container vacan">
        <div class="container mt-3">
            <div class="row">
                <div class="col-md-6">
                    <button class="btn seniordev"> <h5>Accounting Officer</h5></button>
                </div>
                <div class="col-md-6">
                    <button class="btn devrequire" data-toggle="modal" data-target="#requirements"> <p>Requirements </p></button>
                </div>
            </div>
        </div>
        <div class="container mt-3">
            <div class="row">
                <div class="col-md-6">
                    <button class="btn seniordev  mb-3"> <h5>Graduate Intern</h5></button>
                </div>
                <div class="col-md-6">
                    <button class="btn devrequire" data-toggle="modal" data-target="#requirements1"> <p>Requirements </p></button>
                </div>
            </div>
        </div>
    </div>
</section>
    <div class="modal fade " id="requirements" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content modal-lg req">
                <div class="container skillstohave mt-5" style="width: 80%;">
                    <h3 class="pt-3"><b>Requirements</b></h3>
                    <ul>
                        <li>
                            Minimum of National Diploma
                        </li>
                        <li>
                            Strong organization skills
                        </li>
                        <li>Decision-making skills</li>
                        <li>Customer-service oriented</li>
                        <li>
                            Public speaking skills
                        </li>
                        <li>
                            Must be proficient with using technology tools (Email, Word, PowerPoint, Excel, Video conference)
                        </li>
                        <li>
                            Ability to multitask efficiently and work independently
                        </li>
                        <li>
                            Ability to think strategically and add value to existing processes
                        </li>
                        <li>
                            Prior experience in the education sector is an advantage
                        </li>
                        <li>
                            Versatile in Accounting Packages  
                        </li>
                    </ul>
                </div>
                <div class="container summary mt-5" style="width: 80%;">
                    <h3 class="pt-3">Job Summary</h3>
                    <h6 class="pt-3 pb-3">We are looking for an energetic and vibrant accounting officer to join our team.
                    </h6>
                </div>
                <div class="container responsiblities text-white mt-5" style="width: 80%;">
                    <h6 class="pt-5 pb-4">
                        Send us your CV and fil the form through 
                        <a class="text-white" href=" https://bit.ly/edutams_accountant"> <u> https://bit.ly/edutams_accountant</u></a>
                       
                    </h6>
                </div>
                <div class="mt-3 mb-3">
                    <button type="button " class="btn" style="width:30%; background-color:#FFFFFF; float:right; margin-right: 80px;" data-dismiss="modal">Close</button>
                </div>
        </div>
        </div>
    </div>
    <div class="modal fade" id="requirements1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content modal-lg req">
                <div class="container skillstohave mt-5" style="width: 80%;">
                    <h3 class="pt-3 pl-4"><b>Qualification </b></h3>
                    <div class="container responsiblities text-white mt-5" style="width: 80%;">
                        <h6 class="p-3">
                            To qualify for our graduate intern you must posses all of this following:-
                            </h6>
                    </div>
                    <ul style="list-style-type: upper-roman">
                        <li class="pt-3 pb-4">
                            You must be a Bsc or HND 
                        </li>
                        <li class="pb-4">
                            You must have worked on a project.
                        </li>
                        <li class="pb-4" >Computer  Literate.</li>
                        <li class="pb-4"> You must have basic understanding of Php and Mysql </li>
                        
                    </ul>
                </div>
                
                <div class="container responsiblities text-white mt-5" style="width: 80%;">
                    <h3 class="pt-3 pl-3">How to Apply</h3>
                    <h6 class="pt-3 pb-2">
                        Send us your CV and the link to the drive as an email to <a href="mailto:career@edutams.net" class="text-white"><u> career@edutams.net</u></a>  </h6>
                </div>
                <div class="mt-3 mb-3">
                    <button type="button " class="btn" style="width:30%; background-color:#FFFFFF; float:right; margin-right: 80px;" data-dismiss="modal">Close</button>
                </div>
        </div>
        </div>
    </div>
@endsection
