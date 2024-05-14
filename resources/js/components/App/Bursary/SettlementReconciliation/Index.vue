<template>
  <div>
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"></i>
            Settlement Reconciliation &nbsp;
            <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="sche" :placement="'right'" title="Settlement Reconciliation" triggers="hover focus"
              :content="'Allows you to reconcile all settlements made'">
            </b-popover>
          </div>
        </div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-body">
          <div class="row mt-3">
            <div class="col-md-9 mb-4">
              <div class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-0 pr-0">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Duration</span>
                  </div>
                  <select class="form-control custom-select"
                    v-model="duration"
                    @change="settlementReconciliationChartData"
                  >
                    <option value="">This Week</option>
                    <option value="">This Month</option>
                  </select>
                </div>
              </div>
              <b-card title="Revenue Amount" class="main-card shadow-md mb-4">
                <ReeconciliationGraph />
              </b-card>
            </div>

            <div class="col-md-3">
            <VueElementLoading :active="settlementValuesLoader" spinner="line-scale" color="var(--primary)" />
              <div class="row text-center pl-5 pr-5">
                <div class="col-md-12 mb-3" style="font-weight: 800">
                  <span style="font-size: 15px">Settlement</span>
                  <span style="font-size: 15px">Reconciliation</span>
                  <!-- <p style="font-size: 15px;"><b>Settlement Reconciliation</b></p> -->
                </div>

                <div class="col-md-12 mb-4 shadom-md p-3" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>Today:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    &#8358;
                    {{
                      Number(settlementValues.today_total).toLocaleString()
                    }}
                  </div>
                </div>
                <div class="col-md-12 shadom-md mb-4 p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Week:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    &#8358;
                    {{
                      Number(settlementValues.this_week_total).toLocaleString()
                    }}
                  </div>
                </div>
                <div class="col-md-12 mb-4 shadom-md p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Month:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    &#8358;
                    {{
                      Number(settlementValues.this_month_total).toLocaleString()
                    }}
                  </div>
                </div>
                <div class="col-md-12 p-4 shadom-md" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Year:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    &#8358;
                    {{
                      Number(settlementValues.this_year_total).toLocaleString()
                    }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row mt-3">
            <div class="col-md-3 d-flex flex-column mb-3">
              <div style="position: absolute; top: -18px; font-weight: 700">
                <i>From:</i>
              </div>
              <input type="date" class="form-control" />
            </div>
            <div class="col-md-3 d-flex flex-column mb-3">
              <div style="position: absolute; top: -18px; font-weight: 700">
                <i>To:</i>
              </div>
              <input type="date" class="form-control" />
            </div>
            <div class="col-md-4 d-flex flex-column mb-3">
              <!-- <div style="position:absolute; top:-18px; font-weight: 700;"></div> -->
              <input type="text" class="form-control" placeholder="Revenue code" />
            </div>

            <!-- <div class="col-md-2">
  <input type="text" class="form-control" placeholder="Name or ID">
</div> -->
            <div class="col-md-2 col-sm-12 btn-large mb-3 d-flex justify-content-center">
              <button class="btn btn-large btn-success" style="font-size: 18px">
                Search
              </button>
            </div>
          </div>

          <div class="mt-5">
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
              <thead>
                <tr class="text-center" style="color: #000000; font-weight: 600; font-size: 12px">
                  <th class="px-4">#</th>
                  <th class="px-4">Revenue Code</th>
                  <th class="px-4">Revenue Name</th>
                  <th class="px-4">No of Transactions</th>
                  <th class="px-4">Expected Amount</th>
                  <th class="px-4">Settled Amount</th>
                  <th class="px-4">Outstanding Balance</th>
                  <th class="px-4">Outstanding Transactions</th>
                </tr>
              </thead>
              <tbody>
                <tr class="text-center" 
                  v-for="(data,index) in settlementData" 
                  :key="index"
                >
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    {{index + 1}}
                  </td>
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    {{data.revenue_code}}
                  </td>
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>{{data.revenue_name}}</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>{{data.transaction_count}}</div>
                  </td>

                  <td style="
                      color: RGBA(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>{{data.expected_amount}}</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>{{data.settled_amount}}</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>{{data.outstanding_balance}}</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>{{data.outstanding_transactions}}</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import ReeconciliationGraph from "./ReeconciliationGraph";

export default {
  name: "Settlements",
  props: ["data"],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    ReeconciliationGraph,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      heading: "Settlement Reconciliation",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      filter: {
        from: "",
        to: "",
        search: "",
        userId: "",
      },
      settlementData: {},
      settlementValues: {},
      settlementReconciliationChart: {},
      settlementValuesLoader: true,
      duration: "week",
    };
  },
  methods: {
    clearFrom() {
      this.filter.from = "";
    },
    clearAll() {
      this.filter.to = "";
      this.filter.from = "";
      this.filter.search = "";
    },

    searchAnalytics(from, to) {
      if ((from != "" && to == "") || (to != "" && from == "")) {
        toastr["warning"]("Kindly select the From and To filters", "Warning");
        return;
      } else {
        this.getAnalytic(this.filter);
      }
    },
    
    fetchSettlementTransactionsData() {
      this.loading = true;
      axios
        .post(
          this.$route(
            "bursary.settlement_reconciliation.fetch"
          )
        )
        .then((res) => {
          this.settlementData = res.data;
        })
        .finally(() => (this.loading = false));
    },

    settlementReconciliationValue() {
      this.settlementValuesLoader = true;
      axios
        .get(
          this.$route(
            "bursary.settlement_reconciliation.values"
          )
        )
        .then((res) => {
          this.settlementValues = res.data;
        })
        .catch(err => {})
        .finally(() => (this.settlementValuesLoader = false));
    },
    settlementReconciliationChartData() {
      this.loading = true;
      axios
        .post(
          this.$route(
            "bursary.settlement_reconciliation_transactions.fetch"
          ),
          { duration: this.duration }
        )
        .then((res) => {
          this.settlementReconciliationChart = res.data;
        })
        .finally(() => (this.loading = false));
    },
    fetchSettlementReconciliationChartData() {
      this.loading = true;
      axios
        .post(
          this.$route(
            "bursary.settlement_reconciliation_transactions.fetch"
          ),
          { duration: this.duration }
        )
        .then((res) => {
          this.transactionsChart = res.data;
        })
        .finally(() => (this.loading = false));
    },
  },

  mounted: function () {
    this.fetchSettlementTransactionsData();
    this.settlementReconciliationValue();
   },
   created () {
    this.fetchSettlementReconciliationChartData();
   },
};
</script>

<style scoped>
.form-control::placeholder {
  /* font-style: italic; */
  font-family: Arial, sans-serif;
  font-size: 10px;
}

.settlement-input input {
  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
  border-radius: 10px;
  height: 40px;
}

.settlement-input select {
  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
  border-radius: 10px;
  height: 40px;
  font-style: italic;
  font-family: Arial, sans-serif;
  font-size: 10px;
}
</style>