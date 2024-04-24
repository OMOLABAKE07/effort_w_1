<template>
    <div class="card container-fluid">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                    <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
                    <li class="breadcrumb-item active" aria-current="page">Payment List</li>
                </ol>
            </nav>
        </div>
        <div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row ">
                    <!-- Display Compulsory Fees -->
                    <div class="col-md-4 col-sm-12 ">
                        <div class="title text-center d-flex align-items-left justify-content-center">
                            <i class="lnr-laptop-phone one text-warning opacity-8  small-icon"></i>
                            <h5 class="text-success title-txt pr-5">Compulsory Fees</h5>
                        </div>
                        <div class="layout">
                            <div class="top">
                                <div class="card widget-chart widget-chart2 bg-vicious-stance">
                                    <div class="widget-chart-content text-white">
                                        <div class="widget-chart-flex justify-content-center">
                                            <div class="widget-title">
                                                <h6>Total Expected</h6>
                                                <div class="">
                                                    <span class="widget-numbers text-warning">{{
                compulsoryTotal | toCurrency }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bottom bg-vicious-stance">
                                <div class="left">
                                    <div class="widget-title text-center text-white">
                                        <span><b>Total Paid:</b></span> <br>
                                        <span style="color: #6dfcb2; " class="widget-numbers">{{ totalPaid |
                toCurrency }}</span>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="widget-title text-center text-white">
                                        <span><b>Balance:</b></span> <br>
                                        <span class="widget-numbers" style="color: #6dfcb2;">{{ totalBalance |
                toCurrency }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Display Optional Fees -->
                    <div class="col-md-4 col-sm-12 ">
                        <div class="title text-center d-flex align-items-center justify-content-center">
                            <i class="lnr-graduation-hat oneOpt1 text-danger"></i>
                            <h5 class="text-success title-txt pr-5">Optional Fees</h5>
                        </div>
                        <div class="layout">
                            <div class="top">
                                <div class="card widget-chart widget-chart2 bg-vicious-stance">
                                    <div class="widget-chart-content text-white">
                                        <div class="widget-chart-flex justify-content-center">
                                            <div class="widget-title text-bold">
                                                <h6>Total Expected</h6>
                                                <span class="widget-numbers text-warning">{{ optionalTotal | toCurrency
                                                    }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bottom bg-vicious-stance">
                                <div class="left">
                                    <div class="widget-title text-center text-white">
                                        <span><b>Total Paid:</b></span> <br>
                                        <span class="widget-numbers" style="color: #6dfcb2;">{{ totalPaid |
                toCurrency }}</span>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="widget-title text-center text-white">
                                        <span><b>Balance:</b></span> <br>
                                        <span class="widget-numbers" style="color: #6dfcb2;">{{ totalBalance |
                toCurrency }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12 ">
                        <div class="title text-center d-flex align-items-center justify-content-center">
                            <i class="lnr-apartment one text-warning"></i>
                            <h5 class="text-success title-txt2">Outstanding Fees</h5>
                        </div>
                        <div class="widget-chart2 bg-vicious-stance custom-widget">
                            <div class="widget-chart-content justify-content-center text-white widget-chart-flex">
                                <div class="widget-title">
                                    <h6>Total Expected</h6>
                                    <div class="">
                                        <span class="widget-numbers text-warning">{{ totalOutstandingBalance |
                toCurrency }}</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="p-4">
                        <div class="row">
                            <!-- <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session-Term</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.sessionTermID">
                                        <option value="">-- Select Term --</option>
                                        <option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
                                            {{
                                                ses_term.session.sesname + " - " + ses_term.term.term_name
                                            }}
                                        </option>
                                    </select>
                                </div>
                            </div> -->
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Programme</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.progId"
                                        @change="getClasses()">
                                        <option value="">-- Select Programme --</option>
                                        <option v-for="prog in programmes" :key="prog.id" :value="prog.id">
                                            {{ prog.prog_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getClassesLoading == true">
                                            <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                        </span>
                                        <span class="input-group-text" v-else>Class</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.classDescId">
                                        <option value="">-- Select Classes --</option>
                                        <option v-for="class_desc in class_descriptions"
                                            :key="class_desc.class_description_id"
                                            :value="class_desc.class_description_id">
                                            {{ class_desc.className }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3" v-if="filter.classDescId && filter.progId">
                                <button class="btn btn-alternate btn-sm" @click="newClassPayment()">
                                    <i class="fa fa-sync-alt"></i> Fetch Payment List
                                </button>
                            </div>
                            <!-- <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Search Filter</span>
                                    </div>
                                    <input type="text" @keyup.enter="searchData" v-model="filter.search"
                                        class="form-control" placeholder="Name, Student ID, email or Phone Number" />
                                </div>
                            </div> -->
                            <!-- <div class="col-12 col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Payment Type</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.status">
                                        <option value="COMPULSORY"> COMPULSORY </option>
                                        <option value="OPTIONAL"> OPTIONAL </option>
                                    </select>
                                </div>
                                <has-error :form="form" field="payType"></has-error>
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
                                                <i class="fa fa-file-excel-o mr-2" aria-hidden="true" />
                                                <span>View In CSV Format</span>
                                                <i class="fa fa-spinner fa-pulse fa-fw"
                                                    v-if="showPrintExcelLoading == true"></i>
                                            </button>
                                            <button class="btn btn-md btn-focus ml-3" type="button" @click="printDemo">
                                                <i class="fa fa-print mr-2" aria-hidden="true" />
                                                <span>Print Payment List</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                <thead>
                                    <th>#</th>
                                    <th width="7%">Student Image</th>
                                    <th>Student Name</th>
                                    <!-- <th>Outstanding</th> -->
                                    <!-- <th>Outstanding Opt. Fees</th> -->
                                    <th>Total Compulsory Bill</th>
                                    <th>Total Optional Bill</th>
                                    <th>Total Payable</th>
                                    <th>Total Paid</th>
                                    <th>Balance</th>
                                    <th width="8%">Action </th>
                                </thead>
                                <tbody>
                                    <tr v-for="(student, index) in paymentList" :key="student.user_id">
                                        <td> {{ index + 1 }}</td>
                                        <td>
                                            <div class="img float-left mr-3">
                                                <a :href="student.users.image" target="_blank">
                                                    <img class="img-fluid rounded-circle" :src="student.image">
                                                </a>
                                            </div>
                                        </td>
                                        <td> {{ student.users.fname }} {{ student.users.lname }} {{ student.users.mname
                                            }}
                                            <br> <b class="text-muted">{{ student.users.user_id }}</b>
                                        </td>
                                        <!-- <td>{{ student.total_schedule_amount_expected - student.total_transaction_amount
                                            }} </td> -->
                                        <!-- <td>{{ student.total_schedule_amount_expected - student.total_transaction_amount }} </td> -->
                                        <td>{{ student.total_compulsory }}</td>
                                        <td>{{ student.total_optional }}</td>
                                        <td>{{ student.total_payable }}</td>
                                        <td>{{ student.total_paid }}</td>
                                        <td>{{ student.total_balance }}</td>
                                        <td>
                                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                    <span slot="button-content">
                                                        <font-awesome-icon icon="th" />
                                                    </span>
                                                    <button type="button" tabindex="0" class="dropdown-item"
                                                        @click="$bvModal.show('setCurrent'); setCurrent(student)">
                                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                        <b>Student Ledger</b>
                                                    </button>
                                                    <button type="button" tabindex="0" class="dropdown-item"
                                                        @click="$bvModal.show('setCurrentInvoice'); setCurrentInvoice(student)">
                                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                        <b>Invoice</b>
                                                    </button>
                                                    <inertia-link :href="`/bursary/payment/cash/${student.user_id}`"
                                                        target="_blank" type="button" tabindex="0"
                                                        class="dropdown-item">
                                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                        <b>Update Invoice</b>
                                                    </inertia-link>
                                                    <inertia-link :href="`/bursary/wallet`" target="_blank"
                                                        type="button" tabindex="0" class="dropdown-item">
                                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                        <b>Wallet</b>
                                                    </inertia-link>


                                                    <button type="button" tabindex="0" class="dropdown-item">
                                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                        <b>Online Transaction</b>
                                                    </button>
                                                </b-dropdown>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </vue-easy-print>

                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <pagination :links="paymentList.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
            </div>

        </div>
        <!-- change pay schedule modal  -->
        <b-modal id="setCurrent" size="xl" hide-footer title="Change Payment schedule">
            <!-- v-if="userHasPermission('bursary.payhistory.schedule')" -->
            <StudentPay :my_modal="this.$bvModal" :current="current" />
        </b-modal>

        <!-- Modal for the Invoice General -->
        <b-modal id="setCurrentInvoice" size="xl" hide-footer title="Invoice General">
            <!-- Content of the Invoice General modal -->
            <InvoiceGeneral :my_modal="$bvModal" :current="current" />
        </b-modal>

    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import reportFilter from "../reportFilter";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import vueEasyPrint from "vue-easy-print";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import StudentPay from "./StudentPayment.vue";
import InvoiceGeneral from "../InvoiceGeneral/Index.vue";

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
    props: {
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        reportFilter,
        'vue-easy-print': vueEasyPrint,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        Pagination,
        StudentPay,
        InvoiceGeneral

    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            filter: {
                search: "",
                sessionTermID: "",
                classDescId: "",
                progId: '',
                // progId: "",
                paymentType: "",
                status: "COMPULSORY",
            },
            form: {},
            pagination: {},
            classDescName: "",
            getClassesLoading: false,
            paymentList: {},
            loading: false,
            classAnalytics: '',
            sesterm: {},
            class_descriptions: {},
            programmes: {},
            sesTermAll: "",
            Loading: false,
            heading: "Class Ledger",
            subheading: "Manage Class Ledger",
            icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            showPrintExcelLoading: false,
            compulsoryTotal: 0,
            optionalTotal: 0,
            totalPaid: 0,
            totalBalance: 0,
            totalOutstandingBalance: 0,
            // payment_type: "",
            compulsory: '',
            student_registration: [],
            optional: "",
            current: {},
            invoice: null
        }
    },
    filters: {
        toCurrency(value) {
            // Convert value to a number
            const num = parseFloat(value);

            // Check if num is a valid number
            if (!isNaN(num)) {
                // Format the number as Nigerian Naira
                const formatted = new Intl.NumberFormat('en-NG', {
                    style: 'currency',
                    currency: 'NGN',
                    minimumFractionDigits: 2
                }).format(num);

                return formatted;
            } else {
                // If num is not a valid number, return the original value
                return value;
            }
        }
    },
    methods: {
        // openPaymentWithUserId(userId) {
        //     var url = '/payment/cash?user_id' + userId;
        //     window.open(url, '_blank');
        // },
        //set current transaction
        setCurrent(trans) {
            this.current = trans;
        },
        setCurrentInvoice(invoice) {
            this.current = invoice;
        },
        getAllSesterm() {
            this.Loading = true;
            axios
                .get("/sessionterm/subschool")
                .then(res => {
                    this.sesTermAll = res.data.data;
                })
                .catch(err => {
                    console.error("Error fetching session terms:", err);
                })
                .finally(er => {
                    this.Loading = false;
                });
        },
        getPayName(url = false) {
            this.Loading = false;
            let uri = url ? url : this.$route("bursary.get.payname.report");
            axios
                .get(uri)
                .then((res) => {
                    this.Loading = false;
                    this.payNames = res.data;
                    this.filter.paynameID = this.payNames[0].id
                })
                .catch((err) => {
                    console.error("Error fetching payment names:", err);
                })
        },
        // method to get the next page of items
        // getNextPage(page) {
        //     // this.filter.page = page;
        //     this.newClassPayment(this.filter, page);
        // },
        getClasses() {
            this.filter.classDescId = "";
            this.getClassesLoading = true;
            axios
                .post(this.$route("result.admin.upload.classes"), {
                    progId: this.filter.progId,
                })
                .then((res) => {
                    this.class_descriptions = res.data;

                    this.class_descriptions.forEach((class_description) => {
                        Object.assign(class_description, {
                            className:
                                class_description.class_name +
                                "  " +
                                class_description.arm_name.toUpperCase(),
                        });
                    });
                    this.filter.classDescId = this.class_descriptions[0].class_description_id

                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },
        // setClassName(id) {
        //     this.class_descriptions.forEach((class_desc) => {
        //         if (id == "") {
        //             this.classDescName = "";
        //         }
        //         if (class_desc.class_description_id == id) {
        //             this.classDescName = class_desc.className;
        //         }
        //     });
        // },

        getProgramme() {
            this.loading = true;
            axios
                .get("/result/admin/uploads/programme")
                .then((res) => {
                    this.programmes = res.data;
                    this.filter.progId = this.programmes[0].id
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        // searchData() {
        //     this.filter.search = this.search;
        // },
        newClassPayment(filters = null) {
            this.loading = true;
            axios
                .post("/bursary/newClassPayment", { filters: this.filter })
                .then((response) => {
                    // Update data properties with response data
                    this.paymentList = response.data;
                    // this.total_optional_bill = response.data.total_optional;
                    // this.total_compulsory_bill = response.data.total_compulsory;
                    // this.total_payable = response.data.total_payable;
                    // this.total_paid = response.data.total_paid;
                    // this.balance = response.data.total_balance;
                })
                .catch((err) => {
                    this.loading = false;
                    // toastr.error('Error fetching new class payment data:', err);
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        fetchClassAnalytics() {
            const classDescId = this.filter.classDescId;
            const progId = this.filter.progId;

            axios.post('/fetchClassAnalytics', { filters: { classDescId, progId } })
                .then(response => {
                    // Handle the response data here
                    const classAnalytics = response.data;

                    // Now you can use classAnalytics in your frontend code
                    console.log(classAnalytics);

                    // For example, you can update component data properties
                    this.compulsoryTotal = classAnalytics.totalCompulsory;
                    this.optionalTotal = classAnalytics.totalOptional;
                    this.totalPaid = classAnalytics.totalPaid;
                    this.totalBalance = classAnalytics.totalBalance;
                    this.outstandingBalance = classAnalytics.outstandingBalance;
                })
                .catch(error => {
                    console.error('Error fetching class analytics:', error);
                });
        },

        // newClassPayment(filters = null) {
        //     this.loading = true;
        //     axios
        //         .post("/bursary/newClassPayment", { filters: this.filter })
        //         .then((res) => {
        //             this.compulsoryTotal = res.data.Comptransaction;
        //             this.compulsoryPaid = res.data.Compschedule;
        //             this.compulsoryBalance = res.data.Compbalance;
        //             this.optionalTotal = res.data.Optransaction;
        //             this.optionalPaid = res.data.Optionschedule;
        //             this.optionalBalance = res.data.Optbalance;
        //             this.totalOutstandingBalance = res.data.totalOutstandingBalance;
        //             this.paymentList = res.data.student_details;
        //         })
        //         .catch((err) => {
        //             this.loading = false;
        //             toastr.error('Error fetching new class payment data:', err);
        //         })
        //         .finally(() => {
        //             this.loading = false;
        //         });
        // },
        // paymentTypes() {
        //     this.loading = true;
        //     axios.get("/bursary/payment-type")
        //         .then((res) => {
        //             this.payment_type = res.data;
        //             this.paymentOptions = this.payment_type.map(item => item.pay_option);
        //             this.filter.paymentType = this.paymentOptions[0];
        //             // this.compulsory = this.paymentOptions[0]
        //             // this.optional = this.paymentOptions[1]


        //         })
        //         .catch((error) => {
        //             // Handle error
        //             console.error('Error fetching payment data:', error);
        //             // toastr.error("Error fetching payment data");
        //         })
        //         .finally(() => {
        //             this.loading = false;
        //         });
        // },


        printDemo() {
            this.$refs.easyPrint.print();
        },
        generateExcel() {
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
                    console.error("Error generating Excel:", err);
                    swal("Error", err.response.data.message, "error");
                })
                .finally(er => {
                    this.showPrintExcelLoading = false;
                });
        },
    },
    beforeCreate() {
        axios
            .get(this.$route("sessionterm.active"))
            .then((res) => {
                this.st_active = res.data.data.id;
                this.filter.sessionTermID = res.data.data.id;
                //this.session_term = res.data.session + ' - ' + res.data.term;
            })
            .catch((err) => {
                // swal("Error", "Unable to fetch active session-term", "error");
            })
            .finally(() => {
                this.loading = false;
            });
    },
    mounted() {
        // this.getAllSesterm();
        this.getProgramme();
        this.fetchClassAnalytics();
        // this.paymentTypes();
        // this.newClassPayment();
        // this.student_registration = [
    },
    watch: {
        "filter.progId": function () {
            // this.newClassPayment(this.filter);
            this.getClasses();
        },
        "filter.classDescId": function () {
            // this.newClassPayment(this.filter);
        },

        "filter.sessionTermID": function () {
            // this.newClassPayment(this.filter);
        },
    }
}
</script>

<style scoped>
.rounded-circle {
    margin-bottom: 5px;
}

.widget-chart {
    text-align: center !important;
    padding: 0.2rem !important;
    position: relative;
}

.widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 300 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
    font-size: 0.8rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
    font-size: 0.8rem !important;
    line-height: 1.75;
}

.widget-chart .widget-numbers {
    font-weight: 300 !important;
    font-size: 1.5rem !important;
    display: block;
    line-height: 0.2;
    margin: 0.2rem auto;
}

.widget-numbers {
    font-weight: 300 !important;
    font-size: 1.5rem !important;
}


.small-icon-wrapper {
    width: 30px;
    height: 30px;
    width: 30px;
    height: 30px;
}

.small-icon {
    font-size: 25px;
    line-height: 30px;
    text-align: center;
    font-size: 25px;
    line-height: 30px;
    text-align: center;
}

.one {
    margin-top: 20px;
}

.one {
    margin-top: 20px;
}

.oneOpt {
    margin-top: 25px;
}

.oneOpt {
    margin-top: 25px;
}

.oneOpt1 {
    margin-top: 25px;
}

.oneOpt1 {
    margin-top: 25px;
    height: 25px;
    width: 25px;
}

.title-txt {
    margin: 30px 60px 0 10px;
}


.title-txt1 {
    margin: 30px 90px 0 10px;
}


.title-txt2 {
    margin: 30px 90px 0 10px;
}

.layout {
    display: flex;
    flex-direction: column;
    height: auto;
}

.top {
    flex: 1;
    font-weight: 60 !important;
    font-size: 1rem !important;
}

.bottom {
    flex: 1;
    display: flex;
}

.left,
.right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 20 !important;
    font-size: 1rem !important;
}

.card {
    height: 50%;
}

.widget-title {
    padding: 10px 0;
    text-align: center !important;
    font-size: smaller !important;

}

.custom-widget {
    height: 130px;
    /* Set your desired height */
}

.custom-widget .widget-chart-content {
    height: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 20px;
}

.custom-widget .widget-title {
    text-align: center;
}
</style>