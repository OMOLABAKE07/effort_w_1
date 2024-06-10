<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title
                :heading="heading"
                :subheading="subheading"
                :icon="icon"
            ></page-title>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="$route('home')"
                            >Dashboard</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Recorded Class
                    </li>
                </ol>
            </nav>

            <div
                class="main-card mb-3 card shadow"
                v-if="userHasPermission('recorded.view')"
            >
                <VueElementLoading
                    :active="Loading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
                <div class="card-header">
                    <i
                        class="header-icon pe-7s-display1 icon-gradient bg-primary"
                    ></i
                    >Recorded Class &nbsp;
                    <b-badge href="#" variant="primary" id="classManager" pill
                        ><i class="fa fa-question" aria-hidden="true"></i
                    ></b-badge>
                    <b-popover
                        :target="'classManager'"
                        :placement="'right'"
                        title="Recorded Class"
                        triggers="hover focus"
                        :content="'Here subject teacher can upload their recorded lesson here based on the subject assigned to him/her while student join, listen and rate it at their end.'"
                    >
                    </b-popover>
                    <div class="btn-actions-pane-right">
                        <button
                            v-if="userHasPermission('recorded.settings')"
                            class="btn btn-md btn-primary float-right"
                            type="button"
                            @click="$bvModal.show('setup')"
                        >
                            <i
                                class="fa fa-sliders mr-2"
                                aria-hidden="true"
                            ></i>
                            <span>Setup</span>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div
                        class="row mb-4"
                        style="border-bottom: 1px solid #dddddd !important"
                        v-if="userHasPermission('recorded.settings')"
                    >
                        <div class="col-md-3">
                            <div
                                class="card mb-3 widget-content"
                                style="height: 80px"
                            >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">
                                            Students
                                        </div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-primary"
                                        >
                                            <span>
                                                {{ stat.totalStudents }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div
                                class="card mb-3 widget-content"
                                style="height: 80px"
                            >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">
                                            Avg. Number of Students Participated
                                        </div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-primary"
                                        >
                                            <span>{{ stat.avgJoined }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" v-if="rating == true">
                            <div
                                class="card mb-3 widget-content"
                                style="height: 80px"
                            >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">
                                            Week Ratings
                                        </div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-primary"
                                        >
                                            <span>{{ stat.totalRate }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" v-if="rating == true">
                            <div class="card mb-3 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">
                                            Average Rating
                                        </div>
                                        <rate
                                            :length="5"
                                            :value="stat.avgRating"
                                            :readonly="true"
                                        />
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-primary"
                                        >
                                            <span> {{ stat.avgRating }} </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <SelectSTClassSubject
                        :module="'Recorded Videos'"
                        @classSubjectSelected="setSelected"
                    />
                    <table
                        class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                    >
                        <thead>
                            <th>Week</th>
                            <th>Teacher's Fullname</th>
                            <th>Topic</th>
                            <th
                                v-if="
                                    userHasPermission('recorded.settings') ||
                                    userHasPermission('elearning.add.content')
                                "
                            >
                                Stat.
                            </th>
                            <th v-if="rating == true">Rating</th>
                            <th>Approval Status</th>
                            <th width="8%">Action</th>
                        </thead>
                        <tbody>
                            <tr v-for="ls in lessons" :key="ls.id">
                                <td>Week {{ ls.week_id }}</td>
                                <td>
                                    <div v-if="ls.fname != null">
                                        {{ ls.lname + " " + ls.fname }}
                                    </div>
                                    <div v-else>-</div>
                                </td>
                                <td>
                                    {{ ls.topic }}
                                </td>
                                <td
                                    v-if="
                                        userHasPermission(
                                            'recorded.settings'
                                        ) ||
                                        userHasPermission(
                                            'elearning.add.content'
                                        )
                                    "
                                >
                                    Student:
                                    <b>
                                        {{ ls.studentJoined }} of
                                        {{ stat.totalStudents }}
                                    </b>
                                    <br />
                                    Material:
                                    <b v-if="ls.video">
                                        {{ ls.videoLength }} of 5
                                    </b>
                                    <b v-else> 0 of 5 </b> <br />
                                    <!-- Text Material: <b v-if="ls.video"> {{ls.videoLength}} of 5 </b> <b v-else> 0 of 5 </b> -->
                                </td>
                                <td v-if="rating == true">
                                    <rate
                                        :length="5"
                                        :value="
                                            ls.avgRating == null
                                                ? 0
                                                : ls.avgRating
                                        "
                                        :readonly="true"
                                    />
                                </td>
                                <td>
                                    <div
                                        class="mb-2 mr-2 badge badge-pill"
                                        :class="{
                                            'badge-success':
                                                ls.lsstatus == 'active',
                                            'badge-danger':
                                                ls.lsstatus == 'inactive',
                                            'badge-warning':
                                                ls.lsstatus == null,
                                        }"
                                    >
                                        {{
                                            ls.lsstatus == null
                                                ? "inactive"
                                                : ls.lsstatus
                                        }}
                                    </div>
                                </td>
                                <td>
                                    <div
                                        class="btn-actions-pane-right text-capitalize actions-icon-btn"
                                    >
                                        <b-dropdown
                                            toggle-class="btn-icon btn-icon-only"
                                            variant="link"
                                            right
                                        >
                                            <span slot="button-content">
                                                <font-awesome-icon icon="th" />
                                            </span>
                                            <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                v-if="ls.content == null"
                                            >
                                                <i class="alert alert-info"
                                                    >No Content Added</i
                                                >
                                            </button>
                                            <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                @click="
                                                    $bvModal.show(
                                                        'add-content'
                                                    );
                                                    setCurrent(ls);
                                                "
                                                v-if="
                                                    ls.videoLength < 5 &&
                                                    userHasPermission(
                                                        'recorded.add.content'
                                                    )
                                                "
                                            >
                                                <i
                                                    class="pe-7s-plus icon-gradient bg-primary mr-2"
                                                ></i>
                                                Add New Content
                                            </button>
                                            <inertia-link
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                v-if="
                                                    ls.content != null &&
                                                    userHasPermission(
                                                        'recorded.manage.content'
                                                    )
                                                "
                                                :href="
                                                    '/recorded/content?st=' +
                                                    ls.staff_subject_id +
                                                    '&sow=' +
                                                    ls.scheme_of_work_id +
                                                    '&stid=' +
                                                    filter.selectedSesTerm +
                                                    '&sid=' +
                                                    filter.selectedSubject +
                                                    '&cid=' +
                                                    filter.selectedClass.split(
                                                        ', '
                                                    )[1]
                                                "
                                            >
                                                <i
                                                    class="pe-7s-plus icon-gradient bg-primary mr-2"
                                                ></i>
                                                View/Manage Content
                                            </inertia-link>
                                            <inertia-link
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                v-if="
                                                    ls.content != null &&
                                                    userHasPermission(
                                                        'recorded.join.class'
                                                    )
                                                "
                                                @click="studentJoined(ls)"
                                                :href="
                                                    '/recorded/classroom?st=' +
                                                    ls.staff_subject_id +
                                                    '&sow=' +
                                                    ls.scheme_of_work_id +
                                                    '&stid=' +
                                                    filter.selectedSesTerm +
                                                    '&sid=' +
                                                    filter.selectedSubject +
                                                    '&cid=' +
                                                    filter.selectedClass.split(
                                                        ', '
                                                    )[1]
                                                "
                                            >
                                                <i
                                                    class="pe-7s-right-arrow icon-gradient bg-primary mr-2"
                                                ></i>
                                                Join Class
                                            </inertia-link>
                                            <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                @click="
                                                    $bvModal.show(
                                                        'rate-lesson'
                                                    );
                                                    setCurrent(ls);
                                                "
                                                v-if="
                                                    $page.auth.user.student &&
                                                    ls.lsid != null &&
                                                    userHasPermission(
                                                        'recorded.rate'
                                                    )
                                                "
                                            >
                                                <i
                                                    class="pe-7s-star icon-gradient bg-primary mr-2"
                                                ></i>
                                                Rate Class
                                            </button>
                                            <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                v-if="
                                                    ls.lsstatus == 'inactive' &&
                                                    ls.lsid != null &&
                                                    userHasPermission(
                                                        'recorded.approve'
                                                    )
                                                "
                                                @click="
                                                    activateLesson(ls, 'active')
                                                "
                                            >
                                                <i
                                                    class="pe-7s-check icon-gradient bg-primary mr-2"
                                                ></i>
                                                Approve
                                            </button>
                                        </b-dropdown>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Edit payname bank modal  here -->
            <b-modal
                id="add-content"
                hide-footer
                v-if="userHasPermission('recorded.add.content')"
            >
                <template v-slot:modal-title>
                    Add Content
                    <b-badge href="#" variant="primary" id="editpayname" pill>
                        <i class="fa fa-question" aria-hidden="true"></i>
                    </b-badge>
                </template>
                <b-popover
                    :target="'editpayname'"
                    :placement="'right'"
                    title="Edit Payment Name"
                    triggers="hover focus"
                    :content="'Here allows you to edit/rename your school payment name. e.g. uniform Fee to gown fee.'"
                ></b-popover>

                <addContent
                    :my_modal="this.$bvModal"
                    :currentLesson="currentLesson"
                    @contentAdded="getLesson"
                />
            </b-modal>

            <!-- Edit payname bank modal  here -->
            <b-modal
                id="setup"
                hide-footer
                v-if="userHasPermission('recorded.settings')"
            >
                <template v-slot:modal-title>
                    Recorded Class
                    <b-badge href="#" variant="primary" id="setupinfo" pill>
                        <i class="fa fa-question" aria-hidden="true"></i>
                    </b-badge>
                </template>
                <b-popover
                    :target="'setupinfo'"
                    :placement="'right'"
                    title="Recorded Class"
                    triggers="hover focus"
                    :content="'Here, subject teacher switch the rating button to YES to allow student give their feedback.'"
                ></b-popover>

                <RecordedClass :my_modal="this.$bvModal" :value="rating" />
            </b-modal>

            <!-- Edit payname bank modal  here -->
            <b-modal
                id="rate-lesson"
                hide-footer
                v-if="userHasPermission('recorded.rate')"
            >
                <template v-slot:modal-title>
                    Rating
                    <b-badge href="#" variant="primary" id="rating" pill>
                        <i class="fa fa-question" aria-hidden="true"></i>
                    </b-badge>
                </template>
                <b-popover
                    :target="'rating'"
                    :placement="'right'"
                    title="Edit Payment Name"
                    triggers="hover focus"
                    :content="'Here allows you to edit/rename your school payment name. e.g. uniform Fee to gown fee.'"
                ></b-popover>

                <rateTeacher
                    :my_modal="this.$bvModal"
                    :lesson="currentLesson"
                    @lessonRated="getLesson()"
                />
            </b-modal>
        </div>
    </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import addContent from "./AddContent";
import RecordedClass from "./RecordedClassSetup";
import rateTeacher from "./RateTeacher";
import SelectSTClassSubject from "@/components/App/E-Learning/SelectSTClassSubject";

import Trend from "vuetrend";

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
import Vue from "vue";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
Vue.use(rate);

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    props: {},
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        addContent,
        RecordedClass,
        rateTeacher,
        SelectSTClassSubject,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Recorded Class",
            subheading: "Recorded Class",
            icon: "vsm-icon pe-7s-display1",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            Loading: false,
            subschid: this.$cookies.get("current_sub_school"),
            filter: {},
            currentLesson: "",
            lessons: [],
            rating: false,
            stat: {},
        };
    },
    metaInfo() {
        return {
            title: "E-Learning - Wedu",
        };
    },

    methods: {
        setCurrent(data) {
            this.currentLesson = data;
        },
        setSelected(data) {
            this.filter = data;
            this.getLesson();
        },

        getLesson() {
            this.Loading = true;
            let uri = "/recorded/get/lesson";
            axios
                .post(uri, this.filter)
                .then((res) => {
                    this.Loading = false;
                    this.lessons = res.data.lessons;
                    this.stat = res.data.stat;
                    this.lessons.forEach((ls) => {
                        if (ls.content != null) {
                            ls.content = JSON.parse(ls.content);
                            ls.video = ls.content.video;
                            ls.videoLength = ls.content.video.length;
                        } else {
                            ls.videoLength = 0;
                        }
                    });
                })
                .catch((err) => {
                    this.Loading = false;
                    swal("Error", "Unable to fetch Data", "error");
                });
        },
        // Method Payment Name module status
        activateLesson(ls, status) {
            this.$swal({
                icon: "warning",
                title: "Approve Lesson Note",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.Loading = true;
                    axios
                        .get(
                            "/recorded/activate?id=" +
                                ls.lsid +
                                "&status=" +
                                status
                        )
                        .then((data) => {
                            toastr["success"](
                                this.getMessage("SuccessMessage"),
                                "Success"
                            );
                            this.getLesson();
                        })
                        .catch((error) => {
                            this.$swal(
                                "Error",
                                this.getMessage("failedMessage"),
                                "error"
                            );
                            this.Loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
        },
        studentJoined(data) {
            if (this.$page.auth.user.student) {
                let uri = "/recorded/student/joined";
                axios.post(uri, data).then((res) => {});
            }
        },
    },
    mounted: function () {},
    beforeCreate: function () {
        let uri = "/recorded/settings";
        axios.get(uri).then((res) => {
            if (res.data != 0) {
                var arr = JSON.parse(res.data.settings);
                this.rating = arr["rating"];
            }
        });
    },
};
</script>
<style scoped></style>
