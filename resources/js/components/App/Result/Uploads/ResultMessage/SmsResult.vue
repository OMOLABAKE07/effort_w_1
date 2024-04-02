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
                      <h1 class="font-size-xxl"><strong>300</strong></h1>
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
                      <h1 class="font-size-xxl"><strong>300</strong></h1>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-4 col-xl-4">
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
            </div>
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
                    @change="getSubjectTeacherAllocation()"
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
                    @change="
                      getClasses();
                      searchSubjectAllocation();
                    "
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
                    @change="
                      getSubject();
                      searchSubjectAllocation();
                    "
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
                <div class="input-group">
                  <div class="input-group-append">
                    <span class="input-group-text">Student</span>
                  </div>
                  <input
                    type="text"
                    placeholder="Name or User ID"
                    class="form-control"
                  />
                </div>
              </div>
              <div class="col-md-6 text-center">
                <button class="btn btn-success">Fetch Parent Number</button>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="row p-3 d-flex justify-content-between">
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6">
              <div class="card-hover-shadow mb-3 card">
                <div class="card-body">
                  <table
                    class="table table-striped table-sm table-bordered table-hover table-responsive-sm"
                  >
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <thead>
                      <tr class="text-left">
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Parent Line</th>
                        <th>status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="font-weight-bolder">
                        <td>1</td>
                        <td class="font-weight-bold">
                          <strong>Akindeyin Isiaka</strong><br />
                          FUNMC/212
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div
                            class="badge badge-pill badge-success text-center"
                          >
                            Sent
                          </div>
                        </td>
                        <td class="text-center">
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
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Remove</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>2</td>
                        <td class="font-weight-bold">
                          <strong>Ademilade Feyi</strong><br />
                          FUNMC/213
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div
                            class="badge badge-pill badge-success text-center"
                          >
                            Sent
                          </div>
                        </td>
                        <td class="text-center">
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
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Remove</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>3</td>
                        <td class="font-weight-bold">
                          <strong>Alabi Joseph</strong><br />
                          FUNMC/214
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div
                            class="badge badge-pill badge-success text-center"
                          >
                            Sent
                          </div>
                        </td>
                        <td class="text-center">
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
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Remove</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>4</td>
                        <td class="font-weight-bold">
                          <strong>lamidi John</strong><br />
                          FUNMC/215
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div class="badge badge-pill badge-warning">
                            Pending
                          </div>
                        </td>
                        <td class="text-center">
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
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Remove</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>5</td>
                        <td class="font-weight-bold">
                          <strong>Alabi Joseph</strong><br />
                          FUNMC/202
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div class="badge badge-pill badge-warning">
                            Pending
                          </div>
                        </td>
                        <td class="text-center">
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
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Remove</span>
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
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6 pb-5">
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
                <p class="mt-3">demo.edutams.net</p>
              </div>
              <div class="mt-3">
                <button type="button" class="mr-2 btn btn-success float-right">
                  Send Result
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
      allocation: {},
    };
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
  methods: {
    getProgramme() {
      this.loading = true;
      axios
        .get("/result/messaging/get_programme_result_message")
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
</style>