<template>
  <div v-if="userHasPermission('setup.registration.student_registration.view')">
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
        <div class="col-md-4 ml-2" v-if="migrate">
              <button @click="migrateStudent()" class="btn btn-success">Register All Student to Current Term</button>

        </div>

        <div class=" btn-actions-pane-right text-capitalize font-weight-normal mx-auto">
          <button v-if="filter.classDescId != ''"
            @click="printReg"
            class="btn btn-alternate">
            Print Class Registration
          </button>
          <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
          />
        </div>

        <div
          class="btn-actions-pane-right text-capitalize actions-icon-btn"
        >

        <a
                target="_blank"
                class="btn btn-success mr-2 btn-actions-pane-right"
                v-if="
                  userHasPermission('setup.registration.student_registration.create')
                "
              >
              
              <inertia-link style="width: 100% !important" target="_blank"
                          :href="'/academics/manage-courses'" class="profile2 text-white text-capitalize"
                >Manage Student courses</inertia-link>
            </a>
            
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
                @click="$bvModal.show('register-student')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Student to class</span>
              </button>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('enrol-student')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Enrol All Students to Term</span>
              </button>
              <!-- <button v-if="
                  userHasPermission('setup.registration.student_registration.create')
                "
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="registerAll"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Register subjects for all students</span>
              </button> -->
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('show-class-distribution')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>View Class Distribution</span>
              </button>

              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                v-if="
                  userHasPermission('setup.registration.student_registration.create')
                "
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <inertia-link style="width: 100% !important"
                            :href="'/academics/manage-courses'" class="profile"
                  >Manage Student courses</inertia-link>
              </button>

              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                v-if="
                  userHasPermission('setup.registration.student_registration.create')
                "
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <inertia-link style="width: 100% !important"
                            :href="'/academics/manage-registration'" class="profile"
                  >Manage Student registration</inertia-link>
              </button>
            </div>
          </b-dropdown>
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
          <div class="col-md-2 mb-2">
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
          <div class="col-md-3  mb-3">
            <div class="input-group">
              <div class="input-group-append">
                <span class="input-group-text">Search</span>
              </div>
              <input
                type="text"
                
                v-model="filter.search"
                class="form-control" placeholder="Name or User ID"
              />
              
            </div>
          </div>
          <div class="col-md-1 col-12 text-center" @click="searchRegistered">
            <button class="btn btn-success">
              Search
            </button>
          </div>
        </div>
        <div>
          
          <div
            v-if="duplicates.length"
            class="alert alert-danger alert-dismissible fade show"
          >
            <button type="button" class="close" data-dismiss="alert">
              &times;
            </button>
            <strong>Note:</strong> The following student(s) you tried adding to
            your class has already been added to a class. Please, check the
            registration history to see the class being added to and contact the
            class teacher for further actions.
            <ul class="mt-2">
              <li v-for="duplicate in duplicates" :key="duplicate.id">
                {{ "(" + duplicate.user_id + ")" + " - " + duplicate.fullname }}
              </li>
            </ul>
          </div>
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
                <th width="7%">Study Mode</th>
                <th width="5%">Gender</th>
                <th v-if="userHasPermission('bursary.report.view')">Bursary Pay Category</th>
                <th >Registered Subjects</th>
                <th width="20%">Parent</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(reg_std, index) in regStudents.data"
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
                <td v-if="userHasPermission('bursary.report.view')">
                  {{ reg_std.pay_category }}
                </td>
                <td>
                  

                  <span class="font-weight-bold"><a href="#" @click="
                            $bvModal.show('registered-courses');
                            setCurrentStudent(reg_std);
                          "> {{ reg_std.subjects.length }} </a></span>
                </td>
                <td>
                  <div
                    class="img float-left mr-3"
                    v-if="reg_std.parent_pic != null"
                  >
                    <a href="" target="_blank"
                      ><img
                        class="img-fluid rounded-circle"
                        :src="reg_std.parent_pic"
                        alt="Parent Image"
                    /></a>
                  </div>
                  <div class="float-left">
                    <p style="margin-bottom: 2px !important">
                      {{ reg_std.parentFullname }}
                    </p>
                    <p>{{ reg_std.parent_phone }}</p>
                  </div>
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
                      <div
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
                            :href="$route('app.profile', { id: reg_std.uuid })"
                            class="profile"
                            >View Details</inertia-link
                          >
                        </button>
                      </div>
                      <div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.delete'
                          )
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-class');setCurrentStudent(reg_std)"
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Change Class</span>
                        </button>
                      </div>
                      <div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.view'
                          ) && reg_std.parent_lname == null
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('attach-parent');
                            setCurrentStudent(reg_std);
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Attach Parent</span>
                        </button>
                      </div>
                      <div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.view'
                          ) && reg_std.parent_lname != null
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="removeParent(reg_std.uuid, reg_std.parent_id)"
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Remove Parent</span>
                        </button>
                      </div>
                      <!-- <div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.register_course'
                          )
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            registerSingleCourse(reg_std.id, reg_std.parent_id)
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Register Course</span>
                        </button>
                      </div> -->
                      <div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.register_course'
                          )
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('registered-courses');
                            setCurrentStudent(reg_std);
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Manage Reg. Course</span>
                        </button>
                      </div>
                      <div
                        v-if="
                          userHasPermission(
                            'setup.registration.student_registration.delete'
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
                      <div v-if="userHasPermission('setup.registration.student_registration.register_course')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <inertia-link style="width: 100% !important"
                            :href="'/result/client/reportsheet/'+reg_std.uuid + '/' + filter.sessTermId" class="profile"
                          >View Result</inertia-link>
                        </button>
                      </div>
                      <div
                         v-if="
                           userHasPermission(
                             'setup.registration.student_registration.delete'
                           )
                         "
                       >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deleteStudent(reg_std.uuid)"
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Remove From Class</span>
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

      <vue-easy-print tableShow ref="easyPrint" v-if="filter.classDescId">
        <div class="reg-table" style="display: none">
          <div class="col-12">
            <div class="text-center mb-4">
              <img
                src=""
                width="100"
                height="100"
                alt=""
              />
              <h4>{{ $page.tenant.tenant_name }}</h4>
              <h5 class="'mt-5">
                School Class Register for {{ regStudentsAll[0].prog_name }} -
                {{ regStudentsAll[0].class_name }}
                {{ regStudentsAll[0].arm_name }}
              </h5>
            </div>
            <div class="table-responsive">
              <table
                class="table table-sm table-striped table-bordered table-hover"
              >
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th>Full Details</th>
                    <th>Class / Programme</th>
                    <th>Gender</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(stu, index) in regStudentsAll" :key="index">
                    <td>{{ index + 1 }}</td>
                    <td class="">
                      <div class="img float-left mr-3">
                      <a href="" target="_blank"
                        ><img
                          class="img-fluid rounded-circle"
                          :src="stu.image"
                          alt="Student Image"
                      /></a>
                    </div>
                    <div class="float-left details">
                      <!-- <p>{{ stu.lname }}</p> -->
                      <p>{{ stu.lname + "  " + stu.fname + "  " + stu.mname }}</p>
                      <p style="font-size: 12px !important">
                        {{ stu.user_id }}
                      </p>
                    </div>
                    </td>
                    <td>
                      {{ stu.class_name }}-{{ stu.class_desc_name }} ({{
                        stu.prog_name
                      }})
                    </td>
                    
                    <td>
                      {{ stu.sex }}
                    </td>
                    
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </vue-easy-print>

    </div>
    <!-- </div> -->

    <!-- Add new student to class modal  -->
    <b-modal
      size="lg"
      id="register-student"
      hide-footer
      title="Add New Student to class"
    >
      <register-student
        @students-added="showAdded"
        :my_modal="this.$bvModal"
        :subschid="subschid"
        :class_descriptions="class_descriptions"
      />
    </b-modal>

    <!-- Attach Parent to Student Modal  -->
    <b-modal
      size="lg"
      id="attach-parent"
      hide-footer
      :title="
        'Attach Parent to ' +
        currentStudent.fullname +
        ' ' +
        '(' +
        currentStudent.user_id +
        ')'
      "
    >
      <attach-parent
        :student="currentStudent"
        @parent-attached="showAdded"
        :my_modal="this.$bvModal"
      />
    </b-modal>

    <!-- view Registered Courses -->
    <b-modal
      size="lg"
      id="registered-courses"
      hide-footer
      :title="
        'Courses Registered For ' +
        currentStudent.fullname +
        ' ' +
        '(' +
        currentStudent.user_id +
        ')'
      "
    >
      <registered-courses
        @courses-updated="showAdded"
        :student="currentStudent"
        :my_modal="this.$bvModal"
      />
    </b-modal>

    <!-- Change Student Pay Category -->
    <b-modal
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

    <!-- Edit Student Class -->
    <b-modal
      size="md"
      id="edit-class"
      hide-footer
      :title="
        'Edit Class for ' +
        currentStudent.fullname +
        ' ' +
        '(' +
        currentStudent.user_id +
        ')'
      "
    >
      <edit-class
        @class-updated="showAdded"
        :student="currentStudent"
        :my_modal="this.$bvModal"
      />
    </b-modal>

    <!-- View Class Distribution -->
    <b-modal
      size="xl"
      id="show-class-distribution"
      hide-footer
      title="Class Distribution"
    >
      <class-distribution :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Enrol Student -->
    <b-modal
      size="md"
      id="enrol-student"
      hide-footer
      title="Enrol Students to Term"
    >
      <enrol-student :my_modal="this.$bvModal" @enrol-success="showAdded"/>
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
import RegisterStudent from "@/components/App/StudentsRegistration/Register-student";
//import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import AttachParent from "./Attach-parent";
import registeredCourses from "./Registered-Courses";
import ChangePayCategory from "./Change-pay-category";
import StudentRegStatistics from '@/components/App/StudentsRegistration/Partials/StudentRegStatistics';
import ClassDistribution from '@/components/App/StudentsRegistration/Partials/ClassDistribution';
import EditClass from '@/components/App/StudentsRegistration/EditClass';
import EnrolStudent from '@/components/App/StudentsRegistration/Partials/EnrolStudent';
import vueEasyPrint from "vue-easy-print";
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
    "register-student": RegisterStudent,
    "attach-parent": AttachParent,
    "registered-courses": registeredCourses,
    "change-pay-cat": ChangePayCategory,
    "stats": StudentRegStatistics,
    "class-distribution": ClassDistribution,
    "edit-class": EditClass,
    "enrol-student": EnrolStudent,
    "vue-easy-print": vueEasyPrint,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Student Registration",
    };
  },
  props:['migrate', 'prev_ses_term'],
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
      regStudentsAll: [],
      filter: {
        search: "",
        sessTermId: "",
        classDescId: "",
        progId: ""
      },
      duplicates: {},
      currentStudent: {},
      currentPg: false,
      stats: {},
      componentKey: 0,
      statistics: {}
    };
  },
  methods: {
    printReg() {
      this.$refs.easyPrint.print();
    },
    migrateStudent() {
      this.loading = true
      let payload = {
        prev_ses_term: this.prev_ses_term
      }
      axios.post(this.$route("registration.migrate_students"), payload)
      .then(() => {
        toastr["success"](this.getMessage('Operation Successful'), "Success"); 
        this.reloadData();
        this.loading = false

      }).catch(err => {
        this.loading = false
        toastr["error"]('operation not completed', "error"); 


      })
    },
    showRegStudents(filters = null, url = false) {
      
      this.loading = true;
      let uri = url ? url : this.$route("registration.students");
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
        //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    showRegStudentsAll(filters = null, url = false) {
      
      this.loading = true;
      let uri = url ? url : this.$route("registration.students.all");
      axios
      .post(uri, { filters: filters })
      .then((res) => {
        this.regStudentsAll = res.data;
        
          this.regStudentsAll.data.forEach((student) => {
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
        //   swal("Error", this.getMessage("failedMessage"), "error");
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
        //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses() {
      this.loading = true;
      this.filter.classDescId = '';
      axios
        .post("/registration/classes", this.filter)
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
        //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllProgrammes(){
      this.loading = true;
      axios
          .get("/registration/programme")
          .then((res) => {
              this.programmes = res.data;
          })
          .catch((err) => {
            //   swal("Error", this.getMessage('failedMessage'), "error");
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
    registerAll() {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Register Courses for All Students",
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
            .get("/registration/registerAllCourse")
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
    registerSingleCourse(user_id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Register Subjects",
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
            .post("/registration/registerAllCourse", { user_id })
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
      this.showRegStudentsAll(this.filter);
      this.getRegStudentStats(this.filter);
    },
    getRegStudentStats(filters = null, url = false){
      let uri = url ? url : this.$route("registration.statistics");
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
    removeParent(studentId, parentId) {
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
            .post(this.$route("registration.remove_parent"), {
              studentId: studentId,
              parentId: parentId,
            })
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
    reloadData() {
      this.getAllTerm();
      this.getClasses();
      this.showRegStudents();
      // this.showRegStudentsAll(this.filter);
      this.getAllProgrammes();
      this.getRegStudentStats();
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    deleteStudent(id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Student",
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
      // this.showRegStudentsAll(this.filter);
      this.getRegStudentStats(this.filter);
    }
  },
 
};
</script>
<style scoped>
.profile {
  color: #040404 !important;
}

.profile2{
  color: #fafafa !important;
  text-decoration: none;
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

@media Print {
  .reg-table {
    display: block !important;
  }
}
</style>
