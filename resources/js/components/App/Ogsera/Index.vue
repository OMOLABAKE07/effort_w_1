<template>
    <div>
        <!-- Header Section Start -->
        <header id="home" class="hero-area">
            <div class="container">
                <div class="row space-100">
                    <div class="col-12 log">
                        <a href="/" class="navbar-brand mx-0 og-logo">
                            <img src="webasset/images/Ogun.png" class="top-logo" style="height: 100%;"
                            />
                        </a>
                        <span><b id="firstText">
                            OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY
                        </b></span>
                    </div>
                    <div class="col-lg-6 col-md-12 col-xs-12">
                        <div class="contents text-center mt-5">
                            <h6>
                                School Management System
                            </h6>
                            <div class="services">
                                <span>Admission <span class="mx-1 text-white">|</span></span>
                                <span>Payment <span class="mx-1 text-white">|</span></span>
                                <span>Attendance <span class="mx-1 text-white">|</span></span>
                                <span>Result</span>
                            </div>
                            <div class="details mx-auto mt-5">
                                <p>
                                    ...for registered and approved private primary and secondary schools in Ogun State.
                                </p>
                            </div>
                            <div class="description px-md-4 py-md-3">
                                <p class="text-justify">
                                    Standardising School Management and Data Collection for policy formulation,
                                    regulation and monitoring of the education system under the Ogun State
                                    Education Revitalisation Agenda (OGSERA)
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-xs-12 p-0 position-relative">
                        <div class="intro-img">
                            <div class="card shadow-md">
                                <div class="card-body px-4">
                                    <h5 class="py-1">Select filter and click fetch to view and access list of approved schools in a LGA</h5><hr>
                                    <div class="search-area text-dark">
                                        <div class="row mt-3 pt-2">
                                            <div class="col-md-5 mb-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">
                                                            LGA
                                                        </div>
                                                    </div>
                                                    <select class="form-control" v-model="form.lgaId">
                                                        <option value="">--Select LGA--</option>
                                                        <option v-for="lga in lgas" :key="lga.id"
                                                            :value="lga.id"
                                                        >
                                                            {{lga.lganame}}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">
                                                            School Type
                                                        </div>
                                                    </div>
                                                    <select class="form-control" v-model="form.schoolType">
                                                        <option value="">--Select Type--</option>
                                                        <option value="1">Primary School</option>
                                                        <option value="2">Junior Secondary School</option>
                                                        <option value="3">Senior Secondary School</option>
                                                        <option value="4">Combined Secondary School</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div v-if="form.lgaId && form.schoolType" class="col-md-2 mb-3 pr-3 fetch">
                                                <button class="btn btn-success btn-sm" @click="fetchOgseraPrivateSchools">Fetch</button>
                                            </div>
                                            <div class="col-12" v-if="form.lgaId=='' && form.schoolType==''">
                                                <div class="scroll-area-md mt-3">
                                                    <div class="alert alert-info py-3">
                                                        Select the filters above to search for your school
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12" v-else>
                                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                                <div class="col-12 mt-2 mb-2" v-if="privateSchools.length">
                                                    <div class="row">
                                                        <div class="col-6" style="vertical-align: middle; font-size: 14px">
                                                            <b>Total: {{privateSchools.length}}</b>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-group">
                                                                <input @keyup="fetchOgseraPrivateSchools" v-model="form.search" type="text" class="form-control" placeholder="Search by name or school code">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="alert alert-warning text-small">
                                                                <b>Note:</b> If your school does not have a "Visit Site"
                                                                button next to it, contact your ZEO to update your school
                                                                information.
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card scroll-area-md">
                                                        <div class="card-body">
                                                            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                                                <thead>
                                                                    <tr>
                                                                        <th width="5%">#</th>
                                                                        <th>School Name</th>
                                                                        <th>School Code</th>
                                                                        <th width="15%">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(school, index) in privateSchools" :key="school.id">
                                                                        <td>{{ index+1 }}</td>
                                                                        <td>{{ school.school_name }}</td>
                                                                        <td>{{ school.school_code }}</td>
                                                                        <td class="text-center">
                                                                            <a v-if="school.school_abbreviation" title="Register School on Edutams" target="blank"
                                                                                class="btn pt-2 pb-1 px-2 btn-alternate text-capitalize"
                                                                                :href="`https://${school.school_abbreviation}.edutams.net`" style="font-size: 10px">
                                                                                Visit Site
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 scroll-area-md mt-3" v-else>
                                                    <div class="alert alert-info py-3">
                                                        No record found
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="image-div">
                    Powered By: <a target="_blank" href="https://edutams.net"><img src="" alt=""></a>
                </div> -->
            </div>
        </header>
        <!-- Header Section End-->
        <!-- <div class="image-div bg-white fixed-bottom">
            Powered By: <a target="_blank" href="https://edutams.net"><img src="images/tams@2x.png" alt="" width="150"></a>
        </div> -->
        <div class="fixed-bottom">
            <div class="my-footer text-right bg-white">
                Powered By: <a target="_blank" href="https://edutams.net"><img src="images/tams@2x.png" alt="" width="120"></a>
            </div>
        </div>
    </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
export default {
    components: {
        VueElementLoading
    },
    data() {
        return {
            loading: false,
            lgas: {},
            privateSchools: {},
            form: {
                lgaId: '',
                schoolType: '',
                search: ''
            },
        }
    },
    mounted() {
        this.fetchLgas()
    },
    methods: {
        fetchLgas() {
            this.loading = true;
            axios.get('/lgas/state/27')
                .then((res) => {
                    this.lgas = res.data
                })
                .finally(() => {
                    this.loading=false;
                })
        },
        fetchOgseraPrivateSchools() {
            this.loading = true;
            axios.post('https://ogsera.ogunstate.gov.ng/api/edutams/fetch_schools', this.form)
                .then((res) => {
                    this.privateSchools = res.data.data
                })
                .finally(() => { this.loading = false })
        }
    },
}
</script>
<style scoped>

.hero-area {
    background: linear-gradient(95deg, #00ad5f 10%, green 100%) !important;
}
.image-div {
    position: absolute;
    right: 5%;
    bottom: 0;
}
.image-div img {
    transition: .5s ease;
}

#firstText {
    color: #ffffff;
}

.image-div img:hover {
    transform: scale(1.1);
}

.og-logo {
    background-color: white;
    border-radius: 50%;
    height: 60px;
    padding: 0px;
    margin-top: 5px
}

.top-logo {
    border-radius: 50% !important;
}

#secondText {
    display: none;
}

#firstText {
    display: inline-block;
    font-size: 1.8rem;
    vertical-align: middle;
    margin-left: 10px;
}

.hero-area .contents {
    padding: 30px  0 100px;
}

.hero-area .intro-img {
    padding: 30px 0 0px;
}
.span-header {
  font-family: sans-serif;
  font-size: 70px;
  font-weight: 700;
  color: black;
  -webkit-text-stroke-width: 2px;
  -webkit-text-stroke-color: white;
  -webkit-text-fill-color: black;
  text-shadow: 3px 3px 5px grey;
}

@media only screen and (max-width: 767px) {
    .image-div img {
        height: 30px;
        width: 103px;
    }

    .hero-area .intro-img[data-v-1b224fb5] {
        padding: 30px 12px 0px;
    }

    #secondText {
        display: inline-block;
    }

    .log {
        display: flex !important;
    }

    #firstText {
        display: inline-block;
        font-size: 13px;
        margin-left: 3px;
        margin-top: 15px;
    }
    .hero-area .contents {
        padding: 0 0 13px;
    }

    .hero-area .contents h6 {
        font-size: 16px;
        font-weight: 600;
        color: #f9f9f9;
    }

    .intro-img h5 {
        font-size: 12px !important;
    }
    .hero-area .contents .services {
        color: #ffec0d;
        font-size: 13px;
    }

    .hero-area .contents p {
        font-size: 13px !important;
        line-height: 1.3;
    }

    h4 {
        font-size: 24px !important;
        line-height: 58px !important;
    }

    .image-div {
        position: absolute;
        right: 0%;
        bottom: 5%;
        font-size: 12px !important;
    }
}

@media (min-width: 992px) {
    .container {
        max-width: 1360px !important;
    }
    .my-footer {
        padding: 5px 24px !important;
    }
    .hero-area .contents h4 {
        font-size: 49px;
        margin: 20px 0;
    }
    .hero-area .contents h6 {
        font-size: 39px;
        font-weight: 600;
        color: #f9f9f9;
    }
    .hero-area .contents h5 {
        font-size: 28px;
        line-height: 1.5;
        margin: 10px 0;
        font-size: 2rem!important;
        color: #ffec0d;
    }
    .hero-area .contents .services {
        color: #ffec0d;
        font-size: 14px;
    }
    .hero-area .contents .details {
        width: 70%;
    }
    .hero-area .contents .details p {
        font-size: 16px !important;
        line-height: 1.5;
    }
    .hero-area .contents .description {
        width: 90%;
        margin-top: 90px;
        border-top: 1px solid #ffec0d;
        border-bottom: 1px solid #ffec0d;
    }

    .hero-area .intro-img h5{
        font-size: 15px;
    }
    .fetch .btn {
        font-size: 12px !important;
        padding: 8px 14px !important;
    }
}

@media (min-width: 1200px) {
    .container {
        max-width: 1360px !important;
    }
    .my-footer {
        padding: 5px 24px !important;
    }
    .hero-area .contents h4 {
        font-size: 49px;
        margin: 20px 0;
    }
    .hero-area .contents h6 {
        font-size: 41px;
        font-weight: 600;
        color: #f9f9f9;
    }
    .hero-area .contents h5 {
        font-size: 28px;
        line-height: 1.5;
        margin: 10px 0;
        font-size: 2rem!important;
        color: #ffec0d;
    }
    .hero-area .contents .services {
        color: #ffec0d;
        font-size: 18px;
    }
    .hero-area .contents .details {
        width: 70%;
    }
    .hero-area .contents .details p {
        font-size: 16px !important;
        line-height: 1.5;
    }
    .hero-area .contents .description {
        width: 90%;
        margin-top: 140px;
        border-top: 1px solid #ffec0d;
        border-bottom: 1px solid #ffec0d;
    }

    .hero-area .intro-img h5{
        font-size: 15px;
    }
    .fetch .btn {
        font-size: 12px !important;
        padding: 8px 14px !important;
    }
}
/*
Theme Name:       SlickBiz - Bootstrap 4 Template
Author:           UIdeck
Author URI:       http://uideck.com
Text Domain:      UIdeck
Domain Path:      /languages/
*/
/* ==========================================================================
   IMPORT GOOGLE FONTS
   ========================================================================== */
   @import url("https://fonts.googleapis.com/css?family=Rubik:400,400i,500");
   @import url("https://fonts.googleapis.com/css?family=Poppins:400,500,600");
   /* ==========================================================================
      GENERAL
      ========================================================================== */
   body {
     font-family: 'Rubik', sans-serif;
     color: #a0a6ad;
     font-size: 14px;
     font-weight: 400;
     background: #fff;
     overflow-x: hidden; }

   html {
     overflow-x: hidden; }

   p {
     font-size: 14px;
     color: #5e629c;
     line-height: 26px;
     margin-bottom: 0; }

   a:hover, a:focus {
     color: #000; }

   a {
     color: #000;
     -webkit-transition: all 0.3s ease-in-out;
     -moz-transition: all 0.3s ease-in-out;
     -o-transition: all 0.3s ease-in-out;
     transition: all 0.3s ease-in-out; }

   h1, h2, h3, h4, h5 {
     font-family: 'Poppins', sans-serif;
     font-size: 40px;
     font-weight: 400;
     color: #151948; }

   ul {
     margin: 0;
     padding: 0; }

   ul li {
     list-style: none; }

   a:hover,
   a:focus {
     text-decoration: none;
     outline: none; }

   a:not([href]):not([tabindex]) {
     color: #fff; }

   a:not([href]):not([tabindex]):focus, a:not([href]):not([tabindex]):hover {
     color: #fff; }

   .bg-transparent {
     background: transparent !important; }

   .bg-defult {
     background: #3c9cfd !important; }

   /* ==========================================================================
      Section Title
      ========================================================================== */
   .section {
     padding: 30px 0px 30px 0;background-color: rgba(211, 211, 211, 0.082); }
   .form-control:focus {
     outline: none;
     box-shadow: none; }
   html {
     scroll-behavior: smooth !important;
   }
   .section-header {
     color: #fff;
     margin-bottom: 50px;
     text-align: center;
     position: relative; }

   .section-header .section-title {
     font-size: 35px;
     margin-bottom: 12px;
     font-weight: 600;
     position: relative;
     line-height: 30px; }

   .section-header .desc-text p {
     font-size: 18px;
     color: #5e629c;
     line-height: 26px;
     margin-bottom: 0; }

   /* ==========================================================================
      Buttons
      ========================================================================== */
   .btn {
     font-size: 14px;
     padding: 10px 30px;
     border-radius: 4px;
     font-family: 'Rubik', sans-serif;
     letter-spacing: 1px;
     font-weight: 500;
     color: #fff;
     border: none;
     text-transform: uppercase;
     -webkit-transition: all 0.3s ease-in-out;
     -moz-transition: all 0.3s ease-in-out;
     -o-transition: all 0.3s ease-in-out;
     transition: all 0.3s ease-in-out;
     display: inline-block; }

   .btn:focus,
   .btn:active {
     box-shadow: none;
     outline: none; }

   .btn-common {
     /* background-color: #3ecf8e;
     position: relative;
     z-index: 1;
     box-shadow: 0px 8px 9px 0px rgba(96, 94, 94, 0.17); */
     /* width: 160px; */
     /* height: 50px; */
      }
     .self {
       /* padding: 14px 55px; */  width: 170px;
     }

   .btn-common:hover {
     color: #fff;
     transform: translateY(-2px); }

   .btn-light-bg {
     background-color: #ff704f; }

   .btn-border {
     border-style: solid;
     border-width: 1px;
     cursor: pointer;
     background-color: transparent;
     border-color: #3ecf8e;
     color: #3ecf8e;
     width: 160px;
     height: 50px;
     padding: 14px 15px; }

   .btn-border:hover {
     box-shadow: 0px 8px 9px 0px rgba(96, 94, 94, 0.17);
     transform: translateY(-2px); }

   .btn-border-filled {
     cursor: pointer;
     background-color: #fff;
     border: 1px solid #3ecf8e;
     color: #000;
     box-shadow: 0px 8px 9px 0px rgba(96, 94, 94, 0.17);
     width: 180px;
     height: 50px;
     padding: 15px 15px; }

   .btn-border-filled:hover {
     color: #fff;
     background-color: transparent;
     border-color: #fff;
     transform: translateY(-2px); }

   .btn-lg {
     padding: 14px 33px;
     text-transform: uppercase;
     font-size: 16px; }

   .btn-rm {
     color: #3c9cfd;
     padding: 10px 0;
     text-transform: capitalize;
     font-size: 16px; }

   .btn-rm i {
     vertical-align: middle; }

   .btn-singin {
     background: #fff;
       color: green;
     padding: 10px 23px;
     margin-left: 30px;
     box-shadow: 0px 8px 9px 0px rgba(96, 94, 94, 0.17); }

   .btn-singin:hover,
   .btn-singin:active,
   .btn-singin:focus {
     color: goldenrod;
     /* color: ); */
     box-shadow: 0px 0px 0px 0px rgba(96, 94, 94, 0.17); }

   .btn-light-singin:hover,
   .btn-light-singin:active,
   .btn-light-singin:focus {
     color: #fff;
     box-shadow: 0px 0px 0px 0px rgba(96, 94, 94, 0.17); }

   .btn-apple {
     border-width: 2px;
     border-color: #3c96ff;
     border-style: solid;
     background: linear-gradient(to right, #3c96ff 0%, #2dfbff 100%);
     -webkit-background-clip: text;
     -webkit-text-fill-color: transparent;
     transition: all 0.3s ease-in-out;
     -moz-transition: all 0.3s ease-in-out;
     -webkit-transition: all 0.3s ease-in-out;
     -o-transition: all 0.3s ease-in-out; }

   .btn-apple i {
     background: linear-gradient(to right, #3c96ff 0%, #2dfbff 100%);
     -webkit-background-clip: text;
     -webkit-text-fill-color: transparent; }

   .btn-apple:hover,
   .btn-apple:active,
   .btn-apple:focus {
     background: linear-gradient(to right, #3c96ff 0%, #2dfbff 100%) !important;
     -webkit-background-clip: text !important;
     -webkit-text-fill-color: transparent !important; }

   button:focus {
     outline: none !important; }

   .btn-border-fill {
     background: #fff;
     border-color: #fff;
     color: #3c9cfd; }

   .btn-subtitle {
     color: #191c1e;
     font-family: 'Poppins', sans-serif;
     background: #dbecff;
     text-align: center;
     border-radius: 30px;
     padding: 6px 30px;
     text-transform: uppercase;
     font-weight: 700;
     margin-bottom: 20px;
     font-size: 14px; }

   .clear {
     clear: both; }

   .mt {
     margin-top: 80px; }

   .mt-30 {
     margin-top: 30px; }

   .mb-30 {
     margin-bottom: 30px; }

   .pt-30 {
     padding-top: 30px; }

   .pb-30 {
     padding-bottom: 30px; }

   .pt-70 {
     padding-top: 70px; }

   .mb-50 {
     margin-bottom: 50px; }

   .padding-0 {
     padding: 0; }

   .pr-20 {
     padding-right: 20px; }

   .pl-20 {
     padding-left: 20px; }

   .pl-70 {
     padding-left: 70px; }

   .pr-70 {
     padding-right: 70px; }

   /* Preloader */
   #preloader {
     position: fixed;
     top: 0;
     left: 0;
     right: 0;
     bottom: 0;
     background-color: #fff;
     z-index: 9999999; }

   .loader {
     top: 50%;
     width: 50px;
     height: 50px;
     border-radius: 100%;
     position: relative;
     margin: 0 auto; }

   #loader-1:before, #loader-1:after {
     content: "";
     position: absolute;
     top: -10px;
     left: -10px;
     width: 100%;
     height: 100%;
     border-radius: 100%;
     border: 7px solid transparent;
     border-top-color: #3c9cfd; }

   #loader-1:before {
     z-index: 100;
     animation: spin 2s infinite; }

   #loader-1:after {
     border: 7px solid #fafafa; }
   /* ==========================================================================
      Hero Area
      ========================================================================== */
   .hero-area {
     position: relative; }
     .hero-area .overlay {
       position: absolute;
       width: 100%;
       height: 100%;
       top: 0px;
       left: 0px;
       -webkit-transform: skewY(-12deg);
       transform: skewY(-12deg);
       -webkit-transform-origin: 0;
       transform-origin: 0;
       z-index: -12; }
       .hero-area .overlay :nth-child(1) {
         width: 33.33333%;
         width: calc(100% / 2);
         top: 0;
         left: 16.66666%;
         left: calc(calc(100% / 3) / 2);
         right: auto;
         /* background: #5533ff; */
         /* background: linear-gradient(95deg, #5533ff 40%, #25ddf5 100%); */
         height: 200px; }
       .hero-area .overlay :nth-child(2) {
         width: 33.33333%;
         width: calc(100% /3);
         bottom: 0;
         /* background: #5533ff; */
         /* background: linear-gradient(95deg, #5533ff 40%, #25ddf5 100%); */
         position: absolute;
         height: 155px;
         left: 3%; }
       .hero-area .contents h4 {
         color: #fff;
         font-size: 38px;
         font-weight: 600;
         line-height: 60px;
         margin-bottom: 20px; }
       .hero-area .contents p {
         color: #fff;
         font-size: 18px;
         line-height: 26px; }
       .hero-area .contents .btn {
         margin-top: 40px;
         margin-right: 20px;
         text-transform: uppercase;
         /* width: 180px; */
         height: 50px;
         /* cursor: ; */
         padding: 15px 15px; }
       .hero-area .contents .btn-border {
         border: 1px solid #fff;
         color: #3ecf8e !important;
         -webkit-box-shadow: 0 4px 6px rgba(50, 50, 93, 0.11), 0 1px 3px rgba(0, 0, 0, 0.08);
         box-shadow: 0 4px 6px rgba(50, 50, 93, 0.11), 0 1px 3px rgba(0, 0, 0, 0.08);
         width: 180px;
         height: 50px;
         padding: 15px 15px;
         background: #fff; }
         .hero-area .contents .btn-border:hover {
           background: #fff;
           color: #3ecf8e; }
       .hero-area .intro-img img {
         display: block;
         height: auto;
         max-width: 100%; }

   .myFooter {
     width: 100% !important;
     height: 70px;
     background-color: #cecfcf;
     text-align: center;
     box-sizing: border-box !important;
     color: #fff;
     padding: 20px 0 0 0;
   }
   .btn.disabled,
   .btn:disabled {
     opacity: 1; }

   /* ==========================================================================
      Footer section
      ========================================================================== */
   #footer-Content {
     padding-top: 30px;
     background: #180e29; }
     #footer-Content .footer-logo img {
       padding-top: 70px; }
     #footer-Content .form-control:focus {
       outline: none;
       box-shadow: none;
       background: #e5fff3; }
     #footer-Content .copyright {
       margin-top: 125px;
       border-top: 1px solid #3c1f6e;
       padding-top: 30px;
       padding-bottom: 30px; }
       #footer-Content .copyright p {
         color: #3ecf8e;
         font-size: 18px; }
       #footer-Content .copyright a {
         color: #ddd; }
     #footer-Content .widget p {
       color: #e2e2e2;
       font-size: 16px;
       line-height: 32px; }
     #footer-Content .widget .subscribe-area {
       position: relative;
       height: 40px;
       margin-top: 10px; }
       #footer-Content .widget .subscribe-area input[type=email] {
         background: #24153c;
         border: 1px solid #fff;
         color: #e2e2e2;
         font-size: 14px;
         font-style: italic;
         }
       #footer-Content .widget .subscribe-area span i {
         position: absolute;
         right: 0;
         /* width: 60px;
         height: 38px; */
         color: #fff;
         top: 0;
         background: #3ecf8e;
         display: block;
         /* padding: 9px 20px; */
         font-size: 18px;
         border-radius: 0px 4px 4px 0px; }
     #footer-Content h3.block-title {
       color: #fff;
       font-size: 20px;
       font-weight: 600;
       margin-bottom: 0px; }
     #footer-Content ul.menu li a {
       color: #e2e2e2;
       font-size: 16px;
       font-weight: 400;
       line-height: 32px;
       -webkit-transition: all 300ms;
       -o-transition: all 300ms;
       transition: all 300ms; }
       #footer-Content ul.menu li a:hover {
         color: #3ecf8e;
         padding-left: 5px;
         -webkit-transition: all 300ms;
         -o-transition: all 300ms;
         transition: all 300ms; }
</style>
