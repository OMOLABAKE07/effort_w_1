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
                    <div  class="card-header-title font-size-lg text-capitalize font-weight-normal">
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

                    <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <button class="btn btn-primary"  @click="printDemo"><span class="fa fa-print mr-2"></span> Print Reportsheet</button>
                    </div>
                    </div> -->
                </div>
                <!-- @click="printPage" -->
                <div class="card-body m-4" id="reportCard">
                    <vue-easy-print tableShow ref="easyPrint">
                    <div class="row">
                        <div class="col-12">
                            <print-header :isVerification="isVerification" :sub_school_id = sub_school_id :registration_id = "registration_id"  />
                        </div>
                        <div class="col-md-12 text-center">
                            <span class="badge badge-pill bg-light ml-5">
                                <h6>
                                    STUDENT'S REPORT SHEET
                                </h6>
                            </span>
                        </div>
                    </div>
                    <!-- <header-box :user="user" :sesterm="sesterm" :population="population" :studentAverage="studentAverage"/> -->
                    <div style="clear:both;"></div>
                    <!-- <strong>Student ID: </strong> ({{user[0].user_id}}) -->
                    <div>
                        <div class="container" style="font-weight:bold; padding-bottom: 0 !important">
                            <!-- <div class="row">
                                <div class="col-md-12 text-center mt-5 border bordered-dark">SACRED HEART CATHOLIC COLLEGE,IJEBU ODE</div>
                                <div class="col-md-12 text-center border bordered-dark">P.O Box, 478, Ijebu Ode,Ogun State 08055276642. Website: shccedutams.net</div>
                                <div class="col-md-12 text-center border bordered-dark">REPORT SHEET</div>
                            </div> -->
                            <div class="row border mt-3 mb-3 bordered-dark">
                                <div class="col-3 border bordered-dark">STUDENT NAME</div>
                                <div class="col-5 border bordered-dark">{{result_data.users.lname + ' ' + result_data.users.fname + ' ' + result_data.users.mname}}</div>
                                <div class="col-2 border bordered-dark">STUDENT ID</div>
                                <div class="col-2 border bordered-dark">{{result_data.users.user_id}}</div>
                            </div>
                            <!-- <div class="row">
                                <div class="col-1 border bordered-dark">Age</div>
                                <div class="col-1 border bordered-dark"></div>
                                <div class="col-2 border bordered-dark">Weight</div>
                                <div class="col-1 border bordered-dark"></div>
                                <div class="col-2 border bordered-dark">Height</div>
                                <div class="col-1 border bordered-dark"></div>
                                <div class="col-2 border bordered-dark">School Year</div>
                                <div class="col-2 border bordered-dark">{{sesterm[0].session.sesname}}</div>
                            </div> -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-2 border bordered-dark">Session/Term</div>
                                        <div class="col-2 border bordered-dark">{{result_data.session_term.session.sesname}}/{{result_data.session_term.term.term_name}}</div>
                                        <div class="col-1 border bordered-dark">Class</div>
                                        <div class="col-1 border bordered-dark">{{result_data.class_name + ' ' +result_data.arm_name}}</div>
                                        <div class="col-2 border bordered-dark">No. of Subjects</div>
                                        <div class="col-2 border bordered-dark">{{result_data.subjects_taken}}</div>
                                    </div>
                                </div>
                            </div>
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
                            <!--==========================COGNITIVE DOMAIN STARTS===================================-->
                            <div class="container" style="padding-top: 0 !important; padding-bottom: 0 !important">
                                <div class="row">
                                    <div class="col-md-12 text-center" style="font-weight:bold;">
                                        <div class="row">
                                            <div class="col-md-9">COGNITIVE DOMAIN</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-9">
                                        <div class="row">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th></th>
                                                            <th></th>
                                                            <th class="text-center" v-for="(t,index) in tests" :key="t.index">
                                                                Test {{index+1}}
                                                            </th>
                                                            <th class="text-center">CA Total</th>
                                                            <th class="text-center">Exam</th>
                                                            <th class="text-center">Total Score</th>
                                                            <template v-if="result_data.session_term.term_id == 3">
                                                                <th class="text-center">1st Term score</th>
                                                                <th class="text-center">2nd Term score</th>
                                                                <th class="text-center">3rd Term score</th>
                                                                <th class="text-center">Weighted Annual Score</th>
                                                            </template>
                                                            <th class="text-center">Grade</th>
                                                        </tr>
                                                    </thead>
                                                    <thead>
                                                        <tr>
                                                            <th>S/N</th>
                                                            <th>Subjects {WGT}</th>
                                                            <th class="text-center" v-for="(t,index) in tests" :key="t.index">
                                                                {{t[1].max_score}}
                                                            </th>
                                                            <th class="text-center">{{configuration.ca_max_score}}</th>
                                                            <th class="text-center">{{configuration.exam_max_score}}</th>
                                                            <th class="text-center">{{configuration.exam_max_score + configuration.ca_max_score}}</th>
                                                            <template v-if="result_data.session_term.term_id == 3">
                                                                <th class="text-center">{{configuration.term_percentage == null ? 100 : termHeaders.first_term }}</th>
                                                                <th class="text-center">{{configuration.term_percentage == null ? 100 : termHeaders.second_term }}</th>
                                                                <th class="text-center">{{configuration.term_percentage == null ? 100 : termHeaders.third_term }}</th>
                                                                <th class="text-center">100</th>
                                                            </template>
                                                            <th class="text-center"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(r, index) in report" :key="r.id">
                                                            <td>{{index+1}}</td>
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
                                                            <td class="text-center" ><span :class="{'text-danger':r.result.color}"> {{r.result.grade}}</span></td>
                                                        </tr>
                                                    </tbody>
                                                    <tbody v-if="grouped_subject">
                                                        <tr v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                            <td>{{report.length+1}}</td>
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
                                                            <td class="text-center" ><span :class="{'text-danger':grp.color}"> {{grp.grade}}</span></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 order-md-2 pt-1 mb-4" >
                                        <ul class="list-group mb-3 ">
                                            <li class="list-group-item d-flex bg-light justify-content-center lh-condensed">
                                                <div>
                                                    <h6 class="my-0 ">GRADE LEGEND</h6>
                                                </div>
                                            </li>
                                            <li class="list-group-item d-flex  lh-condensed" v-for="gd in grade" :key="gd.id">
                                                <div>
                                                    <h6 class="my-0 text-dark">{{gd.min_score}} - {{gd.max_score}} = {{gd.grade}}</h6>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <!--==============COGNITIVE DOMAIN ENDS==================-->
                        <!--==============CUMULATIVE GRADE POINT AVEARGE STARTS==================-->
                <div class="container cgpa" style="font-weight:bold; padding-top: 0 !important; padding-bottom: 0 !important">
                    <div class="row">
                        <div class="col-12">
                            <div class="row">

                                <div class="col-3">
                                    <div class="row">
                                        <div class="col-md-12 text-center" style="font-weight:bold;">AFFECTIVE DOMAIN</div>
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
                                    </div>
                                </div>
                                <div class="col-1"></div>
                                <div class="col-3">
                                    <div class="row">
                                        <div class="col-12 text-center" style="font-weight:bold;">PSYCHOMOTOR DOMAIN</div>
                                        <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                                            <tr>
                                                <td rowspan="2">
                                                    Skills
                                                </td>
                                                <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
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
                                    </div>

                                </div>
                                <div class="col-2"></div>
                                <div class="col-3">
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
                        </div>

                    </div>

                </div>
        <!--======================CUMULATIVE GRADE POINT ENDS=============================-->
        <!--=========================REOPENING STARTS====================================-->
        <div class="container" style="font-weight:bold; padding-top: 0 !important; padding-bottom: 0 !important">
            <!-- <div class="row text-center">
                <div class="col-md-6">This Term Ends On: {{sets.closing_date}}</div>
                <div class="col-md-6">Next Term Begins On : {{sets.resumption_date}}</div>
            </div> -->
            <!-- <div class="row mt-3 mb-3">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="row text-center">
                        <div class="col-md-2 border bordered-dark">WITHDRAW</div>
                        <div class="col-md-1 border bordered-dark"></div>
                        <div class="col-md-2 border bordered-dark">REPEAT</div>
                        <div class="col-md-1 border bordered-dark"></div>
                        <div class="col-md-2 border bordered-dark">PROMOTED ON TRIAL</div>
                        <div class="col-md-1 border bordered-dark"></div>
                        <div class="col-md-2 border bordered-dark">PROMOTED</div>
                        <div class="col-md-1 border bordered-dark"></div>
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div> -->
            <div v-if="nomenclature == ''">
                <div class="row">
                    <div class="col-md-4 border bordered-dark"> CLASS TEACHER'S COMMENT</div>
                    <div class="col-md-8 border bordered-dark"><p>{{result_data.class_teachers_comment}}</p> </div>
                </div>
                <div class="row">
                    <div class="col-md-4 border bordered-dark">HEAD OF SCHOOL COMMENT</div>
                    <div class="col-md-8 border bordered-dark"><p>{{result_data.hos_comment}}</p> </div>
                </div>
            </div>
            <div v-if="nomenclature != ''">
                <div class="row">
                    <div class="col-md-4 border bordered-dark"> {{teacherNomen}} COMMENT</div>
                    <div class="col-md-8 border bordered-dark"><p>{{result_data.class_teachers_comment}}</p> </div>
                </div>
                <div class="row">
                    <div class="col-md-4 border bordered-dark">{{adminNomen}} COMMENT</div>
                    <div class="col-md-8 border bordered-dark"><p>{{result_data.hos_comment}}</p> </div>
                </div>
            </div>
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
                        <p class="font-weight-bold">Total number of times present: {{ days_present == 0 ? 0 : current.days && days_present > current.days ? current.days : days_present+' times'}} </p>
                        <p class="font-weight-bold">Total number of times absent: {{ (current.days == null ? 0 : current.days) - (days_present == 0 ? 0 : current.days && days_present > current.days ? current.days : days_present)+' times'}} </p>
                    </div>
                </td>
            </tr>
            <div class="row">
                <div class="col-md-3 border bordered-dark">THIS TERM ENDS ON</div>
                <div class="col-md-3 border bordered-dark">{{school_date.closing_date}}</div>
                <div class="col-md-3 border bordered-dark">SCHOOL REOPENS ON</div>
                <div class="col-md-3 border bordered-dark">{{school_date.resumption_date}}</div>
                <div class="col-md-3 border bordered-dark">BOARDING RESUMES ON</div>
                <div class="col-md-3 border bordered-dark">{{school_date.boarding_resumption_date}}</div>

            </div>
            <!-- <div class="row mt-3 mb-5">
                <div class="col-md-3">_______</div>
                <div class="col-md-6"></div>
                <div class="col-md-3">___________</div>
            </div>
            <div class="row mt-3 mb-5">
                <div class="col-md-4"></div>
                <div class="col-md-6"></div>
                <div class="col-md-2">sign</div>
            </div> -->
            <!-- <div class="row">
                <div class="col-md-12 text-center">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ad officiis nulla earum dolor rerum laboriosam
                possimus placeat incidunt, rem odit, sunt ducimus voluptatibus voluptas! Deleniti totam accusantium ex in praesentium?</div>
            </div> -->
        </div>
        <!--=======================REOPENING ENDS==========================================-->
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
        <!-- <b-modal id="heightWeight" hide-footer title="Class Teacher's Remarks" class="modal-dialog modal-lg" size="lg">
            <heightWeight :my_modal="this.$bvModal" :regID="user[0].st_reg_id" :user_id="user" :session_term_id="sesterm" :editBmiComment="bmi" :bmiTableComment="bmiTable" @weight-added="getBmiComments()"/>
        </b-modal> -->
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
import admincomment from "./AdminComment"
import heightWeight from "./HeightWeight"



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
  props: ['registration_id', 'type', 'isVerification', 'sub_school_id'],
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
                    this.days_present = res.data.days_present;
                    this.current.days = res.data.days_opened;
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
  },
}
</script>
<style scoped>
  .inner >td{
      border: 2px solid;
  }
    @media print{
        .cgpa{
            padding-top: 40px !important;
        }
    }
    @media only screen and (max-width: 900px) {
        .cgpa{
            padding-top: 20px !important;
        }
    }
</style>
