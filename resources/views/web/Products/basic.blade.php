@extends('web.Layout.web3')

@section('content')
    <section class="products">
        <div class="products--header text-center">
            <h4 class="products--header--text">EduTAMS BASIC</h4>
        </div>
        <div class="products--content">
            <div class="card">
                <div class="card-body">
                    <div class="content-buttons text-center pb-lg-4 mx-lg-5">
                        <a href="/products/basic" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0 active">EduTAMS Basic </a>
                        <a href="/products/essential" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0">EduTAMS Essential</a>
                        <a href="/products/pro" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0">EduTAMS PRO</a>
                    </div>
                    <div class="contents--heading mx-lg-5 py-4 px-lg-4">
                        <h3 class="mb-4 mt-2 text-center text-md-left">
                            EduTAMS Basic
                        </h3>
                        <p>
                            EduTAMS Basic is a special product designed to cater for the management of
                            Private Primary and Secondary Schools across Nigeria. It enables school owners
                            and administrators with accurate data to make informed decisions.
                        </p>
                        <div class="text-md-right text-center onboard mt-5">
                            <a href="/get-onboard" class="btn btn-lg mr-md-5">Get Onboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="public my-3">
            <div class="container public-div my-4">
                <div class="row">
                    <div class="col-md-7">
                        <h3>
                            An Integrated School Management Portal for  k12 schools connecting all stakeholders on a single platform. 
                        </h3>
                        <p class="text-white">
                            Currently adopted by over 1000 + K12 Schools
                        </p>
                        <a type="button" href="https://ogsera.ogunstate.gov.ng/" target="_blank" class="btn redirect-btn"> Visit <span class="material-symbols-outlined pl-2">arrow_outward</span></a>
                    </div>
                    <div class="col-md-5">
                        <img class="img-fluid d-none d-md-block d-lg-block" src="{{ asset('webassets2/img/integrate.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="benefits">
            <div class="container benefit-header">
                <div class="row p-4">
                    <div class="col-md-3 stake px-4 py-2">
                        <h3>Benefits to Stakeholders</h3>
                    </div>
                    <div class="col-md-8 pt-2 text-white">
                        <h6>We understand that school management is faced with challenges and varied expectations of the stakeholders. We identified the diverse needs of the education stakeholders and designed our solutions to deliver on target value.</h6>
                    </div>
                </div>
            </div>

            <div class="carl">
                <div id="carouselExampleControls" class="carousel slide carousel-fade mt-5" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="container">
                                <div class="row ">
                                    <div class="col-md-5">
                                        <img class="img-fluid" src=" {{ asset('webassets2/img/integrate.png') }} " alt="">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <div class="col-md-6 py-lg-5">
                                        <h3>School Administrators</h3>
                                        <p class="pt-4">Access the platform to gain insight into real-time data analytics on enrolment, payments, registration and results across school divisions to take informed decision.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-5">
                                        <img class="img-fluid" src=" {{ asset('webassets2/img/car1.png') }} " alt="">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <div class="col-md-6 py-lg-5">
                                        <h3>Students</h3>
                                        <p class="pt-4">Access to interactive platform to build confidence and participation in class activities, gain access to learning resources at convenience and re-connect with the class outside the school hours.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-5">
                                        <img class="img-fluid" src=" {{ asset('webassets2/img/car2.png') }} " alt="">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <div class="col-md-6 py-lg-5">
                                        <h3>Parents</h3>
                                        <p class="pt-4">Use the platform as complimentary tool to take attendance, process student continuous assessment reports and end of term results, interact and engage the students in learning with internal communication channel to exchange correspondences with parents.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true">
                            <img src="{{ asset('webassets2/img/arrowprev.png') }}" alt="">
                        </span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true">
                            <img src="{{ asset('webassets2/img/arrowfrt.png') }}" alt="">
                        </span>
                        <span class="sr-only">Next</span>
                    </a>

                </div>
            </div>

            <section class="basic-features py-5">
                <div class="container-fluid">
                    <div class="row features">
                        <div class="col-md-5 col-12 features-img mr-5">
                            <div class="img-fluid">
                                <img src="{{ asset('webassets2/img/basic.png') }}" alt="" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-md-6 my-auto">
                                <h1 class="py-4">Basic <span class="spanhead"> Features</span></h1>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row my-4">
                                            <div class="col-4">
                                                <img class="img-fluid" src=" {{ asset('webassets2/img/Icons/ADMISSIONS.png') }} " alt="">
                                            </div>
                                            <div class="col-8">
                                                <h4>ADMISSIONS</h4>
                                                <span class = "big">Admission processing with little or no IT skills, registration payment, selection and matriculation.    </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 py-3">
                                        <div class="row">
                                            <div class="col-4">
                                                <img class="img-fluid" src=" {{ asset('webassets2/img/Icons/DIGITALCLASS.png') }} " alt="">
                                            </div>
                                            <div class="col-8">
                                                <h4>DIGITAL CLASS</h4>
                                                <span class = "big">Create an interactive platform for live and recorded video-led lessons, as well as a platform for sharing and discussing information from lecture notes.</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row my-4">
                                            <div class="col-4">
                                                <img class="img-fluid" src=" {{ asset('webassets2/img/Icons/BURSARY.png') }} " alt="">
                                            </div>
                                            <div class="col-8">
                                                <h4>BURSARY</h4>
                                                <span class = "big">Parents pay school fees to the school through their mobile phone and web using easy bank transfer channels, assisting the school in keeping records.</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 py-3">
                                        <div class="row">
                                            <div class="col-4">
                                                <img class="img-fluid" src=" {{ asset('webassets2/img/Icons/ATTENDANCE.png') }} " alt="">
                                            </div>
                                            <div class="col-8">
                                                <h4>ATTENDANCE</h4>
                                                <span class = "big">Take daily attendance of pupils and provide a report to parents for proper monitoring.</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row my-4">
                                            <div class="col-4">
                                                <img class="img-fluid" src=" {{ asset('webassets2/img/Icons/ActivityLog.png') }} " alt="">
                                            </div>
                                            <div class="col-8">
                                                <h4>Activity Log</h4>
                                                <span class = "big">Manage Teachers, Students and Parents’ profile as well as the rights that have been allocated to them on the portal.</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 py-3">
                                        <div class="row">
                                            <div class="col-4">
                                                <img class="img-fluid" src=" {{ asset('webassets2/img/Icons/RESULTPROCESSING.png') }} " alt="">
                                            </div>
                                            <div class="col-8">
                                                <h4>RESULT  PROCESSING</h4>
                                                <span class = "big">Compute students’ results optimized with speed and accuracy. Parents can receive students’ result with ease.</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <button class="btn features-btn text-white">And others ....</button>
                        </div>
                    </div>
                </div>
            </section>

            <div class="feedbacks text-center">
                    <h1>Here Is What Users Are saying <br> About Us</h1>
                <div class="container">
                    <div class="row mt-5">
                        <div class="col-6">
                            <iframe width="80%" height="300" src="https://www.youtube.com/embed/V3Izxqt_a4w" title="Customer Feedback Using Edutams  portal will promote  your school" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        </div>
                        <div class="col-6">
                            <iframe width="80%" height="300" src="https://www.youtube.com/embed/5UNFD31Oo0k" title="Customer Feedback EDUTAMS School management Solution" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <section class="league-of-schools-area py-md-5 ext">
                <div class="py-5">
                    <div class="inner-div py-5 align-items-center">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4 d-none d-md-block">
                                    <div class="girlie-area">
                                        <div class="">
                                            <img src="{{ asset('webassets2/img/queen.png') }}" class="img-fluid girlie float-left"
                                                width="80%" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <h2 class="">Join the League of <br> <span style="color:#EAC218 !important;">Smart School</span> Owners <br> Today.</h2>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <a href="registration.html" class="nav-link nav-btn mt-md-5 mt-2 float-md-left float-right" style="background: #EAC218; color:black !important; width:auto;">Get-Onboard</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>
@endsection
