<template>
   <div>
    <!-- pay list -->
    <div class="main-card mb-3 shadow">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />  
        <div class="card-body">
            <div class="mb-3 card">
                <div class="no-gutters row"> 
                    <div class="col-sm-6 col-md-4 col-xl-4">
                        <div class="card no-shadow rm-border bg-transparent widget-chart text-left">
                            <div class="icon-wrapper rounded-circle">
                                <div class="icon-wrapper-bg opacity-10 bg-success"></div>
                                <i class="lnr-laptop-phone text-dark opacity-8"></i>
                            </div>
                            <div class="widget-chart-content">
                                <div class="widget-subheading"><strong> Total Bill</strong></div>
                                <div class="widget-numbers text-success">
                                    <h6>NGN120,000</h6>
                                </div>
                            </div>
                            </div>
                        <div class="divider m-0 d-md-none d-sm-block"></div>
                    </div>
                    <div class="col-sm-6 col-md-4 col-xl-4">
                        <div class="card no-shadow rm-border bg-transparent widget-chart text-left">
                            <div class="icon-wrapper rounded-circle">
                                <div class="icon-wrapper-bg opacity-9 bg-warning"></div>
                                <i class="lnr-graduation-hat text-white"></i>
                            </div>
                            <div class="widget-chart-content">
                                <div class="widget-subheading"><strong>Amount Paid</strong></div>
                                <div class="widget-numbers">
                                    <h6>NGN80,000</h6>
                                </div>
                            </div>
                            </div>
                        <div class="divider m-0 d-md-none d-sm-block"></div>
                    </div>
                    <div class="col-sm-12 col-md-4 col-xl-4">
                        <div class="card no-shadow rm-border bg-transparent widget-chart text-left">
                            <div class="icon-wrapper rounded-circle">
                                <div class="icon-wrapper-bg opacity-9 bg-danger"></div>
                                <i class="lnr-apartment text-white"></i>
                            </div>
                            <div class="widget-chart-content">
                                <div class="widget-subheading"><strong>Balance</strong></div>
                                <div class="widget-numbers text-danger">
                                    <h6>NGN40,000</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>             
        </div>
        <!-- <reportFilter @reportFIlter="getPayList($event)" ></reportFilter>    -->


        <div class="col-12">
            <div class="card-header-tab ">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        
                        <div class="col-sm-12 pt-3 ">                
                            <h4>Opeyemi Esther Payment List</h4>
                        </div>
                    </div>
                </div>
            <div class="card-hover-shadow mb-3 card" >
                <div class="card-body">
                    <!-- <h4><b>{{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}}</b></h4> -->
                    <table class="table table-striped table-sm table-bordered table-hover table-responsive-sm">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <thead>
                            <tr class=text-center>
                                <th>#</th>
                                <!-- <th width="7%">Student Image</th> -->
                                <th>Payment Items</th>
                                <th>Amount</th>
                                <th>Amount Paid (NGN)</th>
                                <th>Transaction Date</th>
                                <th>Balance</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-center font-weight-bolder">
                                <td>1</td>
                                <td class="text-left">School (Tuition) Fees</td>
                                <td >50,000</td>
                                <td >50,000</td>
                                <td></td>
                                <td>..........</td>
                                <td>
                                    <div class="badge badge-pill badge-success"> COMPLETED </div>
                                </td>
                            </tr>
                            <tr class="text-center font-weight-bolder">
                                <td>2</td>
                                <td class="text-left">Textbook</td>
                                <td>30,000</td>
                                <td>30,000</td>
                                <td></td>
                                <td>..........</td>
                                <td>
                                    <div class="badge badge-pill badge-success"> COMPLETED </div>
                                </td>
                            </tr>
                            <tr class="text-center font-weight-bolder">
                                <td>3</td>
                                <td class="text-left">Cardigan</td>
                                <td>30,000</td>
                                <td>.......</td>
                                <td></td>
                                <td>30,000</td>
                                <td>
                                    <div class="badge badge-pill badge-warning">Not COMPLETED </div>
                                </td>
                            </tr>
                            <tr class="text-center font-weight-bolder">
                                <td>4</td>
                                <td class="text-left">Transportation</td>
                                <td>10,000</td>
                                <td>.......</td>
                                <td></td>
                                <td>10,000</td>
                                <td>
                                    <div class="badge badge-pill badge-warning">Not COMPLETED </div>
                                </td>
                            </tr>
                            <!-- <tr v-for="(list, index) in singlePayList" :key="index">
                                <td>{{index + 1}}</td>
                                <td>
                                    <div class="img float-left mr-3">
                                        <a :href="list.image" target="_blank">
                                            <img class="img-fluid rounded-circle" :src="list.image" alt="Student Image"/>
                                        </a>
                                    </div>
                                </td>
                                <td>{{list.fullname}} <br> <b>{{list.admission_no}}</b></td>
                                <td><b>{{list.class}}</b> - <b>{{list.paymentname.name}}</b></td> 
                                <td>{{list.amount_paid}}</td> 
                                <td v-if="list.amount_paid == list.amount"> 
                                    <div class="ml-1 badge badge-pill badge-success"> Completed </div>
                                </td>
                                <td v-else> 
                                    <div class="ml-1 badge badge-pill badge-info"> Incomplete </div>
                                </td>
                            </tr>                      -->
                        </tbody>
                    </table>
                </div>
            </div>													        
            <!-- <div class="card mb-3">
                <div class="alert alert-info text-center"> 
                    <h3>No Record </h3>
                </div>
            </div> -->
            <div class="col-md-12">                
                <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Close</button>
            </div> 
        </div>
    </div>
  
    <div>
       
    </div>  
</div>

  </template>
  
  <script>
  import { library } from "@fortawesome/fontawesome-svg-core";
  import VueElementLoading from "vue-element-loading";
  import reportFilter from "../reportFilter";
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
      components:{
          "font-awesome-icon": FontAwesomeIcon,
          VueElementLoading,
          reportFilter,
          'vue-easy-print' : vueEasyPrint,
  
      },
      props:{
          overview:String,
          filterdata:Object,
          class_id:Number,
      },
  
      data(){
          return {
              loading: false,
              paymentList:{}, 
              // filter:{},
              comSum:'',
              optSum:'',
              totSum:'',
              singlePayList:{},
              pageData:{},
              filter: {
                paynameID: this.filterdata ? this.filterdata.paynameID : '',
                sessionTermID: this.filterdata ? this.filterdata.sessionTermID : '',
                classID: this.class_id ? this.class_id : '',
            },
            currentFilter: {},
            showPrintExcelLoading: false,
          }
      },
      methods:{
          //set current transaction
          setCurrent(trans) {
              this.current_trans = trans;
          },
          //get payment list
          getPayList(data, url = false){  
               if (data.classID != '') { 
                   this.currentFilter = data
                  this.loading = true;      
                  let uri = url ? url : this.$route("bursary.get.payment-list");       
                  axios.post(uri, {filters: data})  
                  .then(res => {
                      this.paymentList = res.data.schedules;
                      this.comSum = res.data.comSum;
                      this.optSum = res.data.optSum;
                      this.totSum = res.data.totSum;
  
                      this.paymentList.forEach(list => {
                          if(list.mname == null){
                              Object.assign(list, { fullname: list.lname + '  ' + list.fname   });
                          }     else{
                              Object.assign(list, { fullname: list.lname + '  ' + list.fname + '  ' + list.mname   });
                          }             
                      });
                  })
                  .catch(err => {
                      swal("Error", err.response.data.message, "error");
                  })
                  .finally(er => {
                      this.loading = false;
                  });
               }
          },
          generateExcel(){
                  this.showPrintExcelLoading = true;      
                  let uri = '/bursary/get/payment-list/excel';       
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
                      fileLink.setAttribute('download', 'Payment List.xlsx');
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
  
          //get payment list for single class
          getSinglePayList( url = false){             
              this.loading = true;      
              let uri = url ? url : this.$route("bursary.get.class-pay-list");       
              axios.post(uri, {filters: this.filterdata, classID:this.class_id})  
              .then(res => {
                  this.singlePayList = res.data;
  
                  this.singlePayList.forEach(list => {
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
  
          printDemo(){
              this.$refs.easyPrint.print();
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
              this.$bvModal.hide("paylist");
          },
  
  
      },
  
      mounted(){
          this.getSinglePayList();
          this.overview ? this.getData(): '';
          // this.getData();
      },
  
      filters: {
          toCurrency(value) {
          return Number(value).toLocaleString();
          },
      },
  
  }
  </script>
  
  <style scoped>
  .card-header.text-center {
    text-align: center;
  }
  
  </style>