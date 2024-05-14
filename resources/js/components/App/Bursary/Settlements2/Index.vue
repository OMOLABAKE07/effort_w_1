<template>
  <div>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <!--  -->

      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div
            class="card-header-title font-size-lg text-capitalize font-weight-normal"
          >
            <i
              class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"
            ></i>
            Settlement &nbsp;
            <b-badge variant="info" id="sche" pill
              ><i class="fa fa-question" aria-hidden="true"></i
            ></b-badge>
            <b-popover
              target="sche"
              :placement="'right'"
              title="Payment Schedule"
              triggers="hover focus"
              :content="'Allows you to check all settlements made'"
            >
            </b-popover>
          </div>
          <!-- <div class="btn-actions-pane-right">
              <button class="btn btn-md btn-focus float-right" type="button" @click="$bvModal.show('add-paynamet')">
                <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                  <span>Add Payment Name</span>
              </button>
            </div> -->
        </div>
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body">
          <div class="row mt-3">
            <div class="col-md-9">
              <!-- chart barchart -->

              <div
                class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-0 pr-0"
              >
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Duration</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="duration"
                    @change="fetchSettlementChartData"
                  >
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                  </select>
                </div>
              </div>

              <b-card class="main-card shadow-md mb-4">
                <SettlementRatio
                  v-if="settlementChart != ''"
                  :chartData="settlementChart"
                  :key="settlementChart"
                />
              </b-card>
            </div>

            <div class="col-md-3">
              <div class="row text-center pl-5 pr-5">
                <div class="col-md-12 mb-3" style="font-weight: 800">
                  <h4><b>Bank Settlements</b></h4>
                </div>

                <VueElementLoading
                  :active="transactionValueLoading"
                  spinner="line-scale"
                  color="var(--primary)"
                />

                <div
                  class="col-md-12 mb-4 shadow-md p-3"
                  style="border: 2px solid #d9d9d9; border-radius: 7px"
                >
                  <div style="font-weight: 700; font-size: 12px">
                    <i>Today:</i>
                  </div>
                  <div
                    style="font-weight: 700; font-size: 21px"
                    class="text-success"
                  >
                    &#8358;
                    {{
                      Number(settlementValueData.today_total).toLocaleString()
                    }}
                  </div>
                </div>
                <div
                  class="col-md-12 mb-4 shadow-md p-4"
                  style="border: 2px solid #d9d9d9; border-radius: 7px"
                >
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Week:</i>
                  </div>
                  <div
                    style="font-weight: 700; font-size: 21px"
                    class="text-success"
                  >
                    &#8358;
                    {{
                      Number(
                        settlementValueData.this_week_total
                      ).toLocaleString()
                    }}
                  </div>
                </div>
                <div
                  class="col-md-12 mb-4 shadow-md p-4"
                  style="border: 2px solid #d9d9d9; border-radius: 7px"
                >
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Month:</i>
                  </div>
                  <div
                    style="font-weight: 700; font-size: 21px"
                    class="text-success"
                  >
                    &#8358;
                    {{
                      Number(
                        settlementValueData.this_month_total
                      ).toLocaleString()
                    }}
                  </div>
                </div>
                <div
                  class="col-md-12 shadow-md p-4"
                  style="border: 2px solid #d9d9d9; border-radius: 7px"
                >
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Year:</i>
                  </div>
                  <div
                    style="font-weight: 700; font-size: 21px"
                    class="text-success"
                  >
                    &#8358;
                    {{
                      Number(
                        settlementValueData.this_year_total
                      ).toLocaleString()
                    }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row mt-5">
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
              <input
                type="text"
                class="form-control"
                placeholder="Revenue Code"
                v-model="filter.search"
              />
            </div>

            <div
              v-if="Selectedfilters"
              class="col-md-2 d-flex flex-column mb-3"
            >
              <button
                class="btn btn-sm btn-danger"
                style="cursor: pointer"
                @click="clearAll"
              >
                Clear
              </button>
            </div>

            <div
              class="col-md-2 col-sm-12 btn-large mb-3 d-flex justify-content-center"
            >
              <button
                class="btn btn-large btn-success"
                style="font-size: 18px"
                @click="searchAnalytics(filter.from, filter.to)"
              >
                Search
              </button>
            </div>
          </div>

          <div class="mt-5 settlement" v-if="settlement_data.data != ''">
            <table
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
              <thead>
                <tr
                  class="text-center"
                  style="color: #000000; font-weight: 600; font-size: 12px"
                >
                  <th class="px-4"><b>#</b></th>
                  <th class="px-4"><b>Bank</b></th>
                  <th class="px-4"><b>Account Number</b></th>
                  <th class="px-4"><b>No. of Revenue</b></th>
                  <th class="px-4"><b>No. of Transaction</b></th>
                  <th class="px-4"><b>Amount</b></th>
                  <th class="px-4"><b>Date Paid</b></th>
                  <th class="px-4"><b>Action</b></th>
                </tr>
              </thead>
              <tbody>
                <tr
                  class="text-center"
                  v-for="(set, i) in settlement_data.data"
                  :key="i"
                >
                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    {{ i + 1 }}
                  </td>
                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    {{ set.bank_name }}
                  </td>

                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    {{ set.account_number }}
                  </td>

                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    <div>
                      <a
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="
                          setCurrentRevenue(set);
                          $bvModal.show('view-revenue');
                        "
                      >
                        <!-- .split(', ')[1] -->
                        {{ set.revenue_count }}
                      </a>
                    </div>
                  </td>

                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    <div>
                      <a
                        type="button"
                        tabindex="0"
                        @click="
                          setCurrent(set);
                          $bvModal.show('view-settlement');
                        "
                      >
                        {{ set.transactions.length }}
                      </a>
                    </div>
                  </td>

                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    <div>{{ Number(set.amount).toLocaleString() }}</div>
                  </td>

                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
                    <div>
                      {{ set.date_paid | moment("DD-MM-YYYY, hh:mm a") }}
                    </div>
                  </td>

                  <td
                    style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    "
                  >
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
                        <inertia-link
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            setCurrent(set);
                            $bvModal.show('view-settlement');
                          "
                        >
                          <!-- .split(', ')[1] -->
                          <i
                            class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                          ></i>
                          View Transactions
                        </inertia-link>
                      </b-dropdown>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div class="card-footer">
              <pagination
                :links="settlement_data.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
          <div v-else class="alert alert-info text-center">
            <h4>No record found</h4>
          </div>
        </div>
      </div>
    </div>
    <!-- settlement_transaction modal -->
    <b-modal
      id="view-settlement"
      size="xl"
      hide-footer
      :title="`View Transactions for ${currentSettlement.bank_name} - ${currentSettlement.account_number}`"
    >
      <viewSettlement
        :my_modal="this.$bvModal"
        :settlement="currentSettlement"
      />
    </b-modal>

    <!-- settlement_revenue modal -->
    <b-modal
      id="view-revenue"
      size="xl"
      hide-footer
      :title="`View Revenue for ${currentRevenue.bank_name} - ${currentRevenue.account_number}`"
    >
      <viewSettlementRevenue
        :my_modal="this.$bvModal"
        :settlement="currentRevenue"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/AppLayouts/Components/Pagination";
import SettlementRatio from "./SettlementRatio";
import viewSettlement from "./viewSettlement";
import viewSettlementRevenue from "./viewSettlementRevenue";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";

export default {
  name: "Settlements",
  props: ["data"],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    Pagination,
    SettlementRatio,
    viewSettlement,
    viewSettlementRevenue,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      heading: "Settlements",
      subheading: "Manage Online Settlements",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      settlement_data: {},
      filter: {
        from: "",
        to: "",
        search: "",
      },
      transactionValueLoading: true,
      settlementValueData: {},
      duration: "week",
      settlementChart: {},
      currentSettlement: "",
      currentRevenue: "",
    };
  },
  methods: {
    setCurrent(data) {
      // console.log(data);
      this.currentSettlement = data;
    },

    setCurrentRevenue(data) {
      // console.log(data);
      this.currentRevenue = data;
    },

    fetchBursarysettlement(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : `/bursary/generate_invoice/fetch`;
      axios
        .post(uri, { filters: filters })
        .then((response) => {
          this.settlement_data = response.data;
        })
        .catch((error) => {
          console.error("Error fetching invoice data:", error);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getNextPage(k) {
      this.fetchBursarysettlement(this.filter, k);
    },

    searchAnalytics(from, to) {
      if ((from != "" && to == "") || (to != "" && from == "")) {
        toastr["warning"]("Kindly select the From and To filters", "Warning");
        return;
      } else {
        this.fetchBursarysettlement(this.filter);
      }
    },

    settlementsValues(url = false) {
      let uri = url
        ? url
        : this.$route("bursary.settlement.settlements_values.fetch");
      this.transactionValueLoading = true;
      axios
        .get(uri)
        .then((res) => {
          this.settlementValueData = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.transactionValueLoading = false;
        });
    },

    fetchSettlementChartData() {
      this.loading = true;
      axios
        .post(this.$route("bursary.settlement.settlementChartData.fetch"), {
          duration: this.duration,
        })
        .then((res) => {
          this.settlementChart = res.data;
        })
        .finally(() => (this.loading = false));
    },

    clearAll() {
      this.filter.to = "";
      this.filter.from = "";
      this.filter.search = "";
    },
    closeMe() {
      this.my_modal.hide("view-settlement");
    },
    closeMe() {
      this.my_modal.hide("view-revenue");
    },
  },

  computed: {
    Selectedfilters() {
      return this.filter.from || this.filter.to;
    },
  },

  mounted() {
    this.fetchBursarysettlement(this.filter);
    this.settlementsValues();
    this.fetchSettlementChartData();
  },
};
</script>

<style scoped>
.form-control::placeholder {
  font-style: italic;
  font-family: Arial, sans-serif;
  /* Change to your desired font */
  font-size: 15px;
}

.settlement-input input {
  /*  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25); */
  border-radius: 10px;
  height: 40px;
}

.settlement-input select {
  /*  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25); */
  border-radius: 10px;
  height: 40px;
  font-style: italic;
  font-family: Arial, sans-serif;
  /* Change to your desired font */
  font-size: 10px;
}

@media (max-width: 850px) {
  .settlement table {
    overflow-x: auto !important;
    width: 100% !important;
  }
}
</style>
