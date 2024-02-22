<template>
    <div>
        <div class="laert alert-info p-2 mb-3">
            <h4 style="font-size: 13px; font-weight: 900">
                Learner going out of your school
            </h4>
        </div>
        <div class="content">
            <form>
                <div class="row mb-3 p-3">
                    <div class="col-md-4 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.session_term_id"
                                @change="getTransferHistory()">
                                <option value="">--select--</option>
                                <option v-for="(sess, i) in sessions" :key="i" :value="sess.session_term_id">
                                    {{ sess.session_name + ' ' + sess.term_name }}
                                </option>
                            </select>
                        </div>
                    </div>



                    <div class="col-md-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Search School</span>
                            </div>
                            <input type="text" class="form-control" id="" v-model="filters.search"
                                placeholder="Search by school name, school_code" />
                            <div class="input-group-append">
                                <button class="btn btn-primary" @click.prevent="getTransferHistory()">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class=" mb-3 ">
                <div class="card-header">
                    <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
                    Transfer &nbsp;
                    <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question"
                            aria-hidden="true"></i></b-badge>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">

                    </div>
                </div>
                <b-popover :target="'subTchManager'" :placement="'right'" title="Quick Transfer" triggers="hover focus"
                    :content="'Kindly, Transfer student from your school to another school with ease'">
                </b-popover>

                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                            <div class="table-responsive-sm">
                                <table class="table table-hover">
                                    <thead>
                                        <th>#</th>
                                        <th>User Details</th>
                                        <th>Transfer To</th>
                                        <th>Class</th>
                                        <th>Session</th>
                                        <th>Transfer Status</th>
                                        <!-- <th>To Status</th> -->
                                        <th>Action</th>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(user, index) in quickTransfer.data" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                            <img width="42" height="50" :src="user.user && user.user.image"
                                                                alt="" class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                {{
                                                                    user.user &&
                                                                    user.user.lname +
                                                                    " " +
                                                                    user.user.fname +
                                                                    " " +
                                                                    user.user.mname
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{ user.user && user.user.sex }}
                                                                {{ user.user && user.user.religion }}
                                                            </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="badge badge-danger">
                                                                {{ user.user && user.user.userid }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                            <img width="42" height="50" :src="user.school &&
                                                                user.school.school_logo
                                                                " alt="" class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                {{
                                                                    user.school &&
                                                                    user.school.school_name
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{
                                                                    user.school &&
                                                                    user.school.lga.lganame + " LGA"
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{
                                                                    user.school &&
                                                                    user.school.school_type.type
                                                                }}
                                                                ({{
                                                                    user.school &&
                                                                    user.school.school_category
                                                                }})
                                                            </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="badge badge-danger">
                                                                {{
                                                                    user.school &&
                                                                    user.school.school_code
                                                                }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td v-if="user.class_school.class_description[0]
                                                        .class_programme[0].classess[0].division_id === 5
                                                    ">
                                                {{
                                                    user.class_school &&
                                                    user.class_school.class_description[0]
                                                        .class_programme[0].classess[0].name
                                                }}
                                                {{
                                                    user.class_school &&
                                                    user.class_school.class_description[0].name
                                                }}
                                                ({{
                                                    user.class_school &&
                                                    user.class_school.class_description[0]
                                                        .class_programme[0].programme[0].name
                                                }})
                                            </td>
                                            <td v-else>
                                                {{
                                                    user.class_school &&
                                                    user.class_school.class_description[0]
                                                        .class_programme[0].classess[0].name
                                                }}
                                                {{
                                                    user.class_school &&
                                                    user.class_school.class_description[0].name
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    user.session_term &&
                                                    user.session_term.session.session_name
                                                }}({{
    user.session_term && user.session_term.term.term_name
}})
                                            </td>
                                            <td>
                                                <span class="badge" :class="{
                                                            'badge-info': user.from_status == 'pending',
                                                            'badge-danger': user.from_status == 'declined',
                                                            'badge-success': user.from_status == 'released',
                                                        }">
                                                    {{ user.from_status }}
                                                </span>
                                            </td>
                                            <!-- <td>
                              <span class="badge" :class="{'badge-info':user.to_status == 'pending', 'badge-danger' : user.to_status == 'declined', 'badge-success' : user.to_status == 'accept'}"  >
                                  {{user.to_status}}
                              </span>
                          </td> -->
                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                                                    v-if="userHasPermission('ogsera.student_transfer')">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div v-if="user.from_status == 'pending' ||
                                                            user.from_status == 'declined'
                                                            ">
                                                            <button type="button" tabindex="0" class="dropdown-item"
                                                                @click="releaseStudent(user)">
                                                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Release Student</span>
                                                            </button>
                                                            <button v-if="user.from_status == 'pending'" type="button"
                                                                tabindex="0" class="dropdown-item"
                                                                @click="declineStudent(user)">
                                                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Decline Student</span>
                                                            </button>
                                                        </div>

                                                    </b-dropdown>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <pagination :links="quickTransfer.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>

                </div>
            </div>
        </div>
        <!-- Add student to  class -->
        <b-modal id="make-transfer" size="lg" hide-footer title="Make Transfer">
            <Transfer :my_modal="this.$bvModal" @transfer-created="getTransferHistory()" />
        </b-modal>

        <!-- Add student to  class -->
        <!-- <b-modal id="change-class" size="md" hide-footer title="Add Students to Class">
    <ChangeClass :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id" :programmes="school_programmes" :user="user_info.user_id" @students-class-changed="getRegisteredStudents(filters)" />
    </b-modal> -->

        <!-- Add student to  class -->
        <b-modal id="details" size="md" hide-footer title="Details">
            <div class="main-card card">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <div class="alert alert-info">
                    <pre>
            </pre>
                </div>
            </div>
        </b-modal>
        <!-- END Add student to  class -->
    </div>
</template>

<script>
import Transfer from "./Transfer";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";

// import ChangeClass from "../../Core/Registration/Partials/ChangeClass.vue";
export default {
    components: {
        Transfer,
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        toastr,
        // ChangeClass,
        "v-select": vSelect,
        Pagination,
    },
    data() {
        return {
            loading: false,
            school_code: "",
            quickTransfer: {},
            filters: {},
            sessions: {}

        }
    },
    methods: {
        addToClass(data) {
            this.$swal({
                icon: "warning",
                title: "Approve Transfer",
                text: "Are you sure you want to Perform this operation ?",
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
                    let url = this.route("transfer.approveTransfer");
                    axios
                        .post(url, data)
                        .then((res) => {
                            this.loading = false;
                            toastr.success("Transfer Updated Successfully");
                            this.getTransferHistory();
                        })
                        .catch((err) => {
                            this.loading = false;
                            toastr.error("Unable to create student");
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

        getTransferHistory(filters = null) {

            this.loading = true;
            axios
                .post("/ogsera/get_transfer_history",
                    {
                        school_code: this.$page.tenant.school_code,
                        filters: this.filters
                    }, {
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                    }
                })
                .then((res) => {
                    this.quickTransfer = res.data.data;
                    this.loading = false;
                })
                .catch((err) => {
                    this.loading = false;
                    toastr.error("Unable to create student");
                })
                .finally(() => {
                    this.loading = false;
                });
            // }
        },

        getNextPage(k) {
            this.getTransferHistory(this.filters, k);
        },
        getAllSession(schid) {

            let url = '/ogsera/get_all_session';
            axios.get(url)
                .then(res => {
                    this.sessions = res.data.data;
                }).catch(err => {
                })
        },


        releaseStudent(data) {
            this.$swal({
                icon: "warning",
                title: "Release Student",
                text: "Are you sure you want to Perform this operation ?",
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
                    let url = "/ogsera/release_student";
                    axios
                        .post(url, {
                            user_id: data.user_id,
                            school_code: data.previous_school.school_code,
                        })
                        .then((res) => {
                            this.loading = false;
                            toastr.success("Transfer Updated Successfully");
                            this.getTransferHistory();
                        })


                        .catch((err) => {
                            this.loading = false;
                            toastr.error("Unable to create student");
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
        declineStudent(data) {

            this.$swal({
                icon: "warning",
                title: "Release Student",
                text: "Are you sure you want to Perform this operation ?",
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
                    let url = "/ogsera/decline_student";
                    axios
                        .post(url, {
                            user_id: data.user_id,
                            school_code: data.previous_school.school_code,
                        })
                        .then((res) => {
                            this.loading = false;
                            toastr.success("Transfer Updated Successfully");
                            this.getTransferHistory();
                        })


                        .catch((err) => {
                            this.loading = false;
                            toastr.error("Unable to create student");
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

    },
    mounted() {
        this.school_code = this.$page.tenant.school_code;
        this.getTransferHistory()
        this.getAllSession();

    },
};
</script>

<style></style>
