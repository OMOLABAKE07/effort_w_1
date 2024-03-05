<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

        <div class="card-hover-shadow-2x mb-3 card" :key="refreshKey">
            <div class="alert alert-info text-center mt-5" v-if="paymentMessage != '' && paymentMessage != undefined">
                <span style="font-size: 16px;">{{paymentMessage}}</span>
                <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link>
            </div>
            <div v-else>
                <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                    <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
                    Student Result
                </div>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                    <span slot="button-content">
                        <font-awesome-icon icon="th" />
                    </span>
                    <div>
                        <div v-if="nomenclature != ''">
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setSelectedRegDate(0, result_data.class_teachers_comment, result_data.id); $bvModal.show('teachers-comment')"
                            v-if="userHasPermission('result.view.commentbank')"
                        >
                            <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                            <span>{{teacherNomen}}'s Comment</span>
                        </button>
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setSelectedRegDate(0, result_data.hos_comment, result_data.id); $bvModal.show('hos-comment')"
                            v-if="userHasPermission('result.view.commentbank')"
                        >
                            <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                            <span>{{adminNomen}}'s Comment</span>
                        </button>

                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setSelectedBmiData(0, bmiTable, result_data.id), $bvModal.show('bmi-params')"
                            v-if="userHasPermission('result.view.commentbank')"
                        >
                            <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                            <span>Height/Weight</span>
                        </button>

                        </div>
                        <div v-if="nomenclature == ''">
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setSelectedRegDate(0, result_data.class_teachers_comment, result_data.id); $bvModal.show('teachers-comment')"
                            v-if="userHasPermission('result.view.commentbank')"
                        >
                            <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                            <span>Class Teacher Comment</span>
                        </button>
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setSelectedRegDate(0, result_data.hos_comment, result_data.id); $bvModal.show('hos-comment')"
                            v-if="userHasPermission('result.view.commentbank')"
                        >
                            <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                            <span>Head of School Comment</span>
                        </button>
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setSelectedBmiData(0, bmiTable, result_data.id), $bvModal.show('bmi-params')"
                        >
                            <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                            <span>Height/Weight</span>
                        </button>
                        </div>

                        <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="printDemo"
                        >
                        <i class="pe-7s-print icon-gradient bg-grow-early mr-2"></i>
                        <span>Print Reportsheet</span>
                        </button>
                    </div>
                    </b-dropdown>
                </div>

                <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <button class="btn btn-primary"  @click="printDemo"><span class="fa fa-print mr-2"></span> Print Reportsheet</button>
                    </div>
                </div> -->
                </div>
                <!-- @click="printPage" -->
                <div class="card-body " id="reportCard">
                <vue-easy-print tableShow ref="easyPrint">
                    <div class="container p-4">

                        <div class="row d-flex justify-content-center m-4">
                            <div class="col-12">
                              <print-header :isVerification="isVerification" :sub_school_id = sub_school_id :registration_id = "registration_id"  />
                            </div>
                        </div>

                        <div v-if="weightedAverage == ''">
                        <header-box :userData="result_data" :population="armPopulation"/>
                        </div>
                        <div v-else>
                        <header-box :user="user" :sesterm="sesterm" :population="population" />
                        </div>
                        <div style="clear:both;"></div>

                        <p id="one" class="text-center mt-3 mb-2" style="font-weight:bold">END OF TERM REPORT</p>

                        <strong>Student ID: </strong> ({{result_data.users.user_id}})


                        <div class="row mr-2 ml-2">
                            <table class="table table-bordered"  style=" border:2px solid; margin-bottom:10px;">
                                <!-- <thead>

                                </thead> -->
                                <tbody >
                                    <tr>
                                        <td width="10%">Beginning Of Term Weight:</td>
                                        <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.startTermWeight : ''}}</td>
                                        <td width="15%">End Of Term Weight:</td>
                                        <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.endTermWeight : ''}}</td>

                                        <td width="10%">Cleanliness Rating:</td>
                                        <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.cleanliness : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td width="10%">Beginning Of Term Height:</td>
                                        <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.startTermHeight : ''}}</td>

                                        <td width="15%">End Of Term Height:</td>
                                        <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.endTermHeight : ''}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row pt-2">
                            <div class="col-12 text-center">
                                <p id="two" style="font-weight: bold; " > CLASS TEACHER:</p>
                                <!-- <span style="border:none; border-bottom:2px solid black; display:inline-block; width:100%;"></span> -->
                            </div>
                        </div>

                        <div class="row">
                        <div class="col-md-8 col-8">
                            <div class="row mr-2 ml-2">
                                <table class="table table-bordered"  style=" border:1px solid; margin-bottom:10px;">
                                    <thead style=" border:1px solid">
                                        <tr style=" " >
                                            <th width="30%" scope="col" >SUBJECTS</th>
                                            <th width="70%" scope="col">TEACHER'S REMARKS</th>
                                            <th  scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(r, index) in studentSubjects" :key="r.id" style=" border:1px solid; border-top:1px solid;">
                                        <th  scope="col">{{r.subject_name}}</th>
                                            <td  class=" " scope="col">{{r.teachers_remarks}}</td>
                                            <td class="border-left" v-if="userHasPermission('result.view.commentbank')">
                                                <span @click="getSubjectDetails(r)" class="vsm-icon pe-7s-note promo size">
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                                <div class="row mt-4 mr-2 ml-2 pt-1" style=" border:2px solid; margin-bottom:5px;">
                                <div class="col-md-12 ">
                                    <div class="row">
                                        <div class="col-md-5 text-bold">Comment / Observation:</div>

                                    </div>
                                </div>
                                <table  style="width:100%; margin-bottom:5px;">
                                        <tr>
                                            <td v-if="nomenclature == ''">
                                                <h6><u> Class teacher's Comment</u></h6>
                                                <p>{{result_data.class_teachers_comment}}
                                                <h6><u> Head of School's Comment</u></h6>
                                                <p>{{result_data.hos_comment}}</p>
                                            </td>

                                            <td v-if="nomenclature != ''">
                                            <h6><u> {{adminNomen}}'s Comment</u></h6>
                                                <p>{{result_data.hos_comment}}</p>

                                                <h6><u> {{teacherNomen}}'s Comment</u></h6>
                                                <p>{{result_data.class_teachers_comment}}</p>
                                            </td>
                                        </tr>
                                    </table>
                            </div>

                            <div class="box1 mt-2 m-2">
                                <table class="table table-sm">
                                        <tr>
                                            <td>This Term Ends</td>
                                            <th class="align-right">{{school_date.closing_date}}</th>
                                        </tr>
                                        <tr>
                                            <td>Next Term Begins</td>
                                            <th class="align-right">{{school_date.resumption_date}}</th>
                                        </tr>
                                        <tr>
                                            <td>Boarding Resumption Date</td>
                                            <th class="align-right">{{school_date.boarding_resumption_date}}</th>
                                        </tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-4 col-4">
                            <div class="affect-domain ">
                            <p>Affective Domain</p>
                            <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                                <tr>
                                    <td rowspan="2">
                                        Behaviours
                                    </td>
                                    <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
                                </tr>
                                <tr class="inner">
                                    <td>5</td>
                                    <td>4</td>
                                    <td>3</td>
                                    <td>2</td>
                                    <td>1</td>
                                </tr>
                                <tr class="inner" v-for="(value,key) in affective" :key="key">
                                    <td>{{key}}</td>
                                    <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                </tr>
                            </table>

                            <p>Psychomotor Domain</p>
                            <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                                <tr>
                                    <td rowspan="2">
                                        Skills
                                    </td>
                                    <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
                                </tr>
                                <tr class="inner">
                                    <td>5</td>
                                    <td>4</td>
                                    <td>3</td>
                                    <td>2</td>
                                    <td>1</td>
                                </tr>
                                <tr class="inner" v-for="(value,key) in psychomotor" :key="key">
                                    <td>{{key}}</td>
                                    <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                    <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                </tr>
                            </table>

                            <div class="box1" style="padding: 5px">
                                <div v-if="nomenclature[0].signature != null">
                                    <img :src="nomenclature[0].signature" class="img-fluid" alt="Head of School's Signature" height="100">
                                </div>
                                <div style="border-top: 1px solid black; padding: 0px 5px">
                                    <p v-if="nomenclature == ''"><b>Head of School's Signature</b></p>
                                    <p v-if="nomenclature != ''"><b>{{adminNomen}}'s Signature</b></p>
                                </div>
                                <div class="mt-4" style="font-size: 14px">
                                    {{school_date.closing_date}}
                                </div>
                                <div style="border-top: 1px solid black; padding: 0px 5px">
                                    <p><b>Date</b></p>
                                </div>
                            </div>
                        </div>
                        </div>
                        </div>

                    </div>
                </vue-easy-print>
                </div>
            </div>

         <!-- class teacher comment modal  -->
        <b-modal id="teachers-comment" hide-footer title="Teacher Comment" >
          <teachComment @teacher_comment_added="showAdded"  :my_modal="this.$bvModal" :registration="selected_reg_data" />
        </b-modal>

        <!-- School Head comment modal  -->
        <b-modal id="hos-comment" hide-footer title="School Head Comment" >
          <HosComment @hos_comment_added="showAdded"  :my_modal="this.$bvModal" :registration="selected_reg_data" />
        </b-modal>

        <!-- Techer's remark modal -->
        <b-modal id="teachers-remarks" hide-footer title="Teacher's Remarks" >
            <teachersRemarks :my_modal="this.$bvModal" :regID="result_data.id" :user="result_data.users" :session_term="result_data.session_term" :student_course_reg="subjectDetails" @TeacherRemarksDeleted="getStudentSubjects()" />
        </b-modal>

        <!-- Height and weight Modal-->
        <b-modal id="bmi-params" hide-footer title="BMI parameters">
          <heightWeight :my_modal="this.$bvModal" :registration="selected_bmi_data" @weight-added="showAdded"/>
        </b-modal>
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
import PrintHeader from '@/components/App/Result/Template/PrintHeader/PrintHeaderInfo';
import HeaderBox from './HeaderBox';
import vueEasyPrint from "vue-easy-print";
import teachComment from "./TeacherComment"
import HosComment from './AdminComment'
import classTeachersRemarks from "./ClassTeachersRemarks"
import heightWeight from "./HeightWeight"
import teachersRemarks from "./TeachersRemarks"
import { Inertia } from '@inertiajs/inertia'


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
  props: ['registration_id', 'isVerification', 'sub_school_id'],
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeader,
    'vue-easy-print' : vueEasyPrint,
    HosComment,
    teachComment,
    classTeachersRemarks,
    heightWeight,
    teachersRemarks
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Student Reportsheet"
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      ca_scores: {},
      totalMark : 0,
      studentMark : 0,
      studentAverage : 0,
      studentPos : '',
      totalStudentScore: '',
      nomenclature:[],
      teacherNomen:"",
      adminNomen:"",
      max_obtainable_score:'',
      obtained_score:'',
      obtained_third_point:0,
      date:moment().format('DD-MM-YYYY'),
      totalAnnualStudentScore:'',
      termHeaders: '',
      annualStudentAverage: 0,
      nextclassname:'',
      refreshKey: 0,

      tests:{},
      result_data: {},
      grouped_subject: {},
      affective:{},
      psychomotor:{},
      school_date: [],
      armPopulation: null,
      classPopulation: null,
      bmiTable:{},
      weightedAverage: '',
      user: {},
      configuration: {},
      report: {},
      grade: {},
      studentSubjects:{},
      subjectDetails : {},
      selected_reg_data :{},
      selected_bmi_data: {},
      paymentMessage: '',
    }
  },
  methods: {
    async getResultData(){
        this.loading = true;
        const url = this.isVerification == 'yes' ? '/result/client/dossier/verify/student_result/' + this.$page.tenant.id + '/' + this.$page.registration[0].sub_school_id :
                            '/result/client/dossier/student_result'
        await axios.post(url, {registration_id: this.registration_id})
        .then((res) => {
          if(res.data.status){
            this.result_data = res.data.reportsheet;
            this.user = res.data.reportsheet.users;
            this.report = res.data.reportsheet.subjects
            this.grouped_subject = res.data.grouped_subject_result;
            this.tests = Object.entries(JSON.parse(res.data.configuration.ca_content));
            this.affective = res.data.affectives;
            this.psychomotor = res.data.psychomotors;
            this.school_date = res.data.set_resumption;
            this.armPopulation = res.data.class_population;
            this.classPopulation = res.data.class_populationInDivision;
            this.weightedAverage = res.data.weighted_average;
            this.configuration = res.data.configuration;
            this.grade = res.data.grade;
            this.paymentMessage = res.data.reportsheet.payment_message
            this.nomenclature = res.data.nomenclature;
            this.adminNomen = this.nomenclature[0].position_name;
            this.teacherNomen = this.nomenclature[1].position_name;

            if(!res.data.bmi_params) {
                this.bmiTable = {
                    "startTermWeight": null,
                    "endTermWeight": null,
                    "startTermHeight": null,
                    "endTermHeight": null,
                    "cleanliness": null
                }
            }else {
                this.bmiTable = res.data.bmi_params;
            }

            this.getStudentSubjects(res.data.reportsheet.user_id, res.data.reportsheet.session_term_id)
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
            this.loading = false;
        });
    },
    getnextclass(){
      this.loading = true;
      // axios
      // .post(this.$route("result.reportsheet.next_class"), {classname:this.user[0].class_name, div_id:this.user[0].division_id})
      const url = this.isVerification == 'yes' ? '/reportsheet/verify/next-class/' + this.$page.tenant.id + '/' + this.$page.registration[0].sub_school_id :
                            this.$route('result.reportsheet.next_class')
            axios
            .post(url, {classname:classname, div_id:this.user[0].division_id})
      .then(res => {
        this.nextclassname = res.data;
      this.loading = false;

      })
      .catch(err => {

      this.loading = false;
      })
    },

    getStudentSubjects(user_id, session_term_id){
        axios.post(this.$route("student.subject.show"),{user_id, session_term_id})
        .then(res => {
              this.studentSubjects = res.data.studentSubjects;
              console.log(this.studentSubjects, 2222);
                // toastr.error(res.data.mssg)
            }).finally(() => this.loading = false);

    },

    getSubjectDetails(r){
      this.$bvModal.show("teachers-remarks");
      this.subjectDetails= r;
    },

    setSelectedRegDate(index, prev_comment, regid){
      this.selected_reg_data = {index, prev_comment, regid}
    },

    setSelectedBmiData(index, bmi_params, regid){
      this.selected_bmi_data = {index, bmi_params, regid}
    },

    addClassTeacherRemarks() {
            this.loading = true;
            let payload = new FormData;
            payload.append("remarks", this.sorted_arr[0].teachers_remarks);
            payload.append("user_id", this.result_data.users.id);
            payload.append("student_course_reg_id", this.subjects[0].id);
            payload.append("session_term_id", this.result_data.session_term.id);

            axios.post('/result/admin/saveSubjectRemarks', payload)

            this.closeMe();
            this.$inertia.reload(this.$route("result.client.reportsheet"))

            .then(res => {

                if(res.status == 201){
                    toastr.success(res.data.mssg)

                    return;
                }
                // toastr.error(res.data.mssg)
            }).finally(() => this.loading = false);
    },
    showAdded() {
        this.getResultData()
        this.refreshKey += 1
    },
    printPage(){
      this.$htmlToPaper('reportCard');
    },
    printDemo(){
      this.$refs.easyPrint.print();
    },
    getStudentTotalFromFront(){
      var totalScore = 0
      this.report.forEach(element => {
          let caScore = Object.values(element.ca);
          let reducer = caScore.reduce((accumulator, item) => {
            return accumulator + item;
          });
          if(!isNaN(reducer)){
            totalScore += Number(reducer)
            totalScore += (element.exam_score == null)?0:element.exam_score
          }
      });
      this.totalStudentScore = totalScore;
    },
    getStudentAnnualTotalFromFront(){
      var totalScore = 0
      this.report.forEach((element, index) => {
        let first = 0;
        let second = 0;
        let third = 0;

        if(this.weightedAverage.first_term.length > 0){
          let subject_average = this.weightedAverage.first_term[index].subject_average == '-' ? 0 : this.weightedAverage.first_term[index].subject_average;
          first = subject_average;
        }
        if(this.weightedAverage.second_term.length > 0){
          let subject_average2 = this.weightedAverage.second_term[index].subject_average == '-' ? 0 : this.weightedAverage.second_term[index].subject_average;
          second = subject_average2;
        }
        if(this.weightedAverage.third_term.length > 0){
          let subject_average3 = this.weightedAverage.third_term[index].subject_average == '-' ? 0 : this.weightedAverage.third_term[index].subject_average;
          third = subject_average3;
        }
        let annual_score = first + second + third;
        annual_score = Math.round(annual_score);
        totalScore += annual_score;
      });
      this.totalAnnualStudentScore = totalScore;
      this.annualStudentAverage = this.roundToTwo(totalScore/(this.report.length * 100));
    },
    totalObtainableMarks(){
      this.totalMark = this.report.length*100;
      this.report.forEach(element=>{
        if(element.status){
          let caScore = 0;
          if(element.ca.length > 0){
            caScore= Object.values(element.ca).reduce(function(total, currentValue){
                return total + currentValue;
              });
          }
          this.studentMark += (caScore+Number(element.exam_score))
        }
      });
      this.studentAverage = this.roundToTwo(this.studentMark/this.report.length)
    },
    roundToTwo(num) {
      return +(Math.round(num + "e+2")  + "e-2");
    },

    roundToWhole(num) {
      if(num !== '-'){
        return Math.round(num);
      }else{
        return '-';
      }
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
    return +(Math.round(tot + "e+2")  + "e-2");
  },

  CATotal(ca){
      let sum = null;
      if(ca.length == 0){
          sum ='-';
      }else{
            var caTotal = Object.values(ca);
              sum = caTotal.reduce(function (accumulator, current) {
                  return accumulator + current;
              });
      }

      if(isNaN(sum)){
          sum ='-';
      }
      // return (sum == '--' || sum=='-')?'-':+(Math.round(sum + "e+2")  + "e-2");
      return (sum == '--' || sum=='-')?'-':+(Math.round(sum));
  },

  //overall total
  overallTotal(ex,ca){
      let sum = null;
      if(ca.length == 0){
          sum ='-';
      }else{
          var caTotal = Object.values(ca);
          sum = caTotal.reduce(function (accumulator, current) {
              return accumulator + current;
          });
      }
      if(isNaN(sum)){
          sum ='-';
      }
      // return (sum == '--' || sum=='-')?'-':+(Math.round((sum+ex) + "e+2")  + "e-2");
      return (sum == '--' || sum=='-')?'-':+(Math.round((sum+ex)));
  },

  getGrade(ex,ca,grade){
      let sum = null;
      if(ca.length > 0) {
        var caTotal = Object.values(ca);
        sum = caTotal.reduce(function (accumulator, current) {
              return accumulator + current;
          });
      }

      var overall = (sum == '--' || sum=='-')?'-':sum+ex;

        var test =  grade.filter(data=>{
          if(overall >= data.min_score && overall <= data.max_score){
            return data.grade;
          }
        })
        return (test[0])?test[0].grade:'-'
  },

  getRemark(ex,ca,grade){
      let sum = null;
      if(ca.length >0) {
        var caTotal = Object.values(ca);
        sum = caTotal.reduce(function (accumulator, current) {
              return accumulator + current;
          });
      }
      var overall = (sum == '--')?'-':sum+ex;

        var test =  grade.filter(data=>{
          if(overall >= data.min_score && overall <= data.max_score){
            return data.grade;
          }
        })
        return (test[0])?test[0].remark:'-'
  },

  getAnnualScore(terms, index){
    let first = 0;
    let second = 0;
    let third = 0;

    if(terms.first_term.length > 0){
      let subject_average = terms.first_term[index].subject_average == '-' ? 0 : terms.first_term[index].subject_average;
      first = subject_average;
    }
    if(terms.second_term.length > 0){
      let subject_average2 = terms.second_term[index].subject_average == '-' ? 0 : terms.second_term[index].subject_average;
      second = subject_average2;
    }
    if(terms.third_term.length > 0){
      let subject_average3 = terms.third_term[index].subject_average == '-' ? 0 : terms.third_term[index].subject_average;
      third = subject_average3;
    }
    let annual_score = first + second + third;
    return Math.round(annual_score) == 0 ? '-' : Math.round(annual_score);
  },

  getAnnualGrade(terms, index, grade){
    let first = 0;
    let second = 0;
    let third = 0;

    if(terms.first_term.length > 0){
      let subject_average = terms.first_term[index].subject_average == '-' ? 0 : terms.first_term[index].subject_average;
      first = subject_average;
    }
    if(terms.second_term.length > 0){
      let subject_average2 = terms.second_term[index].subject_average == '-' ? 0 : terms.second_term[index].subject_average;
      second = subject_average2;
    }
    if(terms.third_term.length > 0){
      let subject_average3 = terms.third_term[index].subject_average == '-' ? 0 : terms.third_term[index].subject_average;
      third = subject_average3;
    }
    let annual_score = first + second + third;
    var test =  grade.filter(data=>{
      if(annual_score >= data.min_score && annual_score <= data.max_score){
        return data.grade;
      }
    })
    if (annual_score == 0){
      return '-'
    }else{
      return (test[0])?test[0].grade:'-'
    }
  },

  getAnnualGradeRemark(terms, index, grade){
    let first = 0;
    let second = 0;
    let third = 0;

    if(terms.first_term.length > 0){
      let subject_average = terms.first_term[index].subject_average == '-' ? 0 : terms.first_term[index].subject_average;
      first = subject_average;
    }
    if(terms.second_term.length > 0){
      let subject_average2 = terms.second_term[index].subject_average == '-' ? 0 : terms.second_term[index].subject_average;
      second = subject_average2;
    }
    if(terms.third_term.length > 0){
      let subject_average3 = terms.third_term[index].subject_average == '-' ? 0 : terms.third_term[index].subject_average;
      third = subject_average3;
    }
    let annual_score = first + second + third;
    var test =  grade.filter(data=>{
      if(annual_score >= data.min_score && annual_score <= data.max_score){
        return data.grade;
      }
    })
    if (annual_score == 0){
      return '-'
    }else{
      return (test[0])?test[0].remark:'-'
    }
  },
  getHighest(position, index){
    let highest = Object.values(position.highest);
    return highest[index] == 0 ? '-' : +Math.round(highest[index]);
  },

  getLowest(position, index){
    let highest = Object.values(position.lowest);
    return highest[index] == 0 ? '-' : +Math.round(highest[index]);
  },

  getSubjectPosition(positionData, index){
    let position = Object.values(positionData.position);
    let highest = Object.values(positionData.highest);
    return highest[index] == 0 ? '-' : position[index];
  },
},
  mounted(){
    this.getResultData();
    // this.getBmiComments();
    // this.totalObtainableMarks();
    // this.getStudentTotalFromFront();
    // this.maxObtainablePoint();
    // this.ObtainedPoint();
    // this.ObtainedPointThirdTerm();
    // this.getStudentAnnualTotalFromFront();
    // this.getnextclass();

    // console.log(this.weightedAverage);
    // if(this.configuration.term_percentage != null){
    //   this.termHeaders = JSON.parse(this.configuration.term_percentage);
    // }
  },
}
</script>
<style scoped>
  .profile{
    color: #16181b !important;
  }
  .profile:hover{
    text-decoration: none !important;
  }
  .img{
    width: 40px;
    height: 40px;
  }

  .align-right {
      text-align: right;
  }
  .divBody {
    display: flex;
    justify-content: space-between;
  }
  .cog-domain{
     flex:3;
     margin: 3px;
  }
  .cog-domain > p{
    border-radius: 6px 6px 0px 0px;
    border:2px solid;
    padding: 10px;
    margin:0px;
  }
  .affect-domain{
      flex:1;
      margin: 3px;
  }
  .affect-domain > p{
        border-radius: 6px 6px 0px 0px;
        border:2px solid;
        padding: 10px;
        margin:0px;
  }
  .rotate{
     writing-mode: vertical-rl;
     transform: rotateZ(180deg);
     white-space: nowrap;
     text-align: center;
  }
  .inner >td{
      border: 2px solid;
  }
  .keys-promotion{
    display: flex;
    justify-content: space-between;
  }
  .keys{
      flex:1;
      margin: 3px;
  }
  .promotion{
      flex:1;
       margin: 3px;
  }
  .box1{
      border:2px solid black;
      margin-bottom:10px;
      border-radius: 8px  !important;
  }
  .table, tr, th,td {
      border: none;
  }
  td{
    padding-left: 8px;
  }

  .size{
    font-size: 15px;
  }
  @media print{
    .promo{
      display: none;
    }
    .border-left{
      border-left:none;
    }
  }

</style>
