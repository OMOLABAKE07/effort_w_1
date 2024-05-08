<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-3 py-lg-2 px-lg-2 d-lg-flex">
                        <Analytics />
                    </div>
                    <div class="">
                        <div style="position: relative;" class="">

                            <div class="pl-2"
                                style="background-color: #0B6914; display: flex; justify-content: space-between; align-items: center;">
                                <span class="mobile-toggle-button "
                                    style="font-size: 20px; font-weight: 700; cursor: pointer; color: white;"
                                    @click="toggleContent">

                                    <span class="btn btn-success" style="font-size: 13px; font-weight: 800;">
                                        <i class="fa fa-bars" style="font-size: 18px"></i> Lesson Outline
                                    </span>
                                </span>
                                <button class="btn btn-actions-pane-right" style="font-size: 15px; color: white;">
                                    <inertia-link :href="`/student_lesson_note/student_assessment/`">
                                        <span class="btn btn-primary mr-2" style="font-weight: 800;">Take
                                            Assessment</span>
                                    </inertia-link>
                                    <!-- <i class="fa fa-question-circle"></i> Ask Question -->
                                </button>
                            </div>
                            <div class="col-md-5 mobile-overlay p-0 m-0 mobile-dropdown-content">
                                <div style="background-color: #f5e4c1" class="p-2 text-center">
                                    <h1 style="font-size: 20px; color: #000000; font-weight: 700">
                                        Lessons Outline
                                    </h1>
                                </div>
                                <div class="card">
                                    <div class="p-3 mt-2">
                                        <div class="mb-4">
                                            <span class="week-heading" style="font-size: 11px;">
                                                <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                                <span style="font-weight: 400;">Outline</span>
                                                <div class="float-right mr-2">

                                                    <span class="fa fa-angle-down ml-auto float-right mr-2 mt-1" style="
                                                            font-weight: 800 !important;
                                                            font-size: 17px;
                                                            "></span>
                                                    <!-- <span v-else class="fa fa-angle-up ml-auto float-right mr-2 mt-1"
                                                        style="
                                                            font-weight: 800 !important;
                                                            font-size: 13px;
                                                            ">
                                                    </span> -->
                                                </div>
                                            </span>
                                            <transition name="slide-fade">
                                                <div class="lesson-notes pl-5">
                                                    <div>
                                                        <div class="topic-heading text-sm ml-2">
                                                            <span class="week-heading" style="font-size: 12;">
                                                                Topic:</span>
                                                            <span class="week-heading text-uppercase"
                                                                style="font-size: 11;">

                                                            </span>
                                                            <ul>
                                                                <li class="mb-2 px-2" style="border: 1px solid black; cursor: pointer;
                                                                    padding-top: 10px !important; ">
                                                                    <span class="mb-2" style="
                                                                        font-size: 11px;
                                                                        font-weight: 900;
                                                                        color: #000000;">
                                                                        Lesson :
                                                                    </span>
                                                                    <div class="d-flex">
                                                                        <div class="w-70">
                                                                            <p class="lesson">
                                                                            </p>
                                                                        </div>

                                                                        <div style="margin-top: -10px;">
                                                                            <div class="d-flex">
                                                                                <button
                                                                                    class="btn btn-alternate text-white p-0 mr-1"
                                                                                    @click="showLessonModal()"
                                                                                    style="font-size: 10px; color: black;">
                                                                                    <!-- <img src="/images/quiz_icon.png" style="width: 13px;" alt=""> -->
                                                                                    <span>View Note
                                                                                        <!-- <span
                                                                                    class="badge badge-focus badge-dot badge-dot-lg">
                                                                                </span> -->
                                                                                    </span>
                                                                                </button>

                                                                                <template>

                                                                                    <inertia-link
                                                                                        :href="`/student_lesson_note/student_assessment/`"
                                                                                        style="text-decoration: none;">
                                                                                        <button
                                                                                            class="btn btn-primary form-control p-0"
                                                                                            style="font-size: 10px; color: black;">

                                                                                            <span>Take Quiz
                                                                                                <!-- <span
                                                                                            class="badge badge-focus badge-dot badge-dot-lg">
                                                                                        </span> -->
                                                                                            </span>
                                                                                        </button>
                                                                                    </inertia-link>
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                        <!-- <div style="margin-top: -10px;" v-else>
                                                                            <div class="d-flex">
                                                                                <button v-if="sub.lesson_id != null"
                                                                                    class="btn  btn-alternate text-white p-0 mr-1"
                                                                                    @click="showLessonModal(sub.scheme_of_work_id, topicIndex, subIndex)"
                                                                                    style="font-size: 10px; color: black;">
                                                                                    <span>View Note</span>
                                                                                </button>

                                                                                <template
                                                                                    v-if="sub.qz_scheme_of_work_id != null">

                                                                                    <inertia-link
                                                                                        :href="`/digital_class/student_lesson_note/student_assessment/` + sub.scheme_of_work_id">
                                                                                        <button
                                                                                            class="btn btn-primary form-control p-0"
                                                                                            @click="$event.stopPropagation()"
                                                                                            style="font-size: 10px; color: black;">

                                                                                            <span>Take Quiz</span>
                                                                                        </button>
                                                                                    </inertia-link>
                                                                                </template>
                                                                            </div>
                                                                        </div> -->
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </transition>

                                        </div>

                                        <div class="mb-4">
                                            <span class="week-heading" style="font-size: 11px;">
                                                <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                                <span style="font-weight: 400;">Outline</span>
                                                <div class="float-right mr-2">

                                                    <span class="fa fa-angle-down ml-auto float-right mr-2 mt-1" style="
                                                            font-weight: 800 !important;
                                                            font-size: 17px;
                                                            "></span>
                                                    <!-- <span v-else class="fa fa-angle-up ml-auto float-right mr-2 mt-1"
                                                        style="
                                                            font-weight: 800 !important;
                                                            font-size: 13px;
                                                            ">
                                                    </span> -->
                                                </div>
                                            </span>
                                            <transition name="slide-fade">
                                                <div class="lesson-notes pl-5">
                                                    <div>
                                                        <div class="topic-heading text-sm ml-2">
                                                            <span class="week-heading" style="font-size: 12;">
                                                                Topic:</span>
                                                            <span class="week-heading text-uppercase"
                                                                style="font-size: 11;">

                                                            </span>
                                                            <ul>
                                                                <li class="mb-2 px-2" style="border: 1px solid black; cursor: pointer;
                                                                    padding-top: 10px !important; ">
                                                                    <span class="mb-2" style="
                                                                        font-size: 11px;
                                                                        font-weight: 900;
                                                                        color: #000000;">
                                                                        Lesson :
                                                                    </span>
                                                                    <div class="d-flex">
                                                                        <div class="w-70">
                                                                            <p class="lesson">
                                                                            </p>
                                                                        </div>

                                                                        <div style="margin-top: -10px;">
                                                                            <div class="d-flex">
                                                                                <button
                                                                                    class="btn btn-alternate text-white p-0 mr-1"
                                                                                    @click="showLessonModal()" style=" font-size: 10px; color:
                                                                                    black;">
                                                                                    <!-- <img src="/images/quiz_icon.png" style="width: 13px;" alt=""> -->
                                                                                    <span>View Note
                                                                                        <!-- <span
                                                                                    class="badge badge-focus badge-dot badge-dot-lg">
                                                                                </span> -->
                                                                                    </span>
                                                                                </button>

                                                                                <template>

                                                                                    <inertia-link
                                                                                        :href="`/student_lesson_note/student_assessment/`"
                                                                                        style="text-decoration: none;">
                                                                                        <button
                                                                                            class="btn btn-primary form-control p-0"
                                                                                            style="font-size: 10px; color: black;">

                                                                                            <span>Take Quiz

                                                                                            </span>
                                                                                        </button>
                                                                                    </inertia-link>
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                        <!-- <div style="margin-top: -10px;" v-else>
                                                                            <div class="d-flex">
                                                                                <button v-if="sub.lesson_id != null"
                                                                                    class="btn  btn-alternate text-white p-0 mr-1"
                                                                                    @click="showLessonModal(sub.scheme_of_work_id, topicIndex, subIndex)"
                                                                                    style="font-size: 10px; color: black;">
                                                                                    <span>View Note</span>
                                                                                </button>

                                                                                <template
                                                                                    v-if="sub.qz_scheme_of_work_id != null">

                                                                                    <inertia-link
                                                                                        :href="`/digital_class/student_lesson_note/student_assessment/` + sub.scheme_of_work_id">
                                                                                        <button
                                                                                            class="btn btn-primary form-control p-0"
                                                                                            @click="$event.stopPropagation()"
                                                                                            style="font-size: 10px; color: black;">

                                                                                            <span>Take Quiz</span>
                                                                                        </button>
                                                                                    </inertia-link>
                                                                                </template>
                                                                            </div>
                                                                        </div> -->
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </transition>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 main-topic" style="border: 4px solid #CAE0B7; border-top: none;">
                            <!-- <div class="input-group mb-1" style=" background-color: #CAE0B7;">
                                <div class="input-group-prepend mr-1" style="border-right: 4px solid white;">
                                    <span class="btn px-5"
                                        style=" background-color: #f19638; font-size: 15px; font-weight: 600; color: white;">
                                        Main Topic
                                    </span>
                                </div>
                                <button class="btn text-center"
                                    style="font-size: 15px; background-color: #CAE0B7; font-weight: 600; color: black; padding-left: 150px !important;">
                                    {{ capitalizeFirstLetter(lessonNote[0].topic) }}
                                </button>
                            </div>

                            <div class="input-group" style=" background-color: #CAE0B7;">
                                <div class="input-group-prepend mr-1" style="border-right: 4px solid white;">
                                    <span class="btn px-5"
                                        style=" background-color: #f19638; font-size: 15px; font-weight: 600; color: white;">
                                        Sub -Topic
                                    </span>
                                </div>
                                <button class="btn text-center"
                                    style="font-size: 15px; background-color: #CAE0B7; font-weight: 600; color: black; padding-left: 150px !important;">
                                    {{ capitalizeFirstLetter(lessonNote[0].subtopic) }}
                                </button>
                            </div> -->
                            <!-- <div class="" style=" background-color: #9fcd63;">
                                <div class="text-center p-2"
                                    style="display: flex; justify-content: center; align-items: center;">
                                    <h6 style="font-weight: 700;">
                                        Lesson
                                    </h6>
                                </div>
                            </div> -->
                            <div ref="lessonContent">
                                <VueDocPreview type="office" />

                            </div>
                            <div class="d-flex justify-content-end">
                                <button class="btn" style="font-size: 15px; color: white;">
                                    <inertia-link :href="`/student_lesson_note/student_assessment/`">
                                        <span class="btn btn-primary mr-2" style="font-weight: 800;">Take
                                            Assessment</span>
                                    </inertia-link>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="p-3 text-center">
                            <div class="btn btn-success py-2 px-5" style="font-size: 15px; font-weight: 700;">
                                <!-- <inertia-link href="/digital_class/student_lesson_note/subject_assessment"
                                    class="text-white" style="font-size: 15px; font-weight: 700; text-decoration: none"> -->
                                Go to Next Lesson <i class="fa fa-arrow-right mr-2"></i>
                                <!-- </inertia-link> -->
                            </div>
                        </div>
                    </div>

                    <div class="" style="background-color: white;">
                        <div class="card mb-3" v-if="this.user_type === 1">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">School LGA</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="filters.lga">
                                                <option value="">--Choose LGA--</option>
                                                <option>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <span>
                                            <i class=" fa-pulse fa-1x"></i>
                                        </span>
                                        <span>
                                            <v-select label="school_name" v-model="filters.school_id" :options="schools"
                                                @input="showSchoolInfo(filters);"></v-select>
                                        </span>
                                    </div>
                                    <div class="col-md-4 mb-2 d-flex align-items-center">
                                        <button class="btn btn-sm btn-alternate btn-block">
                                            FETCH
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <Forum></Forum>
                    </div>

                </div>
            </div>

            <div class="">
                <b-modal class="custom-modal" v-model="showModal" hide-footer :no-close-on-backdrop="true" hide-header
                    :hide-header-close="true">
                    <div class="popup">
                        <div class="alert show " role="alert" id="alert">
                            <div class=" mt-4">
                                <i class="fa fa-times-circle-o" aria-hidden="true" @click="dismiss"></i>
                                <div class="px-md-5 pt-md-3">
                                    <h3 class="text-center" style="font-size: 25px; font-weight: 800;">Learning Outcome:
                                    </h3>
                                    <div class="d-flex" style="position: relative;">
                                        <div>
                                            <img src="/images/emoji_Hi.png" class="image-fluid" alt="">
                                        </div>
                                        <h3
                                            style="font-size: 20px; top: 38px; left: 94px; font-weight: 700; position: absolute;">
                                            ...</h3>
                                    </div>
                                    <div style="margin-left: 50px;">
                                        <p class="mt-3" style="font-size: 15px; font-weight: 700px;">By the end of this
                                            lesson, You should be able to:</p>
                                        <ul>
                                            <li> </li>
                                        </ul>
                                        <p>Let's get started</p>
                                    </div>
                                    <div class="text-center">
                                        <inertia-link :href="'/student_lesson_note/lesson_content/' + schemeOfWorkId"
                                            class="btn btn-success text-white">Let's Get Started
                                            Now</inertia-link>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </b-modal>

                <!-- // This Modal shows when the students has finished reading the by scrolling down -->
                <b-modal class="custom-modal" v-model="showModal2" hide-footer :no-close-on-backdrop="true" hide-header
                    :hide-header-close="true">
                    <div class="popup">
                        <div class="card alert show  p-md-4" style="border-top: 1px solid #7db117 !important">
                            <i class="fa fa-times-circle-o" aria-hidden="true"></i>
                            <div class="card-body text-center">
                                <div>
                                    <img class="img-fluid" src="/images/well_done.png" alt="" />
                                </div>
                                <div class="p-md-4 p-sm-1">
                                    <div>
                                        <h2 style="
                                        font-weight: 700;
                                        color: #000000;
                                        font-size: 20px;
                                      ">
                                            Don’t Give Up !!!
                                        </h2>
                                    </div>
                                    <div style="text-align: center; border: 1px dashed #dbdbdb" class="mt-3 mb-3 p-2">
                                        <div>
                                            <h5 class="mb-md-3 text-sm c" style="
                                          font-weight: 500;
                                          color: #353333;
                                          font-size: 15px;
                                        ">
                                                Take the few Assessment Questions to allow ,
                                                get familiar with Concept Learnt in the Lesson.
                                            </h5>
                                            <p class="text-sm c" style="
                                          font-weight: 500;
                                          color: #353333;
                                          line-height: 10px;
                                          font-size: 12px;
                                          font-style: italic;
                                        ">
                                                Keep Pushing forward and success will be
                                                within reach.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex" style="margin-top: 20px !important">
                                    <div class="">
                                        <button class="p-2" style="
                                        background: #7db117 !important;
                                        color: #f8f8f8;
                                        border-radius: 4px;
                                      ">
                                            Take Assessment
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </b-modal>

                <!-- Modal to show Students Lesson analytics question -->
                <b-modal id="analytics-question" class="custom-modal" v-model="showModal3" hide-footer
                    :no-close-on-backdrop="true" hide-header :hide-header-close="true">
                    <div class="popup">
                        <div class="card alert show  pt-md-4 px-md-5" style="border-top: 1px solid #7db117 !important">
                            <div>
                                <div class="text-center mb-2">
                                    <h4 class="mb-3" style="font-weight: 800;">
                                        Just a Moment
                                    </h4>
                                    <p style="font-style: italic;">Which of these applies to you?</p>
                                </div>
                                <div class="my-4">
                                    <div class="custom-control custom-radio mb-3">
                                        <input class="custom-control-input" value="Yes" v-model="readingMode"
                                            name="flexRadioDefault" id="flexRadioDefault2" type="radio">
                                        <label class="custom-control-label" for="flexRadioDefault2">
                                            <i class="ml-md-2"><b>I am reading ahead of the class</b></i>
                                        </label>
                                    </div>

                                    <div class="custom-control custom-radio">
                                        <input class="custom-control-input" value="No" v-model="readingMode"
                                            name="flexRadioDefault" id="flexRadioDefault1" type="radio">
                                        <label class="custom-control-label" for="flexRadioDefault1">
                                            <i class="ml-md-2"><b>I am reading after the class</b></i>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center d-flex justify-content-between">
                                <button type="submit" class="btn col-md-4 rounded btn-sm btn-primary mt-3">
                                    Save and Proceed
                                </button>

                                <button type="submit" class="btn col-md-3 rounded btn-sm btn-primary mt-3"
                                    @click="closeMe('analytics-question')">
                                    cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </b-modal>

            </div>

        </div>



    </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import VueDocPreview from 'vue-doc-preview'
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Forum from "./StudentForum/Index.vue";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
import Analytics from "./Analytics.vue";

import Trend from "vuetrend";
import Tabs from 'vue-tabs-with-active-line';
import vSelect from 'vue-select'
import Vue from "vue";
Vue.use(rate);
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

const TABS = [{
    title: 'Note.',
    value: 'tab1',
    disabled: false,
}, {
    title: 'Video.',
    value: 'tab2',
    disabled: false,
}]
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    props: {
        // content: Array,
        // lessonNote: Array,
        // user_id: String,
        // userName: String,
        // lesson: Object,
        // analytics: Array

        user_id:String,
        scheme_of_work_id: String
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        VueCircle,
        VueDocPreview,
        Analytics,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        Tabs,
        Forum,
        'v-select': vSelect,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "View Lesson Note content",
            // this.lesson.staff_subject.scheme_of_work.subject.subject_name,
            subheading: "",
            // heading: this.lesson.staff_subject.scheme_of_work.subject.subject_name,
            // subheading:
            //   this.lesson.staff_subject.scheme_of_work.topic,
            icon: "vsm-icon pe-7s-display1",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            loading: false,
            filters: {
                lga: '',
                school_category: 'public',
                school_type: '',
                school_id: '',
            },
            schools: [],
            lgas: {},
            sch_n: '',
            form: {
                // school_id: this.$page.props.auth.school.id,
            },
            stat: {
                avgRating: 3,
                generalAvgRating: 5
            },
            readingMode: null,
            schoolLoading: false,
            showModal3: false,
            my_modal3: null,
            showModal: false,
            showModal2: false,
            selectedClass: '',
            selectedSubject: '',
            selectedSesTerm: '',
            tabs: TABS,
            currentTab: 'tab1',
            activeIndex: null,
            selectedLearningObjective: null,
            activeLessonIndex: null,
            // scheme_of_work_id: this.$page.props.schemeOfWorkId,
            lessonIndex: '',
            subjectLesson: [],
            // subId: this.$page.props.subject_id,
            schemeOfWorkId: '',
            subIndexs: '',
            user_type: 2,
            showModalDisplay: false,
            // currentLessonIndex: 0,
        }
    },
    metaInfo() {
        return {
            title: "Digital Class - Lesson Notes"
        };
    },
    methods: {

        dismiss() {
            this.showPopup = false;
            this.showModal = false
        },

        closeMe(param) {
            this.$bvModal.hide(param);
        },

        showLessonModal(schemeOfWorkId, topicIndex, subIndex) {
            // Store the learning_objective of the selected subtopic

            // this.selectedLearningObjective = this.uniqueWeeks[this.activeIndex].subtopics[topicIndex].subtopics[subIndex].learning_objective;
            // this.subIndexs = subIndex + 1;
            // Set the scheme_of_work_id to be used in the link

            // this.schemeOfWorkId = schemeOfWorkId;


            // Show the modal
            this.showModal = true;
            this.activeLessonIndex = subIndex;
        },

        toggleContent() {
            const content = document.querySelector(".mobile-dropdown-content");
            const overlay = document.querySelector(".mobile-overlay");

            if (content.style.display === "none" || content.style.display === "") {
                content.style.display = "block";
                overlay.classList.add("active-overlay");
            } else {
                content.style.display = "none";
                overlay.classList.remove("active-overlay");
            }
        },
    },
    created() {

    },
    computed: {

        // uniqueWeeks() {
        //     const uniqueWeeks = [];
        //     this.subjectLesson.forEach(sub => {
        //         const existingWeek = uniqueWeeks.find(week => week.week_name === sub.week_name);
        //         if (existingWeek) {
        //             existingWeek.subtopics.push({
        //                 ...sub,
        //                 learning_objective: sub.learning_objective,

        //             });
        //         } else {
        //             uniqueWeeks.push({
        //                 week_name: sub.week_name,
        //                 subtopics: [{
        //                     ...sub,
        //                     learning_objective: sub.learning_objective,

        //                 }],
        //                 topic: sub.topic
        //             });
        //         }
        //     });
        //     return uniqueWeeks;
        // }
        uniqueWeeks() {
            // Modify your uniqueWeeks computation to group by week and then by topic
            const uniqueWeeks = [];
            this.subjectLesson.forEach(sub => {
                const existingWeek = uniqueWeeks.find(week => week.week_name === sub.week_name);
                if (existingWeek) {
                    const existingTopic = existingWeek.subtopics.find(topic => topic.topic === sub.topic);
                    if (existingTopic) {
                        existingTopic.subtopics.push({
                            ...sub,
                            learning_objective: sub.learning_objective,
                        });
                    } else {
                        existingWeek.subtopics.push({
                            topic: sub.topic,
                            subtopics: [{
                                ...sub,
                                learning_objective: sub.learning_objective,
                            }],
                        });
                    }
                } else {
                    uniqueWeeks.push({
                        week_name: sub.week_name,
                        subtopics: [{
                            topic: sub.topic,
                            subtopics: [{
                                ...sub,
                                learning_objective: sub.learning_objective,
                            }],
                        }],
                    });
                }
            });
            return uniqueWeeks;
        },
    },
    mounted: function () {
        // const schemeOfWorkId = this.$page.props.lesson.scheme_of_work_id;

        // // Save scheme_of_work_id to local storage
        // localStorage.setItem('scheme_of_work_id', schemeOfWorkId);

        // this.fetchSubjectTopic()
        // this.fetchSubjectTopic();
        // this.fetchMoestLgas()
        // this.toggleLessonNotes(0)
        // this.recordVisit()


        this.showModal3 = true


        // // Add a scroll event listener
        // window.addEventListener('scroll', this.handleScroll);
    },
    beforeMount() {

    }

    // beforeDestroy() {
    //     // Remove the scroll event listener
    //     window.removeEventListener('scroll', this.handleScroll);
    // },



};
</script>
<style scoped>
.active-bg-color {
    background-color: honeydew !important
}

:deep label {
    font-size: 16px !important;

}

:deep .Rate .icon {
    margin: -5px !important;
    width: 20px !important;
    height: 23px !important;
}

@media (max-width: 768px) {

    :deep .Rate .icon {
        margin: -5px !important;
        width: 23px !important;
        height: 26px !important;
    }
}

:deep .ratingstyle .Rate__star {
    padding: -2px !important;
}

.lesson_note_subtopic:hover {
    background-color: lightblue;
    cursor: pointer;
}

.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: opacity 0s, transform 1s;
}

.slide-fade-enter,
.slide-fade-leave-to {
    opacity: 4s;
    transform: translateY(-20px);
}

.week-heading {
    font-size: 14px !important;
    font-weight: 900;
    cursor: pointer;

}

.lesson {
    font-size: 10px;
    color: #000000;
    font-weight: 500;
}

.mobile-overlay {
    position: absolute;
    display: none;
    z-index: 999 !important;
    background-color: rgba(0, 0, 0, 0.5) !important;
    ;
}

.active-overlay {
    display: block;
}

.active-week {
    background-color: #DEDDDB;
}

.active-lesson {
    background-color: #DEDDDB;
}

.progress-circle {
    position: relative;
    width: 50px;
    height: 50px;
    display: inline-block;
    transform: rotate(-90deg);
}

.progress-circle-bg {
    fill: none;
    stroke: #ccc;
    stroke-width: 5;
    /* Adjust thickness as needed */
    stroke-dasharray: 125.6;
    /* Adjust based on the new radius */
}

.progress-circle-fill {
    fill: none;
    stroke: #4CAF50;
    stroke-width: 5;
    stroke-dasharray: 125.6;
    transform-origin: center;
    transform: rotate(90deg);
    transition: stroke-dashoffset 0.5s;
}

.progress-label {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 10px;
}

@media (max-width: 768px) {

    .border-bottom-sm {
        border-bottom: 1px solid rgb(0, 0, 0, 0.2);
        margin: 0 14px 0 14px;
    }
}

:deep .modal-backdrop {
    background-color: rgba(0, 0, 0, 0.794) !important;
}

:deep .modal-content {
    /* border: 1px solid rgba(0, 0, 0, 0.2) !important; */
    /* border:  1rem solid #7DB117; */
    border-top: 0.5rem solid #7DB117;
    border-radius: 1.2rem !important;
    /* background-color: #e2f0d9 !important; */
    background-color: #FFFFFF !important;
}

:deep .modal-body {
    padding: 0 !important;
}

:deep .modal-dialog {
    margin-top: 9rem !important;
}

#alert {
    padding: 0 !important;
}

.popup .alert h3 {
    font-weight: 700;
    font-size: 18px;
    color: black;
}

.popup .alert p {
    font-weight: 500;
    font-size: 15px;
    color: black;
}

.popup .align-items-center {
    position: relative;
}

.popup .alert a {
    font-style: italic;
    font-size: 14px;
    color: #0963b1;
    font-weight: 700;
    text-decoration: none;
}

.popup .fa-times-circle-o {
    font-size: 2rem;
    cursor: pointer;
    color: #28a745;
    font-weight: 300;
    position: absolute;
    right: 17px;
    top: 10px;
}

.popup .alert i:hover {
    color: #28a745;
}
</style>