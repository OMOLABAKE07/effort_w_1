<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Summary Sheet </li>
        </ol>
        </nav>  
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <i class="header-icon pe-7s-graph1 icon-gradient bg-plum-plate"></i>Summary Sheet  
          </div>
          <div class="card-body">            
    
            <!--========================================CONTAINER STARTS=============================================-->
            <div class="container">
                <div class="card">
                        <!--=========================HEADER SECTION STARTS====================================-->
                    <div class="card-header">
                        <!-- <h5 class="text-center pt-3">MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA.</h5><br>
                        <h5 class="text-center">DEPARTMENT OF PLANNING, RESEARCH & STATISTICS.</h5> -->
                        <h5 class="text-center">SUMMARY SHEET ON GRADE DISTRIBUTIONS.</h5>
                    </div>
                        <!--=========================HEADER SECTION ENDS====================================-->

                        <!--=========================BODY SECTION STARTS====================================-->
                    <div class="card-body shadow">
                      <div class="row">
                        <div class="col-12">
                            <print-header />
                        </div>
                      </div><br>
                        <!-- <div class="row">
                            <div class="col col-md-12"><strong>NAME OF SCHOOL: </strong> ST. ANTHONY'S GRAMMAR SCHOOL,(JNR) ESURE, IJEBU</div>
                        </div> -->
                        <div class="row mb-3">
                            <!-- <div class="col-md-9"><strong>ZONE: </strong> IJEBU-EAST</div> -->
                            <!-- <div class="col-md-12"> -->
                              <div class="col-md-4 col-12 mb-2">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text">Session Term</span>
                                    </div>
                                    <select class="custom-select form-control" v-model="filter.sessionTermID" >
                                        <option value="">-- Select Session Term --</option> 
                                        <option
                                          v-for="ses_term in sesTermAll"
                                          :key="ses_term.id"
                                          :value="ses_term.id"
                                        >
                                          {{
                                            ses_term.session.sesname + " - " + ses_term.term.term_name
                                          }}
                                        </option>
                                    </select>
                                  </div>
                                </div>
                              <div class="col-md-4 col-12 mb-2">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">CLASS</span>
                                  </div>
                                    <select class="custom-select form-control" v-model="filter.classID" @change="getSubjects(); getGrades()">
                                      <option value=""> --Select Class--</option>
                                      <option :value="cl.id" v-for="cl in classes" :key="cl.id"> {{cl.class_name}} </option>  
                                    </select>
                                  </div>
                                </div>
                                
                            <!-- </div> -->
                </div>           
                        <!--=========================TABLE STARTS====================================-->
                        <div class="container-fluid" style="overflow-x: scroll !important;">
                        <div id="table-container table-responsive-sm" style=" min-width:2000px !important; ">
        
        <div id="big" class="flex-container mt-5" v-if="filter.classID != '' && filter.sessionTermID != ''">
            <div class="left">
                <table class="table1 table-bordered text-center align-top " style="font-weight:bold; height:200px; padding: 0px;">
                    <thead>
                        <tr>
                            <th class="resp" width="100px" height="317px"><p>GRADE</p></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="gr in grades" :key="gr.id">
                            <th class="" height="49px;">{{gr.grade}} ({{gr.min_score}} - {{gr.max_score}}) </th>
                        </tr>
    
                    </tbody>
                </table>

            </div>
            
            <div v-if="filter.classID != '' && filter.sessionTermID != ''" class="right" >
                <table class="table1 pt-2 table-bordered align-top " style="font-weight:bold;  height:50px; padding: 0px;" v-for="(sum ,i) in summary" :key="i"
                    @click="breakdown(i)">
                    <thead class="">
                        <tr  height="317px">
                            <th width="40px" ><p class="tilt pr-3"> {{i}} </p></th>
                        </tr>
                    </thead>
                    <tbody v-for="(s ,k) in sum" :key="k">
                        <tr  class="text-center"  height="49px">
                        
                            <td @click="getGradeIndex(k)"> {{s}} </td>
                            
                        </tr>
                    </tbody>    
                    
                </table>
            </div> 
        </div>

      <div id="big" class="flex-container" v-if="filter.classID != '' && filter.sessionTermID != ''">
          <div class="left">
              <table class="table7 table-bordered text-center align-top" style="font-weight:bold;  padding: 0px;">
                  <thead style="background-color: red;">
                      <tr>
                          <th  width="102px" height="49px !important"><p>OUTLIER</p></th>
                      </tr>
                  </thead>
                  
              </table>
                  <!-- <tbody >
                      <tr style="background-color: red;">
                          <th class="" height="19px;"  width="100px">OUTLIER </th>
                      </tr>
                  </tbody> -->

          </div>
            
          <div v-if="filter.classID != '' && filter.sessionTermID != ''" class="right" >
              <table class="table1 pt-2 table-bordered align-top " style="font-weight:bold;  height:50px; padding: 0px;" v-for="(tt,i) in Total" :key="i">
                  <thead class="" >
                      <tr  height="49px" style="background-color: red;">
                          <th width="40px" style="text-align:center!important; vertical-align: middle!important;" ><p class="tilt1 pr-3"> 0 </p></th>
                      </tr>
                  </thead>
              </table>
          </div>
      </div>

      <div id="big" class="flex-container mb-4" v-if="filter.classID != '' && filter.sessionTermID != ''">
          <div class="left">
              <table class="table7 table-bordered text-center align-top " style="font-weight:bold;  padding: 0px;">
                  <thead >
                      <tr>
                          <th class="resp" width="100px" height="49px"><p>Total</p></th>
                      </tr>
                  </thead>
                  
                  <!-- <tbody >
                      <tr style="background-color: red;">
                          <th class="" height="19px;"  width="100px">OUTLIER </th>
                      </tr>
                  </tbody> -->
              </table>

          </div>
            
          <div v-if="filter.classID != '' && filter.sessionTermID != ''" class="right" >
              <table class="table1 pt-2 table-bordered align-top " style="font-weight:bold;  height:50px; padding: 0px;" v-for="(tt,i) in Total" :key="i">
                  <thead class="" >
                      <tr  height="49px" >
                          <th width="40px" style="text-align:center!important; vertical-align: middle!important;" ><p class="tilt1 pr-3"> {{tt}} </p></th>
                      </tr>
                  </thead> 
              </table>
          </div>
      </div>
        <!-- <table class="table-bordered text-center align-top " style="font-weight:bold; height:50px; padding: 0px;" v-if="filter.classID != '' && filter.sessionTermID != ''">
                    
                    <tbody>
                        <tr style="background-color: red;">
                            <td class="" height="49px;" width="99px">OUTLIER</td>
                            <td  width="35px" class="" height="49px;" v-for="(tt,i) in Total" :key="i">0</td>

                        </tr>
                        <tr >
                            <td  width="99px" class="" height="49px;">Total</td>
                            <td  width="35px" class="" height="49px;" v-for="(tt,i) in Total" :key="i">{{tt}}</td>
                        </tr>
                        
    
                    </tbody>
                </table> -->
                        </div> 
                        </div>

                    </div>   
                        <!--=========================BODY SECTION ENDS====================================-->       
                </div>
            </div>
            <!--========================================CONTAINER ENDS=============================================-->

          </div>
        </div>
        <!-- summary breakdown modal  -->
        <b-modal size="lg" id="summary-breakdown" hide-footer :title="'Summary Breakdown for ' + subjName + ' '+ 'Grade '+ gradeIndex+' Distribution'  " v-if="userHasPermission('bursary.instalment.create')">
          <summarybreakdown :my_modal="this.$bvModal" :subjName="subjName" :gradeIndex="gradeIndex" :filter="filter" />
        </b-modal>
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
import Trend from "vuetrend";
import PrintHeader from '@/components/App/Academic/PrintHeaderInfo';
import summarybreakdown from './SummarySheetBreakdown';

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
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    "print-header" : PrintHeader,
    summarybreakdown,

  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Summary Sheet ",
    subheading:
      "",
    icon: "vsm-icon pe-7s-graph1",
    currentTab: 'tab1',  
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    subschid: this.$cookies.get("current_sub_school"),
    classes:{},
    filter:{
      classID:"",
      sessionTermID:"",
    },
    sesTermAll:{},
    subjects:{},
    grades:{},
    summary:{},
    Total:[],
    subjName:"",
    gradeIndex:"",
  }},

  methods: {
    getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses(){
      this.loading = true;
      axios
      .get(this.$route("result.summarysheet.get.class"))
      .then(res => {
        this.classes= res.data;
        this.loading = false;
      })
      .catch(err => {
        swal("Error", "Unable to fetch classes", "error");
        this.loading = false;
      })
    },
    getSubjects(){
      this.loading = true;
      axios
      .post(this.$route("result.summarysheet.get.subject"), {filter:this.filter})
      .then(res => {
        this.subjects = res.data;
        this.loading= false;
        this.getSummarySheet();
      })
      .catch(err => {
        swal("Error", "Unable to fetch subjects", "error");
        this.loading = false;
      })
    },
    getSummarySheet(){
      this.loading = true;
      axios
      .post(this.$route("result.summarysheet.get.summary"), {filter:this.filter})
      .then(res => {
        this.summary = res.data.allGrade;
        this.Total = res.data.resTotal;
      
        this.loading = false;
      })
      .catch(err => {
        swal("Error", "Unable to get summary", "error");
        this.loading = false;
      })
      
    },
    getGrades(){
      this.loading = true;
      axios
      .post(this.$route("result.summarysheet.get.grades"), {filter:this.filter})
      .then(res => {
        this.grades = res.data;
        this.loading = false;
      })
      .catch(err => {
        swal("Error", "Unable to get summary", "error");
        this.loading = false;
      })
      
    },
    
    getGradeIndex(k){
      this.gradeIndex = k;
      
      
    },
    
    breakdown(i){
      this.subjName = i;
      this.$bvModal.show('summary-breakdown', this.subjName, this.gradeIndex);
      // console.log(this.gradeIndex);
      // console.log(this.subjName);
    },
  },
  mounted : function(){
    this.getAllTerm();
    this.getClasses();
  },   
};
</script>
<style scoped>
  /* .tilt{
    writing-mode: vertical-rl;
    transform:rotate(180deg);
  } */
  .table1 {
    float: left!important;
    height:200px;
    border-collapse: collapse;
  }
  .table7 {
    float: left!important;
    height:49px;
    border-collapse: collapse;
  }
  #table-container {
    height: 1800px;
    /* width: 200%; */
    display: inline-block;
    /* overflow-x: scroll; */
    
  }
  /* #big {
    display: inline-block;
    width:10000px;
  } */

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
  }

  .contain{
      width:100%;
      height:50px;
  }

    .flex-container {
    display: flex;
    flex-direction: row;
    
    }

  .right{
      display:inline-block;
      flex:30%;
      margin-left:-5px;
  }

  /* .left{
      display:inline-block;
      flex:70%;
    
  } */

  .tilt{
        writing-mode: vertical-rl;
        transform:rotate(180deg);
        

    }
    .tilt1{
        writing-mode: horizontal-tb;
        transform:rotate(360deg);
        

    }

    @media (max-width: 370px) {
  .flex-container {
    flex-direction: row;
  }
  #big {
    display: flex;
    padding: 0px !important;
  }

  .right{
      order:1;
      display:inline-block;
      margin-left:0px;

  }
  .left{
      order:2;
      display:inline-block;
  }

}
</style>
