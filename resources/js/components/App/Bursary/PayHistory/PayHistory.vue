<template>
    <div>
        <!-- v-if="userHasPermission('bursary.payhistory.view')" -->
        <!-- pay history -->
        <div class="main-card mb-3 card shadow">
            <div class="card-body">
                <!-- <adminFilter  @studentID="getData($event)" /> -->
                <div class="row">
                    <div class="col-12 col-md-4 mb-3 mt-1">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.sessTermId"
                                @change="filterTransactions"
                            >
                                <option value="">-- Select Session --</option>
                                <option
                                    v-for="st in sesterm"
                                    :key="st.id"
                                    :value="st.id"
                                >
                                    {{ st.session.sesname }} -
                                    {{ st.term.term_name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3 mt-1" v-if="purpose == ''">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Pay Name</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.payNameId"
                                @change="filterTransactions"
                            >
                                <option value="">-- Select Pay Name --</option>
                                <option
                                    :value="payname.id"
                                    v-for="(payname, index) in payNames"
                                    :key="index"
                                >
                                    {{ payname.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3 mt-1">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Status</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.statusID"
                                @change="filterTransactions"
                            >
                                <option value="">-- Select Status --</option>
                                <option value="APPROVED">Approved</option>
                                <option value="PENDING">Pending</option>
                                <option value="DECLINED">Declined</option>
                            </select>
                        </div>
                        <br /><br />
                        <center>
                            <inertia-link
                                :href="
                                    '/bursary/print/bulk/receipt?stid=' +
                                    filter.sessTermId +
                                    '&user_id=' +
                                    this.student_id
                                "
                                v-if="
                                    filter.sessTermId != '' &&
                                    payTransactions.data != ''
                                "
                                class="btn btn-lg btn-success px-lg-5 btn-shadow"
                                ><span class="fa fa-print"></span> View Bulk
                                Receipt</inertia-link
                            >
                        </center>
                    </div>
                </div>
                <br />
                <div
                    v-if="payTransactions.data != ''"
                    class="alert alert-warning text-center"
                >
                    <b
                        >Notice: Click on update status in the action menu to
                        resolve payment dispute.</b
                    >
                </div>
                <br />
                <table
                    v-if="payTransactions.data != ''"
                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                >
                    <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                    />
                    <thead>
                        <th>#</th>
                        <th>Transaction Bulk Id</th>
                        <th>Payment Name</th>
                        <th>Amount (NGN)</th>
                        <th>Payment Description</th>
                        <th>Transaction Date</th>
                        <th>Payment Type</th>
                        <th>Status</th>
                        <th width="8%">Action</th>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(paytran, index) in payTransactions.data"
                            :key="index"
                        >
                            <td>{{ index + 1 }}</td>
                            <td>{{ paytran.bulk_orderid }}</td>
                            <td>{{ paytran.name }}</td>
                            <td>{{ paytran.amount_paid }}</td>
                            <td>{{ paytran.description }}</td>
                            <td>{{ paytran.trans_date }}</td>
                            <td v-if="paytran.payment_type == 'CARD'">
                                <i
                                    class="pe-7s-credit mr-2"
                                    style="font-size: 1.53em"
                                ></i>
                                {{ paytran.payment_type }}
                            </td>
                            <td v-if="paytran.payment_type == 'CASH'">
                                <i
                                    class="pe-7s-cash mr-2"
                                    style="font-size: 1.53em"
                                ></i>
                                {{ paytran.payment_type }}
                            </td>
                            <td>
                                <div
                                    class="ml-1 badge badge-pill badge-success badge-success"
                                    :class="{
                                        'badge-success':
                                            paytran.status == 'APPROVED',
                                        'badge-danger':
                                            paytran.status == 'DECLINED',
                                        'badge-info':
                                            paytran.status == 'PENDING',
                                    }"
                                >
                                    {{ paytran.status }}
                                </div>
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
                                            <font-awesome-icon icon="th" />
                                        </span>
                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="
                                                setCurrent(paytran);
                                                $bvModal.show('pay-details');
                                            "
                                        >
                                            <!-- v-if="userHasPermission('bursary.payhistory.details')" -->
                                            <i
                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                            ></i>
                                            <span>View Details</span>
                                        </button>
                                        <inertia-link
                                            :href="
                                                '/bursary/print/receipt?id=' +
                                                paytran.orderid +
                                                '&user_id=' +
                                                paytran.user_id +
                                                '&stid=' +
                                                paytran.session_term_id
                                            "
                                            tabindex="0"
                                            class="dropdown-item"
                                            v-if="paytran.status == 'APPROVED'"
                                        >
                                            <i
                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                            ></i>
                                            <span>View Reciept</span>
                                        </inertia-link>
                                        <button
                                            v-if="paytran.status != 'APPROVED'"
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="updateStatus(paytran.id)"
                                        >
                                            <!-- userHasPermission('bursary.payhistory.status') &&  -->
                                            <i
                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                            ></i>
                                            <span>Update Status</span>
                                        </button>

                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="
                                                setCurrent(paytran);
                                                $bvModal.show('pay-schedule');
                                            "
                                            v-if="
                                                userHasPermission(
                                                    'bursary.report.view.new'
                                                )
                                            "
                                        >
                                            <!-- v-if="userHasPermission('bursary.payhistory.details')" -->
                                            <i
                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                            ></i>
                                            <span>Change Schedule</span>
                                        </button>

                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="
                                                deleteTransaction(paytran.id)
                                            "
                                            v-if="
                                                userHasPermission(
                                                    'bursary.report.view.new'
                                                ) &&
                                                paytran.payment_type === 'CASH'
                                            "
                                        >
                                            <i
                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                            ></i>
                                            <span>Delete</span>
                                        </button>
                                    </b-dropdown>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div
                    v-if="payTransactions.data == ''"
                    class="alert alert-info text-center"
                >
                    <b>No Payment History Found</b>
                </div>
                <div v-if="payTransactions.data != ''" class="card-footer">
                    <pagination
                        :links="payTransactions.links"
                        v-on:fetchDataFrom="getNextPage($event)"
                    ></pagination>
                </div>
            </div>
        </div>
        <!-- pay history details modal  -->
        <b-modal
            id="pay-details"
            size="lg"
            hide-footer
            title="Payment Transaction Details"
        >
            <!-- v-if="userHasPermission('bursary.payhistory.details')" -->
            <paydetails
                :my_modal="this.$bvModal"
                :transaction="current_trans"
            />
        </b-modal>
        <!-- edit history details modal  -->
        <b-modal
            id="pay-edit"
            size="lg"
            hide-footer
            title="Payment Transaction Details"
        >
            <!-- v-if="userHasPermission('bursary.payhistory.details')" -->
            <editpay
                :my_modal="this.$bvModal"
                :transaction="current_trans"
                :paynames="payNames"
                @transact-Edited="getPayTransaction"
            />
        </b-modal>
        <!-- resolve dispute modal  -->
        <b-modal id="resolve-dispute" hide-footer title="Resolve Dispute">
            <!-- v-if="userHasPermission('bursary.payhistory.status')" -->
            <resolvedispute
                :my_modal="this.$bvModal"
                :transaction="current_trans"
                :paynames="payNames"
                @transact-Edited="getPayTransaction"
            />
        </b-modal>

        <!-- change pay schedule modal  -->
        <b-modal
            id="pay-schedule"
            size="md"
            hide-footer
            title="Change Payment schedule"
        >
            <!-- v-if="userHasPermission('bursary.payhistory.schedule')" -->
            <changepayschedule
                :my_modal="this.$bvModal"
                :transaction="current_trans"
                @schedule-changed="getPayTransaction"
            />
        </b-modal>
    </div>
</template>

<script>
import paydetails from "./PayHistoryDetails";
import editpay from "./EditPayHistory";
import resolvedispute from "./ResolveDispute";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import changepayschedule from "./ChangePaySchedule";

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
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        Pagination,
        paydetails,
        editpay,
        resolvedispute,
        changepayschedule,
    },
    props: {
        id: String,
        auth_id: String,
        purpose: String,
        type: String,
    },

    data() {
        return {
            loading: false,
            student_id: "",
            payTransactions: {},
            payNames: {},
            sesterm: {},
            filter: {
                payNameId: "",
                sessTermId: "",
                statusID: "",
            },
            current_trans: {},
        };
    },
    methods: {
        // get all payment transactions
        getPayTransaction(filters = null, url = false) {
            if (
                this.$page.auth.user.student ||
                this.$page.auth.roles.includes("prospective") ||
                this.type === "admin_search"
            ) {
                this.student_id = this.auth_id;
                this.loading = true;
                let uri = url
                    ? url
                    : this.$route(
                          "bursary.get.paytransaction",
                          this.student_id
                      );
                axios
                    .post(uri, { filters: filters })
                    .then((res) => {
                        this.payTransactions = res.data;
                        this.loading = false;
                    })
                    .catch((err) => {
                        swal(
                            "Error",
                            this.getMessage("fetchError", [
                                "Payment Transaction",
                            ]),
                            "error"
                        );
                    });
            } else {
                this.student_id = this.id;
                this.loading = true;
                let uri = url
                    ? url
                    : this.$route(
                          "bursary.get.paytransaction",
                          this.student_id
                      );
                axios
                    .post(uri, { filters: filters })
                    .then((res) => {
                        this.payTransactions = res.data;
                        this.loading = false;
                    })
                    .catch((err) => {
                        swal(
                            "Error",
                            this.getMessage("fetchError", [
                                "Payment Transaction",
                            ]),
                            "error"
                        );
                    });
            }
        },
        getNextPage(k) {
            this.getPayTransaction(this.filter, k);
        },
        //filter transactions
        filterTransactions() {
            this.getPayTransaction(this.filter);
        },

        //get all payment name
        getPayName(url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("bursary.get.payname");
            axios
                .get(uri)
                .then((res) => {
                    this.payNames = res.data;
                })
                .catch((err) => {
                    swal(
                        "Error",
                        this.getMessage("fetchError", ["Payment Name"]),
                        "error"
                    );
                })
                .finally(() => {
                    // this.POSloading = false;
                });
        },

        //set current transaction
        setCurrent(trans) {
            this.current_trans = trans;
        },

        //function to get all session term
        getSessionTerm() {
            axios
                .get("/bursary/sessionterm")
                .then((res) => {
                    this.sesterm = res.data;
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch session-term", "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        updateStatus(id) {
            this.loading = true;
            axios
                .get("/bursary/check/status?id=" + id)
                .then((res) => {
                    this.getPayTransaction(this.filter);
                })
                .catch((err) => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        deleteTransaction(id) {
            this.$swal({
                icon: "warning",
                title: "Delete Transaction",
                text: "Are you sure you want to perform this operation?. A record of this acton will be kept.",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    axios
                        .get("/bursary/transaction/delete?id=" + id)
                        .then(() => {
                            this.$swal(
                                "Success",
                                "Operation Successful",
                                "success"
                            );
                            this.$inertia.reload({
                                method: "get",
                                data: {},
                                preserveState: false,
                                preserveScroll: false,
                                only: [],
                            });
                        })
                        .catch((error) => {
                            this.$swal("Error", error, "error");
                            this.loading = false;
                            this.errored = true;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },
    },
    mounted() {
        this.getPayTransaction(this.filter);
        this.getPayName();
        this.getSessionTerm();
        // console.log(23);
    },
};
</script>

<style scoped></style>
