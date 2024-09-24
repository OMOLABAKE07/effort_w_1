<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
      <VueElementLoading
        :active="Loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header-tab card-header">
        <div
          v-if="purpose !== 'admission'"
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i
            class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"
          ></i>
          Payment Information
          <b v-if="sessionTerm != ''">
            ({{
              sessionTerm.session.sesname + " " + sessionTerm.term.term_name
            }})
          </b>
        </div>
        <div
          v-else
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i
            class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"
          ></i>
          Payment Information for admission
        </div>
      </div>
      <div class="card-body">
        <div v-if="purpose !== 'admission'" class="col-md-4 col-12 mt-3 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Session & Term</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="selectedSesTerm"
              @change="getStudentSchedules()"
            >
              <option v-for="st in sesterm" :value="st.id" :key="st.id">
                {{ st.session.sesname + " " + st.term.term_name }}
              </option>
            </select>
          </div>
        </div>
        <div class="alert alert-warning" v-if="owingStatus == 'owing'">
          Note: You need to pay for the previous term you owe before you can pay
          for this term.
        </div>
        <div v-if="owingStatus == 'not_registered'">
          <div class="alert alert-warning">
            you are not registered for the term
          </div>
        </div>
        <div v-else>
          <!-- compulsory pay single -->
          <div
            class="main-card mb-1 card shadow-none"
            v-if="compulsorySchedule.length > 0"
          >
            <div class="card-header">
              <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate"></i
              >Compulsory Payment &nbsp;
              <b-badge href="#" variant="info" id="comp" pill
                ><i class="fa fa-question" aria-hidden="true"></i
              ></b-badge>
              <b-popover
                target="comp"
                :placement="'right'"
                title="Compulsory Pay"
                triggers="hover focus"
                :content="'Here show the lists of required fee you need to pay.'"
              >
              </b-popover>
            </div>
            <div class="card-body table-responsive">
              <table
                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
              >
                <thead>
                  <th>#</th>
                  <th>Pay Description</th>
                  <th>Amount (NGN)</th>
                  <th>Paid (NGN)</th>
                  <th>Installment</th>
                  <th>Payable (NGN)</th>
                  <th width="8%">Action</th>
                </thead>
                <tbody>
                  <tr
                    v-for="(sche, index) in compulsorySchedule"
                    :key="sche.id"
                  >
                    <td>{{ index + 1 }}</td>
                    <td>{{ sche.paymentname.name }}</td>
                    <td>{{ sche.amount }}</td>
                    <td>{{ sche.paid }}</td>
                    <td>
                      <InstInput
                        :instSetting="instSetting"
                        :paid="sche.paid"
                        :scheID="sche.id"
                        :installment="sche.payinstalment"
                        :payOption="'COMPULSORY'"
                        @instData="getInstData($event)"
                      />
                    </td>
                    <td :key="dataChange">{{ sche.instValue | toCurrency }}</td>
                    <td>
                      <button
                        class="btn btn-primary btn-sm"
                        @click="payNow(sche, payChannel)"
                      >
                        Pay Now
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="5"></td>
                    <td colspan="2">
                      <b>TOTAL(NGN) {{ compulsorySum | toCurrency }} </b>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else>
            <div class="alert alert-info">
              <h3>NO PENDING COMPULSORY PAYMENT 5</h3>
            </div>
          </div>
          <!-- optional pay single -->
          <div
            class="main-card mb-1 card shadow-none"
            v-if="optionalSchedule.length > 0"
          >
            <div class="card-header">
              <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate"></i>
              Optional Payments &nbsp;
              <b-badge href="#" variant="info" id="optn" pill
                ><i class="fa fa-question" aria-hidden="true"></i
              ></b-badge>
              <b-popover
                target="optn"
                :placement="'right'"
                title="Optional Pay"
                triggers="hover focus"
                :content="'Here shows the list of elective fee you need to pay.'"
              >
              </b-popover>
            </div>
            <div class="card-body table-responsive">
              <table
                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
              >
                <thead>
                  <th>#</th>
                  <th>Pay Description</th>
                  <th>Amount (NGN)</th>
                  <th>Paid (NGN)</th>
                  <th>Installment</th>
                  <th>Payable (NGN)</th>
                  <th width="8%">Action</th>
                </thead>
                <tbody>
                  <tr v-for="(sche, index) in optionalSchedule" :key="sche.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ sche.paymentname.name }}</td>
                    <td>{{ sche.amount }}</td>
                    <td>{{ sche.paid }}</td>
                    <td>
                      <InstInput
                        :instSetting="instSetting"
                        :paid="sche.paid"
                        :scheID="sche.id"
                        :installment="sche.payinstalment"
                        :payOption="'OPTIONAL'"
                        @instData="getInstData($event)"
                      />
                    </td>
                    <td :key="dataChange">{{ sche.instValue | toCurrency }}</td>
                    <!-- <td>
                                      <center class="checkbox">
                                          <b-form-checkbox size="lg" v-model="sche.checked" @change="optionalCheckFunc($event, sche.id)"></b-form-checkbox>
                                      </center>
                                  </td> -->
                    <td>
                      <button
                        class="btn btn-primary btn-sm"
                        @click="payNow(sche, payChannel)"
                      >
                        Pay Now
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="5"></td>
                    <td colspan="2">
                      <b>TOTAL (NGN) {{ optionalSum | toCurrency }} </b>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else>
            <div class="alert alert-info" v-if="purpose !== 'admission'">
              <h3>NO PENDING OPTIONAL PAYMENT</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import InstInput from "@/components/App/Bursary/PayInfo/InstSettingsInput";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    InstInput,
  },
  props: {
    studentID: String,
    purpose: String,
    batchId: Number,
    payChannel: String,
  },
  data() {
    return {
      Loading: false,
      compulsorySchedule: [
        {
          id: 22,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 2,
          bursary_payment_name_id: 3,
          amount: 167460,
          created_at: "2020-11-07T14:49:38.000000Z",
          updated_at: "2020-11-07T14:49:38.000000Z",
          paymentname: {
            id: 3,
            name: "JS School Fee",
            code: "school_fee",
            is_sys: "YES",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "1014673763",
            account_name: "TAI SOLARIN UNIV OF EDUCATION SECONDARY SCHOOL",
            rev_code: "REV_619826900793",
            modules: null,
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-07T13:36:32.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 2,
            code: null,
            is_sys: "NO",
            inst1: "60",
            inst2: "40",
            status: "active",
            created_at: "2020-11-07T14:14:46.000000Z",
            updated_at: "2020-11-07T14:14:46.000000Z",
          },
          payable: 167460,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 167460,
        },
        {
          id: 265,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 5,
          amount: 10000,
          created_at: "2020-11-08T13:23:49.000000Z",
          updated_at: "2020-11-08T13:23:49.000000Z",
          paymentname: {
            id: 5,
            name: "Exam Fee (Junior WAEC)",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "1014673763",
            account_name: "TAI SOLARIN UNIV OF EDUCATION SECONDARY SCHOOL",
            rev_code: "REV_390323263358",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:39:32.000000Z",
            updated_at: "2020-11-19T13:57:49.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 10000,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 10000,
        },
        {
          id: 268,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 8,
          amount: 3500,
          created_at: "2020-11-08T13:24:50.000000Z",
          updated_at: "2020-11-08T13:24:50.000000Z",
          paymentname: {
            id: 8,
            name: "Valedictory Fee",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "1014673763",
            account_name: "TAI SOLARIN UNIV OF EDUCATION SECONDARY SCHOOL",
            rev_code: "REV_390323263358",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:41:47.000000Z",
            updated_at: "2020-11-19T13:58:52.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 3500,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 3500,
        },
        {
          id: 270,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 9,
          amount: 4500,
          created_at: "2020-11-08T13:25:22.000000Z",
          updated_at: "2020-11-08T13:25:22.000000Z",
          paymentname: {
            id: 9,
            name: "Clearance",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "1014673763",
            account_name: "TAI SOLARIN UNIV OF EDUCATION SECONDARY SCHOOL",
            rev_code: "REV_390323263358",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:43:46.000000Z",
            updated_at: "2020-11-19T13:59:31.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 4500,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 4500,
        },
        {
          id: 294,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 19,
          amount: 750,
          created_at: "2020-11-08T13:29:38.000000Z",
          updated_at: "2020-11-08T13:29:38.000000Z",
          paymentname: {
            id: 19,
            name: "SRC",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "Wema Bank",
            bank_code: "035",
            account_number: "0232823011",
            account_name: "TAI SOLARIN SECONDARY SCHOOL STUDENT REPRESENTATIV",
            rev_code: "REV_379505658053",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:57:57.000000Z",
            updated_at: "2020-11-07T13:57:57.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 750,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 750,
        },
        {
          id: 299,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 21,
          amount: 1000,
          created_at: "2020-11-08T13:30:16.000000Z",
          updated_at: "2020-11-08T13:30:16.000000Z",
          paymentname: {
            id: 21,
            name: "Student Foundation",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "2046039046",
            account_name: "TAI SOLARIN EDUCATION SEC SCHOOL",
            rev_code: "REV_555691410257",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:59:33.000000Z",
            updated_at: "2020-11-07T13:59:33.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 1000,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 1000,
        },
        {
          id: 310,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 20,
          amount: 3300,
          created_at: "2020-11-08T13:32:05.000000Z",
          updated_at: "2020-11-08T13:32:05.000000Z",
          paymentname: {
            id: 20,
            name: "PTA Levy",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "1018818296",
            account_name: "TASUESS PTA",
            rev_code: "REV_611512652928",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:58:44.000000Z",
            updated_at: "2020-11-07T13:58:44.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 3300,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 3300,
        },
        {
          id: 921,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 22,
          amount: 15500,
          created_at: "2021-01-14T12:16:32.000000Z",
          updated_at: "2021-01-14T12:16:32.000000Z",
          paymentname: {
            id: 22,
            name: "Lesson Fee and others",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "COMPULSORY",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "2054821239",
            account_name: "TASUESS LESSON FEE ACCOUNT",
            rev_code: "REV_739907625873",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T14:00:16.000000Z",
            updated_at: "2021-01-06T13:22:17.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 15500,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 15500,
        },
      ],
      optionalSchedule: [
        {
          id: 274,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 10,
          amount: 1500,
          created_at: "2020-11-08T13:26:22.000000Z",
          updated_at: "2020-11-08T13:26:22.000000Z",
          paymentname: {
            id: 10,
            name: "TIE",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "OPTIONAL",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "2055785594",
            account_name: "TASUESS UNIFORM ACCOUNT",
            rev_code: "REV_390323263358",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:44:16.000000Z",
            updated_at: "2021-01-06T13:49:34.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 1500,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 1500,
        },
        {
          id: 280,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 11,
          amount: 2700,
          created_at: "2020-11-08T13:27:16.000000Z",
          updated_at: "2020-11-08T13:27:16.000000Z",
          paymentname: {
            id: 11,
            name: "Beret",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "OPTIONAL",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "2055785594",
            account_name: "TASUESS UNIFORM ACCOUNT",
            rev_code: "REV_625513677210",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:45:07.000000Z",
            updated_at: "2020-11-19T14:01:27.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 2700,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 2700,
        },
        {
          id: 285,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 12,
          amount: 700,
          created_at: "2020-11-08T13:28:06.000000Z",
          updated_at: "2020-11-08T13:28:06.000000Z",
          paymentname: {
            id: 12,
            name: "Socks",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "OPTIONAL",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "2055785594",
            account_name: "TASUESS UNIFORM ACCOUNT",
            rev_code: "REV_561094243135",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:45:37.000000Z",
            updated_at: "2020-11-07T13:45:37.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 700,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 700,
        },
        {
          id: 321,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 1,
          bursary_payment_name_id: 17,
          amount: 15000,
          created_at: "2020-11-08T13:33:46.000000Z",
          updated_at: "2020-11-08T13:33:46.000000Z",
          paymentname: {
            id: 17,
            name: "Uniform Fees",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "OPTIONAL",
            bank_name: "United Bank For Africa",
            bank_code: "033",
            account_number: "2055785594",
            account_name: "TASUESS UNIFORM ACCOUNT",
            rev_code: "REV_466856565496",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:53:58.000000Z",
            updated_at: "2020-11-07T13:53:58.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 1,
            code: "100",
            is_sys: "YES",
            inst1: "100",
            inst2: "0",
            status: "active",
            created_at: "2020-11-04T19:04:09.000000Z",
            updated_at: "2020-11-04T19:04:09.000000Z",
          },
          payable: 15000,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 15000,
        },
        {
          id: 483,
          sub_school_id: 1,
          class_id: 3,
          session_term_id: 1,
          bursary_payment_category_id: 5,
          bursary_instalment_id: 2,
          bursary_payment_name_id: 24,
          amount: 240000,
          created_at: "2020-11-15T16:36:25.000000Z",
          updated_at: "2020-11-15T16:36:25.000000Z",
          paymentname: {
            id: 24,
            name: "Hostel Fee",
            code: null,
            is_sys: "NO",
            applicable_to_prospective: "NO",
            pay_option: "OPTIONAL",
            bank_name: "Wema Bank",
            bank_code: "035",
            account_number: "0122546433",
            account_name: "TASUESS Boarding",
            rev_code: "REV_705702280928",
            modules: "[]",
            status: "active",
            created_at: "2020-11-07T13:57:18.000000Z",
            updated_at: "2020-11-07T13:57:18.000000Z",
            fee_bearer: "client",
          },
          payinstalment: {
            id: 2,
            code: null,
            is_sys: "NO",
            inst1: "60",
            inst2: "40",
            status: "active",
            created_at: "2020-11-07T14:14:46.000000Z",
            updated_at: "2020-11-07T14:14:46.000000Z",
          },
          payable: 240000,
          bulk_fee_bearer: "client",
          paid: 0,
          checked: false,
          instValue: 240000,
        },
      ],
      sessionTerm: "",
      instSetting: "percentage",
      optionalSum: 0,
      compulsorySum: 0,
      checkedOptional: "",
      owingStatus: "",
      dataChange: Math.random(),
      sesterm: [
        {
          id: 1,
          session_id: 5,
          term_id: 1,
          status: "inactive",
          sub_school_id: 1,
          created_at: "2020-11-04T19:15:29.000000Z",
          updated_at: "2021-01-05T23:26:29.000000Z",
          session: {
            id: 5,
            sesname: "2020/2021",
            status: "active",
            created_at: null,
            updated_at: "2020-11-04T19:04:08.000000Z",
          },
          term: {
            id: 1,
            term_name: "First Term",
            status: "active",
            created_at: null,
            updated_at: null,
          },
        },
        {
          id: 2,
          session_id: 5,
          term_id: 2,
          status: "active",
          sub_school_id: 1,
          created_at: "2020-12-16T10:28:17.000000Z",
          updated_at: "2021-06-08T15:58:30.000000Z",
          session: {
            id: 5,
            sesname: "2020/2021",
            status: "active",
            created_at: null,
            updated_at: "2020-11-04T19:04:08.000000Z",
          },
          term: {
            id: 2,
            term_name: "Second Term",
            status: "active",
            created_at: null,
            updated_at: null,
          },
        },
        {
          id: 3,
          session_id: 5,
          term_id: 3,
          status: "inactive",
          sub_school_id: 1,
          created_at: "2021-06-03T13:03:03.000000Z",
          updated_at: "2021-06-08T15:58:29.000000Z",
          session: {
            id: 5,
            sesname: "2020/2021",
            status: "active",
            created_at: null,
            updated_at: "2020-11-04T19:04:08.000000Z",
          },
          term: {
            id: 3,
            term_name: "Third Term",
            status: "active",
            created_at: null,
            updated_at: null,
          },
        },
      ],
      selectedSesTerm: "",
      burActiveSesTerm: "",
    };
  },
  filters: {
    toCurrency(value) {
      return Number(value).toLocaleString();
    },
  },
  methods: {
    ////get all session term
    getAllSesterm() {
      this.Loading = true;
      axios
        .get(this.$route("bursary.get.all-ses-term"))
        .then((res) => {
          this.sesterm = res.data.sesterm;
          this.burActiveSesTerm = res.data.burActiveSesTerm;
          this.selectedSesTerm = res.data.burActiveSesTerm.value;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Data ", "error");
        })
        .finally((er) => {
          this.Loading = false;
        });
    },
    getStudentSchedules() {
      if (this.purpose == "admission") {
        this.Loading = true;
        axios
          .post(this.$route("bursary.get.student-schedule"), {
            id: this.studentID,
            sesTermID: this.selectedSesTerm,
            purpose: this.purpose,
            batchId: this.batchId,
          })
          .then((res) => {
            this.compulsorySchedule = res.data.compulsorySchedule;
            this.optionalSchedule = res.data.optionalSchedule;
            this.optionalSchedule.forEach((sche) => {
              Object.assign(sche, { checked: false });
              Object.assign(sche, { instValue: sche.payable });
            });
            this.compulsorySchedule.forEach((sche) => {
              Object.assign(sche, { checked: false });
              Object.assign(sche, { instValue: sche.payable });
            });
            this.sessionTerm = res.data.sessionTerm;
            this.instSetting = res.data.instSetting;
            this.owingStatus = res.data.owingStatus;
          })
          .catch((err) => {
            swal("Error", err.response.data.message, "error");
          })
          .finally((er) => {
            this.Loading = false;
          });
      } else {
        this.Loading = true;
        axios
          .post(this.$route("bursary.get.student-schedule"), {
            id: this.studentID,
            sesTermID: this.selectedSesTerm,
          })
          .then((res) => {
            this.compulsorySchedule = res.data.compulsorySchedule;
            this.optionalSchedule = res.data.optionalSchedule;
            this.optionalSchedule.forEach((sche) => {
              Object.assign(sche, { checked: true });
              Object.assign(sche, { instValue: sche.payable });
            });
            this.compulsorySchedule.forEach((sche) => {
              Object.assign(sche, { checked: true });
              Object.assign(sche, { instValue: sche.payable });
            });
            this.sessionTerm = res.data.sessionTerm;
            this.instSetting = res.data.instSetting;
            this.owingStatus = res.data.owingStatus;
          })
          .catch((err) => {
            swal("Error", err.response.data.message, "error");
          })
          .finally((er) => {
            this.Loading = false;
          });
      }
    },
    optionalCheckFunc(value, scheID) {
      this.optionalSchedule.forEach((sche) => {
        if (sche.id == scheID) {
          if (value == true) {
            this.optionalSum = sche.payable + this.optionalSum;
          }
          if (value == false) {
            this.optionalSum = this.optionalSum - sche.payable;
          }
        }
      });
    },
    getInstData(data) {
      if (data.paynameOption == "COMPULSORY") {
        this.compulsorySchedule.forEach((sche) => {
          let amount;
          if (sche.id == data.scheduleID) {
            if (sche.checked == true) {
              this.compulsorySum = this.compulsorySum - sche.instValue;
            }
            this.instSetting == "percentage"
              ? (amount = Number(data.value / 100) * Number(sche.payable))
              : (amount = Number(data.value));
            Object.assign(sche, { instValue: amount });
            Object.assign(sche, { instType: data.type });
            if (sche.checked == true) {
              this.compulsorySum = sche.instValue + this.compulsorySum;
            }
          }
        });
      }

      if (data.paynameOption == "OPTIONAL") {
        this.optionalSchedule.forEach((sche) => {
          let amount;
          if (sche.id == data.scheduleID) {
            if (sche.checked == true) {
              this.optionalSum = this.optionalSum - sche.instValue;
            }
            this.instSetting == "percentage"
              ? (amount = Number(data.value / 100) * Number(sche.payable))
              : (amount = Number(data.value));
            Object.assign(sche, { instValue: amount });
            Object.assign(sche, { instType: data.type });
            if (sche.checked == true) {
              this.optionalSum = sche.instValue + this.optionalSum;
            }
          }
        });
      }

      this.dataChange = Math.random();
    },
    payNow(sche, payChannel) {
      if (!sche.instValue) {
        this.instSetting == "percentage"
          ? swal("Error", "Select an instalment option", "error")
          : swal("Error", "Enter amount", "error");
      } else {
        let amount;
        amount = Number(sche.instValue);
        sche.instValue = amount;
        if (payChannel === "card") {
          if (Number(amount) < 50 || Number(amount) > Number(sche.payable)) {
            swal("Error", "Enter amount between 50 - " + sche.payable, "error");
          } else {
            this.Loading = true;
            this.$swal({
              icon: "info",
              title: "Are you sure?",
              text: "Pay " + amount + " for " + sche.paymentname.name,
              showCancelButton: true,
              confirmButtonText: "Yes Continue!",
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
            }).then((result) => {
              if (result.value) {
                payChannel == "cash"
                  ? this.payNowCash(sche, payChannel)
                  : this.payNowCard(sche, payChannel);
              } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.Loading = false;
              }
            });
          }
        } else {
          if (Number(amount) < 0 || Number(amount) > Number(sche.payable)) {
            swal("Error", "Enter amount between 0 - " + sche.payable, "error");
          } else {
            this.Loading = true;
            this.$swal({
              icon: "info",
              title: "Are you sure?",
              text: "Pay " + amount + " for " + sche.paymentname.name,
              showCancelButton: true,
              confirmButtonText: "Yes Continue!",
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
            }).then((result) => {
              if (result.value) {
                payChannel == "cash"
                  ? this.payNowCash(sche, payChannel)
                  : this.payNowCard(sche, payChannel);
              } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.Loading = false;
              }
            });
          }
        }

        // if(Number(amount) < 50 || Number(amount) > Number(sche.payable)){
        //     swal("Error", "Enter amount between 50 - " + sche.payable, "error")
        // }
      }
    },
    payNowCash(sche, payChannel) {
      var d = new Date();
      Object.assign(sche, { user_id: this.studentID });
      Object.assign(sche, {
        orderid:
          this.studentID + d.getTime() + Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(sche, {
        bulk_orderid:
          this.studentID + d.getTime() + Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(sche, { payment_type: payChannel });
      let formData = new Form(sche);
      formData
        .post("/bursary/register/cashpay")
        .then(({ data }) => {
          this.Loading = false;
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          eventBus.$emit("feePaymentCompleted");
          this.getStudentSchedules();
        })
        .catch((err) => {
          this.Loading = false;
          this.$swal("Error", err.response.data.message, "error");
        });
    },
    payNowCard(sche, payChannel) {
      var d = new Date();
      Object.assign(sche, { user_id: this.studentID });
      Object.assign(sche, {
        orderid: d.getTime() + Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(sche, {
        bulk_orderid: d.getTime() + Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(sche, { fname: this.$page.auth.user.fname });
      Object.assign(sche, { lname: this.$page.auth.user.lname });
      Object.assign(sche, { tenant_id: this.$page.tenant.id });
      Object.assign(sche, { pub_key: this.$page.gateway.gateway_public_key });
      Object.assign(sche, {
        admin_email:
          this.$page.auth.user.user_id.replace(/\\/g, "") + "@wedu.net",
      });
      Object.assign(sche, { admin_phone: this.$page.tenant.admin_phone });
      Object.assign(sche, { base_url: "http://" + this.$page.app.url });
      Object.assign(sche, { payment_type: payChannel });
      var arr = [];
      arr.push(sche);
      let formData = new Form(arr);
      formData
        .post("/bursary/pending/payment")
        .then(({ data }) => {
          eventBus.$emit("pendingPayRegistered", {
            data: arr,
            hash: data.xpress,
          });
        })
        .catch((err) => {
          this.Loading = false;
          this.$swal("Error", err.response.data.message, "error");
        });
    },
  },
  mounted() {
    this.getAllSesterm();
    this.getStudentSchedules();
    eventBus.$on("pendingPayRegistered", (data) => {
      this.makePayment(this.$page.gateway.gateway.code, data.data, data.hash);
    });
    eventBus.$on("PaymentSuccess", (data) => {
      this.Loading = false;
      toastr["success"](this.getMessage("SuccessMessage"), "Success");
      eventBus.$emit("feePaymentCompleted");
      this.getStudentSchedules();
    });
    eventBus.$on("PaymentFailed", (data) => {
      this.Loading = false;
      this.$swal("Error", "Payment Failed", "error");
    });
  },
  watch: {
    optionalSchedule: function () {
      let sum = 0;
      this.optionalSchedule.forEach((sche) => {
        if (sche.checked == true) {
          sum = Number(sum) + Number(sche.payable);
        }
      });
      this.optionalSum = sum;
    },
    compulsorySchedule: function () {
      let sum = 0;
      this.compulsorySchedule.forEach((sche) => {
        sum = Number(sum) + Number(sche.payable);
      });
      this.compulsorySum = sum;
    },
  },
  computed: {},
};
</script>

<style scoped>
</style>