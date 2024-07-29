<template>
    <div class="main-card card">
       <VueElementLoading
         :active="loading"
         spinner="line-scale"
         color="var(--primary)"
         />
         <VueElementLoading
         :active="loading2"
         spinner="line-scale"
         color="var(--primary)"
         text="Running transaction requery..."
         />
     <form @submit.prevent="save" enctype="multipart/form-data" >
         <div class="card-body shadow-none">
         <div class="alert alert-info "  >
             <p class="mb-1">Sms Transaction History</p>
 
             <!-- <div class="text-right">
                 <button class="btn btn-success" type="button" @click="makePayment()">Make payment</button>
             </div> -->
         </div>
         <div class="row mb-3" >
 
             <div class="col-md-6 mb-2 ">
                 <div class="input-group">
                     <div class="input-group-prepend">
                         <span class="input-group-text">Transaction status</span>
                     </div>
                     <select name="" id="" v-model="filters.status" class="form-control custom-select" @change="fetchHistory(currentLink)">
                         <option value="">--select--</option>
                         <option value="failed">Failed</option>
                         <option value="pending">Pending</option>
                         <option value="approved">Approved</option>
                     </select>
                 </div>
             </div>
             <div class="col-md-6 mb-2 ">
                 <div class="input-group">
                     <div class="input-group-prepend">
                         <span class="input-group-text">Search</span>
                     </div>
                     <input type="text" v-model="filters.search" @input="fetchHistory(currentLink)" placeholder="Transaction id"  class="form-control">
                 </div>
             </div>
         </div>
         <div class="table-responsive-sm"  >
         <table class="table table-bordered table-sm table-striped table-hover">
         <thead>
             <tr>
                 <th width="2%">#</th>
                 <th >Transaction ID</th>
                 <th >Description </th>
                 <th>Total Amount</th>
                 <th>Status</th>
                 <th>Action</th>
             </tr>
         </thead>
         <tbody v-if="smsTransactionHistory && smsTransactionHistory.data.length">
             <tr v-for="(stu, index) in smsTransactionHistory.data" :key="index">
                 <td>{{ index + 1 }}</td>
                 <td>
                     {{stu.trans_id}}
                 </td>
                 <td>
                     Payment for {{stu.units}} units of sms
                 </td>
                 <td>
                     ₦ {{Number(stu.amount).toLocaleString()}}
                 </td>
                 <td class="text-center">
                 <span
                     class="badge"
                     :class="{
                         'badge-danger': stu.trans_status =='failed',
                         'badge-warning': stu.trans_status =='pending',
                         'badge-success': stu.trans_status =='approved',
                     }"
                 >
                     {{stu.trans_status}}
                 </span>
                 </td>
                 <td>
                     <div class="btn-actions-pane-right actions-icon-btn">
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
                                     @click="requeryTransaction(stu.trans_id, stu.units)"
                                 >
                                     <i class="dropdown-icon lnr-inbox"></i>
                                     <span class="text-danger"><strong>Requery</strong></span>
                                 </button>
                             </div>
                                 <div>
                             </div>
                         </b-dropdown>
                     </div>
 
                 </td>
             </tr>
         </tbody>
         </table>
         </div>
         <div class="alert alert-info shadow-sm" v-if="smsTransactionHistory.data.length==0">
         <h4>No records found</h4>
         </div>
         <div class="mt-2">
             <pagination :links="smsTransactionHistory.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
         </div>
         </div>
       <div class="d-block text-right card-footer">
         <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
       </div>
     </form>
   </div>
 </template>
 
 <script>
 import VueElementLoading from "vue-element-loading";
 import toastr from "toastr";
 import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
 import Pagination from "@/AppLayouts/Components/Pagination.vue";
 
 export default {
     components:{
         VueElementLoading,'font-awesome-icon': FontAwesomeIcon,Pagination
     },
     props:{
        sms_modal: Object
     },
     data(){
         return {
             loading:false,
             loading2:false,
             form:{},
             studentIds:[],
             smsTransactionHistory: {data:[]},
             price:1000,
             trans_data:[],
             current:{},
             currentLink:false,
             filters:{status:''},
         }
     },
     methods:{
         fetchHistory(url){
             this.loading=true;
             let uri = url?  url : "/messaging/sms/transactions_history"
 
             axios.post(uri, {filters: this.filters})
             .then(res => {
                 this.smsTransactionHistory=res.data.data;
                 this.loading=false;
 
             }).catch(err => {
                 this.loading=false;
                 toastr.error('Unable to fetch data please try again')
 
             }).finally(() => {
                 this.loading=false;
 
             })
         },
    //      searchSmsHistory() {
    //         this.filters.search = this.search;
    //         this.fetchHistory(this.filters);
    // },
         getNextPage(k) {
             this.currentLink =k;
             this.fetchHistory(k)
 
         },
 
         requeryTransaction(id, units) {
             this.$swal({
                 icon:'warning',
                 title: 'Requery Transaction',
                 text: 'Are you sure you want to perform this operation?',
                 type: 'warning',
                 showCancelButton: true,
                 confirmButtonText: 'Yes Continue!',
                 cancelButtonText: 'No, Exit!',
                 cancelButtonColor: '#d92550',
                 showCloseButton: true,
                 showLoaderOnConfirm: true
             }).then((result) => {
                 if(result.value) {
                     this.loading2 = true;
 
                     axios
                     .get("/messaging/sms/subscription_transaction/response?transref=" +
                            id +
                            "&units=" +
                            units
                        )
                     .then((response) => {
                         toastr["success"]("Operation succesful", "success");
                         this.loading2 = false;
 
                         this.fetchHistory(this.currentLink);
                         
                         eventBus.$emit("unit-bought");
                     })
                     .catch((error) => {
                         this.loading2 = false;
                         toastr["error"]("Payment not succesful, something went wrong", "error");
                     }).finally(()=>  this.loading2 = false);
 
                 } else {
                     this.$swal('Cancelled', 'Operation Cancelled', 'info')
                 }
             })
         },
         closeMe(){
             this.$emit('created');
             this.sms_modal.hide("transaction-history");
         },
     },
     mounted(){
         this.fetchHistory(this.currentLink);
     }
 }
 </script>
 
 <style>
     .tyle {
         height:18px !important;
         width:18px !important;
     }
     .b {
         font-size: 18px !important;
     }
 </style>
 