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

                <div class="card">
                    <div class="row p-3 m-0" style="background-color: #0B6914;">
                        <div class="col-md-8">
                            <span class="text-sm" style="font-size:20px; font-weight: 700; color: white;">
                                OUTLINE
                            </span>
                        </div>
                        <div class="col-md-4 text-right">
                            <span style=" font-size: 13px; color: black; background-color: #FDFEF4;" class="btn"
                                @click="goBack">
                                <i class="fa fa-arrow-left mr-2"></i> Back
                            </span>
                        </div>
                    </div>

                    <div class="row my-5">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div class="col-md-1"></div>
                        <div class="col-md-12 col-lg-6 order-2 order-sm-1 mb-4">
                            <div class="mb-4">
                                <div class="week-heading text-sm ml-2" @click="toggleLessonNotes(index)">
                                    <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                    <span> Week 1:<span style="font-weight: 400;">Outline</span></span>
                                    <!-- <div class="float-right mr-2"> -->

                                    <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                      font-weight: 800 !important;
                                      font-size: 17px;
                                    "></span>
                                    <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                      font-weight: 800 !important;
                                      font-size: 13px;
                                    "></span>
                                    <!-- </div> -->
                                </div>
                                <transition name="slide-fade">
                                    <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                        <div>
                                            <div class="topic-heading text-sm ml-2">
                                                <span class="week-heading"> Topic:</span>
                                                <span class="week-heading text-uppercase">

                                                </span>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 1
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
                                                                    style="font-size: 11px; color: black;">Take
                                                                    Quiz</span>
                                                            </inertia-link>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 2
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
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
                                    <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                    <span> Week 2:<span style="font-weight: 400;">Outline</span></span>
                                    <!-- <div class="float-right mr-2"> -->

                                    <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                      font-weight: 800 !important;
                                      font-size: 17px;
                                    "></span>
                                    <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                      font-weight: 800 !important;
                                      font-size: 13px;
                                    "></span>
                                    <!-- </div> -->
                                </div>
                                <transition name="slide-fade">
                                    <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                        <div>
                                            <div class="topic-heading text-sm ml-2">
                                                <span class="week-heading"> Topic:</span>
                                                <span class="week-heading text-uppercase">

                                                </span>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 1
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
                                                                    style="font-size: 11px; color: black;">Take
                                                                    Quiz</span>
                                                            </inertia-link>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 2
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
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
                                    <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                    <span> Week 3:<span style="font-weight: 400;">Outline</span></span>
                                    <!-- <div class="float-right mr-2"> -->

                                    <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                      font-weight: 800 !important;
                                      font-size: 17px;
                                    "></span>
                                    <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                      font-weight: 800 !important;
                                      font-size: 13px;
                                    "></span>
                                    <!-- </div> -->
                                </div>
                                <transition name="slide-fade">
                                    <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                        <div>
                                            <div class="topic-heading text-sm ml-2">
                                                <span class="week-heading"> Topic:</span>
                                                <span class="week-heading text-uppercase">

                                                </span>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 1
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
                                                                    style="font-size: 11px; color: black;">Take
                                                                    Quiz</span>
                                                            </inertia-link>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 2
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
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
                                    <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                    <span> Week 4:<span style="font-weight: 400;">Outline</span></span>
                                    <!-- <div class="float-right mr-2"> -->

                                    <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                      font-weight: 800 !important;
                                      font-size: 17px;
                                    "></span>
                                    <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                      font-weight: 800 !important;
                                      font-size: 13px;
                                    "></span>
                                    <!-- </div> -->
                                </div>
                                <transition name="slide-fade">
                                    <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                        <div>
                                            <div class="topic-heading text-sm ml-2">
                                                <span class="week-heading"> Topic:</span>
                                                <span class="week-heading text-uppercase">

                                                </span>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson 1
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
                                                                    style="font-size: 11px; color: black;">Take
                                                                    Quiz</span>
                                                            </inertia-link>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="lesson_note_subtopic"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            LessoN 2
                                                        </span>
                                                        <div>
                                                            <p class="lesson"></p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            @click="showLessonModal()"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <span class="btn btn-primary">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/student_lesson_note/student_assessment/'">
                                                                <span class="py-0 px-1"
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


                        <div class="col-md-12 col-lg-4 order-1 order-lg-2 mb-4 m-2">
                            <div style="border: 2px dotted black;">
                                <div class="p-3">
                                    <h4 style="font-weight: 900; font-size: 16px;">Welcome ...</h4>
                                    <p style="font-size: 13px; font-weight: 700;">You are on your journey to Greatness
                                    </p>
                                </div>
                                <div style="margin-top: -90px;">
                                    <img src="/images/Frame_3470989-removebg-preview.png" class="image-fluid w-100"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <b-modal class="custom-modal" v-model="showModal" hide-footer :no-close-on-backdrop="true" hide-header
                    :hide-header-close="true">
                    <div class="popup">
                        <div class="alert show " role="alert" id="alert">
                            <div class=" mt-4 d-flex">

                                <div class="px-md-5 pt-md-3">
                                    <i class="fa fa-times-circle fa-2x" style=" color: green; float: right;"
                                        aria-hidden="true" @click="dismiss"></i>

                                    <h3 class="text-center" style="font-size: 25px; font-weight: 800;">Learning Outcome:
                                    </h3>
                                    <div class="d-flex" style="position: relative;">
                                        <div>
                                            <img src="/images/emoji_Hi.png" class="image-fluid" alt="">
                                        </div>
                                        <h3
                                            style="font-size: 20px; top: 38px; left: 94px; font-weight: 700; position: absolute;">
                                            Tunde...</h3>
                                    </div>
                                    <div style="margin-left: 50px;">
                                        <p class="mt-3" style="font-size: 15px; font-weight: 700px;">By the end of this
                                            lesson, You should be able to:</p>
                                        <ul>
                                            <li> At the end of the lesson, learners should be able to define point, line
                                                and angles</li>
                                        </ul>
                                        <p>Let's get started</p>
                                    </div>
                                    <div class="text-center">
                                        <inertia-link :href="'/student_lesson_note/lesson_note_content'"
                                            class="btn btn-success text-white">Let's Get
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
    </transition>
</template>

<script>
// import Main from "@/Layout/Wrappers/baseLayout";
import Main from "@/AppLayouts/Wrappers/baseLayout";

// import PageTitle from "@/Layout/Components/PageTitle";
import Trend from "vuetrend";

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

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    props: {
        termId: String,
        userId: String,
        classProgId: String,
        userName:String,
        subId: String
        // analytics: Array
    },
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
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Lesson Note",
            subheading: "E-Learning",
            icon: "vsm-icon pe-7s-display1",
            loading: false,
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            lessonNotes: [],
            weeks: [],
            selectedWeekId: null,
            showModal: false,
            activeIndex: null,

        };
    },
    metaInfo() {
        return {
            title: "Lesson Notes",
        };
    },
    methods: {
        toggleContent() {
            const content = document.querySelector('.mobile-dropdown-content');
            const button = document.querySelector('.mobile-toggle-button');
            if (content.style.display === 'none' || content.style.display === '') {
                content.style.display = 'block';
                button.classList.add('active');
            } else {
                content.style.display = 'none';
                button.classList.remove('active');
            }
        },
        goBack() {
            window.history.back();
        },

        showLessonModal(schemeOfWorkId, topicIndex, subIndex) {



            // Show the modal
            this.showModal = true;

        },


        loadWeeks() {
            this.loading = true;
            axios.get('/digital_class/student_lesson_note/weeks')
                .then(response => {
                    this.weeks = response.data;
                    if (this.weeks.length > 0) {
                        this.selectedWeekId = this.weeks[0].id;
                        this.selectWeek(this.selectedWeekId);
                    }
                })
                .catch(error => {
                    this.loading = false;
                })
                .finally(() => (this.loading = false));
        },

        dismiss() {
            this.showPopup = false;
            this.showModal = false
        },


        toggleLessonNotes(index) {
            if (this.activeIndex === index) {
                this.activeIndex = null;
            } else {
                this.activeIndex = index;
            }
        },

    },
    mounted() {
        this.toggleLessonNotes(0)

    },

    watch: {

    },
};
</script>
<style scoped lang="scss">
.selected-week {
    background-color: #7DB117 !important;
}

.selectedWeekId {
    width: 20px;
    height: 20px;
}

.mobile-dropdown-content {
    display: none;
}

.button-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 10px;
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
    background-color: #FDF0D3;
    color: black;
}

/* Style for the content */
.mobile-dropdown-content {
    background-color: #FDF0D3;
    border: 2px dotted black;
}

@media (max-width: 768px) {
    .mobile-dropdown-content {
        display: none;
    }

    .large-dropdown-content {
        display: none;
    }

    .mobile-toggle-button {
        display: block;

    }

    // .progress-label {
    //     position: absolute;
    //     top: 50%;
    //     left: 50%;
    //     transform: translate(-50%, -50%);
    //     font-size: 10px;
    // }
}
</style>