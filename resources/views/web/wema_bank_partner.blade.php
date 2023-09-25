@extends('web.Layout.web3')
@section('title')
    WEMA Bank Partner
@endsection
@section('content')
<section class="about-us pt-2 pb-2">
        <div class="section-head">
            <h1><span>OUR</span> PARTNER </h1>
        </div>
    </section>
    <div class="who-we-are pb-1">
        <section id="" class="d-flex align-items-center ">
                <div class="col-md-8 unique-value-containers-wema0 align-items-center pl-5 pt-2 partner-position">
                    <p class ="partner-padding" style="color:white; font-size:30px; font-weight:500;">
                        OUR PARTNERSHIP WITH WEMA <br> BANK ENHANCES SCHOOLS' <br> ACCESS TO TECHNOLOGY AND <br> FINANCIAL SERVICES</p>
                </div>
                <div class="col-md-4 d-none d-md-block">
                        <div class="partner-position-image">
                            <img src="{{ asset('webassets2/img/WEMADASHBORAD.png') }}" class="img-fluid "
                                width="80%" height="120px" alt="">
                        </div>
                </div>

        </section>

        <section class=" who-we-are partners-focus">
            <div class="partner-margin">
                <div class="col-md-12 unique-value-containers-wema1 align-items-center pl-5 pt-5">
                    <p class ="pt-2" style="font-weight:600;">Partnership Focus.</p>
                    <p class ="pt-2 pb-4">In a giant move to extend its market reach and make technology available
                        and affordable to schools in Nigeria, Crownbirth Ltd has announced its
                        official partnership with Wema Bank Plcon the EduTAMS as a trusted and
                        tested school management solution with integrated features to help schools
                        automate all their key processes, from Admission, Payments, Attendance,
                        Online Learning, Assessment, Result processing among others.
                    </p>

                </div>
                <div class="col-md-8 d-none d-md-block" >
                    <div class="partners-focus-image">
                        <img src="{{ asset('webassets2/img/WEMAPARTNERSHIPFOCUS.png') }}" class="img-fluid "
                            width="75%" alt="">
                    </div>
                </div>

            </div>



            <div class="col-md-12 unique-value-containers-wema2 align-items-center pl-5 pt-5">
                <p class ="pt-2 pb-4">
                    The partnership is also focusing on ensuring that schools can have easier access to the financial services of the Bank,
                    making fee collections and settlements into the designated bank accounts of the schools much easier. With this new combo
                    offer, school proprietors are now in much greater control of educational and financial information about their schools.
                    The partnership is also making school management solutions available to schools at a highly competitive subscription rate
                    of between #25,000 - #155,000 per term depending on the choice of subscription plans.

                </p>

            </div>
        </section>
        <section class=" who-we-are p-5">

        </section>

    </div>

@endsection
