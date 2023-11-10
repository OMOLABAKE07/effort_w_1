<template>
  <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card">
          <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 ">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Session-Term</span>
                    </div>
                    <select
                        class="form-control custom-select"
                        v-model="filter.sessTermId">
                        <!-- <option value="">-- Select Term --</option> -->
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
                <!-- <div class="col-md-3 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Programme</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.progId" >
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
                        ref="sess"
                    >
                        <option
                          v-for="class_desc in class_descriptions"
                          :key="class_desc.class_description_id"
                          :value="class_desc.class_description_id"
                        >
                          {{ class_desc.className }}
                        </option>
                    </select>
                    </div>
                </div> -->
            </div>

            <div v-if="filter.sessTermId">
              <div class="table-responsive" v-if="registration.length > 0">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <th>Name</th>
                          <th>Class</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(reg, i) in registration" :key="i">
                          <td>{{i+1}}</td>
                          <td >{{reg.lname}} {{reg.fname}} ({{reg.reg_id}}) </td>
                          <td >
                            <select class="form-control custom-select" v-model="reg.cd_id" @change="saveClassDec(reg)">
                              <option v-for="cd in class_descriptions" :key="cd.id" :value="cd.id">
                                  {{cd.prog_name}} {{cd.class_name}} {{cd.arm_name}}
                              </option>
                            </select>
                          </td>
                          <td class="text-center" v-if="reg.cd_id != null">
                              <button 
                                v-if="
                                  userHasPermission(
                                    'setup.registration.student_registration.delete'
                                  )
                                "
                                class="btn btn-dark" 
                                @click="deleteStudent(reg.uuid)"
                                :disabled="reg.session_term_id != st_active"
                              >Remove Registration</button>
                          </td>
                        </tr>
                      </tbody>
                </table>
              </div>
              <div v-else class="alert alert-info text-center">
                  <b>No student registered.</b>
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
      class_desc:[],
      st_active: ''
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
      if (this.filter.sessTermId) {
            this.loading = true;
            axios({
                method: 'post',
                url: this.$route("academics.get-classes"),
                data: {
                    sessTermId: this.filter.sessTermId,
                }            
            }) 
            .then((res) => {
            this.class_descriptions = res.data;
            })
            .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
            })
            .finally(() => {
            this.loading = false;
            });
        }
    },
    getAllProgrammes(){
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
    registeredStudents(){
        if (this.filter.sessTermId) {
            this.loading = true;
            axios({
                method: 'post',
                url: this.$route("academics.get.registered-students"),
                data: {
                    sessTermId: this.filter.sessTermId ,
                }            
            }) 
            .then((res) => {
            // this.prog_subjects = res.data.prog_subj;
            this.registration = res.data;
        
            })
            .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
            })
            .finally(() => {
            this.loading = false;
            });
        }
    },

    //save class desc
    saveClassDec(reg){
      if (this.filter.sessTermId) {
        // this.loading = true;
            axios({
                method: 'post',
                url: this.$route("academics.register.change-classes"),
                data: {
                    reg: reg,
                }            
            }) 
            .then((res) => {
              toastr["success"](this.getMessage('SuccessMessage'), "Success"); 
            })
            .catch((err) => {
              toastr["error"]('operation not completed', "error"); 
            })
            .finally(() => {
            // this.loading = false;
            });
        // console.log(reg, cd); 
      }
    },
    //add or remove registration
    addOrRemoveCourse(user_id, session_term_id, subj_id, reg_id ){
      if (this.filter.sessTermId && this.filter.classDescId && this.filter.progId) {
            this.loading = true;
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
              this.registeredStudents();
              toastr["success"](this.getMessage('SuccessMessage'), "Success"); 
        
            })
            .catch((err) => {
              toastr["error"]('cannot delete this course registration', "error"); 
            })
            .finally(() => {
            this.loading = false;
            });
        }
    },

    deleteStudent(id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Student from Class",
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
          axios
            .get("/registration/delete_student?id=" + id)
            .then((res) => {
              this.$swal("Success", "Operation Successful", "success");
              this.registeredStudents()
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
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
        this.st_active = res.data.data.id
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active session-term", "error");
      })
      .finally(() => {
        this.loading = false;
      });
  },
  watch: {
    'filter.sessTermId':function(){
      this.registeredStudents();
      this.getClasses();

    },
  },
  mounted() {
    this.getAllTerm();
  },
}
</script>

<style>

</style>