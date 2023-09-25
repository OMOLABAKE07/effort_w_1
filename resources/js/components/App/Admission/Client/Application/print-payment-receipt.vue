<template>
  <div>
    <b-row>
        <b-col
            lg="12"
            md="12"
            sm="12"
            class="h-300 d-flex bg-plum-plate bg-animation justify-content-center"
          >
          <b-col lg="9" md="10" sm="12" class="">
                 <div class="content">
                        <div class="main-card mb-3 mt-3 card" style="margin-top:35px !important;" ref="clickR">
                            <div class="card-body" id="printSection">
                            <center>
                                <img :src="batch_details.image" width="100px" alt />
                                <h1 style="text-transform:uppercase; font-weight:bold;">{{batch_details.sub_sch_name}}</h1>
                                <p><b>Address:</b> {{batch_details.sub_sch_address}}  <b>Phone:</b> {{batch_details.sub_sch_phone}}</p>
                                <h3>{{batch_details.sesname}} {{batch_details.prog_name}} Application Form</h3>
                            </center> <br>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="block-content">
                                        <div class="row">                       
                                        <div class="col-md-12">
                                            <div class="block-content">
                                                <table class="table table-bordered table-striped table-sm">
                                                    <th>#</th>                                
                                                    <th>Transaction Id</th>
                                                    <th>Description</th>
                                                    <th>Amount</th>
                                                    <th>Date</th>                                    
                                                    <tr v-for="(pt, index) in getTransaction" :key="index">
                                                        <td>{{index + 1}}</td>
                                                        <td>{{pt.orderid}}</td>
                                                        <td>{{pt.description}}</td>
                                                        <td>{{pt.amount_paid}}</td>
                                                        <td>{{pt.trans_date}}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>                    
                                        </div>
                                    </div> 
                                </div>
                            </div>                
                            </div>
                        </div>
                        <center><button @click="printPage()" class="btn btn-lg btn-success px-lg-5 btn-shadow" v-if="printBtn == true"><span class="fa fa-print"></span> Print Receipt</button></center>
                        </div>
          </b-col>
     </b-col>
    </b-row>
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

library.add(faTh);

export default {
    props: {
        getTransaction: Array,
        user: Object,
        batch_details: Array
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        PrintHeaderInfo,
    },
    layout: (h, page) => h(Main, [page]),
    data(){
        return {            
            appFormLoading: false,        
            printBtn:true
        }
    },

    methods: {
        printPage() {
            this.$htmlToPaper("printSection");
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
