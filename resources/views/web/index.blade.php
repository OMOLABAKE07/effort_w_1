@extends('web.Layout.web3')
@section('title')
Home
@endsection
@section('content')
<section class="first-section pt-5 position-relative">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="first-section-contents"></div>
                <div class="first-section-content pl-4">
                    <h1><span>EduTAMS</span> <br> School Management <br> Solution</h1>
                    <p class="pt-3">
                        A one-stop cloud platform for digitizing education processes and enhancing delivery across school sectors...
                    </p>

                    <div class="d-flex small">
                        <div class="card header-card d-flex align-items-center" style="border-top:2px solid #7DB117;">
                            <a href="/products/basic" >
                                <div class="px-md-3 px-1 pt-md-3">
                                    <div class="d-flex">
                                        <div class="mr-2">
                                            <img class="img-fluid" src="{{ asset('webassets2/img/img.png') }}" alt="">
                                        </div>
                                        <div class="">
                                            <small>Private K12 Schools</small>
                                        </div>
                                    </div>
                                </div>
                                <small class="float-right text-success pr-3 pt-2 pb-md-3"> View <i class="fa fa-arrow-right"></i></small>
                            </a>
                        </div>

                        <div class="card header-card d-flex align-items-center" style="border-bottom:2px solid #7DB117;">
                            <a href="/products/essential" >
                                <div class="px-md-3 px-1 pt-md-3">
                                    <div class="d-flex">
                                        <div class="mr-2">
                                            <img class="img-fluid" src="{{ asset('webassets2/img/img.png') }}" alt="">
                                        </div>
                                        <div class="">
                                            <small>Public  K12 Schools</small>
                                        </div>
                                    </div>
                                </div>
                                <small class="float-right text-success pr-3 pt-2 pb-md-3"> View <i class="fa fa-arrow-right"></i></small>
                            </a>
                        </div>

                        <div class="card header-card d-flex align-items-center" style="border-top:2px solid #7DB117;">
                          <a href="/products/pro" >
                            <div class="px-md-3 px-1 pt-md-3">
                                <div class="d-flex">
                                    <div class="mr-2">
                                        <img class="img-fluid" src="{{ asset('webassets2/img/img.png') }}" alt="">
                                    </div>
                                    <div class="">
                                        <small>Tertiary Institutions</small>
                                    </div>
                                </div>
                            </div>
                            <small class="float-right text-success pr-3 pt-2 pb-md-3"> View <i class="fa fa-arrow-right"></i></small>
                          </a>
                        </div>
                    </div>
                    <!-- <fieldset>
                        <legend>
                            Single Platform for
                        </legend>
                        <ul>
                            <div class="row">
                                <div class="col-md-3">
                                    <ul class="legend-ul">
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Admissions</li>
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Attendance</li>
                                    </ul>
                                </div>
                                <div class="col-md-3">
                                    <ul class="legend-ul">
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Lesson Note</li>
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Quiz</li>
                                    </ul>
                                </div>
                                <div class="col-md-3">
                                    <ul class="legend-ul">
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Finance</li>
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Result</li>
                                    </ul>
                                </div>
                                <div class="col-md-3">
                                    <ul class="legend-ul">
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> Messaging</li>
                                        <li> <img src="{{ asset('webassets2/img/Vector.png') }}" class="pr-1" /> etc.</li>
                                    </ul>
                                </div>
                            </div>
                        </ul>
                    </fieldset> -->
                </div>

            </div>
            {{-- <div class="col-md-1"></div> --}}
            <div class="col-md-6 d-none d-md-block d-lg-block">
                <div class="first-img img-fluid">
                    <img class="img-fluid " src="{{ asset('webassets2/img/dash.png') }}" alt="" width="100%">
                </div>
            </div>
        </div>
    </div>
    <div class="trusted-client">
        <div class="inner-client">
            <div class="partner-logo-sliders slider">
                <div class="slide"><img src="{{ asset('webassets2/img/partners/tausedlogo.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/wemalogo.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/ogunstatelogo.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/leadcityLogo.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/autoCreditLogo.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/phetlogo.png') }}"></div>
            </div>
        </div>
    </div>

    {{-- <div class="circle-client"></div> --}}

</section>
<section class="py-5">
    <div class="overall def-bg py-5">
        <div class="container"> 
            <div class="container-fluid">
                 <div class="row">
                <div class="col-md-5 pt-5">
                    <div class="edutams-head">
                        <h2> EduTAMS is trusted by <span class="text-white">Private Schools, Tertiary Institutions and Government </span></h2>
                    </div>
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-4 col-12 time1">
                            <h1><span class="counter">1.5</span><span> M+</span></h1>
                            <h6>Learners</h6>
                            <h6>(Basic Schools)</h6>
                        </div>
                        <div class="col-md-4 col-12 time2">
                            <h1><span class="counter">75</span><span>K+</span></h1>
                            <h6>Students</h6>
                            <h6>(Tertiary Schools)</h6>
                        </div>
                        <div class="col-md-4 col-12 time">
                            <h1><span class="counter">78</span><span>K+</span></h1>
                            <h6>Educators</h6>
                        </div>
                        <div class="col-md-4 col-12 time mt-3">
                            <h1><span class="counter">1000</span><span>+</span></h1>
                            <h6>Private Schools</h6>
                        </div>
                        <div class="col-md-4 col-12 text-center mt-3 time2">
                            <h1><span class="counter">2000</span><span>+</span></h1>
                            <h6>Public Schools</h6>
                        </div>
                        <div class="col-md-4 col-12 text-center mt-3 time1">
                            <h1><span class="counter">10</span><span>+</span></h1>
                            <h6>Tertiary Institutions</h6>
                        </div>
                    </div>
                </div>
            </div>
            </div>
           
        </div>
    </div>
</section>
<section class="unique-value py-5">
    <div class="container px-md-5 px-lg-5">
        <div class="row">
            <div class="col-md-4 p-0">
                <div class="unique-value-containers align-items-center">
                    <h1 class="unique-back-text">Our Unique Value</h1>
                    <div class="hist text-white px-2">
                        EduTAMS provides educational stakeholders with distinctive value, and expandable capabilities to respond to new requirements.
                    </div>
                </div>
            </div>
            <div class="col-md-4 p-0">
                <div class="unique-value-containers2 pl-4 pr-4">
                    <div class="text-center">
                        <span class="back-text">1</span>
                    </div>
                    <div class="content text-center">
                        <h2 class="text-center">Personalization</h2>
                        <p>We offer a completely new user experience that customizes a
                            single solution for
                            different schools in Africa and still enables them to be able to meet their own
                            local
                            peculiarities and needs.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 p-0">
                <div class="unique-value-containers3 pl-4 pr-4">
                    <div class="text-center">
                        <span class="back-text">2</span>
                    </div>
                    <div class="content text-center">
                        <h2 class="text-center">Self-Boarding</h2>
                        <p>A Do it Yourself (DIY) approach that offers new experience for administrators to effortlessly
                            start and complete school set up process in simplified structured stages.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 p-0">
                <div class="unique-value-containers2 pl-4 pr-4">
                    <div class="text-center">
                        <span class="back-text">3</span>
                    </div>
                    <div class="content text-center">
                        <h2 class="text-center">Optimised Platform</h2>
                        <p>Lightweight technologies with integrated modules to automate critical school procedures, as
                            well as cross-platform data analytics to support decision making.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 p-0">
                <div class="unique-value-containers3 pl-4 pr-4">
                    <div class="text-center">
                        <span class="back-text">4</span>
                    </div>
                    <div class="content text-center">
                        <h2 class="text-center">Agency Approach
                        </h2>
                        <p>A third-party agent approach with a personalized platform that provides EduTAMS as a service
                            to schools in exchange for a commission.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 p-0">
                <div class="unique-value-containers4 pl-4 pr-4">
                    <div class="text-center">
                        <span class="back-text">5</span>
                    </div>
                    <div class="content text-center">
                        <h2 class="text-center">Integrated Payment
                        </h2>
                        <p>A fully secured integrated payment gateway that connects bank channels in order to process
                            and settle fees/payment collections at exceptionally lower rates.

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- <section class="basic-features py-5">
    <div class="section-head">
        <h1>Basic<span> Features</span></h1>
    </div>
    <div>
        <div class="container">
            <div class="row features align-items-center">
                <div class="col-md-6">
                    <div class="img-fluid">
                        <img src="{{ asset('webassets2/img/FeaturesPC.png') }}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Lesson Note.png') }}" alt="" class="img-fluid">

                                <h4>
                                    LESSON NOTE
                                </h4>
                                <p>
                                    Teacher can provide text and video content for topics discussed in class.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/E-RESOURCES.png') }}" alt="" class="img-fluid">

                                <h4>
                                    E-RESOURCES
                                </h4>
                                <p>
                                    We provide video content on every topic in all subjects based on scheme of work.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Assessment.png') }}" alt="" class="img-fluid">

                                <h4>
                                    ASSESSMENT
                                </h4>
                                <p>
                                    Online quiz and assignment to evaluate student comprehension of each topic.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Digital Class.png') }}" alt="" class="img-fluid">

                                <h4>
                                    DIGITAL CLASS
                                </h4>
                                <p>
                                    Create an interactive platform for live and recorded video-led lessons.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Attendance.png') }}" alt="" class="img-fluid">

                                <h4>
                                    ATTENDANCE
                                </h4>
                                <p>
                                    Take daily attendance of learners' and provide a real-time report.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Admission.png') }}" alt="" class="img-fluid">

                                <h4>
                                    ADMISSIONS
                                </h4>
                                <p>
                                    Set up multiple batches, students' application processing without stress
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Massage.png') }}" alt="" class="img-fluid">

                                <h4>
                                    MESSAGING
                                </h4>
                                <p>
                                    End-to-end communication between school administrator and parent.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/active log.png') }}" alt="" class="img-fluid">

                                <h4>
                                    ACTIVITY LOG
                                </h4>
                                <p>
                                    Keep track of every single activity performed by all users.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Busary.png') }}" alt="" class="img-fluid">

                                <h4>
                                    BURSARY
                                </h4>
                                <p>
                                    Seamless fee payment, collection and real-time financial report.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/reuslt processing.png') }}" alt="" class="img-fluid">

                                <h4>
                                    RESULT PROCESSING
                                </h4>
                                <p>
                                    Compute students’ results, optimized with speed and accuracy.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/roles permission.png') }}" alt="" class="img-fluid">

                                <h4>
                                    ROLES AND PERMISSION
                                </h4>
                                <p>
                                    Manage access level control and activities of all users.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="feature-div">
                                <img src="{{ asset('webassets2/img/Hostel mangement.png') }}" alt="" class="img-fluid">

                                <h4>
                                    HOSTEL MANAGEMENT
                                </h4>
                                <p>
                                    Students' accommodation and automated allocation to hostel facilities.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</section> -->

<section class="league-of-schools-area py-md-5">
    <div class="container py-5">
        <div class="inner-div py-5 align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 d-none d-md-block">
                        <div class="girlie-area">
                            <div class="">
                                <img src="{{ asset('webassets2/img/queen.png') }}" class="img-fluid girlie float-left" width="80%" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div>
                            <h2 class="">Join the League of <br> <span style="color:#EAC218 !important;">Smart School</span> Owners <br> Today.</h2>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <a href="/get-onboard" class="nav-link nav-btn mt-5 float-md-left float-right board" style="background: #EAC218; color:black !important; width:auto;">Get-Onboard</a>
                    </div>

                </div>
            </div>
        </div>
    </div>

</section>

<section class="our-products py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-12">
                <div class="section-head mt-5">
                    <h1 class="text-left pt-5"><span>Our <br></span>Products</h1>
                </div>
                <p>EduTAMS is an innovative school management system designed to capture
                    the diverse structure and the different levels of education
                </p>
            </div>

            <div class="col-md-8">
                <div class="card mt-md-5 mb-5 mb-md-5">
                    <div class="card-body pt-0">
                        <div class="container">
                            <ul class="nav nav-pills mb-3 pt-5 justify-content-center theTabs" id="pills-tab" role="tablist">
                                <li class="nav-item mb-2" role="presentation">
                                    <button class="nav-link firstTab active " id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">EduTAMS BASIC</button>
                                </li>
                                <li class="nav-item mb-2" role="presentation">
                                    <button class="nav-link firstTab ml-3" id="pills-essential-tab" data-toggle="pill" data-target="#pills-essential" type="button" role="tab" aria-controls="pills-home" aria-selected="true">EduTAMS ESSENTIAL</button>
                                </li>
                                <li class="nav-item mb-2" role="presentation">
                                    <button class="nav-link firstTab ml-3" id="pills-home-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-home" aria-selected="true">EduTAMS-PRO</button>
                                </li>

                            </ul>
                            <hr class="special-hr">

                            <div>
                                <div class="tab-content pl-2" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                        <h2 class="pl-3">EduTAMS BASIC</h2>
                                        <p class="basic text-dark pl-3">
                                            EduTAMS Basic is a special product that is designed to cater for the
                                            management of Private Primary and Secondary Schools across Nigeria. It’s a
                                            locally built product based on an extensive research...
                                        </p>
                                        <a href="/products/basic" class="btn btn-read-more text-dark float-right mt-4">Read More...</a>
                                    </div>
                                    <div class="tab-pane fade show" id="pills-essential" role="tabpanel" aria-labelledby="pills-essential-tab">
                                        <h2 class="pl-3">EduTAMS ESSENTIAL</h2>
                                        <p class="basic text-dark pl-3">
                                            EduTAMS Essential is a innovative solution that provides the Government a secured platform
                                            for efficient management of basic schools across the state.
                                        </p>
                                        <a href="/products/essential" class="btn btn-read-more text-dark float-right mt-4">Read More...</a>
                                    </div>
                                    <div class="tab-pane fade show" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                        <h2 class="pl-3">EduTAMS PRO</h2>
                                        <p class="basic text-dark pl-3">
                                            EduTAMS PRO is a robust product that is specially designed for higher
                                            institution of learning. This product will take the student from the point
                                            of application to graduation (including everything in-between).
                                        </p>
                                        <a href="/products/pro" class="btn btn-read-more text-dark float-right mt-4">Read More...</a>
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

<section class="our-partners py-5">
    <div class="section-head">
        <h1>Our <span>Partners</span></h1>
    </div>
    <div class="container">
        <div class="partner-logo-slider py-3 slider">
            <div class="slide"><img src="{{ asset('webassets2/img/partners/TASUEDZ.png') }}"></div>
            <div class="slide"><img src="{{ asset('webassets2/img/partners/WEMAZ.png') }}"></div>
            <div class="slide"><img src="{{ asset('webassets2/img/partners/OGUNZ.png') }}"></div>
            <div class="slide"><img src="{{ asset('webassets2/img/partners/LEDZ.png') }}"></div>
            <div class="slide"><img src="{{ asset('webassets2/img/partners/AUTOCRIDZ.png') }}"></div>
            <div class="slide"><img src="{{ asset('webassets2/img/partners/PhetZ.png') }}"></div>
            {{-- <div class="slide"><img src="{{ asset('webassets2/img/partners/AAPOLY.png') }}">
        </div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/DELAWARES.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/DSA.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/GIPI.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/IGBESA.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/MAPOLY.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/OGSCOTECH.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/OOU.png') }}"></div>
        <div class="slide"><img src="{{ asset('webassets2/img/partners/TASCE.png') }}"></div> --}}
    </div>
    </div>
</section>

<section class="testimonies-area py-5">
    <div class="section-head">
        <h1>Customers <span>Testimonies</span></h1>
    </div>
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-5 mt-5 feedback">
                <h1>Customer feedback</h1>
                <p>Don't just take our word for it. See what some of our users are saying about our product and
                    services.
                </p>
            </div>

            <div class="col-md-6">
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                        <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                        <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="testimonials">
                                <div class="container pt-4">
                                    <p class="pl-5">
                                        EduTAMS came with Educational Solutions when it really matters in this country.
                                        Reliable and
                                        really worth what it stands for! FOREVER EduTAMS!!!

                                    </p>
                                    <div class="name">
                                        <div class="row">
                                            <div class="col-md-3 col-4">
                                                <span class="img-fluid school-logo ">
                                                    <div class="img-cover ml-5">
                                                        <img class="img-fluid" src="{{ asset('webassets2/img/partners/tausedlogo.png') }}" alt="">
                                                    </div>
                                                </span>
                                            </div>
                                            <div class="col-md-9 col-8">
                                                <div class="float-left">
                                                    <h2>Jegede Ayodeji </h2>
                                                    <p>TASUED</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testimonials">
                                <div class="container pt-4">
                                    <p class="pl-5">
                                        I want to commend the EduTAMS team for a job well done. With EduTAMS, managing a
                                        school is becoming easier, especially in the area of result processing, I will
                                        recommend EduTAMS to anyone,anytime and anyday.
                                    </p>
                                    <div class="name">
                                        <div class="row">
                                            <div class="col-md-3 col-4">
                                                <span class="img-fluid school-logo ">
                                                    <div class="img-cover ml-5">
                                                        <img class="img-fluid" src="{{ asset('webassets2/img/partners/tausedlogo.png') }}" alt="">
                                                    </div>
                                                </span>
                                            </div>
                                            <div class="col-md-9 col-8">
                                                <div class="float-left">
                                                    <h2>Mrs. A.A OMOYELE</h2>
                                                    <p>Principal, TASUESS</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testimonials">
                                <div class="container pt-4">
                                    <p class="pl-5">
                                        EduTAMS has yielded maximum benefits to students,teachers and the management
                                        alike with its capacity to gather, organize and store data coupled with its ease
                                        of generating various reports.

                                    </p>
                                    <div class="name">
                                        <div class="row">
                                            <div class="col-md-3 col-4">
                                                <span class="img-fluid school-logo ">
                                                    <div class="img-cover ml-5">
                                                        <img class="img-fluid" src="{{ asset('webassets2/img/partners/tausedlogo.png') }}" alt="">
                                                    </div>
                                                </span>
                                            </div>
                                            <div class="col-md-9 col-8">
                                                <div class="float-left">
                                                    <h2>Prof. Niran ADETORO </h2>
                                                    <p>DAPQA(TASUED)</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>

                </div>

            </div>
            <div class="col-md-1 float-left">
                <div class="next float-left">
                    <a class="carousel-control-next float-left" href="#carouselExampleIndicators" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

</section>

<section class="faq py-5">
    <div class="section-head">
        <h1>FAQ</h1>
        <p class="text-center">Below, you'll get answers to the questions we get asked the most about our products.</p>
    </div>
    <div class="container">
        <div class="faq-list">
            <ul>
                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" class="collapse" data-bs-target="#faq-list-1">What is EduTAMS ? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-1" class="collapse show" data-bs-parent=".faq-list">
                        <p>
                            An integrated cloud based school management system that helps school administrators to gain
                            better insight into the
                            management of schools and give teachers, students and parents the platform to interact on
                            teaching and learning
                            activities.
                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-2" class="collapsed">How Secure is EduTAMS School Portal? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            The platform is secured and encrypted through: SSL (Secure Socket Layer).
                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-3" class="collapsed">How do I sign up to use EduTAMS School
                        Portal?<i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-3" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Go to https://EduTAMS.net/sign-up and register your school to get started.
                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-4" class="collapsed">How Secured are my School Data on EduTAMS
                        School Portal? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-4" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Your data on the EduTAMS School Portal is safe, secured and also protected by our data
                            protection policy. Everything
                            about your school are stored and stays on your school cloud account on EduTAMS server
                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-5" class="collapsed">What if there is a system crash in our School,
                        what happens to the School Data?
                        <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-5" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Your data is not stored on your system but in the cloud. So, if your system crashes it does
                            not affect the data stored
                            on EduTAMS.
                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-6" class="collapsed">Does Parents, Staff and Student requires
                        Laptops/system to access EduTAMS Portal?
                        <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-6" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            No, EduTAMS Portal is 100% mobile compatible, so you have got no worries, it works just fine
                            on mobile devices
                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-7" class="collapsed">How does EduTAMS Pricing work?
                        <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-7" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Subscription is termly on the EduTAMS School Portal

                        </p>
                    </div>
                </li>

                <li>
                    <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-8" class="collapsed">Can Parent make payments
                        via EduTAMS Portal?

                        <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                    <div id="faq-list-8" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Yes, Parents can make conveniently make payment and get instant receipt via EduTAMS Portal,
                            using their mobile devices
                            and the payment will reflect in the school account.

                        </p>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</section>
@endsection