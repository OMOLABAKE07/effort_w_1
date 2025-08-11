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
                                        <h6>NGN {{ current && Number(current.total_payable).toLocaleString() }}</h6>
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
                                        <h6>NGN {{ current && Number(current.total_paid).toLocaleString() }}</h6>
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
                                        <h6>NGN {{ current && Number(current.total_balance).toLocaleString() }}</h6>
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

                            <div class="col-sm-6 pt-3 ">
                                <h4>{{ (current && current.users && current.users.fname + ' ' + current.users.lname)
                                }}'s &nbsp;&nbsp;
                                    Payment
                                    Ledger</h4>
                            </div>
                            <div class="col-sm-6 pt-3">
                                <button class="btn btn-md btn-focus ml-3 hide-on-print" type="button"
                                    @click="printDemo">
                                    <i class="fa fa-print mr-2" aria-hidden="true" />
                                    <span>Print Payment Ledger</span>
                                </button>
                            </div>

                        </div>
                        <div class="card-hover-shadow mb-3 card">
                        </div>
                        <div class="card-body">
                            <!-- <h4><b>{{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}}</b></h4> -->
                            <table class="table table-sm table-bordered table-hover table-responsive-sm">
                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                <thead>
                                    <tr class="text-left">
                                        <th width="15%">Session/Term</th>
                                        <th width="23%">Payment Items</th>
                                        <th width="15%">Amount</th>
                                        <th width="15%">Amount Paid (NGN)</th>
                                        <th width="15%">Balance</th>
                                        <th width="14%">Cumulative</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(student, index) in class_ledger">
                                        <tr v-if="index == 0 ||
                                            student.session_term_id !== class_ledger[index - 1].session_term_id"
                                            class="text-left font-weight-bolder" :key="index">
                                            <td>{{ student.session_name + '/' + student.term_name }}</td>
                                            <td>{{ student.payment_item }}</td>
                                            <td>{{ Number(student.sched_amount).toLocaleString() }}</td>
                                            <td>{{ Number(student.amount_paid).toLocaleString() }}</td>
                                            <td>{{ Number(student.balance_amount).toLocaleString() }}</td>
                                            <td>{{ getCumulative(index) }}</td>
                                            <td class="text-center">
                                                <button v-if="Number(student.amount_paid) === 0"
                                                    class="btn btn-sm btn-danger"
                                                    @click="deleteInvoice(student.invoice_id)">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                            <!-- <td>{{ }}</td> -->
                                        </tr>
                                        <tr v-else class="text-left font-weight-bolder" :key="`data-${index}`">
                                            <td></td>
                                            <td>{{ student.payment_item }}</td>
                                            <td>{{ Number(student.sched_amount).toLocaleString() }}</td>
                                            <td>{{ Number(student.amount_paid).toLocaleString() }}</td>
                                            <td>{{ Number(student.balance_amount).toLocaleString() }}</td>
                                            <td>{{ getCumulative(index) }}</td>
                                            <!-- <td>{{ }}</td> -->
                                            <td class="text-center">
                                                <button v-if="Number(student.amount_paid) === 0"
                                                    class="btn btn-sm btn-danger"
                                                    @click="deleteInvoice(student.invoice_id)">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <!-- Total Row -->
                                    <tr class="text-left font-weight-bolder total">
                                        <td colspan="2">Total</td>
                                        <td>{{ getTotal('sched_amount') }}</td>
                                        <td>{{ getTotal('amount_paid') }}</td>
                                        <td>{{ getTotal('balance_amount') }}</td>
                                        <td>{{ getCumulative(class_ledger.length - 1) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </vue-easy-print>
                <div class="col-md-12">
                    <button type="button" class="mr-2 btn btn-link btn-sm float-right">Close</button>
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
import vueEasyPrint from "vue-easy-print";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import toastr from "toastr";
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
import Student from "../../UsersManager/Student.vue";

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
        'vue-easy-print': vueEasyPrint,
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

            class_ledger: [],

        }
    },
    methods: {
        getCumulative(index) {
            // Calculate cumulative sum up to the current row
            let cumulativeSum = 0;
            for (let i = 0; i <= index; i++) {
                cumulativeSum += parseFloat(this.class_ledger[i].balance_amount);
            }
            // Return the cumulative sum
            return Number(cumulativeSum).toLocaleString();
        },
        getTotal(property) {
            // Calculate the total of a specific property in class_ledger data
            const totalSum = this.class_ledger.reduce((total, student) => {
                const value = parseFloat(student[property]);
                return isNaN(value) ? total : total + value;
            }, 0);

            // Return the formatted total sum
            return Number(totalSum).toLocaleString() || 0;

        },
        fetchClassLedger() {
            this.loading = true;
            axios
                .post("/bursary/fetch_modal_data", { user_id: this.user_id })
                .then((response) => {
                    this.class_ledger = response.data;
                })
                .catch((err) => {
                    // Handle error
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        deleteInvoice(invoiceId) {
            this.$swal({
                icon: "warning",
                title: "Delete Student Invoice",
                text: "Are you sure you want to Perform this operation ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.loading = true;
                    let url = "/bursary/delete-invoice";
                    axios
                        .post(url, {
                            invoice_id: invoiceId
                        })
                        .then((res) => {
                            toastr.success("Invoice Deleted Successfully");
                            this.fetchClassLedger();
                        })


                        .catch((err) => {

                        })
                        .finally(() => {
                            this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },


        printDemo() {
            const btn = document.querySelectorAll('.hide-on-print');
            btn.forEach((btn) => {
                btn.style.display = 'none';
            });
            this.$refs.easyPrint.print();
        },
    },
    mounted() {
        this.user_id = this.current.user_id;
        this.fetchClassLedger()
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

.total {
    font-size: 18px;
}
</style>
