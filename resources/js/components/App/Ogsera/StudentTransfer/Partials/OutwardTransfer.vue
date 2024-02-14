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
                            <select class="form-control custom-select">
                                <option value="">--select--</option>
                                <option>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">LGA</span>
                            </div>
                            <select class="form-control custom-select">
                                <option value="">--select--</option>
                                <option>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">School Type</span>
                            </div>
                            <select class="form-control custom-select">
                                <option value="">--select--</option>
                                <option>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <!-- <v-select label="school_name" v-model="filters.school_id" :options="schools" @change="
                            getAnalytics();
                        getTransferHistory();
                        "></v-select> -->
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Search School</span>
                            </div>
                            <input type="text" class="form-control" id=""
                                placeholder="Search by school name, school_code" />
                            <div class="input-group-append">
                                <button class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="main-card mb-3 card">
                <div class="card-header">
                    <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
                    Transfer &nbsp;
                    <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question"
                            aria-hidden="true"></i></b-badge>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                            <span slot="button-content">
                                <font-awesome-icon icon="th" />
                            </span>
                            <div>
                                <button type="button" tabindex="0" class="dropdown-item"
                                    @click="$bvModal.show('make-transfer')">
                                    <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                    <span>Initiate Transfer</span>
                                </button>
                            </div>
                        </b-dropdown>
                    </div>
                </div>
                <b-popover title="Quick Transfer" triggers="hover focus">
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
                                        <tr>
                                            <td> 1</td>
                                            <td>
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                            <img width="42" height="50"
                                                                src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                                                alt="" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                Chuks
                                                            </div>
                                                            <div class="widget-subheading">
                                                                Escapion
                                                            </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="badge badge-danger">
                                                                EFEKF2233
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                            <img width="42" height="50" alt="" class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                Lugbe
                                                            </div>
                                                            <div class="widget-subheading">

                                                            </div>
                                                            <div class="widget-subheading">

                                                            </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="badge badge-danger">
                                                                A33DFRR
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                JSS 3A
                                            </td>

                                            <td>
                                                2022/2023 THIRD TERM
                                            </td>
                                            <td>
                                                <span class="badge badge-danger">
                                                    DECLINED
                                                </span>
                                            </td>
                                            <!-- <td>
                              <span class="badge" :class="{'badge-info':user.to_status == 'pending', 'badge-danger' : user.to_status == 'declined', 'badge-success' : user.to_status == 'accept'}"  >
                                  {{user.to_status}}
                              </span>
                          </td> -->
                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div>
                                                            <button tapproveTransferype="button" tabindex="0"
                                                                class="dropdown-item">
                                                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Add to class</span>
                                                            </button>
                                                        </div>

                                                        <!-- Add an empty div for the 'declined' status -->
                                                        <!-- <div v-else></div> -->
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
                <div class="card-footer"></div>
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
// import ChangeClass from "../../Core/Registration/Partials/ChangeClass.vue";
export default {
    components: {
        Transfer,
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        toastr,
        // ChangeClass,
        "v-select": vSelect,
    },
    data: () => ({
        // heading: "OUTWARD STUDENT TRANSFER",
        // subheading: "Transfer Student to other schools",
        // icon: "pe-7s-user icon-gradient bg-tempting-azure",
        loading: false,
        // quickTransfer: { data: [] },
        // currentTab: "tab1",
        // my_modal: Object,
        // schools: [],
        // school_programmes: {},
        // user_info: {},
        // filters: {
        //     school_category: "private",
        // },
        // session_term: {},
        // lgas: {},
        // school_adm_cat: {},
        // school_type: {},
        // localGovt: {},
    }),
    methods: {

    },
    mounted() {
        // this.getTransferHistory();
        // this.getSessionTerm();
        // this.getSchoolType();
        // this.getSchoolAdmissionCategory();
        // this.fetchMoestLgas();
    },
};
</script>

<style></style>
