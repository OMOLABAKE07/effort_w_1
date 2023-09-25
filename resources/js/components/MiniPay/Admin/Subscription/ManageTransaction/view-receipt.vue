<template>
    <div>
       <div class="main-card mb-3 mt-3 card">
            <VueElementLoading :active="transLoading" spinner="line-scale" color="var(--primary)" />
                    <!-- <div class="card-header-tab card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Transactions
                        </div>
                    </div> -->
            <div class="card-body">
                <div class="container-fluid" style="margin-top: 30px" id="printSection">
                <!-- <vue-easy-print tableShow ref="easyPrint"> -->
                    <div class="card cc col-sm-12 shadow-sm">
                        <div style="background-color: inherit;border: 0">
                            <div class="row pt-3">
                                <div class="col-2">
                                    <span style="">
                                    <img :src="transaction.image" alt="LOGO" width="100">
                                    <!-- <h6 style="margin: 0; padding: 0">LOGO</h3> -->
                                    </span>
                                </div>
                                <div class="col-8 text-center">
                                    <h2>{{transaction.org_name}}</h2>
                                    <h6 class="my-1 py-1">
                                        <b>Address: </b>{{transaction.address}} &nbsp; &nbsp; <b>Phone: </b>{{transaction.phone}}
                                    </h6>
                                </div>
                                <div class="col-2 pt-3">
                                    <b>NO: {{currentTransaction.subscription_id | pad(7)}}</b>
                                </div>
                            </div>
                        </div>
                        <div class="card-body my-0 pt-0" style="border: 0">
                            <h4 class="text-center">Subscription Payment Receipt</h4>
                            <form class="" action="index.html" method="post">
                                <div class="row">
                                <div class="col-sm-9">
                                    
                                </div>
                                <div class="col-sm-3" style="position: relative">
                                    <b style="">Date</b>
                                    <div class="my-1" style="width:60%;margin: 0; padding:0;display: inline-block; border-bottom: 1px solid;">
                                    <p style="margin: 0; padding: 0;">{{transaction.trans_date | moment('DD-MM-YYYY')}}</p>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                <div class="col-sm-7">
                                    <b>Name:</b>
                                    <div class="my-1" style="border-bottom: 1px solid; ">
                                    <p style="margin: 0; padding: 0;">{{transaction.tenant_name}}</p>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <b>Plan:</b>
                                    <div class="my-1" style="border-bottom: 1px solid; box-sizing: border-box; padding: 0">
                                    <p style="margin: 0; padding: 0;">{{currentTransaction.name}}</p>
                                    </div>
                                </div>
                                </div>
                                <div class="row my-3">
                                <div class="col-sm-8">
                                    <b>Amount Paid (&#8358;):</b>
                                    <div class="my-1" style="border-bottom: 1px solid; ">
                                    <p style="margin: 0; padding: 0;">{{transaction.amount_paid}}</p>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <b>Discount(%) / Amount (&#8358;):</b>
                                    <div class="my-1" style="border-bottom: 1px solid; ">
                                    <p style="margin: 0; padding: 0;">{{transaction.discount + ' / '}} {{transaction.amount_payable | getDiscountAmount(transaction.discount) | toCurrency}}</p>
                                    </div>
                                </div>
                                </div>
                                <div class="row my-3">
                                <div class="col-md-12">
                                    <b>Amount in Words:</b>
                                    <div class="my-1" style="border-bottom: 1px solid; ">
                                    <p style="margin: 0; padding: 0; text-transform: capitalize">{{toWordsconver(transaction.amount_paid)}}</p>
                                    </div>
                                </div>
                                </div>
                                <div class="row my-3">
                                    <div class="col-sm-12">
                                        <b>Description:</b>
                                        <div class="my-1" style="border-bottom: 1px solid; ">
                                            <p style="margin: 0; padding: 0;">
                                                Being payment for {{currentTransaction.sesname}} - {{currentTransaction.term_name}}
                                                Subscription Plan
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <p class="mt-5 mb-3 text-center"><i>Thank you for your patronage...</i> <br>
                                    <a href="#">https://{{this.$page.app.url}}</a>
                                </p>
                            </form>
                        </div>
                    </div>
                <!--</vue-easy-print>-->
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-alternate px-3" @click="printReceipt">Print</button>
            </div>
        </div>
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
import vueEasyPrint from "vue-easy-print";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: ['currentTransaction', 'my_modal'],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    'vue-easy-print' : vueEasyPrint,
    Spinner,
    Pagination
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    transLoading: false,
    transaction: {},  
  }),

    filters: {
        toCurrency(value) {
            return Number(value).toLocaleString() ;
        },
        getDiscountAmount(amount, discount) {
            let calculated_amount = (discount / 100) * amount;
            return Number(calculated_amount);
        },
        pad(num, size) {
            num = num.toString();
            while (num.length < size) num = "0" + num;
            return num;
        }
    },   
 
  methods: {
    getTransaction(url = false) {
       this.transLoading = true;
       let uri = url ? url : this.$route("app.transaction.subscription.receipt");
      axios
        .post(uri, this.currentTransaction)
        .then((res) => {
          this.transaction = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch transaction", "error");
        })
        .finally(() => {
          this.transLoading = false;
        });
    },
    printReceipt(){
        //this.$refs.easyPrint.print();
        this.$htmlToPaper("printSection");
    },
    closeMe(){
        this.my_modal.hide("view-receipt");
    }
  },
  created(){         
    this.getTransaction()    
  },
  mounted: function (){
  
  }
};
</script>

<style scoped>
    @media print {
        body {
            font-family: arial !important;
        } 
        .cc{
            margin-top: 30px !important;
        } 
    }
    body {
      font-family: arial !important;
    }
  .input-b {
    border: none;
    margin: 0;
    padding: 0;
  }
  .input-b:focus {
    outline: none;
    border: none;
    margin: 0;
    padding: 0;
  }
  .shorten {
    width: 65%
  }
  label {
    font-weight: bold;
    margin: 0;
    padding: 0;
    font-size: 0.9rem !important;
  }
  .rela {
    position: relative !important;
  }
  .rela::after {
    content: 'PAID';
    position: absolute !important;
    text-align: center !important;
    right: 40%;
    font-weight: bold;
    font-size: 4rem;
    opacity: 0.1;
    transform: rotate(-30deg);
    letter-spacing: 20px;
    top:-20
  }
  .cc {
    border: 1px solid black !important;
  }
  input[type="text"] {
    padding-left: 20px !important;
    font-size: 0.9rem !important
  }
  textarea {
    resize: none;
    border: 0;
    padding-left: 16px
  }
  textarea:focus {
  border: 0;
  outline: 0
  }
  .my-1 {
    padding-left: 20px
  }
</style>
