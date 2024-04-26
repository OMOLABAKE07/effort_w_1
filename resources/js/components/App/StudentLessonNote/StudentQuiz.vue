<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active" aria-current="page">E-Learning</li>
                </ol>
            </nav>

            <div class="main-card mb-3">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-3 py-lg-2 px-lg-2 d-lg-flex">
                            <Analytics></Analytics>
                        </div>

                        <!-- Button to Toggle -->
                        <div class="button-container ml-3">
                            <button @click="toggleContent" class="mobile-toggle-button btn-success btn-sm">
                                Take Assessment
                            </button>
                        </div>

                        <!-- Mobile View start-->
                        <div class="mobile-overlay p-0 m-0 mobile-dropdown-content">
                            <div style="background-color: #f5e4c1" class="p-3 text-center">
                                <h1 style="font-size: 20px; color: #000000; font-weight: 700">
                                    Lessons Outline
                                </h1>
                            </div>
                            <div class="card">
                                <div class="p-3 mt-2">
                                    <div class="mb-4">
                                        <div class="week-heading text-sm ml-2" @click="toggleLessonNotes()">
                                            <img src="/images/Vector_icon.png" class="w-5" alt="">
                                            <span style="
                                                font-weight: 800 !important;
                                                font-size: 10px;">
                                                Week 1: <span style="font-weight: 400;">Outline</span>
                                            </span>
                                            <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                                font-weight: 800 !important;
                                                font-size: 17px;
                                            ">
                                            </span>
                                            <!-- <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                            font-weight: 800 !important;
                                            font-size: 13px;
                                            ">
                                            </span> -->
                                            <!-- <div class="float-right mr-2">

                                                <span class="fa fa-angle-down ml-auto float-right mr-2 mt-2"
                                                    v-if="activeIndex !== index" style="
                                                        font-weight: 800 !important;
                                                        font-size: 17px;
                                                        "></span>
                                                <span v-else class="fa fa-angle-up ml-auto float-right mr-2 mt-2" style="
                                                    font-weight: 800 !important;
                                                    font-size: 13px;
                                                    "></span>
                                            </div> -->
                                        </div>
                                        <transition name="slide-fade">
                                            <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                                <div>
                                                    <div class="topic-heading text-sm ml-2">
                                                        <span class="week-heading">
                                                            Topic:
                                                        </span>
                                                        <div
                                                            style="border: 1px solid black; cursor: pointer; display: flex; 
                                                            justify-content: space-between; margin-bottom: 10px; padding: 0 10px;
                                                            padding-top: 10px !important; background-color: honeydew !important ">
                                                            <div style="flex: 1;">
                                                                <span class="mb-2"
                                                                    style="font-size: 13px; font-weight: 800; color: #000000;">
                                                                    Lesson :
                                                                </span>
                                                                <div>
                                                                    <p class="lesson"></p>
                                                                </div>
                                                            </div>

                                                            <div class="mt-2" style="flex-shrink: 0;">
                                                                <span class="btn btn-secondary mr-1"
                                                                    style="font-size: 11px; color: black; padding: 4px;">
                                                                    <span>View Note
                                                                    </span>
                                                                </span>
                                                                <span class="btn btn-primary" style="padding: 2px;">
                                                                    <inertia-link
                                                                        :href="'/digital_class/student_lesson_note/student_assessment/'"
                                                                        style="text-decoration: none;">
                                                                        <span class=""
                                                                            style="font-size: 11px; color: black;">
                                                                            Take Quiz
                                                                        </span>
                                                                    </inertia-link>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </transition>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Mobile view ends -->
                        <!-- <div v-if="quizProp != null"> -->
                        <div class=" py-0 px-2" style="background-color: #038700; display: flex;">
                            <!-- <div class="actions-pane-left"> -->
                            <center>
                                <!-- <vue-countdown-timer @start_callback="startCallBack('event started')"
                                    @end_callback="endCallBack('event ended')" :start-time="startTime"
                                    :end-time="endTime" :interval="1000" :start-label="''" :end-label="''"
                                    label-position="begin" :end-text="'Event ended!'" :day-txt="'days'"
                                    :hour-txt="'hours'" :minutes-txt="' :'" :seconds-txt="''">
                                    <template slot="countdown" slot-scope="scope">
                                        <button class="mb-2 mr-2 mt-2 btn btn-info btn-xl">Time
                                            <span class="badge badge-pill badge-light badge-xl"
                                                style="font-size:15px;"><strong>{{ scope.props.minutes }} :
                                                    {{ scope.props.seconds }}</strong> </span>
                                        </button>
                                    </template>
</vue-countdown-timer> -->
                            </center>
                            <!-- </div> -->
                            <div class="my-auto btn-actions-pane-right text-capitalize actions-icon-btn">
                                <button class="mr-2 btn btn-danger" @click="endExamButton()">Submit
                                    <span class="badge badge-focus badge-dot badge-dot-lg"></span>
                                </button>
                            </div>
                        </div>
                        <div class="card bg-gray">
                            <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                <button class="mb-3 mr-2 mt-3 btn btn-danger" @click="endExamButton()">Submit
                                    <span class="badge badge-focus badge-dot badge-dot-lg"></span>
                                </button>
                                </div> -->
                            <div class="card-body">
                                <p class="qr">Questions </p>
                                <!-- <div class="question">
                                    <div>
                                        <h3 class="q-title">
                                            <span class="qm">?</span>
                                        </h3>
                                    </div>
                                </div> -->

                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- <div>
                                            <multipleChoiceTiles @sendAnswer="saveAnswer($event)"
                                                @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                                                :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                                            <multipleChoiceList @sendAnswer="saveAnswer($event)"
                                                @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                                                :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                                            <multipleChoiceShapes @sendAnswer="saveAnswer($event)"
                                                @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                                                :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                                            <multipleChoiceTrueFalse @sendAnswer="saveAnswer($event)"
                                                @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                                                :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                                        </div> -->

                                        <multipleChoiceTiles question="{
                questionText: 'What is the capital of France?',
                options: ['Paris', 'London', 'Berlin', 'Rome'],
                correctAnswer: 'Paris'
            }" />

                                        <multipleChoiceList question="{
                questionText: 'Which of the following is the largest planet in our solar system?',
                options: ['Jupiter', 'Mars', 'Earth', 'Venus'],
                correctAnswer: 'Jupiter'
            }" />
                                        <div class="col-md-12 mt-4">
                                            <div class="progress" style=" height: 10px">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="30"
                                                    aria-valuemin="0" aria-valuemax="100">
                                                    <span class="progress-label text-alternate">%</span>
                                                </div>
                                            </div>
                                        </div>
                                        <center class="mt-4"> <jw-pagination class="mb-4"></jw-pagination> </center>
                                        <!-- <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="float-rigdht mr-auto">
                                                            <button @click="previous()" class="btn btn-alternate-sm text-dark"
                                                                style="background: #d4cece !important">
                                                                <i class="fa fa-arrow-left mr-1"></i> Previous
                                                            </button>
                                                        </div>
                                                        <div class="float-right ml-auto">
                                                            <button @click="next()"
                                                                class="btn btn-alternate-sm text-light float-right"
                                                                style="background: #000000 !important">
                                                                Next <i class="fa fa-arrow-right ml-1"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- </div> -->
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="p-3 text-center">
                                <div class="btn btn-success py-2 px-5" @click="proceedToNextLesson()"
                                    style="font-size: 15px; font-weight: 700;">
                                    <!-- <inertia-link href="/digital_class/student_lesson_note/subject_assessment"
                                        class="text-white" style="font-size: 15px; font-weight: 700; text-decoration: none"> -->
                                    Go to Next Lesson <i class="fa fa-arrow-right mr-2"></i>
                                    <!-- </inertia-link> -->
                                </div>
                            </div>
                        </div>

                        <div class="large-dropdown-content order-2 order-sm-1">
                            <div style="background-color: #f5e4c1" class="p-3 text-center">
                                <h1 style="font-size: 20px; color: #000000; font-weight: 700">
                                    Lessons Outline
                                </h1>
                            </div>
                            <div class="card scroll-area-lg">
                                <div class="p-3 mt-2">
                                    <div class="mb-4">
                                        <div class="week-heading text-sm ml-2" @click="toggleLessonNotes(index)">
                                            <img src="/images/Vector_icon.png" class="w-5" alt="">
                                            <span style="
                                                font-weight: 800 !important;
                                                font-size: 12px;">
                                                Week 1: <span style="font-weight: 400;">Outline</span>
                                            </span>
                                            <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                                font-weight: 800 !important;
                                                font-size: 17px;
                                            ">
                                            </span>
                                            <!-- <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                            font-weight: 800 !important;
                                            font-size: 13px;
                                            ">
                                            </span> -->
                                        </div>
                                        <transition name="slide-fade">
                                            <div class="lesson-notes pl-5" v-if="activeIndex === index" style="">
                                                <div>
                                                    <div class="topic-heading text-sm ml-2">
                                                        <span class="week-heading">
                                                            Topic:
                                                        </span>
                                                        <div class="lesson_note_subtopic" style="border: 1px solid black; cursor: pointer; display: flex; 
                                                            justify-content: space-between; margin-bottom: 10px; padding: 0 10px;
                                                            padding-top: 10px !important;">
                                                            <div style="flex: 1;">
                                                                <span class="mb-2"
                                                                    style="font-size: 13px; font-weight: 800; color: #000000;">
                                                                    Lesson :
                                                                </span>
                                                                <div>
                                                                    <p class="lesson"></p>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2" style="flex-shrink: 0;">
                                                                <span class="btn btn-alternate text-white mr-1"
                                                                    @click="showLessonModal()"
                                                                    style="font-size: 11px; color: black; padding: 4px;">
                                                                    <span>View Note </span>
                                                                </span>
                                                                <span class="btn btn-primary" style="padding: 2px;">
                                                                    <inertia-link
                                                                        :href="'/student_lesson_note/student_assessment/'"
                                                                        style="text-decoration: none;">
                                                                        <span
                                                                            style="font-size: 11px; color: black;">Take
                                                                            Quiz</span>
                                                                    </inertia-link>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </transition>
                                    </div>

                                    <div class="mb-4">
                                        <div class="week-heading text-sm ml-2" @click="toggleLessonNotes(index)">
                                            <img src="/images/Vector_icon.png" class="w-5" alt="">
                                            <span style="
                                                font-weight: 800 !important;
                                                font-size: 12px;">
                                                Week 2: <span style="font-weight: 400;">Outline</span>
                                            </span>
                                            <span class="fa fa-angle-down ml-3 mt-1" style="
                                                font-weight: 800 !important;
                                                font-size: 17px;
                                            ">
                                            </span>
                                            <!-- <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                            font-weight: 800 !important;
                                            font-size: 13px;
                                            ">
                                            </span> -->
                                        </div>
                                        <transition name="slide-fade">
                                            <div class="lesson-notes pl-5" style="">
                                                <div>
                                                    <div class="topic-heading text-sm ml-2">
                                                        <span class="week-heading">
                                                            Topic:
                                                        </span>
                                                        <div class="lesson_note_subtopic" style="border: 1px solid black; cursor: pointer; display: flex; 
                                                            justify-content: space-between; margin-bottom: 10px; padding: 0 10px;
                                                            padding-top: 10px !important;">
                                                            <div style="flex: 1;">
                                                                <span class="mb-2"
                                                                    style="font-size: 13px; font-weight: 800; color: #000000;">
                                                                    Lesson :
                                                                </span>
                                                                <div>
                                                                    <p class="lesson"></p>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2" style="flex-shrink: 0;">
                                                                <span class="btn btn-alternate text-white mr-1"
                                                                    @click="showLessonModal()"
                                                                    style="font-size: 11px; color: black; padding: 4px;">
                                                                    <span>View Note </span>
                                                                </span>
                                                                <span class="btn btn-primary" style="padding: 2px;">
                                                                    <inertia-link
                                                                        :href="'/student_lesson_note/student_assessment/'"
                                                                        style="text-decoration: none;">
                                                                        <span
                                                                            style="font-size: 11px; color: black;">Take
                                                                            Quiz</span>
                                                                    </inertia-link>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </transition>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <div class="">
                    <b-modal class="custom-modal" v-model="showModal" hide-footer :no-close-on-backdrop="true"
                        hide-header :hide-header-close="true">
                        <div class="popup">
                            <div class="alert show " role="alert" id="alert">
                                <div class=" mt-4">
                                    <i class="fa fa-times-circle-o" aria-hidden="true" @click="dismiss"></i>
                                    <div class="px-md-5 pt-md-3">
                                        <h3 class="text-center" style="font-size: 25px; font-weight: 800;">Learning
                                            Outcome:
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
                                            <p class="mt-3" style="font-size: 15px; font-weight: 700px;">By the end of
                                                this
                                                lesson, You should be able to:</p>
                                            <ul>
                                                <li> {{ selectedLearningObjective }}</li>
                                            </ul>
                                            <p>Let's get started</p>
                                        </div>
                                        <div class="text-center">
                                            <inertia-link :href="'/student_lesson_note/lesson_note_content/'"
                                                @click="handleInertiaLink" class="btn btn-success text-white">Let's Get
                                                Started
                                                Now</inertia-link>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </b-modal>
                </div>



            </div>
        </div>
    </transition>
</template>



<script>
// import Main from "@/Layout/Wrappers/baseLayout";
// import PageTitle from "@/Layout/Components/PageTitle";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueCircle from "vue2-circle-progress";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import moment from 'moment';
import Analytics from "./Analytics.vue";

import Trend from "vuetrend";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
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

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
import multipleChoiceTiles from "../Quiz/Attempt/MultipleChoiceTiles.vue";
import multipleChoiceList from "../Quiz/Attempt/MultipleChoiceList.vue";
import multipleChoiceShapes from "../Quiz/Attempt/MultipleChoiceShapes.vue";
import multipleChoiceTrueFalse from "../Quiz/Attempt/MultipleChoiceTrueFalse.vue";
import JwPagination from 'jw-vue-pagination';
Vue.component('jw-pagination', JwPagination);

export default {
    props: {
        quizProp: Object,
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        VueCircle,
        Analytics,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        multipleChoiceList,
        multipleChoiceShapes,
        multipleChoiceTrueFalse,
        multipleChoiceTiles
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Lesson Note",
            subheading: "E-Learning",
            icon: "vsm-icon pe-7s-display1",
            loading: false,
            showModal: false,
            startTime: moment(),
            computeStartTime: moment(),
            // endTime: moment().add(this.quizProp.duration, 'm'),
            questionItems: [],
            quiz: this.quizProp,
            // questionData: this.quizProp.questions,
            randomNum: Math.random(),
            initialPage: 1,


            activeIndex: null,
            activeLessonIndex: null,
            activeIndex: null,
            selectedLearningObjective: null,
            subIndexs: null,
            subjectLesson: [],
            // subId: this.$page.props.sub_id,
            // userName: this.$page.props.auth.user.lname,
            schemeOfWorkId: '',
            currentQuestionIndex: 1,


        };
    },
    metaInfo() {
        return {
            title: "Lesson Notes",
        };
    },
    methods: {
        proceedToNextLesson() {
            // Find the index of the current lesson in the subjectLesson array
            const currentIndex = this.subjectLesson.findIndex(
                lesson => lesson.scheme_of_work_id === this.quizProp.scheme_of_work_id
            );

            // Check if there is a next lesson
            if (currentIndex < this.subjectLesson.length - 1) {
                // Start from the next lesson
                for (let i = currentIndex + 1; i < this.subjectLesson.length; i++) {
                    const nextLessonSchemeOfWorkId = this.subjectLesson[i].scheme_of_work_id;

                    // Check if the next lesson's scheme_of_work_id is different from the current one
                    if (nextLessonSchemeOfWorkId !== this.quizProp.scheme_of_work_id) {
                        // Concatenate the scheme_of_work_id to the inertia-link
                        const nextLessonLink = `/digital_class/student_lesson_note/lesson_content/${nextLessonSchemeOfWorkId}`;

                        // Navigate to the next lesson
                        this.$inertia.visit(nextLessonLink);
                        return; // Exit the loop once a different lesson is found
                    }
                }

                // If you reach here, it means no different lesson was found
                alert("You have completed all lessons.");
            } else {
                // You've reached the last lesson
                alert("You have completed all lessons.");
            }
        },

        goBack() {
            window.history.back();
        },

        capitalizeFirstLetter(word) {
            // return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            if (word && typeof word === 'string' && word.length > 0) {
                return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }
            return '';
        },
        capitalizeLetter(word) {
            return word.toUpperCase();
        },
        dismiss() {
            this.showPopup = false;
            this.showModal = false
        },

        fetchSubjectTopic() {
            this.loading = true;
            axios.get(`/digital_class/student_lesson_note/subject_assessment/lesson/${this.subId}`)
                .then((response) => {
                    this.subjectLesson = response.data;
                })
                .catch((error) => {
                    this.loading = false;
                    console.error(error);
                })
                .finally(() => (this.loading = false));
        },

        toggleLessonNotes(index) {
            if (this.activeIndex === index) {
                this.activeIndex = null;
            } else {
                this.activeIndex = index;
            }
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

        handleInertiaLink() {
            eventBus.$emit('lesson-index-selected', this.subIndexs);
            // console.log('Emitted lesson index fron function:', this.subIndexs);
        },


        toggleContent() {
            const content = document.querySelector(".mobile-dropdown-content");
            const button = document.querySelector(".mobile-toggle-button");
            if (content.style.display === "none" || content.style.display === "") {
                content.style.display = "block";
                button.classList.add("active");
            } else {
                content.style.display = "none";
                button.classList.remove("active");
            }
        },

        //
        endExamButton() {
            this.$swal({
                icon: "warning",
                title: "End Assessment?",
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    this.endExam()
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.Loading = false;
                }
            });
        },
        startCallBack(x) {

        },
        endCallBack(event) {
            this.endExam()
        },
        endExam() {
            // this.saveTime()
            this.$inertia.visit("/student_lesson_note/end_exam");

            // var formData = new Form({
            //     id: this.quiz.id,
            // })
            formData.post('/lesson_note/end_exam')
                .then((res) => {
                    toastr["success"]("Success", "Success");
                    eventBus.$emit('exam-ended', res.data);
                    // this.$inertia.visit("/lesson_note/end_exam");
                })
                .catch((err) => {
                    // this.$swal("Error", "Errorrrrr", "error");
                })
        },
        saveAnswer(event) {
            var formData = new Form({
                question: event.question,
                chosen: event.selectedAnswer,
                text: event.answer
            })
            formData.post('/digital_class/student_lesson_note/saveAnswer')
                .then((res) => {
                    toastr["success"]("Success", "Success");
                    this.getQuiz()
                    // this.saveTime()
                })
                .catch((err) => {
                    swal("Error", "Error", "error");
                })
        },

        getQuiz() {
            axios
                .get("/digital_class/student_lesson_note/get-quiz/" + this.$page.props.scheme_of_work_id)
                .then((res) => {
                    this.quiz = res.data;
                    this.handleShuffle("NO")
                    this.randomNum = Math.random()
                    this.nextQuestion()
                })
        },
        nextQuestion() {
            this.randomNum = Math.random()
            this.questionData.forEach((q, index) => {
                if (q.id == this.questionItems[0].id) {
                    this.initialPage = index + 2

                }

            });
            const currentQuestionIndex = this.questionData.findIndex(q => q.id === this.questionItems[0].id);

            if (currentQuestionIndex !== -1 && currentQuestionIndex < this.questionData.length - 1) {
                this.currentQuestionIndex = currentQuestionIndex + 2;
            }
        },
        previousQuestion() {
            this.randomNum = Math.random()
            this.questionData.forEach((q, index) => {
                if (q.id == this.questionItems[0].id) {
                    this.initialPage = (index + 2) - 2
                }
            });

            // this.saveTime()
        },
        onChangePage(questionItems) {
            this.randomNum = Math.random()
            this.questionItems = questionItems;

            //  this.saveTime()
        },
        shuffle(array) {
            var currentIndex = array.length, temporaryValue, randomIndex;

            // While there remain elements to shuffle...
            while (0 !== currentIndex) {
                // Pick a remaining element...
                randomIndex = Math.floor(Math.random() * currentIndex);
                currentIndex -= 1;

                // And swap it with the current element.
                temporaryValue = array[currentIndex];
                array[currentIndex] = array[randomIndex];
                array[randomIndex] = temporaryValue;
            }


            return array;
        },

    },
    computed: {

        // uniqueWeeks() {
        //     if (!this.subjectLesson || !this.subjectLesson.length) {
        //         return [];
        //     }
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
    created() {
        // const lesson_note_Id = this.$page.props.quizProp.lesson_id;
        // localStorage.setItem('lesson_note_Id', lesson_note_Id);
        // Save scheme_of_work_id to local storage
        // const schemeOfWorkId = this.$page.props.quizProp.scheme_of_work_id;
        // localStorage.setItem('scheme_of_work_id', schemeOfWorkId);
    },
    mounted() {

        this.fetchSubjectTopic(this.subId)
        this.toggleLessonNotes(0)
        // this.handleShuffle("YES")

    },

    watch: {

    },
};
</script>

<style lang="scss" scoped>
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

// :deep .q_multi_choice {
//     position: absolute;
//     top: -91px;
//     left: -63px;
//     color: #000000;
// }

:deep .pe-7s-angle-left-circle {
    display: none !important;
}

:deep .pe-7s-angle-right-circle {
    display: none !important;
}

.button-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 10px;
    margin-right: 20px !important;
    margin-top: 10px !important;
}

.mobile-toggle-button {
    color: black;
    border: none;
    cursor: pointer;
    font-size: 15px;
    display: flex;
    display: none;
}

.mobile-toggle-button.active {
    background-color: #fdf0d3;
    color: black;
}

.mobile-dropdown-content {
    background-color: #fdf0d3;
    border: 2px dotted black;
    display: flex;
    display: none;
}


@media (max-width: 768px) {
    .mobile-dropdown-content {
        display: none;
    }

    // :deep .q_multi_choice {
    //     position: absolute !important;
    //     top: -91px !important;
    //     left: 47px !important;
    //     color: #000000 !important;
    // }

    .border-bottom-sm {
        border-bottom: 1px solid rgb(0, 0, 0, 0.2);
        margin: 0 14px 0 14px;
    }

    .large-dropdown-content {
        display: none;
    }

    .mobile-toggle-button {
        display: block;
    }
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
    stroke: #4caf50;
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

.week-heading {
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
}

.lesson {
    font-size: 9px;
    color: #000000;
    font-weight: 500;
    // padding-right: 40px !important;
    // word-wrap: break-word;
}

.but {
    background: #7db117 !important;

}

// .qm {
//     background: #7DB117;
//     padding-left: 3px;
//     padding-right: 3px;
//     font-size: 20px !important;
//     height: fit-content;
//     font-weight: 800;
//     border-radius: 5px;
//     color: #f8f8f8;
// }

// .qr {
//     font-family: Poppins;
//     font-size: 14px;
//     font-weight: 600;
//     line-height: 18px;
//     letter-spacing: 0px;
//     text-align: left;
//     color: #747171;
// }

// .q-title {
//     font-family: Poppins;
//     font-size: 20px;
//     font-weight: 600;
//     line-height: 26px;
//     letter-spacing: 0px;
//     text-align: left;
//     color: #000000;
// }

// .question {
//     padding: 7px;
//     height: fit-content !important;
//     background: #E4ECD4;
//     border-radius: 8px;
// }

.bg-gray {
    background: #f8f8f8 !important;
    padding: 20px !important;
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