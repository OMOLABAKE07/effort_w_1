<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

            <div class="pt-4">
                <div class="row">
                    <div class="col mb-2">
                        <div class="box shadow-sm">
                            <table class="table table-borderless">
                                <th width="50%" class="border-right">
                                    <span class="h5">All Transfer</span>
                                </th>
                                <th width="50%">
                                    <span class="h5">{{
                                        analytics && Number(analytics.inward) + Number(analytics.outward) || 0
                                    }}</span>
                                </th>
                            </table>
                        </div>
                    </div>
                    <div class="col mb-2">
                        <div class="box shadow-sm">
                            <table class="table table-borderless">
                                <th width="50%" class="border-right">
                                    <span class="h5">Inward</span>
                                </th>
                                <th width="50%">
                                    <span class="h5">{{ analytics && analytics.inward || 0 }}</span>
                                </th>
                            </table>
                        </div>
                    </div>
                    <div class="col mb-2">
                        <div class="box shadow-sm">
                            <table class="table table-borderless">
                                <th width="50%" class="border-right">
                                    <span class="h5">Outward</span>
                                </th>
                                <th width="50%">
                                    <span class="h5">{{ analytics && analytics.outward || 0 }}</span>
                                </th>
                            </table>
                        </div>
                    </div>
                    <div class="col mb-2">
                        <div class="box shadow-sm">
                            <table class="table table-borderless">
                                <th width="50%" class="border-right">
                                    <span class="h5">Processed Inward</span>
                                </th>
                                <th width="50%">
                                    <span class="h5">{{ analytics && analytics.released_outward || 0 }}</span>
                                </th>
                            </table>
                        </div>
                    </div>
                    <div class="col mb-2">
                        <div class="box shadow-sm">
                            <table class="table table-borderless">
                                <th width="50%" class="border-right">
                                    <span class="h5">Processed Outward</span>
                                </th>
                                <th width="50%">
                                    <span class="h5">{{ analytics && analytics.accepted_inward || 0 }}</span>
                                </th>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="main-card mb-3 card">
                    <!-- <div class="card-body">
                <table class="table table-borderless">
                    <th class="text-center" width="20%">
                        <span class="h5">All Transfer</span> <br />
                        <span class="h5">{{ Number(analytics.inward)+Number(analytics.outward) || 0 }}</span>
                    </th>
                    <th class="text-center" width="20%">
                        <span class="h5">Inward</span> <br />
                        <span class="h5">{{ analytics.inward || 0 }}</span>
                    </th>
                    <th class="text-center" width="20%">
                        <span class="h5">Outward</span> <br />
                        <span class="h5">{{ analytics.outward || 0 }}</span>
                    </th>
                    <th class="text-center" width="20%">
                        <span class="h5">Accepted Inward</span> <br />
                        <span class="h5">{{ analytics.released_outward || 0 }}</span>
                    </th>
                    <th class="text-center" width="20%">
                        <span class="h5">Released Outward</span> <br />
                        <span class="h5">{{ analytics.accepted_inward || 0 }}</span>
                    </th>
                </table>
            </div> -->
                </div>
                <tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'" :tab-class="'tab-item'"
                    :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'" @onClick="handleClick" />
            </div>
            <div class="col-md-12" v-if="currentTab === 'tab1'">
                <b-card class="mb-3" no-body>
                    <template v-slot:title>
                        <b-badge href="#" variant="info" id="session-tab" pill>
                            <i class="fa fa-question" aria-hidden="true"></i>
                        </b-badge>
                    </template>
                    <div class="row">
                        <div class="col-md-12">
                            <InwardTransfer @filters="getTransferHistoryWithFilters($event)" />
                        </div>
                    </div>
                </b-card>
            </div>

            <div class="col-md-12" v-if="currentTab === 'tab2'">
                <b-card class="mb-3" no-body>
                    <template v-slot:title>
                        Transfer
                        <b-badge href="#" variant="info" id="session-term_tab" pill>
                            <i class="fa fa-question" aria-hidden="true"></i>
                        </b-badge>
                    </template>
                    <div class="row">
                        <div class="col-md-12">
                            <OutwardTransfer @filters="getTransferHistoryWithFilters($event)" />
                        </div>
                    </div>
                </b-card>
            </div>
        </div>
    </transition>
</template>

<script>
import Trend from "vuetrend";

import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
// import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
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
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
import Tabs from "vue-tabs-with-active-line";
import OutwardTransfer from "./Partials/OutwardTransfer";
import InwardTransfer from "./Partials/InwardTransfer";


export default {
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
        Main,
        PageTitle,
        OutwardTransfer,
        InwardTransfer,
        // "font-awesome-icon": FontAwesomeIcon, OutwardTransfer,
        Slick,
        trend: Trend,
        Spinner,
        Tabs,
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Terms Management",
        };
    },
    layout: (h, page) => h(Main, [page]),



    data: function () {
        return {
            loading: false,
            MPloading: false,
            heading: "STUDENT TRANSFER",
            subheading: "Transfer Student from one school to the other",
            icon: "pe-7s-safe icon-gradient bg-tempting-azure",
            current_term: null,
            terms: { data: [] },
            search: "",
            quickTransfer: { data: [] },
            user_info: {},
            analytics: {},
            currentTab: {},
            filters: {},
            analytics: {},

            tabs: [
                {
                    title:
                        '<i class="badge badge-pill badge-primary">1</i>  Inward Transfers.',
                    value: "tab1",
                    disabled: false,
                },
                {
                    title:
                        '<i class="badge badge-pill badge-primary">2</i>  Outward Transfers.',
                    value: "tab2",
                    disabled: false,
                },
            ],
            currentTab: "tab1",
            my_modal: Object,

        };
    },

    methods: {

        handleClick(newTab) {
            var tab = newTab.replace("tab", "");
            if (tab == "1") {
                this.currentTab = newTab;
            }
            if (tab == "2") {
                this.currentTab = newTab;
            }
            // if (tab == '3') {
            //   this.currentTab = newTab
            // }
        },

        getTransferHistoryWithFilters(data) {
            this.filters = data;
            this.getTransferHistory();
        },
        getTransferAnalytics(filters = null) {
            this.loading = true;
            axios
                .post("/ogsera/get_transfer_analytics",
                    {
                        school_code: this.$page.tenant.school_code,
                        filters: this.filters
                    }, {
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                    }
                })
                .then((res) => {
                    this.analytics = res.data.data[0];
                    this.loading = false;
                })
                .catch((err) => {
                    this.loading = false;
                    toastr.error("Unable to create student");
                })
                .finally(() => {
                    this.loading = false;
                });
            // }
        },


    },
    mounted() {
        this.getTransferAnalytics()
    },
};
</script>
<style scoped>
.box {
    padding: 10px;
    text-align: center;
    background: white;
    border-radius: 7px;
    transition: all 0.5s linear;
}

.box:hover {
    padding: 12px;
    background: #fafff8;
}

th {
    height: 60px;
    vertical-align: center;
}
</style>
