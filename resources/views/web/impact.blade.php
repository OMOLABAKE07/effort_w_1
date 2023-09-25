@extends('web.Layout.web3')
@section('title')
    Our Impact
@endsection
@section('content')
 <div style="overflow-x: hidden">
    <section class="impact">
        <h2 class="text-white text-center p-3"><span>Our Impact in</span> Ogun State</h2>
    </section>
    
     <section class="ogsera">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3>OGSERA</h3>
                    <h6>Ogun State Education Revitalisation Agenda </h6>
                    <div>
                       <p>Setting the Gold Standard for the Future of Education in the State.</p>
                    </div>
                    
                </div>
                <div class="col-md-6">
                    <div class="img-fluid">
                        <img src="{{asset('webassets2/img/OGSERA(1).png')}}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
     </section>
     
        <section class="functionalities mb-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 ogserafunct">
                            <div class="img-fluid">
                                <img src="{{asset('webassets2/img/ogsera.png')}}" alt="" class="img-fluid">
                            </div>
                            <h1><b>Functionalities</b></h1>
                            <p>A secured technology platform for reliable data collection and efficient management of basic schoools in Ogun State</p>
                            <a href="https://ogsera.ogunstate.gov.ng" target="blank">  <button class="btn goto">
                                    <b>Go to Ogsera</b>
                                </button>
                            </a>
                    </div>
                    <div class="col-md-5 mt-5">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <button class="central-emis btn"  data-toggle="modal" data-target="#centralemis">
                                        <h6 class="text-white text-left ">Central EMIS</h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#profilemanagement">
                                        <h6 class="text-dark text-left "> <b> Profile Management</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#enrollmentmanagement">
                                        <h6 class="text-dark text-left "> <b> Enrollment Management</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#schoolmanagement">
                                        <h6 class="text-dark text-left "> <b> School Management</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#learningmanagement">
                                        <h6 class="text-dark text-left "> <b> Learning Management System</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#classroommanagement">
                                        <h6 class="text-dark text-left "> <b> Classroom Management</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#resultprocessing">
                                        <h6 class="text-dark text-left "> <b>Result/Dossier Processing</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#examinationmanagement">
                                        <h6 class="text-dark text-left "> <b>Unified Examination Management</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#locationtracking">
                                        <h6 class="text-dark text-left "> <b> Location Tracking</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#datamanagement">
                                        <h6 class="text-dark text-left "> <b> Data Collection & Analysis</b></h6>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button class="funcbtn btn"  data-toggle="modal" data-target="#revenue">
                                        <h6 class="text-dark text-left "> <b>Revenue Collections Management</b></h6>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="centralemis" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:150px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Central EMIS</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/CentralEMIS.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul>
                                                                <li>Manage School Approvals & Activation</li>
                                                                <li>Manage Curriculum & Approved Subjects
                                                                </li>
                                                                <li>Update & Activate Termly School Calendar
                                                                </li>
                                                                <li>Set & Control User Roles & Permissions
                                                                </li>
                                                                <li>Real-Time Data Analytics on Schools Distributions
                                                                </li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Central EMIS provides functionalities for a State-wide and Zonal level control of key activities of approved Schools with a Dashboard to provide real-time data analytic on distribution of schools, teachers and students across the Classes and the Local Government Areas of the State.</h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="profilemanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:190px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Profile Management</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/ProfileManagement.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                            <ul>
                                                                <li>Manage Education Officers Profile</li>
                                                                <li>Manage Teachers Profile</li>
                                                                <li>Manage Learners Profile
                                                                </li>
                                                                <li>Manage Parents Profile
                                                                </li>
                                                                <li>Generate Learner Identification Number
                                                                </li>
                                                                <li>Real-Time Data Analytic by Gender & School Category</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Central EMIS provides functionalities for a State-wide and Zonal level control of key activities of approved Schools with a Dashboard to provide real-time data analytic on distribution of schools, teachers and students across the Classes and the Local Government Areas of the State.The Profile Manager extends functionalities of the roles and permissions to create profile account and provide a level of access for Education Officers, Teachers, Learners and Parents. <b> A unique Learner Identification Number (LIN)</b> is generated and associated to each learner in public and private basic schools to track transfer history.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="enrollmentmanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:210px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Enrollment Management</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/EnrollmentManagement.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul>
                                                                <li>Online Application for Admission into Primary Schools
                                                                </li>
                                                                <li>Manage Screening Test Application to Flagship Schools
                                                                </li>
                                                                <li>Manage Placement to Neighborhood Secondary Schools
                                                                </li>
                                                                <li>Online Application for Inter-School Transfer</li>
                                                                <li>Real-Time Data Analytic on Enrollment by Class</li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Enrollment Manager has inter-connected functionalities to manage admission of new learners into Primary School category and transfer of Learners across Primary and Secondary Schools. It also automates the entire process of placing learners from public and private Primary Schools into the neighborhood Secondary Schools
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="schoolmanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:190px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">School Management</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/SchoolManagement.png')}}" class="img-fluid" style="width: 100%; height:200%;"alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul>
                                                                <li>Manage Classes & Class Arms in Schools
                                                                </li>
                                                                <li>Manage Appointment of Principal/Head-Teacher</li>
                                                                <li>Manage Appointment of Class Teachers in Schools
                                                                </li>
                                                                <li>Manage Allocation of Subject Teachers in Schools
                                                                </li>
                                                                <li>Manage Learners’ Termly Registration into Classes
                                                                </li>
                                                                <li>Real-Time Analysis of Learners Per Class Per School
                                                                </li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-2">The School Manager provides functionalities for the automation of key administrative and academic activities in schools and gives supervisory access to Education Officers at State and Zonal levels to collect and monitor termly learners’ data for further analysis.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="learningmanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:250px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Learning Management System</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/LearningManagementSystem.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul>
                                                                <li>Digital Platform for Sharing Subject Lesson Notes
                                                                </li>
                                                                <li>Digital Platform for Live/Recorded Video Tutorials</li>
                                                                <li>Interactive Platform for Teacher-Learners’ Comments
                                                                </li>
                                                                <li>Online Platform for Teachers to Set Practice Quiz
                                                                </li>
                                                                <li>PhET Simulation Platform for STEM Subjects
                                                                </li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Learning Management System provides functionalities for digital platforms to standardize Lesson Note for Teachers and expand its access to all Learners. It also provides interactive platform for Teacher-Learner engagement with mechanism for taking Learners’ feedback on teaching quality.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="classroommanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:240px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Classroom Management</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/ClassroomManagement.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul style="padding-top: 42px; line-height:35px;">
                                                                <li>Online Daily Attendance Register</li>
                                                                <li>Online Learners Termly Psychomotor Register</li>
                                                                <li>Learners Termly Subject Registration</li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Classroom Manager provides functionalities for the appointed Class Teacher to access Learners records and digitally perform such activities like daily marking of Attendance, termly marking of the Psychomotor Register and termly Subjects Registration for individual Learner based on the approved Curriculum that is set for the School.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="resultprocessing" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:260px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Result/Dossier Processing</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/ResultDossierProcessing.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul  style="max-height:200px !important; line-height:20px;" >
                                                                <li>Online Platform for Uploading C.A & Exam Scores
                                                                </li>
                                                                <li>Online Platform for Termly Subject Scoresheets</li>
                                                                <li>Manage Class Teacher & Principal Comments
                                                                </li>
                                                                <li>Manage and Set Score Range and Grades
                                                                </li>
                                                                <li>Manage and Set Promotion Criteria for each Class
                                                                </li>
                                                                <li>Online Platform for Accessing Learner’s Dossier</li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Result Processing Management System provides platform for Subject Teachers to upload scores for Registered Leaners and the School Administrators activate the platform to automate the computation and processing of the Broadsheet, Summary Sheet with each Learner having secured online access to records of termly personalized Report-Card/Dossiers.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="examinationmanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:280px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Unified Examination Management</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/UnifiedExaminationManagement.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul style="max-height:200px !important; line-height:20px;" >
                                                                <li>Online Platform for BECE Registration</li>
                                                                <li>Online Platform for CASS Upload by individual School</li>
                                                                <li>Digital Platform for BECE Script Distribution & Tracking
                                                                </li>
                                                                <li>Online Monitoring Platform for Score Submissions
                                                                </li>
                                                                <li>Automated Platform for Broadsheet & Summary Sheet
                                                                </li>
                                                                <li>Personalized BECE Result Dossier for each Learner</li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Unified Examination Management System provides functionalities to manage the Registration of JS3 Learners for BECE and the distribution of the BECE Scripts to Schools/Teachers; upload of scores by individual teacher; automating the processing of the results broadsheet and its release to Schools.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="locationtracking" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:190px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Location Tracking</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/LocationTracking.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul style="padding-top: 38px; line-height:25px;">
                                                                <li>Online Platform to capture & Store Geo-Location data</li>
                                                                <li>Digital Platform to Upload and Attach Pictures to School</li>
                                                                <li>Online Platform to Show School Location on Google Map
                                                                </li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The School Location Management and Tracking System provides platform for School Administrator to take geo-location of the School premise on the Google Map and provide location information to Education Officers at the State and Zonal levels.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="datamanagement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:270px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Data Collection & Analysis</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/DataCollectionAnalysis.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul style="padding-top: 38px; line-height:25px;">
                                                                <li>Online Infrastructure Data Collection Form
                                                                </li>
                                                                <li>Online Platform to Downloading Analyzed Data by Zones</li>
                                                                <li>Online Platform for Monitoring Infrastructure Distribution
                                                                </li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Data Collection Management System provides platform for each School Administrator to collect and submit vital data on infrastructure and facilities in the School. The data is analyzed across Schools and Zones and is made accessible for download to Education Officers at the State and Zonal levels.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="modal fade" id="revenue" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-lg" role="document">
                              <div class="modal-content">
                                <div class="card-shadow">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="container">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>  
                                                <div style="background-color: #7DB117; width:280px;" class="mt-5 ml-3 text-white">
                                                    <h6 class="pt-2 pl-3 pb-2">Revenue Collections Management</h6>
                                                </div>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="img-fluid mt-4">
                                                              <img src="{{asset('webassets2/img/RevenueCollectionsManagement.png')}}" class="img-fluid" width="100%" height="200%" alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pt-3 emistext mt-4">
                                                           <div>
                                                            <ul style="padding-top: 50px; line-height:35px;">
                                                                <li>Online Payment Gateway Integration 
                                                                </li>
                                                                <li>Online Payment History and Receipt</li>
                                                                <li>Real-Time Transaction & Revenue Report
                                                                </li>
                                                            </ul>
                                                           </div> 
                                                            
                                                        </div>
                                                    </div>
                                                    <h6 class="pt-2 mt-5 mb-4">The Revenue Collection Management System provides payment gateway integration  in all modules with paid services like the Screening Test, Transfer Form and BECE Registration Applications etc. The payment system ensures that all revenue collection is processed online, and settlement is made directly to the Government coffer with real-time revenue report.
                                                    </h6>
                                                </div>
                                            </div>
                                                
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <section class="review">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 p-5">
                        <h3 class="text-white pt-5">Hear what our customers have to say about our products and services.</h3>
                    </div> 
                    <div class="col-md-6 videobg mt-2 mb-2">
                        <iframe width="100%" height="350" src="https://www.youtube.com/embed/x5-kEy8DFFc" title="I Can View The Details Of Any Learner in Ogun State Through My Phone || Dapo Abiodun." frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </section>
    
        <section class="training text-center mt-4">
            <h1><b>Watch Refresher Training for HOS and <br> SPA with EduTAMS</b></h1>
           <a href="https://youtu.be/byEmgooqJCY" target="blank"> <button class="btn mb-4"><h6>Watch Now</h6></button></a>
        </section>
 </div>
@endsection