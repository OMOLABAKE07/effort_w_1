<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>


            <div class=" mb-3">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

                <!--  toggle content button -->
                <div class=" button-container">
                    <button @click="toggleContent" class="mobile-toggle-button btn-success btn-sm">Take Assessment</button>
                </div>

                <div class="row">
                    <div class="card col-md-9">

                        <div class="row ml-0 mb-4" style="border-bottom: 1px solid #dddddd !important">
                            <div class="p-2 mobile-dropdown-content">
                                <div class="col-md-3">
                                    <div style="background-color: #0B6914;" class="p-3 text-center">
                                        <h1 style="font-size:15px; color: white;">Take Weekly Assessment</h1>
                                    </div>
                                    <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                                        <p style="font-size:12px;"><span
                                                style="color: black; font-weight: 700;">Note:</span>
                                            You
                                            must finish the previous assessment before you can
                                            assess the next.</p>
                                    </div>

                                    <div class="p-2"  v-for="(week, ind) in weeks" :key="ind">
                                        <div style=" background-color: #D6DBD4;"
                                            class="mb-1 mx-2 text-center"
                                            :class="{ 'selected-week': week.id === selectedWeekId }">
                                            <span class="btn"
                                                style="font-weight: 700; font-size: 15px;">
                                                {{ week.week_name }} Assessment
                                                <span v-if="week.id === selectedWeekId">
                                                    <img src="/images/checked_icon.png" class="selectedWeekId"
                                                        alt="Image" />
                                                </span>
                                            </span>

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div style="background-color: #0B6914;" class="mb-5 col-md-12 p-2 d-flex">
                                <div>
                                    <h1 style="font-size:20px; font-weight: 700; color: white;">Subject with Assessment
                                        Analysis
                                    </h1>
                                </div>

                            </div>

                            <div class=" col-md-12 scroll-area-lg">
                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                <div class="row" v-if="lessonNotes.length > 1">
                                    <div class="mb-3 col-md-4" v-for="sub in lessonNotes" :key="sub.id">
                                        <template v-if="sub.content !== null">
                                            <inertia-link
                                                :href="'/digital_class/student_lesson_note/subject_assessment/' + sub.subject_id + '/' + sub.class_program_id"
                                                style=" text-decoration: none;">
                                                <div class=" card mb-1" style="color: black; max-height: 200px;">
                                                    <div class="p-2">
                                                        <div class=" pb-2"
                                                            style="font-weight: 700; font-size: 13px; color: black;">
                                                            {{ sub.subject_name }}
                                                        </div>
                                                        <template>
                                                            <div class="" style="font-size: 12px;">
                                                                Total Topics: {{ sub.total_topics }}
                                                            </div>
                                                            <!-- {{ (currentQuestionIndex / quizProp.questions.length * 100).toFixed(2) }}% -->
                                                            <span class="progress-label" style="font-size: 10px;">
                                                                {{ Math.floor(sub.note_read_count / sub.content_count * 100)}}%
                                                                

                                                            </span>
                                                            <div class="progress" style="width: 200px; height: 6px;">
                                                                <div class="progress-bar" role="progressbar"
                                                                    :style="{ width: (sub.note_read_count / sub.content_count * 100) + '%' }"
                                                                    aria-valuenow="30" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                            <div class="d-flex justify-content-center text-center"
                                                                style="font-size: 11px;">
                                                                <span class="">{{ sub.note_read_count }} out of {{
                                                                    sub.content_count }} note taken</span>
                                                            </div>
                                                        </template>
                                                        <!-- <template v-else>
                                                            <div class="alert alert-info text-center">
                                                                <h6>No Content Available for This Subject</h6>
                                                            </div>
                                                        </template> -->

                                                    </div>
                                                    <div v-if="sub.content !== null" class="p-2"
                                                        style="background-color: #EAF3D8;">
                                                        <div class=" pt-2" style="font-weight: 700; color: black;">
                                                            Total Assessment: {{ sub.total_assessment }}
                                                        </div>
                                                        <span class="progress-label" style="font-size: 10px; ">
                                                            {{ 
                                                            sub.total_assessment !== 0 && sub.taken_assessment !== null && sub.total_assessment !== null
                                                                ? Math.floor((sub.taken_assessment / sub.total_assessment) * 100)
                                                                : '0'
                                                            }}%

                                                        </span>
                                                        <div class="progress" style="width: 200px; height: 6px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                :style="{ width: (sub.taken_assessment / sub.total_assessment * 100) + '%' }"
                                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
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
                                                            <span class="">{{ sub.taken_assessment }} out of {{ sub.total_assessment
                                                            }} assessment taken
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </inertia-link>
                                        </template>
                                        <template v-else>
                                            <div class=" card mb-1" style="color: black;">
                                                <div class="p-2" style="height: 185px;">
                                                    <div class=" pb-2"
                                                        style="font-weight: 700; font-size: 13px; color: black; text-transform: uppercase;">
                                                        {{ sub.subject_name }}
                                                    </div>
                                                    <template v-if="sub.content !== null">
                                                        <div class="" style="font-size: 12px;">
                                                            Total Topics: {{ sub.total_topics }}
                                                        </div>
                                                        <span class="progress-label" style="font-size: 10px; ">
                                                            {{ Math.floor(sub.note_read_count / sub.content_count * 100)}}%

                                                        </span>
                                                        <div class="progress" style="width: 200px; height: 6px;">
                                                            <div class="progress-bar" role="progressbar"
                                                            :style="{ width: (sub.note_read_count / sub.content_count * 100) + '%' }" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-center text-center"
                                                            style="font-size: 11px;">
                                                            <span class="">{{ sub.note_read_count }} out of {{
                                                                    sub.content_count }} note taken</span>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        <div class="alert alert-info text-center py-5"
                                                            style="height: 120px;">
                                                            <h6>No Content Available for This Subject</h6>
                                                        </div>
                                                    </template>


                                                </div>
                                                <div v-if="sub.content !== null" class="p-2"
                                                    style="background-color: #EAF3D8;">
                                                    <div class=" pt-2" style="font-weight: 700; color: black;">
                                                        Total Assessment: {{ sub.total_assessment }}
                                                    </div>
                                                    <span class="progress-label" style="font-size: 10px; ">
                                                        {{ 
                                                        sub.total_assessment !== 0 && sub.taken_assessment !== null && sub.total_assessment !== null
                                                            ? Math.floor((sub.taken_assessment / sub.total_assessment) * 100)
                                                            : 'N/A'
                                                        }}%

                                                    </span>
                                                    <div class="progress" style="width: 200px; height: 6px;">
                                                        <div class="progress-bar" role="progressbar"
                                                        :style="{ width: (sub.taken_assessment / sub.total_assessment * 100) + '%' }" aria-valuenow="30"
                                                            aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center text-center"
                                                        style="font-size: 11px;">
                                                        <span class="">{{ sub.taken_assessment }} out of {{ sub.total_assessment
                                                            }} assessment taken
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                </div>
                                <div class="row" v-else>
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

                            <div class="" v-for="(week, ind) in weeks" :key="ind" >
                                <!-- @click="selectWeek(week.id)" -->
                                <inertia-link :href="'/digital_class/student_lesson_note/attempt/' + week.id">

                                    <div style=" background-color: #D6DBD4;"
                                        class="mb-1 mx-2 text-center" :class="{ 'selected-week': week.id === selectedWeekId }">
                                        <span class="btn"
                                            style="font-weight: 700; font-size: 13px;">
                                            {{ week.week_name }} Assessment
                                            <span v-if="week.id === selectedWeekId">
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
    props: {
        termId: String,
        userId: String,
        progCode: String,
        className: String,
        // analytics: Array
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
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
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            lessonNotes: [],
            weeks: [],
            selectedWeekId: null,
            // user_id: this.$page.props.auth.user.id,
            // week_id: this.$page.props.active_week.week_id,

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


        // selectWeek(weekId) {
        //     this.loading = true;
        //     // this.selectedWeekId = weekId;
        //     this.lessonNotes = [];
        //     axios.get(`/digital_class/student_lesson_note/lesson_note/${weekId}`)
        //         .then(response => {
        //             // const { scheme_of_work, quiz_counts } = response.data;

        //             // Assign them to your component data
        //             this.lessonNotes = response.data;
        //         })
        //         .catch(error => {
        //             console.error('Error fetching subjects and topics: ' + error);
        //             this.loading = true;
        //         })
        //         .finally(() => (this.loading = false));
        // },

        getSubject() {
            this.loading = true;
            // this.selectedWeekId = weekId;
            this.lessonNotes = [];
            axios.get(`/lesson_note/student_lesson_note/lesson_note`)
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
        


        loadWeeks() {
            this.loading = true;
            axios.get('/lesson_note/student_lesson_note/weeks')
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

    },
    mounted() {
        this.getSubject()
        this.loadWeeks()
        console.log(this.progCode, 444);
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
}</style>