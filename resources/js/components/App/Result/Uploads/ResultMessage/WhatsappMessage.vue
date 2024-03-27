<template>
  <div>
    <!-- the first card  -->
    <div class="alert alert-warning" role="alert">
      <span class="badge badge-info"><i class="bi bi-telegram"></i></span>
      <span class="mr-2"
        >Here you will be able to send your Student Result via
        <strong class="text-sm">PARENT WHATSAPP</strong></span
      >
    </div>

    <div class="shadow-sm p-2">
      <div class="row mb-0" style="border-bottom: 1px solid #dddddd !important">
        <div class="col-md-6">
          <div class="card mb-3 widget-content TotalBg" style="height: 80px">
            <div class="widget-content-wrapper">
              <div class="widget-content-left">
                <div class="widget-heading text-dark font-weight">
                  <strong>Total</strong>
                </div>
                <div class="widget-subheading text-dark">
                  Result Sent by WhatsApp
                </div>
              </div>
              <div class="widget-content-right">
                <div class="widget-numbers text-dark">
                  <strong> 300 </strong>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card mb-3 widget-content TotalBg" style="height: 80px">
            <div class="widget-content-wrapper">
              <div class="widget-content-left">
                <div class="widget-heading"><strong>Total</strong></div>
                <div class="widget-subheading">Result Sent by WhatsApp</div>
              </div>
              <div class="widget-content-right">
                <div class="widget-numbers text-dark">
                  <strong> 300 </strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- another card body -->

    <div class="card">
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
                type="text"
                placeholder="Name or User ID"
                class="form-control"
              />
            </div>
          </div>
          <div class="col-md-6 ml-auto">
            <button class="btn btnFetch text-white float-right">
              Fetch Parent WhatsApp
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- third main card -->

    <div class="card mt-3">
      <div class="card-body">
        <div class="row">
          <div class="col-md-7">
            <div class="card">
              <table
                class="table table-striped table-sm table-bordered table-hover table-responsive-sm text-left align-middle"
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
                  <tr class="text-left font-weight-bolder">
                    <td>1</td>
                    <td class="font-weight-bold">
                      Akindeyin Isiaka<br />
                      FUNMC/212
                    </td>
                    <td>08144034567</td>
                    <td>
                      <div class="badge badge-pill badge-success">Sent</div>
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
                  <tr class="text-left font-weight-bolder">
                    <td>2</td>
                    <td class="font-weight-bold">
                      Ademilade Feyi<br />
                      FUNMC/213
                    </td>
                    <td>08144034567</td>
                    <td>
                      <div class="badge badge-pill badge-success">Sent</div>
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
                  <tr class="text-left font-weight-bolder">
                    <td>3</td>
                    <td class="font-weight-bold">
                      Alabi Joseph<br />
                      FUNMC/214
                    </td>
                    <td>08144034567</td>
                    <td>
                      <div class="badge badge-pill badge-success">Sent</div>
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
                  <tr class="text-left font-weight-bolder">
                    <td>4</td>
                    <td>
                      lamidi John<br />
                      FUNMC/215
                    </td>
                    <td>08144034567</td>
                    <td>
                      <div class="badge badge-pill badge-warning">Pending</div>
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
                  <tr class="text-left font-weight-bolder">
                    <td>5</td>
                    <td class="font-weight-bold">
                      Adesare Adegbagi<br />
                      FUNMC/202
                    </td>
                    <td>08144034567</td>
                    <td>
                      <div class="badge badge-pill badge-warning">Pending</div>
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

          <div class="col-md-5">
            <div class="card contentPage">
              <p class="dearParent pb-5">
                <span
                  >Dear Parent
                  <br />
                  <b>(Adebayo Seun)</b> Result For First Term 2023/2024 Acadeic
                  Session
                  <br />
                  <b>Download Result Here</b>
                  <br />
                  <a href="#"
                    >http//ademolabadmus-Result-jss2-potter-college.net</a
                  >
                  <br />
                  You can login to the School Portal to download your Child
                  Result
                  <br />
                  Regards
                  <br />
                  Portal'S Modell College</span
                >
              </p>
            </div>
            <button
              class="btn btn-success mt-2 float-right"
              style="background-color: #157324"
            >
              <b>Send Result</b>
            </button>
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
.box {
  padding: 10px;
  text-align: center;
  background: white;
  border-radius: 7px;
  transition: all 0.5s linear;
}

.box:hover {
  padding: 12px;
  background: #fff5f5;
}

th {
  height: 60px;
  vertical-align: center;
}

.TotalBg {
  background-color: #fff5f5;
}

.dearParent {
  line-height: 2;
  padding-left: 25px;
  padding-top: 15px;
}

.contentPage {
  border: 1px solid green;
}

.widget-numbers {
  font-size: 45px;
  font-family: "Lucida Sans", "Lucida Sans Regular", "Lucida Grande",
    "Lucida Sans Unicode", Geneva, Verdana, sans-serif;
}

.btnFetch {
  background-color: #157324;
}
</style>

