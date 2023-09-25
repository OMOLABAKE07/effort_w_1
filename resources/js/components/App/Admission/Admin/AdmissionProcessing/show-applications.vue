<template>
    <div>
        <VueElementLoading :active="appStatusLoading" spinner="line-scale" color="var(--primary)"/>
        <div class="col-sm-12 mt-2">
            <stats :statistics="stats" :key="componentKey" />
        </div>
        <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
                <div v-if="filter.appBatchId == ''" class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-menu-circle icon-gradient bg-amy-crisp"></i>
                    Process all Applications
                </div>
                <div v-else class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-menu-circle icon-gradient bg-amy-crisp"></i>
                    Process Application for {{batchName}}
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Admission Batch</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.appBatchId"
                                @change="searchBatch();setBatchName(filter.appBatchId)">
                                <option value="">-- Select Admission -- </option>
                                <option v-for="batch in allBatches" :key="batch.batch_id" :value="batch.batch_id">
                                    {{batch.sesname + ' - ' + batch.prog_name + ' (' + batch.batchname + ')'}}
                                </option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Programme</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.prog_id" @change="searchBatch">
                                <option value="">--Select Programme--</option>
                                <option v-for="program in programmes" :key="program.id" :value="program.id">
                                    {{program.prog_name}}
                                </option>
                            </select>
                        </div>
                    </div> -->

                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Name Filter</span>
                            </div>
                            <input type="text" @keyup.enter="searchBatch" v-model="filter.search" class="form-control" />
                        </div>
                    </div>
                </div>
                    <!-- <div class="text-right mt-3 mb-3" v-show="(allApplications.data.length != 0)&&(filter.appBatchId != '')&&(useExam == true)">
                        <button class="btn btn-lg btn-focus" @click="autoAdmit"><i class="fa fa-student-plus mr-2"></i> Auto-admit Applicants</button>
                    </div> -->
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="allApplications.data.length != 0">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="13%">Form Number</th>
                                <th width="30%">Applicant's Name</th>
                                <th width="30%">Application Batch</th>
                                <th width="10%">Admission Status</th>
                                <th>Accept Offer</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(app, index) in filteredApplications" :key="app.user_id">
                                <td>{{index+1}}</td>
                                <td>
                                    {{app.form_number}}
                                </td>
                                <td>{{app.fullname}}</td>
                                <td>{{app.sesname + ' - ' + app.prog_name + ' (' + app.batchname + ')'}}</td>
                                <td>
                                    <div class="mb-2 mr-2 badge badge-pill badge-success"
                                    :class="{'badge-success': app.admission_status == 'admitted',
                                    'badge-danger': app.admission_status == 'declined',
                                    'badge-warning': app.admission_status == 'pending'}"
                                    >
                                        {{app.admission_status}}
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-2 mr-2 badge badge-pill"
                                    :class="{'badge-alternate': app.accept_admission_offer == 'yes',
                                    'badge-dark': app.accept_admission_offer == 'no'}"
                                    >
                                        {{app.accept_admission_offer}}
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                            <span slot="button-content">
                                            <font-awesome-icon icon="th" />
                                            </span>
                                            <div v-if="userHasPermission('admission.process_admission.form.process')">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <inertia-link style="width: 100% !important"
                                                        :href="$route('app.admission.process_application',{name:'process-form',id:app.user_id})"
                                                        class="profile"
                                                    >Process Application Form</inertia-link>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('admission.process_admission.form.edit')">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="$bvModal.show('view-app-status')"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <inertia-link style="width: 100% !important"
                                                        :href="$route('app.admission.process_application',{name:'edit-form',id:app.user_id})"
                                                        class="profile"
                                                    >Edit Application Form</inertia-link>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('admission.process_admission.form.edit')">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <inertia-link style="width: 100% !important"
                                                       :href="$route('app.admission.print_application',{id:app.user_id})"
                                                      class="profile"
                                                    >View Application Form</inertia-link>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('admission.process_admission.form.process')">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <inertia-link style="width: 100% !important"
                                                        :href="$route('bursary.payment.history',{id:app.user_id})"
                                                        class="profile"
                                                    >View Payment History</inertia-link>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('admission.process_admission.form.edit') &&
                                                app.transactions.length &&
                                                app.admission_status == 'admitted' &&
                                                app.accept_admission_offer == 'no'">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <button style="width: 100% !important"
                                                       @click="confirmAdmission(app)"
                                                      class="profile"
                                                    >Accept Admission Offer</button>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('admission.process_admission.form.process') && app.accept_admission_offer == 'yes'">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="resetAdmissionOffer(app, 'no')"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    Reverse Admission Offer
                                                </button>
                                            </div>
                                            <!-- <div>
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="$bvModal.show('edit-application-status')"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Edit Admission Status</span>
                                                </button>
                                            </div> -->
                                        </b-dropdown>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                <div v-else class="text-center">
                    <div class="alert alert-info">
                        <h5>No record found</h5>
                    </div>
                </div>
                <div class="text-right card-footer">
                    <pagination :links="allApplications.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
            </div>
        </div>

        <!-- Pay history Modal  -->
        <b-modal size="lg" id="show-pay-history" hide-footer>
            <template v-slot:modal-title>
                Payment Status for BOB MANUEL UDOKWU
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
    "show-pay-history": paymentHistory
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Admission Overview",
    };
  },
  created() {

  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      appStatusLoading: false,
      sessions: {},
      allApplications: {data:[]},
      allBatches:{},
      //programmes: {},                      //  variable to hold programmes from DB
      filter:{
          appBatchId: '',                       //  variable to hold application batch Id
          //prog_id: '',                        //  variable to hold programme Id
          search: ''
      },
      useExam: false,
      batchName: '',
      stats: [
        { heading: "Total", user_type: "Applications", value: 0 },
        { heading: "Total", user_type: "Admitted", value: 0 },
        { heading: "Total", user_type: "Declined", value: 0 },
        { heading: "Total", user_type: "Pending", value: 0 },
      ],
      componentKey: 0,
    };
  },
  methods: {
    getAllApplications(filters = null, url = false){
        this.appStatusLoading = true;
        let uri = url ? url : this.$route("app.admission.process.fetch_applications");
        axios
        .post(uri, { filters: filters })
        .then((res) => {
            this.allApplications = res.data;
            this.allApplications.data.forEach(student => {
              if(student.mname == null){
                  Object.assign(student, { fullname: student.lname + '  ' + student.fname   });
              }     else{
                  Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname   });
              }
              if(student.use_assessment == 'yes'){
                  this.useExam = true;
              }else{
                  this.useExam = false;
              }
            });
        })
        .catch((err) => {
            swal("Error", this.getMessage("fetchError", ['Applications']), "error");
        })
        .finally(() => {
            this.appStatusLoading = false;
        });
    },

    // method to get the next page of items
    getNextPage(k) {
      this.getAllApplications(this.filter, k);
    },

    //  method to get all Admission Batches
    getAllAdmBatches(){
        this.appStatusLoading = true;
        axios
            .post(this.$route("app.admission.setup.fetch_all_admission_batches"))
            .then((res) => {
                this.allBatches = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.appStatusLoading = false;
            });
    },

    //  method to search application by filter
    searchBatch(){
        this.getAllApplications(this.filter)
        this.getAppStats(this.filter);
    },

    getAppStats(filters = null, url = false){
        this.appStatusLoading = true;
        let uri = url ? url : this.$route("app.admission.process.fetch_application_stat");
        axios
        .post(uri, { filters: filters })
        .then((res) => {
            this.stats[0].value = res.data.data.applications;
            this.stats[1].value = res.data.data.admitted;
            this.stats[2].value = res.data.data.declined;
            this.stats[3].value = res.data.data.pending;
        })
        .catch((err) => {
            swal("Error", this.getMessage("fetchError", ['application\'s statistics']), "error");
        })
        .finally(() => {
            this.appStatusLoading = false;
        });
    },

    //  method to auto admit applicants
    autoAdmit(){
        this.appStatusLoading = true;
        axios
            .post(this.$route("app.admission.process.auto_admission"),this.allApplications)
            .then((res) => {
                toastr["success"](this.getMessage("SuccessMessage"), "Success");
                this.getAllApplications(this.filter);
                this.getAppStats(this.filter);
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.appStatusLoading = false;
            });
    },

    setBatchName(id){
        this.allBatches.forEach(batch => {
            if (id == ''){
                this.batchName = '';
            }
            if(batch.batch_id == id){
                this.batchName = batch.sesname + ' - ' + batch.prog_name + ' (' + batch.batchname + ')';
            }
        });
    },

    resetAdmissionOffer(app, status) {
       this.$swal({
          icon:'warning',
          title: 'Reset Admission Offer',
          text: 'Are you sure you want to perform this operation?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes Continue!',
          cancelButtonText: 'No, Exit!',
          cancelButtonColor: '#d92550',
          showCloseButton: true,
          showLoaderOnConfirm: true
        }).then((result) => {
          if(result.value) {
               this.loading = true;
            axios
                // .post(this.$route("app.admission.process.reset_admission_offer?=" + app.form_number + "&status=" + status))
                .post("/admission/process/reset_admission_offer?id=" + app.form_number + "&status=" + status + "&fname=" + app.fname +
                "&lname=" + app.lname + "&mname=" + app.mname + "&batchname=" +app.batchname + "&prog_name=" + app.prog_name + "&sesname=" + app.sesname)
                .catch(error => {
                this.$swal("Error", error, "error");
                this.errored = true;
                })
                .finally(() => {
                // this.$inertia.visit("/agent/my_plan/", { preserveScroll: true });
                this.loading = false;

                this.getAllApplications(this.filter);

                });
                    this.$swal('Success', 'Operation Successful', 'success')
          } else {
            // console.log(app.form_number);
                    this.$swal('Cancelled', 'Operation Canceled', 'info')
          }
        })
    },

    confirmAdmission(app){
      this.$swal({
        icon: "warning",
        title: "Accept Admission Offer",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
            this.appStatusLoading = true;
            let url = '';
              axios
                .post('/admission/application/accept_offer', app)
                .then((res) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getAllApplications(this.filter);
                })
                .catch((err) => {
                  this.$swal("Error", error, "error");
                })
                .finally(() => {
                  this.appStatusLoading = false;
                })
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },

    //  function to get all programmes
    // getAllProgrammes(){
    //     this.overviewLoading = true;
    //     axios
    //         .post(this.$route("academics.subschool.programs", this.subschid))
    //         .then((res) => {
    //             this.programmes = res.data;
    //         })
    //         .catch((err) => {
    //             swal("Error", this.getMessage('failedMessage'), "error");
    //         })
    //         .finally(() => {
    //             this.overviewLoading = false;
    //         });
    // },

    // function to be called on mounting the component
    reloadData(){
        //this.getAllProgrammes();
        this.getAllApplications(this.filter);
        this.getAllAdmBatches();
        this.getAppStats(this.filter);
    },
  },
  mounted(){
      this.reloadData();
  },
  computed:{
    filteredApplications:function(){
      return this.allApplications.data.filter((app)=>{
        return  app.fullname.toLowerCase().match(this.filter.search.toLowerCase());
      });
    }
  }
};
</script>

<style scoped>
.profile{
    color: #16181b !important;
}
.profile:hover{
    text-decoration: none !important;
}
</style>
