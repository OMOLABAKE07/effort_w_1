<template>
  <div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-body">
        <stats :statistics="statistics" :key="componentKey"/>
      </div>
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div
          v-if="filter.classDescId != ''"
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Registered Students for {{classDescName}}
        </div>

        <div
          v-else
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Registered Students
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session-Term</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.sessTermId"
                @change="searchRegistered"
              >
                <option value="">-- Select Session Term --</option>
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
          <div class="col-md-3 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Programme</span>
                </div>
                <select class="form-control custom-select" v-model="filter.progId" @change="getClasses(); searchRegistered()">
                    <option value="">-- Select Programme -- </option>
                    <option v-for="program in programmes" :key="program.id" :value="program.id">
                        {{program.prog_name}}
                    </option>
                </select>
              </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Class</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.classDescId"
                @change="searchRegistered(); setClassName(filter.classDescId)"
                ref="sess"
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
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Name Filter</span>
              </div>
              <input
                type="text"
                @keyup.enter="searchRegistered"
                v-model="filter.search"
                class="form-control"
              />
            </div>
          </div>
        </div>
        <div>
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="3%">#</th>
                <th width="11%">Session-Term</th>
                <th width="22%">Full Details</th>
                <th>Programme</th>
                <th width="6%">Class</th>
                <th width="10%">Study Mode</th>
                <th width="5%">Gender</th>
                <th>Bursary Pay Category</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(reg_std, index) in filteredStudents"
                :key="reg_std.id"
              >
                <td>
                  {{ index + 1 }}
                </td>
                <td>
                  {{ reg_std.sesname + " - " + reg_std.term_name }}
                </td>
                <td>
                  <div class="img float-left mr-3">
                    <a href="" target="_blank"
                      ><img
                        class="img-fluid rounded-circle"
                        :src="reg_std.image"
                        alt="Student Image"
                    /></a>
                  </div>
                  <div class="float-left details">
                    <p>{{ reg_std.fullname }}</p>
                    <p style="font-size: 12px !important">
                      {{ reg_std.user_id }}
                    </p>
                  </div>
                </td>
                <td>
                  {{ reg_std.prog_name }}
                </td>
                <td>
                  {{ reg_std.className }}
                </td>
                <td>
                  {{ reg_std.studymode_name }}
                </td>
                <td>
                  {{ reg_std.sex }}
                </td>
                <td>
                  {{ reg_std.pay_category }}
                </td>
                <td>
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
                      <!--<div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.view_details'
                          )
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <inertia-link
                            style="width: 100% !important"
                            :href="$route('app.profile', { id: reg_std.id })"
                            class="profile"
                            >View Details</inertia-link
                          >
                        </button>
                      </div-->
                      <div
                        v-if="
                          userHasPermission(
                            'bursary.student.paycategory.edit'
                          )
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('change-pay-cat');
                            setCurrentStudent(reg_std);
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Edit Pay Category</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-if="regStudents.data == ''" class="alert alert-info text-center">
          <h5>No Student record found !!</h5>
        </div>
      </div>
      <div v-if="regStudents.data != ''" class="text-right card-footer">
        <pagination
          :links="regStudents.links"
          v-on:fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>
    <!-- </div> -->

    <!-- Change Student Pay Category -->
    <b-modal
      v-if="userHasPermission('bursary.student.paycategory.edit')"
      size="lg"
      id="change-pay-cat"
      hide-footer
      :title="
        'Change Payment Category for ' +
        currentStudent.fullname +
        ' ' +
        '(' +
        currentStudent.user_id +
        ')'
      "
    >
      <change-pay-cat
        @category-updated="showAdded"
        :student="currentStudent"
        :my_modal="this.$bvModal"
      />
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
import ChangePayCategory from "./Change-pay-category";
import StudentRegStatistics from './StudentRegStatistics';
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
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    //stats: Statistics,
    "change-pay-cat": ChangePayCategory,
    "stats": StudentRegStatistics,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Student Registration",
    };
  },
  mounted() {
    this.reloadData();
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      sesTermAll: "",
      subschid: this.$cookies.get("current_sub_school"),
      programmes: {},
      class_descriptions: {},
      classDescName: "",
      regStudents: { data: [] },
      filter: {
        search: "",
        sessTermId: "",
        classDescId: "",
        progId: ""
      },
      currentStudent: {},
      currentPg: false,
      stats: {},
      componentKey: 0,
      statistics: {}
    };
  },
  methods: {
    showRegStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("bursary.registration.students");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.regStudents = res.data;
          this.regStudents.data.forEach((student) => {
            if (student.mname == null) {
              Object.assign(student, {
                fullname: student.lname + "  " + student.fname,
              });
            } else {
              Object.assign(student, {
                fullname:
                  student.lname + "  " + student.fname + "  " + student.mname,
              });
            }
            if (
              student.parent_mname == null &&
              student.parent_fname == null &&
              student.parent_lname == null
            ) {
              Object.assign(student, { parentFullname: "-" });
            } else if (student.parent_mname == null) {
              Object.assign(student, {
                parentFullname:
                  student.parent_lname + "  " + student.parent_fname,
              });
            } else {
              Object.assign(student, {
                parentFullname:
                  student.parent_lname +
                  "  " +
                  student.parent_fname +
                  "  " +
                  student.parent_mname,
              });
            }
            Object.assign(student, {
              className:
                student.class_name + "  " + student.arm_name.toUpperCase(),
            });
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.showRegStudents(this.filter, k);
      this.currentPg = k;
    },
    getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses() {
      this.loading = true;
      this.filter.classDescId = '';
      axios
        .post("/bursary/registration/classes", {progId: this.filter.progId})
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
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllProgrammes(){
      this.loading = true;
      axios
          .get("/bursary/registration/programme")
          .then((res) => {
              this.programmes = res.data;         
          })
          .catch((err) => {
              swal("Error", this.getMessage('failedMessage'), "error");
          })
          .finally(() => {
              this.loading = false;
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
    setCurrentStudent(data) {
      this.currentStudent = data;
    },
    showAdded(response) {
      this.showRegStudents(this.filter, this.currentPg);
      this.getRegStudentStats(this.filter);
      this.componentKey += 1;
      this.duplicates = response;
    },
    searchRegistered() {
      this.showRegStudents(this.filter);
      this.getRegStudentStats(this.filter);
    },
    getRegStudentStats(filters = null, url = false){
      let uri = url ? url : this.$route("bursary.registration.statistics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.statistics = res.data.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Registered Students Statistics ", "error");
        })
        .finally(() => {});
    },
    reloadData() {
      this.getAllTerm();
      this.getClasses();
      this.showRegStudents();
      this.getAllProgrammes();
      this.getRegStudentStats();
    },
    closeMe(param) {
      this.$bvModal.hide(param);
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
        swal("Error", "Unable to fetch active session-term", "error");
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
    'filter.sessTermId':function(){
      this.showRegStudents(this.filter);
      this.getRegStudentStats(this.filter);
    }
  }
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
.details p {
  margin-bottom: 0.3rem !important;
}

.b-dropdown .dropdown-menu{
  min-width: 18rem !important;
}
</style>