<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <inertia-link :href="$route('home')">Dashboard</inertia-link>
        </li>
        <li class="breadcrumb-item">
          <inertia-link :href="$route('app.admission')">Admission</inertia-link>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
          <inertia-link :href="$route('app.admission.my_application')"
            >My Applications</inertia-link
          >
        </li>
        <li class="breadcrumb-item active" aria-current="page">
          Admission Status
        </li>
      </ol>
    </nav>
    <div class="content">
      <div class="row">
        <div class="col-sm-4 pt-3">
          <center>
            <img
              :src="prospective.image"
              alt="Avatar 5"
              style="
                width: 300px;
                height: 300px;
                border: 4px solid #eee;
                border-radius: 15px;
              "
            />
          </center>
        </div>
        <div class="col-sm-8">
          <div class="card-hover-shadow-2x mb-3 card">
            <div
              class="card-header font-size-lg text-capitalize font-weight-normal"
            >
              <i
                class="header-icon lnr-menu-circle icon-gradient bg-primary"
              ></i>
              Basic Information
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-sm-12">
                  <div class="input-group mb-4">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Fullname</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      :value="
                        prospective.lname +
                        ' ' +
                        prospective.fname +
                        ' ' +
                        prospective.mname
                      "
                      disabled
                    />
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="input-group mb-4">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Form Number</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="prospective.form_number"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="input-group mb-4">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Intended Class</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="prospective.intending_class"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="input-group mb-4">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Admission Status</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="prospective.admission_status"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-sm-12 ml-4 mb-3">
                  <inertia-link
                    :href="
                      '/admission/print_application/' + prospective.user_id
                    "
                    type="submit"
                    class="btn btn-info btn-lg mr-2"
                  >
                    VIEW APPLICATION FORM
                  </inertia-link>
                  <button
                    v-if="prospective.pay_status == 'APPROVED'"
                    type="submit"
                    class="btn btn-focus btn-lg"
                  >
                    <i class="fa fa-print mr-3"></i> PRINT RECEIPT
                  </button>
                </div>
              </div>
              <div
                v-if="prospective.admission_status == 'admitted'"
                class="row"
              >
                <div class="col-sm-12">
                  <div class="input-group mb-4">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Admitted Class</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      :value="
                        prospective.admitted_class + ' ' + prospective.arm_name
                      "
                      disabled
                    />
                  </div>
                </div>
                <div class="col-sm-12 ml-4">
                  <inertia-link
                    type="submit"
                    class="btn btn-success mr-3"
                    :href="
                      '/admission/application/print_letter/' +
                      prospective.user_id
                    "
                  >
                    Print Admission Letter
                  </inertia-link>
                  <button
                    @click="confirmAdmission"
                    type="submit"
                    v-show="
                      prospective.accept_admission_offer == 'no' &&
                      (prospective.pay_stage == null ||
                        prospective.pay_status == 'APPROVED')
                    "
                    class="btn btn-alternate"
                  >
                    ACCEPT ADMISSION OFFER
                  </button>
                  <button
                    type="submit"
                    class="btn btn-success mr-3"
                    v-show="
                      prospective.accept_admission_offer == 'no' &&
                      prospective.pay_stage == '1' &&
                      prospective.pay_status == null
                    "
                    @click="payNow()"
                  >
                    PAY ACCEPTANCE FEE
                  </button>
                </div>
              </div>
            </div>
            <div class="card-footer"></div>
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
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTh);

export default {
  props: {
    prospective: {},
  },
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Admission Status",
    // subheading: "Setup ",
    icon: "pe-7s-users icon-gradient bg-primary",
    loading: false,
    paymentname: {
      name: "",
    },
  }),

  methods: {
    confirmAdmission() {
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
          // if ((this.prospective.pay_stage != null) && (this.prospective.pay_stage == 1) && (this.prospective.pay_status == 'APPROVED')){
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
          // }
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    payNow() {
      var d = new Date();
      Object.assign(this.prospective, { user_id: this.prospective.user_id });
      Object.assign(this.prospective, {
        orderid:
          this.prospective.user_id +
          d.getTime() +
          Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(this.prospective, {
        bulk_orderid:
          this.prospective.user_id +
          d.getTime() +
          Math.floor(Math.random() * 100 + 1),
      });
      Object.assign(this.prospective, { fname: this.prospective.fname });
      Object.assign(this.prospective, { lname: this.prospective.lname });
      Object.assign(this.prospective, { tenant_id: this.$page.tenant.id });
      Object.assign(this.prospective, {
        pub_key: this.$page.gateway.gateway_public_key,
      });
      Object.assign(this.prospective, {
        admin_email: this.$page.auth.user.payment_email,
      });
      // Object.assign(this.prospective, {admin_email: this.prospective.user_id.replace(/\\/g, '') + '@edutams.net'})
      Object.assign(this.prospective, {
        admin_phone: this.$page.tenant.admin_phone,
      });
      Object.assign(this.prospective, { instValue: this.prospective.amount });
      Object.assign(this.prospective, { paymentname: this.paymentname });
      Object.assign(this.prospective, { payment_type: "card" });
      var arr = [];
      arr.push(this.prospective);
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
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  created() {
    this.paymentname.name = this.prospective.name;
    this.paymentname.rev_code = this.prospective.rev_code;
  },
  mounted: function () {
    eventBus.$on("pendingAcceptanceFee", (data) => {
      this.makePayment(this.$page.gateway.gateway.code, data.data, data.hash);
    });
    eventBus.$on("PaymentSuccess", () => {
      this.migrateToStudent();
    });
  },
};
</script>
<style scoped>
</style>
