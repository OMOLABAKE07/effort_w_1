<template>
    <div>
        <VueElementLoading :active="overviewLoading" spinner="line-scale" color="var(--primary)"/>
        <!-- <div class="col-sm-12 mt-2">
            <stats :statistics="stats" :key="componentKey" />
        </div> -->
        <!-- <div class="card-hover-shadow-2x mb-3 card"> -->
            <!-- <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-menu-circle icon-gradient bg-amy-crisp"></i>
                    Admission Overview
                </div>
            </div> -->
            
            <div class="card-body">
                <div class="row mt-2 mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessId" @change="searchAdmission">
                                <!-- <option value="">-- Select Session -- </option> -->
                                <option v-for="session in sessions" :key="session.id" :value="session.id">{{session.sesname}}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card p-3">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="reportCount.length">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="35%">Programmes</th>
                                <th>Application</th>
                                <th>Form Submitted</th>
                                <th>Admitted</th>
                                <th>Accepted Offer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(report, index) in reportCount" :key="report.programme" 
                                :class="report.prog_name==null ? 'table-secondary text-dark font-weight-bold' : ''">
                                <td :style="report.prog_name==null ? 'visibility:hidden' : ''">{{ index+1 }}</td>
                                <td>
                                    {{ report.prog_name == null ? 'TOTAL' : report.prog_name }}
                                </td>
                                <td>
                                    <inertia-link :href="$route('app.admission.report')">
                                        {{ report.application }}
                                    </inertia-link>
                                </td>
                                <td>
                                    <inertia-link :href="$route('app.admission.report')">
                                        {{ report.formsubmit }}
                                    </inertia-link>
                                </td>
                                <td>
                                    <inertia-link :href="$route('app.admission.report')">
                                        {{ report.admitted }}
                                    </inertia-link>
                                </td>
                                <td>
                                    <inertia-link :href="$route('app.admission.report')">
                                        {{ report.accepted }}
                                    </inertia-link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-center" v-else>
                        <div class="alert alert-info">
                            <h5>No Record Found! Kindly select session from the session filter above to view application record for the session.</h5>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12 col-md-6">
                    <VueElementLoading :active="pieChartLoading" spinner="line-scale" color="var(--primary)"/>
                        <b-card title="Enrolment against Class" class="main-card mb-3">
                            <!-- <div class="col-md-10 text-right mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session Filter</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.sessId" @change="searchAdmission">
                                        <option v-for="session in sessions" :key="session.id" :value="session.id">{{session.sesname}}</option>
                                    </select>
                                </div>
                            </div> -->
                            <doughnut v-show="status == true" 
                                :admClass="admClassCount" :key="filter.sessId2"
                            ></doughnut>
                            <div class="text-center pb-3" v-show="status == false">
                                <img :src="'/images/Capture3.png'">
                                <h4 class="text-danger">No Chart data available for the selected session</h4>
                            </div>
                        </b-card>
                    </div>
                    <div class="col-12 col-md-6">
                        <b-card title="Enrolment against Class by Gender" class="main-card mb-3">
                             <bar-chart :admClass="admClassCountAll"></bar-chart>
                        </b-card>
                    </div>
                </div>            
      <!-- <div class="text-right card-footer">
        <pagination :links="parents.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>-->
            </div>
        <!-- </div> -->
    </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import ColumnChart from './Partials/ColumnChart';
import doughnut from './Doughnut';
import BarChart from './BarChart'
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
    components: {
        Main,
        VuePerfectScrollbar,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading,
        stats: Statistics,
        doughnut,
        BarChart,
        "column-chart": ColumnChart
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Admission Overview",
        };
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            overviewLoading: false,
            search: "",
            sessions: {},
            programmes: {},                 //  variable to hold programmes from DB 
            filter:{
                sessId: '',                 //  variable to hold session Id
                sessId2: '',
                //prog_id: ''               //  variable to hold programme Id
            },
            admClassCount:{},
            admClassCountAll:{},
            reportCount:{}, 
            active_session: {},                    
            pieChartLoading: false,
            status: null
        };
    },
    methods: {
        searchData(){

        },
        searchAdmClass(){
            this.getAdmitedClassCount(this.filter);
        },
        searchAdmission(){
            this.getAdmissionCount(this.filter);
            this.getAdmitedClassCount(this.filter);
            this.getAdmitedClassCountAll(this.filter);
        },

        //  function to get admission count from DB
        getAdmissionCount(filters = null, url = false){
            this.overviewLoading = true;
            let uri = url ? url : this.$route("app.admission.report.overview.show");
            axios
                .post(uri, { filters: filters })
                .then((res) => {         
                    this.reportCount = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
                })
                .finally(() => {
                    this.overviewLoading = false;
                });
        },

        //  function to get class count by session for pie chart display
        getAdmitedClassCount(filters = null, url = false){
            this.pieChartLoading = true;
            let uri = url ? url : this.$route("app.admission.report.overview.class_count");
            axios
                .post(uri, { filters: filters })
                .then((res) => {         
                  this.admClassCount = res.data;
                  if (this.admClassCount.class.length > 0){
                      this.status = true;
                  }else{
                      this.status = false;
                  }
                  //console.log(this.status);  
                })
                .catch((err) => {
                    swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
                })
                .finally(() => {
                    this.pieChartLoading = false;
                });
        },

        //  function to get all class count bar chart display
        getAdmitedClassCountAll(filters = null, url = false){
            this.overviewLoading = true;
            let uri = url ? url : this.$route("app.admission.report.overview.class_count_all");
            axios
                .post(uri, { filters: filters })
                .then((res) => {         
                  this.admClassCountAll = res.data;  
                })
                .catch((err) => {
                    swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
                })
                .finally(() => {
                    this.overviewLoading = false;
                });
        },
        //  function to get all programmes
        getAllProgrammes(){
            this.overviewLoading = true;
            axios
                .post(this.$route("academics.subschool.programs", this.subschid))
                .then((res) => {
                    this.programmes = res.data;         
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.overviewLoading = false;
                });
        },

        //  function to get all sessions
        getAllSession() {
            axios
                .get(this.$route("app.sessions"))
                .then((res) => {
                    this.sessions = res.data;
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch all sessions", "error");
                })
                .finally(() => {
                    this.overviewLoading = false;
                });
        },

        //  functio to get active session
        getActiveSessTerm(){
            axios
                .get(this.$route('sessionterm.active'))
                .then((st) => {
                    this.active_session = st.data.data;
                    this.filter.sessId = this.active_session.session_id
                    this.filter.sessId2 = this.active_session.session_id
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch active session-term", "error");
                })
        },

        // function to be called on mounting the component
        reloadData(){
            //this.getAllProgrammes();
            this.getAllSession();
            this.getActiveSessTerm();
            this.getAdmissionCount();
            this.getAdmitedClassCount();
            this.getAdmitedClassCountAll();
        },
    },
    created(){
        this.reloadData();
    }
};
</script>

<style scoped>
    .text-dark a{
        color: #6e6e6e !important;
    }
</style>