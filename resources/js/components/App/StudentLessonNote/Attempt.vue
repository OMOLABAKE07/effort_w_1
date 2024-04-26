<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link href="">Dashboard</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link href="">Quiz</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Take Quiz </li>
            </ol>
        </nav>
        <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i> Instructions &nbsp; <b-badge
                    href="#" variant="info" id="liveClass" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'liveClass'" :placement="'right'" title="Live Class" triggers="hover focus"
                    :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
                </b-popover>
            </div>
            <div class="card-body">
                <div class="row justify-content-center mb-4 mt-4">
                    <div class="col-md-4">
                        <img :src="'/images/quiz.jpg'" style="width:350px; border-radius:10%">
                    </div>
                    <div class="col-md-6">
                        <div class="block block-rounded block-fx-shadow">
                            <div class="block-content">
                                <p style="line-height: 1.6;"> Read the instructions carefully before you proceed 👇:</p>
                                <ul style="line-height: 1.6;">
                                    <li>The quizzes consists of questions carefully designed to help you self-assess
                                        your comprehension of the information presented on the topics covered in the
                                        class.</li>
                                    <li>Each question in the quiz is of multiple-choice. Read each question carefully,
                                        and it automatically goes to the next question.</li>
                                    <li>The total score for the quiz is based on your responses to all questions. If you
                                        respond incorrectly to a question or retake a question again and get the correct
                                        response, your quiz score will reflect it appropriately.</li>
                                    <!-- <li>Once you are done answering all questions, click on the "End Quiz" button on the top right of the page</li> -->
                                </ul>
                                <!-- <b style="line-height: 1.6;">Remember, The Quiz is time based</b> -->
                                <br><br>
                                <inertia-link class="btn btn-secondary"
                                    :href="'/digital_class/student_lesson_note/random_assessment/' + week_id">Continue
                                    <span class="pe-7s-right-arrow"></span> </inertia-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";

import PageTitle from "@/AppLayouts/Components/PageTitle";

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import Vue from "vue";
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
export default {
    props: {
        week_id: Object | String,
    },
    components: {
        VueElementLoading,
        PageTitle,
        VuePerfectScrollbar,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
    },
    layout: (h, page) => h(Main, [page]),
    metaInfo() {
        return {
            title: "EDUTAMS - Take Quiz"
        };
    },
    data() {
        return {
            heading: "Take Quiz",
            subheading: "",
            icon: "pe-7s-note2 icon-gradient bg-happy-fisher",
            loading: false,
            tenant: {},
            loading: false,
            agent: {},
            colorScheme: "",
            //    week_id: this.$page.props.week_id

        }
    },
    methods: {
        startQuiz() {
            this.$inertia.visit(this.$route("/digital_class/student_lesson_note/random-assessment"))

        },
        // getTenant() {
        //      this.loading = true
        //      axios.get(this.route("app.tenant.details")).then((res) => {
        //          this.tenant = res.data.tenant;
        //          this.agent = res.data.agent[0];
        //          this.colorScheme = JSON.parse(res.data.colorScheme);
        //          this.loading = false
        //      });
        //  },
    },
    created() {

    },
    mounted: function () {
        //  this.getTenant();
    },

}
</script>