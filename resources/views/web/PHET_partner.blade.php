@extends('web.Layout.web3')
@section('title')
    PHET Partners
@endsection
@section('content')
<section class="about-us pt-2 pb-2">
        <div class="section-head">
            <h1><span>OUR</span> PARTNER </h1>
        </div>
    </section>
    <div class="who-we-are pb-1">
        <section id="" class="d-flex align-items-center ">
            {{-- <div class="col-md-4 d-none d-md-block">
                <div class="partner-position-image-ttihub">
                    <img src="{{ asset('images/TTIHUB.png') }}" class="img-fluid "
                        width="65%" height="70px" alt="">
                </div>
            </div> --}}
                <div class="col-md-12 col-12 unique-value-containers-phet align-items-center pt-2">
                    <p class ="partner-padding-phet" style="color:white; font-size:30px; font-weight:500;">
                        We made it feasible for teachers and <br>students to enjoy the benefits of using<br> the Phet Simulations Lab through the<br> EduTAMS platform.
                    </p>
                    {{-- <div class="partner-position-image-phet float-right mb-3">
                        <img src="{{ asset('images/pHET.png') }}" class="img-fluid "
                            width="100%" alt="">
                    </div> --}}

                </div>
        </section>
        <section id="" class="d-flex align-items-center">

                <div class="col-md-12 col-12 unique-value-containers-phet-sim-lab align-items-center pt-5 pr-5 pl-1">
                    <p class ="partner-padding-phet text-center" style="color:rgb(0, 0, 0); font-size:30px; font-weight:500;">
                        Below are the Basic Subject of using PhET Simulations LAB on the EduTAMS Platform
                    </p>
                </div>
                <div class="col-md-12 col-12 partner-position-image-phet float-right mb-3">
                    <img src="{{ asset('webassets2/img/pHET.png') }}" class="img-fluid"
                        width="50%" alt="">
                </div>
        </section>

        <section id="" class="d-flex ">
            <div class="col-md-5 unique-value-containers-phet-sim-lab-two   pl-5">
                <div class=" mb-3 pl-5 pt-4">
                    <img src="{{ asset('webassets2/img/pHETeARTHsECIN.png') }}" class="img-fluid"
                        width="65%" alt="">
                </div>

            </div>
            <div class="col-md-7 unique-value-containers-phet-sim-lab-two align-items-center pt-5 pr-5 pl-1">
                <p style="font-weight:500">1. EARTH SCIENCES</p>
                <p class ="" style="color:rgb(0, 0, 0);  font-weight:100;">
                    You'll be able to view and have interactive practical classes with your learners in all of the subject
                    areas related to the solid Earth, its oceans, and the air that surrounds it using PhET simulation. The
                    geology, hydrologic, and atmospheric sciences are also covered.

                </p>

            </div>
        </section>

        <section id="" class="d-flex ">
            <div class="col-md-7 unique-value-containers-phet-sim-lab-three align-items-center pt-5 pl-5 pl-1">
                <p style="font-weight:500">2. GENERAL CHEMISTRY </p>
                <p class ="" style="color:rgb(0, 0, 0);  font-weight:100;">
                    You will be able to view and conduct interactive practical classes with your pupils in all
                    of the topic areas, such as States of Matter, Building an Atom Molarity, Balloons and Static
                    Electricity, Balancing Chemical Equations, and many others.

                </p>

            </div>
            <div class="col-md-5 unique-value-containers-phet-sim-lab-three pl-5">
                <div class=" mb-3 pl-5 pt-4">
                    <img src="{{ asset('webassets2/img/pHETGEMCHEMISTRY.png') }}" class="img-fluid"
                        width="65%" alt="">
                </div>

            </div>
        </section>
        <section id="" class="d-flex ">
            <div class="col-md-5 unique-value-containers-phet-sim-lab-two   pl-5">
                <div class=" mb-3 pl-5 pt-4">
                    <img src="{{ asset('webassets2/img/pHETMathematics.png') }}" class="img-fluid"
                        width="65%" alt="">
                </div>

            </div>
            <div class="col-md-7 unique-value-containers-phet-sim-lab-two align-items-center pt-5 pr-5 pl-1">
                <p style="font-weight:500">3.  MATHEMATICS</p>
                <p class ="" style="color:rgb(0, 0, 0);  font-weight:100;">
                    This is meant to help learners in classes simplify MATHEMATICS through an interactive practical class that may be viewed with the related topics.

                </p>

            </div>
        </section>
        <section id="" class="d-flex ">
            <div class="col-md-7 unique-value-containers-phet-sim-lab-three align-items-center pt-5 pl-5 pl-1">
                <p style="font-weight:500">4. PHYSICS </p>
                <p class ="" style="color:rgb(0, 0, 0);  font-weight:100;">
                    You'll be able to watch and engage learners for effective physics practical sessions with predictable learning outcomes.

                </p>

            </div>
            <div class="col-md-5 unique-value-containers-phet-sim-lab-three pl-5">
                <div class=" mb-3 pl-5 pt-4">
                    <img src="{{ asset('webassets2/img/pHETPhysics.png') }}" class="img-fluid"
                        width="65%" alt="">
                </div>
            </div>
        </section>
        <section id="" class="d-flex ">
            <div class="col-md-5 unique-value-containers-phet-sim-lab-two   pl-5">
                <div class=" mb-3 pl-5 pt-4">
                    <img src="{{ asset('webassets2/img/pHETBiology.png') }}" class="img-fluid"
                        width="65%" alt="">
                </div>

            </div>
            <div class="col-md-7 unique-value-containers-phet-sim-lab-two align-items-center pt-5 pr-5 pl-1">
                <p style="font-weight:500">5. BIOLOGY</p>
                <p class ="" style="color:rgb(0, 0, 0);  font-weight:100;">
                    You'll be able to create and view practical biology lessons that will help your students study more effectively.

                </p>

            </div>
        </section>



    </div>

@endsection
