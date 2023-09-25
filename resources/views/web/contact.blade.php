@extends('web.Layout.web3')
@section('title')
    Contact us
@endsection
@section('content')
    <section class="about-us py-2">
        <div class="section-head">
            <h1><span>CONTACT</span> US </h1>
        </div>
    </section>
    <section class="contact-us-area py-5">
        <section class="our-products mt-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-12 mt-5">
                        <div class="section-head mt-5">
                            <h1 class="text-left">How can we help? </h1>
                        </div>
                        <p class="innovative-p">
                            Do you have a question or are you interested in working with us?
                        </p>
                        <p class="innovative-p">
                           We have a quick response time to all inquiries
                        </p>

                        <a class="btn btn-read-more mt-5" href="https://helpdesk.edutams.net" target="_blank">
                            Helpdesk
                        </a>
                    </div>
                    <div class="col-md-2"></div>
                    <div class="col-md-6">
                        <div class="contact-us-message">
                            <div class="card mt-md-5 mb-5 pt-4">
                                <div class="card-body pt-0 mt-3">
                                    <div class="container">
                                        <form action="" method="post" id="messageForm" class="ftco-animate">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <input type="text" class="form-control" 
                                                        name="fullname" id="fullname"
                                                        placeholder="Full Name"
                                                        value="{{ old('fullname') }}" required
                                                    >
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <input type="email" class="form-control" name="email" id="email"
                                                    value="{{ old('email') }}" required placeholder="Email">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <input type="text" class="form-control" name="school_name" id="school_name"
                                                    value="{{ old('school_name') }}" required placeholder="Your School Name">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <input type="tel" class="form-control" name="phone" id="phone"
                                                        value="{{ old('phone') }}" required   placeholder="Your Phone Number">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <input type="text" class="form-control" name="subject" id="subject"
                                                        value="{{ old('subject') }}" required   placeholder="Enter Message Subject">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <textarea cols="30" rows="20" class="form-control"
                                                        placeholder="Kindly write your questions, concern or enquiry here."
                                                        name="message" id="message"
                                                        value="{{ old('message') }}" required
                                                        style="height: 100px;"></textarea>
                                                </div>
                                                {{-- <div class="col-md-12 check mb-2">
                                                    <input type="checkbox" name="" id="check" />
                                                    <p style="display: inline-block; font-size:14px;">
                                                        I accept to the terms and conditions
                                                    </p>
                                                </div> --}}
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <strong class="text-white">ReCaptcha:</strong>
                                                        <div class="g-recaptcha" data-sitekey="{{ config('recaptcha.public_key') }}"></div>
                                                        @if ($errors->has('g-recaptcha-response'))
                                                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                                        @endif
                                                    </div>  
                                                </div>
                                                <div class="col-md-12">
                                                    <button class="register-btn send-btn" ng-if="!spinner" ng-click="sendMessage()">
                                                        Send
                                                    </button>
                                                    <div class="form-group">
                                                        <button type="button" class="register-btn test" disabled ng-if="spinner">
                                                            <span class="fa fa-spinner fa-spin text-white"></span>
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
                </div>
            </div>
        </section>
    </section>
    <section class="faq py-5">
        
        <div class="container">
            <section class="faq py-5">
                <div class="section-head">
                    <h1>FAQ</h1>
                    <p class="text-center">Below, you'll get answers to the questions we get asked the most about our products.</p>
                </div>
                <div class="container">
                    <div class="faq-list">
                        <ul>
                            <li>
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" class="collapse"
                                    data-bs-target="#faq-list-1">What is EduTAMS ? <i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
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
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-2" class="collapsed">How Secure is EduTAMS School Portal? <i
                                        class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                                    <p>
                                        The platform is secured and encrypted through: SSL (Secure Socket Layer).
                                    </p>
                                </div>
                            </li>
        
                            <li>
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-3" class="collapsed">How do I sign up to use EduTAMS School
                                    Portal?<i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-3" class="collapse" data-bs-parent=".faq-list">
                                    <p>
                                        Go to https://EduTAMS.net/sign-up and register your school to get started.
                                    </p>
                                </div>
                            </li>
        
                            <li>
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-4" class="collapsed">How Secured are my School Data on EduTAMS
                                    School Portal? <i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-4" class="collapse" data-bs-parent=".faq-list">
                                    <p>
                                        Your data on the EduTAMS School Portal is safe, secured and also protected by our data
                                        protection policy. Everything
                                        about your school are stored and stays on your school cloud account on EduTAMS server
                                    </p>
                                </div>
                            </li>
        
                            <li>
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-5" class="collapsed">What if there is a system crash in our School,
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
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-6" class="collapsed">Does Parents, Staff and Student requires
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
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-7" class="collapsed">How does EduTAMS Pricing work?
                                    <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-7" class="collapse" data-bs-parent=".faq-list">
                                    <p>
                                        Subscription is termly on the EduTAMS School Portal
        
                                    </p>
                                </div>
                            </li>
        
                            <li>
                                <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse"
                                    data-bs-target="#faq-list-8" class="collapsed">Can Parent make payments
                                    via EduTAMS Portal?
        
                                    <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-8" class="collapse" data-bs-parent=".faq-list">
                                    <p>
                                        Yes, Parents can conveniently make payment and get instant receipt via EduTAMS Portal,
                                        using their mobile devices
                                        and the payment will reflect in the school account.
        
                                    </p>
                                </div>
                            </li>
        
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </section>
@endsection
