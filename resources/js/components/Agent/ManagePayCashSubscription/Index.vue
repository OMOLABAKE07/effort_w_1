<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="content">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-hover-shadow-2x mb-3 card">
                        <div class="card-header-tab card-header">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal col-md-8">
                                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                                Pay Cash Subscriptions
                            </div>

                            <div
                                class="btn-actions-pane-right text-right justify-content-right text-capitalize actions-icon-btn">
                                <button class="btn btn-md btn-alternate float-right" type="button"
                                    @click="$bvModal.show('create-transaction')">
                                    <i class="fa fa-paper-plane mr-2" aria-hidden="true"></i>
                                    <span>Post Payment</span>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row mb-4 mt-3" style="border-bottom: 1px solid #dddddd !important">

                                <div class="col-md-3 ">
                                    <div class="card mb-3 widget-content" style="height: 80px">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left">
                                                <div class="widget-heading">Total Payment</div>
                                            </div>
                                            <div class="widget-content-right">
                                                <div class="widget-numbers text-success">
                                                    <span> {{ total_count }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card mb-3 widget-content" style="height: 80px">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left">
                                                <div class="widget-heading">Total Amount</div>
                                            </div>
                                            <div class="widget-content-right">
                                                <div class="widget-numbers text-success">
                                                    <span>&#8358;{{ total_amount }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="row mb-3">

                                <div class="col-md-4 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Search</span>
                                        </div>
                                        <input type="text" class="form-control" v-model="search" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Start Date</span>
                                        </div>
                                        <input type="date" class="form-control" v-model="search" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">End Date</span>
                                        </div>
                                        <input type="date" class="form-control" v-model="search" />
                                    </div>
                                </div>

                                <div class="col-md-5 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Session</span>
                                        </div>
                                        <select class="form-control custom-select">
                                            <option value>-- Choose Session --</option>

                                            <option value="1 - 50">1 - 50</option>
                                            <option value="51 - 99">51 - 99</option>
                                            <option value="0 - 99">0 - 99</option>
                                            <option value="100 - 199">100 - 199</option>
                                            <option value="200 and above">200 and above</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Term</span>
                                        </div>
                                        <select class="form-control custom-select">
                                            <option value>-- Choose Term --</option>

                                            <option value="1 - 50">1 - 50</option>
                                            <option value="51 - 99">51 - 99</option>
                                            <option value="0 - 99">0 - 99</option>
                                            <option value="100 - 199">100 - 199</option>
                                            <option value="200 and above">200 and above</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3 text-center">
                                    <button class="btn btn-primary btn-lg" type="button" style="width: 100%; height: 100%;">
                                        <span>Fetch</span>
                                    </button>
                                </div>
                            </div>

                            <div class="card-border mb-3 border-primary">

                                <VueElementLoading :active="subLoading" spinner="line-scale" color="var(--primary)" />

                                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">

                                    <thead>
                                        <th>#</th>
                                        <th>Session</th>
                                        <th>Term</th>
                                        <th>Transaction Reference No.</th>
                                        <th>Bank Reference No.</th>
                                        <th>School Name</th>
                                        <th>Amount Paid (&#8358;)</th>
                                        <th>Transaction Date</th>
                                        <th>Bank Pay Date</th>
                                        <th>Bank Amount (&#8358;)</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody>

                                        <tr v-for="(sub, index) in pay_cash_transaction.data" :key="sub.id">
                                            <td>{{ index + 1 }}</td>
                                            <td>2021/2022</td>
                                            <td>Third Term</td>
                                            <td>{{ sub.trans_id }}</td>
                                            <td>{{ sub.bank_ref_no }}</td>
                                            <td>{{ sub.tenant_name }}</td>
                                            <td>{{ sub.amount }}</td>
                                            <td>{{ sub.trans_date }}</td>
                                            <td>{{ sub.bank_pay_date }}</td>
                                            <td>{{ sub.bank_paid_amount }}</td>
                                            <td>

                                                <div
                                                    class="btn-actions-pane-right text-right justify-content-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div>
                                                            <button type="button" tabindex="0" class="dropdown-item" @click="
                                                                $bvModal.show('edit-transaction'); setCurrent(sub)">
                                                                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Edit Subscription</span>
                                                            </button>
                                                        </div>

                                                        <div>
                                                            <button type="button" tabindex="0" class="dropdown-item"
                                                                @click="deleteTransaction(sub.trans_id)">
                                                                <i class="pe-7s-trash icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Delete Subscription</span>
                                                            </button>
                                                        </div>
                                                    </b-dropdown>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                                <div class="card-footer">
                                    <pagination :links="pay_cash_transaction.links" @fetchDataFrom="getNextPage($event)">
                                    </pagination>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>



        <b-modal id="create-transaction" hide-footer size="md" :title="'Create New Pay Cash Subscription'">
            <create-transaction :my_modal="this.$bvModal" @getPayCashSubscription="getPayCashSubscription" />
        </b-modal>

        <b-modal id="edit-transaction" hide-footer title="Edit Pay Cash Transaction">
            <edit-transaction @getPayCashSubscription="getPayCashSubscription" :my_modal="this.$bvModal"
                :transaction="current_transaction" />
        </b-modal>
    </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/FrequentlyAskedQuestions/create.vue";
import edit from "@/components/Agent/Plan/edit.vue";
import showPackages from "@/components/Agent/Plan/show-packages.vue";
import { ToggleButton } from "vue-js-toggle-button";
import CreateSubscription from "./Partials/create-pay-cash-subscription.vue";
import editTransaction from "./Partials/edit-transaction.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);

export default {
    components: {
        PageTitle,
        VuePerfectScrollbar,
        Pagination,
        "create-transaction": CreateSubscription,
        "edit-transaction": editTransaction,
        "font-awesome-icon": FontAwesomeIcon,
        showPackages,
        // Permission,
        Spinner,
        VueElementLoading,
        ToggleButton,
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Plans Management",
        };
    },
    layout: (h, page) => h(Main, [page]),

    mounted: function () {
        // this.getAllPlan();
    },
    props: {
        plans: {},
    },
    data: function () {
        return {
            subLoading: false,
            PPloading: false,
            heading: "Pay Cash Subscription",
            subheading: "Manage all cash paid subscription",
            icon: "pe-7s-plugin icon-gradient bg-tempting-azure",
            current_plan: null,
            filter: {},
            packages: {},
            plan_name: "",
            single_pack: "",
            search: "",
            pay_cash_transaction: "",
            current_transaction: "",
            total_amount: "",
            total_count: "",

        };
    },

    methods: {

        setCurrent(transaction) {
            this.current_transaction = transaction;
        },
        getNextPage(k) {
            this.getPayCashSubscription(k);
        },

        getPayCashSubscription(url = false) {
            // this.subLoading = true;
            let uri = url ? url : this.$route("agent.get_pay_cash_transaction");
            axios
                .get(uri)
                .then((res) => {
                    this.pay_cash_transaction = res.data.transactions;
                    this.total_amount = res.data.total_amount;
                    this.total_count = res.data.total_count;


                })
                .catch((err) => {
                    swal("Error", "Unable to fetch Transactions", "error");
                })
                .finally(() => {
                    // this.subLoading = false;
                });
        },

        deleteTransaction(trans_id) {

            this.$swal({
                icon: "warning",
                title: "Delete Transaction",
                html: `Are you sure you want to delete pay cash transaction with transaction ID "<br/><br/><strong>${trans_id}</strong>"`,
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    axios.post("/agent/pay_cash_subscription/delete?id=" + trans_id)
                        .then(() => {
                            toastr["success"](this.getMessage(data.success), "Success");
                            this.subLoading = false;
                            this.getPayCashSubscription()
                        })
                        .catch((error) => {
                            this.$swal("Info", 'Cannot delete transaction.', "info");
                            this.subLoading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.subLoading = false;
                }
            });
        },

        getMessage(errorMessage) {
            this.$swal("Error", errorMessage, "error");
        },

        getMessage(message) {
            this.$swal("Success", message, "success"); // Set "success" as the type
        },
    },

    mounted: function () {

    },

    created() {
        this.getPayCashSubscription();

    },
};
</script>

<style scoped></style>
