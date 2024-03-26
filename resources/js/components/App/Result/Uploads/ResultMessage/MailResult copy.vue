<template>
    <!-- pay list -->
    <div class="main-card mb-3 card shadow">
        <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
        />
        <div class="row m-3">
            <div class="col-md-6">
                <div
                    class="card widget-chart widget-chart2 text-left text-center"
                >
                    <div class="widget-chart-content text-white">
                        <div class="widget-chart-flex">
                            <div
                                class="widget-title"
                                style="
                                    color: black;
                                    font-size: 30px;
                                    font-weight: 100;">
                                <h3>Total</h3>
                                <h4>Result sent by mail</h4>
                            </div>
                            <div class="widget-subtitle opacity-7 pl-3">
                                <span
                                    class="ml-3 text-right"
                                    style="
                                        color: black;
                                        font-weight: 500;
                                        font-size: 80px;">300</span><br />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div
                    class="card widget-chart widget-chart2 text-left text-center">
                    <div class="widget-chart-content text-white">
                        <div class="widget-chart-flex">
                            <div
                                class="widget-title"
                                style="
                                    color: black;
                                    font-size: 30px;
                                    font-weight: 100;">
                                <h3>Total</h3>
                                <h4>Result sent by mail</h4>
                            </div>
                            <div class="widget-subtitle opacity-7 pl-3">
                                <span
                                    class="ml-3 text-right"
                                    style="
                                        color: black;
                                        font-weight: 500;
                                        font-size: 80px;">300</span><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div>
            <reportFilter @reportFIlter="getPayList($event)">
            </reportFilter>
            <button class="bg-success float-left">
                Fetch parent mail
            </button>

        </div> -->
            <div class="col-12">
                <div class="card-hover-shadow-2x mb-3 card">
                    <div class="card-header-tab">
                        <div
                            class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                            <div class="col-sm-12 pt-3"></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div data-v-d1e39166="" class="col-md-4 mb-3">
                                    <div data-v-d1e39166="" class="input-group">
                                        <div
                                            data-v-d1e39166=""
                                            class="input-group-prepend"
                                        >
                                            <span
                                                data-v-d1e39166=""
                                                class="input-group-text"
                                                >Session-Term</span
                                            >
                                        </div>
                                        <select
                                            data-v-d1e39166=""
                                            class="form-control custom-select"
                                        >
                                            <option data-v-d1e39166="" value="">
                                                -- Select Term --
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="6"
                                            >
                                                2022/2023 - First Term
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="7"
                                            >
                                                2021/2022 - Third Term
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="5"
                                            >
                                                2021/2022 - Second Term
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="4"
                                            >
                                                2021/2022 - First Term
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="3"
                                            >
                                                2020/2021 - Third Term
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="2"
                                            >
                                                2020/2021 - Second Term
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="1"
                                            >
                                                2020/2021 - First Term
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div data-v-d1e39166="" class="col-md-4 mb-3">
                                    <div data-v-d1e39166="" class="input-group">
                                        <div
                                            data-v-d1e39166=""
                                            class="input-group-prepend"
                                        >
                                            <span
                                                data-v-d1e39166=""
                                                class="input-group-text"
                                                >School Division</span
                                            >
                                        </div>
                                        <select
                                            data-v-d1e39166=""
                                            class="form-control custom-select"
                                        >
                                            <option data-v-d1e39166="" value="">
                                                -- Select Programme --
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="1"
                                            >
                                                Junior Secondary
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="2"
                                            >
                                                Senior Secondary Science
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="3"
                                            >
                                                Senior Secondary Humanities
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="4"
                                            >
                                                Senior Secondary Business
                                            </option>
                                            <option
                                                data-v-d1e39166=""
                                                value="5"
                                            >
                                                Senior Secondary Technology
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div data-v-d1e39166="" class="col-md-4 mb-2">
                                    <div data-v-d1e39166="" class="input-group">
                                        <div
                                            data-v-d1e39166=""
                                            class="input-group-prepend"
                                        >
                                            <span
                                                data-v-d1e39166=""
                                                class="input-group-text"
                                                >Class</span
                                            >
                                        </div>
                                        <select
                                            data-v-d1e39166=""
                                            class="form-control custom-select"
                                        >
                                            <option data-v-d1e39166="" value="">
                                                -- Select Class --
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div data-v-d1e39166="" class="col-md-6 mb-3">
                                    <div data-v-d1e39166="" class="input-group">
                                        <div
                                            data-v-d1e39166=""
                                            class="input-group-append"
                                        >
                                            <span
                                                data-v-d1e39166=""
                                                class="input-group-text"
                                                >Student</span
                                            >
                                        </div>
                                        <input
                                            data-v-d1e39166=""
                                            type="text"
                                            placeholder="Name or User ID"
                                            class="form-control"
                                        />
                                    </div>
                                </div>
                                <div
                                    data-v-d1e39166=""
                                    class="col-md-6 text-center"
                                >
                                    <button
                                        data-v-d1e39166=""
                                        class="btn btn-success"
                                    >
                                        Fetch Parent Mail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row d-flex">
                            <table
                                class="table table-sm table-striped table-bordered table-hover table-responsive-sm col-sm-5"
                            >
                                <thead class="text-center">
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Parent Mail</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    <tr class="text-center">
                                        <td>1</td>
                                        <td>
                                            <strong class="font-weight-bold"
                                                >Opeyemi Esther</strong
                                            ><br />FUNMC/202
                                        </td>
                                        <td class="font-weight-bold">
                                            opeyemi@gmail.com
                                        </td>
                                        <td
                                            class="btn font-weight-bold bg-success"
                                            style="
                                                border-radius: 5px;
                                                width: 80px;
                                                color: white;
                                            "
                                        >
                                            sent
                                        </td>
                                        <td>
                                            <i
                                                class="fa fa-th action"
                                                aria-hidden="true"
                                            ></i>
                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>2</td>
                                        <td>
                                            <strong class="font-weight-bold"
                                                >Akindeyin Isiaka</strong
                                            ><br />
                                            FUNMC/202
                                        </td>
                                        <td class="font-weight-bold">
                                            akindeyin@gmail.com
                                        </td>
                                        <td
                                            class="btn font-weight-bold bg-success"
                                            style="
                                                border-radius: 5px;
                                                width: 80px;
                                                color: white;
                                            "
                                        >
                                            sent
                                        </td>

                                        <td>
                                            <i
                                                class="fa fa-th action"
                                                aria-hidden="true"
                                            ></i>
                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>3</td>
                                        <td>
                                            <strong class="font-weight-bold"
                                                >Odetola Iyanu Joseph</strong
                                            ><br />
                                            FUNMC/202
                                        </td>
                                        <td class="font-weight-bold">
                                            odetola@gmail.com
                                        </td>
                                        <td
                                            class="btn font-weight-bold bg-success"
                                            style="
                                                border-radius: 5px;
                                                width: 80px;
                                                color: white;
                                            "
                                        >
                                            sent
                                        </td>
                                        <td>
                                            <i
                                                class="fa fa-th action"
                                                aria-hidden="true"
                                            ></i>
                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>4</td>
                                        <td>
                                            <strong class="font-weight-bold"
                                                >Opeyemi Esther</strong
                                            ><br />FUNMC/202
                                        </td>
                                        <td class="font-weight-bold">
                                            opeyemi@gmail.com
                                        </td>
                                        <td
                                            class="btn font-weight-bold bg-warning"
                                            style="
                                                border-radius: 5px;
                                                width: 80px;
                                                color: white;
                                            "
                                        >
                                            pending
                                        </td>
                                        <td>
                                            <i
                                                class="fa fa-th action"
                                                aria-hidden="true"
                                            ></i>
                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>5</td>
                                        <td>
                                            <strong class="font-weight-bold"
                                                >Opeyemi Esther</strong
                                            ><br />FUNMC/202
                                        </td>
                                        <td class="font-weight-bold">
                                            opeyemi@gmail.com
                                        </td>
                                        <td
                                            class="btn font-weight-bold bg-warning"
                                            style="
                                                border-radius: 5px;
                                                width: 80px;
                                                color: white;
                                            "
                                        >
                                            pending
                                        </td>
                                        <td>
                                            <i
                                                class="fa fa-th action"
                                                aria-hidden="true"
                                            ></i>
                                        </td>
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
                            <div class="col-sm-1"></div>
                            <div class="col-sm-5">
                                <div class="card dear p-5" width="100%">
                                    <p><b>Dear Parent,</b> <br /></p>
                                    <p>
                                        (Adebayo Seun) Result for the first Term
                                        2023/2024 Academic Session <br />
                                    </p>
                                    <p><b>Download Result here:</b> <br /></p>
                                    <a href="#" style="color: green"
                                        >https//ademolabadmus-Result-jss2.potters-college.net</a
                                    ><br />
                                    <p>
                                        You can login to the School portal to
                                        download your child Result <br />
                                    </p>
                                    <p>Regards, <br /></p>
                                    <p>Potter's Model College</p>
                                </div>
                                <button
                                    data-v-d1e39166=""
                                    class="btn btn-success print float-right"
                                >
                                    Print Result
                                </button>
                            </div>
                        </div>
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
import reportFilter from "../../../Bursary/reportFilter";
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
.imag {
    font-size: 30px;
    font-weight: 200;
}
.action {
    font-size: 20px;
    font-weight: 200;
}
td {
    font-weight: 100;
}
.dear {
    border: 1px solid green;
    font-size: 16px;
    font-weight: 20px;
}
.print button {
    width: 40%;
}
</style>
