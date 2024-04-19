<template>
    <div>
        <div>
            <page-title
                :heading="heading"
                :subheading="subheading"
                :icon="icon"
            ></page-title>
            <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                    <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    >
                        <i
                            class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"
                        ></i>
                        Revenue &nbsp;
                        <b-badge href="#" variant="info" id="sche" pill
                            ><i class="fa fa-question" aria-hidden="true"></i
                        ></b-badge>
                        <b-popover
                            target="sche"
                            :placement="'right'"
                            title="Payment Schedule"
                            triggers="hover focus"
                            :content="'Allows you to check all Revenue made'"
                        >
                        </b-popover>
                    </div>
                </div>
                <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
                <div class="card-body">
                    <div class="row mt-3">
                        <div class="col-md-9">
                            <div
                                class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-0 pr-0"
                            >
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                            >Duration</span
                                        >
                                    </div>
                                    <select class="form-control custom-select">
                                        <option value="">This Week</option>
                                        <option value="">This Month</option>
                                    </select>
                                </div>
                            </div>
                            <b-card
                                title="Revenue Amount"
                                class="main-card shadow-md mb-4"
                            >
                                <RevenueRatio />
                            </b-card>
                        </div>

                        <div class="col-md-3">
                            <div class="row text-center pl-5 pr-5">
                                <div
                                    class="col-md-12 mb-3"
                                    style="font-weight: 800"
                                >
                                    <h4><b>Revenue Amount</b></h4>
                                </div>

                                <div
                                    class="col-md-12 mb-4 p-3"
                                    style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px
                                            rgba(0, 0, 0, 0.25);
                                    "
                                >
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        "
                                    >
                                        <i>Today:</i>
                                    </div>
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        "
                                        class="text-success"
                                    >
                                        N 600, 000
                                    </div>
                                </div>
                                <div
                                    class="col-md-12 mb-4 p-4"
                                    style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px
                                            rgba(0, 0, 0, 0.25);
                                    "
                                >
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        "
                                    >
                                        <i>This Week:</i>
                                    </div>
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        "
                                        class="text-success"
                                    >
                                        N 600, 000
                                    </div>
                                </div>
                                <div
                                    class="col-md-12 mb-4 p-4"
                                    style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px
                                            rgba(0, 0, 0, 0.25);
                                    "
                                >
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        "
                                    >
                                        <i>This Month:</i>
                                    </div>
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        "
                                        class="text-success"
                                    >
                                        N 600, 000
                                    </div>
                                </div>
                                <div
                                    class="col-md-12 p-4"
                                    style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px
                                            rgba(0, 0, 0, 0.25);
                                    "
                                >
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 12px;
                                        "
                                    >
                                        <i>This Year:</i>
                                    </div>
                                    <div
                                        style="
                                            font-weight: 700;
                                            font-size: 21px;
                                        "
                                        class="text-success"
                                    >
                                        N 600, 000
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="row mt-4 ">
                <div class="col-md-12">
                  <div class="row revenue-input">
                    <div class=" col-md-3 d-flex flex-column mb-3" style="position:relative">
                      <div  style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                      <input type="date" class="form-control">
                    </div>
                    <div class=" col-md-3 d-flex flex-column mb-3" style="position:relative">
                      <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                      <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                      <input class="form-control fs-3" type="text" placeholder="Revenue Code">
                    </div>
                    <div class="col-md-3 col-sm-12 mb-2">
                      <button class="btn btn-primary px-5" style="border-radius:10px; font-size: 18px;
                      background-color: rgba(75, 79, 179, 0.8);">
                      <i>Search</i>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-2 d-flex justify-content-end mb-3" >
                  <button class="btn btn-primary px-2" style="border-radius:10px; font-size: 18px;"><i>Export</i></button>
                </div>
              </div> -->
                    <div class="row mt-3">
                        <div class="col-md-4 d-flex flex-column mb-3">
                            <div
                                style="
                                    position: absolute;
                                    top: -18px;
                                    font-weight: 700;
                                "
                            >
                                <i>From:</i>
                            </div>
                            <input type="date" class="form-control" />
                        </div>
                        <div class="col-md-4 d-flex flex-column mb-3">
                            <div
                                style="
                                    position: absolute;
                                    top: -18px;
                                    font-weight: 700;
                                "
                            >
                                <i>To:</i>
                            </div>
                            <input type="date" class="form-control" />
                        </div>
                        <div class="col-md-2 d-flex flex-column mb-3">
                            <!-- <div style="position:absolute; top:-18px; font-weight: 700;"></div> -->
                            <input
                                type="text"
                                class="form-control"
                                placeholder="Revenue code"
                            />
                        </div>

                        <!-- <div class="col-md-2">
  <input type="text" class="form-control" placeholder="Name or ID">
</div> -->
                        <div
                            class="col-md-2 col-sm-12 btn-large mb-3 d-flex justify-content-center"
                        >
                            <button
                                class="btn btn-large btn-success"
                                style="font-size: 18px"
                            >
                                Search
                            </button>
                        </div>
                    </div>
                    <div class="mt-5 revenue">
                        <table
                            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                        >
                            <thead>
                                <tr
                                    class="text-center"
                                    style="
                                        color: #000000;
                                        font-weight: 600;
                                        font-size: 12px;
                                    "
                                >
                                    <th class="px-4">#</th>
                                    <th class="px-4">Revenue Code</th>
                                    <th class="px-4">Revenue name</th>
                                    <th class="px-4">No of Transaction</th>
                                    <th class="px-4">Amount</th>
                                    <th class="px-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td style=" line-height: 20px; color: rgba(0, 0, 0, 0.53); font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        1
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: #000000;
                                            font-weight: 600;
                                            font-size: 12px;
                                            vertical-align: middle;
                                        "
                                    >
                                        0002
                                    </td>
                                    <td style=" line-height: 20px; color: rgba(0, 0, 0, 0.53); font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        PTA Fee
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        10
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: rgba(0, 0, 0, 0.53);
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        50000
                                    </td>
                                    <td class="text-center">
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
                                                <inertia-link
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <!-- .split(', ')[1] -->
                                                    <i
                                                        class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                    ></i>
                                                    Print Receipt
                                                </inertia-link>
                                                <inertia-link
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <!-- .split(', ')[1] -->
                                                    <i
                                                        class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                    ></i>
                                                    Check Status
                                                </inertia-link>
                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="text-center" style="height: 30px">
                                    <td style=" line-height: 20px; color: rgba(0, 0, 0, 0.53); font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                      2
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: #000000;
                                            font-weight: 600;
                                            font-size: 12px;
                                            vertical-align: middle;
                                        "
                                    >
                                        0006
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: rgba(0, 0, 0, 0.53);
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        School Fee
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        15
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: rgba(0, 0, 0, 0.53);
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        70000
                                    </td>
                                    <td class="text-center">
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
                                                <inertia-link
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <!-- .split(', ')[1] -->
                                                    <i
                                                        class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                    ></i>
                                                    Print Receipt
                                                </inertia-link>
                                                <inertia-link
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <!-- .split(', ')[1] -->
                                                    <i
                                                        class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                    ></i>
                                                    Check Status
                                                </inertia-link>
                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="text-center" style="height: 30px">
                                    <td style=" line-height: 20px; color: rgba(0, 0, 0, 0.53); font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                       3
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: #000000;
                                            font-weight: 600;
                                            font-size: 12px;
                                            vertical-align: middle;
                                        "
                                    >
                                        0010
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: rgba(0, 0, 0, 0.53);
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        Hostel Fee
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        20
                                    </td>
                                    <td
                                        style="
                                            line-height: 20px;
                                            color: rgba(0, 0, 0, 0.53);
                                            font-weight: 600;
                                            font-size: 12px;
                                        "
                                    >
                                        25000
                                    </td>
                                    <td class="text-center">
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
                                                <inertia-link
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <!-- .split(', ')[1] -->
                                                    <i
                                                        class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                    ></i>
                                                    Print Receipt
                                                </inertia-link>
                                                <inertia-link
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                >
                                                    <!-- .split(', ')[1] -->
                                                    <i
                                                        class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                    ></i>
                                                    Check Status
                                                </inertia-link>
                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
// import Pagination from "@/AppLayouts/Components/Pagination";
import RevenueRatio from "./RevenueRatio";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

export default {
    name: "Revenue Ratio",
    props: ["data"],
    components: {
        PageTitle,
        VueElementLoading,
        Spinner,
        // Pagination,
        RevenueRatio,
        "font-awesome-icon": FontAwesomeIcon,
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
            Revenue_data: {},
        };
    },
    methods: {},

    mounted: function () {},
};
</script>

<style scoped>
.form-control::placeholder {
    font-style: italic;
    font-family: Arial, sans-serif; /* Change to your desired font */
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
    font-family: Arial, sans-serif; /* Change to your desired font */
    font-size: 10px;
}

@media (max-width: 850px) {
    .revenue table {
        overflow-x: auto !important;
        width: 100% !important;
    }
}
</style>
