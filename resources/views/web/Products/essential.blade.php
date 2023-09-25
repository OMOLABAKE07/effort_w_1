@extends('web.Layout.web3')

@section('content')
    <section class="products">
        <div class="products--header text-center">
            <h4 class="products--header--text">EduTAMS ESSENTIAL</h4>
        </div>
        <div class="products--content">
            <div class="card">
                <div class="card-body">
                    <div class="content-buttons text-center pb-lg-4 mx-lg-5">
                        <a href="/products/basic" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0">EduTAMS Basic </a>
                        <a href="/products/essential" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0 active">EduTAMS Essential</a>
                        <a href="/products/pro" class="btn btn-lg mr-lg-5 mr-2 mb-4 mb-lg-0">EduTAMS PRO</a>
                    </div>
                    <div class="contents--heading mx-lg-5 py-4 px-lg-4">
                        <h3 class="mb-4 mt-2 text-center text-md-left">
                            EduTAMS Essential
                        </h3>
                        <p>
                            EduTAMS Essential is a innovative solution that provides the Government a secured platform
                            for efficient management of basic schools across the state.
                        </p>
                        <p>
                            This, it achieves through unhindered access to real-time data analytics for <b>standardized
                            curriculum</b> and <b>increased access to digital resources</b> for <b>improved teaching and learning</b> across the State.
                        </p>
                        <p>
                            It ultimately affords the Government to have <b>Real-Time Access to Secured, Valid,</b> and
                            <b>Reliable Education Data</b> from all States <b>for Planning, Monitoring and Evaluation of Policy.</b>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="products--stakeholder px-2 px-md-0" style="padding-top: 10px !important; padding-bottom:20px !important">
            <div class="text-center">
                <h3 class="font-weight-bolder">MOEST</h3>
                <p>
                    Ministry of Education, Science and Technology is responsible for the
                    development of sustainable and accessible educational services in Ogun State.
                    We are a major contributor to the advancement of this pursuit and our proof
                    is the Ogun State Education Revitalization Agenda Initiative.
                </p>
                <div class="my-md-4">
                    <a href="https://ogsera.ogunstate.gov.ng" target="_blank" class="text-white btn btn-lg btn-success font-weight-bolder">Go to OGSERA <i class="ml-2 fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
        <div class="products--stakeholder container px-2 px-md-0">
            <div class="text-center mt-3 mb-md-5">
                <h4>Stakeholders</h4>
                <p>
                    We identified the diverse needs of the education stakeholders and designed
                    our solution to deliver on target value.
                </p>
            </div>
            <div>
                <div class="row">
                    <div class="col-md-4 mb-4 col-lg-4">
                        <div class="stakeholder--list list1">
                            <h3 class="text-center font-weight-bolder">MOE</h3>
                            <p style="margin: 20px 0 !important">
                                The Staff of the Ministry of Education are the expected Super
                                Administrators on this platform as in OGSERA. They keep track
                                of the activities of schools in every zone across the State
                                without limitation.
                            </p>
                        </div>
                        <div class="stakeholder--icon d-flex align-items-center pl-3">
                            <img class="img-fluid" width="65" src="{{ asset('webassets2/img/Product/MOE.png') }}">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 col-lg-4">
                        <div class="stakeholder--list list2">
                            <h3 class="text-center font-weight-bolder">ZEO</h3>
                            <p style="margin: 20px 0 !important">
                                The Zonal Education Officers act as representatives of the Ministry
                                in their assigned zones and ensure that school activities are in order.
                            </p>
                        </div>
                        <div class="stakeholder--icon text-center d-flex align-items-center pl-3">
                            <img class="img-fluid" width="70" src="{{ asset('webassets2/img/Product/ZEO.png') }}">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 col-lg-4">
                        <div class="stakeholder--list list1">
                            <h3 class="text-center font-weight-bolder">SPA</h3>
                            <p style="margin: 20px 0 !important">
                                School Portal Administrator is an additional role of a teacher in a school.
                                He/she is responsible for the profiling of teachers, students and parents
                                of that school into the EduTAMS Essential platform as evident in OGSERA.
                            </p>
                        </div>
                        <div class="stakeholder--icon text-center d-flex align-items-center pl-3">
                            <img class="img-fluid" width="70" src="{{ asset('webassets2/img/Product/SPA.png') }}">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 col-lg-4">
                        <div class="stakeholder--list list1">
                            <h3 class="text-center font-weight-bolder">TEACHER</h3>
                            <p style="margin: 20px 0 !important">
                                The teacher in a school can be  assigned to teach a subject or
                                multiple subjects and yet handles a class as the class teacher.
                            </p>
                        </div>
                        <div class="stakeholder--icon text-center d-flex align-items-center pl-3">
                            <img class="img-fluid" width="70" src="{{ asset('webassets2/img/Product/TEACHERS.png') }}">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 col-lg-4">
                        <div class="stakeholder--list list2">
                            <h3 class="text-center font-weight-bolder">STUDENT</h3>
                            <p style="margin: 20px 0 !important">
                                The students can access their results on the EduTAMS Essential
                                platform as evident in OGSERA. This can be done through any internet
                                enabled device.
                            </p>
                        </div>
                        <div class="stakeholder--icon text-center d-flex align-items-center pl-3">
                            <img class="img-fluid" width="65" src="{{ asset('webassets2/img/Product/STUDENTS.png') }}">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 col-lg-4">
                        <div class="stakeholder--list list1">
                            <h3 class="text-center font-weight-bolder">PARENT</h3>
                            <p style="margin: 20px 0 !important">
                                Parents can access the performance of their wards
                                via the platform effectively through any internet enabled device.
                            </p>
                        </div>
                        <div class="stakeholder--icon text-center d-flex align-items-center pl-3">
                            <img class="img-fluid" width="70" src="{{ asset('webassets2/img/Product/PARENTS.png') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="products--stakeholder--list px-2 px-md-0">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <img class="img-fluid" src="{{ asset('webassets2/img/Product/STUDENT.png') }}">
                    </div>
                    <div class="col-md-8">
                        <h3 class="mt-5 pt-md-5 text-center text-md-left font-weight-bolder">Unified Examination made Easy</h3>
                        <p class="mt-md-4">
                            Digitalization of all unified examinations in the State as effectively
                            deployed in the Basic Examination Certification Examination (BECE) and
                            the Common Entrance Examination.
                        </p>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="public my-3">
            <div class="container public-div my-4">
                <div class="row">
                    <div class="col-md-7">
                        <h1>
                            Enhancing Public Schools Administration with a re-imagined integrated technology platform. 
                        </h1>
                        <h5 class="text-white">
                            Adopted by ogun state government to power its over 2000 k12 schools across the state.  
                        </h5>
                        <a type="button" href="https://ogsera.ogunstate.gov.ng/" target="_blank" class="btn redirect-btn"> Visit <span class="material-symbols-outlined pl-2">arrow_outward</span></a>
                    </div>
                    <div class="col-md-5">
                        <img class="img-fluid d-none d-md-block d-lg-block" src="{{ asset('webassets2/img/Desktop.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>

        <div class="modules my-5">
            <div class="container">
                <h1>Key Modules and Functional </h1>
                <h6>A secured technology platform for reliable data collection and efficient management of public k12 schools</h6>
                <div class="row mt-4">
                    <div class="col-md-3 my-4 text-white">
                        <div class="container modulesbox p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/Enrollmenticon.png') }} " alt="">
                            <h3 class="pt-5">Enrollment</h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4 text-white">
                        <div class="container modulesbox1 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/UserManagericon.png') }} " alt="">
                            <h3 class="pt-5">Profile Manager</h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox2 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/CentralEMISicon.png') }} " alt="">
                            <h3 class="pt-5">Central EMIS </h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox1 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/SchoolManagementicon.png') }} " alt="">
                            <h3 class="pt-5">School Management </h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox1 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/ClassroomManagericon.png') }} " alt="">
                            <h3 class="pt-5">Classroom Manager</h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4 text-white">
                        <div class="container modulesbox p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/Learning.png') }} " alt="">
                            <h3 class="pt-5">Learning Management</h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox1 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/ResultProcessingicon .png') }} " alt="">
                            <h3 class="pt-5">Result Processing</h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox2 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/Enrollmenticon.png') }} " alt="">
                            <h3 class="pt-5">School Location </h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox2 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/Revenueicon.png') }} " alt="">
                            <h3 class="pt-5">Revenue Collection Management </h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4  text-white">
                        <div class="container modulesbox1 p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/UnifiedExaminationicon.png') }} " alt="">
                            <h3 class="pt-5">Unified Examination</h3>
                        </div>
                    </div>
                    <div class="col-md-3 my-4 text-white">
                        <div class="container modulesbox p-4">
                            <img class="img-fluid pt-3" src=" {{ asset('webassets2/img/DataCollection&Analysisicon.png') }} " alt="">
                            <h3 class="pt-5">Data Collection & Analysis</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
