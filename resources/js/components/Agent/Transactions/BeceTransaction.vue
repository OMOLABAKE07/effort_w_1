<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                    <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    >
                        <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                        Bece Transactions
                    </div>
                </div>  
                
                <div class="card-body"> 
                    
                    <div class="col-md-12">
                      <div class="row">
                          <div class="col-md-4 col-12 mb-3">
                            
                          </div>
                          <div class="col-md-4 col-12 mb-3">
                            
                          </div>
                          <div class="col-md-4 col-12 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                  <h5>
                                      <span style="font-size: 2rem" class="font-weight-bold">₦{{transactions_sum.bece_transactions_data?transactions_sum.bece_transactions_data.toLocaleString()+".00":"0.00"}}</span
                                      ><br />Total Amount 
                                  </h5>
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
                                <th width="15%">Bulk Amount Paid</th>
                                <th width="15%">Total Payee</th>
                                <th width="15%">Date/Time</th>
                                <th width="15%">Transaction Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                              <tr v-for="(bc, index) in transactions.data" :key="bc.id">
                                <td>{{ index + 1 }}</td>
                                <td>{{bc.tenant.tenant_name}}</td>
                                <td class="text-center">₦ {{bc.total_paid}}</td>
                                <td class="text-center">{{bc.total_payees}}</td>
                                <td class="text-center">{{bc.trans_date}}</td>
                                <td class="text-center">
                                  <div
                                    class=" badge badge-pill badge-success ">
                                    {{bc.trans_status}}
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
                                          type="button"
                                          tabindex="0"
                                          class="dropdown-item"
                                          @click="$bvModal.show('bece-transaction-breakdown');bc_data=bc"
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
                  
                </div>

                <div class="d-block text-right card-footer">
                  <pagination
                    :links="transactions.links"
                    v-on:fetchDataFrom="getNextPage($event)"
                  ></pagination>
                </div>
            </div>
        </div>
        <!-- Edit Plan modal  -->
      <b-modal id="bece-transaction-breakdown" hide-footer :title="'Update'">
        <BeceTransactionBreakdown :my_modal="this.$bvModal" :bc="bc_data"/>
      </b-modal>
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
import Trend from 'vuetrend';
import Tabs from 'vue-tabs-with-active-line';
import BeceTransactionBreakdown from './BeceTransactionBreakdown.vue'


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
const TABS = [{
      title: 'Subscription',
      value: 'tab1',
    }, {
      title: 'Change Of Data',
      value: 'tab2',
    }, {
      title: 'BECE',
      value: 'tab3',
    }
  ];
export default {
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    'trend': Trend,
    Spinner,
    VueElementLoading,
    Tabs,
    Spinner,
    BeceTransactionBreakdown,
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
        transactions:"",
        transactions_sum:"",
        bc_data:{}
    };
  },

  methods: {

    getNextPage(k) {
      this.getAllTransactions(this.filter, k);
    },

     getAllTransactions(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.$route("agent.get_bece_transactions_details");
         axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.transactions = res.data;
          console.log(this.transactions);
        })
        .catch((err) => {
          swal("Error", "Unable to fetch transaction record");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAllTransactionsSum(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.$route("agent.get_bece_transactions_details_sum");
         axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.transactions_sum = res.data;
          // console.log(this.transactions_sum);
        })
        .catch((err) => {
          swal("Error", "Unable to fetch transaction record");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    reload(){
      this.getAllTransactions();
    }

  },
  mounted: function () {
    this.reload();
    this.getAllTransactionsSum()
  //  this.getAllTransactions
  },

};
</script>

<style scoped>
</style>
