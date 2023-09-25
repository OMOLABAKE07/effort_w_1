<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 mt-3 card" style="margin-top:35px !important;" ref="clickR">
        <div class="card-body" id="printSection">
            <vue-easy-print tableShow ref="easyPrint">

        <PrintHeaderInfo/>
        <center>
            <h4 class="text-center mt-3 text-uppercase"> 
                PAYMENT RECEIPT FOR {{session.session.sesname + ' ' + session.term.term_name}} 
                <br>
                <b>{{user.lname + ' ' + user.fname + ' ' + user.mname}}</b>
            </h4>
        </center> <br>
        <b>Invoice No: {{getTransaction.length ? getTransaction[0].invoiceno.toUpperCase() :  '' }}</b><br><br>
        <div class="row">
            <div class="col-sm-12">
                <div class="block-content">
                    <div class="row">                       
                        <div class="col-md-12">
                            <div class="block-content">
                                <table class="table table-bordered table-striped table-sm">
                                    <th>id</th>                                
                                    <th>Transaction Id</th>
                                    <th>Description</th>
                                    <th>Amount (₦)</th>
                                    <th>Date</th>                                    
                                    <tr v-for="(pt, index) in getTransaction" :key="index">
                                        <td>{{index + 1}}</td>
                                        <td>{{pt.orderid}}</td>
                                        <td>{{pt.description}}</td>
                                        <td>{{Number(pt.amount_paid).toLocaleString()}}</td>
                                        <td>{{pt.trans_date}}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12 text-right">
                            <span>
                                <b>TOTAL: </b>
                                <span style="font-size: 20px; font-weight: 700;" class="text-success">
                                    ₦{{ Number(total_paid).toLocaleString() }}
                                </span>
                            </span>
                        </div>                    
                    </div>
                </div> 
            </div>
        </div>
            </vue-easy-print>                
        </div>
      </div>
      <center><button @click="printPage()" class="btn btn-lg btn-success px-lg-5 btn-shadow" v-if="printBtn == true"><span class="fa fa-print"></span> Print Receipt</button></center> <br> <br>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
import vueEasyPrint from "vue-easy-print";

library.add(faTh);

export default {
    props: {
        getTransaction: Array,
        user: Object,
        session: Object,
        total_paid: Number
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        PrintHeaderInfo,
        'vue-easy-print' : vueEasyPrint,

    },
    layout: (h, page) => h(Main, [page]),
    data(){
        return {            
            appFormLoading: false,        
            printBtn:true,
        }
    },

    methods: {
        printPage() {
            // this.$htmlToPaper("printSection");
            this.$refs.easyPrint.print();

        }, 
    },
    mounted() {
        
    },
    
};
</script>
<style scoped>
    .table-sm td{
        padding: 0.5rem;
    }
    .percent{
        margin-top:50%
    }
</style>
