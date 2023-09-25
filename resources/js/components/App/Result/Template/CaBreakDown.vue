<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-sm-12 mt-2">
          <!-- <stats :statistics="stats" :key="componentKey"/> -->
        </div>
        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-header-tab card-header">
            <div v-if="class_descriptions.length < 3" class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                  2nd Result Template
              <span v-for="clas in class_descriptions" :key="clas.class_description_id">&nbsp; {{clas.className + ','+' '}}</span>
            </div>

            <div v-else class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
              Student Result
            </div>

            <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="caTyp">
                <button class="btn btn-primary" @click="printPage"><span class="fa fa-print mr-2"></span> Print C.A Result</button>
            </div>
          </div>

          <div class="card-body">
              <vue-easy-print tableShow ref="easyPrint">
                <div id="caPrint">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <print-header />
                            </div>
                        </div>

                        <div class="row border-top mt-4">
                            <div class="col-md-5">Name Of Student: <b> {{user.lname}} {{user.fname}} {{user.mname}} </b></div>
                            <div class="col-md-3">Student Class: <b> {{user.class_name}} {{user.arm_name | upperCase}}  </b></div>
                            <div class="col-md-3">Student ID: <b> {{user.user_id}} </b> </div> <br>

                        </div><br>
                        <div class="col-md-3 caType">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">CA Type</span>
                                </div>
                                <select class="form-control custom-select" v-model="caTyp" required @change="getCA(caTyp)">
                                    <option value="">--Select Type--</option>
                                    <option v-for="(ca,i) in caType" :key="i" :value="i">
                                        {{ca.display_name}}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="container mt-4" v-if="caTyp">
                        <div class="table-responsive">
                            <center>
                            <table class="table table-bordered">
                                <thead class="text-center">
                                    <tr>
                                        <th>#</th>
                                        <th>Subjects</th>
                                        <th v-for="(ca, i) in ca_content.entities" :key="i">{{ca.display_name}}({{ca.max_score}})</th>
                                        <th>Total ({{ca_content.max_score}})</th>
                                        <th>Percentage(100%)</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(sub, i) in subjects" :key="i">
                                        <td>{{i+1}}</td>
                                        <td>{{sub.subject_name}} </td>
                                        <td v-for="(s, i) in (sub.ca.entities)" :key="i" >
                                            {{(s.score)?roundToTwo(s.score):'-'}}
                                        </td>
                                        <td>
                                            {{(sub.ca.total)?roundToTwo(sub.ca.total):'-'}}
                                        </td>
                                        <td>
                                            {{(sub.ca.percent)?roundToTwo(sub.ca.percent):'-' }}
                                        </td>
                                        <td>
                                            {{(sub.ca.total && sub.ca.percent)?sub.ca.grade:'-'}}
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                            </center>

                                <div class="text-right mr-4">
                                <p style="color:blue; font-size:20px; font-weight:bolder;">Total Score: {{total}} </p>
                                <p style="color:blue; font-size:20px; font-weight:bolder;">Average Score: {{ roundToTwo(average) }}</p>
                                </div>
                        </div>
                    </div>

                    <div class="alert alert-info text-center" v-else>
                        <h4><b> Please Select CA type to view result</b></h4>
                    </div>
                </div>
              </vue-easy-print>
          </div>
        </div>
        <div class="container" v-if="caTyp">
            <div class="row float-right">
              <button class="btn btn-primary" @click="printPage"><span class="fa fa-print mr-2"></span> Print C.A Result</button>
            </div>
        </div>
    </div>
</template>
<script>

import Pagination from "@/AppLayouts/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from '@/components/App/UsersManager/Partials/Statistics';
import PrintHeader from '@/components/App/Academic/PrintHeaderInfo';
import HeaderBox from './HeaderBox';
import vueEasyPrint from "vue-easy-print";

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

export default {
  props:{
    user:Object,
    grades:Array,
    schoolDetails:Object,
    resultConfig:Object,
    sessTermID: String
  },
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeader,
    vueEasyPrint,

  },
  metaInfo() {
    return {
      title: "EDUTAMS - Student C.A Scores"
    };
  },

  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      sesTermAll:'',
      subschid: this.$cookies.get("current_sub_school"),
      class_descriptions:{},
      classDescName: '',
      caType:{},
      subjects:{},
      testCount : 0,
      total : 0,
      totalCourseOffered : 0,
      average : 0,
      CAs:{},
      ca_content:{},
      totalArray:[],
      totalCa : 0,
      tableRecord:[],
      resultData:[],
      regStudents:{data:[]},
      filter: {
        ca: '',
      },
      caTyp : '',
      duplicates: {},
      currentStudent: {}
    }
  },

  filters: {
    upperCase(up){
      return up.toUpperCase();
    },
    //total CA
    entityTotal(ent){
      let entity = Object.entries(ent);
      let tot = 0;
      let sum = 0;
      let s =[];
      let totarr = [];
      entity.forEach(e => {
        tot = tot  + Number(e[1].score);
      });
      return (tot > 0) ? +(Math.round(tot + "e+2")  + "e-2"): '-';
    },

    //total score obtainable
    obtainableTotal(ent){
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
        tot = tot  + Number(e[1].max_score);
      });
      return (tot > 0) ? (Math.round(tot + "e+2")  + "e-2"): '-';
    },
    //ca grade
    entityGrade(ent, grade){
      // console.log(ent)
      let entity = Object.entries(ent);
      let max_tot = 0;
      let tot = 0;
      let percent = 0;

      entity.forEach(e => {
        tot = tot  + Number(e[1].score);
      });

      entity.forEach(e => {
        max_tot = max_tot  + Number(e[1].max_score);
      });

    percent = tot / max_tot * 100;
      var test =  grade.filter(data=>{
        if(percent >= data.min_score && percent <= data.max_score){
          return data.grade;
        }
      })
      return (test[0])?test[0].grade:'-'
    },
    gradePerecnt(ent){
      let entity = Object.entries(ent);
      let max_tot = 0;
      let tot = 0;
      let percent = 0;

      entity.forEach(e => {
        tot = tot  + Number(e[1].score);
      });

      entity.forEach(e => {
        max_tot = max_tot  + Number(e[1].max_score);
      });

      percent = tot / max_tot * 100;
      return (percent)?+(Math.round(percent + "e+2")  + "e-2"):'-'
    },
  },

  methods: {
    averageTot(tot){
      this.totalArray.push(tot);
      // console.log(this.totalArray)
    },
    getGrades(score){
      var record =  this.grades.filter(grade=>{
        if(score>= grade.min_score && score <= grade.max_score){
          return grade.grade
        }
      })
      return record[0].grade;
    },
    getType(category, sessterm){
        this.loading = true;
        this.errors = [];
        axios
            .post(this.$route('result.admin.upload.marks_configuration'), {
              progId:category.programme_id,
              sessTerm: sessterm})
            .then((res) => {
                this.settings = res.data;
                this.caType = JSON.parse(this.settings[0].ca_content);
            })
            .catch((err) => {
                swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                this.loading = false;
            })
    },

    getCA(cs){
          this.loading = true;
          axios
          .get("/result/client/cabreakdown/get/courses/" + this.user.u_id+"/"+cs)
          .then((res) => {
            // console.log(res.data);
              this.subjects = res.data.courses;
              this.total = res.data.total;
              this.average = res.data.average;
              this.ca_content = res.data.ca_content;

          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      },

    // getCA(cs){
    //   this.resultData = [];
    //   var count = 0;

    //   this.average.forEach(e => {
    //     console.log(e.ca)
    //     if(e.ca != null){
    //       this.resultData[count] = e
    //       this.totalCa += Object.entries(e.ca)[0][1].total;
    //       this.resultData[count].total = Object.entries(e.ca)[0][1].total
    //       this.resultData[count].grade = Object.entries(e.ca)[0][1].grade
    //       if(Object.entries(e.ca)[0][1].entities){
    //         this.resultData[count].ca = Object.entries(e.ca)[0][1].entities
    //         this.totalCourseOffered ++;
    //       }
    //       else{
    //         this.resultData[count].ca = 1;
    //       }
    //        count ++;

    //     }
    //   });

    // //  this.entityOverallTotal(this.average);
    // //  this.entityAvgTotal(this.subjects);
    // },

    entityOverallTotal(ent){
      let tot = 0;
      let total = 0;
      let count = 0

      ent.forEach(element => {
           if(typeof(element.ca) === 'object'){
             var entitiesElement = Object.entries(element.ca)
             for(var i = 0; i < entitiesElement.length; i++){
               if(isNaN(Number(entitiesElement[i][1].score))){
                 tot += 0;
               }else{
                 tot += Number(entitiesElement[i][1].score);
               }
             }
           }
       });
      this.total = (tot)?this.roundToTwo(tot):'-';
    },

    entityAvgTotal(ent){
      console.log(ent)
      let tot = 0;
      let total = 0;
      let count = 0

       ent.forEach(element => {
           if(typeof(element.ca) === 'object'){
             var entitiesElement = Object.entries(element.ca)
             for(var i = 0; i < entitiesElement.length; i++){
                if(!isNaN(Number(entitiesElement[i][1].score))){
                 tot += Number(entitiesElement[i][1].score);
               }
             }
             count++;
           }
       });

      this.Avg = (tot/count)?this.roundToTwo(tot/count):'-';
    },
    printPage(){
        this.$refs.easyPrint.print();
    //   $('.caType').hide();
    //     this.$refs.easyPrint.print();
    //     setTimeout(function(){
    //       $('.caType').show();
    //     },2000);
    },
   roundToTwo(num) {
    return +(Math.round(num + "e+2")  + "e-2");
  }

  },

  mounted(){
    // this.getSubjects();
  //this.grades[0].session_term_id
    this.getType(this.user, this.sessTermID);
  },

}
</script>
<style scoped>

@media print{
  .caType{
    display : none !important;
  }
}

</style>
