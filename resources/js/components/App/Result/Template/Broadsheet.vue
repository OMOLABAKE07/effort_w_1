<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-sm-12 mt-2">
          <!-- <stats :statistics="stats" :key="componentKey"/> -->
        </div>
        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-header-tab card-header">
            <div v-if="classes.length < 3" class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                 Broadsheet
            </div>

            <div v-else class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
              Student Result
            </div>

            <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="filter.classId != null && filter.progId != '' && filter.sessTermId != ''">
                <button class="btn btn-primary" @click="downloadBroadsheet"><span class="fa fa-print mr-2"></span> Export Broadsheet</button>
            </div>
          </div>

          <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Session-Term</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.sessTermId" @change="sesTermChange">
                            <option value="">-- Select Term -- </option>
                            <option v-for="ses_term in sesTermAll" :key="ses_term.id"
                                :value="ses_term.id">{{ses_term.session.sesname + ' - ' + ses_term.term.term_name}}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Programme</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.progId" @change="getClasses(filter.progId);">
                            <option value="">-- Select Programme -- </option>
                            <option v-for="prog in programmes" :key="prog.id"
                                :value="prog.id">{{prog.prog_name}}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                             <span class="input-group-text" v-if="getClassesLoading == true">
                              <i class="fa fa-spinner fa-pulse fa-1x"></i>
                            </span>
                            <span class="input-group-text" v-else>Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.classId" @change="getSubject(filter.classId);">
                            <option value="">-- Select Class --</option>
                            <option v-for="(cls, index) in classes" :key="index"
                            :value="cls.id">{{cls.class_name}}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 mb-3" v-if="filter.classId != null && filter.progId != '' && filter.sessTermId != ''">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Performance</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.Performance" @change="getPerformance(filter.Performance)">
                            <option value="">-- Select Range -- </option>
                            <option value="5"> Best 5 </option>
                            <option value="10"> Best 10 </option>
                            <option value="15"> Best 15 </option>
                            <option value="20"> Best 20 </option>
                            <option value="25"> Best 25 </option>
                            <option value="30"> Best 30 </option>
                            <option value="50"> Best 50 </option>
                            <option value="100"> Best 100 </option>
                        </select>
                    </div>
                </div>
                <div v-if="filter.classId != null && filter.progId != '' && filter.sessTermId != '' && show" class="col-md-4 mb-3 ">
                    <button class="btn btn-focus" @click="getPromotionList">Recommend Promotion</button>
                </div>
                <div v-if="filter.classId != null && filter.progId != '' && filter.sessTermId != '' && show" class="col-md-4 mb-3">
                    <button class="btn btn-alternate" @click="usePromotionList">Post Recommendation </button>
                </div>
              </div>
              <div class="container-fluid" v-if="subjects.length > 0">
                    <!-- <h3 class="text-center mt-5 pt-5 mb-5">
                        TERMLY  UNIFIED EXAMINATIONS PERFORMANCE PROGRESS REPORT BROADSHEETS FOR JUNIOR SECONDARY SCHOOLS 3
                    </h3> -->
                    <div class="row border bordered-dark">
                        <div class="col-md-2 border bordered-dark">Name Of School</div>
                        <div class="col-md-10 border bordered-dark"><b>{{subschool.sub_sch_name ? subschool.sub_sch_name : subschool.sch_name}}</b></div>
                    </div>
                    <div class="row border bordered-dark">
                        <div class="col-md-1 border bordered-dark">Session</div>
                        <div class="col-md-5 border bordered-dark"><b>{{sesTerm.session.sesname}}</b></div>
                        <div class="col-md-1 border bordered-dark">Term</div>
                        <div class="col-md-5 border bordered-dark"><b>{{sesTerm.term.term_name}}</b></div>
                    </div>
                </div>
              <div class="CustomOverflow" v-if="filter.Performance == ''">

                    <div id="table-container" v-if="subjects.length > 0">

                        <div id="big">
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; padding: 0px;">
                                    <thead style="background:#ffb400cf;" >
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody style="background-color: #fc9d49; color: #ffffff; text-align: center;">
                                    <tr>
                                        <td width="40px">S/N</td>
                                        <td width="300px">Name Of Student </td>
                                        <td width="57px" style="transform: rotate(270deg);"><span >Gender</span></td>
                                    </tr>
                                    </tbody>
                            </table>
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; max-width: 167px; padding: 0px;" v-for="(s, index) in subjects" :key="index">
                                <thead style="background-color: #ffcb15;" >
                                    <tr>
                                        <th colspan="4" class="text-center"> {{s.subject_name}} </th>
                                    </tr>
                                </thead>
                                <tbody style="font-weight:bold; text-align: center; color: #000000">
                                <tr>
                                    <td width="42px" v-for="(m, index) in s.marksConfig" :key="index" :style="{backgroundColor: color_array[index] }">
                                      <span class="slant"> {{m}} </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; min-width:297px; max-width: 307px; padding: 0px;">
                                <thead style="background-color: #ffcb15;" >
                                    <tr>
                                        <th colspan="4" class="text-center"> SUMMARY </th>
                                    </tr>
                                </thead>
                                <tbody class="total" style="font-weight:bold; text-align: center; color: #000000">
                                <tr>
                                    <td width="51px"><span class="slant"> CUMM. WEIGHTED <br> AVERAGE </span></td>
                                    <td width="40px"><span class="slant"> POSITION </span></td>
                                    <td width="51px"><span class="slant"> NUMBER  <br> OF SUBJECT TAKEN </span></td>
                                    <td width="40px"><span class="slant"> REMARKS</span></td>
                                    <td width="40px"><span class="slant"> Recommendation</span></td>
                                    <td width="60px"><span class=""> Next Class</span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="contain" v-for="(r, index) in registration" :key="index">
                            <div id="big">
                                <table class="table1 pt-2 table-bordered  align-top" style="font-weight:bold; height:50px; padding: 0px;">
                                    <thead style="background:#ffb400cf;" >
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td width="45px" class="text-center">{{index+1}}</td>
                                        <!-- class="pl-3" -->
                                        <td width="298px" >{{r.lname + ' ' + r.fname + ' ' + r.mname}}</td>
                                        <!-- class="pl-4" -->
                                        <td width="57px" class="text-center"><span >{{r.sex == 'female' ? 'F' : 'M'}}</span></td>
                                    </tr>
                                    </tbody>
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; max-width:167px; min-width:167px; padding: 0px;"
                                         v-for="(s, index) in subjects" :key="index">
                                    <!-- <span v-for="(stur, index) in s.subject_registrations" :key="index"> -->
                                        <tbody style="text-align: center;" v-if="getUnregistered(r.user_id, s.subject_registrations)">
                                          <tr>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                          </tr>
                                        </tbody>
                                        <tbody style="text-align: center;" v-for="(stur, index) in s.subject_registrations" :key="index">
                                        <tr v-if="stur.user_id == r.user_id && stur.subject_id == s.id && stur.result == null">
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                        </tr>
                                        <tr v-if="stur.user_id == r.user_id && stur.subject_id == s.id && stur.result != null">
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf"> {{roundToTwo(stur.result.ca_score)}} </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf"> {{stur.result.exam_score == null ? '-' : roundToTwo(stur.result.exam_score)}} </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;"> {{roundToTwo(Number(stur.result.exam_score + stur.result.ca_score))}} </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;"> {{stur.result.gradeRep}} </td>
                                        </tr>
                                        </tbody>
                                    <!-- </span> -->
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; max-width:297px; min-width:298px; padding: 0px;">
                                  <tbody style="text-align: center; background-color: #ffcb15;">
                                    <tr>
                                        <td width="43px" style="padding-top: 15px; padding-bottom: 15px;">
                                          {{we_avg[index]}}
                                        </td>
                                        <td width="31px" style="padding-top: 15px; padding-bottom: 15px;">{{stud_position[index]}} </td>
                                        <td width="43px" style="padding-top: 15px; padding-bottom: 15px;">{{we_tot_subj[index]}}</td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;">- </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important; cursor:pointer;"
                                            v-if="r.promotion_recommendation === 'not promoted'" @click="changePromotionStatus(index, 'promoted')">
                                            <span class="input-group-text" v-if="editListLoading == true">
                                              <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                            </span>
                                            <span v-else> ❌ </span>
                                        </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important; cursor:pointer;"
                                            v-else-if="r.promotion_recommendation === 'promoted'" @click="changePromotionStatus(index, 'not promoted')">
                                            <span class="input-group-text" v-if="editListLoading == true">
                                              <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                            </span>
                                            <span v-else> ✔️ </span>
                                        </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important; cursor:pointer;"
                                            @click="changePromotionStatus(index, 'promoted')" v-else>-</td>
                                        <td width="50px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;">
                                          <select v-model="selnextclass[index]" class="form-control custom-select" v-if="r.promotion_recommendation === 'promoted'">
                                            <option v-for="c in nextClass" :key="c.id" :value="c.id">{{c.class_name}} {{c.arm_name}} </option>
                                          </select>
                                            <span v-else> - </span>
                                       </td>

                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

              </div>



              <div class="CustomOverflow" v-else>

                    <div id="table-container" v-if="subjects.length > 0">

                        <div id="big">
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; padding: 0px;">
                                    <thead style="background:#ffb400cf;" >
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody style="background-color: #fc9d49; color: #ffffff; text-align: center;">
                                    <tr>
                                        <td width="40px">S/N</td>
                                        <td width="300px">Name Of Student </td>
                                        <td width="57px" style="transform: rotate(270deg);"><span >Gender</span></td>
                                    </tr>
                                    </tbody>
                            </table>
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; max-width: 167px; padding: 0px;" v-for="(s, index) in subjects" :key="index">
                                <thead style="background-color: #ffcb15;" >
                                    <tr>
                                        <th colspan="4" class="text-center"> {{s.subject_name}} </th>
                                    </tr>
                                </thead>
                                <tbody style="font-weight:bold; text-align: center; color: #000000">
                                <tr>
                                    <td width="42px" v-for="(m, index) in s.marksConfig" :key="index" :style="{backgroundColor: color_array[index] }">
                                      <span class="slant"> {{m}} </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; max-width: 207px; padding: 0px;">
                                <thead style="background-color: #ffcb15;" >
                                    <tr>
                                        <th colspan="4" class="text-center"> SUMMARY </th>
                                    </tr>
                                </thead>
                                <tbody class="total" style="font-weight:bold; text-align: center; color: #000000">
                                <tr>
                                    <td width="51px"><span class="slant"> CUMM. WEIGHTED <br> AVERAGE </span></td>
                                    <td width="40px"><span class="slant"> POSITION </span></td>
                                    <td width="51px"><span class="slant"> NUMBER  <br> OF SUBJECT TAKEN </span></td>
                                    <td width="40px"><span class="slant"> REMARKS</span></td>
                                    <td width="40px"><span class="slant"> Recommendation</span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="contain" v-for="(r, index) in PerformanceRegister" :key="index">
                            <div id="big">
                                <table class="table1 pt-2 table-bordered  align-top" style="font-weight:bold; height:50px; padding: 0px;">
                                    <thead style="background:#ffb400cf;" >
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td width="45px" class="text-center">{{index+1}}</td>
                                        <!-- class="pl-3" -->
                                        <td width="298px" >{{r.lname + ' ' + r.fname + ' ' + r.mname}}</td>
                                        <!-- class="pl-4" -->
                                        <td width="57px" class="text-center"><span >{{r.sex == 'female' ? 'F' : 'M'}}</span></td>
                                    </tr>
                                    </tbody>
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; max-width:167px; min-width:167px; padding: 0px;"
                                         v-for="(s, index) in subjects" :key="index">
                                    <!-- <span v-for="(stur, index) in s.subject_registrations" :key="index"> -->
                                        <tbody style="text-align: center;" v-if="getUnregistered(r.user_id, s.subject_registrations)">
                                          <tr>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                          </tr>
                                        </tbody>
                                        <tbody style="text-align: center;" v-for="(stur, index) in s.subject_registrations" :key="index">
                                        <tr v-if="stur.user_id == r.user_id && stur.subject_id == s.id && stur.result == null">
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>

                                        </tr>
                                        <tr v-if="stur.user_id == r.user_id && stur.subject_id == s.id && stur.result != null">
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf"> {{roundToTwo(stur.result.ca_score)}} </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf"> {{stur.result.exam_score == null ? '-' : roundToTwo(stur.result.exam_score)}} </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;"> {{roundToTwo(Number(stur.result.exam_score + stur.result.ca_score))}} </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;"> {{stur.result.gradeRep}} </td>
                                        </tr>
                                        </tbody>
                                    <!-- </span> -->
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; max-width:207px; min-width:207px; padding: 0px;">
                                  <tbody style="text-align: center; background-color: #ffcb15;">
                                    <tr>
                                        <td width="43px" style="padding-top: 15px; padding-bottom: 15px;">
                                          {{we_avg_for_per[index]}}
                                        </td>
                                        <td width="31px" style="padding-top: 15px; padding-bottom: 15px;">{{stud_position_for_per[index]}} </td>
                                        <td width="43px" style="padding-top: 15px; padding-bottom: 15px;">{{we_tot_subj_for_per[index]}}</td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px;  background-color: #fff !important;">- </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;"
                                            v-if="r.promotion_recommendation === 'not promoted'">❌</td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;"
                                            v-else-if="r.promotion_recommendation === 'promoted'">✔️</td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;"
                                            v-else>-</td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

              </div>






          </div>
        </div>
        <div class="container" v-if="filter.ca != ''">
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
  },
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeader

  },
  metaInfo() {
    return {
      title: "EDUTAMS - Student Result"
    };
  },

  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      sesTermAll:[],
      subschid: this.$cookies.get("current_sub_school"),
      classes:{},
      classDescName: '',
      caType:{},
      allData: {},
      subjects:[],
      registration: [],
      programmes: {},
      testCount : 0,
      total : 0,
      Avg : 0,
      CAs:{},
      getClassesLoading : false,
      getSubjectLoading : false,
      editListLoading : false,
      totalArray:[],
      tableRecord:[],
      resultData:[],
      regStudents:{data:[]},
      score : [],
      we_avg:[],
      we_tot_subj:[],
      stud_position:[],
      filter: {
        search: '',
        sessTermId: '',
        classDescId: '',
        subjectId: '',
        progId: '',
        ca : '',
        Performance:'',
        classId: '',
      },
      duplicates: {},
      currentStudent: {},
      subschool: {},
      subschid: this.$cookies.get("current_sub_school"),
      sesTerm: {},
      color_array: ['#c3dfe3', '#c3dfe3', '#0ca6e8', '#0ca6e8'],
      //data for performance
      PerformanceRegister:{},
      we_tot_subj_for_per:[],
      we_avg_for_per:[],
      stud_position_for_per:[],
      show:false,
      nextClass:'',
      selnextclass:[],

    }
  },

  filters: {
    upperCase(up){
      return up.toUpperCase();
    },
    // weightedAverage(data, reg){
    //   //reg.user_id;
    //   // console.log(reg);
    //   let avrg =  data.length * data[0].obtainableScore;
    //   data.forEach((res) => {
    //     res['subject_registrations'].forEach((subj) => {
    //       // console.log(subj.result);
    //     })
    //   })
    // }


  },

  methods: {
    sesTermChange(){

    },
    getProgramme(){
      this.loading = true;
      axios
          .get('/result/admin/uploads/programme')
          .then((res) => {
            this.programmes = res.data;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    getSubject(classId){
      //show promotion button in third term only
     let val = this.sesTermAll.find(x => x.id === this.filter.sessTermId);
     val.term_id === 3 ? this.show = true : this.show = false;

        this.filter.subjectId = "";
        this.loading = true;
        axios
            .post(this.$route('result.admin.get.subjects'),this.filter)
            .then((res) => {
                this.allData = res.data;
                this.allData.classId = this.filter.classId;
                this.subjects = res.data.subject;
                this.score = res.data.marks;
                this.registration = res.data.registration;
                this.we_avg= [];
                this.we_tot_subj= [];
                this.stud_position= [];

                this.weightAverage();
                this.getNextClass();
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.loading = false;
            })
    },
    downloadBroadsheet() {
      this.loading = true;
      // if(this.filter.Performance != ''){
      //   this.allData = this.PerformanceRegister;
      // }
      axios({
          url: this.$route('result.admin.broadsheet.download'),
          method: 'post',
          data: this.allData,
          responseType: 'blob',
      }).then((response) => {
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', this.sesTerm.session.sesname + '_' + this.sesTerm.term.term_name + '_broadsheet.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
      })
      .finally(() => this.loading = false);
    },
    //recommend promotion based on scores
    getPromotionList(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/recommend', this.filter)
          .then((res) => {
            this.getSubject(this.filter.classId);
            toastr["success"](this.getMessage('SuccessMessage'), "Success");

            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    //change promotion status
    changePromotionStatus(index, status){
      let reg =this.registration[index];
      this.editListLoading = true;
      axios
          .post('/result/admin/broadsheet/promotion/edit', {reg, status})
          .then((res) => {
            this.getSubject(this.filter.classId);
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.editListLoading = false;
          })
    },

    //get next class
    getNextClass(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/next-class', this.filter)
          .then((res) => {
            this.nextClass = res.data;
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },

    //use promotion list
    usePromotionList(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/use-recommendation', {'filter':this.filter, 'nextclass':this.selnextclass, 'reg':this.registration })
          .then((res) => {
            this.getSubject(this.filter.classId);
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },

    //get broadsheet summary
    weightAverage(){
      let reg_id = '';
      let tot_score = 0;
      let tot_subj = 0;
      this.registration.forEach(reg => {
        tot_score = 0;
        tot_subj = 0;

        reg_id = reg.user_id;
        this.subjects.forEach(subj => {
          subj.subject_registrations.forEach(el => {
            if (el.user_id == reg_id) {
              if (el.result != null) {
                tot_score += el.result.totalScore;
                tot_subj += 1;

              }
            }

        });
      });
      this.we_tot_subj.push(tot_subj);
      if (tot_subj == 0) {
        tot_subj = 1;
      }
      tot_score = (tot_score/tot_subj).toFixed(2);
        this.we_avg.push(tot_score);

      });
        //get student position
        let numbers = this.we_avg;

        let positions = Object.fromEntries(
          [...numbers]
            .sort((a, b) => b - a)
            .map((num, index) => [num, index + 1])
        );

        this.stud_position  = numbers.map(num => positions[num]);

    },
    //get the result based on performance selected
    getPerformance(per){
      this.registration.forEach((reg, i) => {

        reg.position = this.stud_position[i];

      });
      this.PerformanceRegister = this.registration.filter(reg => {
        return reg.position <= per;
      })

      this.PerformanceRegister.sort((a,b) => a.position - b.position);

      this.we_avg_for_per = [];
      this.we_tot_subj_for_per = [];
      this.stud_position_for_per = [];
      this.weightAverageForPerformance();
    },
    //get broadsheet summary for performance filter
    weightAverageForPerformance(){
      //sort the perforam
      let reg_id = '';
      let tot_score = 0;
      let tot_subj = 0;
      this.PerformanceRegister.forEach(reg => {
        tot_score = 0;
        tot_subj = 0;

        reg_id = reg.user_id;
        this.subjects.forEach(subj => {
          subj.subject_registrations.forEach(el => {
            if (el.user_id == reg_id) {
              if (el.result != null) {
                tot_score += el.result.totalScore;
                tot_subj += 1;

              }
            }

        });
      });
      this.we_tot_subj_for_per.push(tot_subj);
      if (tot_subj == 0) {
        tot_subj = 1;
      }
      tot_score = (tot_score/tot_subj).toFixed(2);
        this.we_avg_for_per.push(tot_score);

      });
        //get student position
        let numbers = this.we_avg_for_per;

        let positions = Object.fromEntries(
          [...numbers]
            .sort((a, b) => b - a)
            .map((num, index) => [num, index + 1])
        );

        this.stud_position_for_per  = numbers.map(num => positions[num]);

    },
     getAllTerm(){
        this.loading = true;
        axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
          this.sesTerm = this.sesTermAll[0]
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses(id){
        this.filter.classDescId = "";
        this.getClassesLoading = true;
        axios
        .post(this.$route('result.admin.get.classes'), {progId: id})
        .then((res) => {
            this.classes = res.data;

        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    roundToTwo(num) {
      return +(Math.round(num + "e+2")  + "e-2");
    },

    getSubSchool(){
        if (this.$cookies.get("current_sub_school")) {
            this.SSLoading = true;
            axios
                .get(this.$route("app.sub-school", this.subschid))
                .then((res) => {
                    this.subschool = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.SSLoading = false;
                });
        } else {
            this.getSchool()
        }
    },
    getSchool(){
        this.SSLoading = true;
        axios
            .get(this.$route("app.school"))
            .then((res) => {
                this.subschool = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SSLoading = false;
            });
    },

    //  get student who did not register for subject
    getUnregistered(user, registrations){
      let val = false;
      let valObj = registrations.filter(function(elem){
                      if(elem.user_id == user) return elem.id;
                  });

      if(valObj.length > 0){
        val = false;
      }else{
        val = true;
      }
      return val;
    }
  },
 beforeCreate(){
      axios
        .get(this.$route('sessionterm.active'))
        .then((res) => {
            this.st_active = res.data.data.id;
            this.filter.sessTermId = res.data.data.id;
            //this.session_term = res.data.session + ' - ' + res.data.term;
        })
        .catch((err) => {
            swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
            this.loading = false;
        });
  },
  watch: {
    // 'filter.progId':function(){
    //   this.getSubjectTeacherAllocation(this.filter);
    //   this.getCaConfig();
    //   this.getClasses(this.filter.progId);
    // }
    'filter.sessTermId':function(){
      this.sesTermAll.forEach(st => {
           if(st.id == this.filter.sessTermId){
              this.sesTerm = st
           }
       });
    }
  },
  mounted(){
   this.getAllTerm();
   this.getProgramme(this.filter.progId);
   this.getSubSchool();
  },

}
</script>
<style scoped>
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
</style>
