<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>


            <div class="col-md-12" v-if="currentTab === 'tab1'">
                <b-card class="mb-3" no-body>
                    <template v-slot:title>
                        <b-badge href="#" variant="info" id="session-tab" pill>
                            <i class="fa fa-question" aria-hidden="true"></i>
                        </b-badge>
                    </template>
                    <div class="row">
                        <div class="col-md-12">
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
                        </div>
                    </div>
                </b-card>
            </div>

            <div class="row">
                <div class="card col-md-9">

                    <div class="row ml-0 mb-4" style="border-bottom: 1px solid #dddddd !important">

                        <div style="background-color: #0B6914;" class="mb-5 col-md-12 p-2 d-flex">
                            <div>
                                <h1 style="font-size:20px; font-weight: 700; color: white;">Subject with Assessment
                                    Analysis
                                </h1>
                            </div>

                        </div>

                        <div class=" col-md-12 scroll-area-lg">
                            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                            <div v-if="this.lessonNote == 1" class="row">
                                <div class="mb-3 col-md-4">
                                    <template>
                                        <inertia-link :href="'/student_lesson_note/subject_assessment'"
                                            style=" text-decoration: none;">
                                            <div class=" card mb-1" style="color: black; max-height: 200px;">
                                                <div class="p-2">
                                                    <div class=" pb-2"
                                                        style="font-weight: 700; font-size: 13px; color: black;">

                                                    </div>
                                                    <template>
                                                        <div class="" style="font-size: 12px;">
                                                            Total Topics:
                                                        </div>
                                                        <!-- {{ (currentQuestionIndex / quizProp.questions.length * 100).toFixed(2) }}% -->
                                                        <span class="progress-label" style="font-size: 10px;">



                                                        </span>
                                                        <div class="progress" style="width: 200px; height: 6px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                aria-valuenow="30" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center text-center"
                                                            style="font-size: 11px;">
                                                            <span class=""> note taken</span>
                                                        </div>
                                                    </template>
                                                    <!-- <template v-else>
                                                            <div class="alert alert-info text-center">
                                                                <h6>No Content Available for This Subject</h6>
                                                            </div>
                                                        </template> -->

                                                </div>
                                                <div class="p-2" style="background-color: #EAF3D8;">
                                                    <div class=" pt-2" style="font-weight: 700; color: black;">
                                                        Total Assessment:
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">
                                                        %

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <!-- <div class="progress" style=" height: 10px">
                                                            <div class="progress-bar" role="progressbar" style="width: 60%"
                                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                                                <span class="progress-label">{{ 60 }}%</span>
                                                            </div>
                                                        </div> -->
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class="">assessment taken
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                        </inertia-link>
                                    </template>
                                    <template>
                                        <div class=" card mb-1" style="color: black;">
                                            <div class="p-2" style="height: 185px;">
                                                <div class=" pb-2"
                                                    style="font-weight: 700; font-size: 13px; color: black; text-transform: uppercase;">

                                                </div>
                                                <template>
                                                    <div class="" style="font-size: 12px;">
                                                        Total Topics:
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class=""> note taken</span>
                                                    </div>
                                                </template>
                                                <template>
                                                    <div class="alert alert-info text-center py-5"
                                                        style="height: 120px;">
                                                        <h6>No Content Available for This Subject</h6>
                                                    </div>
                                                </template>


                                            </div>
                                            <div class="p-2" style="background-color: #EAF3D8;">
                                                <div class=" pt-2" style="font-weight: 700; color: black;">
                                                    Total Assessment:
                                                </div>
                                                <span class="progress-label" style="font-size: 10px; ">


                                                </span>
                                                <div class="progress" style="width: 200px; height: 6px;">
                                                    <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center text-center"
                                                    style="font-size: 11px;">
                                                    <span class="">assessment taken
                                                    </span>
                                                </div>

                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <template>
                                        <inertia-link :href="'/student_lesson_note/subject_assessment'"
                                            style=" text-decoration: none;">
                                            <div class=" card mb-1" style="color: black; max-height: 200px;">
                                                <div class="p-2">
                                                    <div class=" pb-2"
                                                        style="font-weight: 700; font-size: 13px; color: black;">

                                                    </div>
                                                    <template>
                                                        <div class="" style="font-size: 12px;">
                                                            Total Topics:
                                                        </div>
                                                        <!-- {{ (currentQuestionIndex / quizProp.questions.length * 100).toFixed(2) }}% -->
                                                        <span class="progress-label" style="font-size: 10px;">



                                                        </span>
                                                        <div class="progress" style="width: 200px; height: 6px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                aria-valuenow="30" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center text-center"
                                                            style="font-size: 11px;">
                                                            <span class=""> note taken</span>
                                                        </div>
                                                    </template>
                                                    <!-- <template v-else>
                                                            <div class="alert alert-info text-center">
                                                                <h6>No Content Available for This Subject</h6>
                                                            </div>
                                                        </template> -->

                                                </div>
                                                <div class="p-2" style="background-color: #EAF3D8;">
                                                    <div class=" pt-2" style="font-weight: 700; color: black;">
                                                        Total Assessment:
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">
                                                        %

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <!-- <div class="progress" style=" height: 10px">
                                                            <div class="progress-bar" role="progressbar" style="width: 60%"
                                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                                                <span class="progress-label">{{ 60 }}%</span>
                                                            </div>
                                                        </div> -->
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class="">assessment taken
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                        </inertia-link>
                                    </template>
                                    <template>
                                        <div class=" card mb-1" style="color: black;">
                                            <div class="p-2" style="height: 185px;">
                                                <div class=" pb-2"
                                                    style="font-weight: 700; font-size: 13px; color: black; text-transform: uppercase;">

                                                </div>
                                                <template>
                                                    <div class="" style="font-size: 12px;">
                                                        Total Topics:
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class=""> note taken</span>
                                                    </div>
                                                </template>
                                                <template>
                                                    <div class="alert alert-info text-center py-5"
                                                        style="height: 120px;">
                                                        <h6>No Content Available for This Subject</h6>
                                                    </div>
                                                </template>


                                            </div>
                                            <div class="p-2" style="background-color: #EAF3D8;">
                                                <div class=" pt-2" style="font-weight: 700; color: black;">
                                                    Total Assessment:
                                                </div>
                                                <span class="progress-label" style="font-size: 10px; ">


                                                </span>
                                                <div class="progress" style="width: 200px; height: 6px;">
                                                    <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center text-center"
                                                    style="font-size: 11px;">
                                                    <span class="">assessment taken
                                                    </span>
                                                </div>

                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <template>
                                        <inertia-link :href="'/student_lesson_note/subject_assessment'"
                                            style=" text-decoration: none;">
                                            <div class=" card mb-1" style="color: black; max-height: 200px;">
                                                <div class="p-2">
                                                    <div class=" pb-2"
                                                        style="font-weight: 700; font-size: 13px; color: black;">

                                                    </div>
                                                    <template>
                                                        <div class="" style="font-size: 12px;">
                                                            Total Topics:
                                                        </div>
                                                        <!-- {{ (currentQuestionIndex / quizProp.questions.length * 100).toFixed(2) }}% -->
                                                        <span class="progress-label" style="font-size: 10px;">



                                                        </span>
                                                        <div class="progress" style="width: 200px; height: 6px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                aria-valuenow="30" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center text-center"
                                                            style="font-size: 11px;">
                                                            <span class=""> note taken</span>
                                                        </div>
                                                    </template>
                                                    <!-- <template v-else>
                                                            <div class="alert alert-info text-center">
                                                                <h6>No Content Available for This Subject</h6>
                                                            </div>
                                                        </template> -->

                                                </div>
                                                <div class="p-2" style="background-color: #EAF3D8;">
                                                    <div class=" pt-2" style="font-weight: 700; color: black;">
                                                        Total Assessment:
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">
                                                        %

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <!-- <div class="progress" style=" height: 10px">
                                                            <div class="progress-bar" role="progressbar" style="width: 60%"
                                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                                                <span class="progress-label">{{ 60 }}%</span>
                                                            </div>
                                                        </div> -->
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class="">assessment taken
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                        </inertia-link>
                                    </template>
                                    <template>
                                        <div class=" card mb-1" style="color: black;">
                                            <div class="p-2" style="height: 185px;">
                                                <div class=" pb-2"
                                                    style="font-weight: 700; font-size: 13px; color: black; text-transform: uppercase;">

                                                </div>
                                                <template>
                                                    <div class="" style="font-size: 12px;">
                                                        Total Topics:
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class=""> note taken</span>
                                                    </div>
                                                </template>
                                                <template>
                                                    <div class="alert alert-info text-center py-5"
                                                        style="height: 120px;">
                                                        <h6>No Content Available for This Subject</h6>
                                                    </div>
                                                </template>


                                            </div>
                                            <div class="p-2" style="background-color: #EAF3D8;">
                                                <div class=" pt-2" style="font-weight: 700; color: black;">
                                                    Total Assessment:
                                                </div>
                                                <span class="progress-label" style="font-size: 10px; ">


                                                </span>
                                                <div class="progress" style="width: 200px; height: 6px;">
                                                    <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-center text-center"
                                                    style="font-size: 11px;">
                                                    <span class="">assessment taken
                                                    </span>
                                                </div>

                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <div v-else class="row">
                                <div class="col-md-12 alert alert-info text-center">
                                    <i class="fa fa-info-circle"></i>
                                    <b>No Record Found</b>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-md-3 large-dropdown-content">
                    <div style="background-color: #0B6914;" class="p-2 text-center">
                        <h1 style="font-size:15px; font-weight: 700; color: white;">Take Weekly Assessment</h1>
                    </div>
                    <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                        <p style="font-size:12px;">
                            <span style="color: black; font-weight: 700;">Note:</span> You
                            must finish the previous assessment before you can
                            assess the next.
                        </p>
                    </div>

                    <div class="card p-2 scroll-area-lg">

                        <div class="">
                            <!-- @click="selectWeek(week.id)" -->
                            <inertia-link>

                                <div style="background-color: #9EE83E;" class="mb-1 mx-2 text-center">
                                    <span class="btn" style="font-weight: 700; font-size: 13px;">
                                        Week 1 Assessment
                                        <span>
                                            <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                                        </span>
                                    </span>

                                </div>
                                <div style=" background-color: #D6DBD4" class="mb-1 mx-2 text-center">
                                    <span class="btn" style="font-weight: 700; font-size: 13px;">
                                        Week 2 Assessment
                                        <span>
                                            <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                                        </span>
                                    </span>

                                </div>
                                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 text-center">
                                    <span class="btn" style="font-weight: 700; font-size: 13px;">
                                        Week 3 Assessment
                                        <span>
                                            <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                                        </span>
                                    </span>

                                </div>
                                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 text-center">
                                    <span class="btn" style="font-weight: 700; font-size: 13px;">
                                        Week 4 Assessment
                                        <span>
                                            <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                                        </span>
                                    </span>

                                </div>
                                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 text-center">
                                    <span class="btn" style="font-weight: 700; font-size: 13px;">
                                        Week 5 Assessment
                                        <span>
                                            <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                                        </span>
                                    </span>

                                </div>
                                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 text-center">
                                    <span class="btn" style="font-weight: 700; font-size: 13px;">
                                        Week 6 Assessment
                                        <span>
                                            <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                                        </span>
                                    </span>

                                </div>
                            </inertia-link>
                        </div>
                    </div>

                </div>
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
// import OutwardTransfer from "./Partials/OutwardTransfer";
// import InwardTransfer from "./Partials/InwardTransfer";


export default {
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
        Main,
        PageTitle,
        // OutwardTransfer,
        // InwardTransfer,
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
            heading: "LESSON NOTE",
            subheading: "E-Learning",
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
            lessonNote: 1,

        };
    },

    methods: {


        getSubject() {
            this.loading = true;
            // this.selectedWeekId = weekId;
            this.lessonNotes = [];
            axios.get(`/digital_class/student_lesson_note/lesson_note/`)
                .then(response => {
                    // const { scheme_of_work, quiz_counts } = response.data;

                    // Assign them to your component data
                    this.lessonNotes = response.data;
                })
                .catch(error => {
                    console.error('Error fetching subjects and topics: ' + error);
                    this.loading = true;
                })
                .finally(() => (this.loading = false));
        },


    },
    mounted() {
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
