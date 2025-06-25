<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title
                :heading="heading"
                :subheading="subheading"
                :icon="icon"
            >
            </page-title>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="$route('home')"
                            >Dashboard</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="$route('bursary')"
                            >Bursary</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Class Ledger
                    </li>
                </ol>
            </nav>

            <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
            />
            <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                    <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    >
                        <i
                            class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"
                        ></i>
                        View Class Ledger for 2023/2024 &nbsp;
                        <b-badge href="#" variant="info" id="sche" pill
                            ><i class="fa fa-question" aria-hidden="true"></i
                        ></b-badge>
                        <b-popover
                            target="sche"
                            :placement="'right'"
                            title="Class Ledger"
                            triggers="hover focus"
                            :content="'Here allows you to view amount paid by each student for each payment name.'"
                        >
                        </b-popover>
                    </div>
                </div>
                <div class="container">
                    <div class="row justify-content-center">
                        <!-- Display Compulsory Fees -->
                        <div class="col-md-4 col-sm-12">
                            <div
                                class="title text-center d-flex align-items-left justify-content-center"
                            >
                                <i
                                    class="lnr-laptop-phone oneOpt1 text-info big-icon"
                                ></i>
                                <h4 class="text-dark title-txt">
                                    Compulsory Fees
                                </h4>
                            </div>
                            <div class="layout">
                                <div class="top">
                                    <div
                                        class="card widget-chart widget-chart2 bg-vicious-stance"
                                    >
                                        <div
                                            class="widget-chart-content text-white"
                                        >
                                            <div
                                                class="widget-chart-flex justify-content-center"
                                            >
                                                <div class="widget-title">
                                                    <div class="d-flex gap-2">
                                                        <h6>Total</h6>
                                                    </div>
                                                    <div class="mt-3">
                                                        <span
                                                            class="widget-numbers text-warning"
                                                            >{{
                                                                compulsoryTotal
                                                                    | toCurrency
                                                            }}</span
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom bg-vicious-stance">
                                    <div class="left">
                                        <div
                                            class="widget-title text-center text-white"
                                        >
                                            <span><b>Total Paid:</b></span>
                                            <br />
                                            <span
                                                style="color: #6dfcb2"
                                                class="widget-numbers"
                                                >{{
                                                    totalPaid | toCurrency
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                    <div class="center ledger mt-3">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-light text-success"
                                            @click="
                                                $bvModal.show(
                                                    'view-total-expected'
                                                )
                                            "
                                            style="
                                                border-color: green;
                                                padding: 2px 6px;
                                            "
                                        >
                                            <i class="fa fa-signal"></i>
                                        </button>
                                    </div>
                                    <div class="right">
                                        <div
                                            class="widget-title text-center text-white"
                                        >
                                            <span><b>Balance:</b></span> <br />
                                            <span
                                                class="widget-numbers"
                                                style="color: #6dfcb2"
                                                >{{
                                                    totalBalance | toCurrency
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Display Optional Fees -->
                        <div class="col-md-4 col-sm-12">
                            <div
                                class="title text-center d-flex align-items-center justify-content-center"
                            >
                                <i
                                    class="lnr-graduation-hat oneOpt text-danger big-icon"
                                ></i>
                                <h4 class="text-dark title-txt">
                                    Optional Fees
                                </h4>
                            </div>
                            <div class="layout">
                                <div class="top">
                                    <div
                                        class="card widget-chart widget-chart2 bg-vicious-stance"
                                    >
                                        <div
                                            class="widget-chart-content text-white"
                                        >
                                            <div
                                                class="widget-chart-flex justify-content-center"
                                            >
                                                <div
                                                    class="widget-title text-bold"
                                                >
                                                    <div class="d-flex gap-2">
                                                        <h6>Total</h6>
                                                    </div>
                                                    <div class="mt-3">
                                                        <span
                                                            class="widget-numbers text-warning"
                                                            >{{
                                                                optionalTotal
                                                                    | toCurrency
                                                            }}</span
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom bg-vicious-stance">
                                    <div class="left">
                                        <div
                                            class="widget-title text-center text-white"
                                        >
                                            <span><b>Total Paid:</b></span>
                                            <br />
                                            <span
                                                class="widget-numbers"
                                                style="color: #6dfcb2"
                                                >{{
                                                    optionalTotalPaid
                                                        | toCurrency
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                    <div class="center ledger mt-3">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-light text-success"
                                            @click="
                                                $bvModal.show('view-optional')
                                            "
                                            style="
                                                border-color: green;
                                                padding: 2px 6px;
                                            "
                                        >
                                            <i class="fa fa-signal"></i>
                                        </button>
                                    </div>
                                    <div class="right">
                                        <div
                                            class="widget-title text-center text-white"
                                        >
                                            <span><b>Balance:</b></span> <br />
                                            <span
                                                class="widget-numbers"
                                                style="color: #6dfcb2"
                                                >{{
                                                    optionalTotalBalance
                                                        | toCurrency
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Display Outstanding Fees -->
                        <div class="col-md-4 col-sm-12">
                            <div
                                class="title text-center d-flex align-items-center justify-content-center"
                            >
                                <i
                                    class="lnr-apartment one text-warning big-icon"
                                ></i>
                                <h4 class="text-dark title-txt2">
                                    Outstanding Fees
                                </h4>
                            </div>
                            <div
                                class="widget-chart2 bg-vicious-stance custom-widget"
                            >
                                <div
                                    class="widget-chart-content justify-content-center text-white widget-chart-flex"
                                >
                                    <div class="widget-title">
                                        <div class="d-flex mt-5">
                                            <h6>Total</h6>
                                        </div>
                                        <div class="mt-3">
                                            <span
                                                class="widget-numbers2 text-warning"
                                                >{{
                                                    outstandingBalance
                                                        | toCurrency
                                                }}</span
                                            >
                                        </div>
                                        <div class="center ledger mt-3">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-light text-success"
                                                @click="
                                                    $bvModal.show(
                                                        'view-outstanding'
                                                    )
                                                "
                                                style="
                                                    border-color: green;
                                                    padding: 2px 6px;
                                                "
                                            >
                                                <i class="fa fa-signal"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="p-4">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                            >Programme</span
                                        >
                                    </div>
                                    <select
                                        class="form-control custom-select"
                                        v-model="filter.progId"
                                        @change="getClasses()"
                                    >
                                        <option value="">
                                            -- Select Programme --
                                        </option>
                                        <option
                                            v-for="prog in programmes"
                                            :key="prog.id"
                                            :value="prog.id"
                                        >
                                            {{ prog.prog_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text"
                                            v-if="getClassesLoading == true"
                                        >
                                            <i
                                                class="fa fa-spinner fa-pulse fa-1x"
                                            ></i>
                                        </span>
                                        <span class="input-group-text" v-else
                                            >Class</span
                                        >
                                    </div>
                                    <select
                                        class="form-control custom-select"
                                        v-model="filter.classDescId"
                                    >
                                        <option value="">
                                            -- Select Classes --
                                        </option>
                                        <option
                                            v-for="class_desc in class_descriptions"
                                            :key="
                                                class_desc.class_description_id
                                            "
                                            :value="
                                                class_desc.class_description_id
                                            "
                                        >
                                            {{ class_desc.className }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                            >Payment Option</span
                                        >
                                    </div>
                                    <select
                                        class="form-control custom-select"
                                        v-model="filter.paymentStatus"
                                    >
                                        <option value="">
                                            -- Select Payment Option --
                                        </option>
                                        <option value="cleared">
                                            Payment List
                                        </option>
                                        <option value="owing">
                                            Debtor's List
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend"></div>
                                    <input
                                        type="text"
                                        v-model="filter.searchData"
                                        class="form-control"
                                        @keyup="search_input"
                                        placeholder="Name, Student ID, email or Phone Number"
                                    />

                                    <div
                                        class="panel-footer bg-light"
                                        style="
                                            position: absolute;
                                            top: 100%;
                                            left: 0;
                                            right: 0;
                                            z-index: 9999;
                                        "
                                    >
                                        <ul
                                            class="list-group"
                                            style="
                                                max-height: 200px;
                                                overflow-y: auto;
                                            "
                                        >
                                            <li
                                                v-for="student in searchPaymentList &&
                                                searchPaymentList.students &&
                                                searchPaymentList.students.data"
                                                :key="student.user_id"
                                                class="list-group-item"
                                                id="hover"
                                                cursor="pointer"
                                                @click="
                                                    newClassPaymentFetch(
                                                        student.users.student
                                                            .user_id
                                                    )
                                                "
                                            >
                                                {{ student.users.lname }}
                                                {{ student.users.fname }}
                                                {{ student.users.mname }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="col-md-2"
                                v-if="filter.classDescId && filter.progId"
                            >
                                <button
                                    class="btn btn-alternate btn-sm"
                                    @click="newClassPayment(), fetchAnalytics()"
                                >
                                    <i class="fa fa-sync-alt"></i> Fetch Payment
                                    List
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <vue-easy-print tableShow ref="easyPrint">
                            <div
                                v-if="
                                    paymentList &&
                                    paymentList.students &&
                                    paymentList.students.data &&
                                    paymentList.students.data.length > 0
                                "
                                role="alert"
                                aria-live="polite"
                                aria-atomic="true"
                                class="print-alert alert alert-info"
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
                            <div
                                class="btn-actions-pane-left text-capitalize print-hide my-4"
                            >
                                <b>Show Cumulative Ledgers</b>
                                <toggle-button
                                    :color="'var(--info)'"
                                    :labels="{
                                        checked: 'YES',
                                        unchecked: 'NO',
                                    }"
                                    @change="toggleSession($event)"
                                />
                            </div>

                            <div
                                class="school_name text-center print-only mb-5"
                                v-if="
                                    paymentList &&
                                    paymentList.students &&
                                    paymentList.students.data &&
                                    paymentList.students.data.length > 0
                                "
                            >
                                <h3>
                                    <b>{{ paymentList.subschool_details }} </b>
                                </h3>
                                <h4>
                                    <b
                                        >Class Ledger for:
                                        {{
                                            paymentList.class_name +
                                            " " +
                                            paymentList.arm_name
                                        }}</b
                                    >
                                </h4>
                            </div>
                            <table
                                v-if="
                                    paymentList &&
                                    paymentList.students &&
                                    paymentList.students.data &&
                                    paymentList.students.data.length > 0
                                "
                                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                            >
                                <thead>
                                    <th>#</th>
                                    <th width="7%">Student Image</th>
                                    <th>Student Name</th>
                                    <!-- <th>Outstanding Opt. Fees</th> -->
                                    <th>Total Compulsory Bill</th>
                                    <th>Total Optional Bill</th>
                                    <th>Total Payable</th>
                                    <th>Total Paid</th>
                                    <th v-if="showOutstanding">Outstanding</th>
                                    <th>Balance</th>
                                    <th width="8%">Action</th>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(
                                            student, index
                                        ) in paymentList &&
                                        paymentList.students &&
                                        paymentList.students.data"
                                        :key="student.user_id"
                                    >
                                        <td>{{ index + 1 }}</td>
                                        <td>
                                            <div class="img float-left mr-3">
                                                <a
                                                    :href="student.users.image"
                                                    target="_blank"
                                                >
                                                    <img
                                                        class="img-fluid rounded-circle"
                                                        :src="student.image"
                                                    />
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            {{ student.users.lname }}
                                            {{ student.users.fname }}
                                            {{ student.users.mname }} <br />
                                            <b class="text-muted">{{
                                                student.users.user_id
                                            }}</b>
                                        </td>
                                        <!-- <td>{{ student.total_schedule_amount_expected - student.total_transaction_amount }} </td> -->
                                        <td>
                                            {{
                                                Number(
                                                    student.total_compulsory
                                                ).toLocaleString()
                                            }}
                                        </td>
                                        <td>
                                            {{
                                                Number(
                                                    student.total_optional
                                                ).toLocaleString()
                                            }}
                                        </td>
                                        <td>
                                            {{
                                                Number(
                                                    student.total_payable
                                                ).toLocaleString()
                                            }}
                                        </td>
                                        <td>
                                            {{
                                                Number(
                                                    student.total_paid
                                                ).toLocaleString()
                                            }}
                                        </td>
                                        <td v-if="showOutstanding">
                                            {{
                                                Number(
                                                    student.total_payable -
                                                        student.total_paid
                                                ).toLocaleString()
                                            }}
                                        </td>
                                        <td>
                                            {{
                                                Number(
                                                    student.total_balance
                                                ).toLocaleString()
                                            }}
                                        </td>
                                        <td>
                                            <div
                                                class="btn-actions-pane-right text-capitalize actions-icon-btn"
                                            >
                                                <b-dropdown
                                                    toggle-class="btn-icon btn-icon-only"
                                                    variant="link"
                                                    right
                                                >
                                                    <span slot="button-content">
                                                        <font-awesome-icon
                                                            icon="th"
                                                        />
                                                    </span>
                                                    <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="
                                                            $bvModal.show(
                                                                'setCurrent'
                                                            );
                                                            setCurrent(student);
                                                        "
                                                    >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                                        ></i>
                                                        <b>Student Ledger</b>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="
                                                            busarPayForStudent(
                                                                student
                                                            )
                                                        "
                                                    >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                                        ></i>
                                                        <b>Pay for Student</b>
                                                    </button>
                                                    <a
                                                        :href="`${$page.app.web_url}/bursary/invoice/${$page.tenant.id}/${student.user_id}/${st_active}`"
                                                        target="_blank"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                    >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                                        ></i>
                                                        <b>Invoice</b>
                                                    </a>
                                                    <a
                                                        :href="`/bursary/payment/cash/${student.user_id}`"
                                                        target="_blank"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                    >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                                        ></i>
                                                        <b>Update Invoice</b>
                                                    </a>

                                                    <a
                                                        :href="`/bursary/wallet?payment_email=${student.users.payment_email}`"
                                                        target="_blank"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                    >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                                        ></i>
                                                        <b>Wallet</b>
                                                    </a>
                                                    <!-- <a target="_blank" @click="studentWallet(student.users.payment_email)" type="button"
                            tabindex="0" class="dropdown-item">
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <b>Wallet</b>
                          </a> -->

                                                    <a
                                                        :href="`/bursary/generate_invoice/onlineTransaction2/${student.user_id}`"
                                                        target="_blank"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                    >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                                        ></i>
                                                        <b
                                                            >Online
                                                            Transaction</b
                                                        >
                                                    </a>
                                                </b-dropdown>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div v-else class="alert alert-info text-center">
                                <h4>No record found</h4>
                            </div>
                        </vue-easy-print>
                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <pagination
                        :links="
                            paymentList &&
                            paymentList.students &&
                            paymentList.students.data &&
                            paymentList.students.links
                        "
                        v-on:fetchDataFrom="getNextPage($event)"
                    ></pagination>
                </div>
            </div>

            <b-modal
                id="view-total-expected"
                size="xl"
                title="Compulsary"
                hide-footer
            >
                <CompulsaryAnalyticsModal
                    :my_modal="$bvModal"
                    :filter="filter"
                />
            </b-modal>
            <b-modal id="view-optional" size="xl" title="Optional" hide-footer>
                <OptionalAnalyticsModal :my_modal="$bvModal" :filter="filter" />
            </b-modal>
            <b-modal
                id="view-outstanding"
                size="xl"
                title="Outstanding"
                hide-footer
            >
                <OutstandingAnalyticsModal :my_modal="$bvModal" />
            </b-modal>

            <!-- change pay schedule modal  -->
            <b-modal
                id="setCurrent"
                size="xl"
                hide-footer
                title="Payment Transactions Ledger"
            >
                <!-- v-if="userHasPermission('bursary.payhistory.schedule')" -->
                <StudentPay
                    :my_modal="this.$bvModal"
                    :current="current"
                    :filter="filter"
                />
            </b-modal>
        </div>
    </transition>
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
import { ToggleButton } from "vue-js-toggle-button";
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
import CompulsaryAnalyticsModal from "./CompulsaryAnalyticsModal.vue";
import OptionalAnalyticsModal from "./OptionalAnalyticsModal.vue";
import OutstandingAnalyticsModal from "./OutstandingAnalyticsModal.vue";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    props: {},
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        reportFilter,
        "vue-easy-print": vueEasyPrint,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        Pagination,
        StudentPay,
        ToggleButton,
        InvoiceGeneral,
        OptionalAnalyticsModal,
        CompulsaryAnalyticsModal,
        OutstandingAnalyticsModal,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            filter: {
                searchData: "",
                sessionTermID: "",
                classDescId: "",
                progId: "",
                paymentType: "",
                status: "COMPULSORY",
                activesessionTermID: "active", // Default to current session
                paymentStatus: "",
            },
            form: {},
            pagination: {},
            classDescName: "",
            getClassesLoading: false,
            paymentList: {},
            loading: false,
            classAnalytics: "",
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
            outstandingBalance: "",
            compulsory: "",
            student_registration: [],
            optional: "",
            current: {},
            class_id: "",
            showOutstanding: false,
            invoice: null,
            analytics_data: "",
            optionalTotalPaid: "",
            optionalTotalBalance: "",
            student_id: "",
            showPrintHeader: false,
            schoolName: "Tai Solanrin University of Education Secondary School",
            selectedClass: "Selected Class",
            searchPaymentList: "",
            classPaymentListStatus: "",
        };
    },
    filters: {
        toCurrency(value) {
            // Convert value to a number
            const num = parseFloat(value);

            // Check if num is a valid number
            if (!isNaN(num)) {
                // Format the number as Nigerian Naira
                const formatted = new Intl.NumberFormat("en-NG", {
                    style: "currency",
                    currency: "NGN",
                    minimumFractionDigits: 2,
                }).format(num);

                return formatted;
            } else {
                // If num is not a valid number, return the original value
                return value;
            }
        },
    },
    methods: {
        fixBursaryInvoiceBalanceNull() {
            axios
                .get("/fixBursaryInvoice")
                .then((res) => {
                    //   console.log("Fixed");
                })
                .catch((err) => {
                    //   console.log("Not Fixed");
                });
        },
        toggleSession(value) {
            if (value.value == true) {
                // Fetch data by session term
                this.filter.activesessionTermID = ""; // Reset session term ID for cumulative data
                this.filter.sessionTermID = "";
                this.newClassPayment();
                this.fetchAnalytics(); // Update analytics for cumulative data
                this.showOutstanding = value;
            } else {
                // Fetch current session data
                this.filter.activesessionTermID = "active"; // Filter by active session
                // Restore active session ID
                axios
                    .get(this.$route("sessionterm.active"))
                    .then((res) => {
                        this.filter.sessionTermID = res.data.data.id;
                        this.st_active = res.data.data.id;
                        this.newClassPayment();
                        this.fetchAnalytics();
                    })
                    .catch((err) => {
                        console.error(
                            "Error fetching active session-term:",
                            err
                        );
                    });
                this.showOutstanding = value.value;
                // Fetch data normally
                //this.filter.activesessionTermID = "active"; // Set to active session term
                // this.newClassPayment();
                // this.fetchAnalytics(); // Update analytics for current session
            }
        },
        setCurrent(trans, student_id) {
            this.current = trans;
        },
        // method to get the next page of items
        getNextPage(k) {
            this.newClassPayment(this.filter, k);
        },
        setCurrentInvoice(invoice) {
            this.current = invoice;
        },
        getAllSesterm() {
            this.Loading = true;
            axios
                .get("/sessionterm/subschool")
                .then((res) => {
                    this.sesTermAll = res.data.data;
                })
                .catch((err) => {
                    console.error("Error fetching session terms:", err);
                })
                .finally((er) => {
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
                    this.filter.paynameID = this.payNames[0].id;
                })
                .catch((err) => {
                    console.error("Error fetching payment names:", err);
                });
        },
        getClasses() {
            this.getClassesLoading = true;
            axios
                .post("/registration/classes", this.filter)
                .then((res) => {
                    this.class_descriptions = res.data;
                    //   console.log(this.class_descriptions);
                    this.class_descriptions.forEach((class_description) => {
                        Object.assign(class_description, {
                            className:
                                class_description.class_name +
                                "  " +
                                class_description.arm_name.toUpperCase(),
                        });
                    });
                    this.filter.classDescId =
                        this.class_descriptions.length > 0
                            ? this.class_descriptions[0].class_description_id
                            : null;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },
        getProgramme() {
            this.loading = true;
            axios
                .get("/bursary/getProgrammesForClassLedger")
                .then((res) => {
                    this.programmes = res.data.programmes;
                    // Update filter options
                    if (this.programmes.length > 0) {
                        this.filter.progId = this.programmes[0].id;
                        this.filter.classDescId = ""; // Reset class filter
                        this.getClasses();
                    }
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        newClassPayment(filters = null, url = false) {
            let uri = url ? url : "/bursary/newClassPayment";
            this.loading = true;
            axios
                .post(uri, { filters: this.filter })
                .then((response) => {
                    this.paymentList = response.data;
                })
                .catch((err) => {
                    // Handle error
                    console.error("Error fetching payment list:", err);
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        newClassPaymentFetch(user_id, filters = null, url = false) {
            let uri = url ? url : "/bursary/newClassPayment";
            this.loading = true;
            axios
                .post(uri, { filters: this.filter, user_id: user_id })
                .then((response) => {
                    this.paymentList = response.data;
                })
                .catch((err) => {
                    // Handle error
                    console.error("Error fetching payment list for user:", err);
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        async studentWallet(student_wallet) {
            try {
                // Send the payment email without waiting for the response
                this.send_payment_email(student_wallet);

                // Add a delay of 2 seconds before opening the new tab
                await new Promise((resolve) => setTimeout(resolve, 2000));

                const url = `wallet/`;
                window.open(url, "_blank");
            } catch (error) {
                console.error("Error in studentWallet:", error);
            }
        },

        async send_payment_email(student_wallet) {
            try {
                // Perform the GET request
                const response = await axios.get(
                    `/bursary/wallet?payment_email=${student_wallet}`
                );

                // Handle successful response if needed
                return response;
            } catch (err) {
                // Handle error
                console.error("Error in send_payment_email:", err);
                throw err;
            } finally {
                this.loading = false;
            }
        },

        searchClassPayment(filters = null, url = false) {
            let uri = url ? url : "/bursary/newClassPayment";
            //   this.loading = true;
            axios
                .post(uri, { filters: this.filter })
                .then((response) => {
                    this.searchPaymentList = response.data;
                })
                .catch((err) => {
                    // Handle error
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        busarPayForStudent(student) {
            this.loading = true;
            axios
                .post("/bursary/class_ledger/pay_online", student)
                .then((response) => {
                    location.assign(this.$route("bursary.payment.info"));
                })
                .catch((err) => {
                    // Handle error
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        fetchAnalytics() {
            axios
                .post("/bursary/fetchAnalytics", { filters: this.filter })
                .then((response) => {
                    this.analytics_data = response.data;
                    // Update the Vue data properties with the received data
                    //Compulsory Schedule
                    this.compulsoryTotal = response.data.totalCompschedule;
                    this.totalPaid = response.data.totalComptransaction;
                    this.totalBalance =
                        response.data.totalCompschedule -
                        response.data.totalComptransaction;

                    //Optinal Schedule
                    this.optionalTotal = response.data.totalOptionschedule;
                    this.optionalTotalPaid = response.data.totalOptransaction;
                    this.optionalTotalBalance =
                        response.data.totalOptionschedule -
                        response.data.totalOptransaction;

                    //Outsatanding Total
                    this.outstandingBalance = response.data.outstandingBalance;
                })
                .catch((error) => {
                    console.error("Error fetching analytics:", error);
                });
        },
        printDemo() {
            this.$refs.easyPrint.print();
        },
        printDemo() {
            const schoolNameDiv = document.querySelector(".school_name");
            if (schoolNameDiv) {
                schoolNameDiv.style.display = "none";
            }

            const btn = document.querySelectorAll(".print-alert, .print-hide");
            btn.forEach((btn) => {
                btn.style.display = "none";
            });
            this.$refs.easyPrint.print();

            // Show the hidden button after printing
            setTimeout(() => {
                //     btn.forEach((btn) => {
                //       btn.style.display = "block";
                //     });
                //   }, 1000);
                btn.forEach((btn) => {
                    if (btn.classList.contains("btn-actions-pane-left")) {
                        btn.style.display = "flex"; // Restore flex for toggle button container
                    } else {
                        btn.style.display = "block"; // Restore block for other elements
                    }
                });
            }, 1000);
        },
        generateExcel(filters = null, url = false) {
            this.showPrintExcelLoading = true;
            let uri = url ? url : "/bursary/generate_excel";
            this.loading = true;

            axios
                .post(uri, { filters: this.filter }, { responseType: "blob" }) // Added missing object for config
                .then((response) => {
                    var fileURL = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    var fileLink = document.createElement("a");

                    fileLink.href = fileURL;
                    fileLink.setAttribute("download", "Class Ledger.xlsx");
                    document.body.appendChild(fileLink);

                    fileLink.click();
                })
                .catch((err) => {
                    console.error("Error generating Excel:", err);
                    swal("Error", err.response.data.message, "error");
                })
                .finally(() => {
                    this.showPrintExcelLoading = false;
                    this.loading = false; // Added this line to reset the loading state
                });
        },

        search_input() {
            this.searchClassPayment(this.filter);
        },
    },
    beforeCreate() {
        axios
            .get(this.$route("sessionterm.active"))
            .then((res) => {
                this.st_active = res.data.data.id;
                this.filter.sessionTermID = res.data.data.id;
                this.filter.activesessionTermID = "active";
                //this.session_term = res.data.session + ' - ' + res.data.term;
            })
            .catch((err) => {
                // swal("Error", "Unable to fetch active session-term", "error");
            })
            .finally(() => {
                this.loading = false;
            });
    },
    //     beforeCreate(){
    //         axios
    //         .get(this.$route("app.activeterm"))
    //         .then(res => {
    //             if (res.data.session) {
    //                 this.show = true

    //                 this.session = res.data.session
    //                 this.term = res.data.term
    //             }
    //         })
    //   },
    mounted() {
        this.fixBursaryInvoiceBalanceNull();

        this.getProgramme();

        // this.fetchAnalytics();
    },
    watch: {
        "filter.progId": function () {
            this.getClasses();
            this.fetchAnalytics();
        },
        "filter.sessionTermID": function () {
            this.fetchAnalytics();
        },
        "filter.classDescId": function () {
            this.fetchAnalytics();
        },
        "filter.paymentStatus": function () {
            this.newClassPayment(); // Already correct
        },
        // "filter.progId": function () {
        //     this.getClasses();
        // },
        // "filter.progId": function () {
        //     this.fetchAnalytics(this.filter.progId);
        // },

        // "filter.sessionTermID": function () {
        //     this.fetchAnalytics(this.filter.sessionTermID);
        // },
        // "filter.classDescId": function () {
        //     this.fetchAnalytics(this.filter.classDescId);
        // },
        // "filter.paymentStatus": function () {
        //     this.newClassPayment();
        // },
    },
};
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

.widget-numbers2 {
    font-weight: 300 !important;
    font-size: 1.5rem !important;
}

/* .small-icon-wrapper {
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
} */

.one {
    margin-top: 20px;
}

.one {
    margin-top: 20px;
}

.oneOpt {
    margin-top: 20px;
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
    height: 140px;
    /* Set your desired height */
}

.custom-widget .widget-chart-content {
    height: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 20px;
}
.ledger .btn:hover {
    background-color: #465e52;
    color: black;
}

.custom-widget .widget-title {
    text-align: center;
}

.big-icon {
    font-size: 2rem;
    /* Adjust the size of the icons */
    margin-right: 2px;
    /* Adjust the space between icon and text */
}

.title {
    margin-bottom: 4px;
    /* Adjust the space between title and content */
}

@media print {
    .print-only {
        display: block !important;
    }

    .print-hide {
        display: none !important;
        /* Ensure no space is reserved */
        visibility: hidden !important;
        /* Additional safeguard */
        height: 0 !important;
        /* Collapse height */
        width: 0 !important;
        /* Collapse width */
        margin: 0 !important;
        /* Remove margins */
        padding: 0 !important;
        /* Remove padding */
    }

    table th:last-child,
    table td:last-child {
        display: none !important;
        /* Hide the Action column header and cells */
    }
}

.print-only {
    display: none;
}

.btn-actions-pane-left {
    /* Remove any existing float or margin */
    float: none;
    margin: 0;

    /* Use flexbox to align items */
    display: flex !important;
    justify-content: flex-end;
    /* Align items to the right */
}
</style>
