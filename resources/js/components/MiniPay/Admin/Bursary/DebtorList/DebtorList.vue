<template>
  <div  v-if="userHasPermission('bursary.debtorlist.view')">
    <!-- pay list -->    
    <div class="main-card mb-3 card shadow" v-if="overview != 'overview'"> 
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />   
        <reportFilter @reportFIlter="getDebtorList($event)"></reportFilter>       
        <div class="col-12">            
            <div class="card-hover-shadow-2x mb-3 card" v-if="debtorList.length > 0">
                <div class="card-header-tab ">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <div class="col-sm-12 pt-3 ">                
                            <h4>Student Debtors List</h4>
                        </div>
                        <!-- <div class="col-sm-12 ">                
                            <button  type="button" class=" btn btn-focus btn-md  float-right " ><i class="fa fa-print"></i>
                                &nbsp; Print Debtor List
                            </button>
                        </div> -->
                    </div>
                </div>
                <div class="card-body">
                    <vue-easy-print tableShow ref="easyPrint">
                        <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            <div class="col-sm-12">
                                <div class="text-center bg-body-light py-2 mb-2">
                                    <div class="dt-buttons">
                                        <button class="btn btn-md btn-focus" type="button" @click="generateExcel()">
                                            <i class="fa fa-file-excel-o mr-2" aria-hidden="true"/>
                                            <span>View In CSV Format</span>
                                            <i class="fa fa-spinner fa-pulse fa-fw" v-if="showPrintExcelLoading == true"></i>
                                        </button>
                                        <button class="btn btn-md btn-focus ml-3" type="button" @click="printDemo">
                                            <i class="fa fa-print mr-2" aria-hidden="true"/>
                                            <span>Print Debtor List</span>
                                        </button>  
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                            <thead>
                                <th>#</th>
                                <th width="7%">User Image</th>
                                <th>User Details</th>
                                <th>Payment Details</th>                                
                                <th>Amount Due (NGN)</th>
                                <th>Amount Paid (NGN)</th>
                                <th>Owing Amount (NGN)</th>
                                <!-- <th width="5%">Action </th> -->
                            </thead>
                            <tbody>
                                <tr v-for="(list, index) in debtorList" :key="index">
                                    <td>{{index + 1}}</td>
                                    <td><div class="img float-left mr-3">
                                            <a :href="list.image" target="_blank">
                                            <img
                                                class="img-fluid rounded-circle"
                                                :src="list.image"
                                                alt="Student Image"
                                            />
                                            </a>
                                        </div>
                                    </td>
                                    <td>{{list.lname + " " + list.fname + " " + list.mname}} <br> <b>{{list.admission_no}}</b></td>
                                    <td><b>{{list.class}}</b> - <b>{{list.paymentname.name}}</b></td> 
                                    <td>{{list.amount | toCurrency }}</td>                                                                         
                                    <td>{{list.ammount_paid | toCurrency }}</td>    
                                    <td>{{Number(list.amount - list.ammount_paid) | toCurrency }}</td>                                  
                                    <!-- <td> <div class="ml-1 badge badge-pill badge-danger"> NOT PAID</div></td> -->
                                    <!-- <td>
                                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                <span slot="button-content">
                                                <font-awesome-icon icon="th" />
                                                </span>
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>View Details</span>
                                                </button>
                                            </b-dropdown>
                                        </div>
                                    </td> -->
                                </tr>                     
                            </tbody>
                        </table>
                    </vue-easy-print>
                </div>
            </div>	
            <div class="card mb-3" v-else>
                    <div class="alert alert-info">
                        <h3>NO RECORD</h3>
                    </div>
            </div>												        
        </div>
    </div>

    <!-- debtors list -->
    <div v-else> 
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />        
        <div class="col-12">            
            <div class="card-hover-shadow-2x mb-3 card" v-if="singleDebtorList.length > 0">
                <div class="card-body">
                    <h4><b> {{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}} </b></h4>
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <th>#</th>
                            <th width="7%">User Image</th>
                            <th>User Details</th>
                            <th>Payment Details</th>
                            <th>Payment Status (NGN)</th>
                            <!-- <th width="5%">Action </th> -->
                        </thead>
                        <tbody>
                            <tr v-for="(list, index) in singleDebtorList" :key="index">
                                <td>{{index + 1}}</td>
                                <td><div class="img float-left mr-3">
                                        <a :href="list.image" target="_blank">
                                        <img
                                            class="img-fluid rounded-circle"
                                            :src="list.image"
                                            alt="Student Image"
                                        />
                                        </a>
                                    </div>
                                </td>
                                <td>{{list.fname + " " + list.lname + " " + list.mname}} <br> <b>{{list.admission_no}}</b></td>
                                <td> <b>{{list.class}}</b> -  <b>{{list.paymentname.name}}</b></td> 
                                <td v-if="list.amount_paid > 0">{{list.amount_paid  | toCurrency}}</td> 
                                <td v-else> <div class="ml-1 badge badge-pill badge-danger"> NOT PAID</div></td>
                            </tr>                     
                        </tbody>
                    </table>
                </div>
            </div>	
            <div class="card mb-3" v-else>
                    <div class="alert alert-info">
                        <h3>NO RECORD</h3>
                    </div>
            </div>
            <div class="col-md-12">                
                <button  type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Close</button>
            </div> 												        
        </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import reportFilter from "../reportFilter"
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
import VueElementLoading from "vue-element-loading";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    components:{
        "font-awesome-icon": FontAwesomeIcon,
        reportFilter,
        VueElementLoading,
        'vue-easy-print' : vueEasyPrint
    },
    props:{
        overview:String,
        filterdata:Object,
        class_id:Number,
    },
    data(){
        return {
            loading: false,
            debtorList: [],
            singleDebtorList:{},
            pageData:{},
            filter: {
              paynameID: this.filterdata ? this.filterdata.paynameID : '',
              sessionTermID: this.filterdata ? this.filterdata.sessionTermID : '',
              classID: this.class_id ? this.class_id : '',
          },
          currentFilter: {},
          showPrintExcelLoading: false
        }
    },
     filters: {
        toCurrency(value) {
        return Number(value).toLocaleString();
        },
    },
    methods: {
         getDebtorList(data, url = false){ 
             this.currentFilter = data 
             if (data.classID != '') {            
                this.loading = true;      
                let uri = url ? url : this.$route("bursary.get.debtor-list");       
                axios.post(uri, {filters: data})  
                .then(res => {
                    this.debtorList = res.data;
                })
                .catch(err => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(er => {
                    this.loading = false;
                });
             }
        },
         printDemo(){
            this.$refs.easyPrint.print();
        },

        //get debtors list for single class
        getSingleDebtorList( url = false){         
            this.loading = true;      
            let uri = url ? url : this.$route("bursary.get.class-debtor-list");       
            axios.post(uri, {filters: this.filterdata, classID:this.class_id})  
            .then(res => {
                this.singleDebtorList = res.data;

                this.singleDebtorList.forEach(list => {
                    if(list.mname == null){
                        Object.assign(list, { fullname: list.lname + '  ' + list.fname   });
                    }     else{
                        Object.assign(list, { fullname: list.lname + '  ' + list.fname + '  ' + list.mname   });
                    }             
                });
            })
            .catch(err => {
                swal("Error", 'Unable to fetch Data', "error");
            })
            .finally(er => {
                this.loading = false;
            });
        },

        generateExcel(){
                this.showPrintExcelLoading = true;      
                let uri = '/bursary/get/debtor-list/excel';       
                axios({
                    url: uri,
                    method: 'post',
                    data: {
                       filters: this.currentFilter
                    },
                    responseType: 'blob',
                })  
                .then((response) => {                 
                    var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                    var fileLink = document.createElement('a');

                    fileLink.href = fileURL;
                    fileLink.setAttribute('download', 'Debtors List.xlsx');
                    document.body.appendChild(fileLink);

                    fileLink.click();
                })
                .catch(err => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(er => {
                    this.showPrintExcelLoading = false;
                });
        },
        
        //get filter data
        getData(){
        this.Loading = true;
        axios
            .post(this.$route("bursary.class.overview"), this.filter) 
            .then((res) => {
                this.pageData = res.data;  
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false; 
            });
        },

        closeMe() {
            this.$bvModal.hide("debtorlist");
        },
    },

    mounted(){
        this.getSingleDebtorList();
        this.overview ? this.getData(): '';
    },
    
   

}
</script>

<style scoped>

</style>