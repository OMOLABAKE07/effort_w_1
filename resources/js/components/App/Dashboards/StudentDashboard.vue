<template>
    <div class="row">       
        <div class="col-lg-6 col-xl-6">
            <div class="main-card mb-3 card">
                <div class="grid-menu grid-menu-2col overflow-hidden">
                    <div class="no-gutters row">                       
                        <div class="col-sm-9">
                            <div class="col-md-12  px-3 pt-3 ">
                                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                    <thead>
                                        <th width="40%">Payment Type <br>(Compulsory/Optional)</th>
                                        <th> Amount Due (NGN)</th>
                                        <th>Amount Paid (NGN)</th>
                                        <th>Balance (NGN)</th>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td><strong> </strong><button class="btn btn-alternate btn-sm " @click="breakdown('comp', 'Compulsory Fees Breakdown'); $bvModal.show('pay-breakdown')">Compulsory Fees<i class="pe-7s-graph1 ml-2"/></button> </td>
                                        <td><strong>{{stats.Compschedule}}</strong></td>
                                        <td><strong>{{stats.Comptransaction}}</strong></td>
                                        <td><strong>{{stats.Compbalance}}</strong></td>
                                    </tr> 
                                    <tr>
                                        <td><strong> </strong><button class="btn btn-focus btn-sm " @click="breakdown('opt', 'Optional Fees Breakdown'); $bvModal.show('pay-breakdown')">Optional Fees<i class="pe-7s-graph1 ml-2"/></button> </td>
                                        <td><strong>{{stats.Optionschedule}}</strong></td>
                                        <td><strong>{{stats.Optransaction}}</strong></td>
                                        <td><strong>{{stats.Optbalance}}</strong></td>
                                    </tr>  
                                                    
                                    </tbody>
                                </table>
                            </div>
                            <inertia-link href="/bursary/payment/info">
                                <!-- <div class="widget-chart widget-chart-hover" v-if="session.session">
                                    <div class="icon-wrapper rounded-circle">
                                        <div class="icon-wrapper-bg bg-warning"></div>
                                        <i class="pe-7s-cash text-warning"></i>
                                    </div> -->
                                <div class="text-center">
                                    <div class="widget-numbers">{{stats.Compbalance + stats.Optbalance}} NGN</div>
                                    <div class="widget-subheading"><b>{{session.session.sesname + ' ' + session.term.term_name}} Due Fees</b></div>                                                                 
                                </div>
                            </inertia-link>
                        </div>
                        <div class="col-sm-3">
                            <inertia-link href="/live_class">
                                <div class="widget-chart widget-chart-hover br-br">
                                    <div class="icon-wrapper rounded-circle">
                                        <div class="icon-wrapper-bg bg-success"></div>
                                        <i class="pe-7s-display1"></i></div>
                                    <div class="widget-numbers">{{liveclass}}</div>
                                    <div class="widget-subheading"><b>Total Live Class(es) Today</b></div>                                                                
                                </div>
                            </inertia-link>
                        </div>
                        <div class="col-sm-3">
                            <inertia-link href="/learning">
                                <div class="widget-chart widget-chart-hover br-br">
                                    <div class="icon-wrapper rounded-circle">
                                        <div class="icon-wrapper-bg bg-success"></div>
                                        <i class="vsm-icon pe-7s-note2"></i></div>
                                        <br>
                                    <div class="widget-numbers"> </div>
                                    <div class="widget-subheading"><b>Lesson Note</b></div>                                                                
                                </div>
                            </inertia-link>
                        </div>
                        <div class="col-sm-3">
                            <inertia-link href="/recorded/class">
                                <div class="widget-chart widget-chart-hover br-br">
                                    <div class="icon-wrapper rounded-circle">
                                        <div class="icon-wrapper-bg bg-success"></div>
                                        <i class="vsm-icon pe-7s-display1"></i></div>
                                        <br>
                                    <div class="widget-numbers"> </div>
                                    <div class="widget-subheading"><b>Recorded Class</b></div>                                                                
                                </div>
                            </inertia-link>
                        </div>
                        <div class="col-sm-3">
                            <inertia-link href="/quiz/quiz-list">
                                <div class="widget-chart widget-chart-hover br-br">
                                    <div class="icon-wrapper rounded-circle">
                                        <div class="icon-wrapper-bg bg-success"></div>
                                        <i class="vsm-icon pe-7s-ribbon"></i></div>
                                        <br>
                                    <div class="widget-numbers"> </div>
                                    <div class="widget-subheading"><b>Quiz</b></div>                                                                
                                </div>
                            </inertia-link>
                        </div>
                        <div class="col-sm-3" v-if="userHasPermission('result.client.reportsheet')">
                            <inertia-link href="/result/client/reportsheet" >
                                <div class="widget-chart widget-chart-hover br-br">
                                    <div class="icon-wrapper rounded-circle">
                                        <div class="icon-wrapper-bg bg-success"></div>
                                        <i class="vsm-icon pe-7s-note2"></i></div>
                                        <br>
                                    <div class="widget-numbers"> </div>
                                    <div class="widget-subheading"><b>Check Result</b></div>                                                                
                                </div>
                            </inertia-link>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="col-lg-6 col-xl-6">
            <div class="card-body main-card mb-3 card">
                <div class="row">
                <div class="col-sm-3">
                    <img
                    :src="$page.auth.user.image"
                    :alt="$page.auth.user.lname"
                    style="height: 150px; width:150px; border: 4px solid #eee; border-radius: 15px;"
                    />
                </div>

                <div class="col-sm-8">
                    <div class="col-sm-12">
                    <div class="col-md-12 mb-2">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <h6 class="ml-1 font-weight-bold">Name:</h6>
                        </div>
                        <h6 class="ml-2 text">{{$page.auth.user.lname + ' ' + $page.auth.user.fname + ' ' + $page.auth.user.mname}}</h6>
                        </div>
                    </div>

                    <div class="col-md-12 mb-2">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <h6 class="ml-1 font-weight-bold">Gender:</h6>
                        </div>
                        <h6 class="ml-2 text" style="text-transform: capitalize;">{{$page.auth.user.sex}}</h6>
                        </div>
                    </div>

                    <div class="col-md-12 mb-2" v-if="registration.class_description">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <h6 class="ml-1 font-weight-bold">Class:</h6>
                        </div>
                        <h6 class="ml-2 text">{{registration.class_description.my_class.my_class.class_name + ' ' + registration.class_description.arm_name}}</h6>
                        </div>
                    </div>

                    <div class="col-md-12 mb-2" v-if="$page.auth.user.dob != null">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <h6 class="ml-1 font-weight-bold">Date of Birth:</h6>
                        </div>
                        <h6 class="ml-2 text">{{$page.auth.user.dob}}</h6>
                        </div>
                    </div>

                    <div class="col-md-12 mb-2" v-if="$page.auth.user.address != null">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <h6 class="ml-1 font-weight-bold">Address:</h6>
                        </div>
                        <h6 class="ml-2 text">{{$page.auth.user.address}}</h6>
                        </div>
                    </div>                    
                    </div>
                </div>
                </div>
                <div class="container-fluid bg-success text-white mt-3 px-3 py-1" v-if="parent != null">
                <p style="margin-bottom:0.2rem !important;" class="font-weight-bold">
                    <i class="fa fa-info-circle mr-2"></i> OTHER INFORMATION
                </p>
                </div>
                <div class="row" v-if="parent != null">
                <div class="col-sm-12 mt-3">
                    <div class="col-md-12 mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <h6 class="ml-2 font-weight-bold">Guardian Name:</h6>
                        </div>
                        <h6 class="ml-2 text">{{parent.lname + ' ' + parent.fname + ' ' + parent.mname}}</h6>
                    </div>
                    </div>

                    <div class="col-md-12 mb-2" v-if="parent.address != null">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <h6 class="ml-2 font-weight-bold">Guardian Address:</h6>
                        </div>
                        <h6 class="ml-2 text">{{parent.address}}</h6>
                    </div>
                    </div>

                    <div class="col-md-12 mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <h6 class="ml-2 font-weight-bold">Guardian Phone Number:</h6>
                        </div>
                        <h6 class="ml-2 text">{{parent.phone}}</h6>
                    </div>
                    </div>                                        
                </div>
                </div>
            </div>
        </div>
    <!--  pay breakdown modal  -->
    <b-modal id="pay-breakdown" size="xl" hide-footer :title="payname" >
        <paybreakdown :my_modal="this.$bvModal" :paytype="paytype" :studentID="studentID" :sesTermID="sesTermID" :classDescID="classDescID" />
    </b-modal>
    </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Trend from "vuetrend";
import paybreakdown from "@/components/App/Bursary/PayBreakdown.vue";

import Chart1 from './Crypto/Chart1.vue';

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

export default {
  props: {
   
  },
  components: {
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Chart1,
    paybreakdown,
  },
  layout: (h, page) => h(Main, [page]),
  data(){
    return{
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    Loading: false,   
    parent: {},
    registration: {},
    session: {},
    liveclass: '',
    due: '',
    student: '',
    stats:'',
    paytype:'',
    payname:'',
    studentID:'',
    sesTermID:'',
    classDescID:'',
  }},

  methods: {
       getData(){
          this.Loading = true;
          axios
              .get('/dashboard/student/data')
              .then((res) => {
                  this.parent = res.data.parent;           
                  this.registration = res.data.registration; 
                  this.session = res.data.session;   
                  this.due = res.data.due;  
                  this.liveclass = res.data.liveclass;         
              })
              .catch((err) => {
                //   swal("Error", this.getMessage('failedMessage'), "error");
              })
              .finally(() => {
                  this.Loading = false;
              });
        },
        //get student pay stat
        payStats(){
            this.loading = true;
            axios
            .post(this.$route("bursary.get.single.student.pay.stats"))
            // ,{sesTermID:this.sesTermID, classDescID:this.classDescID, studentID:this.studentID}
            .then(res => {
                this.stats = res.data;
                this.studentID = this.stats.studentID;
                this.sesTermID = this.stats.sesTermID;
                this.classDescID = this.stats.classDescID;
                this.loading = false;

            })
            .catch(err =>{
                // swal("Error", "Unable to get stats", "error");
                this.loading = false;
            })
        },

        //get compulsory payments
        breakdown(paytype, payname){
            this.paytype = paytype;
            this.payname = payname;
        },
  },
  mounted: function () {
      this.getData();
      this.payStats();
  },
};
</script>


<style scoped>

</style>