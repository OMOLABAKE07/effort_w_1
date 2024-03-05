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
                <div class="card-body">
                    <vue-easy-print tableShow ref="easyPrint">
                        <div>
                            <div class="container-fluid my-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <print-header :isVerification="isVerification" :sub_school_id = sub_school_id :registration_id = "registration_id" />
                                    <div class="row my-3">
                                        <div class="col-md-2"></div>
                                        <div class="col-md-8 text-center">
                                            <span class="badge badge-pill bg-light ml-5">
                                                <h4>
                                                    STUDENT'S REPORT SHEET ({{result_data.session_term.session.sesname + ' - ' + result_data.session_term.term.term_name}})
                                                </h4>
                                            </span>
                                        </div>
                                        <div class="col-md-2"></div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>Name: &nbsp; <b style="font-size: 16px;">{{result_data.users.lname + ' ' + result_data.users.fname + ' ' + result_data.users.mname}}</b></i>
                                        </div>
                                        <div class="col-5">
                                            <i>Student ID: &nbsp; <b style="font-size: 16px;">{{result_data.users.user_id}}</b></i>
                                        </div>
                                        <div class="col-2">
                                            <i>Class: &nbsp; <b style="font-size: 16px;">{{result_data.class_name + ' ' +result_data.arm_name}}</b></i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>Marks Obtainable: &nbsp; <b style="font-size: 16px;">{{Number(result_data.subjects_taken) * 100}}</b></i>
                                        </div>
                                        <div class="col-5">
                                            <i>Marks Obtained: &nbsp; <b style="font-size: 16px;">{{result_data.session_term.term_id == 3 ? result_data.all_term_total_score : result_data.total_score}}</b></i>
                                        </div>
                                        <div class="col-2">
                                            <i>Position: &nbsp; <b style="font-size: 16px;">{{result_data.session_term.term_id == 3 ? result_data.all_term_overall_arm_position : result_data.overall_arm_position}}</b></i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>No. of Students in Class: &nbsp; <b style="font-size: 16px;">{{armPopulation}}</b></i>
                                        </div>
                                        <div class="col-5">
                                            <i>No. of Times School Opened:</i>
                                        </div>
                                        <div class="col-2">
                                            <i>Percentage: &nbsp; <b style="font-size: 16px;">{{roundToTwo(((result_data.session_term.term_id == 3 ? Number(result_data.all_term_total_score) : Number(result_data.total_score)) / Number((result_data.subjects_taken * 100)))*100)}}%</b></i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>Next Term Begins: {{school_date.resumption_date}}</i>
                                        </div>
                                        <div class="col-5">
                                            <i>No. of Times Present:</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-bordered mt-3 mr-1 ml-1"  style=" margin-bottom:10px;">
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
                            <!-- this table shows the perfomance area of the students/pupils -->
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-7">
                                    <div style="border: black solid 1px;"><h6>PERFORMANCE IN SUBJECTS</h6></div>
                                    <div>
                                            <table>
                                                <tr>
                                                    <th class="rot"><span class="wrap"></span></th>
                                                    <th class="rot text-center" v-for="r in report" :key="r.id">
                                                        <span class="wrap1" >{{r.subject.subject_name}}</span>
                                                    </th>
                                                    <template v-if="grouped_subject">
                                                        <th class="rot text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                            <span class="wrap1">
                                                                {{grp.subject_name}}
                                                            </span>
                                                        </th>
                                                    </template>
                                                </tr>
                                                    <tr>
                                                        <td style="font-size: 13px; width: 35%;">Continous Assessment Score ({{configuration.ca_max_score}})</td>
                                                        <td class="text-center" v-for="r in report" :key="r.id">
                                                            {{r.result.ca_total}}
                                                        </td>
                                                        <template>
                                                            <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                {{grp.ca_total}}
                                                            </td>
                                                        </template>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 13px;width: 35%;">Examination Score ({{configuration.exam_max_score}})</td>
                                                        <td class="text-center" v-for="r in report" :key="r.id">
                                                            {{(r.result.exam_score)?roundToWhole(r.result.exam_score):'-'}}
                                                        </td>
                                                        <template>
                                                            <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                {{(grp.exam_score)?roundToWhole(grp.exam_score):'-'}}
                                                            </td>
                                                        </template>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 13px;width: 35%;">Total Score ({{configuration.exam_max_score + configuration.ca_max_score}})</td>
                                                        <td class="text-center" v-for="r in report" :key="r.id">
                                                            <span :class="{'text-danger':r.result.color}">{{r.result.overall_total ? roundToWhole(r.result.overall_total):'-'}}</span>
                                                        </td>
                                                        <template>
                                                            <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                <span :class="{'text-danger':grp.color}">{{grp.overall_total ? roundToWhole(grp.overall_total):'-'}}</span>
                                                            </td>
                                                        </template>
                                                    </tr>
                                                    <template v-if="result_data.session_term.term_id == 3">
                                                        <tr>
                                                            <td style="font-size: 13px;width: 35%;">{{configuration.term_percentage == null ? '1st Term score (100%)' : '1st Term score (' +termHeaders.first_term + '%)'}}</td>
                                                            <td class="text-center" v-for="r in report" :key="r.id">
                                                                <span :class="{'text-danger':r.result.color}">{{r.result.first_term_score ? roundToWhole(r.result.first_term_score):'-'}}</span>
                                                            </td>
                                                            <template>
                                                                <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                    <span :class="{'text-danger':grp.color}">{{grp.first_term_score ? roundToWhole(grp.first_term_score):'-'}}</span>
                                                                </td>
                                                            </template>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size: 13px;width: 35%;">{{configuration.term_percentage == null ? '2nd Term score (100%)' : '2nd Term score (' +termHeaders.second_term + '%)'}}</td>
                                                            <td class="text-center" v-for="r in report" :key="r.id">
                                                                <span :class="{'text-danger':r.result.color}">{{r.result.second_term_score ? roundToWhole(r.result.second_term_score):'-'}}</span>
                                                            </td>
                                                            <template>
                                                                <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                    <span :class="{'text-danger':grp.color}">{{grp.second_term_score ? roundToWhole(grp.second_term_score):'-'}}</span>
                                                                </td>
                                                            </template>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size: 13px;width: 35%;">{{configuration.term_percentage == null ? '3rd Term score (100%)' : '3rd Term score (' +termHeaders.third_term + '%)'}}</td>
                                                            <td class="text-center" v-for="r in report" :key="r.id">
                                                                <span :class="{'text-danger':r.result.color}">{{r.result.third_term_score ? roundToWhole(r.result.third_term_score):'-'}}</span>
                                                            </td>
                                                            <template>
                                                                <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                    <span :class="{'text-danger':grp.color}">{{grp.third_term_score ? roundToWhole(grp.third_term_score):'-'}}</span>
                                                                </td>
                                                            </template>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size: 13px;width: 35%;">Weighted Annual Score</td>
                                                            <td class="text-center" v-for="r in report" :key="r.id">
                                                                <span :class="{'text-danger':r.result.color}">{{r.result.overall_third_term_total ? roundToWhole(r.result.overall_third_term_total):'-'}}</span>
                                                            </td>
                                                            <template>
                                                                <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                    <span :class="{'text-danger':grp.color}">{{grp.overall_third_term_total ? roundToWhole(grp.overall_third_term_total):'-'}}</span>
                                                                </td>
                                                            </template>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <td style="font-size: 13px;width: 35%;">Highest Score/Term</td>
                                                        <td class="text-center" v-for="r in report" :key="r.id">
                                                            <span>{{r.result.highest==0 || r.result.highest==null?'-':roundToWhole(r.result.highest)}}</span>
                                                        </td>
                                                        <template>
                                                            <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                <span>{{grp.highest==0 || grp.highest==null?'-':roundToWhole(grp.highest)}}</span>
                                                            </td>
                                                        </template>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 13px;width: 35%;">Lowest Score/Term</td>
                                                        <td class="text-center" v-for="r in report" :key="r.id">
                                                            <span> {{r.result.lowest==0 || r.result.lowest==null?'-':roundToWhole(r.result.lowest)}} </span>
                                                        </td>
                                                        <template>
                                                            <td class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                                <span> {{grp.lowest==0 || grp.lowest==null?'-':roundToWhole(grp.lowest)}} </span>
                                                            </td>
                                                        </template>
                                                    </tr>
                                            </table>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <i>Class Teacher's Comment: {{result_data.class_teachers_comment}}</i>
                                        </div>
                                    </div>
                                        <div class="row my-2">
                                            <div class="col-md-12"></div>
                                        </div>
                                        <div class="row my-2">
                                            <div class="col-md-12">
                                                <i>Name & Sign:</i>
                                            </div>
                                        </div>
                                        <div class="row my-2">
                                            <div class="col-md-12">
                                                <i>Principal's Comment: {{result_data.hos_comment}}</i>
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
                                        <div class="row my-2">
                                            <div class="col-md-12"></div>
                                        </div>
                                        <div class="row my-2">
                                            <div class="col-md-12">
                                                <i>Signature/Date/School Stamp</i>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- this table shows the Affective domain rating of the students/pupils -->
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="table-responsive">
                                                    <table>
                                                        <tr>
                                                            <th colspan="2" style="font-size: 15px;">AFFECTIVE DOMAIN RATING</th>
                                                            <th>1</th>
                                                            <th>2</th>
                                                            <th>3</th>
                                                            <th>4</th>
                                                            <th>5</th>
                                                        </tr>
                                                        <tr class="inner" v-for="(value,key, index) in affective" :key="key">
                                                            <td>{{index+1}}</td>
                                                            <td>{{key}}</td>
                                                            <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                            <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                            <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                            <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                            <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                        </tr>
                                                    </table>
                                                    </div>
                                                    <!-- this table shows the psycomotive domain and skills rating of the students/pupils -->
                                                    <div class="table-responsive my-3">
                                                        <table style="text-align:left;">
                                                            <tr>
                                                                <th colspan="2" style="font-size: 15px;">PSYCHOMOTOR/SKILLS</th>
                                                                <th>1</th>
                                                                <th>2</th>
                                                                <th>3</th>
                                                                <th>4</th>
                                                                <th>5</th>
                                                            </tr>
                                                            <tr class="inner" v-for="(value,key,index) in psychomotor" :key="key">
                                                                <td>{{index+1}}</td>
                                                                <td>{{key}}</td>
                                                                <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                                <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                                <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                                <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                                <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                            </tr>
                                                        </table>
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
                                            <!-- this table shows the code numbers and meaning for rating the students/pupils -->
                                            <div class="col-md-4">
                                                <div class="rating">
                                                    <table style="text-align:center;">
                                                        <tr>
                                                            <th>KEY TO RATING</th>
                                                            <th>code</th>
                                                        </tr>
                                                        <tr>
                                                            <td>Excellent</td>
                                                            <td>=5</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Maintains High Level</td>
                                                            <td>=4</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Acceptance Level</td>
                                                            <td>=3</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Minimal Level</td>
                                                            <td>=2</td>
                                                        </tr>
                                                        <tr>
                                                            <td>No Regard</td>
                                                            <td>=1</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <!-- this table shows the Club or Youth organization of the students/pupils -->
                                                <div class="organization my-3">
                                                    <table>
                                                        <tr>
                                                            <th style="text-align:center;height: 40px;">CLUB, YOUTH ORGANIZATION ETC.</th>
                                                        </tr>
                                                        <tr style="text-align:center; height: 40px;"><td>Organization</td></tr>
                                                        <tr style="height: 20px;"><td></td></tr>

                                                        <tr style="text-align:center; height: 40px;"><td>Office Held</td></tr>
                                                        <tr style="height: 20px;"><td></td></tr>

                                                        <tr style="text-align:center; height: 40px;"><td>Significant Contributions</td></tr>
                                                        <tr style="height: 20px;"><td></td></tr>

                                                    </table>
                                                </div>
                                            </div>
                                            <!-- this table shows physical development and Health of the students/pupils -->
                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <h4>PHYSICAL DEVELOPMENT & HEALTH</h4>
                                                    <table>
                                                        <tr>
                                                            <th colspan="2">HEIGHT</th>
                                                            <th colspan="2">WEIGHT</th>
                                                            <th colspan="2">STUDENT'S HOUSE</th>
                                                        </tr>
                                                        <tr style="text-align: center; font-size: 13px;">
                                                            <td>Beginning of Term</td>
                                                            <td>End of Term</td>
                                                            <td>Beginning of Term</td>
                                                            <td>End of Term</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr style="text-align:right;font-size: 13px;">
                                                            <td>M</td>
                                                            <td>M</td>
                                                            <td>Kg</td>
                                                            <td>Kg</td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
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
import teachComment from "./TeacherComment";
import admincomment from "./AdminComment";

import vueEasyPrint from "vue-easy-print";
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
    admincomment,
    teachComment,
    'vue-easy-print' : vueEasyPrint,
    heightWeight,

  },
  props: ['registration_id', 'type', 'isVerification', 'sub_school_id'],
  metaInfo() {
    return {
      title: "EDUTAMS - Student Result"
    };
  },

  mounted(){
    this.getResultData();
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

}
</script>
<style scoped>
  table, th, tr, td{
    border: black solid 1px;
}
.rot{
    position: relative;
    height: 255px;
    white-space: nowrap;
    width: 200px;
}
.wrap1{
   writing-mode: vertical-rl;
     transform: rotateZ(180deg);
     white-space: nowrap;
     text-align: center;
}
.wrap{
    position: absolute;
    transform: rotate(-90deg);
}

</style>
