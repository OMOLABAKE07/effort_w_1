<template>
    <div>
        <div class="col-sm-12 mt-2">
            <!-- <stats :statistics="stats" :key="componentKey"/> -->
        </div>
        <div class="card-hover-shadow-2x mb-3 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
                    Upload Results
                </div>
                <div class="btn-actions-pane-right actions-icon-btn">
                    <div v-if="settings &&
                        settings.result_upload_choice == 'combined_subject' &&
                        filter.sessTermId &&
                        filter.classDescId &&
                        filter.progId &&
                        userHasPermission('result.admin.upload.score')
                    ">
                        <button class="btn btn-info" @click="$bvModal.show('download-combined-subject')">
                            Download Bulk
                        </button>
                        <button class="btn btn-success ml-2" @click="$bvModal.show('upload-combined-subject')">
                            Upload Bulk
                        </button>
                    </div>
                    <div v-if="filter.sessTermId &&
                        filter.classDescId &&
                        filter.progId &&
                        userHasPermission('result.admin.setup')
                    ">
                        <button class="btn btn-warning text-white ml-2" @click="submitAllSubjectScores">
                            Submit All Scores
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div v-if="duplicates.length" class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">
                        &times;
                    </button>
                    <strong>Note:</strong> You have to upload CA score(s) for the
                    underlisted ({{ duplicates.length }}) Student(s) before you can upload
                    Exam scores
                    <ul class="mt-2">
                        <li v-for="student_details in duplicates" :key="student_details.id">
                            {{ student_details.duplicate }}
                        </li>
                    </ul>
                </div>
                <div class="row mb-3">
                    <div class="col-12" v-if="allocations.length">
                        <div class="alert alert-info">
                            Note! Should you not have Microsoft Excel version higher than 2013
                            install on your PC, you can also use the Open source WPS for
                            result sheet download and Editing click the button below to
                            download the latest WPS
                            <a href="https://www.wps.com"><button class="btn btn-primary ml-2">Download</button></a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session-Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessTermId"
                                @change="getSubjectTeacherAllocation()">
                                <option value="">-- Select Term --</option>
                                <option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
                                    {{
                                        ses_term.session.sesname + " - " + ses_term.term.term_name
                                    }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Programme</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.progId" @change="
                                getClasses();
                            searchSubjectAllocation();
                            ">
                                <option value="">-- Select Programme --</option>
                                <option v-for="prog in programmes" :key="prog.id" :value="prog.id">
                                    {{ prog.prog_name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getClassesLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>Class</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.classDescId" @change="
                                getSubject();
                            searchSubjectAllocation();
                            ">
                                <option value="">-- Select Class --</option>
                                <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                                    :value="class_desc.class_description_id">
                                    {{ class_desc.className }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getSubjectLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>Subject</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.subjectId"
                                @change="searchSubjectAllocation">
                                <option value="">-- Select Subject --</option>
                                <option v-for="subj in subjects" :key="subj.subject_id" :value="subj.subject_id">
                                    {{ subj.subject_name }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="scroll-area-lg" v-if="allocations.length && this.filter.progId != ''">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <tr>
                                <th width="3%">#</th>
                                <th>Session-Term</th>
                                <th>Programme</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th width="10%">Total Registered</th>
                                <th width="10%" v-for="ca in caType" :key="ca.display_name">
                                    {{ "Total " + ca.display_name }}
                                </th>
                                <th>Total Exam</th>
                                <th>Submission</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(allocation, index) in allocations" :key="allocation.id">
                                <td>
                                    {{ index + 1 }}
                                </td>
                                <td>
                                    {{ allocation.sesname + " - " + allocation.term_name }}
                                </td>
                                <td>
                                    {{ allocation.prog_name }}
                                </td>
                                <td>
                                    {{ allocation.className }}
                                </td>
                                <td>
                                    {{ allocation.subject_name }}
                                </td>
                                <td>
                                    {{ allocation.total_reg }}
                                </td>
                                <td v-for="(ca, index) in caType" :key="ca.display_name">
                                    {{ allocation.result | ca1Count(index) }}
                                </td>
                                <td>
                                    {{ allocation.exam_upload_count }}
                                </td>
                                <td>
                                    <span v-if="allocation.teacher_submit == 'yes'" class="ml-2">✔️</span>
                                </td>
                                <td>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                            <span slot="button-content">
                                                <font-awesome-icon icon="th" />
                                            </span>
                                            <div v-if="userHasPermission('result.admin.score.download') &&
                                                allocation.exam_upload_count < allocation.total_reg
                                            ">
                                                <button type="button" tabindex="0" class="dropdown-item" @click="
                                                    $bvModal.show('download-result');
                                                setCurrentAllocation(allocation);
                                                ">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Download Score Sheet</span>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('result.admin.score.download') &&
                                                allocation.exam_upload_count < allocation.total_reg">
                                                <button type="button" tabindex="0" class="dropdown-item"
                                                    @click="setCurrentAllocation(allocation); downloadCAExamExcel()">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>CA/Exam Scoresheet</span>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('result.admin.upload.score') &&
                                                allocation.exam_upload_count < allocation.total_reg
                                            ">
                                                <button type="button" tabindex="0" class="dropdown-item" @click="
                                                    $bvModal.show('upload-result');
                                                setCurrentAllocation(allocation);
                                                ">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Upload Scores</span>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('result.admin.upload.score') &&
                                                allocation.exam_upload_count < allocation.total_reg
                                            ">
                                                <button type="button" tabindex="0" class="dropdown-item" @click="
                                                    $bvModal.show('upload-ca-exam');
                                                setCurrentAllocation(allocation);
                                                ">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Upload CA & Exam Scores</span>
                                                </button>
                                            </div>
                                            <div>
                                                <button type="button" tabindex="0" class="dropdown-item"
                                                    @click="$bvModal.show('input-score'); setAllocation(allocation)">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Input Scores</span>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('result.admin.view.score') &&
                                                allocation.result.length
                                            ">
                                                <button type="button" tabindex="0" class="dropdown-item">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <a target="_blank" style="width: 100% !important" :href="'/result/admin/view/' +
                                                        allocation.id +
                                                        '/' +
                                                        allocation.session_term_id
                                                        " class="profile">View Score Sheet</a>
                                                </button>
                                            </div>
                                            <div v-if="userHasPermission('result.admin.upload.score') &&
                                                allocation.result.length &&
                                                (allocation.spa_approval == null ||
                                                    (allocation.spa_approval != null &&
                                                        allocation.spa_approval.spa_publish == 'no'))
                                            ">
                                                <button type="button" tabindex="0" class="dropdown-item"
                                                    @click="deleteScores(allocation)">
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Purge Scores</span>
                                                </button>
                                            </div>
                                        </b-dropdown>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-info text-center" v-if="this.filter.progId != '' && allocations.length == 0">
                    <h5>
                        Teacher not allocated for selected filters for this Session and Term
                    </h5>
                </div>
                <div class="alert alert-info text-center" v-if="this.filter.progId == ''">
                    <h5>Select a Programme to view Allocations</h5>
                </div>
            </div>
        </div>
        <!-- </div> -->

        <!-- Download Result Template Modal  -->
        <b-modal
            v-if="userHasPermission('result.admin.score.download') && currentAllocation && currentAllocation.className"
            id="download-result" hide-footer :title="'Download Sample for ' +
                currentAllocation.subject_name +
                ' (' +
                currentAllocation.className +
                ')'
                ">
            <download-sample :my_modal="this.$bvModal" :currentAllocation="currentAllocation" />
        </b-modal>

        <!-- Download Result Template Modal  -->
        <b-modal
            v-if="userHasPermission('result.admin.score.download') && allocations.length && allocations[0].className"
            id="download-combined-subject" hide-footer :title="'Download Sample for ' + allocations[0].className + ' Combined Subjects'
                ">
            <combined_subject :my_modal="this.$bvModal" :allocation="allocations" />
        </b-modal>

        <!-- Upload New Result Modal  -->
        <b-modal v-if="userHasPermission('result.admin.upload.score')" id="upload-result" hide-footer :title="'Upload Result for ' +
            currentAllocation.subject_name +
            ' (' +
            currentAllocation.className +
            ')'
            ">
            <upload-result :my_modal="this.$bvModal" :currentAllocation="currentAllocation"
                @result-uploaded="showUploaded" />
        </b-modal>

        <!-- Upload New Input Score Modal  -->
        <b-modal size="xl" id="input-score" hide-footer :title="'Input Score for ' +
            allocation.subject_name +
            ' (' +
            allocation.className +
            ')'
            ">
            <input-score :my_modal="this.$bvModal" :filter="filter" :allocation="allocation"
                @input-scores="showUploaded" />
        </b-modal>

        <!-- Upload New Result Modal  -->
        <b-modal
            v-if="userHasPermission('result.admin.upload.score') && currentAllocation && currentAllocation.className"
            id="upload-combined-subject" hide-footer :title="'Upload Result for ' + allocations[0].className + ' Combined Subjects'
                ">
            <upload-combined :my_modal="this.$bvModal" :allocation="allocations"
                @combined-result-uploaded="showUploaded" />
        </b-modal>

        <!-- Upload New Result Modal  -->
        <b-modal
            v-if="userHasPermission('result.admin.upload.score') && currentAllocation && currentAllocation.className"
            id="upload-ca-exam" hide-footer :title="'Upload CA and Exam Result for ' + allocations[0].className + ' ' + currentAllocation.subject_name
                ">
            <upload-ca-exam :my_modal="this.$bvModal" :allocation="currentAllocation" :caType="caType"
                @ca-exam-uploaded="showUploaded" />
        </b-modal>
    </div>
</template>
<script>
import Pagination from "@/AppLayouts/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import UploadResult from "./Upload-result";
import InputScore from "./Input-score";
import DownloadSample from "./Download-sample";
import DownloadCombined from "./DownloadCombined";
import UploadCombined from "./UploadCombined";
import UploadCaExam from './UploadCaExam'
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);

export default {
    props: {

    },
    components: {
        VuePerfectScrollbar,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading,
        stats: Statistics,
        "upload-result": UploadResult,
        "input-score": InputScore,
        "download-sample": DownloadSample,
        combined_subject: DownloadCombined,
        "upload-combined": UploadCombined,
        "upload-ca-exam": UploadCaExam
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Result Upload",
        };
    },
    mounted() {
        this.reloadData();
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            loading: true,
            getSubjectLoading: false,
            getClassesLoading: false,
            sesTermAll: "",
            class_descriptions: {},
            classDescName: "",
            regStudents: { data: [] },
            filter: {
                search: "",
                sessTermId: "",
                classDescId: "",
                subjectId: "",
                progId: "",
            },
            programmes: {},
            subjects: {},
            duplicates: {},
            allocations: {},
            currentAllocation: {},
            caType: {},
            duplicates: {},
            settings: {},
            allocation: [],
            currentAllocation: { subject_name: "", className: "" },
            caType: {},
            settings: {},
            allocation: {},
        };
    },
    filters: {

        // entity fix
        ca1Count(caCount, index) {
            let scoreCount = 0;
            if (caCount && caCount.length > 0) {
                caCount.forEach((caItem) => {
                    try {
                        let ca = JSON.parse(caItem.ca);
                        if (
                            Array.isArray(ca) &&
                            ca[index] &&
                            ca[index].entities &&
                            ca[index].entities.entity1 &&
                            ca[index].entities.entity1.score !== undefined
                        ) {
                            scoreCount++;
                        }
                    } catch (e) {
                        console.warn('Invalid JSON or malformed CA:', caItem.ca);
                    }
                });
            }
            return scoreCount;
        },
    },
    methods: {
        getSubjectTeacherAllocation(filters = null, url = false) {
            this.loading = true;
            let uri = url
                ? url
                : this.$route("result.admin.upload.subject_allocation");
            axios
                .post(uri, { filters: this.filter })
                .then((res) => {
                    this.allocations = res.data;
                    if (this.allocations.length) {
                        this.allocations.forEach((allocation) => {
                            Object.assign(allocation, {
                                className:
                                    allocation.class_name +
                                    "  " +
                                    allocation.arm_name.toUpperCase(),
                            });
                            if (allocation.students.length > 0) {
                                allocation.students.forEach((student) => {
                                    if (student.mname == null) {
                                        Object.assign(student, {
                                            fullname: student.lname + "  " + student.fname,
                                        });
                                    } else {
                                        Object.assign(student, {
                                            fullname:
                                                student.lname +
                                                "  " +
                                                student.fname +
                                                "  " +
                                                student.mname,
                                        });
                                    }
                                });
                            }
                        });
                    }
                })
                .catch((err) => {
                    //   swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        getNextPage(k) {
            this.showRegStudents(this.filter, k);
        },
        getAllTerm() {
            this.loading = true;
            axios
                .get("/sessionterm/subschool")
                .then((res) => {
                    this.sesTermAll = res.data.data;
                })
                .catch((err) => {
                    //   swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        getClasses() {
            this.filter.classDescId = "";
            this.getClassesLoading = true;
            axios
                .post(this.$route("result.admin.upload.classes"), {
                    progId: this.filter.progId,
                })
                .then((res) => {
                    this.class_descriptions = res.data;
                    this.class_descriptions.forEach((class_description) => {
                        Object.assign(class_description, {
                            className:
                                class_description.class_name +
                                "  " +
                                class_description.arm_name.toUpperCase(),
                        });
                    });
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },
        setClassName(id) {
            this.class_descriptions.forEach((class_desc) => {
                if (id == "") {
                    this.classDescName = "";
                }
                if (class_desc.class_description_id == id) {
                    this.classDescName = class_desc.className;
                }
            });
        },
        getProgramme() {
            this.loading = true;
            axios
                .get("/result/admin/uploads/programme")
                .then((res) => {
                    this.programmes = res.data;
                    this.filter.progId = this.programmes[0].id;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        getSubject() {
            this.filter.subjectId = "";
            this.getSubjectLoading = true;
            axios
                .post(this.$route("result.admin.upload.subjects"), this.filter)
                .then((res) => {
                    this.subjects = res.data;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getSubjectLoading = false;
                });
        },
        getCaConfig() {
            this.loading = true
            axios
                .post(this.$route("result.admin.upload.marks_configuration"), {
                    progId: this.filter.progId,
                    sessTerm: this.filter.sessTermId,
                })
                .then((res) => {
                    this.settings = res.data[0];
                    this.caType = JSON.parse(res.data[0].ca_content);
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => this.loading = false);
        },
        setCurrentAllocation(data) {
            this.currentAllocation = data;
        },
        setAllocation(data) {
            this.allocation = data;
        },
        showUploaded(response) {
            this.getSubjectTeacherAllocation(this.filter);
            if (response.data.length) {
                this.duplicates = response.data.filter((element) => {
                    return element.duplicate;
                });
            }
        },
        submitAllSubjectScores() {
            this.$swal({
                icon: "warning",
                title: "Submit All Subject Scores",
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
                    this.loading = true;
                    axios
                        .post(
                            "/result/admin/uploads/submit-all-subject-scores",
                            this.allocations
                        )
                        .then((res) => {
                            this.$swal(
                                "Success",
                                "Subject scores submitted successfully. Waiting for School Portal Administrator's approval",
                                "success"
                            );
                            // toastr["success"]("Scoresheet submitted successfully. Waiting for School Portal Administrator's approval");
                            this.getSubjectTeacherAllocation(this.filter);
                        })
                        .catch((error) => {
                            swal("Error", error.response.data.message, "error");
                        })
                        .finally(() => (this.loading = false));
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },
        searchSubjectAllocation() {
            this.getSubjectTeacherAllocation();
            this.getCaConfig();
        },
        deleteScores(allocation) {
            this.$swal({
                icon: "warning",
                title: "Clear Uploaded Scores",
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
                    if (
                        allocation.spa_approval != null &&
                        allocation.spa_approval.spa_publish == "yes"
                    ) {
                        swal(
                            "Error",
                            "The Scores you are about to clear has been Approved already. Please, Dissapprove it before continuing",
                            "error"
                        );
                    } else {
                        this.loading = true;
                        axios
                            .post(this.$route("result.admin.upload.clear_scores"), {
                                result: allocation.result,
                                class: allocation.class_name + " " + allocation.arm_name,
                                subject: allocation.subject_name,
                                progName: allocation.prog_name,
                                sessName: allocation.sesname,
                                termName: allocation.term_name,
                                id: allocation.id,
                                session_term_id: allocation.session_term_id,
                                class_description_id: allocation.class_description_id,
                            })
                            .then((res) => {
                                this.$swal("Success", "Operation Successful", "success");
                                this.getSubjectTeacherAllocation();
                            })
                            .catch((error) => {
                                this.$swal("Error", error, "error");
                                this.loading = false;
                                this.errored = true;
                            })
                            .finally(() => {
                                this.loading = false;
                            });
                    }
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.getSubjectLoading = false;
                }
            });
        },
        downloadCAExamExcel() {
            axios({
                url: this.$route('result.admin.upload.combined_ca_exam'),
                method: 'post',
                data: {
                    progId: this.currentAllocation.prog_id,
                    classId: this.currentAllocation.class_description_id,
                    classname: this.currentAllocation.className,
                    progName: this.currentAllocation.prog_name,
                    data: this.currentAllocation,
                    category: 'Combined CA & Exam',
                    caData: this.caType,
                    displayName: this.displayName,
                    sessTerm: this.allocations[0].session_term_id,
                    exam_max: this.settings.exam_max_score
                },
                responseType: 'blob',
            }).then((response) => {
                var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                var fileLink = document.createElement('a');

                fileLink.href = fileURL;
                fileLink.setAttribute('download', this.allocations[0].className + '_' + this.currentAllocation.subject_name + '_ca_and_exam_result.xlsx');
                document.body.appendChild(fileLink);

                fileLink.click();
            });
        },
        reloadData() {
            this.getAllTerm();
            this.getSubjectTeacherAllocation();
            this.getProgramme();
        },
    },
    beforeCreate() {
        axios
            .get(this.$route("sessionterm.active"))
            .then((res) => {
                this.st_active = res.data.data.id;
                this.filter.sessTermId = res.data.data.id;
                //this.session_term = res.data.session + ' - ' + res.data.term;
            })
            .catch((err) => {
                // swal("Error", "Unable to fetch active session-term", "error");
            })
            .finally(() => {
                this.loading = false;
            });
    },
    computed: {
        filteredStudents: function () {
            return this.regStudents.data.filter((student) => {
                return student.fullname
                    .toLowerCase()
                    .match(this.filter.search.toLowerCase());
            });
        },
    },
    watch: {
        "filter.progId": function () {
            this.getSubjectTeacherAllocation(this.filter);
            this.getCaConfig();
            this.getClasses();
        },

        "filter.sessTermId": function () {
            this.getSubjectTeacherAllocation(this.filter);
        },
    },
};
</script>
<style scoped>
.profile {
    color: #16181b !important;
}

.profile:hover {
    text-decoration: none !important;
}

.img {
    width: 40px;
    height: 40px;
}
</style>
