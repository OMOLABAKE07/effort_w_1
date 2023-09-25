<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="main-card mt-5 card mb-5">
        <div class="card-body">
          <div class="row mt-3 mb-3">
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <div
                    class="
                      rounded
                      detail-div
                      d-flex
                      justify-content-between
                      py-2
                      px-2
                    "
                  >
                    <div class="">
                      <span class="rounded-circle"></span>
                    </div>
                    <div class="ml-2">
                      <h3 class="wema-heading">Review FAQ</h3>
                      <div class="wema-text">
                        Check through the FAQ for details about the Wema School Support Loan, Eligibility e.t.c
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div
                    class="
                      rounded
                      detail-div-colored
                      d-flex
                      justify-content-between
                      py-2
                      px-2
                    "
                  >
                    <div class="">
                      <span class="rounded-circle-colored"></span>
                    </div>
                    <div class="ml-2">
                      <h3 style="color: #ffffff" class="wema-heading">
                        Apply
                      </h3>
                      <div style="color: #ffffff" class="wema-text">
                        Apply by filling the information to request for the Support Loan
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div
                    class="
                      rounded
                      detail-div
                      d-flex
                      justify-content-between
                      py-2
                      px-2
                    "
                  >
                    <div class="">
                      <span class="rounded-circle"></span>
                    </div>
                    <div class="ml-2">
                      <h3 class="wema-heading">Feedback</h3>
                      <div class="wema-text">
                        Once you application is completed, our loan officer would review and get back to you for further details
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="card mt-5">
            <div class="card-header">
              <!-- <div>
                <span class="px-3 py-2 ref">Ref Code:</span> WEMA0000000000000
              </div> -->
            </div>
            <div class="card-body">
              <form class="" @submit.prevent="submitData">
                <div class="bg-colored">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="row color-border">
                            <div class="col-md-12">
                              <div class="form-group">
                                <!-- <label for="pn">Proprietor Name:</label> -->
                                <input
                                  type="text"
                                  placeholder="Head of school's fullname :"
                                  class="form-control"
                                  id="pn"
                                  v-model="form.head_of_school_fullname"
                                />
                              </div>
                              <p
                                v-if="errMsg.head_of_school_fullname"
                                class="error-msg small"
                              >
                                {{ errMsg.head_of_school_fullname[0] }}
                              </p>
                            </div>
                          </div>
                          <div class="row mt-2">
                            <div class="col-md-12">
                              <div class="form-group">
                                <!-- <label for="pp">Proprietor Phone No:</label> -->
                                <input
                                  type="text"
                                  placeholder="Head of school's Phone No :"
                                  class="form-control"
                                  v-mask="'###########'"
                                  id="pp"
                                  v-model="form.head_of_school_phone_no"
                                />
                              </div>
                              <p
                                v-if="errMsg.head_of_school_phone_no"
                                class="error-msg small"
                              >
                                {{ errMsg.head_of_school_phone_no[0] }}
                              </p>
                            </div>
                          </div>
                          <div class="row mt-2">
                            <div class="col-md-12">
                              <div class="form-group">
                                <!-- <label for="year">Year In Operation:</label> -->
                                <input
                                  type="text"
                                  placeholder="Number of Years in Business :"
                                  class="form-control"
                                  id="year"
                                  v-mask="'####'"
                                  v-model="form.number_of_year_in_operation"
                                />
                              </div>
                              <p
                                v-if="errMsg.number_of_year_in_operation"
                                class="error-msg small"
                              >
                                {{ errMsg.number_of_year_in_operation[0] }}
                              </p>
                            </div>
                          </div>
                          <div class="row mt-2">
                            <div class="col-md-12">
                              <div class="form-group">
                                <!-- <label for="branch"
                                    >Nearest Wema Brach Close To You:</label
                                  > -->
                                <select
                                  class="form-control"
                                  id="branch"
                                  v-model="form.wema_branch_close_to_you"
                                >
                                  <option value="">
                                    Nearest Wema Brach Close To You:
                                  </option>
                                  <option v-for="(br, i) in branch" :key="i">
                                    {{ br }}
                                  </option>
                                </select>
                              </div>
                              <p
                                v-if="errMsg.wema_branch_close_to_you"
                                class="error-msg small"
                              >
                                {{ errMsg.wema_branch_close_to_you[0] }}
                              </p>
                            </div>
                          </div>
                          <div class="row mt-2">
                            <div class="col-md-12">
                              <div class="form-group">
                                <!-- <label for="amount">Loan Request(N):</label> -->
                                <input
                                  type="text"
                                  placeholder="Loan Request Amount (₦):"
                                  class="form-control"
                                  id="amount"
                                  v-model="form.loan_request"
                                  v-mask="'#################'"
                                />
                              </div>
                              <p v-if="errMsg.loan_request" class="error-msg small">
                                {{ errMsg.loan_request[0] }}
                              </p>
                            </div>
                          </div>
                          <div class="row mt-2">
                            <div class="col-md-12">
                              <div class="form-group">
                                <!-- <label for="comment">Loan Purpose:</label> -->
                                <textarea
                                  class="form-control"
                                  placeholder="Loan Purpose :"
                                  rows="3"
                                  id="comment"
                                  v-model="form.loan_purpose"
                                ></textarea>
                              </div>
                              <p v-if="errMsg.loan_purpose" class="error-msg small">
                                {{ errMsg.loan_purpose[0] }}
                              </p>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6 mb-2">
                          <div class="row">
                            <div class="col-md-12">
                              <div class="row">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <!-- <label for="email">Proprietor Email:</label> -->
                                    <input
                                      type="email"
                                      placeholder="Head of school's Email :"
                                      class="form-control"
                                      id="email"
                                      v-model="form.head_of_school_email"
                                    />
                                  </div>
                                  <p
                                    v-if="errMsg.head_of_school_email"
                                    class="error-msg small"
                                  >
                                    {{ errMsg.head_of_school_email[0] }}
                                  </p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <!-- <label for="address">School Address:</label> -->
                                    <textarea
                                      class="form-control"
                                      placeholder="School Address :"
                                      rows="1"
                                      id="address"
                                      v-model="form.school_address"
                                    ></textarea>
                                  </div>
                                  <p
                                    v-if="errMsg.school_address"
                                    class="error-msg small"
                                  >
                                    {{ errMsg.school_address[0] }}
                                  </p>
                                </div>
                              </div>
                              <div class="row b form-control">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <label for="address" id="reg1"
                                      >Is Your School Registered with relevant
                                      authorities :</label
                                    >
                                    <div class="row" id="reg2">
                                      <div class="col-md-6">
                                        <div
                                          class="d-flex justify-content-between"
                                        >
                                          <div>
                                            <div class="form-check">
                                              <label class="form-check-label">
                                                <input
                                                  type="radio"
                                                  class="form-check-input"
                                                  name="optradio"
                                                  value="yes"
                                                  v-model="
                                                    form.registered_relevant_school
                                                  "
                                                />Yes
                                              </label>
                                            </div>
                                          </div>
                                          <div>
                                            <div class="form-check">
                                              <label class="form-check-label">
                                                <input
                                                  type="radio"
                                                  class="form-check-input"
                                                  name="optradio"
                                                  value="no"
                                                  v-model="
                                                    form.registered_relevant_school
                                                  "
                                                />No
                                              </label>
                                            </div>
                                          </div>
                                        </div>
                                        <p
                                          v-if="
                                            errMsg.registered_relevant_school
                                          "
                                          class="error-msg small mt-5 pt-2"
                                        >
                                          {{
                                            errMsg.registered_relevant_school[0]
                                          }}
                                        </p>
                                      </div>
                                      <div class="col-md-6"></div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!-- lll -->
                              <div class="row mt-3 b-two form-control">
                                <div class="col-md-12">
                                  <div class="">
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div class="form-group">
                                          <label for="address" id="reg3"
                                            >Do You Have a Wema Account :</label
                                          >
                                          <div class="row" id="reg4">
                                            <div class="col-md-6">
                                              <div
                                                class="
                                                  d-flex
                                                  justify-content-between
                                                "
                                              >
                                                <div>
                                                  <div class="form-check">
                                                    <label
                                                      class="form-check-label"
                                                    >
                                                      <input
                                                        type="radio"
                                                        class="form-check-input"
                                                        name="optradio2"
                                                        value="yes"
                                                        v-model="
                                                          form.do_you_have_wema_account
                                                        "
                                                      />Yes
                                                    </label>
                                                  </div>
                                                </div>
                                                <div>
                                                  <div class="form-check">
                                                    <label
                                                      class="form-check-label"
                                                    >
                                                      <input
                                                        type="radio"
                                                        class="form-check-input"
                                                        name="optradio2"
                                                        value="no"
                                                        v-model="
                                                          form.do_you_have_wema_account
                                                        "
                                                      />No
                                                    </label>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div
                                          class="row"
                                          v-if="
                                            form.do_you_have_wema_account ==
                                            'yes'
                                          "
                                        >
                                          <div class="col-md-12">
                                            <div class="form-group">
                                              <input
                                                type="text"
                                                placeholder="Wema Business Account No :"
                                                class="form-control input-tex"
                                                v-mask="'##########'"
                                                v-model="
                                                  form.wema_business_account_no
                                                "
                                              />
                                            </div>
                                            <p
                                              v-if="
                                                errMsg.wema_business_account_no
                                              "
                                              class="error-msg small"
                                            >
                                              {{
                                                errMsg
                                                  .wema_business_account_no[0]
                                              }}
                                            </p>
                                          </div>
                                        </div>
                                        <div
                                          class="row"
                                          v-if="
                                            form.do_you_have_wema_account ==
                                            'no'
                                          "
                                        >
                                          <div class="col-md-12">
                                            <div class="form-group">
                                              <select
                                                class="form-control input-tex"
                                                id="branch"
                                                v-model="form.bank_name"
                                              >
                                                <option value="">
                                                  Select Bank:
                                                </option>
                                                <option
                                                  v-for="bank in banks.data"
                                                  :key="bank.id"
                                                  :value="bank.name"
                                                >
                                                  {{ bank.name }}
                                                </option>
                                              </select>
                                            </div>
                                            <p
                                              v-if="errMsg.bank_name"
                                              class="error-msg small"
                                            >
                                              {{ errMsg.bank_name[0] }}
                                            </p>
                                          </div>
                                          <div class="col-md-12">
                                            <div class="form-group">
                                              <!-- <label class="form-check-label"
                                                >Account Number:</label
                                              > -->
                                              <input
                                                type="text"
                                                placeholder="Business Account No :"
                                                class="form-control input-tex"
                                                v-mask="'##########'"
                                                v-model="
                                                  form.bank_account_number
                                                "
                                              />
                                            </div>
                                            <p
                                              v-if="errMsg.bank_account_number"
                                              class="error-msg small"
                                            >
                                              {{
                                                errMsg.bank_account_number[0]
                                              }}
                                            </p>
                                          </div>
                                          <div class="col-md-12">
                                            <div class="form-group">
                                              <input
                                                type="text"
                                                placeholder="Account Name :"
                                                class="form-control input-tex"
                                                v-model="form.bank_account_name"
                                              />
                                            </div>
                                          </div>
                                        </div>
                                        <p
                                          v-if="errMsg.bank_account_name"
                                          class="error-msg small"
                                        >
                                          {{ errMsg.bank_account_name[0] }}
                                        </p>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!-- lll -->
                              <div class="row mt-3">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <!-- <label for="bvn">BVN:</label> -->
                                    <input
                                      type="text"
                                      placeholder="BVN :"
                                      class="form-control"
                                      id="bvn"
                                      v-mask="'###########'"
                                      v-model="form.bvn"
                                    />
                                  </div>
                                  <p v-if="errMsg.bvn" class="error-msg small">
                                    {{ errMsg.bvn[0] }}
                                  </p>
                                </div>
                              </div>
                              <div class="row b form-control">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <label for="email">Repayment Plan :</label>
                                    <div class="row">
                                      <div class="col-md-4">
                                        <div class="form-check">
                                          <label class="form-check-label">
                                            <input
                                              type="radio"
                                              class="form-check-input"
                                              name="optradio1"
                                              value="1-3 Month"
                                              v-model="form.repayment_plan"
                                            />1-3 Month
                                          </label>
                                        </div>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="form-check">
                                          <label class="form-check-label">
                                            <input
                                              type="radio"
                                              class="form-check-input"
                                              name="optradio1"
                                              value="1-8 Month"
                                              v-model="form.repayment_plan"
                                            />1-8 Month
                                          </label>
                                        </div>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="form-check">
                                          <label class="form-check-label">
                                            <input
                                              type="radio"
                                              class="form-check-input"
                                              name="optradio1"
                                              value="1-12 Month"
                                              v-model="form.repayment_plan"
                                            />1-12 Month
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <p
                                    v-if="errMsg.repayment_plan"
                                    class="error-msg small"
                                  >
                                    {{ errMsg.repayment_plan[0] }}
                                  </p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="row mt-4">
                            <div class="col-md-12">
                              <div class="mt-3">
                                <button
                                  type="submit"
                                  class="btn btn ml-auto d-block submit-btn"
                                >
                                  Request For Loan
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
      
      
      
      
      <script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data: function () {
    return {
      heading: "Welcome To WEMA SCHOOL Loan ",
      subheading: "Manage Profile Information",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      loading: false,
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      my_modal: Object,
      loading: false,
      form: {
        head_of_school_fullname: "",
        head_of_school_phone_no: "",
        number_of_year_in_operation: "",
        wema_branch_close_to_you: "",
        wema_business_account_no: "",
        loan_request: "",
        loan_purpose: "",
        registered_relevant_school: "",
        do_you_have_wema_account: "",
        head_of_school_email: "",
        school_address: "",
        bvn: "",
        bank_name: "",
        repayment_plan: "",
        bank_account_name: "",
        bank_account_number: "",
      },
      banks: {},
      branch: [
        "001-LAFENWA",
        "003-AGO IWOYE",
        "022-IJEDE",
        "029- LAPAL HOUSE",
        "030-MODAKEKE",
        "035-ORILE IGANMU",
        "037-POLYTECHNIC, IBADAN",
        "043-OLUBADAN",
        "047-ABULE EGBA",
        "048-OGBA",
        "055-AIYEDUN, EKITI",
        "056-WAREHOUSE RD., APAPA",
        "060-ILORIN",
        "064-NEW GBAGI",
        "077-CBD, ABUJA",
        "086-LUGBE BRANCH",
        "090-PANSEKE",
        "092-MARINA",
        "093-JIBOWU",
        "095-EGBEDA",
        "097-EKET",
        "103-ORE",
        "105-OJOTA",
        "113-BAUCHI BRANCH",
        "118-MISSION RD.",
        "119-CALABAR",
        "125-SAGAMU RD, IKORODU",
        "126-OKE ILEWO",
        "127-IDOWU TAYLOR",
        "130-COMMERCIAL RD., APAPA",
        "133-AGEGE",
        "135-SECRETARIAT, IBADAN",
        "136-STATION RD., OSOGBO",
        "138-ILESHA",
        "142-RALPH SODEINDE, ABUJA",
        "143-KADUNA",
        "145-AKPAKPAVA",
        "146-OLU OBASANJO RD., PORT HARCOURT",
        "149-BABCOCK UNIVERSITY",
        "163-BADAGRY",
        "168-UNIBEN",
        "176-OGBOMOSO",
        "180-IKERE EKITI",
        "189-LASU",
        "194-AJAH BRANCH",
        "197-OPEBI BRANCH",
        "198-ABA ROAD BRANCH",
        "204-AMINU KANO BRANCH",
        "205-ADO-BADORE BRANCH",
        "206-LOKOJA BRANCH",
        "207-ADMIRALTY WAY LEKKI BRANCH",
        "208-MARARABA BRANCH",
        "209-SANGOTEDO",
        "212-LAGOS RD, IKORODU",
        "213-OREGUN",
        "004-AIYETORO",
        "006-OBA ADESIDA RD, AKURE",
        "007-DOPEMU",
        "012-IDI IROKO",
        "014-IFO",
        "018-IGBOHO",
        "019-IJEBU IGBO",
        "027-IKEJA",
        "031-MOKOLA",
        "034-OOU, AGO IWOYE",
        "036-OTTA",
        "041-SAGAMU",
        "050-FUTA, AKURE",
        "054-ABA",
        "059-IPONRI",
        "062-IJORA",
        "067-WAPCO, SAGAMU",
        "069-MARYLAND",
        "071-IGBONA ROAD BRANCH, OSHOGBO",
        "081",
        "ALABA INT'L",
        "084-UNILAG",
        "089-OKESHA BRANCH",
        "094-WARRI",
        "106-IJEBU-ODE",
        "108-MINNA BRANCH",
        "115-UYO",
        "131-ALLEN AVENUE",
        "132-OBA AKRAN",
        "139-OYEMEKUN RD., AKURE",
        "141-ORERE OWU",
        "152-GARKI, ABUJA",
        "161-LAGOS AIRPORT HOTEL",
        "174-ISE EKITI",
        "191-IKATE-LEKKI BRANCH",
        "192-COCOA MALL",
        "199-IYIN-EKITI",
        "210-ILUPEJU",
        "211-OJUELEGBA",
      ],
      errMsg: {},
    };
  },

  methods: {
    submitData() {
      // return console.log(this.form);
      this.loading = true;
      axios
        .post("/wema/loans/submit_application", this.form)
        .then(({ data }) => {
          this.loading = false;
          toastr["success"](
            this.getMessage("createSuccess", ["Application"]),
            "Success"
          );
          // console.log(data.response);
          this.$inertia.visit("/wema/loans/success");
          // this.$emit("loan-Created");
          // this.closeMe();
        })
        .catch((err) => {
          this.errMsg = err.response.data.errors;
          // console.log(err.response.data.errors);
          this.loading = false;
          // this.$swal("Error", "Application Submitted ", "error");
          // console.log(err)
        });
    },
    getAllBankNames() {
      this.loading = true;
      axios
        .get(this.$route("agent.banks"))
        .then((res) => {
          this.banks = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Bank Data ", "error");
        })
        .finally((er) => {
          this.loading = false;
        });
    },
  },
  mounted: function () {
    this.getAllBankNames();
  },
};
</script>
      <style scoped>
.error-msg {
  color: red !important;
  margin-top: -12px !important;
}
#reg1 {
  margin-left: -12px !important;
}
#reg2 {
  margin-left: -24px !important;
}
#reg3 {
  margin-left: -12px !important;
}
#reg4 {
  margin-left: -24px !important;
}
.input-tex {
  margin-left: -12px !important;
}
.b-two {
  height: fit-content !important;
  border: 1px solid #8a3f81 !important;
  margin-left: -1px !important;
}
.bg-colored {
  background: #f5eaf3 !important;
  padding: 20px !important;
  padding-top: 20px !important;
}
.wema-heading {
  font-size: 13px !important;
  font-weight: 800 !important;
}
.b {
  border: 1px solid #8a3f81 !important;
  height: fit-content !important;
  margin-left: -1px !important;
}
input[type="text"],
input[type="date"],
textarea,
select,
input[type="radio"] {
  border: 1px solid #8a3f81 !important;
}
.detail-div {
  height: 95px !important;
  border: 1px solid #8a3f81 !important;
}
.detail-div-colored {
  height: 95px !important;
  border: 1px solid #8a3f81 !important;
  background-color: #8a3f81 !important;
}
.rounded-circle {
  height: 20px !important;
  width: 20px !important;
  background-color: #8a3f81 !important;
  border-radius: 50% !important;
  display: inline-block !important;
}
.rounded-circle-colored {
  background-color: #ffffff !important;
  height: 20px !important;
  width: 20px !important;
  border-radius: 50% !important;
  display: inline-block !important;
}
.submit-btn {
  background-color: #8a3f81 !important;
  color: #ffffff;
}
.ref {
  background-color: #8a3f81 !important;
  color: #ffffff;
}
.wema-text {
  font-size: 10px !important;
  font-weight: 800 !important;
}

@media screen and (max-width: 767px) {
  .bg-colored {
    padding: 20px 0 !important;
  }
}

/* @media all {
    .detail-div {
      height: 130px !important;
    }
  } */
@media (min-width: 400px) {
  /* .b {
    border: 1px solid #8a3f81 !important;
    height: 105px !important;
    margin-left: -1px !important;
  } */
}
/* @media (min-width: 200px) {
  .b {
    border: 1px solid #8a3f81 !important;
    height: 105px !important;
    margin-left: -1px !important;
  }
} */
</style>
      