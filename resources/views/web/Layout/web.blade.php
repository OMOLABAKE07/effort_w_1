<!DOCTYPE html>
<html lang="en" ng-app="homepage">

<head>
    <title>EDUTAMS - Integrated School Management System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="An integrated cloud based school management system that helps school administrators to gain better insight into the management of schools and give teachers, students and parents the platform to interact on teaching and learning activities.">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('webasset/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/animate.css') }}">


    <link rel="stylesheet" href="{{ asset('webasset/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{ asset('webasset/css/aos.css') }}">

    <link rel="stylesheet" href="{{ asset('webasset/css/ionicons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('webasset/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/jquery.timepicker.css') }}">



    <link rel="stylesheet" href="{{ asset('webasset/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/mycollection/font/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('webasset/css/style.css') }}">

    <!-- Include this in your blade layout -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

</head>

<body ng-controller="homepageCtrl">
    <!-- Messenger Chat plugin Code -->
    <div id="fb-root"></div>

    <!-- Your Chat plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
        var chatbox = document.getElementById('fb-customer-chat');
        chatbox.setAttribute("page_id", "102370405036973");
        chatbox.setAttribute("attribution", "biz_inbox");
        window.fbAsyncInit = function() {
            FB.init({
                xfbml: true,
                version: 'v11.0'
            });
        };

        (function(d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s);
            js.id = id;
            js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));
    </script>
    @include('sweet::alert')
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{route('web')}}"><img src="{{asset('images/tams@2x.png')}}" alt="logo" width="180" /></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#partners">Our Products</a></li>
                    <li class="nav-item"><a href="#pricing" class="nav-link">Partners</a></li>
                    <li class="nav-item"><a href="#testimonials" class="nav-link">Impact</a></li>
                    <li class="nav-item"><a href="#register-school" class="nav-link">Contact</a></li>
                    <li class="nav-item"><a href="#agent-registration" class="nav-link">Become An Agent</a></li>
                    <!-- <li class="nav-item cta">
                        <a href="contact.html" class="nav-link" data-toggle="modal" data-target="#modalRequest"><span>Register School</span></a>
                    </li> -->
                </ul>
            </div>
        </div>
    </nav>
    <!-- END nav -->

    @yield('content')

    {{-- <footer class="ftco-footer ftco-bg-dark ftco-section" style="background-image: url(webasset/images/bg_1.jpg);" data-stellar-background-ratio="0.5"> --}}
    <footer class="ftco-footer ftco-bg-dark ftco-section">
        <div class="container" id="footer-section">
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="ftco-footer-widget mb-4">
                        <img src="{{ asset('images/tams@2x.png') }}" class="img-fluid">
                        <p>Technology-Assisted Education Management System</p>
                    </div>
                    <ul class="ftco-footer-social list-unstyled float-md-left float-lft ">
                        <li class="ftco-animate"><a href="https://twitter.com/crownbirthltd" target="_blank"><span class="icon-twitter"></span></a></li>
                        <li class="ftco-animate"><a href="https://www.facebook.com/Crownbirth-Ltd-109427690668333" target="_blank"><span class="icon-facebook"></span></a></li>
                        <li class="ftco-animate"><a href="https://instagram.com/crownbirthltd" target="_blank"><span class="icon-instagram"></span></a></li>
                        <!-- <li class="ftco-animate"><a href="crownbirthltd@gmail.com"><span class="icon-google-plus"></span></a></li> -->
                    </ul>
                </div>
                <div class="col-md-4">
                    <div class="ftco-footer-widget mb-4 ml-md-5">
                        <h2 class="ftco-heading-2">Quick Links</h2>
                        <ul class="list-unstyled">
                            <li><a href="#home" class="py-2 d-block">Home</a></li>
                            <li><a href="#about" class="py-2 d-block">About</a></li>
                            <li><a href="#partners" class="py-2 d-block">Partners</a></li>
                            <li><a href="#our-agent" class="py-2 d-block">Agents</a></li>
                            <li><a href="#pricing" class="py-2 d-block">Pricing</a></li>
                            <li><a href="#testimonials" class="py-2 d-block">Testimonials</a></li>
                            <li><a href="#register-school" class="py-2 d-block">Register Your School</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Get in Touch</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><a href="#"><span class="icon icon-map-marker"></span><span class="text">10, Prince C.O Adenubi Street, Behind Fowobi Filling Station Igbomoku Quarters, Ijebu Ife, Ogun State</span></a></li>
                                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+234 (0) 701 112 3736 <br>+234 (0) 805 868 4616</span></a></li>
                                <li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@edutams.net</span></a></li>
                            </ul>
                        </div>
                        <form action="#" class="subscribe-form">
                            <div class="form-group d-flex">
                                <input type="text" class="form-control" placeholder="Enter email address">
                                <input type="submit" value="Subscribe" class="submit px-3">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">

                    <p>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        Copyright &copy;<script>
                            document.write(new Date().getFullYear());
                        </script> All rights reserved | Crownbirth Ltd
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </p>
                </div>
            </div>
        </div>
    </footer>



    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
        </svg></div>

    <!-- Basic Package Modal -->
    <div class="modal fade" id="basic" tabindex="-1" role="dialog" aria-labelledby="basicLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <center>
                        <table class="table table-responsive table-striped table-hover" style="font-size:15px !important;">
                            <tr>
                                <th>Modules/Features</th>
                                <th>Description</th>
                            </tr>
                            <tr>
                                <td>School Setup</td>
                                <td>Multi-tenancy to setup multiple school accounts.</td>
                            </tr>
                            <tr>
                                <td>User management</td>
                                <td>Manage accounts for administrators, teachers, parents and students.</td>
                            </tr>
                            <tr>
                                <td>Permission</td>
                                <td>Define roles and assign permissions to users.</td>
                            </tr>
                            <tr>
                                <td>Admission</td>
                                <td>Manage applications and view enrolment records across school divisions.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Cash) </td>
                                <td>Collect cash and process record of fees payments online.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Online) </td>
                                <td>Accept online fees payment and settle transactions to your bank account.</td>
                            </tr>
                            <tr>
                                <td>Class Management</td>
                                <td>Manage scheme of work, class attendance and assign class teachers and subject teachers.</td>
                            </tr>
                            <tr>
                                <td>Messaging</td>
                                <td>Internal messaging system for parents and teachers to exchange communication on students activities. </td>
                            </tr>
                        </table>
                    </center>
                </div>
            </div>
        </div>
    </div>

    <!-- Basic + Package Modal -->
    <div class="modal fade" id="basic+" tabindex="-1" role="dialog" aria-labelledby="basicLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <center>
                        <table class="table table-responsive table-striped table-hover" style="font-size:15px !important;">
                            <tr>
                                <th>Modules/Features</th>
                                <th>Description</th>
                            </tr>
                            <tr>
                                <td>School Setup</td>
                                <td>Multi-tenancy to setup multiple school accounts.</td>
                            </tr>
                            <tr>
                                <td>User management</td>
                                <td>Manage accounts for administrators, teachers, parents and students.</td>
                            </tr>
                            <tr>
                                <td>Permission</td>
                                <td>Define roles and assign permissions to users.</td>
                            </tr>
                            <tr>
                                <td>Admission</td>
                                <td>Manage applications and view enrolment records across school divisions.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Cash) </td>
                                <td>Collect cash and process record of fees payments online.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Online) </td>
                                <td>Accept online fees payment and settle transactions to your bank account.</td>
                            </tr>
                            <tr>
                                <td>Class Management</td>
                                <td>Manage scheme of work, class attendance and assign class teachers and subject teachers.</td>
                            </tr>
                            <tr>
                                <td>Assessment</td>
                                <td>Teachers can conduct multiple quizzes and assignments for students in different subject and record grades.</td>
                            </tr>
                            <tr>
                                <td>E-learning</td>
                                <td>Teachers can upload lesson notes and video recordings with platform for teachers and students to interact and share comments.</td>
                            </tr>
                            <tr>
                                <td>Result Processing</td>
                                <td>Process Result Sheet/Report Card and manage session promotions of students.</td>
                            </tr>
                            <tr>
                                <td>Messaging</td>
                                <td>Internal messaging system for parents and teachers to exchange communication on students activities.</td>
                            </tr>
                        </table>
                    </center>
                </div>
            </div>
        </div>
    </div>

    <!-- Basic++ Package Modal -->
    <div class="modal fade" id="basic+" tabindex="-1" role="dialog" aria-labelledby="basicLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <center>
                        <table class="table table-responsive table-striped table-hover" style="font-size:15px !important;">
                            <tr>
                                <th>Modules/Features</th>
                                <th>Description</th>
                            </tr>
                            <tr>
                                <td>School Setup</td>
                                <td>Multi-tenancy to setup multiple school accounts.</td>
                            </tr>
                            <tr>
                                <td>User management</td>
                                <td>Manage accounts for administrators, teachers, parents and students.</td>
                            </tr>
                            <tr>
                                <td>Permission</td>
                                <td>Define roles and assign permissions to users</td>
                            </tr>
                            <tr>
                                <td>Admission</td>
                                <td>Manage applications and view enrolment records across school divisions.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Cash) </td>
                                <td>Collect cash and process record of fees payments online.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Online) </td>
                                <td>Accept online fees payment and settle transactions to your bank account.</td>
                            </tr>
                            <tr>
                                <td>Class Management</td>
                                <td>Manage scheme of work, class attendance and assign class teachers and subject teachers.</td>
                            </tr>
                            <tr>
                                <td>Assessment</td>
                                <td>Teachers can conduct multiple quizzes and assignments for students in different subject and record grades.</td>
                            </tr>
                            <tr>
                                <td>E-learning</td>
                                <td>Teachers can upload lesson notes and video recordings with platform for teachers and students to interact and share comments.</td>
                            </tr>
                            <tr>
                                <td>Result Processing</td>
                                <td>Process Result Sheet/Report Card and manage session promotions of students.</td>
                            </tr>
                            <tr>
                                <td>Hostel</td>
                                <td>Manage payment and admission to hostels.</td>
                            </tr>
                            <tr>
                                <td>Transport</td>
                                <td>Manage payment and rights to School Bus, including maintenance and trip schedules.</td>
                            </tr>
                            <tr>
                                <td>Finance</td>
                                <td>Setup chart of account and manage income and expenditure.</td>
                            </tr>
                            <tr>
                                <td>Messaging</td>
                                <td>Internal messaging system for parents and teachers to exchange communication on students activities.</td>
                            </tr>
                        </table>
                    </center>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Package Modal -->
    <div class="modal fade" id="custom" tabindex="-1" role="dialog" aria-labelledby="basicLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <center>
                        <table class="table table-responsive table-striped table-hover" style="font-size:15px !important;">
                            <tr>
                                <th>Modules/Features</th>
                                <th>Description</th>
                            </tr>
                            <tr>
                                <td>School Setup</td>
                                <td>Multi-tenancy to setup multiple school accounts.</td>
                            </tr>
                            <tr>
                                <td>User management</td>
                                <td>Manage accounts for administrators, teachers, parents and students.</td>
                            </tr>
                            <tr>
                                <td>Permission</td>
                                <td>Define roles and assign permissions to users</td>
                            </tr>
                            <tr>
                                <td>Admission</td>
                                <td>Manage applications and view enrolment records across school divisions.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Cash) </td>
                                <td>Collect cash and process record of fees payments online.</td>
                            </tr>
                            <tr>
                                <td>Fees Payment (Online) </td>
                                <td>Accept online fees payment and settle transactions to your bank account.</td>
                            </tr>
                            <tr>
                                <td>Class Management</td>
                                <td>Manage scheme of work, class attendance and assign class teachers and subject teachers.</td>
                            </tr>
                            <tr>
                                <td>Assessment</td>
                                <td>Teachers can conduct multiple quizzes and assignments for students in different subject and record grades.</td>
                            </tr>
                            <tr>
                                <td>E-learning</td>
                                <td>Teachers can upload lesson notes and video recordings with platform for teachers and students to interact and share comments.</td>
                            </tr>
                            <tr>
                                <td>Result Processing</td>
                                <td>Process Result Sheet/Report Card and manage session promotions of students.</td>
                            </tr>
                            <tr>
                                <td>Hostel</td>
                                <td>Manage payment and admission to hostels.</td>
                            </tr>
                            <tr>
                                <td>Transport</td>
                                <td>Manage payment and rights to School Bus, including maintenance and trip schedules.</td>
                            </tr>
                            <tr>
                                <td>Finance</td>
                                <td>Setup chart of account and manage income and expenditure.</td>
                            </tr>
                            <tr>
                                <td>Messaging</td>
                                <td>Internal messaging system for parents and teachers to exchange communication on students activities.</td>
                            </tr>
                            <tr>
                                <td>Module Customizations</td>
                                <td>Provision for school specific module extensions and customisation of existing or new features.</td>
                            </tr>
                            <tr>
                                <td>Dedicated Customer Support</td>
                                <td>Provision of dedicated account officer to provide remote support</td>
                            </tr>
                            <tr>
                                <td>Integration to Existing School Website</td>
                                <td>Accessing the cloud account through the existing school website address.</td>
                            </tr>
                        </table>
                    </center>
                </div>
            </div>
        </div>
    </div>



    <script src="{{ asset('webasset/js/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
    <script src="{{ asset('webasset/js/jquery-migrate-3.0.1.min.js') }} "></script>
    <script src="{{ asset('webasset/js/popper.min.js') }} "></script>
    <script src="{{ asset('webasset/js/bootstrap.min.js') }} "></script>
    <script src="{{ asset('webasset/js/jquery.easing.1.3.js') }} "></script>
    <script src="{{ asset('webasset/js/jquery.waypoints.min.js') }} "></script>
    <script src="{{ asset('webasset/js/jquery.stellar.min.js') }} "></script>
    <script src="{{ asset('webasset/js/owl.carousel.min.js') }} "></script>
    <script src="{{ asset('webasset/js/jquery.magnific-popup.min.js') }} "></script>
    <script src="{{ asset('webasset/js/aos.js') }} "></script>
    <script src="{{ asset('webasset/js/jquery.animateNumber.min.js') }} "></script>

    <script src="{{ asset('webasset/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('webasset/js/main.js') }} "></script>
    <script src="https://use.fontawesome.com/35002fcfba.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/angular.js/1.8.0/angular.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.60/inputmask/jquery.inputmask.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script> -->

    <script type="text/javascript">
        ///////script to automatically get local government of a selected state
        var homepage = angular.module('homepage', []);

        homepage.controller('homepageCtrl', function($scope, $http) {
            $scope.lgas = {};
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
                var state = angular.element('#state').val();
                var lga_id = angular.element('#lga_id').val();

                var data = [tenant_name, tenant_short_name, address, admin_fname, admin_lname, admin_phone, state, lga_id, admin_email];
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
    </script>

</body>

</html>