<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="content">
            <div class="main-card mb-3 card">
                <div class="card-header">
                    <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
                    Manage Student Bece Registration &nbsp;
                    <b-badge href="#" variant="info" id="regManager" pill>
                        <i class="fa fa-question" aria-hidden="true"></i>
                    </b-badge>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                            <span slot="button-content">
                                <font-awesome-icon icon="th" />
                            </span>
                            <div class="text-danger mx-2" v-if="!subSubSchoolInfo.school_state_code">
                                <button class="dropdown-item" @click="$bvModal.show('add-school-code')">
                                    <i class="dropdown-icon lnr-file-empty"></i>
                                    <span> Please insert your school code</span>
                                </button>
                            </div>
                            <div v-else>
                                <div>
                                    <button type="button" tabindex="0" class="dropdown-item"
                                        @click="$bvModal.show('login-to-ogsera')">
                                        <i class="dropdown-icon lnr-file-empty"></i>
                                        <span>Login to Ogsera</span>
                                    </button>
                                </div>

                                <div>
                                    <button type="button" tabindex="0" class="dropdown-item" @click="exportStudent()">
                                        <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                                        <span>Export Students</span>
                                    </button>
                                </div>

                            </div>

                        </b-dropdown>

                    </div>
                </div>

                <b-popover :target="'regManager'" :placement="'right'" title="Manage Registration" triggers="hover focus"
                    :content="'Here, you can add or delete student information in already created class and also view the student information, follow the process appropriately.'"></b-popover>
                <div class="card-body">
                    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                    <div class="row justify-content-center" v-if="subSubSchoolInfo.sub_sch_type > 1">
                        <div class="col-md-12">
                            <table class="table table-bordered table-hover table-sm">
                                <thead>
                                    <th>#</th>
                                    <th>Basic Info</th>
                                    <th>Class / Desc.</th>
                                    <!-- <th>App Status</th>
                        <th>Result Upload Status</th>
                        <th>Action</th> -->
                                </thead>
                                <tbody>
                                    <tr v-for="(app, index) in students" :key="index">
                                        <td>{{ index + 1 }}</td>
                                        <td>
                                            <div class="widget-content p-0">
                                                <div class="widget-content-wrapper">
                                                    <div class="widget-content-left mr-3">
                                                        <img width="42" height="50" :src="app.image" alt=""
                                                            class="rounded" />
                                                    </div>
                                                    <div class="widget-content-left">
                                                        <div class="widget-heading">{{ app.lname + ' ' + app.fname + ' ' +
                                                            app.mname }}</div>
                                                        <div class="widget-subheading">
                                                            {{ app.gender }}, {{ app.dob }}
                                                        </div>
                                                    </div>
                                                    <div class="widget-content-right">
                                                        <div class="badge badge-danger">{{ app.user_id }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            {{ app.class_name }} {{ app.arm_name }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-12">
                            <div class="alert alert-danger text-center">
                                <h2> OOOPS!!!, Sorry you are not eligible for BECE Registration</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer"></div>
            </div>
        </div>
        <!-- Modal to add new session  -->
        <b-modal id="add-school-code" hide-footer title="Add School Code">
            <div>
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <form @submit.prevent="addSubSchoolStateCode">
                    <div class="row mb-3">
                        <div class="col-sm-12 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">School State Code</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.school_state_code" name="name"
                                    required />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <b-button variant="primary" type="submit" class="float-right">Save</b-button>
                        <button type="button" class="mr-2 btn btn-link btn-sm float-right"
                            @click="closeMe('add-school-code')">Cancel</button>
                    </div>
                </form>
            </div>
        </b-modal>


        <div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <form method="post" name="myForm" :action="'https://ogsera.ogunstate.gov.ng/login_from_edutams_web'"
                target="_blank">
                <div class="row mb-3">
                    <div class="col-sm-12 mb-3">
                        <div class="input-group">
                            <!-- <div class="input-group-prepend">
                    <span class="input-group-text">School State Code</span>
                    </div> -->
                            <input type="text" class="form-control" :value="subSubSchoolInfo.school_state_code"
                                name="school_code" readonly required hidden />
                        </div>
                    </div>
                </div>

            </form>
        </div>
        <!-- </b-modal> -->

        <!-- Modal to add new session  -->
        <b-modal id="login-to-ogsera" hide-footer title="Login to Ogsera">
            <div>
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <form method="post" name="myForm" :action="'https://ogsera.ogunstate.gov.ng/login_from_edutams_web'"
                    target="_blank">
                    <div class="row mb-3">
                        <div class="col-sm-12 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">School State Code</span>
                                </div>
                                <input type="text" class="form-control" :value="subSubSchoolInfo.school_state_code"
                                    name="school_code" readonly required />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <b-button variant="primary" type="submit" class="float-right">Login</b-button>
                        <button type="button" class="mr-2 btn btn-link btn-sm float-right"
                            @click="closeMe('login-to-ogsera')">Cancel</button>
                    </div>
                </form>
            </div>
        </b-modal>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import toastr from "toastr";
library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading
    },
    layout: (h, page) => h(Main, [page]),
    data: () => ({
        heading: "Manage Registration",
        subheading: "Manage Student Registration",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        loading: false,
        my_modal: Object,
        subSubSchoolInfo: {},
        form: {},
        students: {},
    }),

    methods: {
        closeMe(param) {
            this.$bvModal.hide(param);
        },
        getSubschInfo() {
            axios.get('/get_sub_school_info/' + this.$cookies.get("current_sub_school"))
                .then(res => {
                    this.subSubSchoolInfo = res.data.data
                    if (this.subSubSchoolInfo.sub_sch_type > 1 && !this.subSubSchoolInfo.school_state_code) {
                        this.$bvModal.show('add-school-code')
                    }
                }).catch(err => {

                })
        },
        addSubSchoolStateCode() {
            this.loading = false;
            axios.post('https://ogsera.ogunstate.gov.ng/api/verify_school', this.form)
                .then(res => {
                    this.$swal({
                        icon: "info",
                        title: res.data.data.school_name,
                        text: "Click the OK button to Save School If the school above information is yours?",
                        showCancelButton: true,
                        confirmButtonText: "YES Continue!",
                        cancelButtonText: "No, Exit!",
                        cancelButtonColor: "#d92550",
                        showCloseButton: true,
                    }).then((result) => {
                        if (result.value) {
                            axios.post('/add_sub_school_state_code/' + this.$cookies.get("current_sub_school"), this.form)
                                .then(res => {
                                    this.closeMe("add-school-code")
                                    toastr["success"]("Operation Successful", "Success");
                                    this.$inertia.visit('/bece');
                                }).catch(err => {
                                    swal("Error", "Operation Cancelled", "error");
                                })
                        } else {
                            this.$swal("Cancelled", "Operation Cancelled", "info");
                        }
                    });
                }).catch(err => {

                    this.$swal(err.response.data.message, "Cancelled", "info");
                })

        },
        loginToOgsera() {
            this.loading = true;
            var data = {
                'school_code': this.subSubSchoolInfo.school_state_code,
                'public_key': "PUB_9934UIDNDFG_NSJHDHJBSJCHBSBJHCS89756BHSJXXB",
            }
            axios.post('https://ogsera.ogunstate.gov.ng/api/login_from_edutams', data)
                .then(res => {
                    toastr["success"]("Operation Successful", "Success");
                    window.open("https://ogsera.ogunstate.gov.ng/dashboard");
                    this.loading = false;
                    // window.location.href = "";
                }).catch(err => {
                    swal("Error", err.response.message.data, "error");
                    this.loading = false;
                })
        },
        getJss3Students() {
            axios.get('/get_jss3_student/' + this.$cookies.get("current_sub_school"))
                .then(res => {
                    this.students = res.data.data
                }).catch(err => {
                    swal("Error", err.response.message.data, "error");
                })
        },

        exportStudent() {
            this.loading = true;

            var data = {
                'school_code': this.subSubSchoolInfo.school_state_code,
                'public_key': "PUB_9934UIDNDFG_NSJHDHJBSJCHBSBJHCS89756BHSJXXB",
                "student_data": this.students
            }
            this.$swal({
                icon: "info",
                title: "Are you sure you want to export your students to Ogsera",
                text: "Click the OK button to Export?",
                showCancelButton: true,
                confirmButtonText: "YES Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    axios.post('https://ogsera.ogunstate.gov.ng/api/import_student_from_edutams', data)
                        .then(res => {
                            this.loading = false;
                            this.$swal({
                                icon: "info",
                                title: "Congratulations!!! You have successfully export your students to Ogsera",
                                text: "Click the OK button to Login?",
                                showCancelButton: true,
                                confirmButtonText: "OK Login!",
                                cancelButtonText: "No, Exit!",
                                cancelButtonColor: "#d92550",
                                showCloseButton: true,
                            }).then((result) => {
                                if (result.value) {
                                    document.getElementsByName('myForm')[0].submit();
                                } else {
                                    this.$swal("Cancelled", "Operation Cancelled", "info");
                                }
                            });
                            // window.location.href = "";
                        }).catch(err => {
                            swal("Error", err.response.message.data, "error");
                            this.loading = false;
                        })
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });

        },
    },
    mounted() {
        this.getSubschInfo();
        this.getJss3Students();
    }
};
</script>
<style scoped></style>
