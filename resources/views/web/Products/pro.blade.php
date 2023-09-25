@extends('web.Layout.web3')

@section('content')
<section class="products">
    <div class="products--header text-center">
        <h4 class="products--header--text">EduTAMS PRO</h4>
    </div>
    <div class="products--content">
        <div class="card">
            <div class="card-body">
                <div class="content-buttons text-center pb-lg-4 mx-lg-5">
                    <a href="/products/basic" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0">EduTAMS Basic </a>
                    <a href="/products/essential" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0">EduTAMS Essential</a>
                    <a href="/products/pro" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0 active">EduTAMS PRO</a>
                </div>
                <div class="contents--heading mx-lg-5 py-4 px-lg-4">
                    <h3 class="mb-4 mt-2 text-center text-md-left">
                        EduTAMS PRO
                    </h3>
                    <p>
                        EduTAMS PRO is an end-to-end solution that connects key school operations
                        at the point of admission all through payments, registration and result
                        processing to the point of graduation, in such a seamless way that eases
                        the task of school administration.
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
                    <h1>
                        A scalable & Flexible web portal solution for tertiary institutions
                    </h1>
                    <p class="text-white">
                        Currently adopted by 10 + Schools
                    </p>
                    <a type="button" href="https://ogsera.ogunstate.gov.ng/" target="_blank" class="btn text-dark redirect-btn"> Request Quote <span class="material-symbols-outlined pl-2">arrow_outward</span></a>
                </div>
                <div class="col-md-5">
                    <img class="img-fluid d-none d-md-block d-lg-block" src="{{ asset('webassets2/img/Desktop.png') }}" alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="user">
        <div class="container user-header">
            <div class="row p-4">
                <div class="col-md-3 text-center stake pt-3">
                    <h1>Users</h1>
                </div>
                <div class="col-md-8 pt-3">
                    <h6>Over the years, we have identified the diverse needs of the education stakeholders and designed our solution to deliver on target value.</h6>
                </div>
            </div>
        </div>
        <div class="users container my-4">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-5 my-4 ">
                    <div class="container user-body">
                        <div class="row pt-5">
                            <div class="col-4 pl-5">
                                <img class="img-fluid" src="{{ asset('webassets2/img/icon1.png') }}" alt="">
                            </div>
                            <div class="col-8 pt-3">
                                <h3>School Admin</h3>
                                <small class="font-weight-bold">VC, Busar</small>
                            </div>
                        </div>
                        <h6 class="py-5 px-5">
                            Administrator gains access to real-time data analytics on enrolment, payments, registration and results across institution department to take informed decision among other things.
                        </h6>
                    </div>
                </div>
                <!-- <div class="col-md-1"></div> -->
                <div class="col-md-5 my-4 ">
                    <div class="container user-body">
                            <div class="row pt-5">
                                <div class="col-4 pl-5">
                                    <img class="img-fluid" src="{{ asset('webassets2/img/icon1.png') }}" alt="">
                                </div>
                                <div class="col-8 pt-3">
                                    <h2>Lecturers</h2>
                                    <small class="font-weight-bold">Departmental Lecturers, College Dean</small>
                                </div>
                            </div>
                            <h6 class="py-5 px-5">
                                Lecturer uses the platform as complimentary tool to take e-test, result processing, interact and engage the students in learning with internal communication channel.
                            </h6>
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
            <div class="row my-4">
                <div class="col-md-1"></div>
                <div class="col-md-10 students text-white">
                    <div class="row pt-5">
                        <div class="container">

                        </div>
                        <div class="col-md-2 col-4 pl-5">
                            <img class="img-fluid" src="{{ asset('webassets2/img/stuicon.png') }}" alt="">
                        </div>
                        <div class="col-md-10 col-8 pt-3">
                            <h2>Students</h2>
                        </div>
                    </div>
                    <h6 class="pt-3 pb-5 px-5">
                        Students have access to interactive platform to build confidence and participation in class activities, make payment, do their registration and gain access to learning resources at their convenience in order to reconnect with the class outside the school hours.
                    </h6>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </div>
     <section class="our-partners py-5" style="background: transparent !important">
        <div class="section-head text-center mb-4">
            <h3>Institutes already using our products</h3>
        </div>
        <div class="container">
            <div class="partner-logo-slider py-3 slider">
                <div class="slide"><img src="{{ asset('webassets2/img/partners/TASUEDZ.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/WEMAZ.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/OGUNZ.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/LEDZ.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/AUTOCRIDZ.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/PhetZ.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/AAPOLY.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/DELAWARES.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/DSA.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/GIPI.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/IGBESA.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/MAPOLY.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/OGSCOTECH.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/OOU.png') }}"></div>
                <div class="slide"><img src="{{ asset('webassets2/img/partners/TASCE.png') }}"></div>
            </div>
        </div>
    </section>
    <!-- <section class="league-of-schools-area py-md-5 ext">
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
                            <a href="registration.html" class="nav-link nav-btn mt-md-5 mt-2 float-md-left float-right" style="background: #EAC218; color:black !important; width:auto;">Get-Onboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
</section>
@endsection