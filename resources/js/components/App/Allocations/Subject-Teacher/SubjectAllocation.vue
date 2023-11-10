<template>
    <div v-if="userHasPermission('setup.allocation.subject_teacher.create')">
        <b-row>
            <b-col lg="12">
                <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                    No active session-term set yet. Please, go back to the appropriate menu and set an active session-term for your school.
                </div>
                <div class="main-card mb-3 mt-3 card" v-else>
                    <VueElementLoading :active="subAllocationLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Subject Teacher Alllocation for {{session_term}}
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
                                        <span class="input-group-text">Programme</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="prog_id" @change="getClassDesc()">
                                        <option value="">-- Select Programme -- </option>
                                        <option v-for="program in programmes" :key="program.id" :value="program.id">
                                            {{program.prog_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                        <span class="input-group-text" v-else>Available Classes</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="classDescId"
                                        @change="getSubjectTeacher();setClassName(classDescId)">
                                        <option value="">-- Select Class --</option>
                                        <option v-for="classname in class_descriptions" :key="classname.id" :value="classname.id">
                                            {{classname.className}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div><br>
                        <div v-if="(prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Select from the list of subjects below and allocate teacher to the subject

                        </div>
                        <div v-if="(prog_id !== '')&&(classDescId !== '')" class="mb-3 card card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <th>#</th>
                                        <th>Subject Name</th>
                                        <th>Teachers Name</th>
                                        <th></th>
                                    </thead>
                                    <tbody v-for="(subject, index) in subject_teachers" :key="subject.id">
                                        <td>{{ index +1 }}</td>
                                        <td>{{ subject.subject_name}}</td>
                                        <td>
                                            <select class="form-control custom-select" v-model="subject.staff_id" :disabled="ses_term_id != st_active">
                                                <option value="">--Choose Teacher--</option>
                                                <option v-for="staff in staffs" :key="staff.id" :value="staff.id">
                                                    {{staff.user_id == null ? staff.fullname : staff.fullname + ' ' + '-' + ' ' + '(' + staff.user_id + ')'}}
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-center" v-if="subject.user_id != null">
                                            <button class="btn btn-dark" @click="removeAllocation(subject)" :disabled="ses_term_id != st_active">Remove Allocation</button>
                                        </td>
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col  v-if="userHasPermission('setup.allocation.subject_teacher.create')" lg="12">
                                    <button type="button" tabindex="0" class="btn btn-primary btn-sm float-right" @click="saveSelections">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                        </div>
                    </div>
                    <!-- <div class="d-block text-right card-footer">
                        <pagination :links="subject_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div> -->
                </div>
            </b-col>
        </b-row>
    </div>
</template>

<script>
import Vue from 'vue'
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import Pagination from "@/AppLayouts/Components/Pagination.vue";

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
    Pagination,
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
        classDescId : '',
        subAllocationLoading : false,
        staffs : {},
        subject_teachers: {},
        filter:{},
        programmes: {},
        prog_id: '',
        ses_term_id: '',
        class_descriptions:'',
        classDescId: '',
        className: '',
        getClassesLoading: false,
        session_term: '',
        sesTermAll:'',
        st_active: Number,
        subschid: this.$cookies.get("current_sub_school"),
    }
  },

  methods: {
    getActiveSessTerm(){
        axios
        .get(this.$route('sessionterm.active'))
        .then((st) => {
          this.st_active = st.data.data.id;
          this.session_term = st.data.session + ' - ' + st.data.term;
          this.ses_term_id = st.data.data.id;

        })
        .catch((err) => {
          swal("Error", "Unable to fetch active session-term", "error");
        })
    },
    getAllTerm(){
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
    getSubjectTeacher(filters = null, url = false) {
        if ((this.prog_id !== '') && (this.classDescId !== '')){
            this.subAllocationLoading = true;
            axios({
                method: 'post',
                url: this.$route("allocation.get_subject_teacher"),
                data: {
                    ses_term: this.ses_term_id,
                    progId: this.prog_id,
                    classDesc: this.classDescId
                }
            })
                .then((res) => {
                this.subject_teachers = res.data;
                this.subject_teachers.forEach(subject_teacher => {
                    if (subject_teacher.user_id == null){
                        Object.assign(subject_teacher, {'staff_id': ''})
                    } else {
                        Object.assign(subject_teacher, {'staff_id': subject_teacher.user_id})
                    }
                });
                })
                .catch((err) => {
                swal("Error", this.getMessage("fetchError", ['Subject-Teacher']), "error");
                })
                .finally(() => {
                this.subAllocationLoading = false;
                });
        }
    },
    getClassDesc(filters = null, url = false) {
        this.classDescId= '';
        if (this.prog_id !== ''){
            this.getClassesLoading = true;
            let uri = url ? url : this.$route("allocation.class_description", this.prog_id);
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                this.class_descriptions = res.data;
                this.class_descriptions.forEach(class_description => {
                    Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
                });
                })
                .catch((err) => {
                swal("Error", this.getMessage("fetchError", ['Class Description']), "error");
                })
                .finally(() => {
                this.getClassesLoading = false;
                });
        }
    },
    getAllStaffs(filters = null, url = false) {
      this.subAllocationLoading = true;
      let uri = url ? url : this.$route("users.position.staff");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.staffs = res.data;
            res.data.forEach(staff => {
              if(staff.mname == null){
                  Object.assign(staff, { fullname: staff.lname + '  ' + staff.fname   });
              }     else{
                  Object.assign(staff, { fullname: staff.lname + '  ' + staff.fname + '  ' + staff.mname   });
              }
            });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Staff']), "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },
    setClassName(id){
        this.class_descriptions.forEach(classDesc =>{
            if(id == ''){
                this.className = ''
            }
            if(classDesc.id == id){
                this.className = classDesc.className;
            }
        });
    },
    saveSelections(){
        this.subAllocationLoading = true;
        axios({
              method: 'post',
              url: this.$route("allocation.subjectteacher.saveSubjAllocation"),
              data: {
                  sess_term: this.st_active,
                  classDesc: this.classDescId,
                  classname: this.className,
                  subject: this.subjectName,
                  progId: this.prog_id,
                  data:this.subject_teachers
                }
            })
            .then(({ data }) => {
                this.subAllocationLoading = false;
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.getSubjectTeacher();
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.subAllocationLoading = false
            });
    },
    getAllProgrammes(){
        this.subAllocationLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.subAllocationLoading = false;
            });
    },
    removeAllocation(rec){
        this.subAllocationLoading = true;
        rec.progId = this.prog_id,
      this.$swal({
        icon: "warning",
        title: "Remove Allocated Teacher for " + rec.subject_name,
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
          axios.post(this.$route("allocation.subjectteacher.deleteSubjAllocation"), {
                classname: this.className,
                  subject: rec.subject_name,
              data: rec})
            .then(({ data }) => {
                this.subAllocationLoading = false;
                toastr["success"]("operation Successful", "success");
                this.getSubjectTeacher();
            })
            .catch((err) => {
                this.subAllocationLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.subAllocationLoading = false;
          }
      });
    },
    reloadData(){
        this.getAllStaffs();
        this.getAllProgrammes();
        this.getActiveSessTerm();
        this.getAllTerm();
    },

     closeMe() {
    //   this.$page.errors = {};
      this.my_modal.hide("Create-Institution");
    }
  },
    watch: {
        'ses_term_id':function(){
            this.getSubjectTeacher();
        }
    }
};
</script>
