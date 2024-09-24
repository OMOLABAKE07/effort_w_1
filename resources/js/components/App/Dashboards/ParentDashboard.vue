<template>
  <div class="row">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-lg-6 col-xl-6">
      <div class="main-card mb-3 card">
        <div class="grid-menu grid-menu-2col overflow-hidden">
          <div class="no-gutters row">
            <div class="col-sm-6" v-for="w in applicants" :key="w.id">
              <div class="widget-chart widget-chart-hover br-br">
                <div class="rounded-circle">
                  <div class="icon-wrapper-bg bg-success"></div>
                  <img
                    class="img-fluid rounded-circle profile"
                    :src="w.image"
                    :alt="w.fname"
                  />
                </div>
                <div class="widget-numbers">
                  {{ w.lname + " " + w.fname + " " + w.mname }}
                </div>
                <div class="widget-numbers">{{ w.form_number }}</div>
                <div class="widget-numbers">
                  <hr />
                  <b class="text-focus" style="font-size: 16px">
                    <h6
                      class="ml-2 text badge badge-pill badge-success badge-success"
                    >
                      {{ w.admission_status }}
                    </h6>
                  </b>
                  <hr />
                </div>
                <div class="mt-2">
                  <div class="row">
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'no' &&
                        userHasPermission(
                          'app.admission.my_application.appform'
                        )
                      "
                    >
                      <inertia-link
                        :href="
                          $route('app.admission.application.appform', {
                            id: w.admission_batch_id,
                          })
                        "
                        tabindex="0"
                        class="btn btn-success"
                        @click="getApplicant(w.pr_userid)"
                      >
                        <span>Continue</span>
                      </inertia-link>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        w.admission_status == 'pending' &&
                        w.batch_status == 'open' &&
                        userHasPermission('app.admission.my_application.edit')
                      "
                    >
                      <inertia-link
                        :href="
                          $route('app.admission.process_application', {
                            name: 'edit-form',
                            id: w.pr_userid,
                          })
                        "
                        tabindex="0"
                        class="btn btn-focus"
                      >
                        <span>Edit Form</span>
                      </inertia-link>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        userHasPermission('app.admission.my_application.edit')
                      "
                    >
                      <inertia-link
                        :href="'/admission/print_application/' + w.pr_userid"
                        tabindex="0"
                        class="btn btn-alternate"
                      >
                        <span>View Form</span>
                      </inertia-link>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        userHasPermission('app.admission.my_application.edit')
                      "
                    >
                      <inertia-link
                        :href="
                          '/admission/application/view_status/' + w.pr_userid
                        "
                        tabindex="0"
                        class="btn btn-info"
                      >
                        <span>Admission Status</span>
                      </inertia-link>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        w.accept_admission_offer == 'yes' &&
                        userHasPermission('app.admission.my_application.edit')
                      "
                    >
                      <inertia-link
                        :href="
                          '/admission/application/print_letter/' + ap.pr_userid
                        "
                        tabindex="0"
                        class="btn btn-warning"
                      >
                        <span>Print Letter</span>
                      </inertia-link>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        w.accept_admission_offer == 'no' &&
                        userHasPermission(
                          'app.admission.my_application.edit'
                        ) &&
                        (w.pay_stage == null || w.pay_status == 'APPROVED')
                      "
                    >
                      <button
                        @click="confirmAdmission(w)"
                        type="submit"
                        class="btn btn-focus"
                      >
                        Accept Offer
                      </button>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        w.accept_admission_offer == 'no' &&
                        w.admission_status == 'admitted' &&
                        userHasPermission(
                          'app.admission.my_application.edit'
                        ) &&
                        w.pay_stage == '1' &&
                        w.pay_status == null
                      "
                    >
                      <button
                        type="submit"
                        class="btn btn-success mr-3"
                        @click="payNow(w)"
                      >
                        Pay Acceptance
                      </button>
                    </div>
                    <div
                      class="mb-2 col-6 col-md-6"
                      v-if="
                        w.form_submit == 'yes' &&
                        w.accept_admission_offer == 'no' &&
                        userHasPermission(
                          'app.admission.my_application.edit'
                        ) &&
                        w.pay_stage == '1' &&
                        w.pay_status == null
                      "
                    >
                      <button
                        type="submit"
                        class="btn btn-focus mr-3"
                        @click="wardAction(w.uuid, 'receipt')"
                      >
                        Print receipt
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6" v-for="(w, index) in wards" :key="index">
              <!-- <inertia-link href="/myward"> -->
              <div class="widget-chart widget-chart-hover br-br">
                <div class="rounded-circle">
                  <div class="icon-wrapper-bg bg-success"></div>
                  <img
                    class="img-fluid rounded-circle profile"
                    :src="w.image"
                    :alt="w.fname"
                  />
                </div>
                <div class="widget-numbers">
                  {{ w.lname + " " + w.fname + " " + w.mname }}
                </div>
                <div class="widget-numbers">{{ w.matric_id }}</div>
                <div class="widget-numbers">
                  <hr />
                  <b class="text-focus" style="font-size: 16px">
                    Amount Due: &#8358; {{ w.due }}
                  </b>
                  <hr />
                </div>
                <div class="mt-2">
                  <div class="row">
                    <div class="col-6 col-md-6 mb-4">
                      <button
                        class="btn btn-success btn-sm"
                        style="border-radius: 8%"
                        @click="wardAction(w.user_id, 'payfees')"
                      >
                        Pay fees
                      </button>
                    </div>
                    <div class="col-6 col-md-6 mb-4">
                      <button
                        class="btn btn-focus btn-sm"
                        style="border-radius: 8%"
                        @click="wardAction(w.user_id, 'result')"
                      >
                        View Report Card
                      </button>
                    </div>
                    <div class="col-6 col-md-6 mb-3">
                      <button
                        class="btn btn-alternate btn-sm"
                        style="border-radius: 8%"
                        @click="wardAction(w.user_id, 'receipt')"
                      >
                        Pay status/receipt
                      </button>
                    </div>
                    <div class="col-6 col-md-6 mb-3">
                      <button
                        class="btn btn-info btn-sm"
                        style="border-radius: 8%"
                        @click="loginAs(w.user_id)"
                      >
                        Dashboard
                      </button>
                    </div>
                    <div class="col-6 col-md-6 mb-3">
                      <button
                        class="btn btn-info btn-sm"
                        style="border-radius: 8%"
                        @click="wardAction(w.user_id, 'ca')"
                      >
                        View CA Report
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <!-- </inertia-link> -->
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-6 col-xl-6">
      <div class="card-body main-card mb-3 card">
        <div class="row">
          <div class="col-sm-3">
            <img
              :src="$page.auth.user.image"
              :alt="$page.auth.user.lname"
              style="
                height: 150px;
                width: 150px;
                border: 4px solid #eee;
                border-radius: 15px;
              "
            />
          </div>

          <div class="col-sm-8">
            <div class="col-sm-12">
              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Name:</h6>
                  </div>
                  <h6 class="ml-2 text">
                    {{
                      $page.auth.user.lname +
                      " " +
                      $page.auth.user.fname +
                      " " +
                      $page.auth.user.mname
                    }}
                  </h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Gender:</h6>
                  </div>
                  <h6 class="ml-2 text" style="text-transform: capitalize">
                    {{ $page.auth.user.sex }}
                  </h6>
                </div>
              </div>

              <div class="col-md-12 mb-2" v-if="$page.auth.user.dob != null">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Date of Birth:</h6>
                  </div>
                  <h6 class="ml-2 text">{{ $page.auth.user.dob }}</h6>
                </div>
              </div>

              <div
                class="col-md-12 mb-2"
                v-if="$page.auth.user.address != null"
              >
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Address:</h6>
                  </div>
                  <h6 class="ml-2 text">{{ $page.auth.user.address }}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2" v-if="session.session">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Total ward due fees:</h6>
                  </div>
                  <h6 class="ml-2 text">{{ due }} NGN</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2" v-if="session.session">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Session-Term:</h6>
                  </div>
                  <h6 class="ml-2 text">
                    {{ session.session.sesname + " " + session.term.term_name }}
                  </h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container-fluid bg-success text-white mt-3 px-3 py-1">
          <p style="margin-bottom: 0.2rem !important" class="font-weight-bold">
            <i class="fa fa-info-circle mr-2"></i> List Of Applicants -
            {{ wardCount }} applicant(s)
          </p>
        </div>
        <div class="row">
          <div class="col-sm-12 mt-3">
            <table
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Form Number</th>
                  <th>Application Form</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(ap, index) in applicants" :key="ap.id">
                  <td>{{ index + 1 }}</td>
                  <td>{{ ap.lname }} {{ ap.fname }} {{ ap.mname }}</td>
                  <td>{{ ap.form_number }}</td>
                  <td v-if="ap.form_submit == 'no'">
                    <span class="badge badge-pill badge-warning"
                      >Not Completed</span
                    >
                  </td>
                  <td v-if="ap.form_submit == 'yes'">
                    <span class="badge badge-pill badge-success"
                      >Submitted</span
                    >
                  </td>
                  <td>
                    <div
                      class="btn-actions-pane-right text-capitalize actions-icon-btn"
                    >
                      <b-dropdown
                        toggle-class="btn-icon btn-icon-only"
                        variant="link"
                        right
                      >
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <div
                          v-if="
                            ap.form_submit == 'no' &&
                            userHasPermission(
                              'app.admission.my_application.appform'
                            )
                          "
                        >
                          <inertia-link
                            :href="
                              $route('app.admission.application.appform', {
                                id: ap.admission_batch_id,
                              })
                            "
                            tabindex="0"
                            class="dropdown-item"
                            @click="getApplicant(ap.pr_userid)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>Continue Application</span>
                          </inertia-link>
                        </div>
                        <div
                          v-if="
                            ap.form_submit == 'yes' &&
                            ap.admission_status == 'pending' &&
                            ap.batch_status == 'open' &&
                            userHasPermission(
                              'app.admission.my_application.edit'
                            )
                          "
                        >
                          <inertia-link
                            :href="
                              $route('app.admission.process_application', {
                                name: 'edit-form',
                                id: ap.pr_userid,
                              })
                            "
                            tabindex="0"
                            class="dropdown-item"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>Edit Application Details</span>
                          </inertia-link>
                        </div>
                        <div
                          v-if="
                            ap.form_submit == 'yes' &&
                            userHasPermission(
                              'app.admission.my_application.edit'
                            )
                          "
                        >
                          <inertia-link
                            :href="
                              '/admission/print_application/' + ap.pr_userid
                            "
                            tabindex="0"
                            class="dropdown-item"
                          >
                            <i
                              class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>View Application Form</span>
                          </inertia-link>
                        </div>
                        <div
                          v-if="
                            ap.form_submit == 'yes' &&
                            userHasPermission(
                              'app.admission.my_application.edit'
                            )
                          "
                        >
                          <inertia-link
                            :href="
                              '/admission/application/view_status/' +
                              ap.pr_userid
                            "
                            tabindex="0"
                            class="dropdown-item"
                          >
                            <i
                              class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>View Admission Status</span>
                          </inertia-link>
                        </div>
                        <div
                          v-if="
                            ap.form_submit == 'yes' &&
                            ap.accept_admission_offer == 'yes' &&
                            userHasPermission(
                              'app.admission.my_application.edit'
                            )
                          "
                        >
                          <inertia-link
                            :href="
                              '/admission/application/print_letter/' +
                              ap.pr_userid
                            "
                            tabindex="0"
                            class="dropdown-item"
                          >
                            <i
                              class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>Print Admission Letter</span>
                          </inertia-link>
                        </div>
                      </b-dropdown>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div v-if="applicants.length == 0" class="text-center">
              <div class="alert alert-info">
                <h5>You have not registered any applicant.</h5>
              </div>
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
import Slick from "vue-slick";
import Trend from "vuetrend";

import Chart1 from "./Crypto/Chart1.vue";

import { library } from "@fortawesome/fontawesome-svg-core";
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
  props: {},
  components: {
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Chart1,
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      loading: false,
      wardCount: "",
      wards: [],
      session: {},
      due: "",
      applicants: [],
      paymentname: {
        name: "",
      },
      activeTerm: {},
    };
  },

  methods: {
    payNow(prospective) {
      var d = new Date(prospective);
      this.paymentname.name = prospective.name;
      this.paymentname.rev_code = prospective.rev_code;

      Object.assign(prospective, { user_id: prospective.pr_userid });
      Object.assign(prospective, {
        orderid:
          prospective.user_id +
          d.getTime() +
          Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(prospective, {
        bulk_orderid:
          prospective.user_id +
          d.getTime() +
          Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(prospective, { fname: prospective.fname });
      Object.assign(prospective, { lname: prospective.lname });
      Object.assign(prospective, { tenant_id: this.$page.tenant.id });
      Object.assign(prospective, {
        pub_key: this.$page.gateway.gateway_public_key,
      });
      Object.assign(prospective, {
        admin_email: prospective.user_id.replace(/\\/g, "") + "@edutams.net",
      });
      Object.assign(prospective, {
        admin_phone: this.$page.tenant.admin_phone,
      });
      Object.assign(prospective, { instValue: prospective.amount });
      Object.assign(prospective, { paymentname: this.paymentname });
      Object.assign(prospective, { id: prospective.bursary_schedule_id });
      Object.assign(prospective, { payment_type: "card" });
      var arr = [];
      arr.push(prospective);
      let formData = new Form(arr);
      formData
        .post("/bursary/pending/payment")
        .then(({ data }) => {
          eventBus.$emit("pendingAcceptanceFee", {
            data: data.data,
            hash: data.xpress,
          });
        })
        .catch((err) => {
          this.Loading = false;
          this.$swal("Error", err.response.data.message, "error");
        });
    },
    confirmAdmission(prospective) {
      this.$swal({
        icon: "warning",
        title: "Accept Admission Offer",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let url = "";
          axios
            .post("/admission/application/accept_offer", prospective)
            .then((res) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
            })
            .catch((err) => {
              this.$swal("Error", error, "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },

    getActiveTerm() {
      axios
        .post("/dashboard/parent/activeTerm")
        .then((res) => {
          this.activeTerm = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.Loading = false;
        });
    },

    migrateToStudent() {
      axios
        .post("/admission/application/accept_offer", this.prospective)
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.$swal("Error", error, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getData() {
      this.loading = true;
      axios
        .get("/dashboard/parent/data")
        .then((res) => {
          this.wardCount = res.data.wardCount;
          this.session = res.data.session;
          this.due = res.data.due;
          this.wards = res.data.wards;
          this.applicants = res.data.applicants;
          console.log(this.applicants, 222);
        })
        .catch((err) => {
          //   swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    loginAs(id) {
      this.loading = true;
      axios
        .post(this.$route("myward.login.as", id))
        .then((res) => {
          this.loading = false;
          // eventBus.$emit('loginAsSuccess');
          location.assign(this.$route("home"));
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
          this.loading = false;
        });
    },
    //pay ward fees
    wardAction(id, type) {
      this.loading = true;
      axios
        .post(this.$route("myward.login.as", id))
        .then((res) => {
          this.loading = false;
          // eventBus.$emit('loginAsSuccess');
          if (type === "payfees") {
            location.assign(this.$route("bursary.payment.info"));
          } else if (type === "result") {
            location.assign(this.$route("result.client.reportsheet"));
          } else if (type === "receipt") {
            location.assign(this.$route("bursary.payment.history", id));
          } else if (type === "ca") {
            location.assign(
              `/result/client/cabreakdown/${id}/${this.activeTerm.id}`
            );
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
          this.loading = false;
        });
    },
    //get applicants
    getApplicant(userid) {
      axios
        .get(this.$route("app.admission.application.prospective", userid))
        .then((res) => {
          eventBus.$emit("editApplicant", res.data);
        })
        .catch((err) => {})
        .finally(() => {
          // this.AdmLoading = false;
        });
    },
  },
  mounted: function () {
    this.getData();
    eventBus.$on("pendingAcceptanceFee", (data) => {
      this.makePayment(this.$page.gateway.gateway.code, data.data, data.hash);
    });
    eventBus.$on("PaymentSuccess", () => {
      this.migrateToStudent();
    });
    this.getActiveTerm();
  },
};
</script>


<style scoped>
.profile {
  width: 60px;
  height: 60px;
}
</style>