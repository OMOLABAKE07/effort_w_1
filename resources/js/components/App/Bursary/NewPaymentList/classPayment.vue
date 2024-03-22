<template>
    <div>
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
        <div class="card container-fluid">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row ">
                    <div class="col-md-4 col-sm-12 ">
                        <div class="title text-center d-flex align-items-center justify-content-center">
                            <i class="lnr-laptop-phone one text-warning opacity-8  small-icon"></i>
                            <h4 class="text-success title-txt pr-5">Compulsory Fees</h4>
                        </div>
                        <div class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left b-color">
                            <div class="widget-chart-content text-white">
                                <div class="widget-chart-flex">
                                    <div class="widget-title pl-3">
                                        <span>Total Expected</span>
                                        <span class="widget-numbers1 text-warning">{{ compulsoryTotal }}</span>
                                    </div>
                                    <!-- Update with actual total paid and balance data -->
                                    <div class="widget-subtitle opacity-7 pl-3">
                                        <span>Total Paid: <span class="text-right"
                                                style="color: #6dfcb2; font-weight:500; font-size: 16px">{{
                compulsoryPaid }}</span></span><br>
                                        <span>Balance: <span class="ml-3 text-right"
                                                style="color: #6dfcb2; font-weight:500; font-size: 16px">{{
                compulsoryBalance }}</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12 ">
                        <div class="title text-center d-flex align-items-center justify-content-center">
                            <i class="lnr-graduation-hat oneOpt1 text-danger"></i>
                            <h4 class="text-success title-txt1 pr-5">Optional Fees</h4>
                        </div>
                        <div class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left b-color">
                            <div class="widget-chart-content text-white">
                                <div class="widget-chart-flex">
                                    <div class="widget-title pl-3">
                                        <span>Total Expected</span>
                                        <span class="widget-numbers1 text-warning">{{ optionalTotal }}</span>
                                    </div>
                                    <!-- Update with actual total paid and balance data -->
                                    <div class="widget-subtitle opacity-7 pl-3">
                                        <span>Total Paid: <span class="text-right"
                                                style="color: #6dfcb2; font-weight:500; font-size: 16px">{{ optionalPaid
                                                }}</span></span><br>
                                        <span>Balance: <span class="ml-3 text-right"
                                                style="color: #6dfcb2; font-weight:500; font-size: 16px">{{
                optionalBalance }}</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12 ">
                        <div class="title text-center d-flex align-items-center justify-content-center">
                            <i class="lnr-apartment one text-warning"></i>
                            <h4 class="text-success title-txt2">Outstanding Fees</h4>
                        </div>
                        <div class="card last-card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left b-color">
                            <div class="widget-chart-content text-white">
                                <div class="widget-chart-flex">
                                    <div class="widget-title outstanding">
                                        <span>Outstanding Balance</span>
                                        <span class="widget-numbers2 text-warning">{{ outstandingTotal }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class=" card p-4">
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session Term</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.sessionTermID"
                                        @change="filterchange()">
                                        <option v-for="st in sesterm" :value="st.id" :key="st.id">
                                            {{ st.session.sesname + " " + st.term.term_name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">School Division</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.divisionID"
                                        @change="filterchange()">
                                        <option v-for="division in divisions" :key="division.id" :value="division.id">
                                            {{ division.div_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Class</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.classDescID"
                                        @change="filterchange()">
                                        <option v-for="class_desc in class_descriptions"
                                            :key="class_desc.class_description_id" :value="class_desc.id">
                                            {{ class_desc.className }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Payment Type</span>
                                    </div>
                                    <select class="form-control custom-select">
                                        <option> Compulsory </option>
                                        <option> Optional </option>
                                    </select>
                                    <!-- <select class="form-control custom-select" v-model="filter.paynameID" @change="filterchange()">
                                <option :value="payname.id" v-for="(payname,index) in payNames" :key="index"> {{payname.name}} </option>
                            </select> -->
                                </div>
                            </div>
                            <div class="col-12  col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.gender"
                                        @change="filterchange()">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <!-- <div class="col-12  col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Student</span>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Search Name"
                                        v-model="filter.student" @change="filterchange()">
                                </div>
                            </div> -->
                        </div>
                    </div>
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
                                <th>Outstanding Fees</th>
                                <th>Total Compulsory Bill</th>
                                <th>Total Paid</th>
                                <th>Balance</th>
                                <th width="8%">Action </th>
                            </thead>
                            <tbody>
                                <tr v-for="(student, index) in paymentList" :key="index"> 
                                    <td>{{ index + 1 }}</td>
                                    <td>
                                        <div class="img float-left mr-3">
                                            <a :href="student.image" target="_blank">
                                                <img class="img-fluid rounded-circle" :src="student.image"
                                                    alt="Student Image" />
                                            </a>
                                        </div>
                                    </td>
                                    <td>{{ student.fullname }} <br> <b>{{ student.admission_no }}</b></td>
                                    <td>{{ student.outstandingTotal | toCurrency }}</td>
                                    <td> {{ student.compulsoryTotal | toCurrency }} </td>
                                    <td> {{ student.amount_paid | toCurrency }} </td>
                                    <!-- <td v-if="student.amount_paid == student.amount">
                                        <div class="ml-1 badge badge-pill badge-success"> Completed </div>
                                    </td>
                                    <td v-else>
                                        <div class="ml-1 badge badge-pill badge-info"> Incomplete </div>
                                    </td> -->
                                    <td>
                                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                <span slot="button-content">
                                                    <font-awesome-icon icon="th" />
                                                </span>
                                                <button type="button" tabindex="0" class="dropdown-item"
                                                    @click="$bvModal.show('attachAmount'); setCurrent(sche)"
                                                   >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <b>View Breakdown</b>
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

        </div>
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

    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            filter: {
                student: '',
                gender: '',
                paynameID: '',
                classDescID: '',
                sessionTermID: '',
                divisionID: '',
            },
            sesterm: [],
            class_descriptions: [],
            divisions: [],
            Loading: false,
            heading: "Payment List",
            subheading: "Manage Payment List",
            icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            showPrintExcelLoading: false,
            compulsoryTotal: 0,
            optionalTotal: 0,
            outstandingTotal: 0,
            compulsoryPaid: 0,
            compulsoryBalance: 0,
            optionalPaid: 0,
            optionalBalance: 0,
            singlePayList: [],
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
        getAllSesterm() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.all-ses-term"))
                .then(res => {
                    this.sesterm = res.data.sesterm;
                    this.filter.sessionTermID = res.data.burActiveSesTerm.value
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
        getClasses() {
            this.Loading = true;
            axios
                .get("/registration/all/classes/")
                .then((res) => {
                    this.class_descriptions = res.data;
                    this.class_descriptions.forEach(class_description => {
                        Object.assign(class_description, { className: class_description.my_class.my_class.class_name + '  ' + class_description.arm_name.toUpperCase() })
                    });
                    this.filter.classDescID = this.class_descriptions[0].id
                })
                .catch((err) => {
                    console.error("Error fetching classes:", err);
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getAllDivisions() {
            this.Loading = true;
            axios
                .get(this.$route("academics.subschool.divisions", this.$cookies.get("current_sub_school")))
                .then((res) => {
                    this.divisions = res.data;
                })
                .catch((err) => {
                    console.error("Error fetching divisions:", err);
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        filterchange() {
            // Handle filter change logic
        },
        async newPaymentList() {
            try {
                const response = await axios.get('/newPaymentList', {
                    params: {
                        filter: this.filter
                    }
                });

                // Update component data with response data
                this.singlePayList = response.data.students;
                this.compulsoryTotal = response.data.compulsoryTotal;
                this.optionalTotal = response.data.optionalTotal;
                this.outstandingTotal = response.data.outstandingTotal;
            } catch (error) {
                console.error('Error fetching payment list:', error);
                // Handle error
            }

        },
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
    mounted() {
        this.getAllSesterm();
        this.getClasses();
        this.getPayName();
        this.getAllDivisions();
    },
    watch: {
        'filter.classDescID': function () {
            this.class_descriptions.forEach(cd => {
                if (cd.id == this.filter.classDescID) {
                    this.filter.classID = cd.class_id
                }
            });
        }
    }
}
</script>

<style scoped>
.widget-chart {
    text-align: center;
    padding: 0.5rem !important;
    position: relative;
}

.b-color {
    background-color: #e9ecef !important;
}

.widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
    font-size: 1.25rem !important;
}

.widget-chart2 .widget-chart-flex {
    font-size: 1.0rem !important;
    line-height: 1.75;
}

.widget-chart .widget-numbers {
    font-weight: 600 !important;
    font-size: 2rem !important;
    display: block;
    letter-spacing: 2px;
}

.title {
    display: flex;
    margin-left: 20px;
    font-size: large !important;
}

.rounded-circle {
    margin-bottom: 5px;
}

.widget-subtitle {
    border-left: 1px solid white;
    height: 50px;
    margin-top: 20px !important;

}

.outstanding {
    margin-top: 20px;
    margin-left: 20px;
}

.last-card {
    padding-bottom: 13px !important;
}

.small-icon-wrapper {
    width: 30px;
    height: 30px;
}

.small-icon {
    font-size: 25px;
    line-height: 30px;
    text-align: center;
}

.one {
    margin-top: 20px;
}

.oneOpt {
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
    margin: 30px 150px 0 10px;
}

.widget-numbers1 {
    font-weight: bold;
    font-size: 25px;
}

.widget-numbers2 {
    font-weight: bold;
    font-size: 25px;
    /* margin-top: 50px; */
}
</style>