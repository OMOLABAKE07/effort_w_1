<template>
  <div v-if="userHasPermission('setup.allocation.class_teacher.create')">
    <b-row>
      <b-col lg="12">
        <div
          v-if="session_term == ''"
          role="alert"
          aria-live="polite"
          aria-atomic="true"
          class="alert alert-danger"
        >
          No active session-term set yet. Please, go back to the appropriate
          menu and set an active session-term for your school.
        </div>
        <div class="main-card mb-3 mt-3 card" v-else>
          <VueElementLoading
            :active="classTeachAllocationLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
              Class Teacher Allocation for {{ session_term }}
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 mb-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Session-Term</span>
                      </div>
                      <select class="form-control custom-select" v-model="ses_term_id">
                          <option value="">-- Select Term -- </option>
                          <option v-for="ses_term in sesTermAll" :key="ses_term.id"
                              :value="ses_term.id">{{ses_term.session.sesname + ' - ' + ses_term.term.term_name}}
                          </option>
                      </select>
                  </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Division</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="div_id"
                    @change="getClassTeacher"
                  >
                    <option value="">-- Select Division --</option>
                    <option
                      v-for="division in divisions"
                      :key="division.id"
                      :value="division.id"
                    >
                      {{ division.div_name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <br />
            <div
              v-if="div_id !== ''"
              role="alert"
              aria-live="polite"
              aria-atomic="true"
              class="alert alert-info"
            >
              Select from classes below and allocate teacher to the class
            </div>
            <div v-if="div_id !== ''" class="mb-3 card card-body">
                <table class="table table-hover">
                  <thead>
                    <th>#</th>
                    <th>Programme</th>
                    <th>Class Name</th>
                    <th>Teachers Name</th>
                    <th></th>
                  </thead>
                  <tbody
                    v-for="(classname, index) in class_teachers"
                    :key="classname.id"
                  >
                    <td>{{ index + 1 }}</td>
                    <td>{{ classname.prog_name }}</td>
                    <td>{{ classname.className }}</td>
                    <td>
                      <select class="form-control" v-model="classname.staff_id" :disabled="ses_term_id != st_active">
                        <option value="">--Choose Teacher--</option>
                        <option
                          v-for="staff in staffs"
                          :key="staff.id"
                          :value="staff.id"
                        >
                          {{
                            staff.user_id == null
                              ? staff.fullname
                              : staff.fullname +
                                " " +
                                "-" +
                                " " +
                                "(" +
                                staff.user_id +
                                ")"
                          }}
                        </option>
                      </select>
                    </td>
                    <td class="text-center" v-if="classname.user_id != null">
                        <button 
                          class="btn btn-dark" 
                          @click="removeAllocation(classname)"
                          :disabled="ses_term_id != st_active"
                        >Remove Allocation</button>
                    </td>
                  </tbody>
                </table>
                <b-row>
                  <b-col
                    v-if="
                      userHasPermission('setup.allocation.class_teacher.create')
                    "
                    lg="12"
                  >
                    <button
                      type="button"
                      tabindex="0"
                      class="btn btn-primary btn-sm float-right"
                      @click="saveSelections"
                    >
                      <!-- <i class="fa fa-spinner fa-spin" v-if="loading"></i> -->
                      <span> Save All</span>
                    </button>
                  </b-col>
                </b-row>
            </div>
          </div>
        </div>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import Vue from "vue";
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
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
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {
    this.reloadData();
  },
  data() {
    return {
      session_term: "",
      divisions: {},
      div_id: "",
      class_teachers: "",
      staffs: {},
      classTeachAllocationLoading: false,
      classDescId: "",
      st_active: Number,
      subschid: this.$cookies.get("current_sub_school"),
      sesTermAll: '',
      ses_term_id: ''
    };
  },

  methods: {
    getActiveSessTerm() {
      axios
        .get(this.$route("sessionterm.active"))
        .then((st) => {
          this.st_active = st.data.data.id;
          this.session_term = st.data.session + " - " + st.data.term;
          this.ses_term_id = st.data.data.id;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch active session-term", "error");
        });
    },
    getAllTerm(){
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
    getClassTeacher(filters = null, url = false) {
        this.classTeachAllocationLoading = true;
        let uri = url
          ? url
          : this.$route("allocation.get_class_teacher", this.div_id);
        axios
          .post(uri, { sess_term: this.ses_term_id })
          .then((res) => {
            this.class_teachers = res.data;
            this.class_teachers.forEach((class_teacher) => {
              Object.assign(class_teacher, {
                className:
                  class_teacher.class_name +
                  "  " +
                  class_teacher.arm_name.toUpperCase(),
              });
              if (class_teacher.user_id == null) {
                Object.assign(class_teacher, { staff_id: "" });
              } else {
                Object.assign(class_teacher, {
                  staff_id: class_teacher.user_id,
                });
              }
            });
          })
          .catch((err) => {
            // swal(
            //   "Error",
            //   this.getMessage("fetchError", ["Class Teacher Allocation"]),
            //   "error"
            // );
          })
          .finally(() => {
            this.classTeachAllocationLoading = false;
          });
    
    },
    getAllStaffs(filters = null, url = false) {
      this.subAllocationLoading = true;
      let uri = url ? url : this.$route("users.position.staff");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.staffs = res.data;
          res.data.forEach((staff) => {
            if (staff.mname == null) {
              Object.assign(staff, {
                fullname: staff.lname + "  " + staff.fname,
              });
            } else {
              Object.assign(staff, {
                fullname: staff.lname + "  " + staff.fname + "  " + staff.mname,
              });
            }
          });
        })
        .catch((err) => {
          // swal("Error", this.getMessage("fetchError", ["Staff"]), "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },
    getAllDivisions() {
      this.classTeachAllocationLoading = true;
      axios
        .get(this.$route("academics.subschool.divisions", this.subschid))
        .then((res) => {
          this.divisions = res.data;
          this.div_id = res.data[0].id;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.classTeachAllocationLoading = false;
        });
    },
    saveSelections() {
      this.classTeachAllocationLoading = true;
      axios({
        method: "post",
        url: this.$route("allocation.classteacher.saveClassTeacherAllocation"),
        data: {
          sess_term: this.ses_term_id,
          divId: this.div_id,
          data: this.class_teachers,
        },
      })
        .then(({ data }) => {
          this.subAllocationLoading = false;
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.getClassTeacher();
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
          this.classTeachAllocationLoading = false;
        });
    },
    removeAllocation(rec){
      this.classTeachAllocationLoading = true;
      rec.progId = this.prog_id,
      this.$swal({
        icon: "warning",
        title: "Remove Allocated Teacher for " + rec.class_name + " " + rec.arm_name,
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
          axios.post(this.$route("allocation.classteacher.deleteClassTeacherAllocation"), {
              data: rec})
            .then(({ data }) => {
                this.classTeachAllocationLoading = false;
                toastr["success"]("operation Successful", "success");
                this.getClassTeacher();
            })
            .catch((err) => {
                this.classTeachAllocationLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.classTeachAllocationLoading = false;
        }
      });
    },
    reloadData() {
      this.getAllStaffs();
      this.getAllDivisions();
      this.getActiveSessTerm();
      this.getAllTerm();
    },
    closeMe() {
      //   this.$page.errors = {};
      this.my_modal.hide("Create-Institution");
    },
  },
  watch: {
      'div_id':function(){
          this.getClassTeacher();
      },
      'ses_term_id':function(){
        if (this.ses_term_id && this.div_id !== '') {
          this.getClassTeacher();
        }
      }
  }
};
</script>
