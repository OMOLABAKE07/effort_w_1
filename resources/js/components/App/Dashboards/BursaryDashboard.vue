<template>
    <div>

        <div class="card mb-3 shadow-lg">
            <div class="row p-4 justify-content-center">
                <a href="/bursary/setup" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-5 mb-2">Bursary Setup</a>
                <a href="/bursary/payment/schedule" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-5 mb-2">Schedule Fees</a>
                <a href="/registration/student_registration" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-5 mb-2">Class Register</a>
                <a href="/bursary/onlineTransaction" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-5 mb-2">Online Transactions</a>
                <a href="/bursary/settlements" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-5 mb-2">Settlements</a>
                <a href="/bursary/overview" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-5 mb-2">Debtors List</a>
                
            </div>
        </div>
                

        <div class="row">
            <div class="col-md-6 mb-2">
                <div class="card shadow-lg p-3 mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-user-plus"></i>
                            <strong>Search Student</strong>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <select class="form-control custom-select" v-model="search_type">
                                    <option value="Payment">Payment</option>
                                        <option value="CashPayment">Post Cash Payment</option>


                                </select>
                            </div>
                            <div class="input-group col-md-8">
                                <input type="text"  autocomplete="off" class="form-control mb-1" placeholder="Student's Name or ID"
                                    @keyup="searchUser" v-model="query">
                                    <div class="panel-footer bg-light mt-5" v-if="users.length" style="position:absolute; z-index:1000;">
                                        <ul class="list-group">
                                        <li v-for="user in users" :key="user.id" class="list-group-item" id="hover" @click="setCurrUser(user.id)"
                                            style="cursor:pointer">
                                            {{ '  '+ '  '+ user.fullname + '  '+ ' - '+'  ' + '('+ user.user_id + ')' }}
                                        </li>
                                        </ul>
                                    </div>
                                       
                            </div>
                        </div>

                    </div>

                </div>
                    
                <div class="card shadow-lg mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-line-chart mr-2"></i>
                            <strong>{{session.session.sesname}} Session Payment Details</strong>
                        </div>
                    </div>
                    <div class="card-body container">
                        <table class="table table-sm table-striped table-hover table-responsive-sm">
                            <thead style="background:#1ca31c; color:white;">
                                <th width="20%">{{session.session.sesname}}  </th>
                                <th>Expected </th>
                                <th>Income </th>
                                <th>Balance </th>
                            </thead>
                            <tbody>
                            <tr>
                                <td style="background:#48bd48; color:white;"> First Term</td>
                                <td> <strong>{{stats.first_term_expected}} </strong> </td>
                                <td> <strong> {{stats.first_paid_amount}}</strong> </td>
                                <td> <strong> {{stats.first_owe_amount}}</strong> </td>
                            </tr>
                            <tr>
                                <td style="background:#48bd48; color:white;"> Second </td>
                                <td> <strong>{{stats.second_term_expected}} </strong> </td>
                                <td> <strong> {{stats.second_paid_amount}}</strong> </td>
                                <td> <strong> {{stats.second_owe_amount}}</strong> </td>
                            </tr>
                            <tr>
                                <td style="background:#48bd48; color:white;"> Third Term</td>
                                <td> <strong>{{stats.third_term_expected}} </strong> </td>
                                <td> <strong> {{stats.third_paid_amount}}</strong> </td>
                                <td> <strong> {{stats.third_owe_amount}}</strong> </td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="text-center">
                            <a href="/bursary/overview" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">view more</a>
                        </div>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                       
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="card-header">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                                <!-- <i class="header-icon fa fa-line-chart mr-2"></i> -->
                                <strong>{{session.session.sesname}} Fees Breakdown</strong>
                            </div>
                        </div>
                        <!-- <div class="card-body  pb-5 mb-2"> -->
                            
                            <b-card  class="main-card ">
                                   
                                <SessionChart  :sessionTermID="filter.sessionTermID" :key="sessionTermID"></SessionChart>
                            </b-card>

                        <!-- </div> -->
                    </div>

                    <div class="col-md-12">

                        <div class="card shadow-lg pb-5 mb-2">
                            
                            <div class="card-header container">
                                 <div class="row">
                                    <div class="col-12 col-md-4 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Session Term</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filter.sessionTermID" @change="filterchange()">
                                                <option value="">-- Select Session Term --</option>
                                                <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12  col-md-4 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Payment Name</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filter.paynameID" @change="filterchange()">
                                                <option value="">-- Select Payment Name -- </option>
                                                <option :value="payname.id" v-for="(payname,index) in payNames" :key="index"> {{payname.name}} </option>
                                            </select>                            
                                        </div>
                                    </div>
                                    <!-- <div class="col-12  col-md-4 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Status</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filter.status" @change="filterchange()">
                                                <option value="">-- Select Status --</option>
                                                <option value="paid">Paid</option>
                                                <option value="owing">Owing</option>
                                            </select>
                                        </div>
                                    </div> -->
                                </div><br>
                                
                            </div>

                            <b-col md="12">
                                <b-card :title="SelectedSes + ' ' + sessionTermDetails.term.term_name + ' '+ PaynameDetails.name + ' Fees Breakdown'" class="mb-3">
                                    <VueElementLoading :active="barLoading" spinner="line-scale" color="var(--primary)" /> 
                                    <bar :chartData="chartData"></Bar>
                                </b-card>
                            </b-col>

                        </div>
                    </div>


                    <!-- <div class="col-md-12">

                        <div class="card shadow-lg pb-5 mb-2">
                            
                            <div class="card-header container">
                                 <div class="row">
                                    <div class="col-12 col-md-4 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Session Term</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filter.sessionTermID" @change="filterchange()">
                                                <option value="">-- Select Session Term --</option>
                                                <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12  col-md-4 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Payment Name</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filter.paynameID" @change="filterchange()">
                                                <option value="">-- Select Payment Name -- </option>
                                                <option :value="payname.id" v-for="(payname,index) in payNames" :key="index"> {{payname.name}} </option>
                                            </select>                            
                                        </div>
                                    </div>
                                    <div class="col-12  col-md-4 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Status</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filter.status" @change="filterchange()">
                                                <option value="">-- Select Status --</option>
                                                <option value="paid">Paid</option>
                                                <option value="owing">Owing</option>
                                            </select>
                                        </div>
                                    </div>
                                </div><br>
                                
                            </div>

                            <b-col md="12">

                                 <div class="card-body">
                                    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />   
                                        <div class=" card p-4">
                                            <div class="row">
                                                <div class="col-12 col-md-4 mb-3">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">Session Term</span>
                                                        </div>
                                                        <select class="form-control custom-select" v-model="filter.sessionTermID" @change="filterchange()">
                                                            <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-4 mb-3">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">School Division</span>
                                                        </div>
                                                        <select class="form-control custom-select" v-model="filter.divisionID" @change="filterchange()">
                                                            <option v-for="division in divisions" :key="division.id" :value="division.id">
                                                                {{division.div_name}}
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-4 mb-3">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">Class</span>
                                                        </div>
                                                    <select class="form-control custom-select" v-model="filter.classDescID">
                                                            <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id" 
                                                            :value="class_desc.id">{{class_desc.className}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-4 mb-3" v-if="showInvoceButton">
                                                    <div class="alert alert-info">
                                                        Kindly Use this button to Generate Latest Invoice Of selected class
                                                        <button type="button" class="btn btn-warning ml-2 text-white" @click="generateInvoice()">Generate Invoice</button>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div><br>
                                </div>
                                <b-card :title="SelectedSes + ' ' + sessionTermDetails.term.term_name + ' '+ PaynameDetails.name + ' Fees Breakdown'" class="mb-3">
                                    <VueElementLoading :active="barLoading" spinner="line-scale" color="var(--primary)" /> 
                                    <BarChartInvoice :invoiceData="invoiceData"></BarChartInvoice>
                                </b-card>

                                <b-card :title="SelectedSes + ' ' + sessionTermDetails.term.term_name + ' '+ PaynameDetails.name + ' Fees Breakdown'" class="mb-3">
                                    <VueElementLoading :active="barLoading" spinner="line-scale" color="var(--primary)" /> 
                                    <Bar :chartData="chartData"></Bar>
                                </b-card>
                            </b-col>

                        </div>
                    </div> -->
                </div>

            </div>

            <div class="col-md-6">
                <div class="row">

                    <!-- <div class="col-md-4 ">
                        <div class="card shadow-lg mb-2">
                                <div class="card-body container">
                                <div class="card-header-title font-size-lg text-capitalize font-weight-normal text-center">
                                    <strong>{{session.session.sesname + ' ' + session.term.term_name}} Payment Category Summary</strong>
                                </div>
                                <hr>
                                <div v-if="AllCategories.length">
                                    <div class="text-center" v-for="(bursary_analytics, i) in AllCategories" :key="i">
                                        <p style="text-decoration:none;" class="text-dark">
                                            <strong style="font-size:16px"> {{bursary_analytics.name}} </strong><br> <span class="ml-2" style="font-size:20px"> {{bursary_analytics.total_num}}</span>

                                        </p>
                                        <hr>
                                    </div>

                                </div>

                                
                            </div>
                              

                        </div>
                    </div> -->
                    <div class="col-md-12">
                         <div class="card shadow-lg mb-2">
                            
                            <div class="card-body container">

                                <h4>Summary of all fees</h4>
                                 <table width="100%" class="table table-sm table-striped table-bordered table-hover ">
                                    <tbody>
                                    <tr>
                                        <td><strong>Today (NGN)</strong> </td>
                                        <td>{{todayAmount | toCurrency}}
                                        </td>
                                    </tr>  
                                    <tr>
                                        <td><strong>This Week (NGN)</strong> </td>
                                        <td>{{weekAmount | toCurrency}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>This Month (NGN)</strong></td>
                                        <td>{{monthAmount | toCurrency}}
                                        </td>
                                    </tr>  
                                    <tr>
                                        <td><strong>This Term (NGN)</strong> </td>
                                        <td>{{termAmount | toCurrency}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>This Year (NGN)</strong> </td>
                                        <td>{{yearAmount | toCurrency}}</td>
                                    </tr>                   
                                    </tbody>
                                </table>
                                
                            </div>

                        </div>
                        <!-- <div class="main-card mb-2 card shadow-lg">
                            <div class="card-body"><h5 class="card-title">Yearly Income Report</h5>
                                <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                                    <adminChart></adminChart>
                                </div>
                            </div>
                        </div> -->

                        <div class="main-card mb-2 card shadow-lg">
                            <div class="card-body"><h5 class="card-title"></h5>
                                <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                                    <yearReport :AllData ="AllData" :key="componentKey"/>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> 

                 <div class="card shadow-lg mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-hourglass mr-2"></i>
                            <strong>Recent Activities</strong>
                        </div>
                    </div>
                    <div class="card-body container">
                        <div class="header-dots ml-2" v-if="activities.data != ''">
                            <div class="scroll-gradient">
                                <div class="vertical-without-time vertical-timeline vertical-timeline--animate vertical-timeline--one-column" >
                                    <div class="vertical-timeline-item vertical-timeline-element"  v-for="(activity,index) in activities.data" :key="index">
                                        <div><span class="vertical-timeline-element-icon bounce-in">
                                            <i class="badge badge-dot badge-dot-xl badge-success"
                                            :class="{'badge-primary': index % 3 === 0, 'badge-alternate': index % 2 !== 0 }"></i>
                                            </span>
                                            <div class="vertical-timeline-element-content bounce-in"><h6 class="timeline-title">
                                                <span class="text-info">
                                                    <inertia-link style="width: 100% !important" :id="'user'+index"
                                                            :href="$route('app.profile',{id: activity.causer_id})" class="profile"
                                                        >{{activity.fullname}}</inertia-link>
                                                        <!-- tool tip -->
                                                        <b-popover
                                                            :target="'user'+index"
                                                            :placement="'right'"
                                                            title="Click to go to User's Profile"
                                                            triggers="hover focus"
                                                            ></b-popover>
                                                    </span>
                                                {{activity.description}}</h6>
                                                <p> <span class="text-success"
                                                    :class="{'text-primary': index % 3 === 0, 'text-alternate': index % 2 !== 0 }"> {{activity.my_updated_at}}</span></p><span class="vertical-timeline-element-date"></span></div>
                                                <div v-if="activity.properties.length != 0">
                                                <!-- <button
                                                    type="button"
                                                    class="dropdown-item"
                                                    @click="setCurrent(activity); $bvModal.show('activityDetails')"
                                                >
                                                    <i class="pe-7s-info icon-gradient bg-happy-itmeo ml-3 mr-1"></i>
                                                    <span class="">View Details</span>
                                                </button> -->
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-block text-center card-footer">
                            <button class=" btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm"  @click="activityLog">View more</button>
                        </div>
                    </div>
                </div> 


            </div>

        </div>

    </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Trend from "vuetrend";
import SessionChart from './SessionChart';
import BarChart from './BarChart.js'
import adminChart from './adminChart.js';
import { Inertia } from '@inertiajs/inertia';
import bar from './Bar';
import BarChartInvoice from './BarChartInvoice';

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
  import yearReport from './yearReport'

export default {
  props: {
      user: Object,
  },
  components: {
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    adminChart,
    BarChart,
    yearReport,
    SessionChart,
    bar,
    BarChartInvoice,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
    filter: {
            paynameID: '',
            status: 'paid',
            sessionTermID: '',
            classID : '',
            classDescID: '',
        },
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    sesterm: [],
    payNames: [],
    Loading: false,
    sessionTermID: '',
    paidAmount: '',
    paid: '',
    owing: '',
    expectedIncome: '',
    oweAmount: '',
    totalApplication: '',
    approvedApplication: '',
    pendingApplication: '',
    session: {},
    AllData:{},
    activities:[],
    stats:{},
    users:[],
    query:'',
    search_type:'Payment',
    todayAmount: '',
    weekAmount: '',
    monthAmount: '',  
    termAmount: '',  
    yearAmount: '',
    sessions:[],
    sessionID:'',
    sessionTermDetails: {},
    SelectedSes: '',
    PaynameDetails: '',
    chartData: {},
    AllCategories: [],
    selectedYear: new Date().getFullYear(),
    componentKey: 0,
    invoiceData: [],
    class_descriptions: [],



  }},

  methods: {

      getAllSesterm(){
            this.Loading = true;
            axios
            .get(this.$route("bursary.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;
                this.filter.sessionTermID = res.data.burActiveSesTerm.value                
            })
            .catch(err => {
                // swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            });
        },

         getPayName(url = false) { 
            this.Loading = true;
            let uri = url ? url : this.$route("bursary.get.payname.report");
            axios
                .get(uri)
                .then((res) => {
                this.Loading = false;
                this.payNames = res.data;
                this.filter.paynameID = this.payNames[0].id
                })
                .catch((err) => {
                this.Loading = false;
                // swal("Error", this.getMessage("fetchError", ['Payment Name']), "error");
                })
        },

    getData(){
        this.Loading = true;
        axios
            .get('/dashboard/admin/data')
            .then((res) => {
                this.session = res.data.session;
                this.paid = res.data.paid;
                this.owing = res.data.owing;
                this.paidAmount = res.data.paidAmount;
                this.expectedIncome = res.data.expectedIncome;
                this.oweAmount = res.data.oweAmount;
                this.approvedApplication = res.data.approvedApplication;
                this.totalApplication = res.data.totalApplication;
                this.pendingApplication = res.data.pendingApplication;
                this.stats = res.data;
            })
            .catch((err) => {
            //   swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    getClasses(){
            this.Loading = true;
            axios
            .get("/registration/all/classes/")
            .then((res) => {
                this.class_descriptions = res.data;
                this.class_descriptions.forEach(class_description => {
                    Object.assign(class_description, {className: class_description.my_class.my_class.class_name + '  ' + class_description.arm_name.toUpperCase()})
                });
                this.filter.classDescID = this.class_descriptions[0].id  
                this.$emit('reportFIlter', this.filter)
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
        })
        
    },

    getInvoiceRecord(){
            this.Loading = true;
            // this.sesterm.forEach(cd => {
            //      if (cd.id == this.filter.sessionTermID) {
            //         this.filter.classID = cd.my_class.class_id 
            //      }
            // });
            axios
                .post("../invoice/getInvoiceChart", this.filter)
                .then((res) => {
                    this.invoiceData = res.data;
                    console.log(this.invoiceData,777);
                    // this.$emit('resetVariables')       
                    // this.$emit('reportFIlterData', res.data)       
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });

                //  if(this.filter.sessionTermID && this.filter.classDescID){
                //     this.showInvoceButton = true;
                // }else{
                //     this.showInvoceButton = false;
                // }
        },


     getYearReportData(){
          this.Loading = true;
          axios
              .get('/bursary/dashboard/overview/year/' + this.selectedYear)
              .then((res) => {
                 this.AllData  = res.data;
                  console.log(this.AllData)    
                  this.result = Math.random();    
                  this.componentKey += 1;    
              })
              .catch((err) => {
                //   swal("Error", this.getMessage('failedMessage'), "error");
              })
              .finally(() => {
                  this.Loading = false;
              });
        },

    getAllSessions(){
            this.Loading = true;
            axios
                .get(this.$route("app.sessions"))
                .then((res) => {
                    this.sessions = res.data;  
                    this.sessionID =  this.sessions[0].id
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },

    //function to get all activities
    getAllActivities(url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("activitylog.single.get", this.$page.auth.user.id);
      axios
        .get(uri)
        .then((res) => {
          this.activities = res.data;
          this.activities.data.forEach(activity=>{
            if(activity.mname == null){
              Object.assign(activity,{fullname: activity.lname + '   ' + activity.fname})
            }else{
              Object.assign(activity,{fullname: activity.lname + ' ' + activity.fname + '  ' + activity.mname })
            }
            this.loading = false;
          })

        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Activities']), "error");
        })
        .finally(() => {
        });
    },
    // get user activity
    activityLog(){
        Inertia.visit('/activitylog/singleuser/'+this.$page.auth.user.id)
    },
    // function to search user (returns 5 at a time)
    searchUser(filters = null, url = false){
        // this.loading = true;
        let uri = url ? url : this.$route("registration.search_student");
        axios
            .post(uri, { filters: this.query })
            .then((res) => {
                this.users = res.data;
                // this.loading = false;
                this.users.forEach(user => {
                    if(user.mname == null){
                        Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                    }     else{
                        Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                    }
                });
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
            this.users = [];
    },

    // function to query DB based on the user selected
        setCurrUser(data){
            if(data !== 0 && this.search_type) {
                if (this.search_type === 'Payment') {
                    Inertia.visit('/bursary/payment/history/'+data,{data: {type:'admin_search'}});
                } else if (this.search_type === 'CashPayment') {
                    Inertia.visit('/bursary/payment/cash/');
                } else if (this.search_type === 'Profile') {
                    Inertia.visit('/app/profile/'+data);
                }
            }
        },

         summaryOFAllFees(){
            this.Loading = true;
            axios
                .get(this.$route("bursary.summary.fees.all"))
                .then((res) => {
                    this.todayAmount = res.data.todayAmount;  
                    this.weekAmount = res.data.weekAmount;  
                    this.monthAmount = res.data.monthAmount;  
                    this.termAmount = res.data.termAmount;  
                    this.yearAmount = res.data.yearAmount;  
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },

        getAllStudentsCategory(){
             this.Loading = true;
            axios
                .get(this.$route("bursary.summary.registrationCategory"))
                .then((res) => {
                    this.AllCategories= res.data;  
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });

        },
        getFIlter(){
            this.Loading = true;
            axios
                .post(this.$route("bursary.report.filter-details"), this.filter)
                .then((res) => {
                    this.sessionTermDetails = res.data.sessionTermDetails 
                    this.PaynameDetails = res.data.PaynameDetails 
                    
                    let split_array = this.sessionTermDetails.session.sesname.split('/');
                    this.selected_year = split_array[1];                   
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });            
        },


        getSummaryAnalytics(){
            this.Loading = true;
            this.barLoading = true;
            axios
                .get('/bursary/overview/all_report/' + this.filter.sessionTermID + '/' + this.filter.paynameID)
                .then((res) => {
                    this.chartData = res.data;
                    if(res.status == 200){
                        this.barLoading = false;
                    }
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },

        filterchange(){
            this.getInvoiceRecord();
            this.getFIlter();
           
            this.getSummaryAnalytics();
        },
  },
  mounted: function () {
      this.getClasses();
      this.getAllSessions();
      this.getAllSesterm();
      this.getPayName();
      this.getData();
      this.getAllActivities();
      this.summaryOFAllFees();
      this.getAllStudentsCategory();
    //   this.getInvoiceRecord()
      
    
  },

    watch:{
        payNames:function() {
            this.getFIlter();
            this.getSummaryAnalytics();
            
        },
        sessionID:function(){
            this.sessions.forEach(ses => {
                if(this.sessionID == ses.id){
                    this.SelectedSes = ses.sesname;
                }
            });
        }
    },

  

  created(){
    // this.getAdmitedClassCountAll();
    this.getYearReportData();
  },
};
</script>


<style scoped>

</style>
