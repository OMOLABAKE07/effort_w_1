<template>
  <div>
    <div>
      <page-title :heading="heading" :icon="icon"></page-title>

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
              <div class="row">

                <div class="col-md-2 d-flex flex-column mb-3">
                  <div style="position: absolute; top: -18px; font-weight: 700">
                    <i>From:</i>
                  </div>
                  <input type="date" class="form-control" v-model="filter.from" />
                </div>
                <div class="col-md-2 d-flex flex-column mb-3">
                  <div style="position: absolute; top: -18px; font-weight: 700">
                    <i>To:</i>
                  </div>
                  <input type="date" class="form-control" v-model="filter.to" />
                </div>

                <div class="col-md-2 col-sm-12 btn-small mb-3 d-flex justify-content-center">
                  <button class="btn btn-large btn-success" style="font-size: 18px"
                    @click="settlementReconciliationApiFetch(filter.from, filter.to)">
                    Fetch
                  </button>
                </div>

                <div class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-3 pr-0">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Duration</span>
                    </div>
                    <select class="form-control custom-select" v-model="duration"
                      @change="settlementReconciliationChart">
                      <option value="">This Week</option>
                      <option value="">This Month</option>
                    </select>
                  </div>
                </div>
              </div>

              <b-card title="Settlement Reconciliation" class="main-card shadow-md mb-4">
                <ReeconciliationGraph v-if="settlementChart != ''" :chartData="settlementChart"
                  :key="settlementChart" />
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

          <div class="row mt-4">
            <div class="col-md-12">
              <div class="row mt-3">
                <div class="col-md-2 d-flex flex-column mb-3">
                  <div style="position: absolute; top: -18px; font-weight: 700">
                    <i>From:</i>
                  </div>
                  <input type="date" class="form-control" v-model="filter.from" />
                </div>
                <div class="col-md-2 d-flex flex-column mb-3">
                  <div style="position: absolute; top: -18px; font-weight: 700">
                    <i>To:</i>
                  </div>
                  <input type="date" class="form-control" v-model="filter.to" />
                </div>
                <div class="col-md-4 d-flex flex-column mb-3">
                  <input type="text" class="form-control" placeholder="Name or ID" v-model="filter.search" />
                </div>
                <div v-if="Selectedfilters" class="col-md-2 d-flex flex-column mb-3">
                  <button class="btn btn-sm btn-danger" style="cursor: pointer" @click="clearAll">
                    Clear
                  </button>
                </div>

                <!-- <div class="col-md-2">
                  <input type="text" class="form-control" placeholder="Name or ID">
                </div> -->
                <div class="col-md-2 col-sm-12 btn-large mb-3 justify-content-center">
                  <button class="btn btn-large btn-success btn-block" @click="searchAnalytics(filter.from, filter.to)"
                    style="font-size: 18px">
                    Search
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-5" v-if="settlementData.data != ''">
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
              <thead>
                <tr class="text-center" style="color: #000000; font-weight: 600; font-size: 12px">
                  <th class="px-4">#</th>
                  <th class="px-4">Revenue Code</th>
                  <th class="px-4">Revenue Name</th>
                  <th class="px-4">No of Transactions</th>
                  <th class="px-4">Expected Amount(₦)</th>
                  <th class="px-4">Settled Amount(₦)</th>
                  <th class="px-4">Outstanding Balance(₦)</th>
                  <th class="px-4">Outstanding Transactions</th>
                </tr>
              </thead>
              <tbody>
                <tr class="text-center" v-for="(data, index) in settlementData.data" :key="index">
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    {{ index + 1 }}
                  </td>
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    {{ data.revenue_code }}
                  </td>
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      
                    ">
                    <div>
                      {{ data.revenue_name }}

                    </div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                      cursor: pointer;
                    ">
                    <div>
                      <a class="text-success" type="button"
                        @click="setCurrentData(data); $bvModal.show('settlement-list')">
                        {{ data.transaction_count }}
                      </a>
                    </div>
                  </td>

                  <td style="
                      color: RGBA(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>
                      {{ Number(data.expected_amount).toLocaleString() }}
                    </div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">

                    <div>
                      {{ Number(data.settled_amount).toLocaleString() }}
                    </div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">

                    <div>
                      {{ Number(data.outstanding_balance).toLocaleString() }}
                    </div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>
                      <a class="text-success" type="button"
                        @click="setCurrentData(data); $bvModal.show('outstanding-transaction-list')">
                        {{ data.outstanding_transactions }}
                      </a>
                    </div>

                  </td>
                </tr>
              </tbody>
            </table>
            <div v-if="settlementData.data != ''" class="card-footer">
              <pagination :links="settlementData.links" v-on:fetchDataFrom="getNextPage($event)">
              </pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
    <b-modal size="xl" id="settlement-list" hide-footer :title="`View Transaction For  ${setSettlement.revenue_name} `">
      <SettlementData :my_modal="this.$bvModal" :setSettlement="setSettlement" />
    </b-modal>


    <b-modal size="xl" id="outstanding-transaction-list" hide-footer
      :title="`View Transaction For  ${OutstandingTransaction.revenue_name} `">
      <OutstandingTransactionData :my_modal="this.$bvModal" :OutstandingTransaction="OutstandingTransaction" />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import ReeconciliationGraph from "./ReeconciliationGraph";
import SettlementData from "./SettlementData";
import OutstandingTransactionData from "./OutstandingTransactionData";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import toastr from "toastr";


export default {
  name: "Settlements",
  props: ["data"],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    ReeconciliationGraph,
    SettlementData,
    Pagination,
    OutstandingTransactionData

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
      settlementChart: {},
      settlementValuesLoader: true,
      duration: "week",
      setSettlement: "",
      OutstandingTransaction: "",
    };
  },
  methods: {
    // clearFrom() {
    //   this.filter.from = "";
    // },
    // clearAll() {
    //   this.filter.to = "";
    //   this.filter.from = "";
    //   this.filter.search = "";
    // },

    clearAll() {
      this.filter.to = "";
      this.filter.from = "";
      this.filter.search = "";
    },

    setCurrentData(datas) {
      // console.log(datas);
      this.setSettlement = datas
      this.OutstandingTransaction = datas
    },
    getNextPage(k) {
      this.fetchSettlementTransactionsData(this.filter, k);
    },
    closeMe() {
      this.my_modal.hide("settlement-list")
    },

    searchAnalytics(from, to) {
      // console.log(this.filter, 678);
      if ((from != "" && to == "") || (to != "" && from == "")) {
        toastr["warning"]("Kindly select the From and To filters", "Warning");
        return;
      } else {
        this.fetchSettlementTransactionsData(this.filter);
      }
    },

    fetchSettlementTransactionsData(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("bursary.settlement_reconciliation.fetch");
      axios
        .post(uri, { filters: filters })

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
        .catch(err => { })
        .finally(() => (this.settlementValuesLoader = false));
    },


    settlementReconciliationChart() {
      this.loading = true;
      axios
        .post(
          this.$route(
            "bursary.settlement_reconciliation_transactions_chart.fetch"
          ),
          { duration: this.duration }
        )
        .then((res) => {
          this.settlementChart = res.data;
        })
        .finally(() => (this.loading = false));
    },

    settlementReconciliationApiFetch(filters = null, url = false) {
      this.loading = true;

      let endpoint = url ? url : "/ogsera/get_inward_transfer_history";

      // axios
      //     .post("/ogsera/get_inward_transfer_history",
      //         {
      //             school_code: this.$page.tenant.school_code,
      //             filters: this.filters
      //         }, {
      //         headers: {
      //             "Content-Type": "application/json",
      //             "Accept": "application/json",
      //         }
      //     })

      axios.post(endpoint, {
        school_code: this.$page.tenant.school_code,
        filters: filters
      }, {
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
        }
      })
        .then((res) => {
          console.log(this.quickTransfer, 11);
          this.quickTransfer = res.data.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Fetch Transfer History");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },

  },

  computed: {
    Selectedfilters() {
      return this.filter.from || this.filter.to;
    },
  },

  mounted: function () {
    this.fetchSettlementTransactionsData();
    this.settlementReconciliationValue();
    this.settlementReconciliationChart();

  },
  created() {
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