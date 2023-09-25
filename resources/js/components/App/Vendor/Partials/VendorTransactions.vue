<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Finance</li>
          <li class="breadcrumb-item active" aria-current="page">Vendors</li>
          <li class="breadcrumb-item active" aria-current="page">Vendor Transactions</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon pe-7s-wallet icon-gradient bg-plum-plate"></i>
            Vendor Transactions for {{transactions.data[0].vendor_lname}} {{transactions.data[0].vendor_fname}} 
            {{transactions.data[0].vendor_mname == null ? '' : transactions.data[0].vendor_mname}}&nbsp;
          <b-badge href="#" variant="info" id="vendorTransaction" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>

          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
            <button class="btn btn-info" @click="printTransaction"><i class="fa fa-print mr-3"></i>Print Transaction</button>
          </div>
        </div>
        <b-popover
          :target="'vendorTransaction'"
          :placement="'right'"
          title="Vendor Transactions Help"
          triggers="hover focus"
          :content="'View all Payments made to a single Vendor'"
        ></b-popover>
        <div class="card-body">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="col-sm-12 mt-2">
                <stats :statistics="stats" :key="componentKey" />
            </div>
            <div class="row mb-3 mt-2">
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
            <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="scroll-area-md">
                            <table
                                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                            >
                                <thead>
                                <tr>
                                    <th width="2%">#</th>
                                    <th width="10%">Voucher ID</th>
                                    <th>Chart of Account</th>
                                    <th width="20%">Bill / Purpose</th>
                                    <th>Amount Paid (&#8358;)</th>
                                    <th>Paid By</th>
                                    <th>Approved By</th>
                                    <th>Date Approved</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(trans, index) in transactions.data" :key="trans.id">
                                    <td>{{index+1}}</td>
                                    <td>{{trans.voucher_code}}</td>
                                    <td>{{trans.title}}</td>
                                    <td>{{trans.purpose}}</td>
                                    <td>{{trans.amount_paid | toCurrency}}</td>
                                    <td>{{trans.payer_lname}} {{trans.payer_fname}} {{trans.payer_mname == null ? '' : trans.payer_mname}}</td>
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

                        <vue-easy-print tableShow ref="easyPrint" style="display:none">
                            <div class="col-md-12 mb-4">
                                <printHeaderInfo />
                                <h5 class="text-center ">
                                    Voucher Payment Transactions for {{transactions.data[0].vendor_lname}} 
                                        {{transactions.data[0].vendor_fname}} 
                                        {{transactions.data[0].vendor_mname == null ? '' : transactions.data[0].vendor_mname}}
                                </h5>
                            </div>
                            <table
                                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                            >
                                <thead>
                                <tr>
                                    <th width="2%">#</th>
                                    <th width="10%">Voucher ID</th>
                                    <th>Chart of Account</th>
                                    <th width="20%">Bill / Purpose</th>
                                    <th>Amount Paid (&#8358;)</th>
                                    <th>Paid By</th>
                                    <th>Approved By</th>
                                    <th>Date Approved</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(trans, index) in transactions.data" :key="trans.id">
                                    <td>{{index+1}}</td>
                                    <td>{{trans.voucher_code}}</td>
                                    <td>{{trans.title}}</td>
                                    <td>{{trans.purpose}}</td>
                                    <td>{{trans.amount_paid | toCurrency}}</td>
                                    <td>{{trans.payer_lname}} {{trans.payer_fname}} {{trans.payer_mname == null ? '' : trans.payer_mname}}</td>
                                    <td>{{trans.approver_lname}} {{trans.approver_fname}} {{trans.approver_mname ==  null ? '' : trans.approver_mname}}</td>
                                    <td>{{trans.date_approved == null ? '-' : trans.date_approved | moment("DD/MM/YYYY, hh:mm a")}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </vue-easy-print>   
                    </div>
            </div>
        </div>
        <div class="text-right card-footer">
            <pagination :links="transactions.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import vueEasyPrint from "vue-easy-print";
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';


library.add(faTh);

export default {
    props: ['vendorId'],
    components: {
        Main,
        PageTitle,
        Pagination,
        VuePerfectScrollbar,
        VueElementLoading,
        'vue-easy-print' : vueEasyPrint,
        stats: Statistics,
        "font-awesome-icon": FontAwesomeIcon,
        PrintHeaderInfo
    },
    layout: (h, page) => h(Main, [page]),
    data(){
        return {
            heading: "Finance",
            subheading: "Vendor Transactions",
            icon: "pe-7s-note2 icon-gradient bg-tempting-azure",
            loading: false,
            my_modal: Object,
            charts: {},
            transactions: {},
            filter: {
                chart: '',
                from: '',
                to: '',
                search: "",
            },
            stats: [
                { heading: "Total", user_type: "Amount", value: 0},
                { heading: "Total", user_type: "Paid", value: 0},
                { heading: "Total", user_type: "Balance", value: 0},
                // { heading: "Cheque", user_type: "Payments", value: 0},
            ],
            componentKey: 0,
            currentPg: false
        }
    },

    methods: {
        getAllTransactions(filters = null, url = false){
            this.loading = true;
            let uri = url ? url : this.$route("vendor.transactions.fetch");
            axios
                .post(uri, { filters: filters, vendorId: this.vendorId })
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
                    swal("Error", this.getMessage("fetchError", ['Vendor Transactions']), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        fetchChartofAccount(){
            this.loading = true;
            axios.post(this.$route('finance.transactions.chart-of-account'))
                .then((res) => {
                    this.charts = res.data;
                })
                .catch((err) => {
                    toastr["error"]("Unable to fetch Chart of Accounts", "Error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        // method to get the next page of items
        getNextPage(k) {
            this.getAllTransactions(this.filter, k);
            this.currentPg = k
        },
        searchData() {
            this.getAllTransactions(this.filter);
            this.getVendorStats(this.filter);
        },
        getVendorStats(filters = null, url = false) {
            axios
                let uri = url ? url : this.$route("vendor.transactions.statistics");
                axios
                .post(uri, { filters: filters, vendorId: this.vendorId })
                .then((res) => {
                    this.stats[0].value = res.data.data.totalAmount.length > 0 ? Number(res.data.data.totalAmount[0].total_amount).toLocaleString() : 0
                    this.stats[1].value = res.data.data.paidAmount.length > 0 ? Number(res.data.data.paidAmount[0].paid_amount).toLocaleString() : 0
                    this.stats[2].value = res.data.data.paidAmount.length > 0 && res.data.data.totalAmount.length  ?
                                            Number(res.data.data.totalAmount[0].total_amount - res.data.data.paidAmount[0].paid_amount).toLocaleString() : 0
                    //this.stats[3].value = res.data.data.chequePayment.length > 0 ? Number(res.data.data.chequePayment[0].total_amount).toLocaleString() : 0
                })
                .catch((err) => {
                    toastr["error"]("Unable to fetch Vendor Transactions Statistics", "error");
                })
                .finally(() => {});
        },
        printTransaction(){
            this.$refs.easyPrint.print();
        },
        closeMe(param) {
            this.$bvModal.hide(param);
        },
    },
    created() {
        this.fetchChartofAccount();
        this.getAllTransactions();
        this.getVendorStats();
    },
    filters: {
      toCurrency(value) {
          return Number(value).toLocaleString() ;
      },
      // getBalance(expected, paid) {
      //   return Number(expected - paid);
      // }
    }
};
</script>
<style scoped>
</style>
