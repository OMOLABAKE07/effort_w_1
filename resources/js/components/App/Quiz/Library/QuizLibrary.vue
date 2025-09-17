<template>
    <div>
        <div class="main-card mb-4 card">
            <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-calculator icon-gradient bg-primary"></i>Quiz Bank &nbsp;
                <b-badge href="#" variant="primary" id="quizLibrary" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'quizLibrary'" :placement="'right'" title="Quiz Bank" triggers="hover focus"
                    :content="'Manage Quizzes here '">
                </b-popover>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                    v-if="userHasPermission('quiz.admin.create.library')">
                    <button class="btn btn-alternate mr-3" @click="$bvModal.show('createName')">
                        <i class="pe-7s-plus"></i> Create New Quiz
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important">
                    <div class="col-md-3">
                        <div class="card mb-3 widget-content" style="height: 80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Total</div>
                                    <div class="widget-subheading">Quiz</div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-success">
                                        <span> {{ filteredQuiz.length }} </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3 widget-content" style="height: 80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Average</div>
                                    <div class="widget-subheading">Participation</div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span v-if="filteredQuiz.length > 0">{{
                                            averageParticipation
                                            }}</span>
                                        <span v-else>0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3 widget-content" style="height: 80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Average</div>
                                    <div class="widget-subheading">Quiz / Category</div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span v-if="filteredQuiz.length > 0">{{ quizCat }}</span>
                                        <span v-else>0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3 widget-content" style="height: 80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Average Ratings</div>
                                    <div>
                                        <rate :length="5" :value="stats.averageRate" :readonly="true"
                                            class="ratingstyle" />
                                    </div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span v-if="filteredQuiz.length > 0">{{ avr }}</span>
                                        <span v-else>0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-4 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Session</span>
                                </div>
                                <select class="form-control custom-select" v-model="filter.stid">
                                    <option v-for="st in sesterm" :value="st.id" :key="st.id">
                                        {{ st.session.sesname + " " + st.term.term_name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Category</span>
                                </div>
                                <select class="form-control custom-select" v-model="filter.cid" required>
                                    <option value="">-- All Category --</option>
                                    <option v-for="(c, index) in categories" :key="index" :value="c.id">
                                        {{ c.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Name Filter</span>
                                </div>
                                <input type="text" v-model="filter.search" v-on:keyup.enter="searchData" placeholder
                                    class="form-control" />
                            </div>
                        </div>
                    </div>
                    <br /><br />
                    <div>
                        <div class="row" v-if="filteredQuiz.length > 0">
                            <div class="col-md-12">
                                <div class="text-right">
                                    <button class="btn btn-dark mb-3" @click="submitQuizScores">
                                        Submit Pending Quiz Scores
                                    </button>
                                </div>
                                <table
                                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>No. of Questions</th>
                                            <th>Stat.</th>
                                            <th v-if="showCreatedBy">Created By</th>
                                            <th>Rating</th>
                                            <th>Enable Report</th>
                                            <th>Applicable To</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(quiz, index) in filteredQuiz" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ quiz.title }}</td>
                                            <td>{{ quiz.category.name }}</td>
                                            <td>{{ quiz.questions.length }}</td>
                                            <td>
                                                Participated: {{ quiz.quiz_duration.length }}
                                                <br />Participant: {{ quiz.students }}
                                            </td>
                                            <td v-if="showCreatedBy">
                                                {{
                                                quiz.user == null
                                                ? "-"
                                                : quiz.user.lname + " " + quiz.user.fname
                                                }}
                                            </td>
                                            <td>
                                                <rate :length="5" :value="quiz.avgRating" :readonly="true"
                                                    class="ratingstyle" />
                                            </td>
                                            <td>
                                                <div class="ml-1 badge badge-pill badge-success badge-success" :class="{
                                                    'badge-success': quiz.view_report == 'yes',
                                                    'badge-info': quiz.view_report == 'no',
                                                }">
                                                    {{ quiz.view_report }}
                                                </div>
                                            </td>
                                            <!-- <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': quiz.enable_random == 'yes',
                                'badge-info': quiz.enable_random == 'no'}">
                            {{quiz.enable_random}}
                         </div>
                       </td> -->
                                            <td>
                                                <div class="ml-1 badge badge-pill badge-success badge-success" :class="{
                                                    'badge-success': quiz.applicable_to == 'returning',
                                                    'badge-info': quiz.applicable_to == 'staff',
                                                    'badge-warning':
                                                        quiz.applicable_to == 'prospective',
                                                }">
                                                    {{ quiz.applicable_to }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="ml-1 badge badge-pill badge-success badge-success" :class="{
                                                    'badge-success': quiz.status == 'active',
                                                    'badge-info': quiz.status == 'inactive',
                                                }">
                                                    <span v-if="quiz.status == 'active'"> LIVE</span>
                                                    <span v-if="quiz.status == 'inactive'">NOT LIVE</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
                                                        right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <button type="button" tabindex="0" class="dropdown-item" v-if="
                                                            quiz.status == 'inactive' &&
                                                            quiz.questions.length > 4 &&
                                                            userHasPermission('quiz.admin.create.library')
                                                        " @click="changeQuizStatus(quiz, 'active')">
                                                            <i
                                                                class="pe-7s-paper-plane icon-gradient bg-primary mr-2"></i>
                                                            <span>Set to Live</span>
                                                        </button>

                                                        <button type="button" tabindex="0" class="dropdown-item" v-if="
                                                            quiz.status == 'active' &&
                                                            userHasPermission('quiz.admin.create.library')
                                                        " @click="changeQuizStatus(quiz, 'inactive')">
                                                            <i
                                                                class="pe-7s-close-circle icon-gradient bg-danger mr-2"></i>
                                                            <span>Remove from Live</span>
                                                        </button>

                                                        <button type="button" tabindex="0" class="dropdown-item" v-if="
                                                            userHasPermission('quiz.admin.update.library')
                                                        " @click="
                                $bvModal.show('edit-quiz');
                            setCurrentQuiz(quiz);
                            ">
                                                            <i class="pe-7s-pen icon-gradient bg-primary mr-2"></i>
                                                            <span>Edit Quiz</span>
                                                        </button>

                                                        <inertia-link type="button" tabindex="0" class="dropdown-item"
                                                            v-if="
                                                                userHasPermission('quiz.admin.create.library')
                                                            " :href="'/quiz/admin/manage/' + quiz.id">
                                                            <i class="pe-7s-note icon-gradient bg-primary mr-2"></i>
                                                            <span>Manage Questions</span>
                                                        </inertia-link>

                                                        <button type="button" tabindex="0" class="dropdown-item" v-if="
                                                            userHasPermission('quiz.admin.update.library')
                                                        " @click="
                                $bvModal.show('import-selected-quiz');
                            setCurrentQuiz(quiz);
                            ">
                                                            <i class="pe-7s-pen icon-gradient bg-primary mr-2"></i>
                                                            <span>Import Quiz</span>
                                                        </button>
                                                        <button type="button" tabindex="0" class="dropdown-item"
                                                            v-if="userHasPermission('quiz.admin.update.library')"
                                                            @click="$bvModal.show('upload-questions'); setCurrentQuiz(quiz);">
                                                            <i class="pe-7s-upload icon-gradient bg-info mr-2"></i>
                                                            <span>Upload Questions</span>
                                                        </button>

                                                        <inertia-link type="button" tabindex="0" class="dropdown-item"
                                                            v-if="
                                                                quiz.quiz_duration.length > 0 &&
                                                                userHasPermission('quiz.admin.create.library')
                                                            " :href="'/quiz/admin/report/' +
                                quiz.id +
                                '/' +
                                filter.stid
                                ">
                                                            <i
                                                                class="pe-7s-news-paper icon-gradient bg-alternate mr-2"></i>
                                                            <span>View/Print Report</span>
                                                        </inertia-link>
                                                    </b-dropdown>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div v-else class="alert alert-info">
                            <center>NO RECORD</center>
                        </div>
                    </div>
                </div>
                <div v-if="quizzes.data != ''" class="card-footer">
                    <pagination :links="quizzes.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
            </div>
        </div>

        <!-- create quiz name  -->
        <b-modal id="createName" hide-footer size="xl" v-if="userHasPermission('quiz.admin.create.library')">
            <template v-slot:modal-title>
                Create New Quiz
                <b-badge href="#" variant="info" id="creatNameHelp" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'creatNameHelp'" :placement="'right'" title="Live Class" triggers="hover focus"
                    :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
                </b-popover>
            </template>
            <createName :my_modal="this.$bvModal" @quizCreated="showAdded" />
        </b-modal>

        <!-- Edit quiz Details  -->
        <b-modal id="edit-quiz" hide-footer size="xl" v-if="userHasPermission('quiz.admin.update.library')">
            <template v-slot:modal-title>
                Edit Quiz
                <b-badge href="#" variant="primary" id="editQuizHelp" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'editQuizHelp'" :placement="'right'" title="Update Quiz" triggers="hover focus"
                    :content="'Update Quiz details here'">
                </b-popover>
            </template>

            <createName :my_modal="this.$bvModal" @quizUpdated="showAdded" :quiz="currentQuiz" />
        </b-modal>

        <!-- Import quiz Details  -->
        <b-modal id="import-selected-quiz" hide-footer size="xl" v-if="userHasPermission('quiz.admin.update.library')">
            <template v-slot:modal-title>
                Import Quiz
                <b-badge href="#" variant="primary" id="editQuizHelp" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'editQuizHelp'" :placement="'right'" title="Import Quiz" triggers="hover focus"
                    :content="'Import Previous Quiz'">
                </b-popover>
            </template>

            <importSelectedQuiz :my_modal="this.$bvModal" @quizUpdated="showAdded" @ImportQuizUpdated="allquiz"
                :curr_quiz="currentQuiz" />
        </b-modal>

        <!-- Upload Questions Modal -->
        <b-modal id="upload-questions" hide-footer size="md" v-if="userHasPermission('quiz.admin.update.library')">
            <template v-slot:modal-title>
                Upload Questions
                <b-badge href="#" variant="info" id="uploadQuestionsHelp" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'uploadQuestionsHelp'" :placement="'right'" title="Upload Questions"
                    triggers="hover focus"
                    :content="'Download a template, fill it with questions, and upload it to add questions to the assessment.'"></b-popover>
            </template>
            <div class="main-card card">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <div class="card-body">
                    <div class="row mb-3">
                        <div v-if="errors.length" class="alert alert-danger alert-dismissible col-md-12">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <ul>
                                <li v-for="err in errors" :key="err.error">{{ err.error }}</li>
                            </ul>
                        </div>
                        <div class="col-12 text-center">
                            <h4>Step 1</h4>
                        </div>
                        <div class="col-md-12 mt-4">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Quiz Style</span>
                                </div>
                                <select class="form-control custom-select" v-model="uploadForm.quizStyleId" required>
                                    <option value="">--Select Quiz Style--</option>
                                    <option v-for="style in quizStyles" :key="style.id" :value="style.id">
                                        {{ style.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center mt-3 pt-2 pb-2">
                        <div class="col-sm-6 pt-2" style="border-right:2px solid #7db117">
                            <h4 class="mb-2">Step 2</h4>
                            <button class="btn btn-success mt-2" :disabled="!uploadForm.quizStyleId"
                                @click="downloadExcel">
                                <i class="fa fa-download mr-2"></i>Download Sample
                            </button>
                        </div>
                        <div class="col-sm-6 pt-2 pb-2">
                            <div class="custom-file" style="display:none !important">
                                <input type="file" class="custom-file-input" id="inputGroupFile01"
                                    aria-describedby="inputGroupFileAddon01" @change="onFileChange" accept=".xls,.xlsx"
                                    ref="myFile">
                                <label class="custom-file-label" for="inputGroupFile01"></label>
                            </div>
                            <h4 class="mb-2">Step 3</h4>
                            <button class="btn btn-info mt-2" @click="selectFile"><i
                                    class="fa fa-upload mr-2"></i>Upload Document</button>
                            <p style="margin-bottom: 2px !important">{{ fileName }}</p>
                            <p class="text-danger text-small"
                                v-if="fileName && !['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'].includes(fileExt)">
                                *Only Excel (.xls or .xlsx) files are allowed
                            </p>
                        </div>
                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"
                        :disabled="!fileName || !['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'].includes(fileExt) || !uploadForm.quizStyleId"
                        @click="uploadExcel">
                        Upload
                    </button>
                </div>
            </div>
        </b-modal>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import rate from "vue-rate";
import toastr from "toastr";
import "vue-rate/dist/vue-rate.css";
import createName from "@/components/App/Quiz/Create/CreateName";
import importSelectedQuiz from "@/components/App/Quiz/Create/ImportSelectedQuiz";
import Vue from "vue";
Vue.use(rate);
import Pagination from "@/AppLayouts/Components/Pagination.vue";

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
    components: {
        VueElementLoading,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
        createName,
        importSelectedQuiz,
    },
    data() {
        return {
            Loading: false,
            quizzes: { data: [] },
            categories: [],
            sesterm: [],
            stats: {},
            averageParticipation: 0,
            avr: 0,
            quizCat: 0,
            filter: {
                cid: "",
                stid: "",
                search: "",
                subj_id: "",
            },
            currentPg: "",
            currentQuiz: {},
            showCreatedBy: false,
            subjects: {},
            quizStyles: [],
            uploadForm: {
                quizId: null,
                quizStyleId: null,
                file: null,
                subSchoolId: this.quiz?.sub_school_id || this.$cookies.get("current_sub_school"),
            },
            fileName: "",
            fileExt: "",
            errors: [],
            loading: false,
        };
    },
    methods: {
        allquiz(filters = null, url = false) {
            this.Loading = true;
            let uri = url ? url : "/quiz/admin/all/quizzes";
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    // console.log(res.data.data)
                    this.quizzes = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getSubjects() {
            this.Loading = true;
            console.log(this.filter.cid);
            axios
                .post(this.$route("quiz.admin.get.subject", { categories_id: this.filter.cid, sessTerm_id: this.filter.stid }))
                .then((res) => {
                    this.subjects = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getAllCategories() {
            this.Loading = true;
            axios
                .get("/quiz/admin/all/categories")
                .then((res) => {
                    this.categories = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        //get all session term
        getAllSesTerm() {
            this.Loading = true;
            axios
                .get(this.$route("sessionterm.get.all-ses-term"))
                .then((res) => {
                    this.sesterm = res.data.sesterm;
                    this.filter.stid = res.data.activeSesTerm.id;
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch Data ", "error");
                })
                .finally((er) => {
                    this.Loading = false;
                });
        },
        searchData() {
            this.allquiz(this.filter);
            this.Statistics(this.filter);
        },
        getNextPage(k) {
            this.allquiz(this.filter, k);
            this.currentPg = k;
        },
        showAdded() {
            this.allquiz(this.filter, this.currentPg);
        },

        setCurrentQuiz(quiz) {
            this.currentQuiz = quiz;
        },
        submitQuizScores() {
            this.$swal({
                icon: "warning",
                title: "Submit all pending quiz scores",
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    this.Loading = true;
                    axios
                        .post(this.$route("quiz.admin.submit_pending"), this.filter)
                        .then(() => {
                            toastr["success"](this.getMessage("SuccessMessage"), "Success");
                            this.allquiz(this.filter);
                        })
                        .catch((error) => {
                            this.$swal("Error", error, "error");
                            this.Loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.Loading = false;
                }
            });
        },
        //change style status
        changeQuizStatus(quiz, status) {
            this.Loading = true;
            this.$swal({
                icon: "warning",
                title: "Change Quiz Status",
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value && quiz.questions.length > 4) {
                    axios
                        .get(
                            "/quiz/admin/quiz/manage_status?id=" +
                            quiz.id +
                            "&status=" +
                            status
                        )
                        .then(() => {
                            toastr["success"](this.getMessage("SuccessMessage"), "Success");
                            this.allquiz(this.filter);
                        })
                        .catch((error) => {
                            this.$swal("Error", error, "error");
                            this.Loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.Loading = false;
                }
            });
        },
        Statistics(filters = null, url = false) {
            this.Loading = true;
            let uri = url ? url : "/quiz/admin/get/stats";
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.stats = res.data;
                    this.avr = Math.floor(this.stats.averageRate);
                    this.averageParticipation = Math.ceil(
                        this.stats.averageParticipation
                    );
                    this.quizCat = Math.round(this.stats.quizCat);
                    // Number(res.data);
                    // console.log(typeof this.stats.averageRate);
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getQuizStyles() {
            this.loading = true;
            this.errors = [];
            let url = this.$route("quiz.admin.settings.get.style");
            axios
                .get(url)
                .then((res) => {
                    this.quizStyles = res.data
                        .filter(style => style && typeof style.name === 'string' && style.status === 'active')
                        .map(style => ({
                            id: style.id,
                            name: style.name
                        }));
                    if (!this.quizStyles.length) {
                        this.errors = [{ error: "No active quiz styles available for this sub-school" }];
                        toastr.error("No active quiz styles available", "Error");
                    }
                })
                .catch((err) => {
                    console.error("Error fetching quiz styles:", err.response || err);
                    this.errors = [{ error: err.response?.data?.message || "Unable to fetch quiz styles" }];
                    toastr.error("Unable to fetch quiz styles", "Error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        setCurrentQuiz(quiz) {
            this.currentQuiz = quiz;
            this.uploadForm.quizId = quiz.id;
            this.uploadForm.subSchoolId = quiz.sub_school_id || this.$cookies.get("current_sub_school") || 1; // Update subSchoolId
            this.resetUploadForm();
            this.getQuizStyles();
        },
        resetUploadForm() {
            this.uploadForm = {
                quizId: this.currentQuiz.id,
                quizStyleId: null,
                file: null,
                subSchoolId: this.quiz?.sub_school_id || this.currentQuiz?.sub_school_id || this.$cookies.get("current_sub_school"),
            };
            this.fileName = "";
            this.fileExt = "";
            this.errors = [];
            this.loading = false;
            if (this.$refs.myFile) {
                this.$refs.myFile.value = "";
            }
        },
        selectFile() {
            this.$refs.myFile.click();
        },
        onFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.fileName = file.name;
                this.fileExt = file.type;
                this.uploadForm.file = file;
                const validExtensions = ['.xls', '.xlsx'];
                const fileExtension = file.name.split('.').pop().toLowerCase();
                if (!validExtensions.includes(`.${fileExtension}`)) {
                    this.errors = [{ error: 'Only Excel (.xls or .xlsx) files are allowed' }];
                } else {
                    this.errors = [];
                }
            } else {
                this.resetUploadForm();
            }
        },
        downloadExcel() {
            if (!this.uploadForm.quizStyleId) {
                this.errors = [{ error: "Please select a quiz style" }];
                toastr.error("Please select a quiz style", "Error");
                return;
            }
            if (!this.uploadForm.subSchoolId) {
                this.errors = [{ error: "Sub-school ID is missing. Please select a sub-school." }];
                toastr.error("Sub-school ID is missing. Please select a sub-school.", "Error");
                return;
            }
            this.loading = true;
            this.errors = [];
            const params = {
                quiz_id: this.uploadForm.quizId,
                quiz_style_id: this.uploadForm.quizStyleId,
                session_term_id: this.filter.stid,
                category_id: this.filter.cid,
                subject_id: this.filter.subj_id,
                sub_school_id: this.uploadForm.subSchoolId,
            };

            axios
                .get("/quiz/admin/download-template", { params, responseType: "blob" })
                .then((response) => {
                    const styleName = this.quizStyles.find(s => s.id == this.uploadForm.quizStyleId)?.name || 'template';
                    const url = window.URL.createObjectURL(new Blob([response.data]));
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute("download", `${styleName.toLowerCase().replace(/\s+/g, '-')}.xls`);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    toastr["success"]("Template downloaded successfully", "Success");
                })
                .catch((error) => {
                    this.errors = [{ error: error.response?.data?.message || "Failed to download template" }];
                    toastr.error("Failed to download template", "Error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        uploadExcel() {
            if (!this.uploadForm.file || this.errors.length > 0 || !this.uploadForm.quizStyleId) {
                if (!this.errors.length) {
                    this.errors = [{ error: 'Please select a valid Excel (.xls or .xlsx) file and quiz style' }];
                }
                toastr.error(this.errors[0].error, 'Error');
                return;
            }

            this.loading = true;
            this.errors = [];

            const formData = new FormData();
            formData.append('file', this.uploadForm.file);
            formData.append('quiz_id', this.uploadForm.quizId);
            formData.append('quiz_style_id', this.uploadForm.quizStyleId);
            formData.append('session_term_id', this.filter.stid || '');
            formData.append('category_id', this.filter.cid || '');
            formData.append('subject_id', this.filter.subj_id || '');
            formData.append('sub_school_id', this.uploadForm.subSchoolId);

            axios.post('/quiz/admin/upload-questions', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
                .then(response => {
                    toastr.success(response.data.message, 'Success');
                    this.$bvModal.hide('upload-questions');
                    this.resetUploadForm();
                    this.allquiz(this.filter);
                })
                .catch(error => {
                    const errorMsg = error.response?.data?.message || 'Failed to upload questions';
                    this.errors = [{ error: errorMsg }];
                    toastr.error(errorMsg, 'Error');
                    console.error('Upload error:', error.response?.data || error);
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        closeMe() {
            this.$bvModal.hide("upload-questions");
            this.resetUploadForm();
        },
    },
    watch: {
        "filter.cid": function () {
            this.allquiz(this.filter);
            this.Statistics(this.filter);
            this.getAllCategories();
            this.getSubjects(this.filters);

        },
        "filter.stid": function () {
            this.allquiz(this.filter);
            this.Statistics(this.filter);
            this.getAllCategories();
            this.getSubjects(this.filters);
        },
        "filter.subj_id": function () {
            // console.log(this.filter, 44);
            this.allquiz(this.filter);
            this.Statistics(this.filter);
            this.getAllCategories();


        },
    },
    mounted() {
        this.getAllCategories();
        this.getAllSesTerm();
        this.getSubjects(this.filters);
        this.allquiz();
        this.getQuizStyles();
        if (this.$page.auth.roles.length) {
            this.showCreatedBy = this.$page.auth.roles.includes("admin");
        }
    },
    computed: {
        filteredQuiz: function () {
            return this.quizzes.data.filter((quiz) => {
                return quiz.title.toLowerCase().match(this.filter.search.toLowerCase());
            });
        },
    },
};
</script>

<style scoped>
.ratingstyle .Rate__star {
    padding: 0 !important;
}
</style>
