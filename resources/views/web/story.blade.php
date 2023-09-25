@extends('web.Layout.web3')
@section('title')
    Our Story
@endsection
@section('content')
<section class="about-us py-2">
    <div class="section-head">
            <h1 style="margin: 0px;"><span>Our</span> Story </h1>
        </div>
</section>

    <div style="background: #E3EBD5;">
    <section class="who-we-are-area py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="section-head">
                        <h1 class="text-left">Journey<span> So Far </span></h1>
                    </div>
                    <p class="pt-4 pb-4">
                    An EdTech start-up that is based in Ogun State, Nigeria, develops and researches educational management information system to assist education service providers to run their schools most efficiently and effectively.
                    </p>
                    <section class="faq py-5 order-3">
                        <div class="container">
                            <div class="faq-list">
                                <ul>
                                    <li>
                                        <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" class="collapse"
                                            data-bs-target="#faq-list-1"> 2006<i class="bx bx-chevron-down icon-show"></i><i
                                                class="bx bx-chevron-up icon-close"></i></a>
                                        <div id="faq-list-1" class="collapse show" data-bs-parent=".faq-list">
                                            <p>
                                                Ideation, founded and registered,
                                            </p>
                                        </div>
                                    </li>
                
                                    <li>
                                        <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                            data-bs-target="#faq-list-2" class="collapsed"> 2013<i
                                                class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                                        <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                                            <p>
                                                First deployment in  Tai Solarin University of Education, 
                                            </p>
                                        </div>
                                    </li>
                
                                    <li>
                                        <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                            data-bs-target="#faq-list-3" class="collapsed"> 2015 - 2019<i class="bx bx-chevron-down icon-show"></i><i
                                                class="bx bx-chevron-up icon-close"></i></a>
                                        <div id="faq-list-3" class="collapse" data-bs-parent=".faq-list">
                                            <p>
                                                Deployed to five (5) tertiary education institutions in Ogun State,
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                            data-bs-target="#faq-list-4" class="collapsed"> 2020
                                            School Portal? <i class="bx bx-chevron-down icon-show"></i><i
                                                class="bx bx-chevron-up icon-close"></i></a>
                                        <div id="faq-list-4" class="collapse" data-bs-parent=".faq-list">
                                            <p>
                                                Rebranding TAMS to EduTAMS(...edtech reimagined), Scaling up for Basic Schools. With over 500 Basic School
                                            </p>
                                        </div>
                                    </li>
                
                                    <li>
                                        <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                            data-bs-target="#faq-list-5" class="collapsed"> 2021
                                            <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                                        <div id="faq-list-5" class="collapse" data-bs-parent=".faq-list">
                                            <p>
                                                Partnering with the Ogun State Ministry of Education, we provide school management solutions to over 10,000 schools.
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>
                </div>
                
                <div class="col-md-1"></div>
                <div class="col-md-5">
                    <div class="img-fluids">
                        <img src="{{asset('webassets2/img/about-us/history.png') }}" class="img-fluid img1" alt="">
                    </div>
                    <div class="img-fluids">
                        <img src="{{asset('webassets2/img/isthmage.png') }}" class="img-fluid img2" alt="">
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="who-we-are-area" style="background: white;">
        <div class="container pt-5">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <div class="img-fluids">
                        <img src="{{asset('webassets2/img/about-us/Who we are (1).png') }}" class="img-fluid img3" alt="">
                        <img src="{{asset('webassets2/img/secoundimage.png') }}" class="img-fluid img4" alt="">
                    </div>
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-6">
                    <div class="section-head">
                        <h1 class="text-left">Who<span> We Are?</span></h1>
                    </div>
                    <p>
                        A fast-growing software development company with dedicated team of highly professional and motivated solution architects
                        that share the passion and commitment to use our skills to assist education service providers to run their schools in
                        the most efficient and effective way using our scalable and secured EduTAMS as a School Management System.
                    </p>

                </div>
            </div>
        </div>
    </section>
 </div>
@endsection
