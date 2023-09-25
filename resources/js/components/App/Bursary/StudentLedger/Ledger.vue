<template>
  <div  v-if="userHasPermission('bursary.debtorlist.view')">
    <!-- pay list -->
    <div class="main-card mb-3 card shadow">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <ledgerFilter @resetVariables="resetVars" @reportFIlterData="getStdData($event)"></ledgerFilter>
        <div class="col-12">
            <div class="row" v-if="payment_names.length > 0 && Object.values(studentsPayment).length">
                <div class="col-md-4 col-12">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div>
                                <div class="widget-title text-center">
                                    <h2 class="text-dark"> ₦{{getOverallPaymentAmount().toLocaleString()}}</h2>
                                    <span class="text-primary">Total Expected Income</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div>
                                <div class="widget-title text-center">
                                    <h2 class="text-dark">  ₦{{getOverallAmountPaid().toLocaleString()}}</h2>
                                    <span class="text-primary">Total Income</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div>
                                <div class="widget-title text-center">
                                    <h2 class="text-dark">₦{{ (getOverallPaymentAmount() - getOverallAmountPaid()).toLocaleString() }}</h2>
                                    <span class="text-primary">Total Outstanding</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-hover-shadow-2x mb-3 card" v-if="payment_names.length > 0 && Object.values(studentsPayment).length > 0">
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
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                <thead>
                                    <th></th>
                                    <th width="7%"></th>
                                    <th width="7%"></th>
                                    <th :colspan="catPayName.COMPULSORY.length" class="text-center"> <span class="font-weight-bold">COMPULSORY PAYMENTS</span> </th>
                                    <th :colspan="catPayName.OPTIONAL.length" class="text-center"><span class="font-weight-bold">OPTIONAL PAYMENTS</span></th>
                                    <th></th>
                                    <th></th>
                                </thead>
                                <thead>
                                   <th>#</th>
                                    <th width="7%">User Details</th>
                                    <th width="7%">Category Name</th>
                                    <th v-for="(pname, ind) in catPayName.COMPULSORY" :key="ind+'c'">{{pname.name}}<br />(₦)</th>
                                    <th v-for="(pname, dex) in catPayName.OPTIONAL" :key="dex+'d'">{{pname.name}}<br />(₦)</th>
                                    <th>Payment status <br />(₦)</th>
                                    <th>Outstanding <br />(₦)</th>
                                </thead>
                                <tbody>
                                    <tr v-for="(student, index) in students" :key="index+'b'">

                                        <td>{{index +1}}</td>
                                        <td>
                                            <div class="widget-content p-0">
                                                <div class="widget-content-wrapper">
                                                    <div class="widget-content-left mr-3">
                                                    <img width="42" height="50" :src="student[0].image" alt="" class="rounded" />
                                                    </div>
                                                    <div class="widget-content-left">
                                                    <div class="widget-heading">{{ student[0].lname + ' ' + student[0].fname + ' ' + student[0].mname }}</div>
                                                    <div class="widget-subheading">
                                                        {{ student[0].sex }} {{ student[0].religion }}
                                                    </div>
                                                    </div>
                                                    <div class="widget-content-right">
                                                    <div class="badge badge-danger">{{ student[0].userid }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- {{student[0].user_id}} -->

                                        </td>
                                        <td>{{student[0].cat_name}}</td>
                                        <td v-for="(pname, idd) in payment_names" :key="idd+'a'">
                                            <span>
                                                {{getAmountPaid(student[0].user_id, student[idd] && student[idd].schedule_id, student[0].payname_cartegory_id).toLocaleString()}}
                                                <br /><i style="font-size:10px;" class="text-danger">out of</i> <br />
                                                {{getPaymentAmount(pname.name, student[idd] && student[idd].payment_name_id, index).toLocaleString()}}
                                            </span>
                                        </td>
                                        <!-- <td v-for="(cat, i) in catPayName.OPTIONAL" :key="i">
                                            <span>
                                                 {{getAmountPaid(student[0].user_id, student[i].schedule_id, student[0].payname_cartegory_id,'opt')}}
                                                 <br /><i style="font-size:8px;" class="text-danger">out of</i> <br />
                                                {{getPaymentAmount(cat.name, student[i] && student[i].payment_name_id, index)}}
                                            </span>
                                        </td> -->
                                        <td class="font-weight-bold">
                                            {{getAllAmountPaid(student[0].user_id, student[0].payname_cartegory_id).toLocaleString()}}
                                                <br /><i style="font-size:8px;" class="text-danger">out of</i> <br />
                                            {{getAllPaymentAmount(index, getAllAmountPaid(student[0].user_id, student[0].payname_cartegory_id)).toLocaleString()}}
                                        </td>
                                        <td class="font-weight-bold">
                                            {{(getAllPaymentAmount(index)-getAllAmountPaid(student[0].user_id, student[0].payname_cartegory_id)).toLocaleString() }}
                                        </td>
                                    </tr>
                                    <tr>
                                         <td>Total</td>
                                         <td>Total</td>
                                         <td>Total</td>
                                         <td  v-for="(pname, idd) in payment_names" :key="idd+'x'">
                                             <!-- {{getAccumulatedAllStudentPayment(pname.id)}} -->
                                         </td>
                                         <td class="font-weight-bold">
                                             ₦{{getOverallAmountPaid().toLocaleString()}}
                                            <br /><i style="font-size:8px;" class="text-danger">out of</i> <br />
                                             ₦{{getOverallPaymentAmount().toLocaleString()}}
                                        </td>
                                         <td class="font-weight-bold"> ₦{{ (getOverallPaymentAmount() - getOverallAmountPaid()).toLocaleString() }}</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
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

  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import ledgerFilter from "../ledgerFilter"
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
        ledgerFilter,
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
            payment_names: {},
            students: {},
            catPayName: {},
            AllExpectedPayments: 0,
            AllStudentAmountPaid: 0,
            AllOutstandingPayments: 0,
            singleDebtorList:{},
            pageData:{},
            studentsPayment:{},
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
        return Number(value);
        },



    },
    methods: {
        resetVars(){
           this.AllExpectedPayments =  1;
           this.AllStudentAmountPaid =  1;
           this.AllOutstandingPayments =  1;
        },

        getAmountPaid(user_id, bursary_schedule_id, pay_cat_id){
            var filteredRecs = [];
            if(this.studentsPayment[user_id]){
                filteredRecs = this.studentsPayment[user_id].filter((ele)=>{
                    if(ele.bursary_schedule_id == bursary_schedule_id && ele.pay_cat_id == pay_cat_id)
                    return ele
                })
            }
            return filteredRecs[0]? filteredRecs[0].calculated_amount : '-'
        },

        checkifPaidOptional(user_id, schedule_id, expected_amount){
            var res;
            if(typeof this.studentsPayment[user_id] != "undefined"){
                res = this.studentsPayment[user_id].find(ele=>{
                    return ele.bursary_schedule_id == schedule_id
                })
            }
            return (typeof res === "undefined")?0:expected_amount;
        },
        checkifPaidOptionalOverall(user_id, schedule_id, expected_amount){
            var res;
            if(typeof this.studentsPayment[user_id] != "undefined"){
                res = this.studentsPayment[user_id].find(ele=>{
                    return ele.bursary_schedule_id == schedule_id
                });
            }
            return (typeof res === "undefined")?0:expected_amount;
        },

        getAllPaymentAmount(index){
            var payAmount = this.students[index].map(element=>{
                if(element.pay_option=='OPTIONAL'){
                    return this.checkifPaidOptional(element.user_id, element.schedule_id, element.amount)
                }else{
                    return Number(element.amount);
                }

             })
            return payAmount.reduce((acc, cur)=>{
                 return Number(acc)+Number(cur)
             })
        },
        getOverallPaymentAmount(){
            var payAmount ;
            var payArray = [] ;
            this.students.forEach(element => {
                payAmount = element.map(ele=>{
                    if(ele.pay_option == "OPTIONAL"){
                        return this.checkifPaidOptional(ele.user_id, ele.schedule_id, ele.amount)
                    }else{
                        }
                        return Number(ele.amount);
                })
                payArray.push(...payAmount)
            });
            return payArray.reduce((acc, cur)=>{
                return Number(acc)+Number(cur)
            })
        },

        getAllAmountPaid(user_id, pay_cat_id){

                if(this.studentsPayment[user_id]){
                    var amount = this.studentsPayment[user_id].map(element=>{
                        if(pay_cat_id == element.pay_cat_id){
                            // this.AllStudentAmountPaid += element.calculated_amount
                            return Number(element.calculated_amount);
                        }
                        else
                        return 0
                    })

                    return amount.reduce((acc, cur)=>{
                        return Number(acc)+Number(cur)
                    })
                }
                return 0;
            },
        getOverallAmountPaid(){

            var paymentAmount ;
            var paymentArray = [0] ;
            for (const key in this.studentsPayment){
                    var stud = this.students.find(d=>{
                        return key == d[0].user_id
                    })
                if(stud){
                    paymentAmount = this.studentsPayment[key].map(ele=>{
                        if(stud[0].payname_cartegory_id == ele.pay_cat_id)
                        return Number(ele.calculated_amount);
                        return 0;
                    })
                    paymentArray.push(...paymentAmount)
                }
            }

            return paymentArray.reduce((acc, cur)=>{
                    return Number(acc)+Number(cur)
                })
        },

        getStdData(data){
           this.payment_names = data.payment_names;
           this.students = data.students;
           this.studentsPayment = data.studentPayment;
           this.catPayName = data.newPaymentName;
        },
         printDemo(){
            this.$refs.easyPrint.print();
        },
         getPaymentAmount(name, id, user_id){

             var payAmount = this.students[user_id].filter(element=>{
                 if(element.name == name){
                     return Number(element.amount);
                 }
             })

             return (payAmount[0])?payAmount[0].amount:'-'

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
    },



}
</script>

<style scoped>
.table-bordered th, .table-bordered td {
    border: 1px solid #000000 !important;
}
</style>
