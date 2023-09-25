@extends('web.Layout.web3')

@section('title')
    About us
@endsection

@section('content')
<section class="about-us pt-2 pb-2">
    <div class="section-head">
        <h1><span>ABOUT</span> US </h1>
    </div>
</section>
<div class="who-we-are pt-5 pb-3">
    <section id="" class="d-flex align-items-center services-top">
        <div class="container pt-5 pb-5">
            <div class="row justify-content-center px-5">
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="jumbotron text-center text-md-left text-lg-left w-auto h-md-20 h-auto " style="background-color: #272520;">
                        <div class="section-head">
                            <h1 class="text-white pt-4">Our <span>Vision</span></h1>
                        </div>
                        <p class="description text-white text-center">
                            To be the global education stakeholders’ choice of technology platform for managing schools
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="jumbotron text-center text-md-left text-lg-left w-auto h-auto" style="background-color: #272520;">
                        <div class="section-head">
                            <h1 class="text-white pt-4">Our <span>Mission</span></h1>
                        </div>
                        <p class="description text-white text-center">
                            To research and develop innovative platforms for effective and efficient management 
                            of processes in the education system, offering continuously reimagined experience 
                            to all stakeholders in public and private schools.
                        </p>
                    </div>
                </div>

            </div>
            <!-- <div class="text-center">
                    <a href="#about" class="btn-get-started ">Get Started</a>
                  </div> -->

        </div>
    </section>
</div>
<section class="core-values py-5">
    <div class="container">
        <div class="content">
            <h1>
                OUR CORE VALUES
            </h1>
        </div>
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-8">
                <div>
                    <img class="img-fluid" src="{{ asset('webassets2/img/greenBackgroundaboutusdestop.png') }}" alt="">
                    {{-- <img src="{{ asset('webassets2/img/values.png') }}" alt=""> --}}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
