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
                                        <h6>NGN {{  current && current.total_schedule_amount_expected }}</h6>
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
                                        <h6>NGN  {{  current && current.total_transaction_amount }}</h6>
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
                                        <h6>NGN {{  current && current.total_schedule_amount_expected - current.total_transaction_amount }}</h6>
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
            <div class="card-header-tab ">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">

                        <div class="col-sm-12 pt-3 ">
                            <h4>{{(current && current.user  &&  current.user.fname + ' ' +   current.user.lname)}} Payment List</h4>
                        </div>
                    </div>
                </div>
                <div class="card-hover-shadow mb-3 card">
                    <div class="card-body">
                        <!-- <h4><b>{{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}}</b></h4> -->
                        <table class="table table-striped table-sm table-bordered table-hover table-responsive-sm">
                            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                            <thead>
                                <tr class=text-center >
                                    <th>Session/Term</th>
                                    <!-- <th width="7%">Student Image</th> -->
                                    <th>Payment Items</th>
                                    <th>Amount</th>
                                    <th>Amount Paid (NGN)</th>
                                    <!-- <th>Transaction Date</th> -->
                                    <th>Balance</th>
                                    <th>Cumulative</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center font-weight-bolder" v-for="(trans, index) in (current && current.transactions)" :key="index">
                                    <td rowspan="4" class="text-left">2020/2021 - First Term</td>
                                    <td class="text-left">{{ trans && trans.bursary_schedules && trans.bursary_schedules.paymentname && trans.bursary_schedules.paymentname.name }}</td>
                                    <td>{{ trans && trans.bursary_schedules  && trans.bursary_schedules.amount }}</td>
                                    <td>{{ trans && trans.amount_paid }}</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>{{trans && trans.bursary_schedules.amount - trans.amount_paid  }}</td>
                                    <td>100,000</td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td rowspan="3" class="text-left">2020/2021 - First Term</td>
                                    <td class="text-left">Terminal Examinations</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td class="text-left">Medicals</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td class="text-left">Peep & Utility</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                
                                <tr class="text-center font-weight-bolder" v-for="(trans, index) in (current && current.transactions)" :key="index">
                                    <td rowspan="4" class="text-left">2020/2021 - Second Term</td>
                                    <td class="text-left">{{ trans && trans.bursary_schedules && trans.bursary_schedules.paymentname && trans.bursary_schedules.paymentname.name }}</td>
                                    <td>{{ trans && trans.bursary_schedules  && trans.bursary_schedules.amount }}</td>
                                    <td>{{ trans && trans.amount_paid }}</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>{{trans && trans.bursary_schedules.amount - trans.amount_paid  }}</td>
                                    <td></td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td rowspan="3" class="text-left">2020/2021 - Second Term</td>
                                    <td class="text-left">Terminal Examinations</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td class="text-left">Medicals</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td class="text-left">Peep & Utility</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                
                                <tr class="text-center font-weight-bolder" v-for="(trans, index) in (current && current.transactions)" :key="index">
                                    <td rowspan="4" class="text-left">2020/2021 - Third Term</td>
                                    <td class="text-left">{{ trans && trans.bursary_schedules && trans.bursary_schedules.paymentname && trans.bursary_schedules.paymentname.name }}</td>
                                    <td>{{ trans && trans.bursary_schedules  && trans.bursary_schedules.amount }}</td>
                                    <td>{{ trans && trans.amount_paid }}</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>{{trans && trans.bursary_schedules.amount - trans.amount_paid  }}</td>
                                    <td></td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td rowspan="3" class="text-left">2020/2021 - Third Term</td>
                                    <td class="text-left">Terminal Examinations</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td></td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td class="text-left">Medicals</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                <tr class="text-center font-weight-bolder" >
                                    <td class="text-left">Peep & Utility</td>
                                    <td>50,000</td>
                                    <td>25,000</td>
                                    <!-- <td>{{ trans && trans.trans_date }}</td> -->
                                    <td>25,000</td>
                                    <td>100,000</td>
                                </tr>
                                <tr  class="text-center font-weight-bolder">
                                    <td></td>
                                    <td class="text-left">Total</td>
                                    <td>5,750,000</td>
                                    <td>4,800,000</td>
                                    <td>950,000</td>
                                    <td>24,550,000</td>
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
                    <button type="button" class="mr-2 btn btn-link btn-sm float-right" >Close</button>
                </div>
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

        }
    },
    mounted(){
        // console.log(this.current,1223);
    }

}
</script>
<style scoped>
.card-header.text-center {
    text-align: center;
}
</style>