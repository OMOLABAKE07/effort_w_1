@extends('web.Layout.web3')
@section('title')
    Career
@endsection
@section('content')
    <section class="jointeam mb-3">
        <section class="impact">
            <h1 class="text-white text-center p-3">Career</h1>
        </section>
        <h1 class="text-center font-weight-bold pt-3 pb-3"> Join Our Team</h1>
        <div class="container bg">
               <div class="row">
                <div class="col-md-4">
                    <img width="250px" src="../webassets2/img/ICONNN.png" alt="">
                </div>
                <div class="col-md-8">
                    <h6>"In delivering our product, we take a human-centric approach, and we love to create great experiences for our clients." We make things, reimagine them, and shape the future. Come and join us!</h6>
                </div>
               </div>
        </div>
    </section>
    <div class="vacancies container">
        <div class="container">
            <h3 class="pt-2">Vacancies</h3>
            <h6>We're always looking for catalyst of positive change to join us in our quest to delivering a unique digital experience across every educational sector in  Nigeria and other African countries.
           </h6>
           <h6 class="mt-5"> See the list of available post below. </h6>
           <a href="{{ url('/career-list') }}"> <button class="btn require"><h6>View List</h6></button></a>
        </div>

    </div>
    <section class="requirement mb-4">
        <div style="padding-top:100px" class="">
         <button class="btn officer" ><h3>Accounting Officer</h3></button>
         <button class="btn requirements" data-toggle="modal" data-target="#requirements"><h6>Requirements</h6></button>
        </div>
    </section>

    <div class="modal fade" id="requirements" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content modal-lg">
                <div class="container skillstohave mt-5" style="width: 80%;">
                    <h3 class="pt-3"><b>Requirements</b></h3>
                    <ul>
                        <li>
                            Excellent presentation and communication skills, attention to detail and strong organizational skills.
                        </li>
                        <li>
                            Problem solving skills
                        </li>
                        <li>Strong organization skills</li>
                        <li>Decision-making skills</li>
                        <li>Customer-service oriented</li>
                        <li>
                            Public speaking skills
                        </li>
                        <li>
                            Must be proficient with using technology tools (Email, Word, PowerPoint, Excel, Video conference)
                        </li>
                        <li>
                            Strong interest in education technology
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
                    </ul>
                </div>
                <!--<div class="container summary mt-5" style="width: 80%;">-->
                <!--    <h3 class="pt-3">Job Summary</h3>-->
                <!--    <h6>We are looking for a vibrant, young and detailed trainer, you will provide technical training to users in the most simple and user friendly way. During the training sessions, you will share your expertise on the use of Edves platform in ways that will motivate users to explore and use the platform. This is a need based role and remuneration is subject to number of trainings conducted.</h6>-->
                <!--</div>-->
                <div class="container responsiblities text-white mt-5" style="width: 80%;">
                    <h3 class="pt-3 pl-3">Responsibilities</h3>

                    <ul>
                        <li>
                            Conduct training sessions for users
                        </li>
                        <li>
                            Liaise with account managers and sales executives to determine training needs of users
                        </li>
                        <li>
                            Conduct webinars, onsite and online trainings/workshops
                        </li>
                        <li>
                            Keep log of training attendance
                        </li>
                        <li>Manage training budgets</li>
                        <li>
                            Conduct evaluations to identify areas of improvement on the system
                        </li>
                    </ul>
                </div>
                <div class="container responsiblities text-white mt-5" style="width: 80%;">
                    <h3 class="pt-3 pl-3">How to Apply</h3>
                    <h6 class="pl-3">Step 1</h6>
                    <h6 class="pl-3">Record a 5 minutes video showing a full view of you training an imaginary person on how to use WhatsApp Business‍</h6>
                    <h6 class="pl-3">Step 2</h6>
                    <h6 class="pl-3">Upload the video to Google Drive, ensure the video can be viewed by anyone with the link.</h6>
                    <h6 class="pl-3">Step 3</h6>
                    <h6 class="pl-3">Send us your CV and the link to the drive as an email to career@edutams.net with  "Software Trainer for ...... location" as Subject.</h6>
                </div>
                <div class="mt-3 mb-3">
                    <button type="button " class="btn" style="width:30%; background-color:#FFFFFF; float:right; margin-right: 80px;" data-dismiss="modal">Close</button>
                </div>
          </div>
        </div>
      </div>
@endsection






