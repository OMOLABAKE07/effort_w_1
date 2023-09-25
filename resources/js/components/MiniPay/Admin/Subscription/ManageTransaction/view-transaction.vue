<template>
    <div>
       <div class="main-card mb-3 mt-3 card">
                    <VueElementLoading :active="transLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header-tab card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Transactions
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-border mb-3 border-primary">
                           <div class="alert alert-info" v-if="trans.length == 0">
                             <h3>You do not have any transactions yet.</h3>
                           </div>
                            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="trans.length != 0">
                                    <thead>
                                        <th>#</th>
                                        <th>Transaction Id</th>
                                        <th>Payment Description</th>
                                        <th>Amount (&#8358;)</th>
                                        <th>Transaction Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(txn,index) in transactions.data" :key = "txn.id">
                                            <td>{{index+1}}</td>
                                            <td>{{txn.trans_id}}</td>
                                            <td>{{txn.name}} Plan ({{txn.data | getLimit}} Students)| {{txn.sesname}}-{{txn.term_name}}</td>
                                            <td>
                                                {{txn.amount | toNumber}}
                                            </td>
                                            <td>
                                               {{txn.trans_date}}
                                            </td>
                                            <td>
                                                <div
                                                class="mb-2 mr-2 badge badge-pill"
                                                :class="{'badge-success': txn.trans_status == 'approved','badge-warning': txn.trans_status == 'pending',
                                                        'badge-danger': txn.trans_status == 'declined' }"
                                                >{{txn.trans_status}}</div>
                                            </td>
                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                        <span slot="button-content">
                                                        <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div>
                                                            <button
                                                                type="button"
                                                                tabindex="0"
                                                                class="dropdown-item"
                                                                @click = "updateStatus(txn.trans_id)"
                                                            >
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Update Status</span>
                                                            </button>
                                                        </div>
                                                        <div v-if="txn.trans_status == 'approved'">
                                                            <button
                                                                type="submit"
                                                                tabindex="0"
                                                                class="dropdown-item"
                                                                @click="$bvModal.show('view-receipt'); setCurrent(txn)"
                                                            >
                                                                <i class="pe-7s-print icon-gradient bg-happy-itmeo mr-2"></i>
                                                                <span>Print Receipt</span>
                                                            </button>
                                                        </div>
                                                    </b-dropdown>
                                                </div>
                                            </td>
                                     </tr>
                        </tbody>
                    </table>
               </div>
                <div class="card-footer">
                  <pagination :links="transactions.links" @fetchDataFrom="getNextPage($event)"></pagination>
              </div>
            </div>
        </div>

        <!-- View Receipt Modal  -->
      <b-modal size="lg" id="view-receipt" hide-footer :title="'View Transaction (' + this.currentTransaction.trans_id + ') Receipt'">
        <viewReceipt :my_modal="this.$bvModal" :currentTransaction="currentTransaction"/>
      </b-modal>
    </div>
</template>

<script>
import Vue from 'vue'
import toastr from "toastr";
import Main from "@/AModularLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import Pagination from "@/AModularLayouts/Components/Pagination.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import viewReceipt from './view-receipt'

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    // my_modal: Object,
    subSchoolId:Number,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    Pagination,
    viewReceipt
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    transLoading: false,
    transactions: {},
    trans:{},
    pay: new Form({
      sub_id: "" ,
      amount: "",
      sub_school: "",
      discount: ""
      }),
      currentTransaction: {}
  }),
 filters: {
    getLimit(value) {
        var limit = JSON.parse(value);
        return limit.students_limit;
    },
    toNumber(value) {
      return Number(value).toLocaleString();
    },
 },
  methods: {
     getTransaction(url = false) {
       this.transLoading = true;
       let uri = url ? url : this.$route("app.subscription_transaction.get");
      axios
        .get(uri)
        .then((res) => {
          this.transactions = res.data;
          this.trans = this.transactions.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch transactions", "error");
        })
        .finally(() => {
          this.transLoading = false;
        });
    },
    getNextPage(k) {
      this.getTransaction(k);
    },
    updateStatus(id){
      this.transLoading = true;
      axios
        .get("/subscription_transaction/check/status?id="+id)
        .then((res) => {
          this.getTransaction();
        })
        .catch((err) => {
            // swal("Error", err.response.data.message, "error");
         })
        .finally(() => {
             this.transLoading = false;
        });
     },
     setCurrent(txn){
       this.currentTransaction = txn;
     }
  },
  created(){         
    this.getTransaction()  
    
  },
  mounted: function (){
  
  }
};
</script>
