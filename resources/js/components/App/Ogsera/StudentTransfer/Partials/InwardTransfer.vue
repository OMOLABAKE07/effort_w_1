<template>
    <div>
        <div class="laert alert-info p-2 mb-3">
            <h4 style="font-size: 13px; font-weight: 900">
                Learner coming into your school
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
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                        v-if="userHasPermission('ogsera.student_transfer')">

                        <div v-if="school_code != ''">
                            <button type="button " tabindex="0" class="btn btn-primary"
                                @click="$bvModal.show('make-transfer')">
                                <i class="pe-7s-note  mr-2"></i>
                                <span>Initiate Transfer</span>
                            </button>
                        </div>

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
                                        <th>Transfer From</th>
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
                                                            <img width="42" height="50" :src="user.previous_school &&
                                                                user.previous_school.school_logo
                                                                " alt="" class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                {{
                                                                    user.previous_school &&
                                                                    user.previous_school.school_name
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{
                                                                    user.previous_school &&
                                                                    user.previous_school.lga.lganame + " LGA"
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{
                                                                    user.previous_school &&
                                                                    user.previous_school.school_type.type
                                                                }}
                                                                ({{
                                                                    user.previous_school &&
                                                                    user.previous_school.school_category
                                                                }})
                                                            </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="badge badge-danger">
                                                                {{
                                                                    user.previous_school &&
                                                                    user.previous_school.school_code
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
                                                        <div v-if="user.from_status == 'released'">
                                                            <button type="button" tabindex="0" class="dropdown-item"
                                                                @click="addToClass(user)">
                                                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Add to class</span>
                                                            </button>
                                                        </div>

                                                        <div v-else-if="user.from_status === 'pending'">
                                                            <div class="text-center font-weight-bold">
                                                                <span class="text-danger">Awaiting Approval</span>
                                                            </div>
                                                        </div>
                                                        <!-- Add an empty div for the 'declined' status -->
                                                        <div v-else></div>

                                                        <div v-if="user.from_status == 'pending' ||
                                                            user.from_status == 'declined'
                                                            ">
                                                            <button type="button" tabindex="0" class="dropdown-item" @click="
                                                                getCurrentInfo(user);
                                                            $bvModal.show('edit-transfer');
                                                            ">
                                                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Edit class</span>
                                                            </button>
                                                        </div>
                                                        <!-- <div>
                                      <button
                                      tapproveTransferype="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="getCurrentInfo(user); $bvModal.show('details'); "
                                      >
                                      <i
                                          class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                      ></i>
                                      <span>Details</span>
                                      </button>
                                  </div> -->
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

        <!-- edit student to  class -->
        <b-modal id="edit-transfer" size="lg" hide-footer title="Edit Transfer">
            <EditTransfer :my_modal="this.$bvModal" :user="user_info" @transfer-edit="getTransferHistory()" />
        </b-modal>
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
import EditTransfer from "./Edit.vue";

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
        EditTransfer
    },
    data() {
        return {
            loading: false,
            school_code: "",
            quickTransfer: {},
            filters: {},
            sessions: {},
            user_info: {}
        }
    },
    methods: {
        addToClass(data) {
            let new_data = {
                school_code: data.school.school_code,
                class_school_id: data.class_school_id,
                user_id: data.user_id,
                fname: data.fname,
                lname: data.lname,
                mname: data.mname,
                sex: data.sex,
                dob: data.dob,
                image: data.image,
            }
            this.$swal({
                icon: "warning",
                title: "Add Student To Class",
                text: `Are you sure you want to add ${data.fname} ${data.lname} to ${data.class_school.class_description[0].class_programme[0].classess[0].name} ${data.class_school.class_description[0].name}?`,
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
                    let url = "/ogsera/add_to_class";
                    axios
                        .post(url, new_data)
                        .then((res) => {
                            this.loading = false;
                            toastr.success("Transfer Updated Successfully");
                            this.getTransferHistory();
                        })


                        .catch((err) => {
                            this.loading = false;
                            if (err.response.status === 422 && err.response.data.message) {
                                toastr.warning(err.response.data.message);
                            } else {
                                toastr.error("User Already Exist In The School");
                            }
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

        getCurrentInfo(data) {
            this.user_info = data;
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



    },
    mounted() {
        this.school_code = this.$page.tenant.school_code;
        this.getTransferHistory()
        this.getAllSession();
        // this.getTransferAnalytics();

    },
};
</script>

<style></style>
