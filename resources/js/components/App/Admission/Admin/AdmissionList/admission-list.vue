<template>
    <div>
        <VueElementLoading :active="admlistLoading" spinner="line-scale" color="var(--primary)"/>
        <div class="card-hover-shadow-2x card"> 
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.session_id" @change="requery(); getAdm(filter.session_id);">
                                <option value="">-- Select Session -- </option>
                                <option v-for="s in all_sessions" :key="s.id" :value="s.id">
                                    {{s.sesname}}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" v-if="admLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                <span class="input-group-text" v-else>Admission</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.admission_id" @change="requery()">
                                <option value="">-- Select Admission -- </option>
                                <option v-for="ad in adm" :key="ad.id" :value="ad.id"> {{ad.programmes[0].prog_name}} Admission</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Search</span>
                            </div>
                            <input type="text" @keyup.enter="requery()" v-model="filter.search" class="form-control" placeholder="Enter Student's Name"/>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="text-md-right mt-3 mb-3" v-if="adm_list != 0">
                        <button class="btn btn-lg btn-focus mr-2" @click="printPage()"><i class="fa fa-print mr-2"></i> Print Admission List</button>
                        <!-- <button class="btn btn-lg btn-alternate"><i class="fa fa-download mr-2"></i>Download CSV</button> -->
                    </div>
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="adm_list != 0">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="5%">Applicant Image</th>
                                <th width="20%">Applicant Details</th>
                                <th width="30%">Admission Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(adm,index) in adm_list" :key="adm.user_id">
                                <td>{{index+1}}</td>
                                <td>
                                    <img :src="adm.image" alt="applicant image" width="50px" height="50px">
                                </td>
                                <td class="adm-details">
                                    <p>{{adm.lname}} {{adm.fname}} {{adm.mname}}</p> 
                                    <p>Form No: {{adm.form_number}}</p>   
                                </td>
                                <td>
                                    <p class="bg-light p-3">Admitted to: {{adm.class_name}} {{adm.arm_name}} ({{adm.prog_name}})</p>
                                </td>
                                <!-- <td>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                            <span slot="button-content">
                                            <font-awesome-icon icon="th" />
                                            </span>
                                            <div>
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>View Details</span>
                                                </button>
                                            </div>
                                        </b-dropdown>
                                    </div>
                                </td> -->
                            </tr>
                        </tbody>
                    </table>
                    
                    <div v-if="adm_list.length == 0" class="text-center">
                        <div class="alert alert-info">
                            <h5>No record found</h5>
                        </div>
                    </div>
                </div>  
                <div class="text-right card-footer">
                    <pagination :links="list.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>

                <vue-easy-print tableShow ref="easyPrint" >
                    <div id="admissionListPrintDiv" style="display: none">
                        <PrintHeaderInfo/>
                        <div class="text-center mt-3 mb-4">
                            <h4><b><span style="text-transform: capitalize">Admission List</span></b></h4>
                        </div>
                        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="10%">Applicant Image</th>
                                    <th width="40%">Applicant Details</th>
                                    <th>Admission Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(adm,index) in admlistAll" :key="adm.user_id">
                                    <td>{{index+1}}</td>
                                    <td>
                                        <img :src="adm.image" class="mx-auto" alt="applicant image" width="50px" height="50px">
                                    </td>
                                    <td class="adm-details">
                                        <p>{{adm.lname}} {{adm.fname}} {{adm.mname}}</p>
                                        <p>Form No: {{adm.form_number}}</p>    
                                    </td>
                                    <td>
                                        <p class="bg-light p-3">Admitted to: {{adm.class_name}} <span style="text-transform: capitalize">{{adm.arm_name}}</span>  ({{adm.prog_name}})</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </vue-easy-print>
            </div>
        </div>

        <!-- Pay history Modal  -->
        <b-modal size="lg" id="show-pay-history" hide-footer>
            <template v-slot:modal-title>
                Payment Status
            <b-badge href="#" variant="info" id="payHistoryView" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
            </template>
            <b-popover
            :target="'payHistoryView'"
            :placement="'right'"
            title="View Pay History Help"
            triggers="hover focus"
            :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
            ></b-popover>
            <show-pay-history
            :my_modal="this.$bvModal"
            />
        </b-modal>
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
import  paymentHistory from '@/components/App/Admission/Admin/AdmissionProcessing/Partials/payment-history';
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
import vueEasyPrint from "vue-easy-print";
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
    "show-pay-history": paymentHistory,
    PrintHeaderInfo,
    vueEasyPrint
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Admission List",
    };
  },
  created() {
    
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      admlistLoading: false,
      admLoading: false,
      search: "",
      sessions: {},
      programmes: {}, 
      adm: {},
      admlistAll: {},
      list: {},
      adm_list:{}, 
      all_sessions: {},
      subschid: this.$cookies.get('current_sub_school'),                    //  variable to hold programmes from DB 
      filter:{
          admission_id: '',                 //  variable to hold session Id
          session_id: '',                     //  variable to hold programme Id
          search: '',
      },                      
    filters: {
      name: { value: "", keys: [module.name] },
     },
    };
  },
  methods: {
    searchAdmList(){
      this.filter.search = this.search;
      this.getAdmList(this.filter);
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

    getAdmList(filters = null, url = false){
        this.admlistLoading = true;
        let uri = url ? url : this.$route("app.admission.admission_report")
            axios
                .post(uri,{filters: filters})
                .then((res) => {
                    this.list = res.data; 
                    this.adm_list = this.list.data;      
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.admlistLoading = false;
                }); 
    },
    getAdmListAll(filters = null, url = false){
        this.admlistLoading = true;
        let uri = url ? url : this.$route("app.admission.admission_report_all")
            axios
                .post(uri,{filters: filters})
                .then((res) => {
                    this.admlistAll = res.data;        
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.admlistLoading = false;
                }); 
    },
    requery() {
      this.getAdmList(this.filter);
    },
    getNextPage(k) {
      this.getAdmList(k); 
    },
    getAdm(ses) {
       this.admLoading = true;
        axios
            .get(this.$route("app.admission.setup.get_admission", ses))
            .then((res) => {
                this.adm = res.data;   
                    
            })
            .catch((err) => {
                // swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.admLoading = false;
            }); 
    },
    getAllSession() {
      axios
        .get(this.$route("app.sessions"))
        .then((res) => {
          this.all_sessions = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch all sessions", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    }, 

    // function to be called on mounting the component
    reloadData(){
        this.getAllProgrammes();
        this.getAdmList();
        this.getAllSession();
        this.getAdmListAll();
    },

    printPage(){
        //this.$htmlToPaper("admissionListPrintDiv");
        this.$refs.easyPrint.print();
    },
  },
  mounted(){
      this.reloadData();
  }
};
</script>

<style scoped>
    @media print{
        #admissionListPrintDiv{
            display: block !important;
        }
    }
</style>