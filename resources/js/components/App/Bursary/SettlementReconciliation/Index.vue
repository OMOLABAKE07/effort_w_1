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
                  <select class="form-control custom-select">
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
                    # 600, 000
                  </div>
                </div>
                <div class="col-md-12 shadom-md mb-4 p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Week:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
                  </div>
                </div>
                <div class="col-md-12 mb-4 shadom-md p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Month:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
                  </div>
                </div>
                <div class="col-md-12 p-4 shadom-md" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Year:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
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
                <tr class="text-center">
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    1
                  </td>
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                 <button type="button" class="text-success"
                      @click="setCurrent(settlement); $bvModal.show('settlement_list');">
                      {{ Number(settlement.transaction_count).toLocaleString() }}
                  </button>

                  </td>
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>School Fee</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>5</div>
                  </td>

                  <td style="
                      color: RGBA(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>500,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>350,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>150,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>3</div>
                  </td>
                </tr>

                <tr class="text-center">
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    2
                  </td>
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    99po5qecq66
                  </td>
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>PTA Fee</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>3</div>
                  </td>

                  <td style="
                      color: RGBA(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>400,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>370,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>30,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>1</div>
                  </td>
                </tr>


                <tr class="text-center">
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    3
                  </td>
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    2qee6456rv7
                  </td>
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>Admission Fee</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>2</div>
                  </td>

                  <td style="
                      color: RGBA(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>20,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>18,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>2,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>3</div>
                  </td>
                </tr>
                <tr class="text-center">
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">4
                  </td>
                  <td class="" style="
                      color: #000000;
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    3edw345ef6w7
                  </td>
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>Uniform</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>2</div>
                  </td>

                  <td style="
                      color: RGBA(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>22,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>14,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>2,000</div>
                  </td>
                  <td style="
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                      vertical-align: middle;
                    ">
                    <div>2</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
        <b-modal size="xl" id="settlement_list" hide-footer>
            <settlement :my_modal="this.$bvModal" :Settlement="Settlement" />
        </b-modal>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import ReeconciliationGraph from "./ReeconciliationGraph";
import SettlementList from "./settlement";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/AppLayouts/Components/Pagination.vue";

export default {
  name: "Reeconciliation Graph",
  props: ["data"],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    Pagination,
    ReeconciliationGraph,
    "font-awesome-icon": FontAwesomeIcon,
    settlement: SettlementList,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      heading: "Settlement Reconciliation",
      subheading: "Manage Online Revenue",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      settlement_data: {},
    };
  },
  methods: {
        setCurrent(data) {
            this.settlement = data;
        },
        searchAnalytics() {
            this.fetchSettlementReconciliation(this.filter);
        },
        getNextPage(k) {
            this.fetchSettlementReconciliation(this.filter, k);
        },
        fetchSettlementReconciliation(filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("bursary.settlement.settlement-amount");
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.Settlement_data = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally((er) => {
                    this.loading = false;
                });
        },
        settlementSummary() {
            this.settlementDataLoading = true;
            axios
                .get(this.$route("bursary.generate.settlement_summary"))
                .then((res) => {
                    this.settlement_result = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally((er) => {
                    this.settlementDataLoading = false;
                });
        },

        fetchSettlementChartData() {
            this.Loading = true;

            axios
                .post(this.$route("bursary.generate.settlements.chart_data"), {
                    duration: this.duration,
                })
                .then((res) => {
                    this.settlementChart = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally((er) => {
                    this.Loading = false;
                });
        },
    },

  mounted: function () {
        this.fetchSettlementChartData();
        this.settlementSummary();
        this.fetchSettlementAmount();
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