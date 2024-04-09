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
                            <button class="mobile-toggle-button btn-success btn-sm">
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
                                    <div v-for="(week, index) in uniqueWeeks" :key="index" class="mb-4">
                                        <div class="week-heading text-sm ml-2" @click="toggleLessonNotes(index)">
                                            <img src="/images/Vector_icon.png" class="w-5" alt="">
                                            <span style="
                        font-weight: 800 !important;
                        font-size: 10px;">
                                                {{ capitalizeLetter(week.week_name) }}: <span
                                                    style="font-weight: 400;">Outline</span>
                                            </span>
                                            <div class="float-right mr-2">

                                                <span class="fa fa-angle-down ml-auto float-right mr-2 mt-2"
                                                    v-if="activeIndex !== index" style="
                          font-weight: 800 !important;
                          font-size: 17px;
                          ">
                                                </span>
                                                <span v-else class="fa fa-angle-up ml-auto float-right mr-2 mt-2" style="
                          font-weight: 800 !important;
                          font-size: 13px;
                          ">
                                                </span>
                                            </div>
                                        </div>
                                        <transition name="slide-fade">
                                            <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                                <div v-for="(topic, topicIndex) in week.subtopics" :key="topicIndex">
                                                    <div class="topic-heading text-sm ml-2">
                                                        <span class="week-heading">
                                                            Topic: {{ (topic.topic) }}
                                                        </span>
                                                        <div v-for="(sub, subIndex) in topic.subtopics" :key="subIndex"
                                                            :class="{ 'active-lesson': subIndex === activeLessonIndex, 'active-bg-color': sub.scheme_of_work_id === quizData.scheme_of_work_id }"
                                                            style="border: 1px solid black; cursor: pointer; display: flex; 
                            justify-content: space-between; margin-bottom: 10px; padding: 0 10px;
                            padding-top: 10px !important; ">
                                                            <div style="flex: 1;">
                                                                <span class="mb-2"
                                                                    style="font-size: 13px; font-weight: 800; color: #000000;">
                                                                    Lesson {{ subIndex + 1 }}:
                                                                </span>
                                                                <div>
                                                                    <p class="lesson">{{
                capitalizeFirstLetter(sub.subtopic) }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2" style="flex-shrink: 0;"
                                                                v-if="sub.scheme_of_work_id === quizData.scheme_of_work_id">
                                                                <span class="btn btn-alternate text-white mr-1"
                                                                    v-if="sub.lesson_id != null"
                                                                    @click="showLessonModal(sub.scheme_of_work_id, topicIndex, subIndex)"
                                                                    style="font-size: 11px; color: black; padding: 4px;">
                                                                    <span>View Note</span>
                                                                </span>
                                                                <span class="btn btn-primary"
                                                                    v-if="sub.qz_scheme_of_work_id != null"
                                                                    style="padding: 2px; text-decoration: none;"
                                                                    @click="$event.stopPropagation()">
                                                                    <inertia-link
                                                                        :href="'/digital_class/student_lesson_note/student_assessment/' + sub.scheme_of_work_id"
                                                                        style="text-decoration: none;">
                                                                        <span class=""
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
                        <div class="card-body p-5">
                            <div class="card mb-5" style="border-radius: 10px !important">
                                <div class="" style="background: #f7efdf !important">
                                    <div class="question">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span class="qm mr-3">?</span>
                                                <span class="q-title">
                                                    Assessment Completed
                                                </span>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="d-flex">
                                                    <div class="pl-2">
                                                        <div style="
                              font-size: 15px;
                              color: #544e4e;
                              line-height: 20px;
                              border-right: 1px solid #000; 
                            " class="assessment">
                                                            %
                                                            <p style="font-size: 10px;">Correct</p>
                                                        </div>
                                                    </div>
                                                    <div class="pl-2">
                                                        <div style="
                              font-size: 15px;
                              color: #544e4e;
                              line-height: 20px;
                              border-right: 1px solid #000; 
                            " class="assessment">
                                                            {{ questionCount }}
                                                            <p style="font-size: 10px;">Questions</p>
                                                        </div>
                                                    </div>
                                                    <div class="pl-2">
                                                        <div style="
                              font-size: 15px;
                              color: #544e4e;
                              line-height: 20px;
                            " class="assessment">

                                                            <p style="font-size: 10px;">Correct</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body bg-gray px-md-5 px-sm-1">
                                    <div class="main p-3">
                                        <div class="body-div mt-3" style="
                              background-color: #f8f8f8;
                              text-align: center;
                            ">
                                            <div class="card p-md-4" style="border-top: 4px solid #7db117 !important">
                                                <div class="card-body">
                                                    <div>
                                                        <img class="img-fluid" src="/images/dont_give_up.png" alt="" />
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
                                                        <div style="text-align: center; border: 1px dashed #dbdbdb"
                                                            class="mt-3 mb-3 p-2">
                                                            <div>
                                                                <h5 class="mb-md-3 text-sm c" style="
                                  font-weight: 500;
                                  color: #353333;
                                  font-size: 15px;
                                ">
                                                                    Take a moment to review the Note again,
                                                                    to help you understand the concept.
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
                                                    <div class="row" style="margin-top: 20px !important">
                                                        <div class="col-md-6">
                                                            <inertia-link
                                                                :href="`/digital_class/student_lesson_note/lesson_content/`">

                                                                <button class="p-2" style="
                                  background: #7db117 !important;
                                  color: #f8f8f8;
                                  border-radius: 4px;
                                ">
                                                                    REVIEW NOTE
                                                                </button>
                                                            </inertia-link>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <inertia-link
                                                                :href="`/digital_class/student_lesson_note/student_assessment/`">
                                                                <button class="p-2" style="
                                  background: #7db117 !important;
                                  color: #f8f8f8;
                                  border-radius: 4px;
                                ">
                                                                    RETAKE ASS.
                                                                </button>

                                                            </inertia-link>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- /// ard for score higher than 50% -->
                                        <div class="body-div mt-3" style="
                              background-color: #f8f8f8;
                              text-align: center;
                            ">
                                            <div class="card p-md-4" style="border-top: 4px solid #7db117 !important">
                                                <div class="card-body">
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
                                                                Great Job !!!
                                                            </h2>
                                                        </div>

                                                    </div>
                                                    <div style="margin-top: 20px !important">

                                                        <div class="">

                                                            <button class="p-2" style="
                                background: #7db117 !important;
                                color: #f8f8f8;
                                border-radius: 4px;
                              " @click="proceedToNextLesson">
                                                                <!-- <inertia-link
                                  :href="'/digital_class/student_lesson_note/lesson_content/' + scheme_of_work_id"> -->
                                                                PROCEED TO NEXT LESSON <i
                                                                    class="fa fa-arrow-right mr-2"></i>
                                                                <!-- </inertia-link> -->
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="p-3 text-center">
                                <div class="btn btn-success py-2 px-5" @click="proceedToNextLesson"
                                    style="font-size: 15px; font-weight: 700;">
                                    Go to Next Lsson <i class="fa fa-arrow-right mr-2"></i>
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
                                    <div v-for="(week, index) in uniqueWeeks" :key="index" class="mb-4">
                                        <div class="week-heading text-sm ml-2" @click="toggleLessonNotes(index)">
                                            <img src="/images/Vector_icon.png" class="w-5" alt="">
                                            <span style="
                                                font-weight: 800 !important;
                                                font-size: 12px;">
                                                {{ (week.week_name) }}: <span style="font-weight: 400;">Outline</span>
                                            </span>
                                            <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                                font-weight: 800 !important;
                                                font-size: 17px;
                                            ">
                                            </span>
                                            <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                            font-weight: 800 !important;
                                            font-size: 13px;
                                            ">
                                            </span>
                                        </div>
                                        <transition name="slide-fade">
                                            <div class="lesson-notes pl-5" v-if="activeIndex === index" style="">
                                                <div v-for="(topic, topicIndex) in week.subtopics" :key="topicIndex">
                                                    <div class="topic-heading text-sm ml-2">
                                                        <span class="week-heading">
                                                            Topic: {{ (topic.topic) }}
                                                        </span>
                                                        <div v-for="(sub, subIndex) in topic.subtopics" :key="subIndex"
                                                            class="lesson_note_subtopic"
                                                            :class="{ 'active-lesson': subIndex === activeLessonIndex, 'active-bg-color': sub.scheme_of_work_id === quizData.scheme_of_work_id }"
                                                            style="border: 1px solid black; cursor: pointer; display: flex; 
                                                            justify-content: space-between; margin-bottom: 10px; padding: 0 10px;
                                                            padding-top: 10px !important;">
                                                            <div style="flex: 1;">
                                                                <span class="mb-2"
                                                                    style="font-size: 13px; font-weight: 800; color: #000000;">
                                                                    Lesson {{ subIndex + 1 }}:
                                                                </span>
                                                                <div>
                                                                    <p class="lesson">{{ (sub.subtopic)
                                                                        }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2" style="flex-shrink: 0;">
                                                                <span class="btn btn-alternate text-white mr-1"
                                                                    v-if="sub.lesson_id != null"
                                                                    @click="showLessonModal(sub.scheme_of_work_id, topicIndex, subIndex)"
                                                                    style="font-size: 11px; color: black; padding: 4px;">
                                                                    <span>View Note </span>
                                                                </span>
                                                                <span class="btn btn-primary"
                                                                    v-if="sub.qz_scheme_of_work_id != null"
                                                                    style="padding: 2px;"
                                                                    @click="$event.stopPropagation()">
                                                                    <inertia-link
                                                                        :href="'/digital_class/student_lesson_note/student_assessment/' + sub.scheme_of_work_id"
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
                                                {{ userName }} ...</h3>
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
                                            <inertia-link :href="'/digital_class/student_lesson_note/lesson_content/'"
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

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueCircle from "vue2-circle-progress";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
// import Analytics from "./Analytics.vue";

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

export default {
    props: {
        question: Object,
        index: "",
        // quiz: Object,
        quizData: Object,
        examinedData: Object,
        questionCount: Number,
        totalMark: Number,
    },
    components: {
        // PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        VueCircle,
        // Analytics,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Lesson Note",
            subheading: "E-Learning",
            icon: "vsm-icon pe-7s-display1",
            loading: false,
            showModal: false,
            QuizOptionsData: 4,
            activeIndex: null,
            activeLessonIndex: null,
            activeIndex: null,
            selectedLearningObjective: null,
            subIndexs: null,
            subjectLesson: [],
            // subId: this.$page.props.quizData.subject_id,
            // userName: this.$page.props.auth.user.lname,
            schemeOfWorkId: '',
            currentLessonIndex: 0,
        };
    },
    metaInfo() {
        return {
            title: "Lesson Notes",
        };
    },
    methods: {

    },
    mounted() {


        // this.examinedData.forEach(examined => {
        //   if (examined.mname == null) {
        //     Object.assign(examined, {
        //       fullname: examined.lname + "  " + examined.fname,
        //     });
        //   } else {
        //     Object.assign(examined, {
        //       fullname:
        //         examined.lname + "  " + examined.fname + "  " + examined.mname,
        //     });
        //   }
        //   Object.assign(examined, { timeSpent: this.calculateTime(examined.minutes, examined.seconds) });
        // })
    },

    computed: {

        // uniqueWeeks() {
        //   if (!this.subjectLesson || !this.subjectLesson.length) {
        //     return [];
        //   }
        //   const uniqueWeeks = [];
        //   this.subjectLesson.forEach(sub => {
        //     const existingWeek = uniqueWeeks.find(week => week.week_name === sub.week_name);
        //     if (existingWeek) {
        //       existingWeek.subtopics.push({
        //         ...sub,
        //         learning_objective: sub.learning_objective,

        //       });
        //     } else {
        //       uniqueWeeks.push({
        //         week_name: sub.week_name,
        //         subtopics: [{
        //           ...sub,
        //           learning_objective: sub.learning_objective,

        //         }],
        //         topic: sub.topic
        //       });
        //     }
        //   });
        //   return uniqueWeeks;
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

        // const lesson_note_Id = this.$page.props.quizData.id;
        // localStorage.setItem('lesson_note_Id', lesson_note_Id);

        // Save scheme_of_work_id to local storage
        // const schemeOfWorkId = this.$page.props.quizData.scheme_of_work_id;
    },

    watch: {},
};
</script>

<style scoped lang="scss">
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

.current-quiz {
    background-color: yellow;
    /* or any other highlighting style */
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

.qm {
    background: #7DB117;
    padding-left: 7px;
    padding-right: 7px;
    font-size: 20px !important;
    height: fit-content;
    font-weight: 800;
    border-radius: 5px;
    color: #f8f8f8;
}

.q-title {
    font-size: 15px;
    font-weight: 700;

}

.mobile-dropdown-content {
    display: none;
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
}

@media (max-width: 768px) {

    .bg-gray {
        background: #f8f8f8 !important;
        padding: 5px !important;
    }

    .mobile-dropdown-content {
        display: none;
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
}

.question {
    padding: 10px;
    // background: #e4ecd4;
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

.bg-gray {
    background: #f8f8f8 !important;
    padding: 20px !important;
}

.inputClass[type="radio"] {
    display: none;

    &:not(:disabled)~label {
        cursor: pointer;
    }

    &:disabled~.labelClass {
        color: hsla(150, 5%, 75%, 1);
        border-color: hsla(150, 5%, 75%, 1);
        box-shadow: none;
        cursor: not-allowed;
    }
}

.labelClass {
    height: 100%;
    display: block;
    background: white;
    border: 2px solid hsla(150, 75%, 50%, 1);
    border-radius: 20px;
    padding: 1rem;
    margin-bottom: 1rem;
    //margin: 1rem;
    text-align: center;
    box-shadow: 0px 3px 10px -2px hsla(150, 5%, 65%, 0.5);
    position: relative;
}

.inputClass[type="radio"]:checked+.labelClass {
    background: hsla(150, 75%, 50%, 1);
    color: hsla(215, 0%, 100%, 1);
    box-shadow: 0px 0px 20px hsla(150, 100%, 50%, 0.75);

    &::after {
        color: hsla(215, 5%, 25%, 1);
        font-family: FontAwesome;
        border: 2px solid hsla(150, 75%, 45%, 1);
        content: "\f111";
        position: absolute;
        top: -25px;
        left: 50%;
        transform: translateX(-50%);
        height: 50px;
        width: 50px;
        line-height: 50px;
        text-align: center;
        border-radius: 50%;
        background: white;
        box-shadow: 0px 2px 5px -2px hsla(0, 0%, 0%, 0.25);
    }
}

@namespace "http://www.w3.org/1998/Math/MathML";

math {
    line-height: 1.3em;
    text-indent: 0;
}

math[display="block"] {
    display: block;
    text-align: center;
    page-break-inside: avoid;
}

mfrac {
    display: inline-table;
    white-space: nowrap;
    border-collapse: collapse;
    text-align: center;
    vertical-align: 0.9em;
    margin: 0 2px;
    font-size: 1em;
}

mfrac>* {
    line-height: 1.3em;
    font-size: 0.9em;
}

mfrac>*:first-child {
    display: inline-table;
    vertical-align: text-bottom;
}

mfrac>*+* {
    border-top: solid thin;
    display: table-row;
}

mfrac[linethickness="0"]>*+* {
    border-top: none;
}

mfrac[linethickness="2"]>*+*,
mfrac[linethickness="thick"]>*+* {
    border-top: solid medium;
}

mfrac[numalign="left"]>*:first-child,
mfrac[denalign="left"]>*+* {
    text-align: left;
}

mfrac[numalign="right"]>*:first-child,
mfrac[denalign="right"]>*+* {
    text-align: right;
}

msub,
msup,
msubsup,
mmultiscripts {
    display: inline-table;
    line-height: 0.4em;
}

msubsup,
msup,
mmultiscripts {
    margin-top: 0.4ex;
    table-baseline: 2;
}

msubsup,
msub,
mmultiscripts {
    margin-bottom: 0.4ex;
}

msubsup,
msup {
    direction: rtl;
}

msub>* {
    display: table-row;
}

none {
    content: "\A0";
}

msubsup>*,
msup>* {
    display: table-row;
    direction: ltr;
    text-align: left;
}

mmultiscripts>* {
    display: none;
}

mmultiscripts>*:first-child,
mmultiscripts>mprescripts+* {
    display: table-row;
}

mmultiscripts>mprescripts+*+* {
    display: table-header-group;
}

msub>*:first-child:after,
msub>*+*:before,
msubsup>*:first-child:before,
msup>*:first-child:before,
mmultiscripts>*:first-child:before {
    display: table-cell;
    content: "\A0";
}

msubsup>*+*+*,
msup>*+* {
    display: table-header-group;
}

msub>*+*,
msup>*+*,
msubsup>*+*,
munder>*+*,
mover>*+*,
munderover>*+*,
mmultiscripts>*+* {
    font-size: 0.7em;
}

munder,
munderover,
mover {
    display: inline-table;
    margin: 1px;
    text-align: center;
}

munder>*,
munderover>*,
mover>* {
    display: table-row;
}

mover>*+*,
munderover>*+*+* {
    display: table-header-group;
}

mover,
munderover {
    table-baseline: 2;
}

msqrt {
    display: inline-block;
    margin: 1px 0 1px 22px;
    border-top: solid 1px;
    border-left: groove 2px;
    padding: 2px 5px 0 0;
}

msqrt:before {
    display: inline-block;
    vertical-align: bottom;
    content: "";
    width: 22px;
    height: 14px;
    background-repeat: no-repeat;
    margin: 0 3px 0 -22px;
}

msqrt:before,
mroot>*+*:after {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABYAAAAOCAYAAAArMezNAAAArklEQVR42mNgIAzkgJiRgYpAGIgnAfFvIF4JxKyUGsgOxKVA/ASI5wCxHRBvA+K9QMxHrqGRQLweiDOBmBdJnAWI5wPxeSAWJ8VAPSBOAWJTAuo6gPguEKsQY6gQEPOQ4Ih8IH4JxCYMNABhQPwOiN1pYbgzEL8C4hhaGG4AxM+BuJgWhisB8W0g7qOF4SJAfBqIl1EjI6EDbiDeAcQ7SUxlRAGQa5cA8RkGGoFeACG1GGdqegJfAAAAAElFTkSuQmCC");
}

mroot {
    display: inline-table;
    direction: rtl;
}

mroot>* {
    display: table-cell;
    direction: ltr;
    text-align: left;
}

mroot>*:first-child {
    border-top: solid 1px;
    border-left: groove 2px;
    padding: 2px 5px 0 3px;
}

mroot>*+* {
    vertical-align: bottom;
    text-align: right;
    font-size: 0.7em;
    line-height: 1em;
}

mroot>*+*:after {
    display: block;
    content: "";
    width: 22px;
    height: 14px;
    margin-right: -1px;
    margin-left: auto;
}

mfenced {
    display: inline-table;
    border-collapse: separate;
    border-spacing: 0.2ex 0;
    white-space: nowrap;
    margin: 1px;
}

mfenced>*:first-child {
    display: table-row;
}

mfenced>*+* {
    display: none;
}

mfenced>*:before,
mfenced>*:after {
    display: table-cell;
    content: "\A0";
    background-repeat: no-repeat;
    background-size: 100% 100%;
}

mfenced>*:before {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABtElEQVR42s2ZK0hEURCGr8UiPhYVRJAFoxssFtsafDXRKLogNpNNDDazTSxiMYhoMdtWsAibtKhssCj4ALWIoM4s58Awdb7gD3+45eO8z5z/FgWnfnEfAWoTz4tHCJhCdsQDBGxKXBd3EbBl8a14kIBtiF+pMdsS/4pnCNic+Ed8SMAq4g/xM7HWetIEaFdrROtOEuySgE0kmHqB2FKNBLtP3yGtmtatRWGd4scEexF3RIHrpnV7xGRcG+BsFDZuYO/i9ihw3wCPicn4NMDFKHDJwNS9UeCBgTWJ2W0a4GkUVnbd3YwCaw44TY6fOnyQ3hjYE3FUfRngVRQ45Lp7FgVWHXA3Clyhl8y2A4ZvtyMHnIwCzx1wLAq8cMDRKLDhgMNR4J0DlqPABwcsRYFvDtgdBX47YPHvgHiX8UnBlw2+sPGthx8O+PGFH7D4FVAt4EsKv0bxi16FliIqvFjCyzm84FShJbEfR6Rox58V+MNHhT7NVPjjUYU+b1X4AxyPCFRoiKHCYxYVGgRloVGVCg/TVGjcl4UGklloZJqFhrpZaOychQbjWWh0b7co9nPBqvX74w/Kju1j59IjnwAAAABJRU5ErkJggg==");
}

mfenced>*:after {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABl0lEQVR42s3ZPyhFYRjH8ddiEa5cJaVbd2SwWGwM/m1yR3FKNpNNBpvZJossBonFbKMs6k4s6A4Wyp/CIoXfqXd4etbnOzj1Wz+97znv3+eklFJV6UvwM6TMK20k2q9sZxx7upRzZYpEB5RbZYl+p6/KOonOKL/KJokeKD/KHAWWY/RZ+VCGKbTIXS8/VIVCLzN6TIGNDJaZIMBySt5nsElN0VXTyhUC7FBeMviodBLormnlGgHOGvCaANuVd4OOEeiRAfcIcMGAn8TH6TVgmUWilS0D7hPgiQFbBLjhul2LgtMOLKJg1YHIe3wy4A0BXhnwKwFL2qnr9mAU3HHgOD10lqNg4cCtKDjpwMMoOOrAsyg44sCLKFh3YDMK1hx4FwV7HPgQBbsd+EbMZwt+/zsQ7zL+UfBhgw9sfOrhiwO+fOELLL4F4JsUvo3iGz16FMEPS/hxDj9w4kdi9NCOXyvwiw96NcMvj/j1Fr2A4yUCtIiBl1nwQhBaqkKLaXi5Dy1IoiVTtKiLlp3Rwjhaukd/LqC/P/4AwHbtY0GeJ20AAAAASUVORK5CYII=");
}

mfenced[open="["]>*:before {
    border-style: solid;
    border-width: 1px 0 1px 1px;
    background-image: none;
}

mfenced[close="]"]>*:after {
    border-style: solid;
    border-width: 1px 1px 1px 0;
    background-image: none;
}

mfenced[open="\2016"]>*:before {
    border-style: double;
    border-width: 0 0 0 3px;
    background-image: none;
}

mfenced[close="\2016"]>*:after {
    border-style: double;
    border-width: 0 3px 0 0;
    background-image: none;
}

mfenced[open="\27e6"]>*:before {
    border-style: double;
    border-width: 2px 0 2px 3px;
    background-image: none;
}

mfenced[close="\27e7"]>*:after {
    border-style: double;
    border-width: 2px 3px 2px 0;
    background-image: none;
}

mfenced[open="|"]>*:before {
    border-style: solid;
    border-width: 0 0 0 1px;
    background-image: none;
}

mfenced[close="|"]>*:after {
    border-style: solid;
    border-width: 0 1px 0 0;
    background-image: none;
}

mfenced[open="\230a"]>*:before {
    border-style: solid;
    border-width: 0 0 1px 1px;
    background-image: none;
}

mfenced[close="\230b"]>*:after {
    border-style: solid;
    border-width: 0 1px 1px 0;
    background-image: none;
}

mfenced[open="\2308"]>*:before {
    border-style: solid;
    border-width: 1px 0 0 1px;
    background-image: none;
}

mfenced[close="\2309"]>*:after {
    border-style: solid;
    border-width: 1px 1px 0 0;
    background-image: none;
}

mfenced[open="{"]>*:before {
    content: "\A0\A0";
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABuklEQVR42rWZuy9EURCHj0c8Qta7pRMh0WgUqBQqG4leNGRL2VZpO6GiIYobHf+DhIiSf8AjFBIkmwiNRNZvsmdjtM53J/naL+fec+7MnLkhpMeoWBZDoi1F1C12REW0pK6qQ1yIY+AJQ5M4ES+inxCWRU2UCFmXeBWfokAIN+PqMkJmG1GNwnlCWIyyL9FJCI+i8IqQNcfNMOE2IZyNMmOJPHvGGCHMouw7NQE04iYKHwlZazwqJjwjhJPu/R0SwkUn3CKEa05YJhOCsUoI95ywSAhPnXCGEF464QQhvHbCEUJ4SwvvnXCQED47YQ8hrNLCdydEUlfNkRwFJ3sjhONOeE4IF5zwgBD61LVBCPfDb3GaSpUNiI8o3CVWV4myu1Bv45J3176QBzGdKlsRT6FeP9r/I7DPqU8MizmxLnpTVoQL8UfOfVNyOTa5HGz808slOeDpC0+weAkIAS5SFngZxQs93orgzRLezuENJ94S4007fq3ALz741Qy/POLXW/wCboGOCCzwIQY+ZsEHQfioygIdpoWQw7gPH0j6RJFRQnyo689kiRLig/HGBmGj+0agPxd8/Pn98QMoXcSZw6bNQwAAAABJRU5ErkJggg==");
}

mfenced[close="}"]>*:after {
    content: "\A0\A0";
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABoklEQVR42sWZvUpDQRBGxx+iosS/2GoXJIKNjYVapbAyCPbBRrEMaS1NJ1ppo1gEO30HQZGU+gIxooWgQkC0ESR+iwOZBzjghdMe9t7dnZ39rplZRkyJDZE38OkTNXEgRkjxubgRg5RwQryKC9FDSXdER1QpYVZ8iTcxTEnrPspdSlh0YZuaoCHx7dISNcqGC88o4b4L0+T0EsJ1FyaWCeFsECJrMhWOHxfWqe/45MJ7SnjlwrSE+gnhafiO84RwLwjXCGE1CLcI4WYQIoWiFIRHhHApCC8J4VwQ3hLCmSC8o4VNQpgLwhYhHA3CF1rYJoSZIPygKk4ngDzvQZglhNdBWCCEJ0G4SggrBpewBeseVsfUxBy68FNMEsLU1j24tEaNclE8+o4pUNIB+ztnnkXZwGdMbIsVMS3GfZv+vxB9ZXRS8GWDLmx86+HFAS9feIHFjwD0kMKPUfygx1sRvFnC2zm84cRbYrxpx68V+MUHv5rhl0f8eotfwNGIAA8x8JgFD4LwqAoN0/C4Dw8k0cgUD3XR2BkPxrHoHvu5gP7++AUnfMSZodLInwAAAABJRU5ErkJggg==");
}

mfenced[open="\27e8"]>*:before,
mfenced[open="\2329"]>*:before {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABZCAYAAAA+TwS/AAAB50lEQVR42s2ZPyiFURiHj7+Lrkhks0goEqtFWSilW8oqg5GULExWk5K6g26ZrFI3i24Go8kkkWQwSPkTA673lzOcvu7kfZSnfuvTe77vnO+c834hsORgX+gjZR2WIVI4T8oaLGukcNYyTgoPLfWUbNiyR1ZXtOQpWbvl0dJECfVmDyhZneXWMkcJZywfljZKeGIpUzKt2YplkRLuRmEXIdMze7OcUdWtxurWqalyE4UDhDAfZZfUcMtRuEnIBqNMGSWEhSi7t9R4Za2W1ygsENWtJMOd9MpqLddR9mRp9Aqnk+r2ieEeJ8JZr6zf8hVl75Zmr3Anqa7klbVYXhLhgle4nMg+LZ0emVbCVSI89VY3lcgqcWK7OMoIuz2y3mSqKOfe6rYz1W14ZJq4zxnhiEe4lJHdeKfKRUa45RFOZGTKmEdYysgews+2+St6MlNFKXqq26oy3GmP8K6KsPVfVYg/Q/wt/8k8xFcKvpb/5GuDfw8F/sUW6J4i8F0P35cFenIQ+NlGoKcvgZ8PBXqCFfgZG78FhADfUwR+kwoBvusJ/DYqygG8Lwv8Ro/3HATaFRF430agnSWB974E2p0TeP8Q73AKtAcr8C6xKAawjy3wTrtA/wUI/G8F/j9FzNNC/J+U6KOFuW87Lt0vtp6NAwAAAABJRU5ErkJggg==");
}

mfenced[close="\27e9"]>*:after,
mfenced[close="\232A"]>*:after {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABZCAYAAAA+TwS/AAAByElEQVR42s2ZPSjFURiH/z4XkZvIZpFQJFaLslDqdkvdVQYjqZuFyWq6JXUH3TJZpW4WyWA0mSS6yWCQ8hGDr9+pdzid7vY+g1PP+vSe//89H+97sizLOjN4jNDCCdFHS5dp4aZoI4WzokgKW8UxPe0DMUkKC6JKCjvEs+glpUf2x7GxJO5FCyXsEV9ikYzyTJyTwlXxa2scGQMm3CejvBQf9k2RsWVRblDCMRPWyRS6MWmBEu6Y8IwSTpswME4Im8SjCStUlBUTvoscIZyPpl0ihO3ixYR3opmQHkZR5glhMRKeEsIu8WnCHzFKSGtRlHuEcCUSvolur7BffEfSdSLKi0h4ayvJNUqRMLDgFQ4mwhNi2leRMKTQsFe4nUS56xVOJcJXS3zXqCfSNa+wnAivvSk0kwgDcx5hOFafEmHNO+1qIgwpNOQR5htMu+wR5hoIH/5VhOg3xP8ynof4SkHXMr7b4PshumPjZwp+6qHnMn5zwO826O0Lvx/iN1j0jo1XAXidglZSeK2HV6N4vYxW9HjPAe+KoH0bvLOE975CmmDdObx/iHc40R4s3iXG+9hopx1/C8BfK/D3FPTFB3+Twl/N0He9P0bV3S+iamc2AAAAAElFTkSuQmCC");
}

mfenced[open=""]>*:before,
mfenced[close=""]>*:after {
    content: normal;
}

mover>*+mo[fence="true"],
munder>*+mo[fence="true"] {
    content: "\A0";
    line-height: 1ex;
    background-size: 100% 100%;
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAAAUCAYAAAAa2LrXAAABxElEQVR42u2YsUsCURzHnxlncmJlttYWkeDi4pBNDU6J0C4tRmPc2phb2KSL0iBt9T8EhTjWP2CFDoInCFKLINe3+gaH1ekdZ6S8L3yWd+/d7/v7+t5xpxD/WwqRcqhlIuVQa0TKoXaIlANlwCHJyDjsaQs0wRJpckxqhFZADnSBZhrXOJbjHCkoyF2VBFlQBC/AAM/AZ5rr45jBOUWuSfIewWkNYR5EwR4bOgEFcA2q4B7UwRNocRf1GMRvPIL4D7XivGa1tscaLdas00OVngr0mKXnKHv4E82BBI9TBTyA/oiG7DAA50C18KByzsDFun32UmFvCfbqihZAClwA3UXT73TALSiBYxCz4SvGNSXeo+OyN509p5iBbanc6l2L3dIAN6AMTvnrHbDoNoiAdRIGi2SSn2aKqU7YVD9CTyl61Oi5zB4aFru6yyzUcQx4eHN9aIvXwBlIg00xm9+nCntLs9fa0CNKZzYeq+N6xcmvfCbsAv8MhjWu/MygwkwMZvTtWAfAHWiDIzHFrwUTVJDZtJlVwHwxDy5BSOY0UiFmlf8a2BCfb/hS9pRjdmIfeGUetuVldmJVZuFYH9nJv8ydS3kDn8bEmYaXZFsAAAAASUVORK5CYII=");
}

munder>*+mo[fence="true"] {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAAAUCAYAAAAa2LrXAAABzElEQVR42u2Xv0tCURzFrxlPRbEyW2uLSHBxccimBqdEaJcWozFcG3MLm3RRGqSt/oegEEf7B6zQQVBBkFoEsfPsCA8zX+9m0Y974LNc773f7znvPrlPCCE0oSSrYXYrKgdpDbPbA3aVhWXZmZ1YB2mVh2Wlmd1QGXABfCoXU/mYVcY46AG3oAkOgVfl9EZeZtNkVp7xCU5wCQbgGRTBDnD949BczKDITAbMyPneAhtIgRYn6/RAGZyCONgQf/Pqo9FbnF7L9D7KocVsbB/ZzA2OQcewgZE+qIFrUAAn3HwfxMAWCIA14gcLRPviEEZ1/Ib6AfYUY48p9lyghxo9TfLaYRZumYacLHo+dipnQRvcgDw4AiELfYW4Js892jPurUXPsWmvq1XNgQifnv6fcDd2xD+LfgLOTJ60m3P6M6zbo5civUXo9Vs0D4JgFyR51LPgCpRABVTBA2jwdeiaGLoH4Qm1wvxt2touazRYs8oeSuwpyx6T7DlID79S+rVgE0RpKAeeGMQjcBjmOjg24Jwc10S5h7p2Ucvi9Ybf4es0Uopjac5RMpF+qupgkdQ5pmRBCXBAEioOOW0TJUmtEiVJLRElSWnih393vwCZOsSZn592GQAAAABJRU5ErkJggg==");
}

menclose {
    display: inline-table;
    border-collapse: separate;
    border-spacing: 0.4ex 0;
}

menclose[notation="top"] {
    border-top: solid thin;
}

menclose[notation="bottom"] {
    border-bottom: solid thin;
}

menclose[notation="right"] {
    border-right: solid thin;
}

menclose[notation="left"] {
    border-left: solid thin;
}

menclose[notation="box"] {
    border: solid thin;
}

menclose[notation="horizontalstrike"] {
    text-decoration: line-through;
}

mtable {
    display: inline-table;
    line-height: 1.5em;
    text-align: center;
    vertical-align: middle;
}

mtr {
    display: table-row;
}

mtd {
    display: table-cell;
    padding: 0 0.5ex;
}

mtable[columnalign="left"],
mtr[columnalign="left"],
mtd[columnalign="left"] {
    text-align: left;
}

mtable[columnalign="right"],
mtr[columnalign="right"],
mtd[columnalign="right"] {
    text-align: right;
}

mtable[rowalign="top"] mtd,
mtable mtr[rowalign="top"] mtd,
math mtable mtr mtd[rowalign="top"] {
    vertical-align: top;
}

mtable[rowalign="bottom"] mtd,
mtable mtr[rowalign="bottom"] mtd,
math mtable mtr mtd[rowalign="bottom"] {
    vertical-align: bottom;
}

mtable[rowalign="center"] mtd,
mtable mtr[rowalign="center"] mtd,
math mtable mtr mtd[rowalign="center"] {
    vertical-align: middle;
}

mtable[frame="solid"] {
    border: solid thin;
}

mtable[frame="dashed"] {
    border: dashed thin;
}

mtable[rowlines="solid"],
mtable[rowlines="dashed"],
mtable[columnlines="solid"],
mtable[columnlines="dashed"] {
    border-collapse: collapse;
}

mtable[rowlines="solid"]>mtr+mtr {
    border-top: solid thin;
}

mtable[rowlines="dashed"]>mtr+mtr {
    border-top: dashed thin;
}

mtable[columnlines="solid"]>mtr>mtd+mtd {
    border-left: solid thin;
}

mtable[columnlines="dashed"]>mtr>mtd+mtd {
    border-left: dashed thin;
}

mspace[linebreak="goodbreak"]:before {
    content: "\200B";
    white-space: normal;
}

mspace[linebreak="newline"]:before,
mspace[linebreak="indentingnewline"]:before {
    content: "\000A";
    white-space: pre;
}

mspace[width]:before {
    content: normal;
}

mspace[width="verythinmathspace"] {
    padding: 0 0.05em;
}

mspace[width="thinmathspace"] {
    padding: 0 0.08em;
}

mspace[width="mediummathspace"] {
    padding: 0 0.11em;
}

mspace[width="thickmathspace"] {
    padding: 0 0.14em;
}

mspace[width="verythickmathspace"] {
    padding: 0 0.17em;
}

mo[largeop="true"] {
    font-size: 1.3em;
    vertical-align: -0.1ex;
}

mo[form="infix"],
*+mo {
    padding: 0 0.3ex;
}

mo[form="prefix"] {
    padding: 0 0 0 0.5ex;
}

mo[form="postfix"] {
    padding: 0 0.5ex 0 0;
}

mo[fence="true"],
mo[separator="true"] {
    padding: 0;
}

mi[mathvariant="bold"],
mi[mathvariant="bold-italic"],
mi[mathvariant="bold-sans-serif"],
mi[mathvariant="sans-serif-bold-italic"],
mn[mathvariant="bold"],
mn[mathvariant="bold-italic"],
mn[mathvariant="bold-sans-serif"],
mn[mathvariant="sans-serif-bold-italic"],
mo[mathvariant="bold"],
mo[mathvariant="bold-italic"],
mo[mathvariant="bold-sans-serif"],
mo[mathvariant="sans-serif-bold-italic"],
ms[mathvariant="bold"],
ms[mathvariant="bold-italic"],
ms[mathvariant="bold-sans-serif"],
ms[mathvariant="sans-serif-bold-italic"],
mtext[mathvariant="bold"],
mtext[mathvariant="bold-italic"],
mtext[mathvariant="bold-sans-serif"],
mtext[mathvariant="sans-serif-bold-italic"] {
    font-weight: bold;
    font-style: normal;
}

mi[mathvariant="monospace"],
mn[mathvariant="monospace"],
mo[mathvariant="monospace"],
ms[mathvariant="monospace"],
mtext[mathvariant="monospace"] {
    font-family: monospace;
    font-style: normal;
}

mi[mathvariant="sans-serif"],
mi[mathvariant="bold-sans-serif"],
mi[mathvariant="bold-sans-serif"],
mi[mathvariant="sans-serif-italic"],
mi[mathvariant="sans-serif-bold-italic"],
mn[mathvariant="bold-sans-serif"],
mn[mathvariant="sans-serif"],
mn[mathvariant="bold-sans-serif"],
mn[mathvariant="sans-serif-italic"],
mn[mathvariant="sans-serif-bold-italic"],
mo[mathvariant="sans-serif"],
mo[mathvariant="bold-sans-serif"],
mo[mathvariant="bold-sans-serif"],
mo[mathvariant="sans-serif-italic"],
mo[mathvariant="sans-serif-bold-italic"],
ms[mathvariant="sans-serif"],
ms[mathvariant="bold-sans-serif"],
ms[mathvariant="bold-sans-serif"],
ms[mathvariant="sans-serif-italic"],
ms[mathvariant="sans-serif-bold-italic"],
mtext[mathvariant="sans-serif"],
mtext[mathvariant="bold-sans-serif"],
mtext[mathvariant="bold-sans-serif"],
mtext[mathvariant="sans-serif-italic"],
mtext[mathvariant="sans-serif-bold-italic"] {
    font-family: sans-serif;
    font-style: normal;
}

mi,
mi[mathvariant="italic"],
mi[mathvariant="bold-italic"],
mi[mathvariant="sans-serif-italic"],
mi[mathvariant="sans-serif-bold-italic"],
mn[mathvariant="italic"],
mn[mathvariant="bold-italic"],
mn[mathvariant="sans-serif-italic"],
mn[mathvariant="sans-serif-bold-italic"],
mo[mathvariant="italic"],
mo[mathvariant="bold-italic"],
mo[mathvariant="sans-serif-italic"],
mo[mathvariant="sans-serif-bold-italic"],
ms[mathvariant="italic"],
ms[mathvariant="bold-italic"],
ms[mathvariant="sans-serif-italic"],
ms[mathvariant="sans-serif-bold-italic"],
mtext[mathvariant="italic"],
mtext[mathvariant="bold-italic"],
mtext[mathvariant="sans-serif-italic"],
mtext[mathvariant="sans-serif-bold-italic"] {
    font-style: italic;
}

mi[mathvariant="normal"],
mn[mathvariant="normal"],
mo[mathvariant="normal"],
ms[mathvariant="normal"],
mtext[mathvariant="normal"] {
    font-style: normal;
}

ms:before,
ms:after {
    content: "\0022";
}

ms[lquote]:before {
    content: attr(lquote);
}

ms[rquote]:after {
    content: attr(rquote);
}

mphantom {
    visibility: hidden;
}

merror {
    outline: solid thin red;
}

merror:before {
    content: "Error: ";
}

mrow {
    white-space: nowrap;
}

math[display="block"] {
    display: block;
    margin: 1em 0 1em 3em;
}

mstack,
mlongdiv {
    display: inline-table;
    font-family: monospace;
}

mstack {
    text-align: right;
    border-collapse: collapse;
}

mstack[align="top"],
mlongdiv[align="top"] {
    vertical-align: top;
}

mstack[align="bottom"],
mlongdiv[align="bottom"] {
    vertical-align: bottom;
}

mstack[align="center"],
mlongdiv[align="center"] {
    vertical-align: middle;
}

msline {
    display: block;
    border-bottom: solid thin;
}

mstack>*,
mlongdiv>mn:first-child {
    display: table-row;
}

mlongdiv>*:first-child+* {
    display: table-cell;
}

mlongdiv>*:first-child+*+* {
    border-top: solid thin;
}

mlongdiv>*:first-child:before {
    display: table-cell;
    content: "\a0";
}

mlongdiv>*:first-child+*:after {
    content: ")";
}

mlongdiv>* {
    display: block;
}

mscarry {
    display: none;
}

maction>*+* {
    display: none;
}

maction[actiontype="tooltip"]:focus>*+*,
maction[actiontype="tooltip"]:hover>*+* {
    position: fixed;
    display: block;
    top: 0;
    left: 0;
    background-color: InfoBackground;
    color: InfoText;
    padding: 0.5ex;
    border: solid 1px;
}

annotation,
annotation-xml {
    display: none;
}
</style>