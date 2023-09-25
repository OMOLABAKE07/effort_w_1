<template>
  <div>
    <div class="col-sm-12 mt-2">
      <stats :statistics="stats" :key="componentKey" />
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Transactions
        </div>

        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div v-if="userHasPermission('finance.voucher.create')">
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-voucher')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Payment Voucher</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Chart of Account</span>
              </div>
              <select v-model="filter.chart" class="form-control custom-select" @change="searchData">
                <option value="">All</option>
                <option v-for="chart in charts" :key="chart.id" :value="chart.id">{{chart.title}}</option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">From</span>
              </div>
              <input type="date" v-model="filter.from" class="form-control">
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">To</span>
              </div>
              <input type="date" v-model="filter.to" class="form-control" @change="searchData">
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input type="text" @keyup.enter="searchData" v-model="filter.search" class="form-control" placeholder="Search..."/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading
            :active="allTransactionLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="2%">#</th>
                <th width="10%">Voucher ID</th>
                <th>Chart of Account</th>
                <th width="22%">Bill / Purpose</th>
                <th>Amount (&#8358;)</th>
                <th>Balance (&#8358;)</th>
                <th>Date Created</th>
                <th>Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(trans, index) in transactions.data" :key="trans.id">
                <td>{{index+1}}</td>
                <td>{{trans.voucher_code}}</td>
                <td>{{trans.title}}</td>
                <td>{{trans.purpose}}</td>
                <td>{{trans.amount | toCurrency}}</td>
                <td>{{trans.balance | toCurrency}}</td>
                <td>{{trans.created_at | moment("DD/MM/YYYY, hh:mm a")}}</td>
                <td>
                    <div
                        class="mb-2 mr-2 badge badge-pill badge-info"
                        :class="{'badge-dark': trans.status == 'pending',
                                'badge-info': trans.status == 'approved',
                                'badge-danger': trans.status == 'declined' }"
                        >{{trans.status}}
                    </div>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="userHasPermission('finance.voucher.pay') && trans.balance != 0">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('pay-voucher'); setcurrentVoucher(trans)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Post Payment</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('finance.voucher.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-voucher'); setcurrentVoucher(trans)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit Voucher</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('finance.voucher.pay')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('view-history'); setcurrentVoucher(trans)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>View Payment History</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('finance.voucher.delete')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deleteVoucher(trans)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="transactions.data == ''" class="text-center">
                <td colspan="10" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Record Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="transactions.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>
    <!-- </div> -->

    <!-- Create New Voucher Modal  -->
    <b-modal size="md" id="create-voucher" hide-footer title="Create New Voucher">
      <Create
        :my_modal="this.$bvModal"
        @voucher-created="addCreated"
      />
    </b-modal>

    <!-- View Transaction Details  -->
    <b-modal
      size="lg"
      id="view-transaction"
      hide-footer
      :title="'View ' + this.currentVoucher.voucher_code + ' Transaction Details'"
    >
      <ViewTransaction
        :my_modal="this.$bvModal"
        :currentVoucher="currentVoucher"
      />
    </b-modal>

    <!-- Edit Voucher Details  -->
    <b-modal
      size="md"
      id="edit-voucher"
      hide-footer
      :title="'Edit Voucher ('+ currentVoucher.voucher_code +') Details'"
    >
      <EditVoucher
        :my_modal="this.$bvModal"
        @voucher-updated="addCreated"
        :currentvoucher="currentVoucher"
      />
    </b-modal>

    <!-- Make Payment Modal  -->
    <b-modal
      size="md"
      id="pay-voucher"
      hide-footer
      :title="'Pay for Voucher ('+ currentVoucher.voucher_code +')'"
    >
      <MakePayment
        :my_modal="this.$bvModal"
        @payment-success="addCreated"
        :currentvoucher="currentVoucher"
      />
    </b-modal>

    <!-- View Voucher Payment History Modal  -->
    <b-modal
      size="lg"
      id="view-history"
      hide-footer
      :title="'View Payment History for Voucher ('+ currentVoucher.voucher_code +')'"
    >
      <TransactionHistory
        :my_modal="this.$bvModal"
        @transaction-deleted="addCreated"
        :currentvoucher="currentVoucher"
      />
    </b-modal>
  </div>
</template>
<script>
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import Create from './Create';
import ViewTransaction from '@/components/App/Finance/PaymentVoucher/Partials/View-transaction';
import EditVoucher from './EditVoucher';
import MakePayment from './MakePayment';
import TransactionHistory from './TransactionHistory';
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
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    stats: Statistics,
    Create,
    ViewTransaction,
    EditVoucher,
    MakePayment,
    TransactionHistory
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Transactions Management",
    };
  },
  created() {
    this.fetchChartofAccount();
    this.getAllTransactions();
    this.getVoucherStats();
  },
  data() {
    return {
      allTransactionLoading: false,
      charts: {},
      transactions: {},
      filter: {
        chart: '',
        from: '',
        to: '',
        search: "",
      },
      currentVoucher: {},
      stats: [
        { heading: "Cash", user_type: "Payments", value: 0},
        { heading: "Card", user_type: "Payments", value: 0},
        { heading: "Transfer", user_type: "Payments", value: 0},
        { heading: "Cheque", user_type: "Payments", value: 0},
      ],
      componentKey: 0,
      currentPg: false
    };
  },
  methods: {
    getAllTransactions(filters = null, url = false){
      this.allTransactionLoading = true;
      let uri = url ? url : this.$route("finance.transactions.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.transactions = res.data;

          this.transactions.data.forEach(trans => {
            if (trans.vendor_mname == null) {
              Object.assign(trans, {
                vendorFullname: trans.vendor_lname + "  " + trans.vendor_fname,
              });
            } else if(trans.vendor_mname != null){
              Object.assign(trans, {
                vendorFullname:
                  trans.vendor_lname + "  " + trans.vendor_fname + "  " + trans.vendor_mname,
              });
            } else if (trans.created_mname == null){
              Object.assign(trans, {
                createdFullname: trans.created_lname + "  " + trans.created_fname,
              });
            } else if (trans.created_mname != null){
              Object.assign(trans, {
                createdFullname: trans.created_lname + "  " + trans.created_fname + "  " + trans.created_mname,
              });
            }
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Vouchers']), "error");
        })
        .finally(() => {
          this.allTransactionLoading = false;
        });
    },
    fetchChartofAccount(){
      this.allTransactionLoading = true;
      axios.post(this.$route('finance.transactions.chart-of-account'))
          .then((res) => {
              this.charts = res.data;
          })
          .catch((err) => {
              toastr["error"]("Unable to fetch Chart of Accounts", "Error");
          })
          .finally(() => {
              this.allTransactionLoading = false;
          })
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllTransactions(this.filter, k);
      this.currentPg = k
    },
    searchData() {
      this.getAllTransactions(this.filter);
      this.getVoucherStats(this.filter);
    },
    addCreated(data) {
      this.getAllTransactions(this.filter, this.currentPg);
      this.getVoucherStats(this.filter);
      this.componentKey += 1;
    },
    setcurrentVoucher(data) {
      this.currentVoucher = data;
    },
    getVoucherStats(filters = null, url = false) {
      axios
        let uri = url ? url : this.$route("finance.transactions.statistics");
        axios
          .post(uri, { filters: filters })
          .then((res) => {
            this.stats[0].value = res.data.data.cashPayment.length > 0 ? Number(res.data.data.cashPayment[0].total_amount).toLocaleString() : 0
            this.stats[1].value = res.data.data.cardPayment.length > 0 ? Number(res.data.data.cardPayment[0].total_amount).toLocaleString() : 0
            this.stats[2].value = res.data.data.transferPayment.length > 0 ? Number(res.data.data.transferPayment[0].total_amount).toLocaleString() : 0
            this.stats[3].value = res.data.data.chequePayment.length > 0 ? Number(res.data.data.chequePayment[0].total_amount).toLocaleString() : 0
          })
          .catch((err) => {
            toastr["error"]("Unable to fetch Voucher Statistics", "error");
          })
          .finally(() => {});
    },
    deleteVoucher(rec) {
      this.$swal({
        icon: "warning",
        title: "Delete Voucher",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        this.allTransactionLoading = true;
        if (result.value) {
          axios.post(this.$route('finance.transactions.delete_voucher'), rec)
            .then((res) => {
                this.allTransactionLoading = false;
                if(res.status == 280){
                    this.$swal("Error", res.data.data, "error");
                }else{
                  toastr["success"]("operation Successful", "success"); 
                }
                this.addCreated(rec)
                this.closeMe();
            })
            .catch((err) => {
                this.allTransactionLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.allTransactionLoading = false;
          }
      });
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  filters: {
      toCurrency(value) {
          return Number(value).toLocaleString() ;
      },
      // getBalance(expected, paid) {
      //   return Number(expected - paid);
      // }
  },
};
</script>

<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>