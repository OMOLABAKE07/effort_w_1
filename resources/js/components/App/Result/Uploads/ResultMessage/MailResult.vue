<template>
  <div>
    <div class="main-card mb-4 card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />

      <div class="card-body">
        <div
          class="row mb-4"
          style="border-bottom: 1px solid #dddddd !important"
        >
          <div class="col-md-6">
            <div class="card mb-3 widget-content pink" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">
                    <strong>Total</strong>
                  </div>
                  <div class="widget-subheading text-dark">
                    Result sent by mail
                  </div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-dark">
                    <h1 class="font-weight-bold">300</h1>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card mb-3 widget-content pink" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">
                    <strong>Total</strong>
                  </div>
                  <div class="widget-subheading text-dark">
                    Result sent in Active Term
                  </div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-dark">
                    <h1 class="font-weight-bold">600</h1>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- <div class="card-body"> -->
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
                    ses_term.session.sesname + " - " + ses_term.term.term_name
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
                <span class="input-group-text" v-if="getClassesLoading == true">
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
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-append">
                <span class="input-group-text">Student</span>
              </div>
              <input
                data-v-d1e39166=""
                type="text"
                placeholder="Name or User ID"
                class="form-control"
              />
            </div>
          </div>
          <div class="col-md-6 ml-auto">
            <button
              data-v-d1e39166=""
              class="btn btn-success float-right ms-4 btn-deep"
            >
              Fetch Parent Mail
            </button>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <table
                  class="table table-sm table-striped table-bordered table-hover table-responsive-sm font-weight-bold"
                >
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Student name</th>
                      <th>Parent Mail</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>
                        Akindehin Isiaka <br />
                        FUNMC/212
                      </td>
                      <td>akindeyin@gmail.com</td>
                      <td class="text-center">
                        <button
                          class="ml-1 badge badge-pill badge-success badge-success"
                        >
                          sent
                        </button>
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
                    <tr>
                      <td>2</td>
                      <td>
                        Ademilade feyi <br />
                        FUNMC/212
                      </td>
                      <td>ademil@gmail.com</td>
                      <td class="text-center">
                        <button
                          class="ml-1 badge badge-pill badge-success badge-success"
                        >
                          sent
                        </button>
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
                    <tr>
                      <td>3</td>
                      <td>
                        Alabi Joseph <br />
                        FUNMC/212
                      </td>
                      <td>alabi@gmail.com</td>
                      <td class="text-center">
                        <button
                          class="ml-1 badge badge-pill badge-success badge-success"
                        >
                          sent
                        </button>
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
                    <tr>
                      <td>4</td>
                      <td>
                        Lamidi John <br />
                        FUNMC/212
                      </td>
                      <td>john@gmail.com</td>
                      <td class="text-center">
                        <button
                          class="ml-1 badge badge-pill badge-success badge-warning"
                        >
                          pending
                        </button>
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
                    <tr>
                      <td>5</td>
                      <td>
                        Lamidi John <br />
                        FUNMC/212
                      </td>
                      <td>john@gmail.com</td>
                      <td class="text-center">
                        <button
                          class="ml-1 badge badge-pill badge-success badge-warning"
                        >
                          pending
                        </button>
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
              <div class="col-md-6">
                <div class="card parent p-5 text-bold">
                  <p><b>Dear Parent,</b> <br /></p>
                  <p>
                    (Adebayo Seun) Result for the first Term 2023/2024 Academic
                    Session <br />
                  </p>
                  <p><b>Download Result here:</b> <br /></p>
                  <a href="#" style="color: green"
                    >https//ademolabadmus-Result-jss2.potters-college.net</a
                  ><br />
                  <p>
                    You can login to the School portal to download your child
                    Result <br />
                  </p>
                  <p>Regards, <br /></p>
                  <p>Potter's Model College</p>
                </div>
                <button
                  data-v-d1e39166=""
                  class="btn btn-success print float-right mt-3"
                >
                  Send Result
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- create quiz name  -->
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
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Payment List",
      subheading: "Manage Payment List",
      icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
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
.ratingstyle .Rate__star {
  padding: 0 !important;
}

.pink {
  background-color: #fff5f5 !important;
}

.btn-deep {
  background-color: #157323 !important;
}

.parent {
  border: 1px solid green;
  font-size: 16px;
  font-weight: 20px;
}
</style>
