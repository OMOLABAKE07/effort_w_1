@extends('web.Layout.web')

@section('content')
<div class="hero-wrap" id="home">
    <div class="overlay"></div>
    <div class="container-fluid">
        <div class="slider-text d-md-flex align-items-center" data-scrollax-parent="true">
            <div class="one-forth ftco-animate align-self-md-center" data-scrollax=" properties: { translateY: '70%' }">
                <h1 class="mb-4"> Technology-Assisted Education Management System for Schools
                    <!-- <strong class="typewrite" data-period="5000" data-type='["Basic Schools"]'>
                        <span class="wrap"></span>
                    </strong> -->
                </h1>
                <p class="mb-md-5 mb-sm-3">
                    An integrated cloud based school management system that helps school administrators to gain better insight into the management of schools and give teachers, students and parents the platform to interact on teaching and learning activities.
                </p>
                <p>
                    <a style="width: 100%;" href="#gap-we-fill" class="btn btn-primary px-3 py-3 nav-link">Check Our Value Proposition</a>
                    <!-- <a style="width: 100%;" target="tabs" href="https://leadresources.com.ng/tams/" class="btn btn-primary px-3 py-3 nav-link">Join Our Product Launch</a> -->
                </p>
            </div>
            <div class="" style="margin:auto;">
                <img src="{{ asset('webasset/images/tams-dashboard-.png') }}" class="img-fluid img" alt="">
            </div>
        </div>
    </div>
</div>

<section class="ftco-section ftco-counter ftco-counter2 img" id="section-counter" style="background-image: url(&quot;webasset/images/bg_1.jpg&quot;); background-position: 50% -122.5px;" data-stellar-background-ratio="0.5">
    <div class="container p-0">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="row text-white h6">
                    <div class="col-sm-6 col-12 group">
                        <div class="row">
                            <div class="col-4 col-md-4">
                                <i class="fa fa-smile-o"></i> User-friendly
                            </div>
                            <div class="col-3 col-md-3">
                                <i class="fa fa-line-chart"></i> Scalable
                            </div>
                            <div class="col-5 col-md-5">
                                <i class="fa fa-gears"></i> Performance-Driven
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="row">

                            <div class="col-4 col-md-4">
                                <i class="fa fa-users"></i> Multi-Tenant
                            </div>
                            <div class="col-3 col-md-3">
                                <i class="fa fa-lock"></i> Secured
                            </div>
                            <div class="col-5 col-md-5">
                                <i class="fa fa-cloud"></i> Cloud-Based
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<!-- We offer a new experience -->

<section class="ftco-section ftco-services" id="more-features">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h1 class="mb-2">Unique Value Propositions</h1>
            </div>
        </div>
        <div class="row">
            <div class="col d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon1">
                            <div class="icon icon1"><span class="flaticon-education icon5"></span></div>
                        </div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Personalization</h3>
                        <p>offers each school automated subdomain and self defined colour themes to maintain individual school identity</p>
                    </div>
                </div>
            </div>
            <div class="col d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon2">
                            <span class="flaticon-wallet icon5"></span>
                        </div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Self-Boarding</h3>
                        <p>DIY approach that offers new experience for administrators to effortlessly start and complete school set up process in simplified structured stages</p>
                    </div>
                </div>
            </div>
            <div class="col d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon3">
                            <span class="flaticon-wallet icon5"></span>
                        </div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Optimised Platform</h3>
                        <p>light weight technologies with integrated modules to automate key school processes; giving cross platform data analytic to support decision making process.</p>
                    </div>
                </div>
            </div>
            <div class="col d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon4">
                            <span class="flaticon-background-check icon5"></span>
                        </div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Agency Approach</h3>
                        <p>third party agent with personalised platform to provide TAMS as a service to schools and earn commission in return.</p>
                    </div>
                </div>
            </div>
            <div class="col d-flex align-self-stretch ftco-animate ">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon1">
                            <span class="flaticon-wallet icon5"></span>
                        </div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Integrated Payment</h3>
                        <p>Integrated custom payment gateway that connects bank channels to process and settle fees/payment collections at extremely lower charges.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End We offer a new experience -->
<section class=" ftco-section ftco-services" id="features">
    <div class="container pb-5">
        <div class="heading-section ftco-animate">
            <h2 class="text-center">We Create A Seamless Environment To Support Teacher-Student Interaction.</h2>
        </div>
        <div class="row d-md-flex" style="margin-top:-20px;">
            <div class="col-md-6 img ftco-animate">
                <img src="webasset/images/tams-live-class.png" alt="" class="img-fluid">
            </div>
            <div class="col-md-6 d-flex">
                <div class="services-wrap">
                    <div class="list-services d-flex ftco-animate row">
                        <div class=" d-flex justify-content-center align-items-center col-md-2 col-12" style="margin-top:-20px;">
                            <!-- <img src="https://img.icons8.com/plasticine/50/000000/classroom.png" /> -->
                            <span class="flaticon-education icon5"></span>
                        </div>
                        <div class="text col-md-9 col-12">
                            <h3>Real-time Class Interaction</h3>
                            <p>Live chat sessions between the teacher and students to extend class room discussion</p>
                        </div>
                    </div>
                    <div class="list-services d-flex ftco-animate row">
                        <div class="d-flex justify-content-center align-items-center col-md-2 col-12">
                            {{-- <img src="https://img.icons8.com/cute-clipart/50/000000/machine-learning.png"/> --}}
                            <span class="flaticon-online-learning icon5"></span>
                        </div>
                        <div class="text col-md-9 col-12">
                            <h3>E-learning Materials</h3>
                            <p>Text and video content is made available by the teacher for topics in the scheme of work to enhance students' self-study</p>
                        </div>
                    </div>
                    <div class="list-services d-flex ftco-animate row">
                        <div class="d-flex justify-content-center align-items-center col-md-2 col-12">
                            {{-- <img src="https://img.icons8.com/cute-clipart/50/000000/inspection.png"/> --}}
                            <span class="flaticon-background-check icon5"></span>
                        </div>
                        <div class="text col-md-9 col-12">
                            <h3>Assessment</h3>
                            <p>Teacher can set quizes and assignments to evaluate students' understanding of class discussions</p>
                        </div>
                    </div>
                    <div class="col-sm-12" style="margin-top:-15px;">
                        <center>
                            <div class="text-center">
                                <a href="#more-features" class="btn btn-primary px-4 py-3">See More Features</a>
                            </div>
                        </center>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-services" id="gap-we-fill" style="margin-top:-100px;">
    <div class="container">
        <div class="row justify-content-center mt-5 mb-5">
            <div class="col-md-12 heading-section ftco-animate">
                <h1 class="mb-2 text-center ">Benefits to Stakeholders</h1>
                <center>
                    <span class="subheading" style="font-size:18px;">We understand that school management is faced with challenges and varied expectations of the stakeholders.
                        We identified the diverse needs of the education stakeholders and designed our solution to deliver on target value. </span>
                </center>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 p-2 ftco-animate">
                <div style="border:solid 1px; border-radius:10px; min-height:350px;">
                    <div class="media services d-block text-center"> <br>
                        <div class="d-flex justify-content-center">
                            <div class="icon" style="border:solid 1px; border-radius:50px; padding:12px; background:#7db117;">
                                <span class="flaticon-manager" style="font-size:24px; margin-left:-18px; color:white;"></span>
                            </div>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading" style="font-size:18px;">Administrators</h3>
                            <p style="font-size:15px;">Access the platform to gains insight into real-time data analytics on enrolment, payments, registration and results across school divisions to take informed decision.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 p-2 ftco-animate">
                <div style="border:solid 1px; border-radius:10px; min-height:350px;">
                    <div class="media services d-block text-center"> <br>
                        <div class="d-flex justify-content-center">
                            <div class="icon" style="border:solid 1px; border-radius:50px; padding:12px; background:#7db117;">
                                <span class="flaticon-teacher" style="font-size:24px; margin-left:-18px; color:white;"></span>
                            </div>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading" style="font-size:18px;">Teachers</h3>
                            <p style="font-size:15px;">Use the platform as complimentary tool to take attendance, interact and engage the students in learning
                                with internal communication channel to exchange correspondences with parents.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 p-2 ftco-animate">
                <div style="border:solid 1px; border-radius:10px; min-height:350px;">
                    <div class="media services d-block text-center"> <br>
                        <div class="d-flex justify-content-center">
                            <div class="icon" style="border:solid 1px; border-radius:50px; padding:12px; background:#7db117;">
                                <span class="flaticon-parental-control" style="font-size:24px; margin-left:-18px; color:white;"></span>
                            </div>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading" style="font-size:18px;">Parents</h3>
                            <p style="font-size:15px;">Single platform to easily and conviniently monitor activities, check performance, make payments
                                and enrol their wards for admissions in different divisions of the school.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 p-2 ftco-animate">
                <div style="border:solid 1px; border-radius:10px; min-height:350px;">
                    <div class="media services d-block text-center"> <br>
                        <div class="d-flex justify-content-center">
                            <div class="icon" style="border:solid 1px; border-radius:50px; padding:12px; background:#7db117;">
                                <span class="flaticon-graduated" style="font-size:24px; margin-left:-18px; color:white;"></span>
                            </div>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading" style="font-size:18px;">Students</h3>
                            <p style="font-size:15px;">Access to interactive platform to build confidence and participation in class activities,
                                gain access to learning resources at convinience and reconnect with the class outside the school hours.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="ftco-section ftco-animate  ftco-work" id="partners" style="padding-top: 60px !important">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h2 class="mb-2">Our Partners</h2>
                <span class="subheading pb-5">Join the league of partners</span>
            </div>
        </div>
        <div class="carousel-testimony owl-carousel ftco-owl">
            <div class="item">
                <div class="testimony-wrap pb-5">
                    <div class="row pl-5">
                        <div class="text text-center col-3 pb-3">
                            <div style="height: 150px !important; width: 150px !important">
                                <img src="{{ asset('webasset/images/school_logo/tasuess_sch.jpg' )}}" class="img-fluid">
                            </div>
                        </div>
                        <div class="text text-center col-3 pb-3">
                            <div style="height: 150px !important; width: 150px !important">
                                <img src="{{ asset('webasset/images/school_logo/ogsg.png' )}}" class="img-fluid">
                            </div>
                        </div>
                        <div class="text text-center col-3">
                            <div style="height: 150px !important; width: 150px !important">
                                <img src="{{ asset('webasset/images/school_logo/wemabank.png' )}}" class="img-fluid">
                            </div>
                        </div>
                        <div class="text text-center col-3">
                            <div style="height: 150px !important; width: 150px !important">
                                <img src="{{ asset('webasset/images/school_logo/lead.jpg' )}}" class="img-fluid">
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <!--<div class="item">-->
            <!--    <div class="testimony-wrap pb-5">-->
            <!--        <div class="row pl-5">-->
            <!--            <div class="text text-center col-3">-->
            <!--                <div style="height: 150px !important; width: 300px !important">-->
            <!--                    <img src="{{ asset('webasset/images/school_logo/xpress.png' )}}" class="img-fluid">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="text text-center col-3">-->
            <!--                <div style="height: 150px !important; width: 150px !important">-->
            <!--                    <img src="{{ asset('webasset/images/school_logo/DTA.png' )}}" class="img-fluid">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            {{-- <div class="item">
                <div class="testimony-wrap pb-5">
                    <div class="row pl-5">
                        <div class="text text-center col-3">
                            <div style="height: 150px !important; width: 150px !important">
                                <img src="{{ asset('webasset/images/school_logo/paragon_sch.jpg' )}}">
        </div>
    </div>
    <div class="text text-center col-3">
        <div style="height: 150px !important; width: 150px !important">
            <img src="{{ asset('webasset/images/school_logo/gloria_sch.jpg' )}}">
        </div>
    </div>
    <div class="text text-center col-3">
        <div style="height: 150px !important; width: 150px !important">
            <img src="{{ asset('webasset/images/school_logo/quite_pretty.jpg' )}}">
        </div>
    </div>
    <div class="text text-center col-3">
        <div style="height: 150px !important; width: 150px !important">
            <img src="{{ asset('webasset/images/school_logo/adegbenro.jpg' )}}">
        </div>
    </div>
    </div>
    </div>
    </div> --}}

    </div>
    </div>
</section>

<section class="ftco-section ftco-counter img mb-5" id="section-counter" style="background-image: url(webasset/images/bg_1.jpg);" data-stellar-background-ratio="0.5" style="margin-top:-55px !important;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="row">
                    <div class="col-md-2 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="{{ $schools['school'] }}">0</strong>
                                <span>Active Schools <br> (Basic)</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number">5</strong>
                                <span>Active Schools <br> (Tertiary)</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="{{ $users['student'] }}">0</strong>
                                <span>Students <br> (Basic)</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number">91,161</strong>
                                <span>Students <br> (Tertiary)</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="{{ $users['staff']+1645 }}">0</strong>
                                <span>Academics</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="{{ $users['parent']+63457 }}">0</strong>
                                <span>Parents</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-services" id="more-features">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h1 class="mb-2">EDUTAMS Features</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon1"><span class="flaticon-wallet"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Fees Payment</h3>
                        <p>Manage fees payment and collections through multiples payment channels.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon2"><span class="flaticon-school"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Admission</h3>
                        <p>Setup multiple application batches and process admission without stress.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon3"><span class="flaticon-notebook"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Lesson Note</h3>
                        <p>Teacher can provide text and video content for topics discussed in class.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon4"><span class="flaticon-background-check"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Assessment</h3>
                        <p>Online quiz and assignment to evaluate student comprehension of each topic.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon1"><span class="flaticon-immigration"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Attendance</h3>
                        <p>Take daily attendance of student while giving parent report for monitoring.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon2"><span class="flaticon-research"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">E-resources</h3>
                        <p>We provide video content on every topic in all subjects based on scheme of work.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon3"><span class="flaticon-exam"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Result</h3>
                        <p>Compute students’ result optimized with speed and accuracy.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon4"><span class="flaticon-locked"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Roles and Permission</h3>
                        <p>Manage access level control and activities of all users.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon1"><span class="flaticon-paper-plane"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Message</h3>
                        <p>End-to-end communication between school administrator and parent.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon2"><span class="flaticon-bus"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Transport</h3>
                        <p>Manage transport activities across student routes and destination.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon3"><span class="flaticon-bunk"></span></div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Hostel Management</h3>
                        <p>Automate students accommodation and allocation to hostel facilities.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon icon4">
                            <span class="flaticon-analytics"></span>
                        </div>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Activity Log</h3>
                        <p>Keep track of every single activity performed by all users.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-counter get-started" id="section-counter" style="background-image: url(webasset/images/bg_1.jpg);" data-stellar-background-ratio="0.5">
    <div class="container" id="video">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="text-light pt-3">
                            <h1 class="text-light">Get Started With Our Integrated School Management Software.</h1>
                            <p class="pt-2">Learn more about EDUTAMS features and functionalities</p>
                        </div>
                        <div class="mt-5">
                            <a href="#" class="btn btn-light px-4 py-3 mr-1">Request Demo</a>
                            <a href="#agent-registration" class="btn btn-warning px-4 py-3">Become an Agent</a>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="frame" id="frame">
                            <div class="firstlayer">
                                <div id="test">
                                    <div style="background-color: #fb5f5c;" class="innercircles"></div>
                                    <div style="background-color: #fcbc41; margin-left: 5px;" class="innercircles"></div>
                                    <div style="background-color: #34c749; margin-left: 5px;" class="innercircles"></div>
                                </div>
                            </div>
                            <iframe width="100%" height="330" src="https://www.youtube.com/embed/VdQum5OmK5o" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" id="youTube" allowfullscreen>
                            </iframe>
                            <div class="footere">
                                <div>
                                    <h3 class="work">
                                        See How It Works Here
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricig  -->
<section class="ftco-section bg-light" id="pricing">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h2 class="mb-3">Our Pricing Plan</h2>
                <span class="subheading">Choose a smart plan for your school</span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 ftco-animate">
                <div class="block-7">
                    <div class="text-center">
                        <span class="price"><span class="number">BASIC</span></span>
                        <ul class="pricing-text">
                            <li><strong>&#8358;25,000</strong>
                                < 100 Students</li>
                            <li><strong>&#8358;35,000</strong> > 100 Students
                            </li>
                            <li><strong>&#8358;55,000</strong> > 200 Students</li>
                        </ul>
                        <a href="#" class="btn btn-primary d-block px-4 py-3 mb-4" data-toggle="modal" data-target="#basic">View Features</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 ftco-animate">
                <div class="block-7">
                    <div class="text-center">
                        <span class="price"><span class="number">BASIC +</span></span>
                        <ul class="pricing-text">
                            <li><strong>&#8358;45,000</strong>
                                < 100 Students</li>
                            <li><strong>&#8358;65,000</strong> > 100 Students
                            </li>
                            <li><strong>&#8358;95,000</strong> > 200 Students</li>
                        </ul>
                        <a href="#" class="btn btn-primary d-block px-4 py-3 mb-4" data-toggle="modal" data-target="#basic+">View Features</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 ftco-animate">
                <div class="block-7">
                    <div class="text-center">
                        <span class="price"><span class="number">BASIC ++</span></span>
                        <ul class="pricing-text">
                            <li><strong>&#8358;85,000</strong>
                                < 100 Students</li>
                            <li><strong>&#8358;105,000</strong> > 100 Students
                            </li>
                            <li><strong>&#8358;155,000</strong> > 200 Students</li>
                        </ul>
                        <a href="#" class="btn btn-primary d-block px-4 py-3 mb-4" data-toggle="modal" data-target="#basic++">View Features</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 ftco-animate">
                <div class="block-7">
                    <div class="text-center">
                        <span class="price"><span class="number">CUSTOM PLAN</span></span>
                        <ul class="pricing-text">
                            <li><strong>&#8358;250,000</strong>
                                < 100 Students</li>
                            <li><strong>&#8358;350,000</strong> > 100 Students
                            </li>
                            <li><strong>&#8358;500,000</strong> > 200 Students</li>
                        </ul>
                        <a href="#" class="btn btn-primary d-block px-4 py-3 mb-4" data-toggle="modal" data-target="#custom">View Features</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Register your school  -->
<section class="ftco-section  get-started pt-5 section-counter" id="school-registration" style="background-image: url(webasset/images/bg_1.jpg);" data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row justify-content-center" style="padding-top: 50px; margin-right:0px !important; margin-left:0px !important;">
            <div>
                <div class="row mt-1">
                    <div class="col-md-5">
                        <div class="text-light pt-0">
                            <h1 class="text-light">Join the league of schools</h1>
                            <p class="pt-2">
                                Register your school on EDUTAMS and experience the administration of teaching and learning activities
                                in the digital space.
                            </p>
                            <hr>
                        </div>
                        <div class="mt-5">
                            <p class="text-white">Already Registered?</p>
                            <form method="get" action="#" class="subscribe-form" id="searchForm">
                                <div class="form-group d-flex">
                                    <input type="text" name="search" id="name" class="form-control" placeholder="Enter school name" ng-model="search_school">
                                    <input type="button" id="search" value="Search" class="submit px-3" ng-click="searchSchool(search_school)">
                                </div>
                            </form>
                            <br />
                            <div id="result" ng-cloack="true" ng-if="search_result">
                                <strong style="color:white; padding:5px;"> Search Results:</strong>
                                <div style="border:solid 1px white; color:white; border-radius:2%;">
                                    <ul>
                                        <li ng-repeat="ser in search_result.result">
                                            @{{ser.tenant_name}} - <a href="https://@{{ser.domains[0].domain}}" target="_blank" style="font-weight:bold; color:white;"> <i class="fa fa-external-link fa-1x"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-1"></div>

                    <div class="col-md-6 pt-0">
                        <h2 style="padding-left: 0px; text-align:left;" class="text-light">Register Your School</h2>
                        <form method="post" action="" class="ftco-animate" id="registerForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_name" class="text-black">Full Name</label> -->
                                        <input type="text" required="" name="tenant_name" class="agent-fstyle  form-control @error('tenant_name') is-invalid @enderror" value="{{ old('tenant_name') }}" id="tenant_name" placeholder="Institution Name">
                                        @error('tenant_name') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" required="" class="agent-fstyle form-control @error('tenant_short_name') is-invalid @enderror" id="tenant_short_name" value="{{ old('tenant_short_name') }}" placeholder="Institution Shortname" name="tenant_short_name">
                                        <p class="text-white" style="font-size:12px;">Note: This will be used as your school's domain name. e.g <b> https://shortname.{{request()->getHost()}}</b></p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <textarea name="address" required="" id="address" cols="10" rows="3" class="agent-fstyle form-control @error('address') is-invalid @enderror" class="form-control" placeholder="Institution Address">{{ old('address')}}</textarea>
                                    </div>
                                    @error('address') <span class="error text-warning">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_time" class="text-black">Time</label> -->
                                        <input type="text" class="agent-fstyle form-control @error('admin_fname') is-invalid @enderror" id="admin_fname" placeholder="Administrator First Name" value="{{ old('admin_fname') }}" name="admin_fname" required="">
                                        @error('admin_fname') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_time" class="text-black">Time</label> -->
                                        <input type="text" class="agent-fstyle form-control @error('admin_lname') is-invalid @enderror" id="admin_lname" placeholder="Administrator Last Name" value="{{ old('admin_lname') }}" name="admin_lname" required="">
                                        @error('admin_lname') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_date" class="text-black">Date</label> -->
                                        <input type="email" class="agent-fstyle form-control @error('admin_email') is-invalid @enderror" id="admin_email" placeholder="Administrator Email" value="{{ old('admin_email') }}" name="admin_email" required="">
                                        @error('admin_email') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_date" class="text-black">Date</label> -->
                                        <input type="text" class="agent-fstyle form-control @error('admin_phone') is-invalid @enderror" id="admin_phone" placeholder="Administrator Phone" value="{{ old('admin_phone') }}" name="admin_phone" required="">
                                        @error('admin_phone') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_time" class="text-black">Time</label> -->
                                        <select name="state" id="state" class="agent-fstyle form-control" ng-model="sta" ng-change="getLga(sta)" required>
                                            <option value="">-- Select State --</option>
                                            @foreach($states as $state)
                                            <option value="{{$state->id}}" style="color:black;">{{$state->stname}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_time" class="text-black">Time</label> -->
                                        <select name="lga_id" id="lga_id" class="agent-fstyle form-control" required>
                                            <option value="">-- Select LGA --</option>
                                            <option ng-repeat="lga in lgas" value="@{{lga.id}}" style="color:black;">@{{lga.lganame}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-warning px-4 py-3" ng-if="!spinner" ng-click="registerSchool()">
                                        Register School
                                    </button>
                                    <div class="form-group">
                                        <button type="button" class="btn btn-warning px-4 py-3 test" disabled ng-if="spinner">
                                            <span class="fa fa-spinner fa-spin text-white"></span>
                                            Register School
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Testimony ends-->
<section class="ftco-section testimony-section bg-light" id="testimonials">
    <div class="container">
        <div class="row justify-content-center mb-2">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h2 class="mb-2">What Our Clients Say About Us</h2>
                <!-- <span class="subheading">Know what our clients have to say about us in the area of school management solution.</span> -->
            </div>
        </div>
        <div class="row justify-content-center ftco-animate">
            <div class="col-md-8">
                <div class="carousel-testimony owl-carousel ftco-owl">
                    <div class="item">
                        <div class="p-4 pb-5">
                            <div class="user-img mb-5" style="background-image: url(images/person_1.jpg); padding-top: 10px !important">
                                <span class="quote d-flex align-items-center justify-content-center">
                                    <i class="icon-quote-left"></i>
                                </span>
                            </div>
                            <div class="text text-center">
                                <p class="mb-5">
                                    "TAMS has yielded maximum benefits to students, teachers and the management alike with
                                    its capacity to gather, organize and store data coupled with its ease of generating various reports."
                                </p>
                                <p class="name" style="font-size: 18px; font-weight:bolder;">Prof. 'Niran Adetoro</p>
                                <span class="position" style="font-size: 15px;">Director, Academic Planning, Quality and Assurance (TASUED)</span>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap p-4 pb-5">
                            <div class="user-img mb-5" style="background-image: url(images/person_2.jpg)">
                                <span class="quote d-flex align-items-center justify-content-center">
                                    <i class="icon-quote-left"></i>
                                </span>
                            </div>
                            <div class="text text-center">
                                <p class="mb-5">
                                    "The automation of every unit/department in virtually all educational institutions is achievable in an
                                    unambiguous manner through TAMS portal."
                                </p>
                                <p class="name" style="font-size: 18px; font-weight:bolder;">Prof. Olufemi Fatade</p>
                                <span class="position" style="font-size: 15px;">Former Rector, DS Adegbenro Polytechnic</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--about to Registration Form-->
<section class="ftco-section  get-started pt-5 section-counter" id="agent-registration" style="background-image: url(webasset/images/bg_1.jpg);" data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row justify-content-center" style="padding-top: 50px; margin-right:0px !important; margin-left:0px !important;">
            <div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="text-light pt-5">
                            <h1 class="text-light">Become An Agent</h1>
                            <p class="pt-2">There are more than 5000 schools in Nigeria and more than 200 million schools in the world and
                                this number is growing daily. It presents an excellent opportunity for you to expand your business with trusted school management software. <br> Kindly request an account now!</p>
                        </div>
                        <br>
                        <p class="text-white">Already have an account? <a href="{{ route('agent.home') }}" target="tabs" class="text-white"> <strong>Login</strong></a></p>
                    </div>
                    <div class="col-md-1"></div>
                    <div class="col-md-6 pt-3">

                        <h2 style="padding-left: 0px; text-align:left;" class="text-light">Request Agent Account</h2>
                        <form method="post" action="" id="registerAgent" class="ftco-animate">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="text" required="" id="org_name" name="org_name" class="agent-fstyle form-control @error('org_name') is-invalid @enderror" value="{{ old('org_name') }}" placeholder="Orgaization Name">
                                        @error('org_name') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="text" required="" id="org_title" name="org_title" class="agent-fstyle form-control @error('org_title') is-invalid @enderror" value="{{ old('org_title') }}" placeholder="Orgaization Title">
                                        @error('org_title') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="text" required="" id="fullname" name="name" class="agent-fstyle form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Agent Full Name">
                                        @error('name') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="email" required="" id="email" name="email" class="agent-fstyle form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Email">
                                        @error('email') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" required="" id="phone" name="phone" class="agent-fstyle form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="Phone Number">
                                        @error('phone') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <textarea name="address" required="" id="agentaddress" cols="10" rows="3" class="agent-fstyle form-control @error('address') is-invalid @enderror" class="form-control" placeholder="Contact Address">{{ old('address')}}</textarea>
                                    </div>
                                    @error('address') <span class="error text-warning">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_time" class="text-black">Time</label> -->
                                        <select name="state" id="sta" class="agent-fstyle form-control" ng-model="state" ng-change="getLg(state)">
                                            <option value="">-- Select State --</option>
                                            @foreach($states as $state)
                                            <option value="{{$state->id}}" style="color:black;">{{$state->stname}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="appointment_time" class="text-black">Time</label> -->
                                        <select name="lga_id" id="lga" class="agent-fstyle form-control">
                                            <option value="">-- Select LGA --</option>
                                            <option ng-repeat="lga in lgas" value="@{{lga.id}}" style="color:black;">@{{lga.lganame}}</option>
                                        </select>
                                        @error('lga_id') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <textarea name="consideration" required="" id="consideration" cols="50" rows="3" class="agent-fstyle form-control @error('address') is-invalid @enderror" class="form-control" placeholder="Why should we consider your application? (Not more than 150 words)" required>{{ old('consideration')}}</textarea>
                                        @error('consideration') <span class="error text-warning">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <button type="button" id="request" class="btn btn-warning px-4 py-3" ng-if="!spinner" ng-click="registerAgent()">
                                            Submit Form
                                        </button>
                                        <button type="button" id="request" class="btn btn-warning px-4 py-3" ng-if="spinner" disabled ng-click="registerAgent()">
                                            <span class="fa fa-spinner fa-spin text-white" ng-if="spinner"></span>
                                            Submit Form
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section" id="register-school">
    <div class="container">
        <div class="row">
            <div class="col-md-7 col-12">
                <div>
                    <h2>All School Account Comes With</h2>
                    <ul class="features my-4 ">
                        <li class="py-2 "><span class="icon-check mr-4"></span>Free Signup</li>
                        <li class="py-2 "><span class="icon-check mr-4"></span>Self-Onboarding Platform</li>
                        <li class="py-2"><span class="icon-check mr-4"></span>Scheme of Work for All Subjects</li>
                        <li class="py-2"><span class="icon-check mr-4"></span>Personalised Cloud Environment</li>
                        <li class="py-2"><span class="icon-check mr-4"></span>24/7 Customer Support</li>
                    </ul>
                    <a href="#school-registration" class="btn btn-primary px-4 py-3">Register Your School</a>
                </div>
            </div>
            <div class="col-md-5 col-12">
                <img src="{{ asset('webasset/images/ive-chat-img.jpg') }}" width="100%">
            </div>
        </div>
    </div>
</section>
@endsection
