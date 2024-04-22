<template>
    <div>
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
                                        <h6>NGN {{ current && current.total_schedule_amount_expected }}</h6>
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
                                        <h6>NGN {{ current && current.total_transaction_amount }}</h6>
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
                                        <h6>NGN {{ current && current.total_schedule_amount_expected -
                current.total_transaction_amount }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card-header-tab ">
                </div>
            </div>
            <!-- <reportFilter @reportFIlter="getPayList($event)" ></reportFilter>    -->


            <div class="col-12">
                <vue-easy-print tableShow ref="easyPrint">
                    <div class="card-header-tab ">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            
                            <div class="col-sm-12 pt-3 ">
                                <h4>{{ (current && current.user && current.user.fname + ' ' + current.user.lname) }} Payment
                                    List</h4>
                                </div>
                            </div>
                            <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                                <div class="col-sm-12">
                                    <div class="text-center bg-body-light py-2 mb-2">
                                        <div class="dt-buttons">
                                            <!-- <button class="btn btn-md btn-focus" type="button" @click="generateExcel()">
                                                <i class="fa fa-file-excel-o mr-2" aria-hidden="true" />
                                                <span>View In CSV Format</span>
                                                <i class="fa fa-spinner fa-pulse fa-fw"
                                                    v-if="showPrintExcelLoading == true"></i>
                                            </button> -->
                                            <button class="btn btn-md btn-focus ml-3" type="button" @click="printDemo">
                                                <i class="fa fa-print mr-2" aria-hidden="true" />
                                                <span>Print Payment List</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                </div>
                <div class="card-hover-shadow mb-3 card">
                    <div class="card-body">
                        <!-- <h4><b>{{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}}</b></h4> -->
                        <table class="table table-striped table-sm table-bordered table-hover table-responsive-sm">
                            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                            <thead>
                                <tr class="text-center">
                                    <th width="3%">#</th>
                                    <th width="15%">Session/Term</th>
                                    <th width="20%">Payment Items</th>
                                    <th width="15%">Amount</th>
                                    <th width="12%">Amount Paid (NGN)</th>
                                    <th width="20%">Balance</th>
                                    <th width="15%">Cumulative</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center font-weight-bolder"
                                    v-for="(trans, index) in  (current && current.session_terms)" :key="index">
                                    <!-- <td>
                                        {{ trans}}
                                    </td> -->
                                    <td>
                                        {{ index + 1 }}
                                    </td>


                                    <td rowspan="3" class="text-left">
                                        {{ trans.session.sesname + '/' + trans.term.term_name }}
                                    </td>
                                    <td>
                                        <table style="width: 100% !important;"
                                            class="table table-striped table-bordered-none">
                                            <tbody>
                                                <tr v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    <td>
                                                        {{ transaction.name }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td>
                                        <table style="width: 100% !important;"
                                            class="table table-striped table-bordered-none">
                                            <tbody>
                                                <tr v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    <td>
                                                        {{ transaction.amount }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td>
                                        <table style="width: 100% !important;"
                                            class="table table-striped table-bordered-none">
                                            <tbody>
                                                <tr v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    <td>
                                                        {{ transaction.amount_paid }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td>
                                        <table style="width: 100% !important;"
                                            class="table table-striped table-bordered-none">
                                            <tbody>
                                                <tr v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    <td>
                                                        {{ transaction.amount - transaction.amount_paid }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td>
                                        <table style="width: 100% !important;"
                                            class="table table-striped table-bordered-none">
                                            <tbody>
                                                <tr v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    <td>
                                                        {{ transaction.amount - transaction.amount_paid }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>

                                    <!-- <td class="text-left">
                                        <table>
                                            <td></td>
                                            <ul>
                                                <li v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    {{ transaction.name }}
                                                </li>
                                            </ul>
                                        </table>
                                    </td>
                                    <td class="text-left">
                                        <template>
                                            <ul>
                                                <li v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    {{ transaction.amount }}
                                                </li>
                                            </ul>
                                        </template>
</td>
<td class="text-left">
    <template>
                                            <ul>
                                                <li v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    {{ transaction.amount_paid }}
                                                </li>
                                            </ul>
                                        </template>
</td>
<td class="text-left">
    <template>
                                            <ul>
                                                <li v-for="(transaction, idx) in trans.transactions" :key="idx">
                                                    {{ transaction.amount - transaction.amount_paid }}
                                                </li>
                                            </ul>
                                        </template>
</td> -->
                                </tr>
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
                    <button type="button" class="mr-2 btn btn-link btn-sm float-right">Close</button>
                </div>
                </vue-easy-print>
            </div>
        </div>

        <div>

        </div>
    </div>

</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import vueEasyPrint from "vue-easy-print";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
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

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    props: ['current'],
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        'vue-easy-print': vueEasyPrint,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,

    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Payment List",
            subheading: "Manage Payment List",
            icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            loading: false,
          

        }
    },
    methods: {
        printDemo() {
            this.$refs.easyPrint.print();
        }
    },
    computed: {
        transactions() {
            if (!this.current || !this.current.transactions) return [];
            const transactions = this.current.transactions.map(trans => ({
                sesTerm: `${trans.session.sesname} ${trans.term.term_name}`,
                paymentName: trans.bursary_schedules.paymentname.name,
                amount: trans.bursary_schedules.amount,
                amountPaid: trans.amount_paid,
                balance: trans.bursary_schedules.amount - trans.amount_paid,
                cumulative: trans.bursary_schedules.amount - trans.amount_paid // Assuming cumulative is the same as balance
            }));
            console.log(transactions); // Add this line to check the content of transactions
            return transactions;
        }
    },
    mounted() {
        // console.log(this.current,1223);
    }

}
</script>
<style scoped>
.card-header.text-center {
    text-align: center;
}

ul {
    list-style-type: none;
}
</style>
