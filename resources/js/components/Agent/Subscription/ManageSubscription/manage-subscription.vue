<template>
  <div>
    <div class="main-card mb-3 mt-3 card">
      <VueElementLoading
        :active="subLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header-tab card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Subscriptions
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown
            toggle-class="btn-icon btn-icon-only"
            variant="link"
            right
          >
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <!-- <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-subscription')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Subscription</span>
              </button>
            </div> -->
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('view-transaction')"
              >
                <i class="pe-7s-menu icon-gradient bg-grow-early mr-2"></i>
                <span>View All Transactions</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
        <div class="card-border mb-3 border-primary">
          <div class="alert alert-info" v-if="sub.length == 0">
            <p>
              You are yet to subscribe to a plan , kindly click on the option
              button and select <b>New Subscription</b> to subscribe to a plan.
            </p>
          </div>
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            v-if="sub.length != 0"
          >
            <thead>
              <th>#</th>
              <th>Session/Term</th>
              <th>Plan Details</th>
              <th>Amount (&#8358;)</th>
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

                <td>{{ sub.discount }}</td>
                <td>
                  {{
                    (sub.amount - (sub.amount * sub.discount) / 100)
                      | toNumber
                  }}
                </td>
                <td>
                  <div
                    class="mb-2 mr-2 badge badge-pill"
                    :class="{
                      'badge-success': sub.status == 'active',
                      'badge-warning': sub.status == 'pending',
                      'badge-danger': sub.status == 'expired',
                    }"
                  >
                    {{ sub.status }}
                  </div>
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
                      <div>
                        <button
                          type="submit"
                          tabindex="0"
                          class="dropdown-item"
                          @click="setCurrent(sub); $bvModal.show('set-discount')"
                        >
                          <i
                            class="pe-7s-edit icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Set Discount</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="card-footer">
          <pagination
            :links="subscriptions.links"
            @fetchDataFrom="getNextPage($event)"
          ></pagination>
        </div>
      </div>
    </div>

    <!-- View Transaction -->
    <b-modal
      size="lg"
      id="view-transaction"
      hide-footer
      :title="'View All Transactions'"
    >
      <view-transaction :my_modal="this.$bvModal" :subSchoolId="subSchoolId" />
    </b-modal>
    <!-- View Transaction-->

    <!-- View Subscription Transaction -->
    <b-modal
      size="lg"
      id="subscription-transaction"
      hide-footer
      :title="'View Transaction'"
    >
      <subscription-transaction
        :my_modal="this.$bvModal"
        :subscription="current_sub"
      />
    </b-modal>
    <!-- View  SubscriptionTransaction-->

    <!-- Create Subscription -->
    <b-modal
      id="create-subscription"
      hide-footer
      size="md"
      :title="'Create New Subscription'"
    >
      <create-subscription
        :my_modal="this.$bvModal"
        :subschid="subSchoolId"
        @subscriptionCreated="getSubscription"
      />
    </b-modal>
    <!-- Create Subscription-->

    <!-- Change Plan -->
    <!-- <b-modal id="change-plan" hide-footer size="md" :title="'Change Plan'">
           <change-plan :my_modal="this.$bvModal" :subschid="subSchoolId" :subscription = "current_sub" @planChanged = "getSubscription"/>
        </b-modal> -->
    <!-- Change Plan-->

    <!-- Set Discount -->
    <b-modal id="set-discount" hide-footer size="md" :title="'Set Discount'">
      <set-discount
        :my_modal="this.$bvModal"
        :subscription="current_sub"
        @discountSet="getSubscription"
      />
    </b-modal>
    <!-- Set Discount -->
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
import ChangePlan from "./change-plan.vue";
import SetDiscount from "./set-discount.vue";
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
    subSchool: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    "create-subscription": CreateSubscription,
    "change-plan": ChangePlan,
    "set-discount": SetDiscount,
    "view-transaction": ViewTransaction,
    "subscription-transaction": SubscriptionTransaction,
    Pagination,
  },
  // layout: (h, page) => h(Main, [page]),
  data: () => ({
    subLoading: false,
    subscriptions: {},
    current_sub: "",
    my_data: [],
    limit: {},
    sub:{},
    pay: new Form({
      sub_id: "",
      amount: "",
      sub_school: "",
      discount: "",
    }),
  }),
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
    getSubscription() {
      this.subLoading = true;
      axios
        .get(
          "/subscription/subschool/get/" +
            this.subSchool.school.sch_title +
            "/" +
            this.subSchool.id
        )
        .then((res) => {
          this.subscriptions = res.data;
          this.sub = this.subscriptions.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch subscriptions", "error");
        })
        .finally(() => {
          this.subLoading = false;
        });
    },
    setCurrent(sub) {
      this.current_sub = sub;
    },
    getNextPage(k) {
      this.getSubscription(k);
    },
    makePayment() {
      this.subLoading = true;
      this.pay.sub_id = this.current_sub.id;
      this.pay.amount = this.current_sub.amount;
      this.pay.subschool = this.current_sub.sub_school_id;
      this.pay.discount = this.current_sub.discount;

      this.pay
        .post("/subscription_transaction/create")
        .then(({ data }) => {
          this.my_data = data;
          this.subLoading = false;
          this.payWithAutocredit();
          //   this.$emit("subscriptionCreated");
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

    payWithAutocredit() {
      var trans_id = this.my_data["trans_id"];
      var handler = PayDirect.invoice({
        key: "PUB_DEMO_AC5F5103D6A3D41",
        orderid: this.my_data["trans_id"],
        customer: {
          first_name: '"' + this.my_data["fname"] + '"',
          last_name: '"' + this.my_data["lname"] + '"',
          email: "oniludesegun@gmail.com",
          phone: '"' + this.my_data["phone_no"] + '"',
        },
        due_date: "12/30/2016",
        fee_bearer: "client",
        items: [
          {
            item: "Subscription Payment",
            unit_cost: this.my_data["amount"],
          },
        ],
        callback: function (response) {
          //  location.href = '"'+this.$page.app.url +'"'+'/subscription_transaction/response?transref='+response.reference_code
          axios
            .get("/subscription_transaction/response?transref=" + trans_id)
            .then((response) => {
              eventBus.$emit("subscriptionSuccessful");
            })
            .catch((error) => {
              console.log(error.response);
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
  },
  created() {
    this.getSubscription();
    // console.log(this.$page.app.url)
  },
  mounted: function () {
   
    eventBus.$on("subscriptionSuccessful", () => {
      this.$inertia.reload({
        method: "get",
        data: {},
        preserveState: false,
        preserveScroll: false,
        only: [],
      });
    });
  },
};
</script>
