<template>
    <div>
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
            <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"></i>
                        Revenue &nbsp;
                        <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question"
                                aria-hidden="true"></i></b-badge>
                        <b-popover target="sche" :placement="'right'" title="Payment Schedule" triggers="hover focus"
                            :content="'Allows you to check all Revenue'">
                        </b-popover>
                    </div>
                </div>
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <div class="card-body">
                    <div class="row mt-3">
                        <div class="col-md-9 mb-4">
                            <div class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-0 pr-0">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Duration</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="duration"
                                        @change="fetchRevenueChartData">
                                        <option value="week">This Week</option>
                                        <option value="month">This Month</option>
                                    </select>
                                </div>
                            </div>
                            <b-card title="Revenue Amount" class="main-card shadow-md mb-4">
                                <RevenueRatio v-if="revenueChart != ''" :chartData="revenueChart" :key="revenueChart" />
                            </b-card>
                        </div>

                        <div class="col-md-3">
                            <VueElementLoading :active="revenueDataLoading" spinner="line-scale"
                                color="var(--primary)" />
                            <div class="row text-center pl-5 pr-5">
                                <div class="col-md-12 mb-3" style="font-weight: 800">
                                    <h4><b>Revenue</b></h4>
                                </div>

                                <div class="col-md-12 mb-4 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <div style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        ">
                                        <i>Today:</i>
                                    </div>
                                    <div style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        " class="text-success">
                                        &#8358; {{ revenue_result && Number(revenue_result.today_total).toLocaleString()
                                        }}
                                    </div>
                                </div>
                                <div class="col-md-12 mb-4 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <div style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        ">
                                        <i>This Week:</i>
                                    </div>
                                    <div style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        " class="text-success">
                                        &#8358; {{ revenue_result &&
                Number(revenue_result.this_week_total).toLocaleString() }}
                                    </div>
                                </div>
                                <div class="col-md-12 mb-4 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <div style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        ">
                                        <i>This Month:</i>
                                    </div>
                                    <div style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        " class="text-success">
                                        &#8358; {{ revenue_result &&
                Number(revenue_result.this_month_total).toLocaleString() }}
                                    </div>
                                </div>
                                <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <div style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        ">
                                        <i>This Year:</i>
                                    </div>
                                    <div style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        " class="text-success">
                                        &#8358; {{ revenue_result &&
                Number(revenue_result.this_year_total).toLocaleString() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class=" col-md-3 d-flex flex-column mb-3">
                            <div style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                            <input type="date" class="form-control" v-model="filter.from">
                        </div>
                        <div class=" col-md-3 d-flex flex-column mb-3">
                            <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                            <input type="date" class="form-control" v-model="filter.to">
                        </div>
                        <div class=" col-md-4 d-flex flex-column mb-3">
                            <input type="text" class="form-control" placeholder="Name or ID" v-model="filter.search" />
                        </div>

                        <div class="col-md-2 col-sm-12 btn-large mb-3 d-flex justify-content-center">
                            <button class="btn btn-large btn-success" @click="searchAnalytics"
                                style=" font-size: 18px;">
                                Search
                            </button>
                        </div>
                    </div>
                    <div class="mt-5 revenue" v-if="Revenue_data.data.length">
                        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                            <thead>
                                <tr class="text-center" style="
                                        color: #000000;
                                        font-weight: 600;
                                        font-size: 12px;
                                    ">
                                    <th class="px-4">#</th>
                                    <th class="px-4">Revenue Code</th>
                                    <th class="px-4">Revenue name</th>
                                    <th class="px-4">No of Transaction</th>
                                    <th class="px-4">Amount (&#8358;)</th>
                                    <th class="px-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-for="(revenue, index) in Revenue_data.data" :key="revenue.id">

                                    <td style=" line-height: 20px; color: rgba(0, 0, 0, 0.53); font-weight: 600;
                                            font-size: 12px;
                                        ">
                                        {{ index + 1 }}
                                    </td>
                                    <td
                                        style="line-height: 20px; color: #000000; font-weight: 600; font-size: 12px;vertical-align: middle;">
                                        {{ revenue.revenue_code }}
                                    </td>
                                    <td
                                        style="line-height: 20px; color: #000000; font-weight: 600; font-size: 12px;vertical-align: middle;">
                                        {{ revenue.revenue_name }}
                                    </td>
                                    <td
                                        style="line-height: 20px; color: #000000; font-weight: 600; font-size: 12px;vertical-align: middle;">
                                        {{ Number(revenue.transaction_count).toLocaleString() }}
                                    </td>
                                    <td
                                        style="line-height: 20px; color: #000000; font-weight: 600; font-size: 12px;vertical-align: middle;">
                                        {{ Number(revenue.amount).toLocaleString() }}
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                <span slot="button-content">
                                                    <font-awesome-icon icon="th" />
                                                </span>
                                                <div>
                                                    <button type="button" tabindex="0" class="dropdown-item"
                                                        @click="$bvModal.show('revenue_list'); setCurrent(revenue);">
                                                        <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                                                        <span>View Transactions</span>
                                                    </button>
                                                </div>
                                                <!-- <inertia-link type="button" tabindex="0" class="dropdown-item"
                                                    @click="$bvModal.show('revenue_list');">
                                                    <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                                                    View Transactions
                                                </inertia-link> -->

                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <div v-if="Revenue_data.data != ''" class="card-footer">
                            <pagination :links="Revenue_data.links" v-on:fetchDataFrom="getNextPage($event)">
                            </pagination>
                        </div>
                    </div>
                    <div v-else class="alert alert-info text-center">
                        <h4>No record found</h4>
                    </div>
                </div>
            </div>
        </div>

        <b-modal size="xl" id="revenue_list" hide-footer>
            <Revenue :my_modal="this.$bvModal" :revenue="revenue" />

        </b-modal>
    </div>

</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import RevenueRatio from "./RevenueRatio";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import RevenueList from "./revenue";


export default {
    name: "Revenue Ratio",
    // props: ["data"],
    components: {
        PageTitle,
        VueElementLoading,
        Spinner,
        Pagination,
        RevenueRatio,
        "font-awesome-icon": FontAwesomeIcon,
        "Revenue": RevenueList,

    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            loading: false,
            heading: "Revenue",
            subheading: "Manage Online Revenue",
            icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            filter: {
                from: '',
                to: '',
                search: ''
            },
            Revenue_data: {},
            revenue_result: {},
            revenueChart: {},
            duration: "week",
            revenueDataLoading: true,
            revenue:""
        };
    },
    methods: {
        setCurrent(data) {
            this.revenue = data;
        },
        searchAnalytics() {
            this.fetchRevenueAmount(this.filter)
        },
        getNextPage(k) {
            this.fetchRevenueAmount(this.filter, k);
        },
        fetchRevenueAmount(filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("bursary.revenue.revenue-amount");
            axios
                .post(uri, { filters: filters })
                .then(res => {
                    this.Revenue_data = res.data;
                })
                .catch(err => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.loading = false;
                });
        },
        revenueSummary() {
            this.revenueDataLoading = true;
            axios
                .get(this.$route("bursary.generate.revenue_summary"))
                .then(res => {
                    this.revenue_result = res.data;
                })
                .catch(err => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.revenueDataLoading = false;
                });
        },

        fetchRevenueChartData() {
            this.Loading = true;

            axios
                .post(this.$route("bursary.generate.renevue.chart_data"), { duration: this.duration })
                .then(res => {
                    this.revenueChart = res.data;
                })
                .catch(err => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },



    },

    mounted: function () {
        this.fetchRevenueChartData();
        this.revenueSummary()
        this.fetchRevenueAmount()
    },
};
</script>

<style scoped>
.form-control::placeholder {
    /* font-style: italic; */
    font-family: Arial, sans-serif;
    /* Change to your desired font */
    font-size: 10px;
}

.revenue-input input {
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    height: 40px;
}

.revenue-input select {
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    height: 40px;
    font-style: italic;
    font-family: Arial, sans-serif;
    /* Change to your desired font */
    font-size: 10px;
}

@media (max-width: 850px) {
    .revenue table {
        overflow-x: auto !important;
        width: 100% !important;
    }
}
</style>
