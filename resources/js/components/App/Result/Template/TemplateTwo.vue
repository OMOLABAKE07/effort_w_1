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
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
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

                <div class="card-body" id="reportCard">
                    <vue-easy-print tableShow ref="easyPrint">
                        <div class="row mb-3">
                            <div class="col-12">
                                <print-header :isVerification="isVerification"  :sub_school_id = sub_school_id  :registration_id = "registration_id"  />
                            </div>
                        </div>
                        <div v-if="weightedAverage == ''">
                            <header-box :userData="result_data" :population="classPopulation"  :type="'noClassDesc'"/>
                        </div>
                        <!-- <div class="box-div mb-2">
                                <div class="box1">
                                    <div class="row">
                                        <div class="col-3">
                                            <img :src="result_data.users.image"
                                            style="border-radius: 50%;" class="mt-3" height="70" alt="">
                                        </div>
                                        <div class="col-7">
                                            <table class="table table-sm">
                                                <tr>
                                                    <td>Name</td>
                                                    <th class="align-right">{{ result_data.users.lname }} {{ result_data.users.fname }} {{ result_data.users.mname }}</th>
                                                </tr>
                                                <tr>
                                                    <td>Sex</td>
                                                    <th class="align-right text-uppercase">{{ result_data.users.sex }}</th>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="box2">
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Class</td>
                                            <th class="align-right">{{ result_data.class_name }} {{ result_data.arm_name }}</th>
                                        </tr>
                                        <tr>
                                            <td>Class Population</td>
                                            <th class="align-right">{{ armPopulation }}</th>
                                        </tr>
                                        <tr>
                                            <td>Session/Term</td>
                                            <th class="align-right">{{ userData.session_term.session.sesname }} {{ userData.session_term.term.term_name }}</th>
                                        </tr>
                                    </table>
                                </div>
                            </div> -->
                        <div style="clear:both;"></div>
                        <div class="row">
                            <div class="col-4">
                                <!-- <doughnut
                                    :admClass="[50, 30]"
                                ></doughnut> -->
                            </div>
                            <div class="col-4"></div>
                            <div class="col-4"></div>
                        </div>
                        <table class="table table-bordered mt-3 mr-1 ml-1"  style=" margin-bottom:10px;">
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
                        <div>
                            <div class="divBody">
                                <div class="cog-domain ">
                                    <div role="tablist">
                                    <b-card no-body class="mb-1">
                                    <b-card-header header-tag="header" v-b-toggle.accordion1 class="p-1" role="tab">
                                        <div class="pl-2 pr-2 d-block">
                                            Cognitive Domain
                                        </div>
                                    </b-card-header>
                                    <b-collapse id="accordion1" visible accordion="my-accordion" role="tabpanel">
                                        <b-card-body>
                                            <table style="width:100%; border:1px solid grey; margin-bottom:10px;">
                                                <tr class="inner">
                                                    <td style="width:30%; vertical-align: bottom;">Subject</td>
                                                    <td style="position:relative;" v-for="(t,index) in tests" :key="t.index">
                                                        <center><p class="rotate" style="right: -24px;">Test {{index+1}} ({{t[1].max_score}}%)</p></center>
                                                    </td>
                                                    <td><center><p class="rotate">Average ({{configuration.ca_max_score}}%)</p></center></td>
                                                    <td><center><p class="rotate">Exam ({{configuration.exam_max_score}}%)</p></center></td>
                                                    <td><center><p class="rotate">Total(100%)</p></center></td>
                                                    <template v-if="result_data.session_term.term_id == 3">
                                                        <td>
                                                            <center>
                                                                <p class="rotate">
                                                                    {{configuration.term_percentage == null ? '1st Term score (100%)' : '1st Term score (' +termHeaders.first_term + '%)'}}
                                                                </p>
                                                            </center>
                                                        </td>
                                                        <td>
                                                            <center>
                                                                <p class="rotate">
                                                                    {{configuration.term_percentage == null ? '2nd Term score (100%)' : '2nd Term score (' +termHeaders.second_term + '%)'}}
                                                                </p>
                                                            </center>
                                                        </td>
                                                        <td>
                                                            <center>
                                                                <p class="rotate">
                                                                    {{configuration.term_percentage == null ? '3rd Term score (100%)' : '3rd Term score (' +termHeaders.third_term + '%)'}}
                                                                </p>
                                                            </center>
                                                        </td>
                                                        <td>
                                                            <center><p class="rotate">Weighted Annual Score(100%)</p></center>
                                                        </td>
                                                    </template>
                                                    <td><center><p class="rotate" style="right:-30px;">Highest Class Score</p></center></td>
                                                    <td><center><p class="rotate" style="right:-30px;">Lowest Class Score</p></center></td>
                                                    <td><center><p class="rotate">Subject Position</p></center></td>
                                                    <td><center><p class="rotate" style="right:-3px;">Grade</p></center></td>
                                                    <td style="vertical-align: bottom;">Grade Remark</td>
                                                </tr>
                                                <tr class="inner" v-for="r in report" :key="r.id">
                                                    <td class="text-uppercase">{{r.subject.subject_name}}</td>
                                                    <td class="text-center" v-for="(ca,i) in r.result.ca" :key="i">{{ca?roundToTwo(ca):'-'}}</td>
                                                    <td class="text-center">{{r.result.ca_total}}</td>
                                                    <td class="text-center">{{(r.result.exam_score)?roundToWhole(r.result.exam_score):'-'}}</td>
                                                    <td class="text-center">
                                                        <span :class="{'text-danger':r.result.color}">{{r.result.overall_total ? roundToWhole(r.result.overall_total):'-'}}</span>
                                                    </td>
                                                    <template v-if="result_data.session_term.term_id == 3">
                                                        <td class="text-center">{{r.result.first_term_score ? roundToWhole(r.result.first_term_score):'-'}}</td>
                                                        <td class="text-center">{{r.result.second_term_score ? roundToWhole(r.result.second_term_score):'-'}}</td>
                                                        <td class="text-center">{{r.result.third_term_score ? roundToWhole(r.result.third_term_score):'-'}}</td>
                                                        <td class="text-center">{{r.result.overall_third_term_total ? roundToWhole(r.result.overall_third_term_total):'-'}}</td>
                                                    </template>
                                                    <td class="text-center">
                                                        <span>{{r.result.highest==0 || r.result.highest==null?'-':roundToWhole(r.result.highest)}}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span> {{r.result.lowest==0 || r.result.lowest==null?'-':roundToWhole(r.result.lowest)}} </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span> {{result_data.session_term.term_id == 3 ? r.result.third_term_arm_pos : r.result.arm_pos}}</span>
                                                    </td>
                                                    <td class="text-center" ><span :class="{'text-danger':r.result.color}"> {{r.result.grade}}</span></td>
                                                    <td class="text-center"><span :class="{'text-danger':r.result.color}">{{r.result.remark}} </span> </td>
                                                </tr>
                                                <tbody v-if="grouped_subject">
                                                    <tr class="inner" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                        <td class="text-uppercase">{{grp.subject_name}}</td>
                                                        <td class="text-center" v-for="(ca,i) in grp.ca" :key="i">{{ca?roundToTwo(ca):'-'}}</td>
                                                        <td class="text-center">{{grp.ca_total}}</td>
                                                        <td class="text-center">{{(grp.exam_score)?roundToWhole(grp.exam_score):'-'}}</td>
                                                        <td class="text-center">
                                                            <span :class="{'text-danger':grp.color}">{{grp.overall_total ? roundToWhole(grp.overall_total):'-'}}</span>
                                                        </td>
                                                        <template v-if="result_data.session_term.term_id == 3">
                                                            <td class="text-center">{{grp.first_term_score ? roundToWhole(grp.first_term_score):'-'}}</td>
                                                            <td class="text-center">{{grp.second_term_score ? roundToWhole(grp.second_term_score):'-'}}</td>
                                                            <td class="text-center">{{grp.third_term_score ? roundToWhole(grp.third_term_score):'-'}}</td>
                                                            <td class="text-center">{{grp.overall_third_term_total ? roundToWhole(grp.overall_third_term_total):'-'}}</td>
                                                        </template>
                                                        <td class="text-center">
                                                            <span>{{grp.highest==0 || grp.highest==null?'-':roundToWhole(grp.highest)}}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span> {{grp.lowest==0 || grp.lowest==null?'-':roundToWhole(grp.lowest)}} </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span> {{result_data.session_term.term_id == 3 ? grp.third_term_arm_pos : grp.arm_pos}}</span>
                                                        </td>
                                                        <!-- <td class="text-center">{{r.unit}}</td> -->
                                                        <td class="text-center" ><span :class="{'text-danger':grp.color}"> {{grp.grade}}</span></td>
                                                        <!-- <td class="text-center"><span :class="{'text-danger':grp.color}">{{r.exam_score | getPoint(r.ca,grade)}} </span></td> -->
                                                        <td class="text-center"><span :class="{'text-danger':grp.color}">{{grp.remark}} </span> </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div role="tablist">
                                                <b-card no-body class="mb-1">
                                                <b-card-header header-tag="header" v-b-toggle.accordion3 class="p-1" role="tab">
                                                    <div class="pl-2 pr-2 d-block">
                                                        Comment / Observation
                                                    </div>
                                                </b-card-header>
                                                <b-collapse id="accordion3" visible accordion="my-accordion3" role="tabpanel">
                                                    <b-card-body>
                                                    <table  style="width:100%; margin-bottom:10px;">
                                                        <tr>
                                                            <td v-if="nomenclature == ''">
                                                                <h6><u> Head of School Comment</u></h6>
                                                                <p>{{result_data.hos_comment}}</p>

                                                                <h6><u> Class teacher Comment</u></h6>
                                                                <p>{{result_data.class_teachers_comment}}</p>
                                                            </td>

                                                            <td v-if="nomenclature != ''">
                                                                <h6><u> {{adminNomen}} Comment</u></h6>
                                                                <p>{{result_data.hos_comment}}</p>

                                                                <h6><u> {{teacherNomen}} Comment</u></h6>
                                                                <p>{{result_data.class_teachers_comment}}</p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    </b-card-body>
                                                </b-collapse>
                                                </b-card>
                                            </div>
                                            <div class="keys-promotion promo">
                                                <div class="cog-domain keys">
                                                    <div role="tablist">
                                                        <b-card no-body class="mb-1">
                                                        <b-card-header header-tag="header" v-b-toggle.accordion4 class="p-1" role="tab">
                                                            <div class="pl-2 pr-2 d-block">
                                                                Cognitive Keys
                                                            </div>
                                                        </b-card-header>
                                                        <b-collapse id="accordion4" visible accordion="my-accordion4" role="tabpanel">
                                                            <b-card-body>
                                                            <table class="table table-sm table-striped table-bordered table-hover"  style="width:100%;">
                                                            <thead>
                                                                <th>Score Range</th>
                                                                <th>Remark</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="gd in grade" :key="gd.id">
                                                                    <td>{{gd.min_score}} - {{gd.max_score}}</td>
                                                                    <td>{{gd.remark}}</td>
                                                                </tr>
                                                            </tbody>
                                                            </table>
                                                            </b-card-body>
                                                        </b-collapse>
                                                        </b-card>
                                                    </div>
                                                </div>
                                                <div class="promotion promo">
                                                    <div role="tablist">
                                                        <b-card no-body class="mb-1">
                                                        <b-card-header header-tag="header" v-b-toggle.accordion7 class="p-1" role="tab">
                                                            <div class="pl-2 pr-2 d-block">
                                                            STATUS
                                                            </div>
                                                        </b-card-header>
                                                        <b-collapse id="accordion7" visible accordion="my-accordion7" role="tabpanel">
                                                            <b-card-body>
                                                                <table class="table table-sm">
                                                                    <tr v-if="result_data.promotion_recommendation">
                                                                        <td>Promotion</td>
                                                                        <th class="align-right">
                                                                            <p v-if="result_data.promotion_recommendation=='not promoted'">Not promoted, to repeat {{result_data.class_name}}</p>
                                                                            <p v-if="result_data.promotion_recommendation=='promoted on trial'">Promoted on trial to {{nextclassname}}</p>
                                                                            <p v-if="result_data.promotion_recommendation=='advised to repeat'">Advised to repeat {{result_data.class_name}}</p>
                                                                            <div v-if="result_data.promotion_recommendation=='promoted'">
                                                                                <p v-if="nextclassname === 'graduated'"> Graduated</p>
                                                                                <p v-else> Promoted to {{nextclassname}}</p>
                                                                            </div>
                                                                        </th>
                                                                    </tr>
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
                                                            </b-card-body>
                                                        </b-collapse>
                                                        </b-card>
                                                    </div>
                                                </div>
                                            </div>
                                        </b-card-body>
                                    </b-collapse>
                                    </b-card>
                                </div>
                                </div>

                                <div class="affect-domain ">
                                    <div role="tablist">
                                        <b-card no-body class="mb-1">
                                        <b-card-header header-tag="header" v-b-toggle.accordion8 class="p-1" role="tab">
                                            <div class="pl-2 pr-2 d-block">
                                                PERFORMANCES
                                            </div>
                                        </b-card-header>
                                        <b-collapse id="accordion8" visible accordion="my-accordion8" role="tabpanel">
                                            <b-card-body>
                                                <div class="row text-center">
                                                    <div class="col-12">
                                                        <h4>GENERAL PERFORMANCE</h4>
                                                        <center><rate :length="5" :ratedesc="['Bad', 'Normal', 'Good', 'Very good','Excellent']" :value="4"/></center>
                                                    </div>
                                                    <div class="col-12">
                                                        <h4>GRADE PERFORMANCE</h4>
                                                        <center><rate :length="5" :ratedesc="['Bad', 'Normal', 'Good', 'Very good','Excellent']" :value="4"/></center>
                                                    </div>
                                                    <div class="col-12">
                                                        <h4>SKILL PERFORMANCE</h4>
                                                        <center><rate :length="5" :ratedesc="['Bad', 'Normal', 'Good', 'Very good','Excellent']" :value="psychomotor_avg"/></center>
                                                    </div>
                                                    <div class="col-12">
                                                        <h4>BEHAVIOUR PERFORMANCE</h4>
                                                        <center><rate :length="5" :ratedesc="['Bad', 'Normal', 'Good', 'Very good','Excellent']" :value="affective_avg"/></center>
                                                    </div>
                                                </div>
                                            </b-card-body>
                                        </b-collapse>
                                        </b-card>
                                    </div>

                                    <div role="tablist">
                                        <b-card no-body class="mb-1">
                                        <b-card-header header-tag="header" v-b-toggle.accordion2 class="p-1" role="tab">
                                            <div class="pl-2 pr-2 d-block">
                                                SCORE
                                            </div>
                                        </b-card-header>
                                        <b-collapse id="accordion2" visible accordion="my-accordion2" role="tabpanel">
                                            <b-card-body>
                                            <table class="table table-sm">
                                                <tr>
                                                    <td style="text-align:center; border-bottom:1px solid grey;">
                                                        <strong>Total Score</strong> <br>
                                                        {{result_data.session_term.term_id == 3 ? result_data.all_term_total_score : result_data.total_score}}/{{Number(result_data.subjects_taken) * 100}}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align:center;">
                                                        <strong>Class Position </strong><br>
                                                        {{result_data.session_term.term_id == 3 ? result_data.all_term_overall_arm_position : result_data.overall_arm_position}}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align:center; border-bottom:1px solid grey;">
                                                    <strong>Percentage</strong> <br>
                                                    {{roundToTwo(((result_data.session_term.term_id == 3 ? Number(result_data.all_term_total_score) : Number(result_data.total_score)) / Number((result_data.subjects_taken * 100)))*100)}}%
                                                    </td>
                                                </tr>
                                            </table>
                                            </b-card-body>
                                        </b-collapse>
                                        </b-card>
                                    </div>


                                    <div class="">
                                        <div v-if="nomenclature != '' && nomenclature[0].signature != null">
                                            <img :src="nomenclature[0].signature" class="img-fluid" alt="Head of School's Signature" height="100">
                                        </div>
                                        <div style="border-top: 1px solid black; ">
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
    </div>
</template>
<script>

import Pagination from "@/AppLayouts/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import Vue from 'vue'
import rate from 'vue-rate'
import 'vue-rate/dist/vue-rate.css'
Vue.use(rate);
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from '@/components/App/UsersManager/Partials/Statistics';
import PrintHeader from '@/components/App/Result/Template/PrintHeader/PrintHeaderInfo';
import HeaderBox from './HeaderBox';
import doughnut from './Doughnut'
import vueEasyPrint from "vue-easy-print";
import teachComment from "./TeacherComment";
import admincomment from "./AdminComment";
import heightWeight from "./HeightWeight";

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
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeader,
    doughnut,
     'vue-easy-print' : vueEasyPrint,
     admincomment,
    teachComment,
    heightWeight,
  },
  props: ['registration_id', 'type', 'isVerification', 'sub_school_id'],
  metaInfo() {
    return {
      title: "EDUTAMS - Student Registration"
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



      tests:{},
      result_data: {},
      grouped_subject: {},
      affective:{},
      psychomotor:{},
      affective_avg:0,
      psychomotor_avg:0,
      school_date: [],
      armPopulation: null,
      classPopulation: null,
      bmiTable:{},
      weightedAverage: '',
      user: {},
      configuration: {},
      report: {},
      grade: {},
      paymentMessage: '',
      
    }
  },
  methods: {
    async getResultData (){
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
                this.bmiTable = res.data.bmi_params;
                this.weightedAverage = res.data.weighted_average;
                this.configuration = res.data.configuration;
                this.grade = res.data.grade;
                this.paymentMessage = res.data.reportsheet.payment_message;
                this.nomenclature = res.data.nomenclature;
                this.adminNomen = this.nomenclature[0].position_name;
                this.teacherNomen = this.nomenclature[1].position_name;

                if(res.data.configuration.term_percentage != null){
                    this.termHeaders = JSON.parse(res.data.configuration.term_percentage);
                }

                this.getnextclass(this.result_data.class_name, this.result_data.division_id)
            }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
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
    printPage(){
      this.$htmlToPaper('reportCard');
    },
    printDemo(){
      this.$refs.easyPrint.print();
    },
    roundToTwo(num) {
        return +(Math.round(num + "e2")  + "e-2");
    },
    getAvg(){
      let af_tot = 0;
      let psy_tot = 0;

      Object.entries(this.affective).forEach(e => {
         af_tot = af_tot + Number(e[1]);
      });

      Object.entries(this.psychomotor).forEach(e => {
         psy_tot = psy_tot + Number(e[1]);
      });

      this.affective_avg = Math.round(af_tot/Object.entries(this.affective).length);
      this.psychomotor_avg = Math.round(psy_tot/Object.entries(this.psychomotor).length);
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
    this.getAvg();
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
      border: 1px solid grey;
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

  .table, tr, th,td {
      border: none;
  }
  .box-div{
    margin: 4px;
}
.box-div > div{
      min-height: 70px;
      float: left;
    }
  .table, tr, th,td {
      border: none;
  }
  .box1{

       width: 60%;
      margin-bottom:10px;

  }
  .box2{
      margin-left: 30px;
       width: 30%;

  }
  .align-right {
      text-align: right;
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
