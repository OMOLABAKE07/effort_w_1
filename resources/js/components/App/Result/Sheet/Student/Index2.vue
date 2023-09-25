<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active"><inertia-link :href="$route('result')">Result</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">View Student Reportsheet</li>
            </ol>
        </nav>  

        <div class="col-md-4 mb-3">
          <div class="input-group">
              <div class="input-group-prepend">
                  <span class="input-group-text">Session-Term</span>
              </div>
              <select class="form-control custom-select" v-model="sessTermId" @change="getStudentResult">
                  <option value="">-- Select Term -- </option>
                  <option v-for="ses_term in sesTermAll" :key="ses_term.id"
                      :value="ses_term.id">{{ses_term.session.sesname + ' - ' + ses_term.term.term_name}}
                  </option>
              </select>
          </div>
        </div> 
        <div class="alert alert-info text-center mt-5" v-if="paymentMessage != '' && paymentMessage != undefined">
          <span style="font-size: 16px;">{{paymentMessage}}</span> 
          <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link>
        </div>
        <div class="alert alert-info text-center mt-5" v-else-if="result != '' && result != undefined">
          <span style="font-size: 22px;">Third term Scores not uploaded or published yet.</span> 
          <!-- <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link> -->
        </div> 
        <div v-else>
          <div v-if="userHasPermission('result.client.reportsheet') || userHasPermission('result.admin.upload.score') || userHasPermission('result.view.commentbank')">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
           
               <template-one :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 1'"/>
               <template-two :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :weightedAverage = weighted_average :cummulativeposition= "cummulativePosition" v-if="template.result_sample == 'Sample 2'"/>
               <template-three :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :weightedAverage = weighted_average :cummulativeposition= "cummulativePosition" v-if="template.result_sample == 'Sample 3'"/>
               <template-four :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 4'"/>
               <template-five :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 5'"/>
               <template-six :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 6'"/>
               <template-seven :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 7'"/>
               <template-eight :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 8'"/>
               <template-nine :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_populationInDivision" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScoreInDivision :studentPosition= studentPositionInDivision :cummulativedivPosition = cummulativeDivPosition :weightedAverage = weighted_average :student_result="student_result" v-if="template.result_sample == 'Sample 9'"/>
               <template-ten :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_populationInDivision" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScoreInDivision :studentPosition= studentPositionInDivision :cummulativedivPosition = cummulativeDivPosition :weightedAverage = weighted_average :student_result="student_result" v-if="template.result_sample == 'Sample 10'"/>
               <template-eleven :report="reportsheet" :configuration="configuration" :user="user" :sesterm="sesterm" :grade="grade" :population="class_populationInDivision" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScoreInDivision :studentPosition= studentPositionInDivision :cummulativedivPosition = cummulativeDivPosition :weightedAverage = weighted_average :student_result="student_result" v-if="template.result_sample == 'Sample 11'"/>
          </div>
        </div>     
    </div>
  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import TemplateOne from '@/components/App/Result/Template/TemplateOne.vue';
import TemplateTwo from '@/components/App/Result/Template/TemplateTwo.vue';
import TemplateThree from '@/components/App/Result/Template/TemplateThree.vue';
import TemplateFour from '@/components/App/Result/Template/TemplateFour.vue';
import TemplateFive from '@/components/App/Result/Template/TemplateFive.vue';
import TemplateSix from '@/components/App/Result/Template/TemplateSix.vue';
import templateSeven from '@/components/App/Result/Template/TemplateSeven.vue';
import templateEight from '@/components/App/Result/Template/TemplateEight.vue';
import templateNine from '@/components/App/Result/Template/TemplateNine.vue';
import templateTen from '@/components/App/Result/Template/TemplateTen.vue';
import templateEleven from '@/components/App/Result/Template/TemplateEleven.vue';

import Trend from "vuetrend";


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
    reportsheet:{},
    configuration:{},
    user:{},
    sesterm:{},
    grade:{},
    class_population:Number,
    studentScore : Number,
    studentPosition : String,
    affectives:{},
    psychomotors:{},
    set_resumption:[],
    div_id:"",
    class_populationInDivision:Number,
    studentScoreInDivision:Number,
    studentPositionInDivision:String,
    paymentMessage: String,
    weighted_average: {},
    cummulativePosition: {},
    cummulativeDivPosition: {},
    result: String,
    student_result:Object,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    "template-one":TemplateOne,
    "template-two":TemplateTwo,
    "template-three":TemplateThree,
    "template-four":TemplateFour,
    "template-five":TemplateFive,
    "template-six":TemplateSix,
    'template-seven':templateSeven,
    'template-eight':templateEight,
    'template-nine':templateNine,
    'template-ten':templateTen,
    'template-eleven':templateEleven,
    
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result",
    subheading:
      "Score Sheet",
    icon: "vsm-icon pe-7s-map",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    template:{},
    sesTermAll: '',
    sessTermId: '',
  }},
  metaInfo() {
    return {
      title: "Result - EDUTAMS"
    };
  },

  methods: {
   getActiveTemplate(){
      this.loading = true;
        axios
        .post("/result/admin/setup/get_template",{div_id: this.div_id})
        .then((res) => {
          this.template = res.data;
          if (this.template == '' ) {
            this.template = {result_sample:'Sample 1'}
            console.log(this.template);
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllTerm(){
        this.loading = true;
        axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getStudentResult(){
      //this.loading = true;
      this.$inertia.visit("/result/client/reportsheet/" + this.user[0].id + '/' + this.sessTermId, {
        method: 'get',
        data: {},
        replace: false,
        preserveState: false,
        preserveScroll: false,
        only: [],
        headers: {},
    })
    //   axios.get("/result/client/reportsheet/" + this.$page.auth.user.id + '/' + id)
    //       .then((res) => {

    //       })
    //       .finally(() => {
    //         this.loading = false;
    //       })
    }
  },
 mounted(){
    this.getActiveTemplate(); 
    this.getAllTerm();

    eventBus.$on('weight-added', () => {
      this.getStudentResult();
    })
    // console.log(this.grade[0].division_id);
  },
  // beforeCreate(){
  //     axios
  //       .get(this.$route('sessionterm.active'))
  //       .then((res) => {
  //           //this.st_active = res.data.data.id;
  //           this.sessTermId = res.data.data.id;
  //           //this.session_term = res.data.session + ' - ' + res.data.term;
  //       })
  //       .catch((err) => {
  //           swal("Error", "Unable to fetch active session-term", "error");
  //       })
  //       .finally(() => {
  //           this.loading = false;
  //       });
  // },
  // watch: {
  //   'sessTermId':function(){
  //     this.getStudentResult(this.sessTermId);
  //   }
  // }
};
</script>
<style scoped>
  .box-div > div{
      width: 33.3%;
      min-height: 70px;
      float: left;
      /* border:1px solid black; */
  }
  .box1{
      border:1px solid black;
      border-radius: 15px 0px 0px 15px !important;
  }
  .midbox{
      border:1px solid black;
  }
  .box2{
        border:1px solid black;
        border-radius: 0px 15px 15px 0px  !important;
  }
  .align-right {
      text-align: right;
  }
</style>

