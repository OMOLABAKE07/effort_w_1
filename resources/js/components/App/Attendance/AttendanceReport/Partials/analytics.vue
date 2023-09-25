<template>
    <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
       <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                         <span class="input-group-text">Select Session/Term</span>
                       </div>
                        <select class="form-control custom-select" v-model="filter.sesTermId" @change="requery">
                            <option value="">-- Select Term -- </option>
                            <option v-for="ses_term in sesterm" :key="ses_term.id"
                                :value="ses_term.id">{{ses_term.session.sesname + ' - ' + ses_term.term.term_name}}
                            </option>
                        </select>
                   </div>
                </div>
               <div class="col-md-4 mb-3">
                  <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Select Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.classDescId" @change="requery">
                            <option value="">-- Select Class --</option>
                            <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id" 
                              :value="class_desc.class_description_id">{{class_desc.className}}</option>
                        </select>
                    </div>
                </div>

         </div>
        <!-- <page-title :heading=heading :subheading=subheading :icon=icon></page-title> -->
        <div class="row">
            <div class="col-sm-12 col-md-7" v-if="userHasPermission('attendance.report.view')">
                <div class="row">
                    <div class="col-sm-12 col-md-6">
                        <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left pr-2 fsize-1">
                                            <div class="widget-numbers mt-0 fsize-3 text-warning">{{male_morning_rates}}%</div>
                                        </div>
                                        <div class="widget-content-right w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="32" aria-valuemin="0" aria-valuemax="100" :style="maleMorningStyles"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget-content-left fsize-1">
                                        <div class="text-muted opacity-6"><b>Male Students:</b> Percentage Punctuality Rate (Morning)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left pr-2 fsize-1">
                                            <div class="widget-numbers mt-0 fsize-3 text-danger">{{female_morning_rates}}%</div>
                                        </div>
                                        <div class="widget-content-right w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="32" aria-valuemin="0" aria-valuemax="100" :style="femaleMorningStyles"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget-content-left fsize-1">
                                        <div class="text-muted opacity-6"><b>Female Students:</b> Percentage Punctuality Rate (Morning)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left pr-2 fsize-1">
                                            <div class="widget-numbers mt-0 fsize-3 text-info">{{male_afternoon_rates}}%</div>
                                        </div>
                                        <div class="widget-content-right w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-info" role="progressbar" aria-valuenow="32" aria-valuemin="0" aria-valuemax="100" :style="maleAfternoonStyles"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget-content-left fsize-1">
                                        <div class="text-muted opacity-6"><b>Male Students:</b> Percentage Punctuality Rate (Afternoon)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left pr-2 fsize-1">
                                            <div class="widget-numbers mt-0 fsize-3 text-success">{{female_afternoon_rates}}%</div>
                                        </div>
                                        <div class="widget-content-right w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-success" role="progressbar" aria-valuenow="32" aria-valuemin="0" aria-valuemax="100" :style="femaleAfternoonStyles"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget-content-left fsize-1">
                                        <div class="text-muted opacity-6"><b>Female Students:</b> Percentage Punctuality Rate (Afternoon)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-5">
                <div class="mb-3 card">
                    <div class="card-body">
                        <div class="widget-chart widget-chart2 text-left p-0">
                            <div class="widget-chat-wrapper-outer">
                                <div class="widget-chart-content">
                                    <div class="widget-chart-flex">
                                        <div class="widget-numbers mt-0">
                                            <div class="widget-chart-flex">
                                                <!-- <div>
                                                    <small class="opacity-5">$</small>
                                                    <span>628</span>
                                                </div> -->
                                                <div class="widget-title ml-2 opacity-5 font-size-lg text-muted">Weekly Attendance Distribution</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                                    <div id="dashboard-sparkline-carousel-3" style="height:520px !important;">
                                        <week-chart :week="distribution" :weeks="weeks" :height="165" v-if="userHasPermission('attendance.report.view')"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3 card" v-if="userHasPermission('attendance.report.broad-chart')">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="tab-minimal-2">
                    <div class="card-header">
                        <h5>ATTENDANCE DISTRIBUTION ACROSS ALL CLASSES</h5>
                    </div>
                    <div class="card-body">
                        <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                            <BroadChart :classReport="classReport"></BroadChart>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-minimal-3">
                    <div class="rm-border card-header">
                        <div>
                            <h5 class="menu-header-title text-capitalize text-primary">Income Report</h5>
                        </div>
                        <div class="btn-actions-pane-right text-capitalize">
                            <div class="btn-group dropdown">
                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn-wide mr-1 dropdown-toggle btn btn-outline-focus btn-sm">Options</button>
                                <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg rm-pointers dropdown-menu dropdown-menu-right">
                                    <div class="dropdown-menu-header">
                                        <div class="dropdown-menu-header-inner bg-primary">
                                            <div class="menu-header-image" style="background-image: url('@/assets/images/dropdown-header/abstract2.jpg');"></div>
                                            <div class="menu-header-content">
                                                <div><h5 class="menu-header-title">Settings</h5><h6 class="menu-header-subtitle">Example Dropdown Menu</h6></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="scroll-area-xs">
                                        <div class="scrollbar-container ps">
                                            <ul class="nav flex-column">
                                                <li class="nav-item-header nav-item">Activity</li>
                                                <li class="nav-item"><a href="javascript:void(0);" class="nav-link">Chat
                                                    <div class="ml-auto badge badge-pill badge-info">8</div>
                                                </a></li>
                                                <li class="nav-item"><a href="javascript:void(0);" class="nav-link">Recover Password</a></li>
                                                <li class="nav-item-header nav-item">My Account</li>
                                                <li class="nav-item"><a href="javascript:void(0);" class="nav-link">Settings
                                                    <div class="ml-auto badge badge-success">New</div>
                                                </a></li>
                                                <li class="nav-item"><a href="javascript:void(0);" class="nav-link">Messages
                                                    <div class="ml-auto badge badge-warning">512</div>
                                                </a></li>
                                                <li class="nav-item"><a href="javascript:void(0);" class="nav-link">Logs</a></li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                            <div style="height: 274px;">
                                <div id="chart-combined-tab-3"></div>
                            </div>
                        </div>
                    </div>
                    <div class="border-top bg-light card-header">
                        <div class="actions-icon-btn mx-auto">
                            <div>
                                <div role="group" class="btn-group-lg btn-group nav">
                                    <button type="button" data-toggle="tab" href="#tab-content-income" class="btn-pill pl-3 active btn btn-focus">Income</button>
                                    <button type="button" data-toggle="tab" href="#tab-content-expenses" class="btn-pill pr-3  btn btn-focus">Expenses</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active fade show" id="tab-content-income" role="tabpanel">
                                <h5 class="menu-header-title">Target Sales</h5>
                                <h6 class="menu-header-subtitle opacity-6">Total performance for this month</h6>
                                <div class="mt-3 row">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="card-border mb-sm-3 mb-md-0 border-light no-shadow card">
                                            <div class="widget-content">
                                                <div class="widget-content-outer">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">Orders</div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="widget-numbers line-height-1 text-primary"><span>366</span></div>
                                                        </div>
                                                    </div>
                                                    <div class="widget-progress-wrapper mt-1">
                                                        <div class="progress-bar-xs progress">
                                                            <div class="progress-bar bg-success" role="progressbar" aria-valuenow="76" aria-valuemin="0" aria-valuemax="100" style="width: 76%;"></div>
                                                        </div>
                                                        <div class="progress-sub-label">
                                                            <div class="sub-label-left">Monthly Target</div>
                                                            <div class="sub-label-right">100%</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="card-border border-light no-shadow card">
                                            <div class="widget-content">
                                                <div class="widget-content-outer">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">Income</div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="widget-numbers line-height-1 text-success"><span>$2797</span></div>
                                                        </div>
                                                    </div>
                                                    <div class="widget-progress-wrapper mt-1">
                                                        <div class="progress-bar-xs progress-bar-animated progress">
                                                            <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="23" aria-valuemin="0" aria-valuemax="100" style="width: 23%;"></div>
                                                        </div>
                                                        <div class="progress-sub-label">
                                                            <div class="sub-label-left">Monthly Target</div>
                                                            <div class="sub-label-right">100%</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-expenses" role="tabpanel">
                                <h5 class="menu-header-title">Tabbed Content</h5>
                                <h6 class="menu-header-subtitle opacity-6">Example of various options built with Fiori</h6>
                                <div class="mt-3 row">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="card-hover-shadow-2x mb-sm-3 mb-md-0 widget-chart widget-chart2 bg-premium-dark text-left card">
                                            <div class="widget-chart-content text-white">
                                                <div class="widget-chart-flex">
                                                    <div class="widget-title">Sales</div>
                                                    <div class="widget-subtitle opacity-7">Monthly Goals</div>
                                                </div>
                                                <div class="widget-chart-flex">
                                                    <div class="widget-numbers text-success">
                                                        <small>$</small>
                                                        976
                                                        <small class="opacity-8 pl-2">
                                                            <i class="fa fa-angle-up"></i>
                                                        </small>
                                                    </div>
                                                    <div class="widget-description ml-auto opacity-7">
                                                        <i class="fa fa-angle-up"></i>
                                                        <span class="pl-1">175%</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="card-hover-shadow-2x widget-chart widget-chart2 bg-premium-dark text-left card">
                                            <div class="widget-chart-content text-white">
                                                <div class="widget-chart-flex">
                                                    <div class="widget-title">Clients</div>
                                                    <div class="widget-subtitle text-warning">Returning</div>
                                                </div>
                                                <div class="widget-chart-flex">
                                                    <div class="widget-numbers text-warning">84
                                                        <small>%</small>
                                                        <small class="opacity-8 pl-2">
                                                            <font-awesome-icon icon="angle-down" />
                                                        </small>
                                                    </div>
                                                    <div class="widget-description ml-auto text-warning"><span class="pr-1">45</span>
                                                        <i class="fa fa-angle-up"></i>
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
            </div>
        </div>
    </div>
</template>

<script>

    import chart4 from '@/components/App/Dashboards/Monitoring/Chart4.vue';
    import chart5 from '@/components/App/Dashboards/Monitoring/Chart5.vue';
    import WeekChart from './chart2';
    import BroadChart from './BarChart';
    import VueElementLoading from "vue-element-loading";

    import {library} from '@fortawesome/fontawesome-svg-core'
    import {
        faTrashAlt,
        faCheck,
        faCalendarAlt,
        faAngleDown
    } from '@fortawesome/free-solid-svg-icons'
    import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'

    library.add(
        faTrashAlt,
        faCheck,
        faAngleDown,
        faCalendarAlt,
    );

export default {
    props: {
        class_descriptions:{},
        sesterm:{},
    },
    components: {
     'font-awesome-icon': FontAwesomeIcon,
      chart4,
      chart5,
      'week-chart': WeekChart,
       BroadChart,
       VueElementLoading
    },
    data(){
     return {
        loading: false,
        distribution:{},
        weeks:[],
        female_morning_rates:'',
        female_afternoon_rates:'',
        male_morning_rates:'',
        male_afternoon_rates:'',
        classReport:{},
        filter: {
            classDescId: '',
            sesTermId: '',
        }, 
      }
    },

    methods: {
     punctualityRates(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("app.attendance.analytics-report");
        axios
        .post(uri, { filters: filters })
        .then(res => {
              this.female_morning_rates = res.data.rate[0].female_morning;
              this.female_afternoon_rates = res.data.rate[0].female_afternoon;
              this.male_morning_rates = res.data.rate[0].male_morning;
              this.male_afternoon_rates = res.data.rate[0].male_afternoon;
        })
        .catch((err) => {
          
        })
        .finally(() => {
          this.loading = false;
        });
      },
     getweeklyReport(filters = null, url = false) {
      this.loading = true;
        let uri = url ? url : this.$route("app.attendance.weekly-report");
      axios
         .post(uri, { filters: filters })
        .then(res => {
              this.distribution = res.data;   
        })
        .catch((err) => {
          
        })
        .finally(() => {
          this.loading = false;
        });
      },
    getClassReport(filters = null, url = false) {
        this.loading = true;
      let uri = url ? url : this.$route("app.attendance.broad-report");
        axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.classReport = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
       },
     requery(){
        this.punctualityRates(this.filter);
        this.getweeklyReport(this.filter);
        this. getClassReport(this.filter);
     }
    },
    
    beforeCreate(){
            axios
                .get(this.$route('app.attendance.take-attendance.get-classes'))
                .then((res) => {
                    this.filter.classDescId = res.data[0].class_description_id;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch active week", "error");
                })
                .finally(() => {
                    // this.simpleLoading = false;
                });

            axios
                .get(this.$route('sessionterm.active'))
                .then((res) => {
                    // this.st_active = res.data.data.id;
                    this.filter.sesTermId = res.data.data.id;
                    //this.session_term = res.data.session + ' - ' + res.data.term;
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch active session-term", "error");
                })
                .finally(() => {
                    // this.loading = false;
                });
        }
    ,
    created(){
        this.punctualityRates();
        this.getweeklyReport();
        this.getClassReport();
        
    },
    computed: {
        maleMorningStyles() {
            return {
                "width": this.male_morning_rates+'%',
            };
        },
        femaleMorningStyles() {
            return {
                "width": this.female_morning_rates+'%',
            };
        },
        maleAfternoonStyles() {
            return {
                "width": this.male_afternoon_rates+'%',
            };
        },
        femaleAfternoonStyles() {
            return {
                "width": this.female_afternoon_rates+'%',
            };
        },
    }

    }
</script>