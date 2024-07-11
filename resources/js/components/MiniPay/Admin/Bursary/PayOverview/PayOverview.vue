<template>
  <div v-if="userHasPermission('bursary.report.view.new')">
    <!-- pay overview -->
    <div class="card-hover-shadow-2x mb-3 card">
        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />   
        <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-graph3 icon-gradient bg-plum-primary mr-2 "></i>
            Payment Overview &nbsp; <b v-if="sessionTermDetails.session != null"> {{sessionTermDetails.session.sesname + " " + sessionTermDetails.term.term_name}}  -  {{PaynameDetails.name}}  </b> &nbsp;
            <b-badge href="#" variant="primary" id="over" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="over"
                    :placement="'right'"
                    title="Payment Overview"
                    triggers="hover focus"
                    :content="'Allows you to see the overview of payments by session-term, payment-name and status.'">
            </b-popover>
        </div>
        </div>
        <div class="card-body">
            <div class="main-card mb-3 card shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-4 mb-3">
                           <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Session Term</span>
                                </div>
                                <select class="form-control custom-select" v-model="filter.sessionTermID" @change="filterchange()">
                                    <option value="">-- Select Session Term --</option>
                                    <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12  col-md-4 mb-3">
                             <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Payment Name</span>
                                </div>
                                <select class="form-control custom-select" v-model="filter.paynameID" @change="filterchange()">
                                    <option value="">-- Select Payment Name -- </option>
                                    <option :value="payname.id" v-for="(payname,index) in payNames" :key="index"> {{payname.name}} </option>
                                </select>                            
                            </div>
                        </div>
                        <div class="col-12  col-md-4 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Status</span>
                                </div>
                                <select class="form-control custom-select" v-model="filter.status" @change="filterchange()">
                                    <option value="">-- Select Status --</option>
                                    <option value="paid">Paid</option>
                                    <option value="owing">Owing</option>
                                </select>
                            </div>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-12  col-md-9">
                            <div class="card p-2 mb-3 mr-1">
                                <VueElementLoading :active="actLoading" spinner="line-scale" color="var(--primary)" /> 
                                 <div class="card-header-tab card-header">
                                    <h5>Division Pay</h5>
                                 </div>													
                                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm mr-2" v-if="tableReportHead.length">
                                    <thead>
                                        <th></th>
                                        <th v-for="(cl, index) in tableReportHead" :key="index">{{cl.class}}</th>
                                        <th>Total</th>
                                        <th>(%) </th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <!-- <td>{{div[0].division}}</td> -->
                                            <td>No.</td>
                                            <td v-for="(cld,ind) in tableReportHead" :key="ind" > 
                                            <span v-if="filter.status =='paid'" style="cursor: pointer;"
                                                    @click="paylist('paylist', cld.class_id)">
                                                    {{cld.pnpSum}} of {{cld.reg}}
                                                </span> 
                                            <span v-else @click="debtorlist('debtorlist', cld.class_id)"
                                                    style="cursor: pointer;">{{cld.pnpSum}} of {{cld.reg}}
                                                </span> 
                                            <span @click="payview(cld.class_id)" class="ml-3" style="cursor: pointer;"><i class="fa fa-bar-chart" /></span> 
                                            </td>                                 
                                            <td class="table-info">{{tableReportHead | totalNumbers}} 
                                                <!-- <i class="fa fa-bar-chart"/> -->
                                            </td> 
                                            <td class="table-danger">{{tableReportHead | getPercentage}}</td>
                                        </tr> 
                                        <tr>
                                            <!-- <td>{{div[0].division}}</td> -->
                                            <td>Full Payments</td>
                                            <td v-for="(cld,ind) in tableReportHead" :key="ind" > 
                                                <span>
                                                    &#8358; {{cld.amountData.sumFulPaidAmt | toCurrency}}
                                                </span> 
                                            </td>                                 
                                            <td class="table-info">&#8358; {{tableReportHead | totalPaidAmount | toCurrency}} 
                                                <!-- <i class="fa fa-bar-chart"/> -->
                                            </td> 
                                            <td class="table-danger">{{tableReportHead | getFullPercentage}}</td>
                                        </tr>
                                        <tr>
                                            <!-- <td>{{div[0].division}}</td> -->
                                            <td>Part Payments</td>
                                            <td v-for="(cld,ind) in tableReportHead" :key="ind" > 
                                                <span>
                                                    &#8358; {{cld.amountData.sumPartPaid | toCurrency}}
                                                </span> 
                                            </td>                                 
                                            <td class="table-info">&#8358; {{tableReportHead | totalPartAmount | toCurrency}} 
                                                <!-- <i class="fa fa-bar-chart"/> -->
                                            </td> 
                                            <td class="table-danger">{{tableReportHead | getPartPercentage}}</td>
                                        </tr>
                                        <tr>
                                            <!-- <td>{{div[0].division}}</td> -->
                                            <td>Outstanding</td>
                                            <td v-for="(cld,ind) in tableReportHead" :key="ind" > 
                                                <span>
                                                    &#8358; {{cld.amountData.sumOwingAmt | toCurrency}}
                                                </span> 
                                            </td>                                 
                                            <td class="table-info">&#8358; {{tableReportHead | totalOutstandingtAmount | toCurrency}} 
                                                <!-- <i class="fa fa-bar-chart"/> -->
                                            </td> 
                                            <td class="table-danger">{{tableReportHead | getOutstandingPercentage}}</td>
                                        </tr>                                                   
                                    </tbody>
                                </table><br><br>
                            </div>
                            <b-row>
                                <b-col lg="12">
                                    <div class="row">
                                        <b-col md="6">
                                            <b-card v-if="sessionTermDetails.session != null" :title="SelectedSes + ' ' + sessionTermDetails.term.term_name +' Fees Breakdown'" class="main-card mb-3">
                                                 <!-- <div class="row">
                                                    <div class="col-12 col-md-12 mb-3">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Session</span>
                                                            </div>
                                                                                                        <select class="form-control custom-select" v-model="sessionID">
                                                                <option v-for="ses in sessions" :value="ses.id" :key="ses.id">{{ses.sesname}}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                 </div> -->
                                                <SessionChart v-if="filter.sessionTermID != ''" :sessionTermID="filter.sessionTermID" :key="filter.sessionTermID"></SessionChart>
                                            </b-card>
                                        </b-col>
                                        <b-col md="6">
                                            <b-card v-if="selected_year != ''" :title="'Year ' + selected_year + '  Fee Distribution'" class="main-card mb-3">
                                                <!-- <div class="row">                                                            
                                                    <div class="col-12 col-md-12 mb-3">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Years</span>
                                                            </div>
                                                            <select class="form-control custom-select" v-model="selectedYear">
                                                                <option v-for="year in years" :value="year" :key="year">{{year}}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <yearChart v-if="filter.sessionTermID != ''" :selected_year="selected_year" :key="filter.sessionTermID"></yearChart>
                                            </b-card>
                                        </b-col>
                                    </div>
                                </b-col>
                                <b-col lg="12">
                                    <div class="row">
                                        <b-col md="12">
                                            <b-card :title="SelectedSes + ' ' + sessionTermDetails.term.term_name + ' ' + PaynameDetails.name + ' Fees Breakdown'" class="main-card mb-3">
                                                <VueElementLoading :active="barLoading" spinner="line-scale" color="var(--primary)" /> 
                                                <bar :chartData="chartData"></Bar>
                                            </b-card>
                                        </b-col>
                                    </div>
                                </b-col>
                            </b-row>
                        </div>
                        <div class="col-12 col-md-3 card pt-2">
                            <h5>Summary of all fees</h5>
                            <table width="100%" class="table table-sm table-striped table-bordered table-hover ">
                                <tbody>
                                <tr>
                                    <td><strong>Today (NGN)</strong> </td>
                                    <td>{{todayAmount | toCurrency}}
                                    </td>
                                </tr>  
                                <tr>
                                    <td><strong>This Week (NGN)</strong> </td>
                                    <td>{{weekAmount | toCurrency}}</td>
                                </tr>
                                <tr>
                                    <td><strong>This Month (NGN)</strong></td>
                                    <td>{{monthAmount | toCurrency}}
                                    </td>
                                </tr>  
                                <tr>
                                    <td><strong>This Term (NGN)</strong> </td>
                                    <td>{{termAmount | toCurrency}}</td>
                                </tr>
                                <tr>
                                    <td><strong>This Year (NGN)</strong> </td>
                                    <td>{{yearAmount | toCurrency}}</td>
                                </tr>                   
                                </tbody>
                            </table>                            
                            <br>
                            <h5>Summary of <b>{{PaynameDetails.name}}</b> </h5>
                            <table class="table table-sm table-striped table-bordered table-hover ">
                                <tbody>
                                <tr>
                                    <td><strong>Today (NGN)</strong> </td>
                                    <td>{{PaynametodayAmount | toCurrency}}
                                    </td>
                                </tr>  
                                <tr>
                                    <td><strong>This Week (NGN)</strong> </td>
                                    <td>{{PaynameweekAmount | toCurrency}}</td>
                                </tr>
                                <tr>
                                    <td><strong>This Month (NGN)</strong></td>
                                    <td>{{PaynamemonthAmount | toCurrency}}
                                    </td>
                                </tr>  
                                <tr>
                                    <td><strong>This Term (NGN)</strong> </td>
                                    <td>{{PaynametermAmount | toCurrency}}</td>
                                </tr>
                                <tr>
                                    <td><strong>This Year (NGN)</strong> </td>
                                    <td>{{PaynameyearAmount | toCurrency}}</td>
                                </tr>                   
                                </tbody>
                            </table>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- View Report stat  -->
      <b-modal id="payview" hide-footer title="Report statistics">
        <reportStat :my_modal="this.$bvModal" :filterdata="filter" :class_id="class_id"/>
      </b-modal>
    <!-- View pay list  -->
      <b-modal id="paylist" size="lg" hide-footer title="Payment List">
        <paylist :my_modal="this.$bvModal" :overview="'overview'" :filterdata="filter" :class_id="class_id"/>
      </b-modal>
    <!-- View debtor list  -->
      <b-modal id="debtorlist" size="lg" hide-footer title="Debtors List">
        <debtorlist :my_modal="this.$bvModal" :overview="'overview'" :filterdata="filter" :class_id="class_id"/>
      </b-modal>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import reportStat from "./ReportStat";
import paylist from "../PayList/PayList";
import debtorlist from "../DebtorList/DebtorList";
import yearChart from './yearChart';
import SessionChart from './SessionChart';
import bar from './Bar';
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
        reportStat,
        yearChart,
        SessionChart,
        VueElementLoading,
        paylist,
        debtorlist,
        bar
    },
     data(){
        return{
            filter: {
                paynameID: '',
                status: 'paid',
                sessionTermID: '',
            },
            actLoading:false,
            barLoading: false,
            sesterm: [],
            payNames: [],
            divisions: [],
            Loading: false,
            subschid: this.$cookies.get("current_sub_school"),
            classes:[],
            todayAmount: '',  
            weekAmount: '',
            monthAmount: '',  
            termAmount: '',  
            yearAmount: '',
            PaynametodayAmount: '',  
            PaynameweekAmount: '',
            PaynamemonthAmount: '',  
            PaynametermAmount: '',  
            PaynameyearAmount: '',
            PaynameDetails: {},
            sessionTermDetails: {},
            tableReportHead: [],
            tableReportBody: [],
            sessionID: '',
            sessions:[],
            SelectedSes: '',
            selected_year: '',
            selectedYear: new Date().getFullYear(),
            class_id:'',
            chartData: {}
        }
    },
     methods:{
        // function to get all session
        getAllSesterm(){
            this.Loading = true;
            axios
            .get(this.$route("bursary.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;
                this.filter.sessionTermID = res.data.burActiveSesTerm.value                
            })
            .catch(err => {
                // swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            });
        },
          //get all payment name
        getPayName(url = false) { 
            this.Loading = true;
            let uri = url ? url : this.$route("bursary.get.payname.report");
            axios
                .get(uri)
                .then((res) => {
                this.Loading = false;
                this.payNames = res.data;
                this.filter.paynameID = this.payNames[0].id
                })
                .catch((err) => {
                this.Loading = false;
                // swal("Error", this.getMessage("fetchError", ['Payment Name']), "error");
                })
        },
        getClasses(){
            this.Loading = true;
            axios
                .get(this.$route("academics.subschool.classes", this.subschid))
                .then((res) => {
                    this.classes = res.data;           
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        summaryOFAllFees(){
            this.Loading = true;
            axios
                .get(this.$route("bursary.summary.fees.all"))
                .then((res) => {
                    this.todayAmount = res.data.todayAmount;  
                    this.weekAmount = res.data.weekAmount;  
                    this.monthAmount = res.data.monthAmount;  
                    this.termAmount = res.data.termAmount;  
                    this.yearAmount = res.data.yearAmount;  
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        summaryOFFee(){
            this.Loading = true;
            let id = this.filter.paynameID
            axios
                .get('/bursary/summary/fee/'+id)
                .then((res) => {
                    this.PaynametodayAmount = res.data.todayAmount;  
                    this.PaynameweekAmount = res.data.weekAmount;  
                    this.PaynamemonthAmount = res.data.monthAmount;  
                    this.PaynametermAmount = res.data.termAmount;  
                    this.PaynameyearAmount = res.data.yearAmount;                     
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getFIlter(){
            this.Loading = true;
            axios
                .post(this.$route("bursary.report.filter-details"), this.filter)
                .then((res) => {
                    this.sessionTermDetails = res.data.sessionTermDetails  
                    this.PaynameDetails = res.data.PaynameDetails 
                    
                    let split_array = this.sessionTermDetails.session.sesname.split('/');
                    this.selected_year = split_array[1];                   
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });            
        },
        getDivisionTableRecord(){
            this.actLoading = true;
            this.Loading = true;
            axios
                .post(this.$route("bursary.report.table"), this.filter)
                .then((res) => {
                    this.tableReportHead = res.data.tableReportHead;         
                    this.tableReportBody = res.data.tableReportBody; 
                    if(res.status == 200){
                        this.actLoading = false;
                    }
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getAllSessins(){
            this.Loading = true;
            axios
                .get(this.$route("app.sessions"))
                .then((res) => {
                    this.sessions = res.data;  
                    this.sessionID =  this.sessions[0].id
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getSummaryAnalytics(){
            this.Loading = true;
            this.barLoading = true;
            axios
                .get('/bursary/overview/all_report/' + this.filter.sessionTermID + '/' + this.filter.paynameID)
                .then((res) => {
                    this.chartData = res.data;
                    if(res.status == 200){
                        this.barLoading = false;
                    }
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        // function to query DB based on the Student selected
        filterchange(){
            this.getFIlter();
            this.summaryOFFee();
            this.getDivisionTableRecord();
            this.getSummaryAnalytics();
        },

        //paylist modal
        paylist(paylist, class_id){
            this.class_id = class_id;
            this.$bvModal.show('paylist', class_id)
        },

        //paylist modal
        payview(class_id){
            this.class_id = class_id;
            this.$bvModal.show('payview')
        },

        //debtorlist modal
        debtorlist(debtorlist, class_id){
            this.class_id = class_id;
            this.$bvModal.show('debtorlist', class_id)
        },
    },
    filters: {
        toCurrency(value) {
            return Number(value).toLocaleString() ;
        },
        totalNumbers(value){
            let pnpT = 0
            let regT = 0
            value.forEach(e => {
                pnpT = Number(pnpT + e.pnpSum)
                regT = Number(regT + e.reg)
            });
            return pnpT + ' of ' + regT
        },
        totalPaidAmount(value){
            let pnpAmt = 0
            value.forEach(e => {
                pnpAmt = Number(pnpAmt + e.amountData.sumFulPaidAmt)
            });
            return pnpAmt;
        },
        totalPartAmount(value){
            let pnpAmt = 0
            value.forEach(e => {
                pnpAmt = Number(pnpAmt + e.amountData.sumPartPaidAmt)
            });
            return pnpAmt;
        },
        totalOutstandingtAmount(value){
            let pnpAmt = 0
            value.forEach(e => {
                pnpAmt = Number(pnpAmt + e.amountData.sumOwingAmt)
            });
            return pnpAmt;
        },
        getPercentage(value){
            let pnpT = 0
            let regT = 0
            value.forEach(e => {
                pnpT = Number(pnpT + e.pnpSum)
                regT = Number(regT + e.reg)
            });   
            var num = Number(pnpT/regT) * 100            
            return  num.toFixed(2) + '%'
        },
        getFullPercentage(value){
            let pnpT = 0
            let regT = 0
            value.forEach(e => {
                pnpT = Number(pnpT + e.amountData.sumFulPaidAmt)
                regT = Number(regT + e.amountData.totalRegAmt)
            });   
            var num = Number(pnpT/regT) * 100            
            return  num.toFixed(2) + '%'
        },
        getPartPercentage(value){
            let pnpT = 0
            let regT = 0
            value.forEach(e => {
                pnpT = Number(pnpT + e.amountData.sumPartPaidAmt)
                regT = Number(regT + e.amountData.totalRegAmt)
            });   
            var num = Number(pnpT/regT) * 100            
            return  num.toFixed(2) + '%'
        },
        getOutstandingPercentage(value){
            let pnpT = 0
            let regT = 0
            value.forEach(e => {
                pnpT = Number(pnpT + e.amountData.sumOwingAmt)
                regT = Number(regT + e.amountData.totalRegAmt)
            });   
            var num = Number(pnpT/regT) * 100            
            return  num.toFixed(2) + '%'
        },
    },
    mounted(){        
        this.getAllSesterm();        
        this.getClasses();
        this.summaryOFAllFees();        
        this.getPayName();
        this.getAllSessins();
    },
    watch:{
        payNames:function() {
            this.getFIlter();
            this.summaryOFFee();
            this.getDivisionTableRecord();
            this.getSummaryAnalytics();
        },
        sessionID:function(){
            this.sessions.forEach(ses => {
                if(this.sessionID == ses.id){
                    this.SelectedSes = ses.sesname
                }
            });
        }
    },
    computed : {
        years () {
        const year = new Date().getFullYear()
        return Array.from({length: year - 1900}, (value, index) => 1901 + index)
        }
    }

}

</script>

<style scoped>

</style>