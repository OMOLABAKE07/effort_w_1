<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="alert alert-info">
        <i class="fa fa-primary-circle mr-2"></i>
        WhatsApp sent to a single number is charged at
        <b>&#8358;{{ this.$page.app.WHATSAPP_UNIT_PRICE }}</b>
      </div>
      <table
        class="table table-sm table-striped table-hover table-responsive-sm"
      >
        <thead>
          <tr>
            <th width="5%"></th>
            <th width="30%">Units</th>
            <th width="30%">Amount (&#8358;)</th>
            <th>Messages Limit</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="pricing in whatsappPricing" :key="pricing.id">
            <td>
              <div class="custom-radio custom-control">
                <input
                  type="radio"
                  :id="'priceCheck' + pricing.id"
                  class="custom-control-input"
                  @click="setUnit(pricing)"
                  name="example"
                />
                <label
                  class="custom-control-label"
                  :for="'priceCheck' + pricing.id"
                ></label>
              </div>
            </td>
            <td>{{ pricing.units }}</td>
            <td>{{ pricing.amount }}</td>
            <td>{{ pricing.maximum_messages }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="d-block text-right card-footer">
      <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
        Cancel
      </button>
      <button type="button" class="btn btn-primary btn-sm" @click="buyUnit()">
        Buy Unit
      </button>
    </div>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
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
  props: ["my_modal"],
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "Wedu - Buy More Units",
    };
  },
  data() {
    return {
      loading: false,
      whatsappPricing: [],
      selectedCategory: {},
      trans_data: [],
    };
  },
  methods: {
    getPricing() {
      this.loading = true;
      axios
        .get(this.$route("messaging.whatsapp.pricing"))
        .then((res) => {
          this.whatsappPricing = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch SMS Pricing ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    buyUnit() {
      this.loading = true;
      axios
        .post(
          this.$route("messaging.sms.subscription_transaction.create"),
          this.selectedCategory
        )
        .then(({ data }) => {
          this.trans_data = data;
          this.payWithAutocredit();
          this.closeMe();
        })
        .catch((err) => {
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Transaction"]),
            "error"
          );
        })
        .finally(() => {
          this.loading = false;
        });
    },
    payWithAutocredit() {
      let trans_id = this.trans_data["trans_id"];
      let units = this.trans_data["units"];
      let handler = PayDirect.invoice({
        public_key: this.$page.app.auto_credit_pub_key,
        order_id: this.trans_data["trans_id"],
        customer: {
          first_name: '"' + this.trans_data["fname"] + '"',
          last_name: '"' + this.trans_data["lname"] + '"',
          email: '"' + this.trans_data["email"] + '"',
          phone: '"' + this.trans_data["phone_no"] + '"',
        },
        due_date: "12/30/2016",
        fee_bearer: "client",
        items: [
          {
            item: "SMS Units Payment",
            unit_cost: this.trans_data["amount"],
          },
        ],
        callback: function (response) {
          axios
            .get(
              "/messaging/sms/subscription_transaction/response?transref=" +
                trans_id +
                "&units=" +
                units
            )
            .then((response) => {
              eventBus.$emit("unit-bought");
            })
            .catch((error) => {
              this.errored = true;
            });
        },
        onClose: function () {
          console.log("Window Closed.");
        },
      });
      handler.openIframe();
    },
    setUnit(pricing) {
      this.selectedCategory = pricing;
    },
    closeMe() {
      this.my_modal.hide("buy-unit");
    },
  },
  created() {
    this.getPricing();
  },
  mounted() {
    // console.log(this.$page.app.WHATSAPP_UNIT_PRICE, 1222);
  },
};
</script>
<style scoped></style>