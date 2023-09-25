<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                View Score Sheet ({{subject_teacher_details.class_name}} {{subject_teacher_details.arm_name}} - {{subject_teacher_details.sesname}} - {{subject_teacher_details.term_name}} - {{subject_teacher_details.subject_name}})
            </div>
            <div class="btn-actions-pane-right actions-icon-btn" v-if="results.length > 0">
              <button class="btn btn-info mr-2" @click="printAllScore">Print Score Sheet</button>
              <a type="button" class="btn btn-alternate btn-lg" target="_blank"
                :href="'/result/admin/report/analytics/uploads/' + id + '/' + subject_teacher_details.ses_term_id">
                View Performance Analytics
              </a>
            </div>
        </div>
        <div class="card-body">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-6" v-if="subject_teacher_details.subject_teacher_id==$page.auth.user.id || userHasPermission('result.edit.vet')">
                            <div v-if="subject_teacher_details.teacher_submit ==  'no'" class="col-md-12 bg-body-light py-md-3 mb-2 alert alert-info" role="alert" aria-live="polite" aria-atomic="true">
                                <h5 style="font-weight: 600">Scores Submission Status</h5>
                                <p>Scores not submitted by Subject Teacher yet</p>
                                <button style="font-size: 12px" class="btn btn-success btn-sm mt-2 px-3" @click="submitScores">SUBMIT SCORES</button>
                            </div>
                            <div v-if="subject_teacher_details.teacher_submit ==  'yes' && subject_teacher_details.spa_publish != 'yes'" class="col-md-12 bg-body-light py-md-3 mb-2 alert alert-warning" role="alert" aria-live="polite" aria-atomic="true">
                                <h5 style="font-weight: 600">Scores Submission Status</h5>
                                <p>Result submitted awaiting SPA approval. should you wish to alter this result click the Reverse Submission button below </p>
                                <button style="font-size: 12px" class="btn btn-warning btn-sm mt-2 px-3" @click="reverseSubmission">Reverse Submission</button>
                            </div>
                            <div v-if="subject_teacher_details.spa_publish == 'yes' && subject_teacher_details.head_of_school_publish !=  'yes'" class="col-md-12 bg-body-light py-md-3 mb-2 alert alert-warning" role="alert" aria-live="polite" aria-atomic="true">
                                <h5 style="font-weight: 600">Scores Submission Status</h5>
                                <p>Result submitted and approved by SPA</p>
                                <button style="font-size: 12px" class="btn btn-warning btn-sm mt-2 px-3" @click="submitScores">Re-Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="results.length > 0">
                <div class="mb-3 card card-body shadow-none" id="printAll">
                    <vue-easy-print tableShow ref="easyPrint">
                        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <tr>
                            <th width="3%">#</th>
                            <th width="7%">Photo</th>
                            <th width="10%">Student Reg</th>
                            <th>Student Name</th>
                            <th width="13%" v-for="(type, index) in caType" :key="type.display_name"
                                    :value="index">{{type.display_name}}

                                    <button @click="setCAType(index);printCAPage()" class="btn btn-icon-only" :title="'Print ' + type.display_name + ' Report'"><i class="pe-7s-print samp text-info"></i></button>
                                    <button class="btn btn-icon-only" :title="'View ' + type.display_name + ' Performance Analytics'"><i class="pe-7s-graph3 samp text-success"></i></button>
                            </th>
                            <th width="13%">
                                Exam
                                <button @click="printExamPage" class="btn btn-icon-only" title="Print Exam Report"><i class="pe-7s-print samp text-info"></i></button>
                                <button class="btn btn-icon-only" title="View Exam Performance Analytics"><i class="pe-7s-graph3 samp text-success"></i></button>
                            </th>
                            <th width="13%">Total</th>
                            <!-- <th width="10%" class="hidden-div">Status</th> -->
                            <th width="5%" class="hidden-div">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(res, index) in results" :key="index">
                            <td>
                                {{index + 1}}
                            </td>
                            <td>
                                <img style="width:40px"
                                class="img-fluid rounded-circle"
                                :src="res.image"
                                alt="Student Image"
                            />
                            </td>
                            <td>
                            {{res.user_id}}
                            </td>
                            <td>
                                {{res.lname}} {{res.fname}} {{res.mname}}
                            </td>
                            <td v-for="(ca,i) in JSON.parse(res.ca)" :key="i">
                                {{ca.entities | entityTotal}}
                            </td>
                            <td>
                            {{res.exam_score}}
                            </td>
                            <td>
                                {{res.exam_score | overallTotal(res.ca)}}
                            </td>
                            <!-- <td class="hidden-div">
                                <div class="ml-1 badge badge-pill badge-success badge-success"
                                :class="{ 'badge-success': res.status == 'approved',
                                            'badge-danger': res.status == 'disapproved',
                                            'badge-info': res.status == 'pending' }"> {{res.status}} </div>
                            </td> -->
                            <td class="hidden-div">
                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                    <span slot="button-content">
                                    <font-awesome-icon icon="th" />
                                    </span>
                                    <div v-if="userHasPermission('result.admin.view.scoresheet')">
                                    <inertia-link
                                        :href="'/result/client/cabreakdown/'+res.u_id+'/'+subject_teacher_details.ses_term_id"
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                    >
                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>View CA Report</span>
                                    </inertia-link>
                                    </div>
                                    <div v-if="userHasPermission('result.admin.view.scoresheet')">
                                    <inertia-link
                                        :href="'/result/client/reportsheet/'+res.u_id+'/'+subject_teacher_details.ses_term_id"
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                    >
                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>View Result</span>
                                    </inertia-link>
                                    </div>

                                    <div v-if="userHasPermission('result.admin.view.scoresheet')  && subject_teacher_details.teacher_submit ==  'no'">
                                    <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        @click="setCurrent(res); $bvModal.show('edit-score')"
                                    >
                                        <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                        <span>Edit Score</span>
                                    </button>
                                    </div>

                                </b-dropdown>
                                </div>
                            </td>
                            </tr>
                        </tbody>
                        </table>
                    </vue-easy-print>
                </div>
                <div class="text-center" v-if="subject_teacher_details.subject_teacher_id==$page.auth.user.id || userHasPermission('result.edit.vet')">
                    <button v-if="subject_teacher_details.teacher_submit ==  'no'" class="btn btn-success px-4" @click="submitScores">SUBMIT SCORES</button>
                    <button v-if="subject_teacher_details.teacher_submit ==  'yes' && subject_teacher_details.spa_publish != 'yes'" class="btn btn-warning px-4" @click="reverseSubmission">Reverse Submission</button>
                    <button v-if="subject_teacher_details.spa_publish == 'yes' && subject_teacher_details.head_of_school_publish !=  'yes'" class="btn btn-warning px-4" @click="submitScores">Re-Submit</button>
                </div>
            </div>
            <div v-if="results.length <= 0" class="alert alert-info text-center">
              <b>No Result to View</b>
            </div>
        </div>

    </div>
    <!-- view students score modal  -->
        <b-modal id="edit-score" hide-footer>
          <template v-slot:modal-title>
            Edit Score
          </template>
            <editscore :my_modal="this.$bvModal" :result="current_result" @scores-updated="getResults"/>
        </b-modal>
        <div id="printExam" style="display: none">
           <print-exam :results="results"/>
        </div>
        <div id="printCA" style="display: none">
           <print-ca :results="results" :caTypeName="caTypeName" v-if="caTypeName != ''"/>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import editscore from "../EditResult/EditUploadedScore";
import PrintExam from '@/components/App/Result/View/PrintExam'
import PrintCA from '@/components/App/Result/View/PrintCA'
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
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

import vueEasyPrint from "vue-easy-print";
export default {
  props: {
      id: String,
      sessTermId: String
  },
components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    editscore,
    "print-exam": PrintExam,
    "print-ca": PrintCA,
    'vue-easy-print' : vueEasyPrint,

  },
data(){
    return{
        loading: true,
        getSubjectLoading:false,
        sesterm:{},
        class_descriptions:{},
        class_subject:{},
        results:[],
        resultsCA:{},
        caType:{},
        subject_teacher_details: {},
        current_result:{},
        caTypeName: '',
        ses_term_id: ''
    }
},
filters: {
  //total CA
  entityTotal(ent){
    let entity = Object.entries(ent);
    let tot = 0;
    entity.forEach(e => {
       tot = tot  + Number(e[1].score);
    });
    return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';
  },

  //overall total
  overallTotal(ex,ca){
    let arr = Object.entries(JSON.parse(ca));
    let tot = 0;

    arr.forEach(a => {
      let ent = Object.entries(a[1].entities);
      ent.forEach(e => {
        tot = tot  + Number(e[1].score);
      });
    });
    let overall = tot + Number(ex);
     return (overall)?+(Math.round(overall + "e+2")  + "e-2"):'-';
  }
},
methods:{
    //set current result
  setCurrent(res) {
    this.current_result = res;
  },
  setCAType(index){
    this.caTypeName = index;
  },
    ////get student results
    getResults(url = false){
        this.loading = true;
        let uri = url ? url: "/result/admin/view/get/" + this.id + '/' + this.sessTermId;
        axios
        .get(uri)
        .then(res => {
            this.results = res.data.results;
            this.subject_teacher_details = res.data.subject_teacher_details
            this.caType = this.results ? JSON.parse(this.results[0].ca): '' ;
        })
        .catch(err => {
            // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },
    submitScores() {
        this.$swal({
            icon: "warning",
            title: "Submit Scores",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
            this.loading = true
            axios
            .post("/result/admin/uploads/scoresheet/submit", {results: this.results, subject_teacher_details: this.subject_teacher_details,
                    allocationId: this.id})
            .then(res => {
                this.$swal("Success", "Scoresheet submitted successfully. Waiting for School Portal Administrator's approval", "success");
                // toastr["success"]("Scoresheet submitted successfully. Waiting for School Portal Administrator's approval");
                this.getResults()
            })
            .catch((error) => {
                swal("Error", error.response.data.message, "error");
            })
            .finally(() => this.loading = false);
            } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
            }
      });
    },
    reverseSubmission() {
        this.$swal({
            icon: "warning",
            title: "Reverse Submitted scores",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
            this.loading = true
            axios
            .post("/result/admin/uploads/scoresheet/reverse_submit", {results: this.results, subject_teacher_details: this.subject_teacher_details,
                allocationId: this.id})
            .then(res => {
                // this.$swal("Success", "Scoresheet submitted successfully. Waiting for School Portal Administrator's approval", "success");
                toastr["success"]("Scores reversed successfully");
                this.getResults()
            })
            .catch((error) => {
                swal("Error", error.response.data.message, "error");
            })
            .finally(() => this.loading = false);
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
      });
    },
    printExamPage(){
        this.$htmlToPaper("printExam");
    },
    printCAPage(){
        this.$htmlToPaper("printCA");
    },
    printAllScore(){
        this.$refs.easyPrint.print('printAll');
    },

},
watch : {

},
mounted(){
    this.getResults();
},


}
</script>

<style>
  .samp{
    font-size: 13px;
    font-weight: 600;
  }
  @media print{
    .hidden-div{
      display: none !important;
    }
  }
</style>
