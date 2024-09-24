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
        <div class="btn-actions-pane-right actions-icon-btn">
          <a
            :href="`${$page.app.web_url}/bursary/invoice/${$page.tenant.id}/${studentID}/${burActiveSesTerm.value}`"
            target="_blank"
            type="button"
            tabindex="0"
            class="btn btn-alternate btn-lg"
          >
            <i class="pe-7s-print mr-2"></i>
            <b>Print Invoice</b>
          </a>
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
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn mr-2"
              >
                <input
                  type="checkbox"
                  @click="selectAllCompulsory(compulsoryAll)"
                  class="mr-2"
                  v-model="compulsoryAll"
                />
                Select all compusory payments
              </div>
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
                  <th width="14%">Select</th>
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
                      <center class="checkbox">
                        <b-form-checkbox
                          size="lg"
                          v-model="sche.checked"
                          @change="compulsoryCheckFunc($event, sche.id)"
                        ></b-form-checkbox>
                      </center>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="6"></td>
                    <td colspan="1">
                      <b>TOTAL {{ compulsorySum | toCurrency }} </b>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div v-else>
            <div class="alert alert-info">
              <h3>NO PENDING COMPULSORY PAYMENT</h3>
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
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn mr-2"
              >
                <input
                  type="checkbox"
                  @click="selectAllOptional(optionalAll)"
                  class="mr-2"
                  v-model="optionalAll"
                />
                Select all optional payments
              </div>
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
                  <th width="14%">Select</th>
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
                    <td>
                      <center class="checkbox">
                        <b-form-checkbox
                          size="lg"
                          v-model="sche.checked"
                          @change="optionalCheckFunc($event, sche.id)"
                        ></b-form-checkbox>
                      </center>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="6"></td>
                    <td colspan="1">
                      <b>TOTAL {{ optionalSum | toCurrency }} </b>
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

          <div
            class="main-card mb-3 card shadow-none"
            v-if="optionalSchedule.length > 0 || compulsorySchedule.length > 0"
          >
            <center class="pt-4 pb-4">
              <h5>
                Total Payable Amount (NGN)<b> {{ totalAmount }} </b>
              </h5>
              <div>
                <button
                  v-if="payChannel == 'cash'"
                  class="btn btn-alternate mt-2 mr-2"
                  @click="updateInvoice"
                >
                  <h4>Update Invoice</h4>
                </button>
                <button
                  class="btn btn-primary mt-2"
                  @click="payNow(payChannel)"
                >
                  <h4>{{ payChannel == "cash" ? "Post Cash" : "Pay Now" }}</h4>
                </button>
              </div>
            </center>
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
import InstInput from "./InstSettingsInput";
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
      compulsorySchedule: [],
      optionalSchedule: [],
      sessionTerm: "",
      instSetting: "",
      optionalSum: 0,
      compulsorySum: 0,
      checkedOptional: "",
      owingStatus: "",
      dataChange: Math.random(),
      sesterm: [],
      selectedSesTerm: "",
      burActiveSesTerm: "",
      compulsoryAll: false,
      optionalAll: false,
    };
  },
  filters: {
    toCurrency(value) {
      return Number(value).toLocaleString();
    },
  },
  methods: {
    //select all compulsory
    selectAllCompulsory(compulsoryAll) {
      /////if package is false? mark all 'true' else mark 'false'
      if (this.compulsoryAll == false) {
        this.compulsoryAll = true;
        this.compulsorySchedule.forEach((mod) => {
          mod.checked = true;
        });
        let comp = this.compulsorySchedule;
        this.compulsorySum = comp.reduce(
          (accumulator, current) => accumulator + Number(current.instValue),
          0
        );
        // console.log(this.compulsorySum);
      } else {
        this.compulsoryAll = false;
        this.compulsorySchedule.forEach((mod) => {
          mod.checked = false;
        });
        this.compulsorySum = 0;
      }
    },
    //select all compulsory
    selectAllOptional(optionalAll) {
      /////if package is false? mark all 'true' else mark 'false'
      if (optionalAll == false) {
        optionalAll = true;
        this.optionalSchedule.forEach((mod) => {
          mod.checked = true;
        });
        this.optionalSum = this.optionalSchedule.reduce(
          (accumulator, current) => accumulator + Number(current.instValue),
          0
        );
      } else {
        optionalAll = false;
        this.optionalSchedule.forEach((mod) => {
          mod.checked = false;
        });
        this.optionalSum = 0;
      }
    },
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
          // swal("Error", "Unable to fetch Data ", "error");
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
            this.compulsoryAll = false;
            this.optionalAll = false;
          })
          .catch((err) => {
            swal("Error", err.response.data.message, "error");
          })
          .finally((er) => {
            this.Loading = false;
          });
      }
    },

    updateInvoice() {
      this.$swal({
        icon: "warning",
        title: "Update student invoice with selected payments",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.Loading = true;
          const checkedData = this.optionalSchedule.filter(
            (sche) => sche.checked
          );

          const checkedIds = checkedData.map((sche) => ({
            schedule_id: sche.id,
            amount: sche.payable,
            user_id: this.studentID,
            session_term_id: sche.session_term_id,
          }));

          // Filter the optionalSchedule to get only the unchecked items
          const uncheckedData = this.optionalSchedule.filter(
            (sche) => !sche.checked
          );

          // Extract the IDs of the unchecked items
          const uncheckedIds = uncheckedData.map((sche) => ({
            schedule_id: sche.id,
            user_id: this.studentID,
          }));

          axios
            .post(
              this.$route("bursary.optional-invoice-payment", {
                checkedPayload: checkedIds,
                uncheckedPayload: uncheckedIds,
              })
            )
            .then((response) => {
              toastr["success"]("Invoice Updated Successfully", "Success");
            })
            .catch((error) => {
              // Handle errors
              console.error("Error updating data:", error);
            })
            .finally(() => (this.Loading = false));
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    optionalCheckFunc(value, scheID) {
      this.optionalSchedule.forEach((sche) => {
        if (sche.id == scheID) {
          let amount;
          if (value == true) {
            this.optionalSum = sche.instValue + this.optionalSum;
          }
          if (value == false) {
            this.optionalSum = this.optionalSum - sche.instValue;
          }
        }
      });
    },
    compulsoryCheckFunc(value, scheID) {
      this.compulsorySchedule.forEach((sche) => {
        if (sche.id == scheID) {
          if (value == true) {
            this.compulsorySum = sche.instValue + this.compulsorySum;
          }
          if (value == false) {
            this.compulsorySum = this.compulsorySum - sche.instValue;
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
    payNow(payChannel) {
      let schedules = [];
      this.compulsorySchedule.forEach((sche) => {
        if (sche.checked == true) {
          schedules.push(sche);
        }
      });
      this.optionalSchedule.forEach((sche) => {
        if (sche.checked == true) {
          schedules.push(sche);
        }
      });

      if (schedules.length == 0) {
        return swal("Error", "You have not made any selection", "error");
      }

      let sum = 0;
      let errors = [];
      schedules.forEach((sche) => {
        if (!sche.instValue) {
          this.instSetting == "percentage"
            ? errors.push(
                "Select an instalment option for " +
                  sche.paymentname.name +
                  "<br>"
              )
            : errors.push("Enter amount for " + sche.paymentname.name + "<br>");
        } else {
          let amount;
          amount = Number(sche.instValue);
          sche.instValue = amount;
          if (payChannel === "card") {
            if (Number(amount) < 50 || Number(amount) > Number(sche.payable)) {
              errors.push(
                "Enter amount between 50 - " +
                  sche.payable +
                  " for " +
                  sche.paymentname.name +
                  "<br>"
              );
            }
            sum = amount + sum;
          } else {
            if (Number(amount) < 0 || Number(amount) > Number(sche.payable)) {
              errors.push(
                "Enter amount between 0 - " +
                  sche.payable +
                  " for " +
                  sche.paymentname.name +
                  "<br>"
              );
            }
            sum = amount + sum;
          }
        }
      });

      if (errors.length > 0) {
        return this.$swal({
          icon: "error",
          title: "Error",
          html: errors,
        });
      } else {
        this.Loading = true;
        this.$swal({
          icon: "info",
          title: "Are you sure?",
          text: "Pay " + sum,
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
        }).then((result) => {
          if (result.value) {
            payChannel == "cash"
              ? this.payNowCash(schedules, payChannel)
              : this.payNowCard(schedules, payChannel);
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.Loading = false;
          }
        });
      }
    },
    payNowCash(schedules, payChannel) {
      schedules.forEach((sche) => {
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
        Object.assign(sche, { user_id: this.studentID });
        Object.assign(sche, { payment_type: payChannel });
      });
      let formData = new Form(schedules);
      formData
        .post("/bursary/register/cashpay-gross")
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
    payNowCard(schedules, payChannel) {
      var d = new Date();
      let bulk_orderid =
        this.studentID + d.getTime() + Math.floor(Math.random() * 100 + 1);
      schedules.forEach((sche) => {
        Object.assign(sche, { user_id: this.studentID });
        Object.assign(sche, {
          orderid:
            this.studentID + d.getTime() + Math.floor(Math.random() * 100 + 1),
        });
        Object.assign(sche, { bulk_orderid: bulk_orderid });
        Object.assign(sche, { fname: this.$page.auth.user.fname });
        Object.assign(sche, { lname: this.$page.auth.user.lname });
        Object.assign(sche, { tenant_id: this.$page.tenant.id });
        Object.assign(sche, { pub_key: this.$page.gateway.gateway_public_key });
        Object.assign(sche, {
          admin_email: this.$page.auth.user.payment_email,
        });
        // Object.assign(sche, { admin_email: this.$page.auth.user.user_id.replace(/\\/g, '') + '@edutams.net' })
        Object.assign(sche, { admin_phone: this.$page.tenant.admin_phone });
        Object.assign(sche, { base_url: "http://" + this.$page.app.url });
        Object.assign(sche, { payment_type: payChannel });
      });
      let formData = new Form(schedules);
      formData
        .post("/bursary/pending/payment")
        .then(({ data }) => {
          eventBus.$emit("pendingPayRegistered", {
            data: data.data,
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
        if (sche.checked == true) {
          sum = Number(sum) + Number(sche.payable);
        }
      });
      this.compulsorySum = sum;
    },
  },
  computed: {
    totalAmount() {
      return Number(this.compulsorySum + this.optionalSum);
    },
  },
};
</script>

<style scoped></style>