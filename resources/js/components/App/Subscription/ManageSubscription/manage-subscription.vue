<template>
  <div>
    <div class="col-12">
      <div class="alert alert-info">
        <span> Use the <font-awesome-icon icon="th" /> icon to create your subscription and view all transactions</span>

      </div>
    </div>
    <div class="main-card mb-3 mt-3 card">
      <VueElementLoading :active="subLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-header-tab card-header d-flex justify-content-between">

        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Subscriptions
        </div>
        <div class="d-flex justify-content-between mx-auto" v-if="!sub_error">
          <div class="mr-5">
            <span style="color:#4367b6"> Wema Account No:</span> <span style="color:#c97947; font-weight: 900;">{{
        sub_details.account_number }}</span>
          </div>
          <div>
            <span style="font-weight:900">Amount in Wallet:</span>
            <span class="btn p-0 pr-2 pl-2 rounded-pill text-white" style="background-color:#3d93ce; ">N {{
        sub_details.balance }}</span>
          </div>
        </div>
        <div class="btn-actions-pane-right text-right justify-content-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button type="button" tabindex="0" class="dropdown-item" @click="$bvModal.show('create-subscription')">
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Subscription</span>
              </button>
            </div>
            <div>
              <button type="button" tabindex="0" class="dropdown-item" @click="$bvModal.show('view-transaction')">
                <i class="pe-7s-menu icon-gradient bg-grow-early mr-2"></i>
                <span>View All Transactions</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
        <div class="card-border mb-3 border-primary">
          <div class="alert alert-info" v-if="subschool.subscription_method != 'plan'">
            <p>
              <b>Note:</b>
              Your School is on Per User plan and your subscription amount will be calculated by the multiplication of
              the
              set
              Per Use plan amount (<b>&#8358;{{ subschool.subscription_amount }}</b>) and total number of registered
              Student
              (<b>{{ regCount }}</b>) for the Subscription term.
            </p>
          </div>
          <div class="alert alert-info" v-if="sub.length == 0">
            <p>
              You are yet to subscribe to a plan , kindly click on the option
              button and select <b>New Subscription</b> to subscribe to a plan.
            </p>
          </div>
          <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            v-if="sub.length != 0">
            <thead>
              <th>#</th>
              <th>Session/Term</th>
              <th>Plan Details</th>
              <th>Amount (&#8358;)</th>
              <th>Gateway charges (&#8358;)</th>
              <th>Discount (%)</th>
              <th>Amount Due (&#8358;)</th>
              <th>Status</th>
              <th>Action</th>
            </thead>
            <tbody>
              <tr v-for="(sub, index) in subscriptions.data" :key="sub.id">
                <td>{{ index + 1 }}</td>
                <td>{{ sub.sessions.sesname }} - {{ sub.terms.term_name }}</td>
                <td>
                  {{ sub.my_plans.display_name }} ({{ sub.my_plans.plan.data | getLimit }}
                  Students)
                </td>
                <td>{{ sub.amount | toNumber }}</td>
                <td v-if="sub.amount - (sub.amount * sub.discount) / 100 > 0">
                  {{ subscription_charge | toNumber }}
                </td>
                <td v-else> - </td>
                <td>{{ sub.discount }}</td>
                <td>
                  <span v-if="sub.amount - (sub.amount * sub.discount) / 100 > 0">
                    {{ ((sub.amount - (sub.amount * sub.discount) / 100) + Number(subscription_charge)) | toNumber }}
                  </span>
                  <span v-else> {{ (sub.amount - (sub.amount * sub.discount) / 100) | toNumber }}
                  </span>
                  <button v-if="sub.status == 'pending' &&
        userHasPermission(
          'setup.app.subscription.make-payment'
        ) &&
        sub.amount -
        (sub.amount * sub.discount) / 100 > 0 &&
        activeSessId == sub.sessions.id &&
        activeTermId == sub.terms.id
        " @click="
        setCurrent(sub);
      makeSubscriptionPayment();
      " class="btn px-2 py-0 ml-2 text-white" style="font-size:11px; font-weight: 700; background-color:#3d93ce; ">
                    PAY NOW
                  </button>
                  <button v-if="sub.status == 'pending' &&
        userHasPermission(
          'setup.app.subscription.make-payment'
        ) &&
        sub.amount -
        (sub.amount * sub.discount) / 100 == 0
        " @click="
        setCurrent(sub);
      process100Discount();
      " class="btn btn-success px-2 py-0 ml-3 rounded-pill text-white" style="font-size:11px; font-weight: 700;">
                    Proceed
                  </button>
                </td>
                <td>
                  <div class="mb-2 mr-2 badge badge-pill" :class="{
        'badge-success': sub.status == 'active',
        'badge-warning': sub.status == 'pending',
        'badge-danger': sub.status == 'expired',
      }">
                    {{ sub.status }}
                  </div>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="sub.status == 'pending' && sub.previous_plan_id != '' &&
        subschool.subscription_method == 'plan'
        ">
                        <button type="button" tabindex="0" class="dropdown-item" @click="
        revertPlan(sub);
      ">
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Revert Plan</span>
                        </button>
                      </div>
                      <div v-if="(sub.status == 'pending' || sub.my_plans.plan_id == 22 || sub.my_plans.plan_id == 29 || sub.my_plans.plan_id == 30) &&
        userHasPermission(
          'setup.app.subscription.change-plan'
        ) &&
        subschool.subscription_method == 'plan'
        ">
                        <button type="button" tabindex="0" class="dropdown-item" @click="
        setCurrent(sub);
      $bvModal.show('change-plan');
      ">
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Change Plan</span>
                        </button>
                      </div>
                      <div v-if="sub.status == 'pending' &&
        userHasPermission(
          'setup.app.subscription.make-payment'
        ) &&
        sub.amount -
        (sub.amount * sub.discount) / 100 >
        0 && activeSessId == sub.sessions.id &&
        activeTermId == sub.terms.id
        ">
                        <button type="submit" tabindex="0" class="dropdown-item" @click="
        setCurrent(sub);
      makeSubscriptionPayment();
      ">
                          <i class="pe-7s-cash icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Proceed to Payment</span>
                        </button>
                      </div>
                      <div v-if="sub.status == 'pending' &&
        userHasPermission(
          'setup.app.subscription.make-payment'
        ) &&
        sub.amount -
        (sub.amount * sub.discount) / 100 ==
        0
        ">
                        <button type="submit" tabindex="0" class="dropdown-item" @click="
        setCurrent(sub);
      process100Discount();
      ">
                          <i class="pe-7s-cash icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Proceed </span>
                        </button>
                      </div>
                      <div v-if="sub.status == 'active' &&
        userHasPermission(
          'setup.app.subscription_transaction.view'
        ) &&
        subschool.subscription_method == 'plan'
        ">
                        <button type="button" tabindex="0" class="dropdown-item" @click="
        setCurrent(sub);
      $bvModal.show('upgrade-plan');
      ">
                          <i class="pe-7s-menu icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Upgrade Plan</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission(
        'setup.app.subscription_transaction.view'
      )
        ">
                        <button type="button" tabindex="0" class="dropdown-item"
                          @click="setView(sub, 'subscription-transaction')">
                          <i class="pe-7s-menu icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>View Transaction</span>
                        </button>
                      </div>

                      <div v-if="userHasPermission('setup.app.subscription_transaction.view')">
                        <button type="button" tabindex="0" class="dropdown-item" @click="setView(sub, 'view-invoice')">
                          <i class="pe-7s-menu icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>View Invoice</span>

                          <!-- <inertia-link style="width: 100% !important"
                            :href="'/academics/manage-registration'" class="profile"
                            >View Invoice</inertia-link> -->
                        </button>
                      </div>

                      <div
                        v-if="($page.auth.user.is_admin == 1) && subschool.subscription_method == 'plan' && sub.status !== 'active'">
                        <button type="button" tabindex="0" class="dropdown-item" @click="deleteSubscription(sub.id)">
                          <i class="pe-7s-trash icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete Subscription</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          <div class="mt-4 text-center">
            <button @click="changeSesTermStatus(sessTermId, 'active')" v-if="termActivate == 1"
              class="btn btn-success mr-3">Activate Subscription Term</button>
            <!-- <button @click="enrollAll()" v-if="enrolStudents == true" class="btn btn-alternate">Enrol Students for Subscription Term</button> -->
          </div>
        </div>
        <div class="card-footer">
          <pagination :links="subscriptions.links" @fetchDataFrom="getNextPage($event)"></pagination>
        </div>
      </div>
    </div>

    <!-- View Transaction -->
    <b-modal size="lg" id="view-transaction" hide-footer :title="'View All Transactions'"
      v-if="userHasPermission('setup.app.subscription_transaction.view')">
      <view-transaction :my_modal="this.$bvModal" :subSchoolId="subSchoolId" />
    </b-modal>
    <!-- View Transaction-->

    <!-- View Subscription Transaction -->
    <b-modal size="lg" id="subscription-transaction" hide-footer :title="'View Transaction'"
      v-if="userHasPermission('setup.app.subscription_transaction.view')">
      <subscription-transaction :my_modal="this.$bvModal" :subscription="current_sub" />
    </b-modal>
    <!-- View  SubscriptionTransaction-->

    <!-- Create Subscription -->
    <b-modal id="create-subscription" hide-footer size="md" :title="'Create New Subscription'"
      v-if="userHasPermission('setup.app.subscription.create')">
      <create-subscription :my_modal="this.$bvModal" :subschid="subSchoolId" @subscriptionCreated="getSubscription" />
    </b-modal>
    <!-- Create Subscription-->

    <!-- Change Plan -->
    <b-modal id="change-plan" hide-footer size="md" :title="'Change Plan'"
      v-if="userHasPermission('setup.app.subscription.change-plan')">
      <change-plan :my_modal="this.$bvModal" :subschid="subSchoolId" :subscription="current_sub"
        @planChanged="getSubscription" />
    </b-modal>
    <!-- Change Plan-->

    <!-- Upgrade Plan -->
    <b-modal id="upgrade-plan" hide-footer size="md" :title="'Upgrade Plan'"
      v-if="userHasPermission('setup.app.subscription.change-plan')">
      <upgrade-plan :my_modal="this.$bvModal" :subschid="subSchoolId" :subscription="current_sub"
        @planUpgraded="getSubscription" />
    </b-modal>
    <!-- Upgrade Plan-->

    <!-- View Invoice -->
    <b-modal id="view-invoice" hide-footer size="xl" :title="'View Invoice'"
      v-if="userHasPermission('setup.app.subscription.change-plan')">
      <invoice :my_modal="this.$bvModal" :subscription="current_sub" @planUpgraded="getSubscription" />
    </b-modal>
    <!-- View Invoice-->

  </div>
</template>

<script>
import Vue from "vue";
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import { library } from "@fortawesome/fontawesome-svg-core";
import CreateSubscription from "./create-subscription.vue";
import invoice from "./invoice.vue";
import ChangePlan from "./change-plan.vue";
import UpgradePlan from "./upgrade-plan.vue";
import ViewTransaction from "@/components/App/Subscription/ManageTransaction/view-transaction.vue";
import SubscriptionTransaction from "@/components/App/Subscription/ManageTransaction/subscription-transaction.vue";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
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
  props: {
    // my_modal: Object,
    subSchoolId: Number,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    "create-subscription": CreateSubscription,
    "change-plan": ChangePlan,
    "upgrade-plan": UpgradePlan,
    "view-transaction": ViewTransaction,
    "subscription-transaction": SubscriptionTransaction,
    Pagination,
    invoice,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      subLoading: false,
      subscriptions: {},
      sub: {},
      current_sub: {},
      termActivate: 0,
      enrolStudents: false,
      sessTermId: '',
      my_data: [],
      limit: {},
      subschool: {},
      regCount: {},
      pay: new Form({
        sub_id: "",
        amount: "",
        sub_school: "",
        discount: "",
        base_url: "",
      }),
      sub_details: "",
      sub_error: "",
      subscription_charge: this.$page.app.subscription_charge,
      activeSessId: null,
      activeTermId: null
    }
  },
  filters: {
    getLimit(value) {
      var limit = JSON.parse(value);
      return limit.students_limit;
    },
    toNumber(value) {
      return Number(value).toLocaleString();
    },
  },
  methods: {
    subscriptionDetails() {
      this.subLoading = true
      axios
        .get(this.$route('subscriptionAccountDetails'))
        .then((res) => {
          this.sub_details = res.data.data;
          this.sub_error = res.data.error;

        })

        .finally(() => {
          this.subLoading = false;
        });
    },
    getSubscription(url = false) {
      this.subLoading = true;
      let uri = url ? url : this.$route("app.subscription.get");
      axios
        .get(uri)
        .then((res) => {
          this.subscriptions = res.data;
          console.log(this.subscriptions, 333);
          this.sub = this.subscriptions.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch subscriptions", "error");
        })
        .finally(() => {
          this.subLoading = false;
        });
    },
    getSubSchoolDetails() {

      this.subLoading = true;
      axios
        .get(this.$route('app.current.sub-school'))
        .then((res) => {
          this.subschool = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch subschool details", "error");
        })
        .finally(() => {
          this.subLoading = false;
        });
    },
    async setCurrent(sub) {
      this.current_sub = sub;
      await this.getSessionTerm(sub.session_id, sub.term_id);
    },
    async setView(sub, modalId) {
      await this.setCurrent(sub)
      await this.$bvModal.show(modalId)
    },
    getRegisteredStudent() {
      this.subLoading = true;
      axios
        .get(this.$route("app.subscription.get.registered_students"))
        .then((res) => {
          this.registered = res.data;
          this.regCount = this.registered.length;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch registered students", "error");
        })
        .finally(() => {
          this.subLoading = false;
        });
    },
    getNextPage(k) {
      this.getSubscription(k);
    },
    getSessionTerm(session, term) {
      axios.post('/subscription/getSessTerm', {
        sessId: session,
        termId: term
      })
        .then(res => {
          this.sessTerm = res.data[0];
          localStorage.setItem("sessTerm", this.sessTerm.id);
        })
    },
    process100Discount() {
      this.subLoading = true;
      this.pay.sub_id = this.current_sub.id;
      this.pay.amount = this.current_sub.amount;
      this.pay.subschool = this.current_sub.sub_school_id;
      this.pay.discount = this.current_sub.discount;
      this.pay.mode = this.current_sub.subscription_mode;
      this.pay.session_id = this.current_sub.session_id;

      this.pay
        .post("/subscription_transaction/process_discount")
        .then(({ data }) => {
          this.my_data = data;
          this.subLoading = false;

          eventBus.$emit("subscriptionSuccessful");
        })
        .catch((err) => {

          this.subLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Transaction"]),
            "error"
          );
        });
    },
    makeSubscriptionPayment() {
      this.subLoading = true;

      this.pay.sub_id = this.current_sub.id;
      this.pay.amount = this.current_sub.amount;
      this.pay.subschool = this.current_sub.sub_school_id;
      this.pay.discount = this.current_sub.discount;
      this.pay.base_url = 'http://' + this.$page.app.url;
      this.pay.mode = this.current_sub.subscription_mode;
      this.pay.session_id = this.current_sub.session_id;

      this.pay
        .post("/subscription_transaction/create")
        .then((res) => {

            this.my_data = res.data.data;
          this.subLoading = false;
         if (this.$page.gateway.gateway.code == "skoolpay") {
              this.payWithSkoolPay();
          }
          else if (this.$page.gateway.gateway.code == 'xpress_pay') {

            this.payWithXpress(res.data.hash);
          }

        })
          .catch((err) => {
          //  console.log(err)
          this.subLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Transaction"]),
            "error"
          );
        });
    },

    deleteSubscription(sub) {
      this.$swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this plan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
        .then((res) => {
          if (res) {
            axios.post(this.$route('app.subscription.delete_subscription', { id: sub }))
              .then(response => {
                toastr["success"]("Plan deleted successfully", "Success");
                this.getSubscription();
              })
              .catch(error => {
                toastr["error"]("Failed to delete plan", "Error");
              });
          } else {
            toastr["info"]("Plan deletion canceled", "Info");
          }
        });
    },

    payWithAutocredit() {

      var trans_id = this.my_data["trans_bulk_id"];
      var handler = PayDirect.invoice({
        public_key: this.$page.app.auto_credit_pub_key,
        order_id: this.my_data["trans_bulk_id"],
        customer: {
          first_name: this.my_data["fname"],
          last_name: this.my_data["lname"],
          email: this.my_data["email"],
          // email: "oniludesegun@gmail.com",
          phone: this.my_data["phone_no"],
        },
        fee_bearer: "client",
        items: [
          {
            item: "Subscription Payment",
            unit_cost: this.my_data["amount"],
            "quantity": "1",
            "revenue_head_code": this.my_data["receivers"][0]['subAccountCode']
          },
        ],
        split_details: this.my_data["receivers"],
        callback: function (response) {
          //  location.href = '"'+this.$page.app.url +'"'+'/subscription_transaction/response?transref='+response.reference_code
          axios
            .get("/subscription_transaction/response?transref=" + trans_id)
            .then((response) => {
              eventBus.$emit("subscriptionSuccessful");
            })
            .catch((error) => {
              // console.log(error.response);
              // this.$swal("Error", error, "error");
              this.errored = true;
              // this.SessTermLoading = false;
            });
        },
        onClose: function () {
          console.log("Window Closed.");
        },
      });
      handler.openIframe();
    },
    payWithXpress(hash) {
      const publicKey = this.$page.app.xpress_pay_pub_key;

      const transactionId = this.my_data["transactionId"];

      var email = this.my_data["email"];
      const body = {
        "publicKey": publicKey,
        "logoURL": "https://api.elasticemail.com/userfile/5d028e25-bd86-4559-b7c2-31e5870bbbf9/accessnew.jpg",
        "transactionId": transactionId,
        "amount": this.my_data["amount"],
        "currency": "NGN",
        "country": "NG",
        "email": email,
        "phoneNumber": this.my_data["phoneNumber"],
        "firstName": this.my_data["firstName"],
        "lastName": this.my_data["lastName"],
        "hash": hash,
        "callbackUrl": this.my_data["callbackUrl"]
      };
      xpressPayonlineSetup(body);
      },

      payWithSkoolPay() {
          const myOptions = {
              transaction_id: this.my_data["trans_bulk_id"], // Replace with your unique request ID
              public_key: this.$page.app.skoolpay_pub_key, //MzA2MTlhMTlmNjNmNTQ5NGVhMjkyY2Vk Replace with your OlevelVerify public key
              merchant_code: this.$page.app.skoolpay_merchant_code, //SP13760254 Replace with your SkoolPay app code (optional)
              customer: {
                  unique_id: this.my_data["email"],
                  first_name: this.my_data["fname"],
                  last_name: this.my_data["lname"],
                  middle_name: ".",
                  email: this.my_data["email"],
                  phone: this.my_data["phone_no"],
              },
              split_items: [
                  {
                      item_description: "Subscription Payment",
                      item_amount: this.my_data["amount"],
                      item_revenue_code: this.$page.app.cb_revhead,
                  },
              ],
              commission_split: this.my_data["receivers"],
              callback_url: "https://my_callback_url.test",
              hash_type: "sha256",
              hash: "bec7cf8e7b43efe53ff87ea42ad52f6262e7639a8ee003cf32d3623c391add5e",
              onSuccess: (response) => {
                  console.log("Payment successful! Reference:", response);
                  axios
                      .get(
                          "/subscription_transaction/response?transref=" +
                          response.data.transactionReference
                      )
                      .then((response) => {
                          eventBus.$emit("subscriptionSuccessful");
                      })
                      .catch((error) => {
                          this.errored = true;
                      });
              },
              onClose: () => {
                  console.log("SkoolPay closed");
              },
              onReady: () => {
                  console.log("Edutams Pay Initiated");
              },
              onError: (error) => {
                  console.log("Edutams Pay has Error", error);
              },
          };

          const skoolPay = new SkoolPay(myOptions);
          skoolPay.init();
      },
    revertPlan(sub) {
      this.subLoading = true;
      axios
        .post("/subscription/revertplan", sub)
        .then((st) => {
          this.getSubscription();

          eventBus.$emit("planRevert");

          toastr["success"](
            "Plan Reverted Successfully",
            "Success"
          );

        })
        .catch((err) => {
          swal("Error", "Unable to revert plan", "error");
        })
        .finally(() => {
          this.subLoading = false;
        });
    },
    enrollAll() {
      // this.$swal({
      //   icon: "warning",
      //   title: "Enrol All Students for Active Session Term",
      //   text: "Are you sure you want to perform this operation?",
      //   type: "warning",
      //   showCancelButton: true,
      //   confirmButtonText: "Yes Continue!",
      //   cancelButtonText: "No, Exit!",
      //   cancelButtonColor: "#d92550",
      //   showCloseButton: true,
      //   showLoaderOnConfirm: true,
      // }).then((result) => {
      //   if (result.value) {
      this.subLoading = true;
      axios
        .post("/registration/enrolAllStudents")
        .then((res) => {

        })
        .catch((error) => {
          if (error.response.data.message) {
            swal("Error", error.response.data.message, "error");
          }
          else {
            this.$swal("Error", error, "error");
          }
          this.subLoading = false;
        });
      //   } else {
      //     this.$swal("Cancelled", "Operation Cancelled", "info");
      //     this.subLoading = false;
      //   }
      // });
    },
    changeSesTermStatus(sesterm, status) {
      this.$swal({
        icon: "warning",
        title: "Change Session-Term Status",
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
          this.subLoading = true;
          axios
            .get(
              "/sessionterm/manage_status?id=" +
              sesterm +
              "&status=" +
              status
            )
            .then((response) => {
              this.enrollAll();
              localStorage.setItem('termActive', 0);
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.subLoading = false;
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.subLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
          this.subLoading = false;
        }
      });
    },
  },
  beforeCreate() {
    axios
      .get(this.$route("app.activeterm"))
      .then(res => {
        this.activeSessId = res.data.data.session.id
        this.activeTermId = res.data.data.term.id
      })
  },
  created() {
    this.getSubscription();
    this.getSubSchoolDetails();
    this.getRegisteredStudent();
    // console.log(this.$page.app.url)
  },
  mounted: function () {
    eventBus.$on("subscriptionSuccessful", () => {
      localStorage.setItem('termActive', 1);
      //window.location.reload();
      this.$inertia.reload({
        method: "get",
        data: {},
        preserveState: false,
        preserveScroll: false,
        only: [],
      });
    });
    this.sessTermId = localStorage.getItem("sessTerm");
    this.termActivate = localStorage.getItem('termActive');
    // this.subscriptionDetails();
  },
};
</script>
