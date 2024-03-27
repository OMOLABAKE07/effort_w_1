<template>
    <!-- pay list -->
    <div class="main-card mb-3 card shadow">
        <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
        />
        <div class="row m-3 mt-3">
            <div class="col-md-4">
                <div
                    class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left"q>
                    <div class="widget-chart-content text-white">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span>Total Expected</span>
                                <span class="widget-numbers text-warning"
                                    >6000000</span
                                >
                            </div>
                            <div
                                class="widget-subtitle opacity-7 pl-3"
                                style="border-left: 1px solid white"
                            >
                                <span
                                    >Total Paid:<span
                                        class="ml-3 text-right"
                                        style="
                                            color: #6dfcb2;
                                            font-weight: 500;
                                            font-size: 16px;">500000</span
                                    ></span
                                ><br />
                                <span
                                    >Balance:<span
                                        class="ml-3 text-right"
                                        style="
                                            color: #6dfcb2;
                                            font-weight: 500;
                                            font-size: 16px;
                                        "
                                        >765000</span
                                    ></span
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div
                    class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left"
                >
                    <div class="widget-chart-content text-white">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span>Optional Fees</span>
                                <span class="widget-numbers text-warning"
                                    >6000000</span
                                >
                            </div>
                            <div
                                class="widget-subtitle opacity-7 pl-3"
                                style="border-left: 1px solid white"
                            >
                                <span
                                    >Total Paid:<span
                                        class="ml-3 text-right"
                                        style="
                                            color: #6dfcb2;
                                            font-weight: 500;
                                            font-size: 16px;
                                        "
                                        >500000</span
                                    ></span
                                ><br />
                                <span
                                    >Balance:<span
                                        class="ml-3 text-right"
                                        style="
                                            color: #6dfcb2;
                                            font-weight: 500;
                                            font-size: 16px;
                                        "
                                        >765000</span
                                    ></span
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div
                    class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left"
                >
                    <div class="widget-chart-content text-white">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span>Arears</span>
                                <span class="widget-numbers text-warning"
                                    >6000000</span
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <reportFilter @reportFIlter="getPayList($event)"></reportFilter>
            <div class="col-12">
                <div class="card-hover-shadow-2x mb-3 card">
                    <div class="card-header-tab">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <div class="col-sm-12 pt-3">
                                <h4>Student Payment List</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <vue-easy-print tableShow ref="easyPrint">
                            <div
                                role="alert"
                                aria-live="polite"
                                aria-atomic="true"
                                class="alert alert-info"
                            >
                                <div class="col-sm-12">
                                    <div
                                        class="text-center bg-body-light py-2 mb-2"
                                    >
                                        <div class="dt-buttons">
                                            <button
                                                class="btn btn-md btn-focus"
                                                type="button"
                                                @click="generateExcel()"
                                            >
                                                <i
                                                    class="fa fa-file-excel-o mr-2"
                                                    aria-hidden="true"
                                                />
                                                <span>View In CSV Format</span>
                                                <i
                                                    class="fa fa-spinner fa-pulse fa-fw"
                                                    v-if="
                                                        showPrintExcelLoading ==
                                                        true
                                                    "
                                                ></i>
                                            </button>
                                            <button
                                                class="btn btn-md btn-focus ml-3"
                                                type="button"
                                                @click="printDemo"
                                            >
                                                <i
                                                    class="fa fa-print mr-2"
                                                    aria-hidden="true"
                                                />
                                                <span>Print Payment List</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                <thead class="text-center">
                                    <th>#</th>
                                    <th width="7%">Image</th>
                                    <th>Student Name</th>
                                    <th>Optional Bills</th>
                                    <th>Total Optional Bills</th>
                                    <th>Balance</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    <tr class="text-center">
                                        <td>1</td>
                                        <td><i class="lnr-user text-dark imag"></i></td>
                                        <td class="font-weight-bold"><strong>Opeyemi Esther</strong><br>FUNMC/202</td>
                                        <td class="font-weight-bold">250000</td>
                                        <td class="font-weight-bold">200000</td>
                                        <td class="font-weight-bold">50000</td>
                                        <td><i class="fa fa-th action" aria-hidden="true"></i></td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>2</td>
                                        <td><i class="lnr-user text-dark imag"></i></td>
                                        <td class="font-weight-bold"> <strong>Akindeyin Isiaka</strong><br> FUNMC/202</td>
                                        <td class="font-weight-bold"> 250000</td>
                                        <td class="font-weight-bold">200000</td>
                                        <td class="font-weight-bold">50000</td>
                                        <td><i class="fa fa-th action" aria-hidden="true"></i></td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>3</td>
                                        <td><i class="lnr-user text-dark imag"></i></td>
                                        <td class="font-weight-bold"> <strong>Odetola Iyanu Joseph</strong><br> FUNMC/202</td>
                                        <td class="font-weight-bold">250000</td>
                                        <td class="font-weight-bold">200000</td>
                                        <td class="font-weight-bold">50000</td>
                                        <td><i class="fa fa-th action" aria-hidden="true"></i></td>
                                    </tr>
                                </tbody>
                                <!-- <tbody>
                                    <tr
                                        v-for="(list, index) in paymentList"
                                        :key="index"
                                    >
                                        <td>{{ index + 1 }}</td>
                                        <td>
                                            <div class="img float-left mr-3">
                                                <a
                                                    :href="list.image"
                                                    target="_blank"
                                                >
                                                    <img
                                                        class="img-fluid rounded-circle"
                                                        :src="list.image"
                                                        alt="Student Image"
                                                    />
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            {{ list.fullname }} <br />
                                            <b>{{ list.admission_no }}</b>
                                        </td>
                                        <td>
                                            <b>{{ list.class }}</b> -
                                            <b>{{ list.paymentname.name }}</b>
                                        </td>
                                        <td>
                                            {{ list.amount_paid | toCurrency }}
                                        </td>
                                        <td>
                                            {{ list.trans_date.trans_date }}
                                        </td>
                                        <td
                                            v-if="
                                                list.amount_paid == list.amount
                                            "
                                        >
                                            <div
                                                class="ml-1 badge badge-pill badge-success"
                                            >
                                                Completed
                                            </div>
                                        </td>
                                        <td v-else>
                                            <div
                                                class="ml-1 badge badge-pill badge-info"
                                            >
                                                Incomplete
                                            </div>
                                        </td>
                                    </tr>
                                </tbody> -->
                            </table>
                        </vue-easy-print>
                    </div>
                </div>
                <!-- <div class="card mb-3">
                    <div class="alert alert-info text-center">
                        <h3>No Record Found</h3>
                    </div>
                </div> -->
            </div>
        </div>

        <!-- single class paylist modal -->
        <div>
            <div class="col-12">
                <div
                    class="card-hover-shadow-2x mb-3 card"
                    v-if="singlePayList.length > 0"
                >
                    <div class="card-body">
                        <h4>
                            <b>
                                {{ pageData.sesTerm }} {{ pageData.Class }}
                                {{ pageData.Payname }}
                            </b>
                        </h4>
                        <!-- <table
                            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                        >
                            <VueElementLoading
                                :active="loading"
                                spinner="line-scale"
                                color="var(--primary)"
                            />
                            <thead>
                                <th>#</th>
                                <th width="7%">Image</th>
                                <th>Student Name</th>
                                <th>Optional Bills</th>
                                <th>Total Optional Bills</th>
                                <th>Balance</th>
                               <th>Action</th>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(list, index) in singlePayList"
                                    :key="index"
                                >
                                    <td>{{ index + 1 }}</td>
                                    <td>
                                        <div class="img float-left mr-3">
                                            <a
                                                :href="list.image"
                                                target="_blank"
                                            >
                                                <img
                                                    class="img-fluid rounded-circle"
                                                    :src="list.image"
                                                    alt="Student Image"
                                                />
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        {{ list.fullname }} <br />
                                        <b>{{ list.admission_no }}</b>
                                    </td>
                                    <td>
                                        <b>{{ list.class }}</b> -
                                        <b>{{ list.paymentname.name }}</b>
                                    </td>
                                    <td>{{ list.amount_paid }}</td>
                                    <td v-if="list.amount_paid == list.amount">
                                        <div
                                            class="ml-1 badge badge-pill badge-success"
                                        >
                                            Completed
                                        </div>
                                    </td>
                                    <td v-else>
                                        <div
                                            class="ml-1 badge badge-pill badge-info"
                                        >
                                            Incomplete
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table> -->
                    </div>
                </div>
                <!-- <div class="card mb-3" v-else>
                    <div class="alert alert-info text-center">
                        <h3>No Record</h3>
                    </div>
                </div> -->
                <div class="col-md-12">
                    <button
                        type="button"
                        class="mr-2 btn btn-link btn-sm float-right"
                        @click="closeMe"
                    >
                        Close
                    </button>
                </div>
            </div>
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
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        reportFilter,
        "vue-easy-print": vueEasyPrint,
    },
    props: {
        overview: String,
        filterdata: Object,
        class_id: Number,
    },

    data() {
        return {
            loading: false,
            paymentList: {},
            // filter:{},
            comSum: "",
            optSum: "",
            totSum: "",
            singlePayList: {},
            pageData: {},
            filter: {
                paynameID: this.filterdata ? this.filterdata.paynameID : "",
                sessionTermID: this.filterdata
                    ? this.filterdata.sessionTermID
                    : "",
                classID: this.class_id ? this.class_id : "",
            },
            currentFilter: {},
            showPrintExcelLoading: false,
        };
    },
    methods: {
        //set current transaction
        setCurrent(trans) {
            this.current_trans = trans;
        },
        //get payment list
        getPayList(data, url = false) {
            if (data.classID != "") {
                this.currentFilter = data;
                this.loading = true;
                let uri = url ? url : this.$route("bursary.get.payment-list");
                axios
                    .post(uri, { filters: data })
                    .then((res) => {
                        this.paymentList = res.data.schedules;
                        this.comSum = res.data.comSum;
                        this.optSum = res.data.optSum;
                        this.totSum = res.data.totSum;

                        this.paymentList.forEach((list) => {
                            if (list.mname == null) {
                                Object.assign(list, {
                                    fullname: list.lname + "  " + list.fname,
                                });
                            } else {
                                Object.assign(list, {
                                    fullname:
                                        list.lname +
                                        "  " +
                                        list.fname +
                                        "  " +
                                        list.mname,
                                });
                            }
                        });
                    })
                    .catch((err) => {
                        swal("Error", err.response.data.message, "error");
                    })
                    .finally((er) => {
                        this.loading = false;
                    });
            }
        },
        generateExcel() {
            this.showPrintExcelLoading = true;
            let uri = "/bursary/get/payment-list/excel";
            axios({
                url: uri,
                method: "post",
                data: {
                    filters: this.currentFilter,
                },
                responseType: "blob",
            })
                .then((response) => {
                    var fileURL = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    var fileLink = document.createElement("a");

                    fileLink.href = fileURL;
                    fileLink.setAttribute("download", "Payment List.xlsx");
                    document.body.appendChild(fileLink);

                    fileLink.click();
                })
                .catch((err) => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally((er) => {
                    this.showPrintExcelLoading = false;
                });
        },

        //get payment list for single class
        getSinglePayList(url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("bursary.get.class-pay-list");
            axios
                .post(uri, { filters: this.filterdata, classID: this.class_id })
                .then((res) => {
                    this.singlePayList = res.data;

                    this.singlePayList.forEach((list) => {
                        if (list.mname == null) {
                            Object.assign(list, {
                                fullname: list.lname + "  " + list.fname,
                            });
                        } else {
                            Object.assign(list, {
                                fullname:
                                    list.lname +
                                    "  " +
                                    list.fname +
                                    "  " +
                                    list.mname,
                            });
                        }
                    });
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch Data", "error");
                })
                .finally((er) => {
                    this.loading = false;
                });
        },

        printDemo() {
            this.$refs.easyPrint.print();
        },

        //get filter data
        getData() {
            this.Loading = true;
            axios
                .post(this.$route("bursary.class.overview"), this.filter)
                .then((res) => {
                    this.pageData = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },

        closeMe() {
            this.$bvModal.hide("paylist");
        },
    },

    mounted() {
        this.getSinglePayList();
        this.overview ? this.getData() : "";
        // this.getData();
    },

    filters: {
        toCurrency(value) {
            return Number(value).toLocaleString();
        },
    },
};
</script>

<style scoped>
.seven {
    display: flex;
    justify-content: center;
    align-items: center;
}
.widget-chart {
    text-align: center;
    padding: 1.5rem !important;
    position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
    font-size: 1.25rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
    font-size: 1rem !important;
    line-height: 1.75;
}

.widget-chart .widget-numbers {
    font-weight: 700 !important;
    font-size: 2.5rem !important;
    display: block;
    line-height: 1;
    margin: 1rem auto;
}
.imag{
    font-size: 30px; 
    font-weight: 200;
}
.action{
    font-size: 20px;
    font-weight: 200;
}
td{
    font-weight: 100;
}

</style>
