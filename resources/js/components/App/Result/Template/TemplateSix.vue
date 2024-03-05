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
                </div>

                <div class="card-body m-4" id="reportCard">
                    <vue-easy-print tableShow ref="easyPrint">
                        <!-- <div class="container" style="font-weight:bold;"> -->
                        <div class="card p-3">
                            <!-- <div class="card-header"> -->
                                <div class="row ">
                                    <div class="col-md-12 text-center">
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
                                    </div>
                                </div>
                            <!-- </div> -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th colspan="1" width="30%">Student Name</th>
                                                        <th colspan="4" width="40%">{{result_data.users.lname + ' ' + result_data.users.fname + ' ' + result_data.users.mname}}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td width="15%">Admission No : {{result_data.users.user_id}}</td>
                                                        <!-- <td width="10%"></td> -->
                                                        <td width="15%">School</td>
                                                        <td width="15%">Sports</td>
                                                        <td width="15%">Other Organized Activities</td>
                                                    </tr>
                                                    <tr>
                                                        <td width="15%">No. of Times School Opened/Activities Held:</td>
                                                        <!-- <td width="10%"></td> -->
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="5%">No. of Times Present:</td>
                                                        <!-- <td width="10%"></td> -->
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="5%">No. of Times Punctual:</td>
                                                        <!-- <td width="10%"></td> -->
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="5%">No. of Times Absent:</td>
                                                        <!-- <td width="10%"></td> -->
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                        <td width="15%"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                        <img :src="result_data.users.image" alt="student_image" style="width:200px; border:2px solid black;">
                                    <!-- <div class="passport">
                                    </div> -->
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

                                <div class="row mt-3 mb-3 ">
                                    <div class="col-md-12 col-12 text-center" style="font-weight:bold;">
                                        <div class="row ">
                                            <div class="col-md-3">Class : {{result_data.class_name + ' ' + result_data.arm_name}}</div>
                                            <!-- <div class="col-md-2"></div> -->
                                            <div class="col-md-4">Number in Class : {{armPopulation}}</div>
                                            <!-- <div class="col-md-1"></div> -->
                                            <div class="col-md-4">Class Teacher:</div>
                                            <!-- <div class="col-md-1">10</div> -->
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered" style="padding:0px;">
                                                        <thead>
                                                            <tr class="inner">
                                                                <th>S/N</th>
                                                                <td style="width:30%; vertical-align:bottom;">Subject</td>
                                                                <td v-for="(t,index) in tests" :key="t.index">
                                                                    <center><p class="rotate">Test {{index+1}} ({{t[1].max_score}}%)</p></center>
                                                                </td>
                                                                <td>
                                                                    <center><p class="rotate text-center">Average ({{configuration.ca_max_score}}%)</p></center>
                                                                </td>
                                                                <td>
                                                                    <center><p class="rotate text-center">Exam ({{configuration.exam_max_score}}%)</p></center>
                                                                </td>
                                                                <td>
                                                                    <center><p class="rotate text-center">Total(100%)</p></center>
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
                                                                <td>
                                                                    <center><p class="rotate text-center">Subject Position</p></center>
                                                                </td>
                                                                <td>
                                                                    <center><p class="rotate text-center" style="right:-3px;">Grade</p></center>
                                                                </td>
                                                                <td style="vertical-align: bottom;">
                                                                    <center><p>Teacher's Remark</p></center>
                                                                </td>
                                                            </tr>
                                                        </thead>
                                                        <thead>
                                                            <!-- <tr>
                                                                <th></th>
                                                                <th width="30%" class="text-right">Marks Obtainable</th>
                                                                <th width="5%">100</th>
                                                                <th>100</th>
                                                                <th>100</th>
                                                                <th>100</th>
                                                                <th>100</th>
                                                                <th>100</th>
                                                                <th>100</th>
                                                                <td>100</td>
                                                                <td>100</td>
                                                            </tr> -->
                                                        </thead>
                                                        <tbody>
                                                            <tr class="inner" v-for="(r, index) in report" :key="r.id">
                                                                <td>{{index + 1}}</td>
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
                                                                    <span>{{result_data.session_term.term_id == 3 ? r.result.third_term_arm_pos : r.result.arm_pos}}</span>
                                                                </td>
                                                                <td class="text-center" ><span :class="{'text-danger':r.result.color}"> {{r.result.grade}}</span></td>
                                                                <td class="text-center"><span :class="{'text-danger':r.result.color}">{{r.result.remark}} </span> </td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody v-if="grouped_subject">
                                                            <tr v-for="(grp, i) in grouped_subject" :key="grp.subject_group_id">
                                                                <td>{{report.length+i+1}}</td>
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
                                                                    <span>{{result_data.session_term.term_id == 3 ? grp.third_term_arm_pos : grp.arm_pos}}</span>
                                                                </td>
                                                                <!-- <td class="text-center">{{r.unit}}</td> -->
                                                                <td class="text-center" ><span :class="{'text-danger':grp.color}"> {{grp.grade}}</span></td>
                                                                <!-- <td class="text-center"><span :class="{'text-danger':grp.color}">{{r.exam_score | getPoint(r.ca,grade)}} </span></td> -->
                                                                <td class="text-center"><span :class="{'text-danger':grp.color}">{{grp.remark}} </span> </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3 mb-3 ">
                                        <div class="col-md-12  text-center" style="font-weight:bold;">
                                            <div class="row ">
                                                <div class="col-md-4">No. Examined : {{armPopulation}} </div>
                                                <!-- <div class="col-md-2">3</div> -->
                                                <div class="col-md-4">Aggregate : {{roundToTwo(((result_data.session_term.term_id == 3 ? Number(result_data.all_term_total_score) : Number(result_data.total_score)) / Number((result_data.subjects_taken * 100)))*100)}}%</div>
                                                <!-- <div class="col-md-2">67.9%</div> -->
                                                <div class="col-md-4">Position : {{result_data.session_term.term_id == 3 ? result_data.all_term_overall_arm_position : result_data.overall_arm_position}}</div>
                                                <!-- <div class="col-md-2">2</div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th colspan="" width="30%">CHARACTER DEVELOPMENT</th>
                                                        <th colspan="" >5</th>
                                                        <th colspan="" >4</th>
                                                        <th colspan="" >3</th>
                                                        <th colspan="" >2</th>
                                                        <th colspan="" >1</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(value,key) in affective" :key="key">
                                                        <td width="15%">{{key}}</td>
                                                        <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                    </tr>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th colspan="" width="30%">PRACTICAL SKILLS</th>
                                                        <th colspan="" >5</th>
                                                        <th colspan="" >4</th>
                                                        <th colspan="" >3</th>
                                                        <th colspan="" >2</th>
                                                        <th colspan="" >1</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(value,key) in psychomotor" :key="key">
                                                        <td width="15%">{{key}}</td>
                                                        <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th colspan="" class="text-center" width="40%">REMARKS AND SIGNATURES</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="nomenclature == ''">
                                                        <td width="15%">Class Teacher: {{result_data.class_teachers_comment}}</td>

                                                    </tr>
                                                    <tr v-if="nomenclature != ''">
                                                        <td width="15%">{{teacherNomen}}: {{result_data.class_teachers_comment}}</td>

                                                    </tr>

                                                    <!-- <tr>
                                                        <td width="15%">Sport Master</td>

                                                    </tr>
                                                    <tr>
                                                        <td width="5%">Guidance and Counsellor</td>

                                                    </tr> -->
                                                    <tr v-if="nomenclature == ''">
                                                        <td width="5%">Principal: {{result_data.hos_comment}}</td>

                                                    </tr>
                                                    <tr v-if="nomenclature != ''">
                                                        <td width="5%">{{adminNomen}}: {{result_data.hos_comment}}</td>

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
                                                                <p class="font-weight-bold">Total number of times present: {{ days_present == 0 ? 0 : current.days && days_present > current.days ? current.days : days_present+' times'}} </p>
                                                                <p class="font-weight-bold">Total number of times absent: {{ (current.days == null ? 0 : current.days) - (days_present == 0 ? 0 : current.days && days_present > current.days ? current.days : days_present)+' times'}} </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>


                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <td colspan="" width="40%">Next Term Begins</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="" class="text-right" width="40%">{{school_date.resumption_date}} </td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td width="15%">Next Term Fees</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="" class="text-right" width="40%">. </td>
                                                    </tr>
                                                    <!-- <tr>
                                                        <td colspan="" width="40%">PROMOTIONAL INFORMATION</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="" class="text-right" width="40%"> .</td>
                                                    </tr> -->

                                                </tbody>
                                            </table>

                                            <div class="" style="">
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
                        </div>
                    </vue-easy-print>

        <!-- </div>  -->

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
        <!-- </div> -->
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
 .passport{
        border:2px solid black;
        width:205px !important;
        height:205px !important;
    }

    .rotate{
        writing-mode: vertical-rl;
        transform: rotateZ(180deg);
        white-space: nowrap;
        text-align: center;
        /* transform: rotate(270deg); */
        /* position: relative;
        height: 300px;
        white-space: nowrap;
        width: 200px; */
    }

    .roll{
        position: absolute;
        transform: rotate(-90deg);
        right: -40px;
        top:205px;
    }
    .roll1{
        right:-30px;
        top:220px;
    }
    .roll2{
        top:192px;
        right:-55px;
    }

    .roll3{
        top:212px;
        right:-50px;
    }

    .roll4{
        right:-90px;
        top:174px;
    }

    .roll5{
        right:-120px;
        top:143px;
    }

    .roll6{
        right:-40px;
        top:215px;
    }

    .roll7{
        top:235px;
        right:-20px;
    }
    .roll8{
        top:195px;
        right:-60px;
    }
    .roll9{
        top:200px;
        right:-60px;
    }
    /* tr, td{
        border-collapse:collapse;
    } */

    .roll11{
        top:200px;
    }

    .roll10{
        top:195px;
        right:-60px;
    }
    .roll12{
        top:200px;
        right:-55px;
    }

    .rollplus{
        right:-53px;
    }
</style>
