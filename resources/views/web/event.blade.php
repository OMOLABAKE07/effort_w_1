@extends('web.Layout.web3')
@section('title')
    Events
@endsection
@section('content')
<section class="def-bg body_controlled pb-2">
    <div class="pt-4 about-us">
        <div class="section-head">
            <h1><span >EduTAMS</span> Events</h1>
        </div>
    </div>
    <div class="other_section ">
        <div class="row">
            <div class="col-md-6 current_event mb-2">
                <div class="first_header">
                    <h1 class="page_header_font" >Current Events Overview</h1>
                    <p class="text-mutesd page_header_sub_font">
                        Interactive Simulations on EduTAMS platform <br>
                         THEME; ENRICHING SCIENCE LEARNING OUTCOMES <br>
                        THROUGH PHET SIMULATION ON OGSERA
                    </p>

                </div>
                <div class="col-md-6 mb-2 d-block d-md-none" style="margin-top: 50px;">
                    <div class=" text-cesnter mt-0 pt-0">
                        <img src="{{asset('webassets2/img/phetsee.png')}}" style="width: 100%;" />
                    </div>
                </div>

                <div class="event_timer">
                    <div class="card">
                        <div class="card-body ">
                            <!-- <div class="d-flex justify-content-around">
                                <div>
                                    <p class="mb-0">Start</p>
                                    <strong>
                                        10:00pm
                                    </strong>
                                </div>
                                <div class="text-center">
                                    <p class="mb-0">
                                        Tus
                                    </p>
                                    <strong>
                                        26 Jul 22
                                    </strong>

                                </div>
                                <div>
                                    <p class="text-right mb-0">
                                    End
                                    </p>
                                    <strong>
                                        01:00AM
                                    </strong>

                                </div>
                            </div> -->
                            <div class="timer">
                        <div class="container">
                            <div class="row py-3">
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">Start</span><br>10:00PM</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="days" id="day"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Days</p>
                                </div>
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">Tus</span><br>26 Jul 22</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="hours" id="hour"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Hours</p>
                                </div>
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">End</span><br>01:00AM</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="minutes" id="minute"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Minutes</p>
                                </div>
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">End</span><br>01:00AM</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="seconds" id="second"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Seconds</p>
                                </div>
                                <div class="col-md-6">
                                    <p style="font-size: 14px;">
                                        You can join us live via our YouTube channel.
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <button class="btn ticket-btn">Free Tickets</button>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-md-6 mb-2 d-none d-md-block">
                <div class="img_container text-center mt-0 pt-0">
                    <img src="{{asset('webassets2/img/phetsee.png')}}" style="width: 70%;" />
                </div>
            </div>
        </div>
    </div>
    <section class="event py-5 event_timer">
        <div class=" carousel_section">
            <h1 class="text-center ">Events</h1>
            <div id="carouselExampleControls" class="mt-4 carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-md-5 mb-1">
                                <img class="d-block w-100" src="{{asset('webassets2/img/frame.png')}}" alt="First slide">

                            </div>
                            <div class="col-md-7 mb-1" >
                                <div class=" " style="height: 100%;margin-top:100px">
                                    <p>
                                        This virtual workshop is meant to intimate Head <br> of Schools and the School Portal Administrators <br>
                                        with the new updates on the OGSERA platform.
                                    </p>
                                    <p style="margin-top: 50px;">
                                        This is a recurring workshop.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-md-5 mb-1">
                                <img class="d-block w-100" src="{{asset('webassets2/img/frame.png')}}" alt="First slide">

                            </div>
                             <div class="col-md-7 mb-1" >
                                <div class=" " style="height: 100%;margin-top:100px">
                                    <p>
                                    This virtual workshop is meant to intimate Head <br> of Schools and the School Portal Administrators <br>
                                    with the new updates on the OGSERA platform.
                                    </p>
                                    <p style="margin-top: 50px;">
                                    This is a recurring workshop.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item ">
                        <div class="row">
                            <div class="col-md-5 mb-1">
                                <img class="d-block w-100" src="{{asset('webassets2/img/frame.png')}}" alt="First slide">

                            </div>
                             <div class="col-md-7 mb-1" >
                                <div class=" " style="height: 100%;margin-top:100px">
                                    <p>
                                    This virtual workshop is meant to intimate Head <br> of Schools and the School Portal Administrators <br>
                                    with the new updates on the OGSERA platform.
                                    </p>
                                    <p style="margin-top: 50px;">
                                    This is a recurring workshop.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="control_carousel_button d-none d-md-block">
                    <div class=" ">
                        <a class="carousel-control-prevs text-right" href="#carouselExampleControls" role="button" data-slide="prev">
                            <img src="{{asset('webassets2/img/vectorleft.png')}}" />
                            <span class="sr-only">Previous</span>
                        </a>
                        <span class="carousel_prev_event" >Prev Events</span>
                        <a class="carousel-control-nexts" href="#carouselExampleControls" role="button" data-slide="next">
                            <img src="{{asset('webassets2/img/vectorright.png')}}" />

                            <span class="sr-only">Next</span>
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </section>
</section>
<script>
        /* Enter here your End date in this format! */
            var endDate = "sep 14, 2022 15:00:00";

            /* ***** Do not change this code below. ***** */
            var deadline = new Date(endDate).getTime();

            var x = setInterval(function () {
                var now = new Date().getTime();
                var t = deadline - now;
                var days = Math.floor(t / (1000 * 60 * 60 * 24));
                var hours = Math.floor((t % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((t % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((t % (1000 * 60)) / 1000);
                document.getElementById("day").innerHTML = days;
                document.getElementById("hour").innerHTML = hours;
                document.getElementById("minute").innerHTML = minutes;
                document.getElementById("second").innerHTML = seconds;

                /* Output the End date. (Only for Demo) */
                document.getElementById("deadline").innerHTML = endDate;

                if (t < 0) {
                    clearInterval(x);
                    document.getElementById("demo").innerHTML = "COUNTDOWN FINISHED";
                    document.getElementById("day").innerHTML = "0";
                    document.getElementById("hour").innerHTML = "0";
                    document.getElementById("minute").innerHTML = "0";
                    document.getElementById("second").innerHTML = "0";
                }
            }, 1000);
    </script>
<!-- <section class="event-overveiw py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-12">
                    <div class="section-head">

                        <h1 class="text-left">Upcoming Events</h1>
                    </div>
                    <p class="text-bold">
                        Simulation Based Learning(PhET) For Teachers In Ogun State on  EduTAMS
                    </p>
                    <p>
                        This virtual workshop is meant to intimate Head of Schools and the School Portal Administrators with the new updates on
                        the OGSERA platform.
                    </p>
                    <div class="timer">
                        <div class="container">
                            <div class="row py-3">
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">Start</span><br>10:00PM</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="days" id="day"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Days</p>
                                </div>
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">Tus</span><br>26 Jul 22</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="hours" id="hour"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Hours</p>
                                </div>
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">End</span><br>01:00AM</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="minutes" id="minute"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Minutes</p>
                                </div>
                                <div class="col-md-3 col-3">
                                    <p><span style="color:gray;">End</span><br>01:00AM</p>
                                    <div id="clockdiv">
                                        <div class="section-head pt-2 pb-2">
                                            <h1 class="seconds" id="second"></h1>
                                        </div>
                                    </div>
                                    <p class="text-center">Seconds</p>
                                </div>
                                <div class="col-md-6">
                                    <p style="font-size: 14px;">
                                        You can join us live via our YouTube channel.
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <button class="btn ticket-btn">Free Tickets</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="img-fluid">
                        <img src="assets/img/Events/event.png" class="img-fluid" alt="">
                    </div>
                </div>

            </div>
        </div>
        </div>
 </section>

    <section class="event py-5">
        <div class="container">
            <div class="section-head">
                <h1 class="text-white">Past Events</h1>
            </div>
            <div class="row">
                <div class="col-md-5">
                    <div class="img-fluid">
                        <img src="assets/img/Events/event.png" class="img-fluid" alt="">
                    </div>
                </div>
                <div class="col-md-7">
                    <p class="mt-5">This virtual workshop is meant to intimate Head of Schools and the School Portal
                        Administrators with the new updates on the OGSERA platform. </p>
                    <p class="mt-2">This is a recurring workshop.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="newsletter-area mb-5">
        <div class="container">
            <div class="newsletter-div pt-5 pb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-md-1"></div>
                        <div class="col-md-6">
                            <div class="words">
                                <h3>
                                    Subscribe to Our Newsletter
                                </h3>
                                <span class="pt-1">
                                    Be the first to receive our update about new strides and events.
                                </span>
                                <div class="input-group mt-2">
                                    <input type="email" name="" id="" class="form-control">
                                    <div class="input-append">
                                        <button class="btn">Suscribe</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="news-img d-none d-md-block">
                                <img src="assets/img/Dashboard/Newletter.png" alt="" width="80%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
@endsection
