<template>
    <div class="mt-4">
        <div class="row">
            <div class="col-md-6 mb-2">
                <div class="row">
                    <div class="col-lg-12 col-xl-12">
                        <div class="main-card mb-3 card">
                            <div class="grid-menu grid-menu-2col overflow-hidden">
                                <div class="no-gutters row"> 
                                    <div class="col-sm-6" v-if="ClassTeacherRole.length">
                                        <div  class="widget-chart widget-chart-hover" style="padding-top:8px !important" >
                                            <div class="widget-numbers pt-3" style="background:rgb(116 222 116); color:white; border:1px solid transparent;
                                                height:55px; width:55px; border-radius:50%;">Class Teacher</div>
                                            <div class="mb-3"></div>
                                            <div class="mt-2">
                                                <a href="/attendance/take_attendance" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Mark Attendance</a>
                                                <a href="/registration/student_registration" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Register Students</a>
                                                <a href="/result/admin/uploads" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Publish Result</a>
                                                <a href="/result/client/reportsheet" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Comment on Report Card</a>
                                                <a href="/result/broadsheet" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Broadsheet</a>
                                                <a href="/result/summarysheet" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Summary Sheet</a>
                                            </div>                                                                                                                              
                                        </div>
                                    </div>

                                    <div class="col-sm-6"  v-if="SubjectTeacherRole.length">
                                        <div class="widget-chart widget-chart-hover" style="padding-top:8px !important" >
                                            <div class="widget-numbers pt-3" style="background:rgb(116 222 116); color:white; border:1px solid transparent; height:55px; width:55px; border-radius:50%;">Subject Teacher </div>
                                            <div class="mb-3"></div>
                                            <div class="mt-2">
                                                <a href="/learning" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Manage Lesson Note</a>
                                                <a href="/live_class" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Schedule Live Class</a>
                                                <a href="/quiz/admin/library" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Set Quiz</a>
                                                <a href="/homework/homework-list" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Set Home Work</a>
                                                <a href="/result/admin/uploads" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Upload Scores</a>
                                                <a href="/result/admin/uploads" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">View Score Sheets</a>
                                            </div>                                                                                                                              
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-xl-12">
                        <b-card title="Students' Subject Performance" class="main-card shadow-lg mb-2">
                            <div class="row">
                                <div class="col-12 col-md-6 mb-2 mt-2">
                                    <div class="input-group">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text">Session Term</span>
                                        </div>
                                        <select class="custom-select form-control" v-model="sess_term_id" >
                                            <option value="">-- Select Session/Term --</option>
                                            <option v-for="st in sesterms" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                                        </select> -->
                                        <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Class</span>
                                        </div>
                                        <select class="custom-select form-control" v-model="filters.class_desc_id" @change="getClassSubjectAllocation(filters.class_desc_id)">
                                            <option v-for="cl in class_desc" :key="cl.cd_id" :value="cl.cd_id">{{cl.class_name}} {{cl.arm_name}}</option>
                                        </select>
                                    </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 mb-2 mt-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Subjects</span>
                                        </div>
                                        <select class="custom-select form-control" v-model="filters.subject_id" @change="getStudentPerformance()">
                                            <option v-for="cl in class_subject" :key="cl.ss_id" :value="cl.subject_id">{{cl.subject_name}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- <ColumnExample :admClassCountAll="admClassCountAll"/> -->
                            <PerformanceChart :subjPerf="subjectPerformance" :key="componentKey"/>
                        </b-card>
                    </div>                    
                </div>                    

            </div>

            <div class="col-md-6 mb-2">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <div class="card shadow-lg">
                            
                            <div class="card-body container">
                                <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3 text-center">
                                    <!-- <i class="header-icon fa fa-cloud mr-2"></i> -->
                                    <strong>{{session.session.sesname + ' ' + session.term.term_name}} Class Engagements</strong>
                                </div>
                                <hr>
                                <div class="text-center">
                                    <inertia-link href="/quiz/admin/library" style="text-decoration:none;" class="text-dark">
                                        <strong style="font-size:16px"> Quiz  </strong><br> <span class="ml-2" style="font-size:20px"> {{stats.totalQuiz}}</span>
                                    </inertia-link>
                                </div>
                                <hr>

                                <div  class="text-center">
                                    <inertia-link href="/quiz/admin/learning" style="text-decoration:none;" class="text-dark">
                                        <strong style="font-size:16px"> Lesson Notes  </strong><br> <span class="ml-2" style="font-size:20px"> {{stats.totalLessonnote}}</span>
                                    </inertia-link>
                                </div>
                                <hr>

                                <div class="text-center">
                                    <inertia-link href="/homework/homework-list" style="text-decoration:none;" class="text-dark">
                                        <strong style="font-size:16px"> Home Work  </strong><br> <span class="ml-2" style="font-size:20px"> {{stats.totalHomework}}</span>
                                    </inertia-link>
                                </div>
                                <hr>

                                <div class="text-center">
                                    <inertia-link href="/homework/homework-list" style="text-decoration:none;" class="text-dark">
                                        <strong style="font-size:16px"> Live Class  </strong><br> <span class="ml-2" style="font-size:20px"> {{stats.totalLiveclass}}</span>
                                    </inertia-link>
                                </div>
                                <!-- <table class="table table-sm  table-hover table-responsive-sm">
                                    <tbody>
                                    <tr>
                                        <td>
                                            <inertia-link href="/quiz/admin/library" style="text-decoration:none;" class="text-dark">
                                                <strong style="font-size:16px"> Quiz : </strong> <span class="ml-2" style="font-size:20px"> {{stats.totalQuiz}}</span>
                                            </inertia-link>
                                        </td>
                                        <td>
                                            <inertia-link href="/quiz/admin/learning" style="text-decoration:none;" class="text-dark">
                                                <strong style="font-size:16px"> Lesson Notes : </strong> <span class="ml-2" style="font-size:20px"> {{stats.totalLessonnote}}</span>
                                            </inertia-link>
                                        </td>
                                        <td>
                                            <inertia-link href="/homework/homework-list" style="text-decoration:none;" class="text-dark">
                                                <strong style="font-size:16px"> Home Work : </strong> <span class="ml-2" style="font-size:20px"> {{stats.totalHomework}}</span>
                                            </inertia-link>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 mb-2">
                        <div class="card shadow-lg p-3 mb-3">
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
                                                <option value="Result">Result</option>
                                                <option value="Profile">Profile</option>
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

                        <div class="card shadow-lg mb-3">
                            <VueElementLoading :active="Loading"  spinner="line-scale"  color="var(--primary)" />
                            <div class="card-header">
                                <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                                    <!-- <i class="header-icon fa fa-line-chart mr-2"></i> -->
                                    <strong>{{session.session.sesname}} - {{session.term.term_name}} Subject Allocation</strong>
                                </div>
                            </div>
                            <div class="card-body container">
                                <table class="table table-sm table-striped table-hover table-responsive-sm">
                                    <thead style="background:rgb(100 208 100); color:white;">
                                        <th>Class Arm</th>
                                        <th>Subject</th>
                                        <th>Registered Students </th>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(alloc, i) in allocations.data" :key="i">
                                        <td style="background:rgb(165 236 165); "> <strong>{{alloc.class_name}} {{alloc.arm_name}}</strong> </td>
                                        <td> <strong> {{alloc.subject_name}}</strong> </td>
                                        <td class="text-center"> <strong> {{alloc.reg_count}}</strong> </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-if="allocations.data != ''" class="text-right card-footer">
                                <pagination
                                :links="allocations.links"
                                    v-on:fetchDataFrom="getNextPage($event)"
                                ></pagination>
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
    <!-- </div> -->
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Trend from "vuetrend";
import adminChart from './adminChart.js';
import BarChart from './BarChart.js'
import { Inertia } from '@inertiajs/inertia';
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/AppLayouts/Components/Pagination";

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
import staffChart from './staffChart';
import PerformanceChart from "./PerformanceChart"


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
    staffChart,
    VueElementLoading,
    Pagination,
    PerformanceChart,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    Loading: false,
    paidAmount: '',
    allocations: {},
    owing: '',
    expectedIncome: '',
    oweAmount: '',
    totalApplication: '',
    approvedApplication: '',
    pendingApplication: '',
    session: {},
    activities:[],
    stats:{},
    users:[],
    query:'',
    search_type:'Result',
    class_desc:{},
    class_subject: {},
    sesterms: [],
    sess_term_id: '',
    class_id: '',
    currentPg: false,
    subjectPerformance: {},
    filters:{},
    componentKey: 0,
    ClassTeacherRole: [],
    SubjectTeacherRole: [],

  }},

  methods: {
    getData(){
        this.Loading = true;
        axios
            .get('/dashboard/staff/data')
            .then((res) => {
                this.session = res.data.session;
                // this.allocations = res.data.allocations;
                this.stats = res.data;
                // console.log(this.stats,22);
                // this.class_desc = res.data.classes ? res.data.classes[0].cd_id : '';
            })
            .catch((err) => {
            //   swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    //  function to get all class count bar chart display
    getStudentPerformance(){
        let url = this.$route("app.admission.report.overview.studentPerformance");
        axios
            .post(url, this.filters)
            .then((res) => {
                this.subjectPerformance = res.data;
                this.componentKey += 1;
            })
            .catch((err) => {
                // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    getStaffSubjectAllocation(url=false){
        this.Loading = true;
        let uri = url ? url : '/dashboard/staff/subject_allocation';
        axios
            .get(uri)
            .then((res) => {
                this.allocations = res.data;
            })
            .catch((err) => {
            
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    

    getClassSubjectAllocation(id){
        // this.Loading = true;
        let filters = {
            class_desc_id: id,
        }
        let url = this.$route("app.admission.report.overview.classSubjectAllocation");
        axios
            .post(url, filters)
            .then((res) => {
                this.class_subject = res.data;
            })
            .catch((err) => {
                // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    getNextPage(k) {
    //   this.getData(k);
      this.getStaffSubjectAllocation(k);
    },

    getStaffClassData(){

        
        this.Loading = true;
        axios
            .post('/dashboard/staff/class_data')
            .then((res) => {
                this.class_desc = res.data.classes;
            })
            .catch((err) => {
            //   swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },

     getClassTeacherRole(){
        axios
            .post('/dashboard/staff/classTeacher')
            .then((res) => {
                this.ClassTeacherRole = res.data;

            })
            .catch((err) => {
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    getSubjectTeacherRole(){
        axios
            .post('/dashboard/staff/subjectTeacher')
            .then((res) => {
                this.SubjectTeacherRole = res.data.subjects;

            })
            .catch((err) => {
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    getAllSesTerm(){
            // console.log('11111111');
            this.Loading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterms = res.data.sesterm;  
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            }); 
        },

    getStaffClass(){
        this.Loading = true;
        axios
        .post(this.$route("sessionterm.get.all-classes"))
        .then(res => {            
            this.sesterms = res.data.sesterm;  
            // console.log(this.sesterms); 
        })
        .catch(err => {
            swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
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
          // this.POSloading = false;
        });
    },
    //get user activity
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

            } else if (this.search_type === 'Result') {
                Inertia.visit('/result/client/reportsheet/'+data+'/'+this.session.id);
            } else if (this.search_type === 'Profile') {
                Inertia.visit('/app/profile/'+data);
            }
        }
    },
  },
  mounted: function () {
      this.getData();
      this.getAllActivities();
      this.getAllSesTerm();
      this.getStaffSubjectAllocation();
      
      this.getStaffClassData();
      this.getClassTeacherRole();
      this.getSubjectTeacherRole();
    
  },
  created(){
    this.getStudentPerformance();
  },
};
</script>


<style scoped>

</style>
