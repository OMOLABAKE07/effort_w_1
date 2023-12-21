<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <div class="card">
      <div class="card-body">
        <div class="row mb-5">
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session-Term</span>
              </div>
              <select class="form-control custom-select" v-model="filter.sessTermId">
                <!-- <option value="">-- Select Term --</option> -->
                <option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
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
              <select class="form-control custom-select" v-model="filter.progId">
                <!-- <option value="">-- Select Programme -- </option> -->
                <option v-for="program in programmes" :key="program.id" :value="program.id">
                  {{ program.prog_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Class</span>
              </div>
              <select class="form-control custom-select" v-model="filter.classDescId" ref="sess">
                <!-- <option value="">-- Select Class --</option> -->
                <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                  :value="class_desc.class_description_id">
                  {{ class_desc.className }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-4"
            v-if="userHasPermission('setup.registration.student_registration.create') && registration.length">
            <button type="button" tabindex="0" class="btn btn-primary btn-block" @click="registerAllSubject()">
              <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
              <span> Register Subjects for all Students</span>
            </button>
          </div>
          <div class="col-md-4">
            <button type="button" tabindex="0" class="btn btn-danger btn-block" @click="clearUnregisteredSubject()">
              <i class="pe-7s-trash icon-gradient bg-grow-early mr-2"></i>
              <span> Clear Unregistered Subjects</span>
            </button>
          </div>

        </div>

        <div v-if="filter.sessTermId && filter.classDescId && filter.progId">
          <div class="table-responsive" v-if="registration.length > 0">
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th class="text-center" v-for="(prog_subj, index) in prog_subjects" :key="index"
                    style="font-size: 12px !important">
                    {{ prog_subj.subject_code }} <br />
                    <div v-if="userHasPermission('setup.registration.student_registration.register_course')"
                      class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"
                        @click="regPerticularSubject(prog_subj)"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                        @click="deRegPerticularSubject(prog_subj)"></i>
                    </div>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(reg, i) in registration" :key="i">
                  <td width="2%">{{ i + 1 }}</td>
                  <td width="20%" style="font-size: 12px">{{ reg.lname }} {{ reg.fname }} ({{ reg.reg_id }}) </td>
                  <td width="5%" v-for="subj in reg.subjects" :key="subj.id" class="text-center">
                    <div :id="'spin' + subj.subj_id + i" class="mySpin">
                      <span class="fa fa-spinner fa-spin fa-2x"></span>
                    </div>
                    <div :id="'mark' + subj.subj_id + i">
                      <i style="cursor:pointer" class="pe-7s-check pe-2x font-weight-bold text-success"
                        v-if="subj.status === true"
                        @click="addOrRemoveCourse(reg.user_id, reg.session_term_id, subj.subj_id, reg.reg_id, i)"></i>
                      <i style="cursor:pointer" class="pe-7s-close-circle pe-2x font-weight-bold text-danger" v-else
                        @click="addOrRemoveCourse(reg.user_id, reg.session_term_id, subj.subj_id, reg.reg_id, i)"></i>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="alert alert-info text-center">
            <b>No student registered for this class.</b>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Pagination from "@/AppLayouts/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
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
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      sesTermAll: "",
      programmes: {},
      class_descriptions: {},
      classDescName: "",
      prog_subjects: [],
      filter: {
        search: "",
        sessTermId: "",
        classDescId: "",
        progId: ""
      },
      registration: [],
    };
  },
  methods: {
    getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses() {
      this.loading = true;
      this.filter.classDescId = '';
      axios
        .post("/registration/classes", { progId: this.filter.progId })
        .then((res) => {
          this.class_descriptions = res.data;
          this.filter.classDescId = res.data[0].class_description_id;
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
          this.loading = false;
        });
    },
    getAllProgrammes() {
      this.loading = true;
      axios
        .get("/registration/programme")
        .then((res) => {
          this.programmes = res.data;
          this.filter.progId = res.data[0].id
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    //get course registrations
    registeredCourses() {
      if (this.filter.sessTermId && this.filter.classDescId && this.filter.progId) {
        this.loading = true;
        axios({
          method: 'post',
          url: this.$route("academics.get.registered-courses"),
          data: {
            sessTermId: this.filter.sessTermId,
            classDescId: this.filter.classDescId,
            progId: this.filter.progId,
          }
        })
          .then((res) => {
            this.prog_subjects = res.data.prog_subj;
            this.registration = res.data.stud_reg;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },
    //add or remove registration
    addOrRemoveCourse(user_id, session_term_id, subj_id, reg_id, index) {
      document.getElementById('spin' + subj_id + index).style.display = 'block';
      document.getElementById('mark' + subj_id + index).style.display = 'none';
      if (this.filter.sessTermId && this.filter.classDescId && this.filter.progId) {
        axios({
          method: 'post',
          url: this.$route("academics.register-course"),
          data: {
            sessTermId: session_term_id,
            user_id: user_id,
            subj_id: subj_id,
            reg_id: reg_id,
          }
        })
          .then((res) => {
            this.registeredCourses();
            toastr["success"](this.getMessage('SuccessMessage'), "Success");

          })
          .catch((err) => {
            toastr["error"]('cannot delete this course registration', "error");
          })
          .finally(() => {
            document.getElementById('mark' + subj_id + index).style.display = 'block';
            document.getElementById('spin' + subj_id + index).style.display = 'none';
          });
      }
    },
    regPerticularSubject(subject) {
      this.$swal({
        icon: "warning",
        title: "Register " + subject.subject_name + " for all student",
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
          this.loading = true
          this.filter.subject_id = subject.subj_id
          axios({
            method: 'post',
            url: this.$route("academics.register-course-for-class-students"),
            data: this.filter
          })
            .then((res) => {
              toastr.success('Operation Successful', "success");
              this.loading = false;
              this.registeredCourses();
            })
            .catch((err) => {
              this.loading = false
              toastr.error('Error Registering Subjects for Students', "error");
            })
            .finally(() => {
              this.loading = false
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });

    },
    deRegPerticularSubject(subject) {
      this.$swal({
        icon: "warning",
        title: "Remove " + subject.subject_name + " for all student",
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
          this.loading = true
          this.filter.subject_id = subject.subj_id
          axios({
            method: 'post',
            url: this.$route("academics.de-register-course-for-class-students"),
            data: this.filter
          })
            .then((res) => {
              toastr.success('Operation Successful', "success");
              this.loading = false;
              this.registeredCourses();
            })
            .catch((err) => {
              this.loading = false
              toastr.error('Error Registering Subjects for Students', "error");
            })
            .finally(() => {
              this.loading = false
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });

    },
    registerAllSubject() {
      this.$swal({
        icon: "warning",
        title: "Register all Subjects",
        text: "Are you sure you want to Perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true
          axios({
            method: 'post',
            url: this.$route("academics.register-all-course-for-class-students"),
            data: this.filter
          })
            .then((res) => {
              toastr.success('Operation Successful', "success");
              this.loading = false;
              this.registeredCourses()
            })
            .catch((err) => {
              this.loading = false
              toastr.error('Error Registering Subjects for Students', "error");
            })
            .finally(() => {
              this.loading = false
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });

    },
    clearUnregisteredSubject() {
      this.$swal({
        icon: "warning",
        title: "Clear Unregistered Subjects",
        text: "Are you sure you want to clear unregistered subjects for all students?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          // Call the backend API to clear unregistered subjects
          axios
            .post(this.$route("academics.clear-unregistered-subjects"), {
              sessTermId: this.filter.sessTermId,
              classDescId: this.filter.classDescId,
              progId: this.filter.progId,
            })
            .then((res) => {
              toastr.success('Operation Successful', "success");
              this.loading = false;
              this.registeredCourses();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error('Error clearing unregistered subjects', "error");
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
  beforeCreate() {
    this.loading = true;
    axios
      .get(this.$route("sessionterm.active"))
      .then((res) => {
        this.filter.sessTermId = res.data.data.id;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active session-term", "error");
      })
      .finally(() => {
        this.loading = false;
      });
  },
  watch: {
    'filter.sessTermId': function () {
      this.getAllProgrammes();
      this.registeredCourses();

    },
    'filter.progId': function () {
      this.getClasses();
    },
    'filter.classDescId': function () {
      this.registeredCourses();
    },
  },
  mounted() {
    this.getAllTerm();
  },
}
</script>

<style>
.mySpin {
  display: none;
}
</style>
