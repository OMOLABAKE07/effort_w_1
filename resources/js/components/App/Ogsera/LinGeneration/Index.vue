<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                    <li class="breadcrumb-item active" aria-current="page">Lin Request </li>
                </ol>
            </nav>
            <div class="col-sm-12 mt-2">
                <!-- <stats :statistics="stats" :key="componentKey" /> -->
                <div>
                    <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important">
                        <div class="col-md-3">
                            <div class="card mb-3 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">Students</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span>{{ students && students.total }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-3 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">Students with LIN</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span>{{ students && students.student_with_lin }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-3 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">Students without LIN</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span>{{ students && students.student_without_lin }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-sm-6">

                </div>
            </div>
            <div class="main-card mb-4 mt-4 card">
                <div class="card-header">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                        <b> SCHOOL LIN REQUEST PAGE </b>
                    </div>

                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12" v-if="unsyncedStudents.length > 0">
                            <div class="alert alert-danger">
                                Error! The listed students could not be submitted for LIN request;
                                <ul>
                                    <li v-for="(unsub_res, i) in unsyncedStudents" :key="i">
                                        <span><b class="text-danger">{{ unsub_res.lname }} {{ unsub_res.fname }} {{
                                            unsub_res.mname }}</b></span>
                                        - <p class="mb-0"><b>Reason(s)</b></p>
                                        <ul>
                                            <li v-for="(reason, ind) in unsub_res.reason" :key="ind">
                                                {{ reason[0] }}
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Search Students</span>
                                </div>
                                <input type="text" v-model="filter.search" class="form-control"
                                    placeholder="Name or Student ID" />

                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Name Verification status</span>
                                </div>
                                <select class="form-control custom-select" v-model="filter.status">
                                    <option value="">-- All -- </option>
                                    <option value="verified">Verified</option>
                                    <option value="pending">Pending</option>
                                    <option value="declined">Declined</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-alternate" @click="searchData">
                                Filter
                            </button>
                        </div>
                        <div class="ml-sm-3 ml-md-auto mr-3">
                            <!-- <button class="btn btn-success" @click="setwebhook">
                                Set Webhook
                            </button> -->
                            <button class="btn btn-success" @click="requestLin">
                                Request LIN
                            </button>
                        </div>
                        <div>
                            <!-- Button to trigger the error modal -->
                            <!-- <button @click="showErrorModal">Show Errors</button> -->

                            <!-- Error modal component -->
                            <!-- <ErrorModal :errors="studentErrors" v-if="modalVisible" @close="closeErrorModal" /> -->
                        </div>
                    </div>
                    <div >
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">Learners Detail</th>
                                    <!-- <th width="25%">Learners Identification No</th> -->
                                    <th width="15%">Name Verification Status</th>
                                    <th width="15%">LIN Generation Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="(students && students.data.data).length > 0">
                                    <tr v-for="(reg_std, index) in (students && students.data.data)" :key="reg_std.id">
                                        <td>
                                            {{ index + 1 }}
                                        </td>

                                        <td>
                                            <div class="img float-left mr-2">
                                                <a href="" target="_blank"><img class="img-fluid rounded-circle"
                                                        :src="reg_std.image" alt="Student Image" /></a>
                                            </div>
                                            <div class="float-left details">
                                                <p style="margin-bottom: 2px !important">{{ reg_std.user_fname }}</p>
                                                <p style="margin-bottom: 2px !important">{{ reg_std.user_lname }}</p>
                                                <p style="font-size: 12px !important; margin-bottom: 1px !important">
                                                    {{ reg_std.lname + " " + reg_std.fname + " " + reg_std.mname + " " }}
                                                </p>
                                                <div class="text-bold badge  badge-danger">
                                                    {{ reg_std.user_id }}
                                                </div>

                                            </div>
                                        </td>
                                        <!-- <td>
                                            {{ reg_std.learner_id }}
                                        </td> -->

                                        <td>
                                            <div class="mb-2 mr-2 badge badge-pill badge-success" :class="{
                                                'badge-success': reg_std.name_verification_status == 'verified',
                                                'badge-warning': reg_std.name_verification_status == 'pending',
                                                'badge-danger': reg_std.name_verification_status == 'declined'
                                            }">
                                                {{ reg_std.name_verification_status }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-2 mr-2 badge badge-pill badge-success" :class="{
                                                'badge-success': reg_std.lin_status == 'verified',
                                                'badge-warning': reg_std.lin_status == 'pending',
                                                'badge-danger': reg_std.lin_status == 'rejected'
                                            }">
                                                {{ reg_std.lin_status == 'pending' ? 'Awaiting Approval' :
                                                    reg_std.lin_status }}
                                            </div>
                                            <button v-if="reg_std.lin_status == 'rejected'" class="btn btn-alternate btn-sm"
                                                @click="setCurrent(reg_std); $bvModal.show('reject-reason')">
                                                View Reason
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="3">
                                            <div class="alert alert-info text-center">
                                                <h5>No Record found</h5>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                            </tbody>
                        </table>
                        <!-- <div v-else class="alert alert-info text-center">
                            <h5>No Student record found !!</h5>
                        </div> -->
                    </div>
                    <div class="text-right card-footer">
                        <pagination :links="students.data.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div>
                </div>
            </div>


            <!-- Rejection Reason -->
            <b-modal size="md" id="reject-reason" hide-footer title="Reason for rejection">
                <div>
                    <h6 class="text-primary font-weight-bold">
                        {{ currentStudent.lname }} {{ currentStudent.fname }} {{ currentStudent.mname }}
                        <span class="text-dark">({{ currentStudent.user_id }})</span>
                    </h6>
                    <p>{{ currentStudent.rejection_reason }}</p>
                </div>
            </b-modal>
        </div>

    </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import SelectClass from '@/components/App/Ogsera/RegisteredStudents/SelectClass'
// import ErrorModal from './ErrorModal'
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
    name: "OgseraRegisteredStudents",
    components: {
        PageTitle,
        Pagination,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        stats: Statistics,
        SelectClass
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            students: [],
            heading: "OGSERA Registered Students",
            subheading: "Sync registered students to OGSERA",
            icon: "vsm-icon pe-7s-tools",
            loading: false,
            sesTermAll: "",
            programmes: {},
            classes: {},
            classDescName: "",
            regStudents: {},
            showButton: true,
            selectedStatus: '',
            filters: {},
            currentStudent: {},
            currentPg: false,
            stats: {},
            filter: {
                search: '',
                status: ''
            },
            componentKey: 0,
            statistics: {},

            unsyncedClasses: {},
            unsyncedStaff: {},
            session_term: '',
            unsyncedStudents: [],
            school_code: '',
            schoolcode: '',
            showCertificateButton: true,
            students: [],
            selectedStatus: '',
            search: '',
            totalStudentsData: 0,
            form: { "sch_code": this.$page.tenant.school_code, "students": null }
        }
    },

    methods: {
        setwebhook() {
            axios.post(this.$route('ogsera.lin.setwebhook', {
                school_code: this.$page.tenant.school_code
            }))
                .then(response => {
                    this.$swal("Success", "Webhook set successfully", "success");
                })
                .catch(error => {
                    console.error('Error', error);
                });
        },
        searchData() {
            this.getStudentsStatus(this.filter)
        },
        getStudentsStatus(filters = null, url= false) {
            this.loading = true
            let uri = url ? url : this.$route('ogsera.lin.get_student');
            axios.post(uri, { filters })
                .then(response => {
                    this.students = response.data;
                    this.form.students = this.students.data.data;
                })
                .catch(error => {
                    console.error('Error fetching student data:', error);
                })
                .finally(() => this.loading = false);
        },
        // method to get the next page of items
        getNextPage(k) {
            this.getStudentsStatus(this.filter, k);
            this.currentPg = k;
        },
        requestLin(st) {
            const modifiedArray = this.form.students.map(obj => ({
                "fname": obj.fname,
                "mname": obj.mname,
                "lname": obj.lname,
                "sex": obj.sex,
                "dob": obj.dob,
                "lga_id": obj.lga_id,
                "phone": obj.phone,
                "address": obj.address,
                "religion": obj.religion,
                "api_uuid": obj.id,
                "image": obj.image == 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png' ? null :
                    obj.base_img
            }));
            this.form.students = modifiedArray;

            this.$swal({
                icon: "info",
                title:
                    st.is_request == "true" && st.learner_id == null
                        ? "You want to cancel request LIN for all students"
                        : "You want to request LIN for all students",
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    this.loading = true;
                    this.loading = true;
                    axios
                        .post(this.$route('ogsera.lin.request_lin'), this.form)
                        .then((res) => {
                            this.loading = false;
                            toastr["success"]("LIN request submitted successfully", "Success");
                            this.unsyncedStudents = res.data.data.data.unsuccessful
                            this.getStudentsStatus()
                        })
                        .catch((err) => {
                            this.$swal("Error", err.response.data.message, "error");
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

        showPopUp() {
            this.$swal({
                icon: "warning",
                title: "Subscription Alert",
                html:
                    'You need to <b>Subscribe</b> to a plan for the current term to continue <br><br>' +
                    '<a class="btn btn-success" href="/subscription">Subscribe Now</a> ',
                type: "warning",
                showCancelButton: false,
                showConfirmButton: false,
                confirmButtonText: "",
                cancelButtonText: "Close",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            })
        },

        getSchoolCode() {
            axios
                .get('/dashboard/admin/subSchool')
                .then((res) => {
                    this.schoolcode = res.data.school_state_code == null ? this.$page.tenant.school_code : res.data.school_state_code;

                })
        },

        setCurrent(reg_std) {
            this.currentStudent = reg_std
        }

    },
    mounted: function () {
        this.getStudentsStatus()
    },


    computed: {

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
    width: 50px;
    height: 50px;
}
</style>
