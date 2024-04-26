<template>
  <div>

    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
            Online Transactions &nbsp;
            <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="sche" :placement="'right'" title="Payment Schedule" triggers="hover focus"
              :content="'Allows you to check all online transactions made'">
            </b-popover>
          </div>
          <!-- <div class="btn-actions-pane-right">
              <button class="btn btn-md btn-focus float-right" type="button" @click="$bvModal.show('add-paynamet')">
                <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                  <span>Add Payment Name</span>
              </button>
            </div> -->
        </div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-body">
          <div class="row mt-3 ">
            <div class="col-md-9">
              <div class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-0 pr-0">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Duration</span>
                  </div>
                  <select class="form-control custom-select" v-model="duration" @change="fetchTransactionsChartData">
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                  </select>
                </div>
              </div>

              <b-card title="Online Transactions" class="main-card  shadow-md mb-2">

                <ColumnExample v-if="transactionsChart != ''" :chartData="transactionsChart" :key="transactionsChart" />
              </b-card>
            </div>

            <div class="col-md-3 ">
              <div class="row text-center pl-5 pr-5">
                <div class="col-md-12 mb-3" style="font-weight:800;">
                  <h4><b>Transaction Values</b></h4>
                </div>
                <VueElementLoading :active="transactionValueLoading" spinner="line-scale" color="var(--primary)" />
                <div class=" col-md-12 mb-4  p-3" style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);">
                  <div style="font-weight: 700; font-size: 12px;"><i>Today:</i></div>
                  <div style="font-weight: 700; font-size: 21px;" class="text-success">
                    &#8358; {{ Number(transactionValueData.today_total).toLocaleString() }}
                  </div>
                </div>
                <div class=" col-md-12 mb-4 p-4" style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Week:</i></div>
                  <div style="font-weight: 700; font-size: 21px;" class="text-success">
                    &#8358; {{ Number(transactionValueData.this_week_total).toLocaleString() }}
                  </div>
                </div>
                <div class=" col-md-12 mb-4 p-4" style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Month:</i></div>
                  <div style="font-weight: 700; font-size: 21px;" class="text-success">
                    &#8358; {{ Number(transactionValueData.this_month_total).toLocaleString() }}
                  </div>
                </div>
                <div class="col-md-12 p-4" style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Year:</i></div>
                  <div style="font-weight: 700; font-size: 21px;" class="text-success">
                    &#8358; {{ Number(transactionValueData.this_year_total).toLocaleString() }}
                  </div>
                </div>
              </div>

            </div>
          </div>


          <div class="row mt-4 ">
            <div class="col-md-12">
              <div class="row mt-3">

                <div class=" col-md-2 d-flex flex-column mb-3">
                  <div style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                  <input type="date" class="form-control" v-model="filter.from">
                </div>
                <div class=" col-md-2 d-flex flex-column mb-3">
                  <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                  <input type="date" class="form-control" v-model="filter.to">
                </div>
                <div class=" col-md-4 d-flex flex-column mb-3">
                  <input type="text" class="form-control" placeholder="Name or ID" v-model="filter.search" />
                </div>
                <div class=" col-md-2 d-flex flex-column mb-3">
                  <button class="btn btn-sm btn-alternate" style=" cursor: pointer;" @click="clearAll">Clear
                    Fields</button>
                </div>


                <!-- <div class="col-md-2">
                  <input type="text" class="form-control" placeholder="Name or ID">
                </div> -->
                <div class="col-md-2 col-sm-12 btn-large mb-3 d-flex justify-content-center">
                  <button v-if="Selectedfilters" class="btn btn-large btn-success"
                    @click="searchAnalytics(filter.from, filter.to)" style=" font-size: 18px;">
                    Search
                  </button>
                </div>
              </div>
            </div>

          </div>

          <div class="mt-2 settlement">

            <div class="alert alert-warning text-center" v-if="!filter.from ||
        !filter.to
        ">
              <i class=""></i>
              <b>Select the "From" and "To" filters to search your desired transaction.</b>
            </div>

            <div v-else>

              <table class="table table-lg table-striped table-bordered table-hover table-responsive-sm">
                <thead>
                  <tr class="sticky-top bg-white">
                    <th width="1%">#</th>
                    <th w class="text-center align-middle">
                      Transaction ID
                    </th>
                    <th w class="text-center align-middle">
                      Name
                    </th>
                    <th w class="text-center align-middle">
                      Payment Description
                    </th>
                    <th w class="text-center align-middle">
                      Amount
                    </th>
                    <th w class="text-center align-middle">
                      Payment Type
                    </th>
                    <th w class="text-center align-middle">
                      Transaction Date
                    </th>
                    <th w class="text-center align-middle">
                      Status
                    </th>
                    <th w class="text-center align-middle">
                      Action
                    </th>


                  </tr>



                  <tr v-for="(data, index) in onlineTransactionData.data" :key="index">
                    <td>{{ index + 1 }}</td>
                    <td>{{ data.bulk_orderid }} </td>
                    <td class="text-center">{{ data.name }}</td>
                    <td class="text-center">{{ data.description }}</td>
                    <td class="text-center">{{ data.amount_paid }}</td>
                    <td class="text-center">{{ data.payment_type }}</td>
                    <td class="text-center">{{ data.trans_date }}</td>
                    <td class="text-center">
                      <div class="badge" :class="{
        'badge-warning': data.status == 'PENDING',
        'badge-danger': data.status == 'DECLINED',
        'badge-success': data.status == 'APPROVED',
      }">
                        {{ data.status }}
                      </div>

                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Print Receipt
                          </inertia-link>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Check Status
                          </inertia-link>


                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </thead>
                <tbody>
                  <!-- Add your table rows here -->
                </tbody>
              </table>
              <div v-if="onlineTransactionData.data != ''" class="card-footer">
                <pagination :links="onlineTransactionData.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
              </div>
            </div>


            <div class="mt-5 settlement" v-if="onlineTransactionData.data != ''">
              <table class="table table-lg table-striped table-bordered table-hover table-responsive-sm">
                <thead>
                  <tr class="sticky-top bg-white">
                    <th width="1%">#</th>
                    <th w class="text-center align-middle">
                      Transaction ID
                    </th>
                    <th w class="text-center align-middle">
                      Name
                    </th>
                    <th w class="text-center align-middle">
                      Payment Description
                    </th>
                    <th w class="text-center align-middle">
                      Amount
                    </th>
                    <th w class="text-center align-middle">
                      Payment Type
                    </th>
                    <th w class="text-center align-middle">
                      Transaction Date
                    </th>
                    <th w class="text-center align-middle">
                      Status
                    </th>
                    <th w class="text-center align-middle">
                      Action
                    </th>


                  </tr>



                  <tr v-for="(data, index) in onlineTransactionData.data" :key="index">
                    <td>{{ index + 1 }}</td>
                    <td>{{ data.bulk_orderid }} </td>
                    <td class="text-center">{{ data.name }}</td>
                    <td class="text-center">{{ data.description }}</td>
                    <td class="text-center">{{ data.amount_paid }}</td>
                    <td class="text-center">{{ data.payment_type }}</td>
                    <td class="text-center">{{ data.trans_date }}</td>
                    <td class="text-center">
                      <div class="badge" :class="{
        'badge-warning': data.status == 'PENDING',
        'badge-danger': data.status == 'DECLINED',
        'badge-success': data.status == 'APPROVED',
      }">
                        {{ data.status }}
                      </div>

                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <a target="_blank"
                            :href="'/bursary/print/receipt?id=' + data.orderid + '&user_id=' + data.user_id + '&stid=' + data.session_term_id"
                            tabindex="0" class="dropdown-item" v-if="data.status == 'APPROVED'">
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>View Reciept</span>
                          </a>
                          <button type="button" tabindex="0" class="dropdown-item" @click="updateStatus(data.id);"
                            v-if="data.status != 'APPROVED'">
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Check Status
                          </button>


                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </thead>
                <tbody>
                  <!-- Add your table rows here -->
                </tbody>
              </table>
              <div class="card-footer">
                <pagination :links="onlineTransactionData.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
              </div>
            </div>
            <div>
              <div class="alert alert-info text-center">
                <h4>No record found</h4>
              </div>
            </div>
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
// import Pagination from "@/AppLayouts/Components/Pagination";
import ColumnExample from './ColumnExample'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import toastr from "toastr";

import axios from "axios";



export default {
  name: "OnlineTransactions",
  props: ["data", 'userId'],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    Pagination,
    ColumnExample,
    "font-awesome-icon": FontAwesomeIcon,

  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      heading: "Online Transactions",
      // subheading:"Manage Online Settlements",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      settlement_data: {},
      subheading: "",
      onlineTransactionData: {},
      filter: {
        from: '',
        to: '',
        search: '',
        userId: ''
      },
      transactionValueData: {},
      duration: 'week',
      transactionsChart: {},
      transactionValueLoading: true,
    };
  },
  metaInfo() {
    return {
      title: "Online Transactions - EDUTAMS"
    };
  },
  methods: {

    clearFrom() {
      this.filter.from = '';
    },
    clearAll() {
      this.filter.to = '';
      this.filter.from = '';
      this.filter.search = '';
    },


    searchAnalytics(from, to) {

      if (from == "" || to == "") {
        toastr["warning"]("Kindly select the From and To filters", "Warning");
        return
      }
      else {
        this.getAnalytic(this.filter)
      }
    },
    fetchTransactionsChartData() {
      this.loading = true;
      axios
        .post(this.$route("bursary.online_transactions2.transaction_transactions.fetch"), { duration: this.duration })
        .then((res) => {
          this.transactionsChart = res.data;
        })
        .finally(() => this.loading = false)
    },
    getNextPage(k) {
      this.getAnalytic(this.filter, k);
    },
    getAnalytic(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("bursary.online_transactions2.analytics.fetch")
      this.loading = true;
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.onlineTransactionData = res.data;
        })
        .catch((err) => {

        })
        .finally(() => {
          this.loading = false;
        });
    },

    transactionValues(url = false) {
      let uri = url ? url : this.$route("bursary.online_transactions2.transaction_values.fetch")
      this.transactionValueLoading = true;
      axios
        .get(uri,)
        .then((res) => {
          this.transactionValueData = res.data;
        })
        .catch((err) => {

        })
        .finally(() => {
          this.transactionValueLoading = false;
        });
    },

    updateStatus(id) {
      this.loading = true;
      axios
        .get("/bursary/check/status?id=" + id)
        .then((res) => {
          this.getAnalytic(this.filter);
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },

  computed: {
    Selectedfilters() {
      return (
        this.filter.from ||
        this.filter.to
      );
    },
  },


  mounted() {
    this.filter.userId = this.userId
    this.getAnalytic(this.filter),
      this.transactionValues()
  },

  created() {
    this.fetchTransactionsChartData();
  }
};
</script>

<style scoped>
.form-control::placeholder {
  /* font-style: italic; */
  font-family: Arial, sans-serif;
  /* Change to your desired font */
  font-size: 13px;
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
  /* font-style: italic; */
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