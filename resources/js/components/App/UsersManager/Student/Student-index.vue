<template>
  <div v-if="userHasPermission('setup.users_management.students.view')">
    <div class="col-sm-12 mt-2">
      <stats :statistics="stats" :key="componentKey" />
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Students
        </div>

        <div v-if="userHasPermission('setup.users_management.students.create')" class="custom-dropdown-menu btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="addLearner"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Single Student</span>
              </button>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-multiple-students')"
              >
              <!-- v-if="$page.tenant.state != 27" -->
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Multiple Students</span>
              </button>
              <!-- <button
                v-if="userHasPermission('setup.users_management.students.create') &&
                    $page.tenant.state == 27"
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="importStudents"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Import Students from OGSERA</span>
              </button> -->
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div v-if="duplicates.length" class="alert alert-danger alert-dismissible fade show">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Note:</strong> The following student(s) you tried uploading already exists in the database
          <ul class="mt-2">
            <li
              v-for="student_details in duplicates"
              :key="student_details.id"
            >{{ student_details.duplicate}}</li>
          </ul>
        </div>
        <div class="row mb-3">
          <div class="col-md-4 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input type="text" @keyup.enter="searchData" v-model="search" class="form-control" placeholder="Name, Student ID, email or Phone Number"/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="10%">Student ID</th>
                <th width="25%">Fullname</th>
                <th width="15%">Email</th>
                <th width="10%">Status</th>
                <th width="25%">Parent</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(student, index) in students.data" :key="student.id">
                <td>{{index+1}}</td>
                <td>{{student.user_id == null ? '-' : student.user_id}}</td>
                <td>
                  <div style="display: flex">
                    <span class="">
                      <a :href="student.image" target="_blank">
                        <img
                          class="img-fluid rounded-circle"
                          :src="student.image"
                          alt="Student Image"
                          width="55px"
                        />
                      </a>
                    </span>
                    <span class="ml-2" style="line-height: 2.0">
                        <div>{{student.fullname}}</div>
                        <div v-if="student.learner_id" class="badge badge-danger">{{student.learner_id}}</div>
                    </span>
                  </div>
                </td>
                <td>{{student.email == null ? '-' : student.email}}</td>
                <td>
                  <div :class="`badge ${student.status == 'student' ? 'badge-success' : 
                    student.status == 'graduated' ? 'badge-info' : 
                    'badge-secondary'}`"
                  >{{ student.status }}</div>
                </td>
                <td>
                  <div class="img float-left mr-3" v-if="student.parent_pic != null">
                    <a href="" target="_blank"><img class="img-fluid rounded-circle" :src="student.parent_pic" alt="Parent Image"></a>
                  </div>
                  <div class="float-left">
                    <p style="margin-bottom: 2px !important">{{student.parentFullname}}</p>
                    <p>{{student.parent_phone}}</p>
                  </div>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="userHasPermission('setup.users_management.students.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-student'); setCurrentStudent(student)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit Student Details</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('setup.users_management.students.view')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <inertia-link
                            style="width: 100% !important"
                            :href="'/app/profile/'+ student.id"
                            class="profile"
                          >View Details</inertia-link>
                        </button>
                      </div>
                      <div v-if="userHasPermission('setup.users_management.students.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-student-image');setCurrentStudent(student)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Change Profile Picture</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('setup.user_management.password_reset')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="resetPassword(student.id, student.lname)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Reset Password</span>
                        </button>
                      </div>
                      <div
                        v-if="(userHasPermission('setup.users_management.students.edit')) &&
                        (student.parent_lname == null)">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('attach-parent');setCurrentStudent(student) "
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Attach Parent</span>
                        </button>
                      </div>
                      <div
                        v-if="(userHasPermission('setup.users_management.students.edit')) &&
                        (student.parent_lname != null)">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="removeParent(student.id, student.parent_id)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Remove Parent</span>
                        </button>
                      </div>
                      <!-- <div v-if="userHasPermission('setup.users_management.students.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-parent'); setCurrentParent(parent)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Attach Roles</span>
                        </button>
                      </div> -->
                      <div v-if="userHasPermission('setup.users_management.students.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-parent'); setCurrentParent(parent)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Send Message</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="students.data==''" class="text-center">
                <td colspan="7" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Student record uploaded yet. Click on the Add menu to start uploading</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>

    <!-- Create Single Entry Modal  -->
    <b-modal v-if="userHasPermission('setup.users_management.students.create')" size="lg" id="create-single-student" hide-footer title="Add New Student">
      <create-single-student
        :my_modal="this.$bvModal"
        :states="states"
        @student-created="addCreated"
      />
    </b-modal>

    <!-- Create Ogun Student Modal  -->
    <b-modal v-if="userHasPermission('setup.users_management.students.create')" size="lg" id="create-ogun-student" hide-footer title="Add New Student">
      <CreateOgunStudent
        :my_modal="this.$bvModal"
        :states="states"
        @student-created="addCreated"
      />
    </b-modal>

    <!-- Create Multiple Entry  -->
    <b-modal size="md" id="create-multiple-students" v-if="userHasPermission('setup.users_management.students.create')" hide-footer>
      <template v-slot:modal-title>
        Add Multiple Students
        <b-badge href="#" variant="info" id="multiStudent" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'multiStudent'"
        :placement="'right'"
        title="Create Multiple Students"
        triggers="hover focus"
        :content="'Click on the download sample excel format in step1, fill in your student details appropriately then upload.'"
      ></b-popover>
      <create-multiple-student @multiple-student-created="showMultiple" :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Edit Student Details  -->
    <b-modal v-if="userHasPermission('setup.users_management.students.edit')"
      size="lg"
      id="edit-student"
      hide-footer
      :title="'Edit '+ currentStudent.fullname + '\'s Details'"
    >
      <edit-student
        :my_modal="this.$bvModal"
        :current_student="currentStudent"
        :states="states"
        @student-updated="addCreated"
      />
    </b-modal>

    <!-- Update user picture  here -->
    <b-modal v-if="userHasPermission('setup.users_management.students.edit')" id="change-student-image" hide-footer>
      <template v-slot:modal-title>
        Change {{currentStudent.fullname}}'s Picture
        <b-badge href="#" variant="info" id="changeimage" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'changeimage'"
        :placement="'right'"
        title="Change Image"
        triggers="hover focus"
        :content="'Select your preference picture from your device then click on upload.'"
      ></b-popover>
      <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
      <ImageUpload :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)"></ImageUpload>
      <div class="d-block text-right card-footer">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe('change-student-image')"
        >Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
      </div>
    </b-modal>

    <!-- Attach Parent to Student Modal  -->
    <b-modal v-if="userHasPermission('setup.users_management.students.edit')" size="lg"
      id="attach-parent" hide-footer :title="'Attach Parent to ' + currentStudent.fullname + ' ' + '(' + currentStudent.user_id + ')'">
        <attach-parent :student="currentStudent" @parent-attached="addCreated" :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import CreateSingleStudent from "@/components/App/UsersManager/Student/Create-single-student";
import CreateMultipleStudent from "@/components/App/UsersManager/Student/Create-multiple-student";
import EditStudentDetails from "@/components/App/UsersManager/Student/Edit-student-details";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import ImageUpload from "@/components/App/Academic/Schools/ImageUpload";
import AttachParent from '@/components/App/StudentsRegistration/Attach-parent';
import CreateOgunStudent from '@/components/App/UsersManager/Student/CreateOgunStudent'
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
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "create-single-student": CreateSingleStudent,
    "create-multiple-student": CreateMultipleStudent,
    "edit-student": EditStudentDetails,
    "attach-parent": AttachParent,
    stats: Statistics,
    ImageUpload,
    CreateOgunStudent
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Students Management",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllStudents();
    this.getAllState();
    this.getStudentStats();
    this.getSubSchool()
  },
  data() {
    return {
      loading: false,
      picLoading: false,
      search: "",
      states: {},
      filter: {},
      students: { data: [] },
      currentStudent: {},
      schoolcode: "",
      stats: [
        { heading: "Total", user_type: "Students", value: 0 },
        { heading: "Male", user_type: "Students", value: 0 },
        { heading: "Female", user_type: "Students", value: 0 },
      ],
      componentKey: 0,
      formTitle: "Change Picture ",
      imgType: "image/x-png,image/gif,image/jpeg",
      image: "",
      form: new Form({
        img: "",
        id: "",
      }),
      duplicates: {},
      currentPg: false,
    };
  },
  methods: {
    getAllState() {
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.createStudentLoading = false;
        });
    },
    addLearner() {
      if(this.$page.tenant.state == 27) {
        this.$bvModal.show('create-ogun-student')
      } else {
        this.$bvModal.show('create-single-student')
      }
    },
    searchData() {
      this.filter.search = this.search;
      this.getAllStudents(this.filter);
    },
    getAllStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("users.student");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.students = res.data;
          res.data.data.forEach((student) => {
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

            if((student.parent_mname == null) && (student.parent_fname == null) && (student.parent_lname == null)){
                  Object.assign(student, { parentFullname: '-'});
            }
            else if (student.parent_mname == null){
                Object.assign(student, { parentFullname: student.parent_lname + '  ' + student.parent_fname   });
            }     else{
                Object.assign(student, { parentFullname: student.parent_lname + '  ' + student.parent_fname + '  ' + student.parent_mname   });
            }
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Student"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllStudents(this.filter, k);
      this.currentPg = k
    },
    setCurrentStudent(student) {
      this.currentStudent = student;
    },
    addCreated(data) {
      this.getAllStudents(this.filter, this.currentPg);
      this.getStudentStats();
      this.componentKey += 1;
    },
    showMultiple(data){
      this.getAllStudents(this.filter);
      this.getStudentStats();
      this.componentKey += 1;
      if(data.data.length){
        this.duplicates = data.data.filter((element)=>{
          return element.duplicate
        });
      }
    },
    getStudentStats() {
      axios
        .get(this.$route("users.statistics"))
        .then((res) => {
          this.stats[0].value = res.data.data.students;
          this.stats[1].value = res.data.data.male_students;
          this.stats[2].value = res.data.data.female_students;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Users Statistics ", "error");
        })
        .finally(() => {});
    },
    resetPassword(id, surname) {
      this.createStaffLoading = true;
      this.$swal({
        icon: "warning",
        title: "Reset Password",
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
            .get("/users/password_reset?id=" + id + "&surname=" + surname)
            .then(() => {
              this.$swal(
                "Success",
                "Password has been successfully reset to your surname (in lowercase)",
                "success"
              );
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.createStaffLoading = false;
        }
      });
    },
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.currentStudent.id;
    },
    changeImage() {
      this.picLoading = true;
      this.form
        .post("/user/changeimage")
        .then(({ data }) => {
          this.getAllStudents();
          this.picLoading = false;
          this.$bvModal.hide("change-student-image");
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.picLoading = false;
          swal("Error", "Error", "error");
        });
    },
    importStudents(){
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Import already synced students from OGSERA",
        text: "Are you sure you want to perform this operation? This action is irreversible",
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
            .post(this.$route('registration.ogsera.get'),
                {
                    schoolCode: this.schoolcode,
                    schoolUrl: this.$page.tenant.id
                }
            )
            .then((res) => {
                toastr["success"](this.getMessage("SuccessMessage"), "Success");
                this.getAllStudents();
                this.getStudentStats();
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
    removeParent(studentId, parentId){
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Parent",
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
            .post(this.$route('registration.remove_parent'),
              {
                studentId: studentId,
                parentId: parentId
              }
            )
            .then((res) => {
              this.$swal("Success", "Operation Successful", "success");
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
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
    getSubSchool() {
      this.loading = true;
      axios
        .get("/dashboard/admin/subSchool")
        .then((res) => {
          this.schoolcode =
            res.data.school_state_code == null
              ? this.$page.tenant.school_code
              : res.data.school_state_code;
        })

        .finally(() => {
          this.loading = false;
        });
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  computed: {
    filteredStudents: function () {
      return this.students.data.filter((student) => {
        return student.fullname.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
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

.custom-dropdown-menu .dropdown-menu {
    min-width: 17rem !important
}
</style>
