<template>
  <div>
    <div class="main-card mb-3">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="mb-3 card p-3">
          <div class="row">
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card mt-3 widget-content bg-pink"
                style="height: 130px"
              >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      <h5 class="text-dark font-weight-bold">
                        <strong>Total</strong>
                      </h5>
                    </div>
                    <div class="widget-subheading">
                      <h6 class="text-dark">
                        <strong class="text-dark">Result sent by SMS</strong>
                      </h6>
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers">
                      <h1 class="font-size-xxl">
                        <strong>{{ total_active_sess_term_result_sms }}</strong>
                      </h1>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card mt-3 widget-content bg-pink"
                style="height: 130px"
              >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      <h5 class="text-dark font-weight-bold">
                        <strong>Total</strong>
                      </h5>
                    </div>
                    <div class="widget-subheading">
                      <h6 class="text-dark">
                        <strong class="text-dark"
                          >Result sent in active term</strong
                        >
                      </h6>
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers">
                      <h1 class="font-size-xxl">
                        <strong>{{ total_result_sms }}</strong>
                      </h1>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card mt-3 widget-content bg-pink"
                style="height: 130px"
              >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      <h5 class="text-dark font-weight-bold">
                        <strong>Total</strong>
                      </h5>
                    </div>
                    <div class="widget-subheading">
                      <h6 class="text-dark">
                        <strong class="text-dark">Remaining Units</strong>
                      </h6>
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers">
                      <h1 class="font-size-xxl">
                        <strong>{{ unitBought }}</strong>
                      </h1>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- <div class="col-sm-12 col-md-4 col-xl-4">
              <div
                class="card no-shadow rm-border bg-transparent widget-chart text-left d-block pt-4"
              >
                <div
                  class="card mb-2 widget-content lightblue"
                  style="height: 70px"
                >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">
                        <h5 class="text-dark font-weight-bold">
                          <strong>Total</strong>
                        </h5>
                      </div>
                      <div class="widget-subheading">
                        <h6 class="text-dark">
                          <strong>Remaining Units</strong>
                        </h6>
                      </div>
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers">
                        <h1 class="font-size-xxl bg-blue p-1">
                          <strong>300</strong>
                        </h1>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="p-2 btn-alternate text-center text-white br">
                  <h5>Buy More Units</h5>
                </div>
              </div>
            </div> -->
          </div>
        </div>
        <div class="card mb-3">
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-4 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Session-Term</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.sessTermId"
                  >
                    <option value="">-- Select Term --</option>
                    <option
                      v-for="ses_term in sesTermAll"
                      :key="ses_term.id"
                      :value="ses_term.id"
                    >
                      {{
                        ses_term.session.sesname +
                        " - " +
                        ses_term.term.term_name
                      }}
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-4 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Programme</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.progId"
                    @change="getClasses()"
                  >
                    <option value="">-- Select Programme --</option>
                    <option
                      v-for="prog in programmes"
                      :key="prog.id"
                      :value="prog.id"
                    >
                      {{ prog.prog_name }}
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-4 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span
                      class="input-group-text"
                      v-if="getClassesLoading == true"
                    >
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <span class="input-group-text" v-else>Class</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.classDescId"
                  >
                    <option value="">-- Select Class --</option>
                    <option
                      v-for="class_desc in class_descriptions"
                      :key="class_desc.class_description_id"
                      :value="class_desc.class_description_id"
                    >
                      {{ class_desc.className }}
                    </option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Student</span>
                  </div>
                  <input
                    class="form-control"
                    v-model="filter.search"
                    type="text"
                    placeholder="Search By lastName,firstName or User ID"
                    :disabled="!smsDataload"
                  />
                  <div class="input-group-append">
                    <button
                      type="button"
                      class="input-group-text"
                      @click="FetchSmsData()"
                    >
                      Search
                    </button>
                  </div>
                </div>
              </div>
              <div
                class="col-md-6 text-center"
                v-if="filter.classDescId && filter.progId && filter.sessTermId"
              >
                <button
                  class="btn btn-success"
                  type="button"
                  @click="populate()"
                >
                  Fetch Parent Number
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="card px-3">
          <div
            class="row p-3 d-flex justify-content-between"
            v-if="smsDataload"
          >
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6">
              <div class="card-hover-shadow mb-3 card" v-if="loader">
                <div class="card-body">
                  <div class="scroll-area-lg">
                    <button
                      v-if="checkedData != null && checkedData.length > 0"
                      type="button"
                      class="mr-2 btn btn-alternate float-right mb-3"
                      @click="ResendSms"
                    >
                      Resend Result
                    </button>
                    <table
                      class="table table-striped table-sm table-bordered table-hover table-responsive-sm mt-2"
                    >
                      <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <thead>
                        <tr class="text-left">
                          <th
                            class="d-flex justify-content-between"
                            v-if="show"
                          >
                            <input
                              type="checkbox"
                              v-model="selectAll"
                              ref="rolesSelected"
                              @change="calcSelected"
                            />
                            <span class="ml-1">Resend</span>
                          </th>
                          <th width="5%">#</th>
                          <th>Student Name</th>
                          <th>Parent Line</th>
                          <th>status</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(user, index) in smsData" :key="index">
                          <td v-if="user.res_msg_status == 'sent'">
                            <input
                              type="checkbox"
                              v-model="selected"
                              :value="user.res_msg_id"
                              number
                              :name="'check' + index"
                              :checked="user.res_msg_id"
                              @change="calcSelected"
                            />
                          </td>
                          <td
                            v-if="user.res_msg_status == 'pending' && show"
                          ></td>
                          <td>{{ index + 1 }}</td>
                          <td>
                            <strong>{{
                              user.lname + " " + user.fname + " " + user.mname
                            }}</strong
                            ><br />
                            <span>
                              {{ user.user_id }}
                            </span>
                          </td>
                          <td class="text-center">
                            {{ user.res_msg_phone_number }}
                          </td>
                          <td>
                            <span
                              class="badge"
                              :class="{
                                'badge-warning':
                                  user.res_msg_status == 'pending',
                                'badge-success': user.res_msg_status == 'sent',
                              }"
                            >
                              {{ user.res_msg_status }}
                            </span>
                          </td>
                          <td class="text-center">
                            <span
                              @click="
                                form.id = user.res_msg_id;
                                form.phone = user.res_msg_phone_number;
                                $bvModal.show('edit-phone');
                              "
                              style="cursor: pointer"
                              class="text-success font-weight-bolder"
                            >
                              Edit
                            </span>
                            <span>|</span>
                            <span
                              @click="
                                deleteStudent(
                                  user.res_msg_id,
                                  user.reg_id,
                                  index
                                )
                              "
                              style="cursor: pointer"
                              class="text-danger font-weight-bolder"
                            >
                              Delete
                            </span>
                            <!-- <p
                              class="d-flex justify-content-kbetween remove-space"
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="btn btn-alternative btn-sm"
                                title="Edit"
                                @click="
                                  form.id = user.res_msg_id;
                                  form.phone = user.res_msg_phone_number;
                                  $bvModal.show('edit-phone');
                                "
                              >
                                <i
                                  class="pe-7s-note text-primary font-weight-bolder mr-2"
                                ></i>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                title="Remove"
                                @click="
                                  deleteStudent(
                                    user.res_msg_id,
                                    user.reg_id,
                                    index
                                  )
                                "
                              >
                                <i
                                  class="pe-7s-trash text-danger font-weight-bolder mr-2"
                                ></i>
                              </button>
                            </p> -->
                          </td>

                          <!-- <td class="text-center">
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
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      form.id = user.res_msg_id;
                                      form.phone = user.res_msg_phone_number;
                                      $bvModal.show('edit-phone');
                                    "
                                  >
                                    <i
                                      class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                    ></i>
                                    <span>Edit </span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      deleteStudent(
                                        user.res_msg_id,
                                        user.reg_id,
                                        index
                                      )
                                    "
                                  >
                                    <i
                                      class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                    ></i>
                                    <span>Remove</span>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                          </td> -->
                        </tr>
                      </tbody>
                    </table>
                    <button
                      v-if="checkedData != null && checkedData.length > 0"
                      type="button"
                      class="mr-2 btn btn-alternate float-right mt-2"
                      @click="ResendSms"
                    >
                      Resend Result
                    </button>
                  </div>
                </div>
                <div class="card-footer">
                  <!-- <pagination
                    :links="smsData.links"
                    v-on:fetchDataFrom="getNextPage($event)"
                  ></pagination> -->
                </div>
              </div>
              <div class="row" v-else>
                <div class="col-md-12">
                  <div class="alert alert-warning text-center p-3 my-5">
                    <h4>No Student For the class Select</h4>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6 pb-5">
              <h5 class="mt-2">Sample SMS</h5>

              <div class="card p-5 fw-bold card-border">
                <h6><b>Dear Parent,</b></h6>
                <p class="mt-3">
                  <b>Result for 1st Term 2023/2024 Session is ready.</b>
                </p>
                <p class="mt-3 font-weight-bold">
                  <b><strong>View Here:</strong></b>
                </p>
                <a class="text-success text-decoration-underline">
                  https//ademolabadmus-result-jss2.potters-college.net</a
                >
              </div>
              <div class="mt-3" v-if="loader">
                <button
                  type="button"
                  class="mr-2 btn btn-success float-right"
                  @click="sendSms"
                >
                  Send Result
                </button>
              </div>
            </div>
          </div>
          <div class="row" v-else>
            <div class="col-md-12">
              <div class="alert alert-warning text-center p-3 my-5">
                <h4>Select The Filters to Fetch Student</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create Multiple Entry  -->
    <b-modal size="md" id="edit-phone" hide-footer>
      <template v-slot:modal-title> Edit Parent Phone </template>

      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <form @submit.prevent="editpHONE">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Phone</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    placeholder="08012345678"
                    v-mask="'###########'"
                    v-model="form.phone"
                    required
                  />
                </div>
                <!-- <p class="text-danger ml-2">{{validationError('name')}}</p> -->
              </div>
            </div>
          </div>
          <div class="d-block text-right card-footer">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              Update Parent Phone Number
            </button>
          </div>
        </form>
      </div>
    </b-modal>
    <b-modal size="md" id="buy-unit" hide-footer :title="'Buy More SMS Units'">
      <buy-unit :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
import buyUnit from "@/components/App/Messaging/SMS/buy-unit";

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
        progId: "",
      },
      programmes: {},
      smsData: {},
      currentPg: false,
      smsDataload: false,
      loader: false,
      form: {
        phone: "",
        id: "",
      },
      total_active_sess_term_result_sms: 0,
      total_result_sms: 0,
      st_active: "",
      selected: [],
      checkedData: null,
      show: false,
    };
  },
  props: {
    unitBought: Number,
    getSmsSubscription: Function,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Pagination,
    "buy-unit": buyUnit,
  },
  computed: {
    selectAll: {
      get() {
        return (
          this.selected.length === this.smsData.length &&
          this.smsData.length > 0
        );
      },
      set(value) {
        if (value) {
          this.selected = this.smsData.map((user) => user.res_msg_id);
        } else {
          this.selected = [];
        }
        this.calcSelected();
      },
    },
  },
  methods: {
    toggleSelectAll() {
      this.selectAll = !this.selectAll;
    },
    calcSelected() {
      this.checkedData = this.smsData.filter((user) =>
        this.selected.includes(user.res_msg_id)
      );
    },

    deleteStudent(rec, stu_reg_id, idx) {
      this.$swal({
        icon: "warning",
        title: "Delete Student For Sms",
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

          this.smsData.splice(idx, 1);

          axios
            .post(this.$route("result.messaging.sms.delete"), {
              id: rec,
              reg_id: stu_reg_id,
            })
            .then(({ data }) => {
              this.loading = false;

              toastr["success"]("operation Successful", "success");
            })
            .catch((err) => {
              this.loading = false;
              this.$swal("Error", "Operation Failed", "error");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    editpHONE() {
      this.loading = true;

      axios
        .post(this.$route("invoice.messaging.sms.update_phone"), this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("Parent Phone Changed");
          this.FetchSmsData();
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          // toastr.error("Unable to perform action");
        })
        .finally(() => {
          this.loading = false;
          this.closeMe();
        });
    },
    closeMe() {
      this.$bvModal.hide("edit-phone");
    },
    getProgramme() {
      this.loading = true;
      axios
        .get("/result/messaging/get_programme_result_message")
        .then((res) => {
          console.log(res);
          // this.programmes = res.data;
          // this.filter.progId = this.programmes[0].id;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses() {
      this.filter.classDescId = "";
      this.getClassesLoading = true;
      axios
        .post(this.$route("result.messaging.get_all_classes_result_message"), {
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
    populate() {
      this.loading = true;
      let uri = this.$route("result.messaging.sms.all");
      this.loading = true;
      axios
        .post(uri, {
          filter: this.filter,
        })
        .then((res) => {
          this.FetchSmsData();
          // this.smsData = res.data.data;
          // this.smsDataload = true;
          this.loading = true;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Fetch sms data");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },
    getAnalytic() {
      this.loading = true;
      axios
        .get("/result/messaging/sms/analytic")
        .then((res) => {
          this.total_active_sess_term_result_sms =
            res.data.total_active_sess_term_result_sms;

          this.total_result_sms = res.data.total_result_sms;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    FetchSmsData(filters = null, url = false) {
      this.filter.sessTermId = this.st_active;
      this.loading = true;
      let uri = url ? url : this.$route("result.messaging.sms.fetch_sms");
      this.loading = true;
      axios
        .post(uri, {
          filter: this.filter,
        })
        .then((res) => {
          this.smsData = res.data.data;

          let sentExists = res.data.data.some(
            (ele) => ele.res_msg_status === "sent"
          );

          if (sentExists) {
            this.show = true;
          } else {
            this.show = false;
          }

          this.getAnalytic();
          this.smsDataload = true;
          if (res.data.data.length > 0) {
            this.loader = true;
          } else {
            this.loader = false;
          }
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Fetch sms data");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },
    showModal() {
      this.$bvModal.show("buy-unit");
    },
    sendSms() {
      this.loading = true;
      let uri = this.$route("result.messaging.sms.send_sms");
      this.loading = true;

      let data =
        this.smsData.filter((ele) => ele.res_msg_status == "pending") ||
        this.checkedData;
      // .slice(0, 2);

      axios
        .post(uri, {
          data: data,
          filter: this.filter,
          remain_unit_balance: this.unitBought,
        })
        .then((res) => {
          this.loading = false;

          if (res.status == 200) {
            toastr["success"]("SMS Sent Successfully", "success");
          }
          this.FetchSmsData();
          this.getSmsSubscription();
        })
        .catch((err) => {
          this.loading = false;
          if (err.response.status == 500) {
            const swalWithBootstrapButtons = this.$swal.mixin({
              customClass: {
                confirmButton: "btn btn-alternate btn-lg mr-2 btn-md",
              },
              buttonsStyling: false,
            });
            swalWithBootstrapButtons
              .fire({
                title: `${err.response.data.message}`,
                // text: "You won't be able to revert this!",
                icon: "warning",
                showCloseButton: false,
                showCancelButton: false,
                focusConfirm: false,
                showConfirmButton: true,
                confirmButtonText: "Buy More Units",
              })
              .then((result) => {
                if (result.isConfirmed) {
                  this.showModal();
                }
              });
          }
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },
    ResendSms() {
      this.loading = true;
      let uri = this.$route("result.messaging.sms.send_sms");
      this.loading = true;

      let data = this.checkedData;
      axios
        .post(uri, {
          data: data,
          filter: this.filter,
          remain_unit_balance: this.unitBought,
        })
        .then((res) => {
          this.loading = false;

          if (res.status == 200) {
            toastr["success"]("SMS Sent Successfully", "success");
          }
          this.FetchSmsData();
          this.getSmsSubscription();
        })
        .catch((err) => {
          this.loading = false;
          if (err.response.status == 500) {
            const swalWithBootstrapButtons = this.$swal.mixin({
              customClass: {
                confirmButton: "btn btn-alternate btn-lg mr-2 btn-md",
              },
              buttonsStyling: false,
            });
            swalWithBootstrapButtons
              .fire({
                title: `${err.response.data.message}`,
                // text: "You won't be able to revert this!",
                icon: "warning",
                showCloseButton: false,
                showCancelButton: false,
                focusConfirm: false,
                showConfirmButton: true,
                confirmButtonText: "Buy More Units",
              })
              .then((result) => {
                if (result.isConfirmed) {
                  this.showModal();
                }
              });
          }
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },

    getNextPage(k) {
      this.FetchSmsData(this.filters, k);
      this.currentPg = k;
    },
  },
  watch: {
    "filter.progId": function () {
      // this.getSubjectTeacherAllocation(this.filter);
      this.getClasses();
    },

    "filter.sessTermId": function () {
      // this.getSubjectTeacherAllocation(this.filter);
    },
  },
  // beforeDestroy() {
  //   this.form.phone = this.form.phone;
  // },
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
  mounted() {
    this.getAllTerm();
    this.getProgramme();
    this.getSmsSubscription();
    // this.FetchSmsData();
    this.getAnalytic();
  },
};
</script>

<style scoped>
.brad {
  border-radius: 5px;
}
.bg-blue {
  background: #cbe8fb;
}
.card-border {
  border: 2px solid green;
}
.bg-pink {
  background-color: #fff5f5;
}
.lightblue {
  background-color: rgb(250, 250, 252);
}
.remove-space {
  margin: 0px !important;
  padding: 0px !important;
}
</style>