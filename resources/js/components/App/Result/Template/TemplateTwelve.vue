<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" v-if="type != 'no-header'"/>
        <div class="card-hover-shadow-2x mb-3 card" v-if="result_data.spa_publish == 'yes' && result_data.head_of_school_publish == 'yes'">
            <div class="alert alert-info text-center mt-5" v-if="paymentMessage != '' && paymentMessage != undefined">
                <span style="font-size: 16px;">{{paymentMessage}}</span>
                <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link>
            </div>
            <div v-else>
                <div class="card-header-tab card-header" v-if="type != 'no-header'">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                    <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
                    Student Result
                    </div>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                    <!-- <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                        <font-awesome-icon icon="th" />
                        </span>
                        <div>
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
                    </b-dropdown> -->
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item btn-sm btn-alternate"
                            @click="printDemo"
                        >
                            <i class="pe-7s-print icon-gradient bg-grow-early mr-2"></i>
                            <span>Print Reportsheet</span>
                        </button>
                    </div>

                </div>
                <!-- @click="printPage" -->
                <div class="card-body m-4" id="reportCard">
                    <vue-easy-print tableShow ref="easyPrint">
                    <div class="row">
                        <div class="col-12">
                            <print-header :isVerification="isVerification" :sub_school_id = sub_school_id :registration_id = "registration_id" />
                        </div>
                    </div>
                    <div v-if="weightedAverage == ''">
                        <header-box :userData="result_data" :population="classPopulation"  :type="'noClassDesc'"/>
                    </div>

                    <table class="table table-bordered mr-1 ml-1"  style=" border:2px solid; margin-bottom:10px;">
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

                    <div style="clear:both;"></div>
                    <span v-if="result_data"><strong>Student ID: </strong> ({{result_data.users.user_id}})</span>
                    <div>
                        <div class="divBody">
                            <div class="cog-domain ">
                                <p>Cognitive Domain</p>
                                <table style="width:100%; border:2px solid; margin-bottom:10px;">
                                    <tr class="inner">
                                        <td style="width:30%; vertical-align:bottom;">Subject</td>
                                        <!-- <td>
                                        <center><p class="rotate text-center">Test</p></center>
                                        </td>
                                        <td>
                                        <center><p class="rotate text-center">Exam</p></center>
                                        </td>
                                        <td>
                                        <center><p class="rotate text-center">Total</p></center>
                                        </td>
                                        <td>
                                        <center><p class="rotate text-center">Class Average</p></center>
                                        </td>
                                        <td>
                                        <center><p class="rotate text-center">Teacher's Remarks</p></center>
                                        </td> -->
                                        <td style="width:10%;">
                                        <center><p  class="rotate text-center">Test ({{configuration.ca_max_score}}%)</p></center>
                                        </td>
                                        <td style="width:10%;">
                                        <center><p class="rotate text-center">Exam ({{configuration.exam_max_score}}%)</p></center>
                                        </td>
                                        <td style="width:10%;">
                                        <center><p class="rotate text-center">Total(100%)</p></center>
                                        </td>
                                        <td style="width:10%;">
                                        <center><p class="rotate text-center">Class Average</p></center>
                                        </td>
                                        <td>
                                        <center><p class="rotate text-center" >Teacher's Remarks</p></center>
                                        </td>
                                        <template v-if="result_data.session_term.term_id == 3">
                                            <td>
                                                <center>
                                                    <p class="rotate text-center">
                                                        {{configuration.term_percentage == null ? '1st Term score (100%)' : '1st Term score (' +termHeaders.first_term + '%)'}}
                                                    </p>
                                                </center>
                                            </td>
                                            <td>
                                                <center>
                                                    <p class="rotate text-center">
                                                        {{configuration.term_percentage == null ? '2nd Term score (100%)' : '2nd Term score (' +termHeaders.second_term + '%)'}}
                                                    </p>
                                                </center>
                                            </td>
                                            <td>
                                                <center>
                                                    <p class="rotate text-center">
                                                        {{configuration.term_percentage == null ? '3rd Term score (100%)' : '3rd Term score (' +termHeaders.third_term + '%)'}}
                                                    </p>
                                                </center>
                                            </td>
                                            <td>
                                                <center><p class="rotate text-center">Weighted Annual Score(100%)</p></center>
                                            </td>
                                        </template>
                                        <!-- <td>
                                        <center><p class="rotate text-center" style="right:-30px;">Highest Class Score</p></center>
                                        </td> -->
                                        <!-- <td>
                                        <center><p class="rotate text-center" style="right:-30px;">Lowest Class Score</p></center>
                                        </td> -->
                                        <!-- <td>
                                        <center><p class="rotate text-center">Subject Position</p></center>
                                        </td> -->
                                        <!-- <td>
                                        <center><p class="rotate text-center" style="right:-3px;">Grade</p></center>
                                        </td> -->
                                        <!-- <td style="vertical-align: bottom;">
                                        <center><p>Grade Remark</p></center>
                                        </td> -->
                                    </tr>
                                    <tr class="inner" v-for="(r, index) in report" :key="r.id">
                                        <td class="text-uppercase">{{r.subject.subject_name}}</td>
                                        <td class="text-center">{{r.result.ca_total}}</td>
                                        <td class="text-center">{{(r.result.exam_score)?roundToWhole(r.result.exam_score):'-'}}</td>
                                        <td class="text-center">
                                            <span :class="{'text-danger':r.result.color}">{{r.result.overall_total ? roundToWhole(r.result.overall_total):'-'}}</span>
                                        </td>
                                        <!-- <span > -->
                                            <td class="text-center" >
                                                {{r.result.classAverage}}
                                            </td>
                                        <!-- </span> -->
                                        <td >
                                            {{r.result.remark}}
                                        </td>
                                        <template v-if="result_data.session_term.term_id == 3">
                                            <td class="text-center">{{r.result.first_term_score ? roundToWhole(r.result.first_term_score):'-'}}</td>
                                            <td class="text-center">{{r.result.second_term_score ? roundToWhole(r.result.second_term_score):'-'}}</td>
                                            <td class="text-center">{{r.result.third_term_score ? roundToWhole(r.result.third_term_score):'-'}}</td>
                                            <td class="text-center">{{r.result.overall_third_term_total ? roundToWhole(r.result.overall_third_term_total):'-'}}</td>
                                        </template>
                                        <!-- <td class="text-center">
                                            <span>{{r.result.highestInDiv==0 || r.result.highestInDiv==null?'-':roundToWhole(r.result.highestInDiv)}}</span>
                                        </td> -->
                                        <!-- <td class="text-center">
                                            <span> {{r.result.lowestInDiv==0 || r.result.lowestInDiv==null?'-':roundToWhole(r.result.lowestInDiv)}} </span>
                                        </td> -->
                                        <!-- <td class="text-center">
                                            <span> {{result_data.session_term.term_id == 3 ? r.result.third_term_class_pos : r.result.class_pos}}</span>
                                        </td> -->
                                        <!-- <td class="text-center">{{r.unit}}</td> -->
                                        <!-- <td class="text-center" ><span :class="{'text-danger':r.result.color}"> {{r.result.grade}}</span></td> -->
                                        <!-- <td class="text-center"><span :class="{'text-danger':r.result.color}">{{r.exam_score | getPoint(r.ca,grade)}} </span></td> -->
                                        <!-- <td class="text-center"><span :class="{'text-danger':r.result.color}">{{r.result.remark}} </span> </td> -->
                                    </tr>
                                    <tbody v-if="grouped_subject">
                                        <tr class="inner" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                            <td class="text-uppercase">{{grp.subject_name}}</td>
                                            <td class="text-center">{{grp.ca_total}}</td>
                                            <td class="text-center">{{(grp.exam_score)?roundToWhole(grp.exam_score):'-'}}</td>
                                            <td class="text-center">
                                                <span :class="{'text-danger':grp.color}">{{grp.overall_total ? roundToWhole(grp.overall_total):'-'}}</span>
                                            </td>
                                            <td class="text-center" >
                                                {{grp.classAverage}}
                                            </td>
                                            <td class="text-center"><span :class="{'text-danger':grp.color}">{{grp.remark}} </span> </td>
                                            <template v-if="result_data.session_term.term_id == 3">
                                                <td class="text-center">{{grp.first_term_score ? roundToWhole(grp.first_term_score):'-'}}</td>
                                                <td class="text-center">{{grp.second_term_score ? roundToWhole(grp.second_term_score):'-'}}</td>
                                                <td class="text-center">{{grp.third_term_score ? roundToWhole(grp.third_term_score):'-'}}</td>
                                                <td class="text-center">{{grp.overall_third_term_total ? roundToWhole(grp.overall_third_term_total):'-'}}</td>
                                            </template>
                                            <!-- <td class="text-center">
                                                <span>{{grp.highestInDiv==0 || grp.highestInDiv==null?'-':roundToWhole(grp.highestInDiv)}}</span>
                                            </td>
                                            <td class="text-center">
                                                <span> {{grp.lowestInDiv==0 || grp.lowestInDiv==null?'-':roundToWhole(grp.lowestInDiv)}} </span>
                                            </td> -->
                                            <!-- <td class="text-center">
                                                <span> {{result_data.session_term.term_id == 3 ? grp.third_term_class_pos : grp.class_pos}}</span>
                                            </td> -->
                                            <!-- <td class="text-center">{{r.unit}}</td> -->
                                            <!-- <td class="text-center" ><span :class="{'text-danger':grp.color}"> {{grp.grade}}</span></td> -->
                                            <!-- <td class="text-center"><span :class="{'text-danger':grp.color}">{{r.exam_score | getPoint(r.ca,grade)}} </span></td> -->
                                        </tr>
                                    </tbody>
                                </table>
                                <p>Comment / Observation</p>
                                <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                                    <tr>
                                        <td v-if="nomenclature == ''">
                                            <h6><u> Class teacher's Comment</u></h6>
                                            <p>{{result_data.class_teachers_comment}}</p>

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
                                    <!-- Inserting Promotion Status -->
                                    <tr>
                                        <td v-if="result_data.promotion_recommendation">
                                            <h6><u> Promotion Status</u></h6>
                                            <p v-if="result_data.promotion_recommendation=='not promoted'">Not promoted, to repeat {{result_data.class_name}}</p>
                                            <p v-if="result_data.promotion_recommendation=='promoted on trial'">Promoted on trial to {{nextclassname}}</p>
                                            <p v-if="result_data.promotion_recommendation=='advised to repeat'">Advised to repeat {{result_data.class_name}}</p>
                                            <div v-if="result_data.promotion_recommendation=='promoted'">
                                                <p v-if="nextclassname === 'graduated'"> Graduated</p>
                                                <p v-else> Promoted to {{nextclassname}}</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div>
                                                <p class="font-weight-bold">No. of times school opened: {{ current.days == null ? 0 : current.days+' times'}} </p>
                                                <p class="font-weight-bold">Total number of times present: {{ (days_present == 0) ? 0 : ((current.days > 0)  && (days_present > current.days)) ? current.days+' times' : days_present+' times'}} </p>
                                                <p class="font-weight-bold">Total number of times absent: {{ (current.days == null ? 0 : current.days) - (days_present == 0 ? 0 : current.days && (days_present > current.days) ? current.days : days_present)+' times'}} </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                <div class="keys-promotion" >
                                    <div class="cog-domain keys promo">
                                        <p>Cognitive Keys</p>
                                        <div class="box1">
                                        <table class="table table-sm"  style="width:100%;">
                                            <thead>
                                                <tr>
                                                <th>Score Range</th>
                                                <th>Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="gd in grade" :key="gd.id">
                                                    <td>{{gd.min_score}} - {{gd.max_score}}</td>
                                                    <td>{{gd.remark}}</td>
                                                </tr>
                                            </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="promotion">
                                        <div class="box1">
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

                                        <div class="box1">
                                    <table class="table table-sm">
                                        <tr>
                                            <td style="text-align:center; border-bottom:2px solid;">
                                                <strong>Total Marks</strong> <br>
                                                {{result_data.session_term.term_id == 3 ? result_data.all_term_total_score : result_data.total_score}} <br>
                                            </td>
                                        </tr>
                                        <tr style="">
                                            <td style="text-align:center;">
                                            <strong>Marks Obtainable</strong> <br>
                                                {{Number(result_data.subjects_taken) * 100}}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                    </div>
                                </div>
                            </div>

                            <div class="affect-domain ">
                                <p>Affective Skills</p>
                                <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                                    <tr>
                                        <td rowspan="2">
                                            Behaviours
                                        </td>
                                        <td colspan="6" style="border:2px solid;"><center>Grade</center></td>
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

                                <p>Psychomotor Skills</p>
                                <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                                    <tr>
                                        <td rowspan="2">
                                            Skills
                                        </td>
                                        <td colspan="6" style="border:2px solid;"><center>Grade</center></td>
                                    </tr>
                                    <tr class="inner">
                                        <!-- <td>6</td> -->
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

                                <div class="box1">
                                    <table class="table table-sm">
                                        <tr>
                                            <td style="text-align:center; border-bottom:2px solid;">
                                                <strong>Total Score</strong> <br>
                                                {{result_data.session_term.term_id == 3 ? result_data.all_term_total_score : result_data.total_score}}/{{Number(result_data.subjects_taken) * 100}}
                                            </td>
                                        </tr>
                                        <!-- <tr style="text-align:center; border-bottom:2px solid;">
                                            <td style="text-align:center;">
                                            <strong>Class Position</strong> <br>
                                                {{result_data.session_term.term_id == 3 ? result_data.all_term_overall_class_position : result_data.overall_class_position}}
                                            </td>
                                        </tr> -->
                                        <tr>
                                            <td style="text-align:center;">
                                                <strong>Percentage</strong> <br>
                                                {{roundToTwo(((result_data.session_term.term_id == 3 ? Number(result_data.all_term_total_score) : Number(result_data.total_score)) / Number((result_data.subjects_taken * 100)))*100)}}%
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="box1" style="padding: 10px">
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
                            <div class="clear-fix"></div>
                        </div>
                    </div>
                    </vue-easy-print>
                </div>
            </div>
        </div>
        <div class="row" v-if="type != 'no-header' && (result_data.spa_publish != 'yes' || result_data.head_of_school_publish != 'yes')">
            <div class="col-sm-12" v-if="result_data.spa_publish != 'yes'">
                <div class="alert alert-warning">
                <h3>SPA Approval Notification</h3>
                <p>This Student Report Sheet is not available at the moment due to the fact that the SPA have not approved all the scores</p>
                </div>
            </div>
            <div class="col-sm-12" v-if="result_data.head_of_school_publish != 'yes'">
                <div class="alert alert-warning">
                <h3>HoS Approval Notification</h3>
                <p>This Student Report Sheet is not available at the moment due to the fact that the School Head have not Published all the scores</p>
                </div>
            </div>
        </div>
       <!-- class teacher comment modal  -->
          <b-modal id="teacher-comment" hide-footer title="Teacher Comment" >
            <!-- <teachComment :my_modal="this.$bvModal" :regID="user[0].st_reg_id" /> -->
          </b-modal>
          <!-- admin comment modal  -->
          <b-modal id="admin-comment" hide-footer title="Head of School Comment" >
            <!-- <admincomment :my_modal="this.$bvModal" :regID="user[0].st_reg_id" /> -->
          </b-modal>
          <b-modal id="heightWeight" hide-footer title="Class Teacher's Remarks" class="modal-dialog modal-lg" size="lg">
            <!-- <heightWeight :my_modal="this.$bvModal" :regID="user[0].st_reg_id" :user_id="user" :session_term_id="sesterm" :editBmiComment="bmi" :bmiTableComment="bmiTable" @weight-added="getBmiComments()"/> -->
          </b-modal>

          <!-- Techer's remark modal -->
        <b-modal id="teachers-remarks" hide-footer title="Teacher's Remarks" >
            <teachersRemarks2 :my_modal="this.$bvModal" :regID="result_data.id" :user="result_data.users" :session_term="result_data.session_term" :student_course_reg="subjectDetails" @TeacherRemarksDeleted="getStudentSubjects()" />
        </b-modal>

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
import teachComment from "./TeacherComment";
import admincomment from "./AdminComment";
import heightWeight from "./HeightWeight";
import teachersRemarks2 from "./TeachersRemarks2"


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
  props: ['registration_id', 'type', 'isVerification', 'sub-school_id'],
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
    admincomment,
    teachComment,
    heightWeight,
    teachersRemarks2,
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
      current:{},
      days_present:'',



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
      subjectDetails: {},
      studentSubjects:{},
      class_average: {},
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
                        this.days_present = Number(res.data.days_present);
                        this.current.days = Number(res.data.days_opened);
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
                        this.bmiTable = res.data.bmi_params;
                        this.weightedAverage = res.data.weighted_average;
                        this.configuration = res.data.configuration;
                        this.grade = res.data.grade;
                        this.paymentMessage = res.data.reportsheet.payment_message
                        this.nomenclature = res.data.nomenclature;
                        this.adminNomen = this.nomenclature[0].position_name;
                        this.teacherNomen = this.nomenclature[1].position_name;


                        if(res.data.configuration.term_percentage != null){
                            this.termHeaders = JSON.parse(res.data.configuration.term_percentage);
                        }

                        this.getnextclass(this.result_data.class_name, this.result_data.division_id)

                        this.getStudentSubjects(res.data.reportsheet.user_id, res.data.reportsheet.session_term_id)

                        this.class_average = res.data.reportsheet.subjects[0].result.classAverage;

                        // this.getClassAverage(res.data.reportsheet.user_id, res.data.reportsheet.session_term_id)
                    }
                })
                .catch((err) => {
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        async getnextclass(classname, divisionId){
            this.loading = true;
            const url = this.isVerification == 'yes' ? '/reportsheet/verify/next-class/' + this.$page.tenant.id + '/' + this.$page.registration[0].sub_school_id :
                            this.$route('result.reportsheet.next_class')
            await axios
                .post(url, {classname:classname, div_id:divisionId})
                .then(res => {
                    this.nextclassname = res.data;
                    this.loading = false;
                })
                .catch(err => {
                    this.loading = false;
                })
        },

        getSubjectDetails(r){
            this.$bvModal.show("teachers-remarks");
            this.subjectDetails= r;
        },

        getStudentSubjects(user_id, session_term_id){
        axios.post(this.$route("student.subject.show"),{user_id, session_term_id})
        .then(res => {
              this.studentSubjects = res.data.studentSubjects;

            }).finally(() => this.loading = false);

    },

    getClassAverage(user_id, session_term_id){

        axios.post(this.$route("student.class.average"),{user_id, session_term_id})
        .then(res => {
            //   this.studentSubjects = res.data.studentSubjects;
            }).finally(() => this.loading = false);
    },
        printPage(){
        this.$htmlToPaper('reportCard');
        },
        printDemo(){
        this.$refs.easyPrint.print();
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
  mounted(){
    this.getResultData();
    // this.getClassAverage();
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
  .size{
    font-size: 15px;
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
  @media print{
    .promo{
      display: none;
    }
  }

</style>
