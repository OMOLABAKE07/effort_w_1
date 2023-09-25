<template>
    <div>
        <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
        <div class="broadsheet">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card" v-if="broadsheet_data && broadsheet_data.registrations.length">
                <div class="card-header">
                    <h4 class="card-title" v-if="broadsheet_data">
                        Year {{broadsheet_data.session.session_name}} Basic Education Certification Broadsheet
                    </h4>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('ogsera.bece.result.fetch') && broadsheet_data">
                        <!-- <a 
                            class="btn btn-success" 
                            target="_blank" 
                            :href="'/ogsera/bece/result/bece_dossier_data/' + sessId + '/' + school_code" >
                            <span class="fa fa-print mr-2"></span> Print Dossier
                        </a> -->

                        <button class="btn btn-primary" @click="downloadBroadsheet"><span class="fa fa-download mr-2"></span> Export Broadsheet</button>
                        <button v-if="userHasPermission('ogsera.bece.result.fetch')" type="button" class="btn btn-dark" @click="$bvModal.show('payment-history');">
                            <i class="pe-7s-map mr-2"></i> View Transaction
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter section -->
                    <div class="row" v-if="broadsheet_data" :key="render_key">
                        <div class="col-md-12">
                            <div class="card card-body">
                                <div class="row" >
                                        <div class="col-md-12">
                                            <table class="table table-bordered">
                                                <tr v-if="broadsheet_data.school">
                                                    <td colspan="2">Name of School</td>
                                                    <td class="font-weight-bold" colspan="2">{{broadsheet_data.school.school_name}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Session</td>
                                                    <td class="font-weight-bold">{{broadsheet_data.session.session_name}}</td>
                                                    <!-- <td>Term</td>
                                                    <td class="font-weight-bold">{{broadsheet_data.session_term.term.term_name}}</td> -->
                                                </tr>
                                            </table>
                                            <div >
                                                <VuePerfectScrollbar>
                                                <table class="table table-bordered table-hover">
                                                    <tr>
                                                        <td rowspan="2" style="background-color: rgba(12, 166, 232, 0.27); text-align: center; vertical-align: middle">S/N</td>
                                                        <td rowspan="2" style="background-color: rgba(12, 166, 232, 0.27); text-align: center; vertical-align: middle">Applicant Number</td>
                                                        <td rowspan="2" style="background-color: rgba(12, 166, 232, 0.27); text-align: center; vertical-align: middle"><span style="width: 500px !important">Applicant Name</span></td>
                                                        <td rowspan="2" style="background-color: rgba(12, 166, 232, 0.27); text-align: center; vertical-align: middle"><span class="slant">Gender</span></td>
                                                        <td v-for="(subject) in broadsheet_data.subjects" :key="subject.id"
                                                            style="background-color: #ffcb15; text-align: center; font-weight: 750">
                                                            {{subject.subject_name}}
                                                        </td>
                                                        <td style="background-color: #ffcb15; text-align: center; font-weight: 750" colspan="4">
                                                            SUMMARY
                                                        </td>
                                                        <!-- <td><strong>Action</strong></td> -->
                                                    </tr>
                                                    <tr>
                                                        <template v-for="(subject2, ind) in broadsheet_data.subjects.length">
                                                            <!-- <td style="background-color: #C4C4C4; vertical-align: middle; font-weight: 900; color: #111111" :key="'l_ca'+ind"><span class="slant">C.A (30)</span></td>
                                                            <td style="background-color: #C4C4C4; vertical-align: middle; font-weight: 900; color: #111111" :key="'l_ex'+ind"><span class="slant">EXAM (70)</span></td>
                                                            <td style="background-color: #0ca6e8; vertical-align: middle; font-weight: 900; color: #111111" :key="'l_tot'+ind"><span class="slant">TOTAL (100)</span></td> -->
                                                            <td class="text-center" style="background-color: #6CF34A; vertical-align: middle; font-weight: 900; color: #111111" :key="'l_gr'+ind"><span class="slant">GRADE </span></td>
                                                        </template>
                                                        <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 900; color: #111111"><span class="slant">Number of Subject Taken</span></td>
                                                        <!-- <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 900; color: #111111"><span class="slant">Remarks</span></td> -->
                                                    </tr>

                                                    <tr v-for="(reg_result, index) in broadsheet_data.registrations" :key="index">
                                                        <td>{{index +1}}</td>
                                                        <td>
                                                        <p style="margin-bottom: 2px !important">{{reg_result.applicant_no}}</p>
                                                        <p class="text-info">(LIN: <b>{{reg_result.learner_id}}</b>)</p>
                                                        </td>
                                                        <td><span style="width: 500px !important">{{reg_result.lname}} {{reg_result.fname}} {{reg_result.mname}}</span></td>
                                                        <td>{{reg_result.gender == 'Male' ? 'M' : 'F'}}</td>

                                                            <template v-for="(result, idx) in reg_result.results">
                                                                <!-- <td style="background-color: #C4C4C4; font-weight: 600; color: #333333; vertical-align: middle" :key="'ca_score'+ idx">{{result.score.ca_computed}}</td>
                                                                <td style="background-color: #C4C4C4; font-weight: 600; color: #333333; vertical-align: middle" :key="'ex_score'+ idx">{{result.score.exam_computed}}</td>
                                                                <td style="font-weight: 600; color: #333333; vertical-align: middle" :key="'to_score'+ idx">{{result.score.total_score}}</td> -->
                                                                <td class="text-info text-center" style="font-weight: 600;vertical-align: middle" :key="'grd'+ idx">{{result.score.grade}}</td>
                                                            </template>
                                                        <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.subjects_taken > 0 ? reg_result.subjects_taken : '-'}}</td>
                                                        <!-- <td style="font-weight: 600; color: #333333; vertical-align: middle">{{ '-' }}</td> -->
                                                        <td style="background-color: #ffcb15;">
                                                            <!-- <button>Print Result</button> -->
                                                            <!-- <a class="btn btn-success" target="blank" :href="'https://ogsera.ogunstate.gov.ng/api/bece/edutams_bece_dossier/'+reg_result.applicant_no+'/'+freeSub+'/'+show">
                                                                Print Result
                                                            </a> -->
                                                            <a 
                                                                class="btn btn-success" 
                                                                target="_blank" 
                                                                :href="'/ogsera/bece/result/bece_dossier_data/' + sessId + '/' + reg_result.applicant_no" >
                                                                 Print Dossier
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                                </VuePerfectScrollbar>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" v-else>
                <div class="card-body">
                    <div class="alert alert-info text-center font-weight-bold">
                        NO RECORD FOUND FOR SELECTED SESSION
                    </div>
                </div>
            </div>
        </div>
        <b-modal size="lg" id="payment-history" title="Payment history" hide-footer
            hide-header-close
            no-close-on-backdrop
        >
            <PaymentHistory :my_modal="$bvModal" @created="reload"    />
        </b-modal>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import PaymentHistory from '@/components/App/Bece/Result/PaymentHistory'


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
props: ['session', 'school_code', 'sessId', 'show', 'freeSub'],
components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    PaymentHistory
},

// layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - BECE Result Broadsheet"
    };
  },
data () {
    return {
        heading: "BECE Result Broadsheet",
        subheading:" ",
        icon: "pe-7s-note2 icon-gradient bg-happy-fisher",
        schoolcode: "",
        render_key: 0,
        loading: false,
        broadsheet_data: false,
        bece_result:{},
        school_id:''
    }
},

mounted(){
    this.getBroadsheetData()
},

methods: {
    getBroadsheetData(){
        this.render_key += 1;
        this.loading = true;
        axios.post('https://ogsera.ogunstate.gov.ng/api/ogsera/bece/result/broadsheet',{
            session_id: this.session,
            school_code: this.school_code
        })
        .then(res => {
            this.broadsheet_data = res.data
        }).catch(err =>{
            // console.log(err);
        }) .finally(() => {
            this.loading = false;
        })
    },
    downloadBroadsheet() {
      this.loading = true;
      let schoolname = this.broadsheet_data.school ? this.broadsheet_data.school.school_name : ''
      axios({
          url: this.$route('ogsera.bece.result.broadsheet.export'),
          method: 'post',
          data: {reg: this.broadsheet_data},
          responseType: 'blob',
      }).then((response) => {
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', this.broadsheet_data.session.session_name + '_' + schoolname  + '_BECE_result_broadsheet.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
      })
      .finally(() => this.loading = false);
    },
    getDossierData(){
        this.loading=true
      axios
        // .post('https://ogsera.ogunstate.gov.ng/api/ogsera/bece/edutams_bece_dossier',{
        .get("/ogsera/bece/result/bece_dossier_data/"+this.sessId+'/'+this.school_code)
        .then((res) => {
          this.bece_result = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to Result ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    reload() {
        location.reload()
    }
},

}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200&family=Rubik:wght@400&display=swap');
.broadsheet {
    font-family: 'Rubik', sans-serif !important;
}
.table1 {
    float: left!important;
    height:200px;
    border-collapse: collapse;
  }
  #table-container {
    height: 800px;
    width: 200%;
    display: inline-block;
  }
  #big {
    display: inline-block;
    width:10000px;
  }

  td,tr,th{
      padding:0px;

  }
  .table{
      padding:0px;
      margin:0px;
  }

  .slant{
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    text-transform: uppercase;
  }

  .contain{
      width:100%;
      height:50px;
      margin:-5px;
  }

    .table-bordered {
        border: 1px solid #000000 !important;
    }
    .CustomOverflow{
        overflow-x: scroll;
    }
    .total td{
      background-color: #ffcb15 !important;
    }
    .total td:last-child {
      background-color: #0ca6e8 !important;
    }

    .headcol {
        position: absolute;
        width: 5em;
        left: 0;
        top: auto;
        border-top-width: 2px;
        margin-top: -1px;
      }
      .mySpin{
        display: none;
    }
</style>
