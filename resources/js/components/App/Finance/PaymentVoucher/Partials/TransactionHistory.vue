<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
      <!-- <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Voucher Transaction History
        </div> 
      </div>-->
      <div class="card-body">
        <div class="scroll-area-md">
          <VueElementLoading
            :active="transactionHistoryLoading"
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
                <th>Amount Paid (&#8358;)</th>
                <th>Paid To</th>
                <th>Method</th>
                <th>Approved By</th>
                <th>Date Approved</th>
                <th>Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(trans, index) in transactions" :key="trans.id">
                <td>{{index+1}}</td>
                <td>{{trans.voucher_code}}</td>
                <td>{{trans.amount_paid | toCurrency}}</td>
                <td>{{trans.vendor_lname}} {{trans.vendor_fname}} {{trans.vendor_mname == null ? '' : trans.vendor_mname}}</td>
                <td>{{trans.payment_method}}</td>
                <td>{{trans.approver_lname}} {{trans.approver_fname}} {{trans.approver_mname ==  null ? '' : trans.approver_mname}}</td>
                <td>{{trans.date_approved == null ? '-' : trans.date_approved | moment("DD/MM/YYYY, hh:mm a")}}</td>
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
                      <div v-if="userHasPermission('finance.voucher.pay')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deletePayment(trans)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="transactions == ''" class="text-center">
                <td colspan="10" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Record Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <vue-easy-print tableShow ref="easyPrint" style="display:none">
          <div class="row mb-3">
            <div class="col-md-12 mb-3">
              <printHeaderInfo />
              <h5 class="text-center ">Voucher Payment Transactions</h5>
            </div>
          </div>
          <div class="col-12">
            <table
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
              <thead>
                <tr>
                  <th width="2%">#</th>
                  <th width="10%">Voucher ID</th>
                  <th>Amount Paid (&#8358;)</th>
                  <th>Paid To</th>
                  <th>Method</th>
                  <th>Approved By</th>
                  <th>Date Approved</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(trans, index) in transactions" :key="trans.id">
                  <td>{{index+1}}</td>
                  <td>{{trans.voucher_code}}</td>
                  <td>{{trans.amount_paid | toCurrency}}</td>
                  <td>{{trans.vendor_lname}} {{trans.vendor_fname}} {{trans.vendor_mname == null ? '' : trans.vendor_mname}}</td>
                  <td>{{trans.payment_method}}</td>
                  <td>{{trans.approver_lname}} {{trans.approver_fname}} {{trans.approver_mname ==  null ? '' : trans.approver_mname}}</td>
                  <td>{{trans.date_approved == null ? '-' : trans.date_approved | moment("DD/MM/YYYY, hh:mm a")}}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </vue-easy-print>
      </div>
      <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="button" class="btn btn-alternate" @click="printTransaction">Print</button>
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
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
import vueEasyPrint from "vue-easy-print";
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
  props: {
    my_modal: Object,
    currentvoucher: Object
  },
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    'vue-easy-print' : vueEasyPrint,
    PrintHeaderInfo
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Transactions History View",
    };
  },
  mounted() {
    this.getAllTransactions();
  },
  data() {
    return {
      transactionHistoryLoading: false,
      charts: {},
      transactions: {},
      filter: {
        from: '',
        to: '',
        search: ""
      },
      currentVoucher: {},
      currentPg: false
    };
  },
  methods: {
    getAllTransactions(filters = null, url = false){
      this.transactionHistoryLoading = true;
      let uri = url ? url : this.$route("finance.transactions.history");
      axios
        .post(uri, { 
            voucherId: this.currentvoucher.id,
            filters: filters 
        })
        .then((res) => {
          this.transactions = res.data;

          this.transactions.forEach(trans => {
            if (trans.payer_mname == null) {
              Object.assign(trans, {
                payerFullname: trans.payer_lname + "  " + trans.payer_fname,
              });
            } else if(trans.payer_mname != null){
              Object.assign(trans, {
                payerFullname:
                  trans.payer_lname + "  " + trans.payer_fname + "  " + trans.payer_mname,
              });
            } else if (approver_mname == null){
              Object.assign(trans, {
                approverFullname: approver_lname + "  " + approver_fname,
              });
            } else if (approver_mname != null){
              Object.assign(trans, {
                approverFullname: approver_lname + "  " + approver_fname + "  " + approver_mname,
              });
            }
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Payment Transactions']), "error");
        })
        .finally(() => {
          this.transactionHistoryLoading = false;
        });
    },
    searchData() {
      this.getAllTransactions(this.filter);
    },
    addCreated(data) {
      this.getAllTransactions(this.filter, this.currentPg);
    },
    setcurrentVoucher(data) {
      this.currentVoucher = data;
    },
    deletePayment(rec) {
      this.$swal({
        icon: "warning",
        title: "Delete Voucher Payment",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.transactionHistoryLoading = true;
          axios.post(this.$route('finance.transactions.history.delete'), rec)
            .then(({ data }) => {
                this.transactionHistoryLoading = false;
                this.$emit('transaction-deleted', data);
                // if(data[0]){
                //     this.$swal("Error", data[0], "error");
                // }else{
                  toastr["success"]("operation Successful", "success"); 
                //}
                this.addCreated(rec);
            })
            .catch((err) => {
                this.transactionHistoryLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.transactionHistoryLoading = false;
          }
      });
    },
    closeMe() {
      this.$bvModal.hide('view-history');
    },
    printTransaction(){
        this.$refs.easyPrint.print();
    },
  },
  filters: {
      toCurrency(value) {
          return Number(value).toLocaleString() ;
      }
  },
};
</script>

<style scoped>
  @media Print{
    
  }
</style>