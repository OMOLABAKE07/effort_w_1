<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    Scheme of Work for
                    <!-- <span v-if="selectedTerm && selectedClass && selectedProg && selectedSubj"
                        class="ml-1 font-weight-bold">
                        {{ selectedTerm[0].session_name }}
                        {{ selectedTerm[0].term_name }}
                        {{ selectedProg[0].name }} -
                        {{ selectedSubj[0].subject_name }}
                    </span> -->
                </div>
                <div class="btn-actions-pane-right mr-2" @click="AddMultipleSchemeOfWork">
                    <!-- v-if="allDropdownsFilled" -->

                    <button class="btn btn-sm btn-primary btn-block">
                        Add Scheme Of Work
                    </button>
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessTermId">
                                <option value="">-- Select Term --</option>
                                <option>
                                    <!-- v-for="term in sesTermAll" :key="term.id" :value="term.id" -->
                                    <!-- {{ term.term_name }} -->
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Programme</span>
                            </div>
                            <!-- v-model="filter.progId" -->
                            <!-- @change="getClasses(filter.progId)" -->
                            <select class="form-control custom-select">
                                <option value="">--Select Programme--</option>
                                <option>
                                    <!-- v-for="prog in school_programmes" :key="prog.id" :value="prog.id" -->
                                    <!-- {{ prog.name }} -->
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <!-- <span class="input-group-text" v-if="getClassesLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span> -->
                                <!-- v-else -->
                                <span class="input-group-text">Class</span>
                            </div>
                            <!-- v-model="filter.classDescId" -->
                            <!-- @change="getSubject(filter.classDescId)" -->
                            <select class="form-control custom-select">
                                <option value="">-- Select Class --</option>
                                <option>
                                    <!-- v-for="class_desc in class_descriptions" :key="class_desc.id"
                                    :value="class_desc.id"
                                    {{ class_desc.name }} -->
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <!-- <span class="input-group-text" v-if="getSubjectLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span> -->
                                <!-- v-else -->
                                <span class="input-group-text">Subject</span>
                            </div>
                            <!-- v-model="filter.subjectId" -->
                            <select class="form-control custom-select">
                                <option value="">-- Select Subject --</option>
                                <option>
                                    <!-- v-for="subj in subjects" :key="subj.subject_id" :value="subj.subject_id"
                                    {{ subj.subject_name }} -->
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1 mb-2 d-flex align-items-center">
                        <button class="btn btn-sm btn-alternate btn-block">
                            <!-- @click="fetchScheme" -->
                            FETCH
                        </button>
                    </div>
                </div>
                <br />
                <!-- <div class="alert alert-warning text-center" v-if="!filter.sessTermId ||
            !filter.progId ||
            !filter.subjectId ||
            !filter.classDescId
            ">
                    <i class="fas fa-info-circle"></i>
                    <b>Select all filters to fetch scheme of work</b>
                </div> -->
                <!-- v-else -->
                <div class="scroll-area-lg" style="overflow-x: scroll !important; height: 1000px">
                    <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
                    <!-- v-if="groupedScheme.length != ''" -->
                    <div class="mb-3 card card-body shadow-none table-responsive-lg">
                        <table
                            class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <!-- <th width="5%" rowspan="2">#</th> -->
                                    <th width="1%" rowspan="2">Week</th>
                                    <!-- <th width="1%" rowspan="2">Period</th> -->
                                    <th width="3%" rowspan="2">Topic</th>
                                    <th width="3%" rowspan="2">Subtopic</th>
                                    <!-- <th width="3%" rowspan="2">Starter</th> -->
                                    <th width="3%" rowspan="2">Learning Objectives</th>
                                    <!-- <th width="1%" class="text-center" colspan="2">Activities</th> -->
                                    <!-- <th width="4%" rowspan="2">Practical Approach</th> -->
                                    <!-- <th width="7%" rowspan="2">Evaluation /Assessment</th> -->
                                    <!-- <th width="8%" rowspan="2">
                    Instructional Resources And References
                  </th>
                  <th width="4%" rowspan="2">Teaching Note</th> -->
                                    <th width="1%" rowspan="2">Resource Links</th>
                                    <th width="1%" rowspan="2">Content Uploaded</th>
                                    <th width="0.2%" rowspan="2">Action</th>
                                </tr>
                                <!-- <tr>
                  <th width="5%">Teacher's Activivty</th>
                  <th width="5%">Learner's Activivty</th>
                </tr> -->
                            </thead>

                            <tbody>
                                <template>
                                    <!-- v-for="(week, i) in groupedScheme" -->
                                    <tr>
                                        <!-- v-if="i == 0 ||
                                        week.week_name !== groupedScheme[i - 1].week_name ||
                                        week.topic_reference_id !==
                                        groupedScheme[i - 1].topic_reference_id
                                        " :key="i" -->
                                        <td>
                                            <!-- v-if="i == 0 ||
                                            week.week_name !== groupedScheme[i - 1].week_name
                                            " -->
                                            <!-- {{ week.week_name }} -->
                                            Week 1
                                        </td>
                                        <!-- <td> -->
                                        <!-- v-else -->
                                        <!-- </td> -->


                                        <td>
                                            <div class="d-flex">
                                                <!-- v-if="week.topic != null" -->
                                                <span>
                                                    <!-- {{ week.topic }} -->
                                                    Mastering the Art Of Discipline
                                                </span>
                                                <span class="ml-2">
                                                    <!-- v-if="userHasPermission(
                                                    'digital_class.scheme_of_work.edit'
                                                    )
                                                    " -->
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo"
                                                        style="cursor: pointer; font-size: 20px;"
                                                        @click="editModal2();">
                                                        <!-- 
                                                        setCurrent(week);
                                                        setCurrentEditTopic(filter);
                                                        " -->
                                                    </i>
                                                </span>
                                            </div>
                                            <div>
                                                <!-- v-else -->
                                            </div>

                                        </td>
                                        <td>
                                            <!-- {{ week.subtopic }} -->
                                            Having a firm resolve
                                        </td>
                                        <td>
                                            <!-- {{ week.learning_objective }} -->
                                            Wake Up At Odd Hours
                                        </td>

                                        <td>
                                            <!-- {{ week.resource_links }} -->
                                            www.breakthatlimit.com
                                        </td>
                                        <td>
                                            <span class="ml-2">
                                                <!-- v-if="week.lesson_note_upload == 'true'" -->
                                                ✔️</span>
                                        </td>
                                        <td>
                                            <div
                                                class="btn-actions-pane-right text-center text-capitalize actions-icon-btn">
                                                <!-- v-if="week.subtopic != null" -->
                                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                    <span slot="button-content">
                                                        <font-awesome-icon icon="th" />
                                                    </span>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            @click="viewMoreModal();">
                                                            <!-- 
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i
                                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2 mt-2">
                                                                <!-- v-if="week.subtopic !== ''" -->
                                                            </i>
                                                            <span>View More</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            @click="editModal();">
                                                            <!-- setCurrent(week); " v-if="
                                                            userHasPermission( 'digital_class.scheme_of_work.edit' ) " -->
                                                            <i class=" pe-7s-note icon-gradient bg-happy-itmeo
                                                            mr-2"></i>
                                                            <span>Edit Content</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            @click="addMoreSubtopic();">
                                                            <!-- setCurrent(week)" -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Add Subtopic</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            @click="deleteContent();">
                                                            <!-- 
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Delete Content</span>
                                                        </button>
                                                    </div>

                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            @click="deleteTopic();">

                                                            <!-- 
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Delete Topic</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item" @click="
            $bvModal.show('add-content');">
                                                            <!-- 
                                                            setCurrent(week);
                                                            " -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Upload Lesson Note</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            @click="deleteLessonNote();">
                                                            <!-- v-if=" week.lesson_note_upload=='true'" 
                                                            " -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Delete Lesson Note</span>
                                                        </button>
                                                    </div>

                                                    <div>
                                                        <inertia-link type="button" tabindex="0" class="dropdown-item"
                                                            target="_blank">
                                                            <!-- :href="`/digital_class/lesson_note/view_content?id=${week.id}`" -->

                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>View Lesson Note Content</span>
                                                        </inertia-link>
                                                    </div>
                                                </b-dropdown>
                                            </div>
                                            <!-- <div> -->
                                            <!-- v-if="week.topic == null" -->
                                            <!-- <button class="btn btn-sm btn-alternate btn-block"> -->
                                            <!-- v-if="$page.props.auth.user.user_type.id == 1" @click="setTopic();
                                                    setCurrent(week);
                                                    " -->
                                            <!-- set Topic</button> -->
                                            <!-- </div> -->
                                        </td>
                                    </tr>
                                    <tr>
                                        <!-- v-else :key="'week' + i" -->
                                        <td>Week 2</td>
                                        <td>Fundamental Analysis</td>


                                        <td>
                                            <!-- {{ week.subtopic }} -->
                                            Geo-political News
                                        </td>
                                        <td>
                                            <!-- {{ week.learning_objective }} -->
                                            Extracting Vital Information From News Event Reports
                                        </td>

                                        <td>
                                            <!-- {{ week.resource_links }} -->
                                            www.hhhl.com
                                        </td>
                                        <td>
                                            <span class="ml-2">
                                                <!-- v-if="week.lesson_note_upload == 'true'" -->
                                                ✔️</span>
                                        </td>
                                        <td>
                                            <div
                                                class="btn-actions-pane-right text-center text-capitalize actions-icon-btn">
                                                <!-- v-if="week.subtopic != null" -->
                                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                    <span slot="button-content">
                                                        <font-awesome-icon icon="th" />
                                                    </span>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- @click="
                                                            viewMoreModal();
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i
                                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2 mt-2">
                                                                <!-- v-if="week.subtopic !== ''" -->
                                                            </i>
                                                            <span>View More</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- @click="
                                                            editModal();
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i
                                                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2 mt-2">
                                                                <!-- v-if="week.subtopic !== ''" -->
                                                            </i>
                                                            <span>Edit Content</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- @click="addMoreSubtopic(), setCurrent(week)" -->

                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Add Subtopic</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- @click="
                                                            deleteContent(week.id, week);
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Delete Content</span>
                                                        </button>
                                                    </div>

                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- @click="
                                                            deleteTopic(week.id, week);
                                                            setCurrent(week);
                                                            " v-if="userHasPermission(
                                                            'digital_class.scheme_of_work.edit'
                                                            )
                                                            " -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Delete Topic</span>
                                                        </button>
                                                    </div>

                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- @click="
                                                            $bvModal.show('add-content');
                                                            setCurrent(week);
                                                            " -->

                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Upload Lesson Note</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button type="button" tabindex="0" class="dropdown-item">
                                                            <!-- v-if="week.lesson_note_upload == 'true'" @click="
                                                            deleteLessonNote(week.id);
                                                            " -->

                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>Delete Lesson Note</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <inertia-link type="button" tabindex="0" class="dropdown-item"
                                                            target="_blank">
                                                            <!-- :href="`/digital_class/lesson_note/view_content?id=${week.id}`" -->
                                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                            <span>View Lesson Note Content</span>
                                                        </inertia-link>
                                                    </div>
                                                </b-dropdown>
                                            </div>

                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <!-- v-else -->
                    <!-- <div class="alert alert-info text-center">No Record Found</div> -->
                </div>
            </div>
        </div>

        <!-- Update scheme of work modal  here -->
        <b-modal id="edit-scheme" size="xl" hide-footer>
            <template v-slot:modal-title>
                Edit for
                <!-- {{ selectedTerm[0].term_name }} - {{ selectedClass[0].name }}
                {{ selectedProg[0].name }} - {{ selectedSubj[0].subject_name }} -->
            </template>
            <EditScheme />
            <!-- :scheme="currentScheme" :filter="filter" @scheme-edited="getScheme(filter)" -->
        </b-modal>

        <b-modal id="edit-scheme-topic" hide-footer>
            <template v-slot:modal-title>
                Edit for
                <!-- {{ selectedTerm[0].term_name }} - {{ selectedClass[0].name }}
                {{ selectedProg[0].name }} - {{ selectedSubj[0].subject_name }} -->
            </template>
            <EditSchemeTopic />
            <!-- :scheme="currentScheme" :filter="filter" :scheme_term_all="sesTermAll"
            :scheme_prog_all="school_programmes" @get_scheme_class="getClasses()"
            :scheme_class_desc="class_descriptions" @scheme-edited="getScheme(filter)"
            :getClassesLoading="getClassesLoading" :class_descriptions="class_descriptions"
            :schemeWeeks="schemeWeeks" -->
        </b-modal>

        <b-modal id="add-multiple-scheme" size="xl" hide-footer>
            <template v-slot:modal-title>
                Scheme of work for
                <!-- {{ selectedSubj[0].subject_name }} -
                {{ selectedClass[0].name }} - {{ selectedProg[0].name }} -
                {{ selectedTerm[0].term_name }} -->
            </template>
            <AddScheme />
            <!-- :scheme="currentScheme" :filter="filter" @scheme-added="getScheme(filter)" -->
        </b-modal>

        <b-modal id="view-more-scheme" size="xl" hide-footer>
            <template v-slot:modal-title>
                View more for
                <!-- {{ selectedTerm[0].term_name }} -
                {{ selectedClass[0].name }} {{ selectedProg[0].name }} -
                {{ selectedSubj[0].subject_name }} -->
            </template>
            <ViewMoreScheme />
            <!-- :scheme="currentScheme" :filter="filter" @scheme-edited="getScheme(filter)" -->
        </b-modal>

        <b-modal id="add-content" hide-footer>
            <template v-slot:modal-title> Add Content </template>

            <addContent />
            <!-- :my_modal="this.$bvModal" :currentScheme="currentScheme" :filter="filter" -->
        </b-modal>

        <b-modal id="add-more-subtopic-scheme" size="xl" hide-footer>
            <template v-slot:modal-title>
                Add More SubTopic for

                <!-- {{ selectedSubj[0].subject_name }} -
                {{ selectedClass[0].name }} - {{ selectedProg[0].name }} -
                {{ selectedTerm[0].term_name }} -->
            </template>
            <AddSubTopic />
            <!-- :scheme="currentScheme" :filter="filter" @scheme-added="getScheme(filter)" -->
        </b-modal>


        <!-- <b-modal id="set-topic" size="xl" hide-footer>
            <template v-slot:modal-title>
                Set Topic for {{ selectedSubj[0].subject_name }} -
                {{ selectedClass[0].name }} - {{ selectedProg[0].name }} -
                {{ selectedTerm[0].term_name }}
            </template>
            <SetTopic :scheme="currentScheme" :getScheme="getScheme" @scheme-topic-set="getScheme"
                :my_modal="this.$bvModal" />
        </b-modal> -->
    </div>
</template>

<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import edit from '@/components/Agent/MyPlans/edit.vue';
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import AddScheme from "./Add-Scheme.vue";
import EditSchemeTopic from "./Edit-Scheme-Topic.vue";
import ViewMoreScheme from "./View-More-Scheme.vue";
import EditScheme from "./Edit-Scheme.vue";
import AddSubTopic from "./AddSubTopic.vue";
import addContent from "./AddContent";







import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode,

);

export default {
    components: {
        PageTitle,
        VuePerfectScrollbar,
        Pagination,
        "edit-plan": edit,
        "font-awesome-icon": FontAwesomeIcon,
        // viewPlan,
        Spinner,
        VueElementLoading,
        AddScheme,
        EditSchemeTopic,
        ViewMoreScheme,
        EditScheme,
        AddSubTopic,
        addContent

    },
    metaInfo() {
        return {
            title: "EDUTAMS - Plans Management"
        };
    },
    layout: (h, page) => h(Main, [page]),

    props: {
        plans: {},
    },

    data: function () {
        return {
            schemeLoading: false,

            PPloading: false,
            heading: "Scheme Of Work",
            subheading: "Manage scheme of work",
            icon: "pe-7s-plugin icon-gradient bg-tempting-azure",
            current_plan: null,
            filter: {},
            packages: {},
            plan_name: '',
            single_pack: '',
            search: ''
        };
    },
    filters: {
        toNumber(value) {
            return Number(value).toLocaleString();
        },
        getLimit(value) {
            var limit = JSON.parse(value);
            return limit.students_limit;
        },
    },
    methods: {

        AddMultipleSchemeOfWork() {
            this.$bvModal.show("add-multiple-scheme");
        },

        checkDropdownsFilled() {
            if (
                this.selectedTerm !== "" &&
                this.selectedProg !== "" &&
                this.selectedClass !== "" &&
                this.selectedSubj !== ""
            ) {
                this.allDropdownsFilled = true;
            } else {
                this.allDropdownsFilled = false;
            }
        },

        editModal2() {
            this.$bvModal.show("edit-scheme-topic");
        },

        viewMoreModal() {
            this.$bvModal.show("view-more-scheme");
        },

        editModal() {
            this.$bvModal.show("edit-scheme");
        },

        addMoreSubtopic() {
            this.$bvModal.show("add-more-subtopic-scheme");
        },

        deleteContent() {
            this.$swal({
                icon: "warning",
                title: `Delete Subtopic:`,
                text: "Are you sure you want to Perform this operation ? ",
                type: "warning",
                // position: "top-end",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    axios
                        .post(route("digital_class.scheme_of_work.delete_subtopic"), {
                            id: id,
                            topic_ref_id: data.topic_reference_id,
                        })
                        .then((res) => {
                            toastr.success("Subtopic Deleted Successfully");
                            this.fetchScheme();
                        })
                        .catch((err) => {
                            // this.$swal("Error", "Network Issue.Pls try again ", "error");
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },

        deleteTopic() {
            this.$swal({
                icon: "warning",
                title: `Delete Topic:`,
                text: "Are you sure you want to Perform this operation ? ",
                type: "warning",
                // position: "top-end",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    axios
                        .post(route("digital_class.scheme_of_work.delete_topic"), {
                            id: id,
                            topic_ref_id: data.topic_reference_id,
                        })
                        .then((res) => {
                            toastr.success("Topic Deleted Successfully");
                            this.fetchScheme();
                        })
                        .catch((err) => {
                            // this.$swal("Error", "Network Issue.Pls try again ", "error");
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },

        deleteLessonNote() {
            this.$swal({
                icon: "warning",
                title: `Delete Lesson Note`,
                text: "Are you sure you want to Perform this operation ? ",
                type: "warning",
                // position: "top-end",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.schemeLoading = true
                    axios
                        .post(route("digital_class.scheme_of_work.delete_lessonnote"), {
                            scheme_of_work_id: id,
                        })
                        .then((res) => {
                            toastr.success("Topic Deleted Successfully");
                            this.fetchScheme();
                        })
                        .catch((err) => {
                            // this.$swal("Error", "Network Issue.Pls try again ", "error");
                        })
                        .finally(() => {
                            this.schemeLoading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.schemeLoading = false;
                }
            });
        },

    },

    watch: {
        "filter.progId": function () {
            this.getClasses();
        },

        selectedTerm: "checkDropdownsFilled",
        selectedProg: "checkDropdownsFilled",
        selectedClass: "checkDropdownsFilled",
        selectedSubj: "checkDropdownsFilled",
    },

    mounted: function () {
        this.checkDropdownsFilled();

    },


};
</script>

<style scoped></style>
