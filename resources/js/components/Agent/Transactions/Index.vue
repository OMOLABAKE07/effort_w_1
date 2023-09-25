<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <tabs
      v-if="$page.auth.user.access_level == 1"
      :tabs="tabs"
      :currentTab="currentTab"
      :wrapper-class="'body-tabs shadow-tabs'"
      :tab-class="'tab-item'"
      :tab-active-class="'tab-item-active'"
      :line-class="'tab-item-line'"
      @onClick="handleClick"
    />
    <div class="content">
      <div v-if="currentTab === 'tab1'">
        <div class="row">
          <div class="col-sm-12">
            <div class="card-hover-shadow-2x mb-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i
                    class="header-icon lnr-list icon-gradient bg-amy-crisp"
                  ></i>
                  Subscription Transactionsnnnnn
                </div>

                <!-- <div
                            class="btn-actions-pane-right text-capitalize actions-icon-btn"
                        >
                            <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                            v-if="$page.auth.user.access_level != 3"
                            >
                            <span slot="button-content">
                                <font-awesome-icon icon="th" />
                            </span>
                            <div>
                                <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="agentHasPermission('add_agent')"
                                @click="$bvModal.show('create-agent')"
                                >
                                <i class="dropdown-icon lnr-file-empty"></i>
                                <span>Register Agent</span>
                                </button>
                            </div>
                            </b-dropdown>
                        </div> -->
              </div>

              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Session</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filter.sessionId"
                        @change="requery()"
                      >
                        <option value="">-- Select Session --</option>
                        <option
                          v-for="ses in sessions"
                          :key="ses.id"
                          :value="ses.id"
                        >
                          {{ ses.sesname }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Term</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filter.termId"
                        @change="requery()"
                      >
                        <option value="">-- Select Term --</option>
                        <option
                          v-for="ter in terms"
                          :key="ter.id"
                          :value="ter.id"
                        >
                          {{ ter.term_name }}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Search Filter</span>
                      </div>
                      <input
                        type="text"
                        v-model="search"
                        class="form-control"
                        placeholder="School Name, Active Plan, Amount Paid"
                      />
                    </div>
                  </div>

                  <div class="col-md-2 mb-2">
                    <button
                      class="btn btn-success px-2 text-white"
                      style="font-size: 12px; font-weight: 700"
                      @click="searchData"
                    >
                      Search Sunscription
                    </button>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-3 col-12 mb-3">
                    <div
                      class="card text-center"
                      v-for="comm in commisisons"
                      :key="comm.id"
                      :value="comm.id"
                    >
                      <div class="card-body">
                        <span>
                          <span
                            style="font-size: 2rem"
                            class="font-weight-bold"
                            v-if="comm.level1_commission !== '0'"
                            >{{ comm.level1_commission }}</span
                          ><br />
                          <span
                            style="font-size: 2rem"
                            class="font-weight-bold"
                            v-if="comm.level2_commission !== '0'"
                            >{{ comm.level2_commission }}</span
                          ><br />
                          <span
                            style="font-size: 2rem"
                            class="font-weight-bold"
                            v-if="comm.level3_commission !== '0'"
                            >{{ comm.level3_commission }}</span
                          ><br />
                          <span>{{ comm.display_name }}</span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="scroll-area-lg">
                  <div class="table-responsive-sm">
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <table class="table table-sm table-bordered table-hover">
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <th>School</th>
                          <th>Active Plan</th>
                          <th>Amount Paid (&#8358;)</th>
                          <th>My Commission (&#8358;)</th>
                          <th v-if="$page.auth.user.access_level == 1">
                            Action
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr
                          v-for="(tx, index) in transactions.data"
                          :key="tx.id"
                        >
                          <th scope="row">{{ index + 1 }}</th>
                          <td>{{ tx.tenant_name }}</td>
                          <td>{{ tx.display_name }}</td>
                          <td>{{ tx.amount | toNumber }}</td>
                          <td v-if="$page.auth.user.access_level == 1">
                            {{ tx.level1_commission | toNumber }}
                          </td>
                          <td v-if="$page.auth.user.access_level == 2">
                            {{ tx.level2_commission | toNumber }}
                          </td>
                          <td v-if="$page.auth.user.access_level == 3">
                            {{ tx.level3_commission | toNumber }}
                          </td>
                          <td v-if="$page.auth.user.access_level == 1">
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
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                  >
                                    View Transaction Breakdown
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <div class="d-block text-right card-footer">
                <pagination
                  :links="transactions.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-if="currentTab === 'tab2'">
      <BeceTransaction />
    </div>

    <div v-if="currentTab === 'tab3'">
      <ChangeOfDataTransaction />
    </div>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import Tabs from "vue-tabs-with-active-line";
import BeceTransaction from "./BeceTransaction.vue";
import ChangeOfDataTransaction from "./ChangeOfDataTransaction.vue";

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
const TABS = [
  {
    title: "Subscription",
    value: "tab1",
  },
  {
    title: "BECE",
    value: "tab2",
  },
  {
    title: "Change Of Data",
    value: "tab3",
  },
];
export default {
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    VueElementLoading,
    Tabs,
    Spinner,
    BeceTransaction,
    ChangeOfDataTransaction,
  },
  metaInfo() {
    return {
      title: "EDUTAMS -Subscription Transaction Details",
    };
  },
  layout: (h, page) => h(Main, [page]),
  props: {},
  data: function () {
    return {
      loading: false,
      heading: "Transaction Details",
      subheading: "View all transaction details",
      icon: "pe-7s-users icon-gradient bg-tempting-azure",
      current_agent: "",
      search: "",
      transactions: { data: [] },
      agent_name: "",
      amount: 0,
      basic: 0,
      basicPlus: 0,
      basicPlusPlus: 0,
      filter: {
        sessionId: "",
        termId: "",
      },
      filters: {
        name: { value: "", keys: [module.name] },
      },
      sessions: {},
      terms: {},
      tabs: TABS,
      currentTab: "tab1",
      commisisons: [],
    };
  },

  methods: {
    handleClick(newTab) {
      this.currentTab = newTab;
    },

    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
      if (tab == "3") {
        this.currentTab = newTab;
      }
    },

    setCurrent(agent) {
      this.current_agent = agent;
      this.agent_name = agent.org_name;
    },
    closeMe() {
      this.my_modal.hide("create-agent");
    },

    requery() {
      this.getAllTransactions(this.filter);
      this.getAllTransactionSum(this.filter);
    },

    getNextPage(k) {
      this.getAllTransactions(this.filter, k);
    },
    getSession() {
      // this.attendanceLoading = true;
      axios
        .get("/agent/sessions/")
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          // this.attendanceLoading = false;
        });
    },
    getTerm() {
      // this.attendanceLoading = true;
      axios
        .get("/agent/terms/")
        .then((res) => {
          this.terms = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          // this.attendanceLoading = false;
        });
    },
    getAllTransactionSum(filters = null, url = false) {
      this.basic = 0;
      this.basicPlus = 0;
      this.basicPlusPlus = 0;
      this.amount = 0;

      this.loading = true;
      let uri = url
        ? url
        : this.$route("agent.get-subscription-transaction-sum");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.commisisons = res.data;
          // console.log(this.commisisons,222222);
        })
        // .then((res) => {
        //   res.data

        //   .forEach((ele) => {
        //     if (ele.display_name == "Basic") {
        //       if (this.$page.auth.user.access_level == 1)
        //         this.basic += Number(ele.level1_commission);
        //       if (this.$page.auth.user.access_level == 2)
        //         this.basic += Number(ele.level2_commission);
        //       if (this.$page.auth.user.access_level == 3)
        //         this.basic += Number(ele.level3_commission);
        //     }
        //     if (ele.display_name == "Basic +") {
        //       if (this.$page.auth.user.access_level == 1)
        //         this.basicPlus += Number(ele.level1_commission);
        //       if (this.$page.auth.user.access_level == 2)
        //         this.basicPlus += Number(ele.level2_commission);
        //       if (this.$page.auth.user.access_level == 3)
        //         this.basicPlus += Number(ele.level3_commission);
        //     }

        //     if (ele.display_name == "Basic ++") {
        //       if (this.$page.auth.user.access_level == 1)
        //         this.basicPlusPlus += Number(ele.level1_commission);
        //       if (this.$page.auth.user.access_level == 2)
        //         this.basicPlusPlus += Number(ele.level2_commission);
        //       if (this.$page.auth.user.access_level == 3)
        //         this.basicPlusPlus += Number(ele.level3_commission);
        //     }

        //     // level commission for total
        //     if (this.$page.auth.user.access_level == 1)
        //       this.amount += Number(ele.level1_commission);
        //     if (this.$page.auth.user.access_level == 2)
        //       this.amount += Number(ele.level2_commission);
        //     if (this.$page.auth.user.access_level == 3)
        //       this.amount += Number(ele.level3_commission);
        //   }
        //   );
        // })
        .catch((err) => {
          swal("Error", "Unable to fetch transaction record");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllTransactions(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.$route("agent.get-subscription-transaction-details");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.transactions = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch transaction record");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    searchData() {
      this.filter.search = this.search;
      this.getAllTransactions(this.filter);
    },
  },
  filters: {
    toNumber(value) {
      return Number(value).toLocaleString();
    },
  },
  mounted: function () {
    this.getSession();
    this.getTerm();
    this.getAllTransactions(this.filter);
    this.getAllTransactionSum(this.filter);
  },
  beforeCreate() {
    axios
      .get(this.$route("agent.terms"))
      .then((res) => {
        this.filter.termId = res.data[0].id;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active week", "error");
      })
      .finally(() => {
        // this.simpleLoading = false;
      });

    axios
      .get(this.$route("agent.get_sessions"))
      .then((res) => {
        this.filter.sessionId = res.data[0].id;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active week", "error");
      })
      .finally(() => {
        // this.simpleLoading = false;
      });
  },
};
</script>

<style scoped>
</style>
