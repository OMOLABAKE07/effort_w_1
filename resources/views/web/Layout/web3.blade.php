<!DOCTYPE html>
<html lang="en" ng-app="homepage">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDUTAMS - Integrated School Management System | @yield('title')</title>

    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" />
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@latest/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="{{ asset('webassets2/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
    <script src="cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.counterup/1.0/jquery.counterup.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // AOS.init();
    </script>
    <link rel="stylesheet" href="{{ asset('webassets2/css/style.css') }}">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
</head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-T5RBGQRQ6W"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-T5RBGQRQ6W');
</script>

<body ng-controller="homepageCtrl">
    @include('sweet::alert')
    <header>
        <nav class="navbar navbar-expand-sm navbar-light navbar-fixed-top">
            <!-- Brand -->
            <a href="/" class="navbar-brand"><img class="pl-md-5 img-fluid navbar-logo" src="{{ asset('images/tams@2x.png') }}" alt=""></a>

            <!-- Toggler/collapsibe Button -->
            <button class=" navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links -->
            <div class="collapse navbar-collapse in " id="collapsibleNavbar">
                <ul class="navbar-nav ">
                    <li class="nav-item mt-lg-2 dropdown">
                        <a class="nav-link" href="/about-us" data-bs-toggle="dropdown"> About Us </a>
                        <div class="dropdown-menu">
                            <div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="/about-us">
                                            <p>
                                                Vision & Mission
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/our-story">
                                            <p>
                                                Our Story
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/our-events">
                                            <p>
                                                Events
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/career">
                                            <p>
                                                Career
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/our-team">
                                            <p>
                                                Our Team
                                            </p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item mt-lg-2 dropdown">
                        <a class="nav-link" href="" data-bs-toggle="dropdown"> Our
                            Products </a>
                        <div class="dropdown-menu">
                            <div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="/products/basic">
                                            <p>
                                                EduTAMS Basic
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/products/pro">
                                            <p>
                                                EduTAMS Pro
                                            </p>
                                        </a>
                                    </div>
                                    <div class="col-md-8">
                                        <a href="/products/essential">
                                            <p>
                                                EduTAMS Essential
                                            </p>
                                        </a>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item mt-lg-2 dropdown">
                        <a class="nav-link" href="" data-bs-toggle="dropdown"> Partners </a>
                        <div class="dropdown-menu">
                            <div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <a href="/partners/ttihub">
                                            <p>
                                                TASUED TTI-Hub
                                            </p>
                                        </a>
                                    </div>

                                    <div class="col-md-5">
                                        <a href="/partners/wema">
                                            <p>
                                                Wema Bank
                                            </p>
                                        </a>
                                    </div>

                                    <div class="col-md-8">
                                        <a href="/partners/phet">
                                            <p>
                                                phET Simulations
                                            </p>
                                        </a>
                                    </div>

                                    <div class="col-md-4">
                                        <a href="/agentaccount">
                                            <p>
                                                Agent
                                            </p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item mt-lg-2 dropdown">
                        <a class="nav-link" href="" data-bs-toggle="dropdown"> Our
                            Impact </a>
                        <div class="dropdown-menu">
                            <div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <a href="/ogsera">
                                            <p>
                                                Powering OGSERA
                                            </p>
                                        </a>
                                    </div>

                                    <div class="col-md-4">
                                        <a href="/developer-community">
                                            <p>
                                                Community
                                            </p>
                                        </a>
                                    </div>



                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item mt-lg-2">
                        <a class="nav-link pr-4" href="/contact-us">Contact</a>
                    </li>
                    <li class="nav-item mt-1">
                        <a href="/get-onboard" class="nav-link nav-btn">Get-Onboard</a>
                    </li>

                </ul>
            </div>
        </nav>
    </header>

    @yield('content')
    <section class="map-area">
        <div class="map-generator">
            <iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" id="gmap_canvas" src="https://maps.google.com/maps?width=520&amp;height=400&amp;hl=en&amp;q=crownbirth%20limited%20+(EduTAMS)&amp;t=&amp;z=12&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
            <a href='https://add-map.com/'>google widgets</a>
            <script type='text/javascript' src='https://embedmaps.com/google-maps-authorization/script.js?id=61cf7a333bbe53b930060b5e6a37eab6936ef139'>
            </script>
        </div>
    </section>
    <section class="newsletter-area mb-md-5">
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
                                <img src="{{ asset('webassets2/img/Dashboard/Newletter.png') }}" alt="" width="80%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="footer-area py-5">
        <div class="container">
            <div class="row py-4">
                <div class="col-md-3">
                    <div>
                        <img class="logo" src="{{ asset('webassets2/img/tams_logo.png') }}" alt="">
                    </div>

                    <div class="first-content">
                        <p>
                            An education technology solution provider with
                            extensive knowledge in the design, development and deployment of scalable and
                            integrated
                            Education
                            Management Information System (EMIS).
                        </p>
                        <h5 class="d-none d-md-block">
                            Follow Us
                        </h5>
                        <div class="social-medias d-none d-md-block">
                            <ul>
                                <li>
                                    <a target="_blank" href=" https://twitter.com/edu_tams"><i class='bx bxl-twitter bx-border-circle twitter'></i></a>
                                </li>
                                <!-- <li>
                                    <i class='bx bxl-instagram bx-border-circle instagram'></i>
                                </li> -->
                                <li>
                                    <a target="_blank" href="https://www.facebook.com/edutams"><i class='bx bxl-facebook bx-border-circle facebook'></i></a>
                                </li>
                                <li>
                                    <a target="_blank" href=" https://www.linkedin.com/company/edutams/"> <i class='bx bxl-linkedin bx-border-circle linkedin'></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="quick-links">
                        <div>
                            <ul class="quick-links-list" style="padding:0px;">
                                <h5>Quick Links</h5>
                                <li>
                                    <a class="nav-link" style="color: white !important;" href="">Home
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link" style="color: white !important;" href="/about-us">About
                                    </a>
                                </li>

                                <li>
                                    <a class="nav-link" style="color: white !important;" href="/agentaccount">Register as Agent</a>
                                </li>
                                <li>
                                    <a class="nav-link" style="color: white !important;" href="/our-events">Check Our
                                        Events</a>
                                </li>
                                <li>
                                    <a class="nav-link" style="color: white !important;" href="/career">Join
                                        Our Team</a>
                                </li>
                                <li>
                                    <a class="nav-link" style="color: white !important;" href="/contact-us">Contact
                                        us</a>

                                </li>
                                <li>
                                    <a class="nav-link" style="color: white !important;" target="_blank" href="{{ asset('docs/Private_policy.pdf') }}">Data Privacy & Policy</a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="quick-links">
                        <div>
                            <ul class="sales" style="padding:0px;">
                                <h5>Get in Touch</h5>

                                <div>

                                    <li><i class='bx bxl-gmail
                    bx-border-circle mail mr-2'></i>
                                        <a href="mailto:enquiry@edutams.net" style="font-size: 19px; color: white !important; text-decoration:none;">enquiry@edutams.net</a>
                                    </li>
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-7">
                    <div class="quick-links">
                        <div>
                            <ul class="sales" style="padding: 0px;">
                                <li>
                                    <h5 style="display:inline;" class=" mb-0">Location:</h5>
                                    <p style="display:inline; font-size: 15px; ">(Headquarters)</p>
                                </li>
                                <div class="address">

                                    <li>
                                        <p class="mb-1">
                                            10, Prince C.O Adenubi Street, Behind Fowobi Filling Station
                                            Igbomoku
                                            Quarters, Ijebu Ife,
                                            Ogun State.
                                        </p>

                                    </li>
                                    <li>
                                        <p class="pt-md-2 pt-0">
                                            Phone: +234 (0) 903 985 5429

                                        </p>

                                    </li>

                                    <h5 class="mb-0" style="display:inline;">Location:</h5>
                                    <p style="display:inline; font-size: 15px;">(Abeokuta Branch)</p>

                                    <div class="address">

                                        <li>
                                            <p class="mb-1">

                                                DOTS ICT opposite centenary Hall, Ake Palace, Abeokuta.
                                            </p>

                                        </li>
                                        <li>
                                            <p class="pt-md-2 pt-0">
                                                Phone: +234 (0) 701 112 3736

                                            </p>

                                        </li>



                                    </div>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <h5 class="d-block d-md-none">
                        Follow Us
                    </h5>
                    <div class="social-medias d-block d-md-none">
                        <ul>
                            <li class="mb-3">
                                <a href=" https://twitter.com/edu_tams" target="_blank"> <i class='bx bxl-twitter bx-border-circle twitter'></i></a>
                            </li>
                            <!-- <li>
                                <i class='bx bxl-instagram bx-border-circle instagram'></i>
                            </li> -->
                            <li>
                                <a href=" https://www.facebook.com/edutams" target="_blank"> <i class='bx bxl-facebook bx-border-circle facebook'></i></a>
                            </li>
                            <li>
                                <a href=" https://www.linkedin.com/company/edutams/" target="_blank"> <i class='bx bxl-linkedin bx-border-circle linkedin'></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row pt-4 copyright d-block d-md-block">
                <div class="col-12">
                    <div>
                        <p class="text-white text-center" style="color: white;">
                            Copyright © <span id="myYear"></span> All rights reserved | EduTAMS
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.min.js" integrity="sha384-VHvPCCyXqtD5DqJeNxl2dtTyhF78xXNXdkwX1CZeRusQfRKp+tA7hAShOK/B/fQ2" crossorigin="anonymous">
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/angular.js/1.8.0/angular.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.60/inputmask/jquery.inputmask.js"></script>
        <script src="assets/js/index.js"></script>
        <script type="text/javascript">
            ///////script to automatically get local government of a selected state
            var homepage = angular.module('homepage', []);

            homepage.controller('homepageCtrl', function($scope, $http) {
                $scope.lgas = {};
                $scope.states = {};
                search_result = false;
                $scope.rec = [];
                $scope.spinner = false;
                $scope.getLga = function(lg) {
                    $http.get('/lgas/state/' + lg).then(function(response) {
                        $scope.lgas = response.data;
                        $scope.lgas = $scope.lgas.filter(el => el.id != 27)
                    }).catch(function(error) {
                        // console.log(error);
                    })
                }
                $scope.getLg = function(lg) {
                    $http.get('/lgas/state/' + lg).then(function(response) {
                        $scope.lgas = response.data;
                    }).catch(function(error) {
                        // console.log(error);
                    })
                }

                $scope.searchSchool = function(nm) {
                    $http.post('/tenant/search', {
                            seed: nm
                        })
                        .then(function(response) {
                            if (response.data.status) {
                                $scope.search_result = response.data;
                            } else {
                                swal({
                                    text: "No Record found",
                                    title: "Error",
                                    icon: "error"
                                });
                            }

                            //jQuery('#result').show('');
                        }).catch(function(error) {
                            // console.log(error);
                        })
                }

                $scope.registerSchool = function() {
                    $scope.spinner = true;
                    var tenant_name = angular.element('#tenant_name').val();
                    var tenant_short_name = angular.element('#tenant_short_name').val().replace(/[&\/\\#, +()$~%.'"`@:*?<>{}^]/g, '').toLowerCase();
                    var address = angular.element('#address').val();
                    var admin_fname = angular.element('#admin_fname').val();
                    var admin_lname = angular.element('#admin_lname').val();
                    var admin_email = angular.element('#admin_email').val();
                    var admin_phone = angular.element('#admin_phone').val();
                    var social_link = angular.element('#social_link').val();
                    var state = angular.element('#state').val();
                    var lga_id = angular.element('#lga_id').val();

                    var data = [tenant_name, tenant_short_name, address, admin_fname, admin_lname, admin_phone, social_link, state, lga_id, admin_email];
                    var record = false;
                    data.forEach(element => {
                        if (element == '') {
                            record = true;
                        }
                    })
                    if (record) {
                        swal({
                            text: "Please fill all fields",
                            title: "Error",
                            icon: "error"
                        });
                        $scope.spinner = false;
                        return false;
                    }
                    $http.post('/tenant/store', {
                            tenant_name,
                            tenant_short_name,
                            address,
                            admin_fname,
                            admin_lname,
                            admin_phone,
                            social_link,
                            state,
                            lga_id,
                            admin_email
                        })
                        .then(function(response) {

                            swal({
                                text: "School account created successfully. A welcome email has been sent to you",
                                title: "Success",
                                icon: "success"
                            });
                            document.querySelector('#registerForm').reset();
                            $scope.spinner = false;
                        }).catch(function(error) {
                            var arr = [];
                            var error = Object.values(error.data.errors);
                            error.forEach(er => {
                                arr.push(`${er[0]}.\n`)
                            });
                            swal({
                                text: [...arr].join(''),
                                title: "Error",
                                icon: "error"
                            });
                            $scope.spinner = false;
                        })
                }

                $scope.registerAgent = function() {
                    $scope.spinner = true;
                    var org_name = angular.element('#org_name').val();
                    var org_title = angular.element('#org_title').val();
                    var name = angular.element('#fullname').val();
                    var email = angular.element('#email').val();
                    var phone = angular.element('#phone').val();
                    var address = angular.element('#agentaddress').val();
                    var sta = angular.element('#sta').val();
                    var lga = angular.element('#lga').val();
                    var consideration = angular.element('#consideration').val();
                    var data = [org_name, org_title, name, email, phone, address, sta, lga, consideration];
                    var record = false;
                    data.forEach(element => {
                        if (element == '') {
                            record = true;
                        }
                    })
                    if (record) {
                        swal({
                            text: "Please fill all fields",
                            title: "Error",
                            icon: "error"
                        });
                        $scope.spinner = false;
                        return false;
                    }

                    $http.post('/tenant/agent_request', {
                            org_name,
                            org_title,
                            name,
                            email,
                            phone,
                            address,
                            sta,
                            lga,
                            consideration
                        })
                        .then(function(response) {
                            swal({
                                text: "Your agent account has been created but requires activation after necessary administrative processing. Kindly check your email for further details.",
                                title: "Success",
                                icon: "success"
                            });
                            document.querySelector('#registerAgent').reset();
                            $scope.spinner = false;
                        }).catch(function(error) {
                            var arr = [];
                            var error = Object.values(error.data.errors);
                            error.forEach(er => {
                                arr.push(`${er[0]}.\n`)
                            });
                            swal({
                                text: [...arr].join(''),
                                title: "Error",
                                icon: "error"
                            });
                            $scope.spinner = false;
                        })
                }

                $scope.sendMessage = function() {
                    $scope.spinner = true;
                    var fullname = angular.element('#fullname').val();
                    var email = angular.element('#email').val();
                    var school_name = angular.element('#school_name').val();
                    var phone = angular.element('#phone').val();
                    var subject = angular.element('#subject').val();
                    var message = angular.element('#message').val();

                    var data = [fullname, email, school_name, phone, message, subject];
                    var record = false;
                    data.forEach(element => {
                        if (element == '') {
                            record = true;
                        }
                    })
                    if (record) {
                        swal({
                            text: "Please fill all fields",
                            title: "Error",
                            icon: "error"
                        });
                        $scope.spinner = false;
                        return false;
                    }
                    $http.post('/contact-us/send-message', {
                            fullname,
                            email,
                            school_name,
                            phone,
                            message,
                            subject
                        })
                        .then(function(response) {
                            swal({
                                text: "Your message has been successfully sent",
                                title: "Success",
                                icon: "success"
                            });
                            document.querySelector('#messageForm').reset();
                            $scope.spinner = false;
                        }).catch(function(error) {
                            var arr = [];
                            var error = Object.values(error.data.errors);
                            error.forEach(er => {
                                arr.push(`${er[0]}.\n`)
                            });
                            swal({
                                text: [...arr].join(''),
                                title: "Error",
                                icon: "error"
                            });
                            $scope.spinner = false;
                        })
                }

            });

            //######################School logo slider
            $(document).ready(function() {
                $('.customer-logos').slick({
                    slidesToShow: 6,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 1500,
                    arrows: false,
                    dots: false,
                    pauseOnHover: false,
                    responsive: [{
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 520,
                        settings: {
                            slidesToShow: 2
                        }
                    }]
                });

                $("#phone").inputmask({
                    "mask": "(+999)-999-9999-999"
                });
                $("#admin_phone").inputmask({
                    "mask": "(+999)-999-9999-999"
                });
            });
            $('.counter').counterUp({
                delay: 10,
                time: 2000
            });
            $('.counter').addClass('animated fadeInDownBig');
            $('h3').addClass('animated fadeIn');

            $(document).ready(function() {
                $('.partner-logo-slider').slick({
                    slidesToShow: 5,
                    autoplay: true,
                    autoplaySpeed: 0,
                    speed: 5000,
                    cssEase: 'linear',
                    infinite: true,
                    focusOnSelect: false,
                    dots: false,
                    prevArrow: false,
                    nextArrow: false,
                    responsive: [{
                        breakpoint: 768,
                        settings: {
                            arrows: false,
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 480,
                        settings: {
                            arrows: false,
                            slidesToShow: 1
                        }
                    }]
                });
            });

            $(document).ready(function() {
                $('.partner-logo-sliders').slick({
                    slidesToShow: 5,
                    autoplay: true,
                    autoplaySpeed: 0,
                    speed: 5000,
                    cssEase: 'linear',
                    infinite: true,
                    focusOnSelect: false,
                    dots: false,
                    prevArrow: false,
                    nextArrow: false,
                    responsive: [{
                        breakpoint: 768,
                        settings: {
                            arrows: false,
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 480,
                        settings: {
                            arrows: false,
                            slidesToShow: 1
                        }
                    }]
                });
            });

            document.addEventListener("DOMContentLoaded", function() {
                // make it as accordion for smaller screens
                if (window.innerWidth > 992) {

                    document.querySelectorAll('.navbar .nav-item').forEach(function(everyitem) {

                        everyitem.addEventListener('mouseover', function(e) {

                            let el_link = this.querySelector('a[data-bs-toggle]');

                            if (el_link != null) {
                                let nextEl = el_link.nextElementSibling;
                                el_link.classList.add('show');
                                nextEl.classList.add('show');
                            }

                        });
                        everyitem.addEventListener('mouseleave', function(e) {
                            let el_link = this.querySelector('a[data-bs-toggle]');

                            if (el_link != null) {
                                let nextEl = el_link.nextElementSibling;
                                el_link.classList.remove('show');
                                nextEl.classList.remove('show');
                            }


                        })
                    });

                }
                // end if innerWidth
            });

            function getYear() {
                const d = new Date();
                let year = d.getFullYear();
                document.getElementById('myYear').innerHTML = year
            }

            getYear()
        </script>
</body>

</html>