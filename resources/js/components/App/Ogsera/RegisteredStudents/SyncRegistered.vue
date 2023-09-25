<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Registered Students</li>
            </ol>
        </nav>
        <div class="col-sm-12 mt-2">
            <stats :statistics="stats" :key="componentKey" />
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="alert alert-danger" v-if="regStudents.length && unsyncedClasses.length > 0">
                    <b>Note</b> The following classes are yet to be Synced to OGSERA:
                    <ul>
                        <li v-for="(unsynced, i) in unsyncedClasses" :key="i">
                            {{unsynced.class_name}}
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-6">
                <!-- <div v-if="subscriptionStatus == '' || (subscriptionStatus && subscriptionStatus.status != 'active')">
                    <div class="alert alert-warning" v-if="session_term">
                        You need an Active Subscription for <b>{{session_term}}</b>
                        <a target="tabs" href="/subscription" class="btn btn-success btn-sm ml-4">PAY NOW</a>
                    </div>
                </div> -->
                <div class="alert alert-info">
                    <h4><b>Note:</b> This service is <b>FREE</b></h4>
                </div>
                <div class="alert alert-success" v-if="withoutLearner > 0">
                    There is at least one Learner without ID. You need to generate Learner ID for all students before you can <b>Sync to OGSERA</b>.<br>
                    <a target="blank" :href="'/ogsera/learners'" class="mt-2 btn btn-info btn-sm">Generate Learner ID</a>
                </div>
                <div v-if="withoutLearner == 0">
                    <div class="alert alert-primary">
                        You are required to synchronize your Learners' details to OGSERA every term.
                        To push your Learners' data, click the "<b>Sync to OGSERA</b>" button
                    </div>
                </div>
            </div>
        </div>
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <div
                v-if="filter.classId != ''"
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
            >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Registered Students for {{classDescName}}
            </div>

            <div v-else
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
            >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Registered Students
            </div>
            <!-- v-if="showCertificateButton" -->
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                <!-- <button class="btn btn-success btn-lg" @click="showPopUp" 
                  v-if="subscriptionStatus == '' || (subscriptionStatus && subscriptionStatus.status != 'active')">
                  <i class="fa fa-cogs mr-2"></i> Download certificate
                </button>
                <span v-else> -->
                  <a class="btn btn-success btn-lg"
                    :href="`/ogsera/certificate/create_entry/${schoolcode}/${filter.sessTermId}`"
                    target="_blank"
                    v-if="unsyncedClasses.length == 0 && unsyncedStaff.length == 0"
                  >
                    <i class="fa fa-cogs mr-2"></i> Download certificate
                  </a>

                  <button class="btn btn-success btn-lg" @click="showPopUpTwo" 
                    v-else>
                    <i class="fa fa-cogs mr-2"></i> Download certificate
                  </button>

                <!-- </span> -->
                <button v-if="
                  userHasPermission('ogsera.admin.registration.sync') && showButton
                  "
                  :disabled="filter.classId == '' || withoutLearner > 0"
                  class="btn btn-dark btn-lg"
                    @click="filterUnregistered(); $bvModal.show('select-class')"
                >
                   <i class="fa fa-cogs mr-2"></i> Sync to OGSERA
              </button>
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
                <div class="col-md-3 mb-3">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Class</span>
                    </div>
                    <select
                        class="form-control custom-select"
                        v-model="filter.classId"
                        @change="searchRegistered(); setClassName(filter.classId)"
                        ref="sess"
                    >
                        <option value="">-- Select Class --</option>
                        <option
                            v-for="(cls, index) in classes"
                            :key="index"
                            :value="cls.id"
                        >
                            {{ cls.class_name }}
                        </option>
                    </select>
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Search</span>
                    </div>
                    <input
                        type="text"
                        @keyup.enter="searchRegistered"
                        v-model="filter.search"
                        class="form-control" placeholder="Name or User ID"
                    />
                    </div>
                </div>
            </div>
            <div class="scroll-area-xlg">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <table v-if="regStudents.length"
                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                >
                    <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th width="15%">Session-Term</th>
                        <th width="25%">Full Details</th>
                        <th>Programme</th>
                        <th width="10%">Class</th>
                        <th width="10%">Status</th>
                        <th width="13%">Learner ID</th>
                        <th width="7%"></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr
                        v-for="(reg_std, index) in regStudents"
                        :key="reg_std.reg_id"
                    >
                        <td>
                        {{ index + 1 }}
                        </td>
                        <td>
                        {{ reg_std.sesname + " - " + reg_std.term_name }}
                        </td>
                        <td>
                        <div class="img float-left mr-2">
                            <a href="" target="_blank"
                            ><img
                                class="img-fluid rounded-circle"
                                :src="reg_std.image"
                                alt="Student Image"
                            /></a>
                        </div>
                        <div class="float-left details">
                            <p style="margin-bottom: 2px !important">{{ reg_std.fullname }}</p>
                            <p style="font-size: 12px !important; margin-bottom: 1px !important">
                              {{ reg_std.user_id }} 
                            </p>
                            <p v-if="getStatus(reg_std)" class="text-success font-weight-bold">Complete Sync data</p>
                            <p v-else class="text-danger font-weight-bold">Incomplete Sync data</p>
                        </div>
                        </td>
                        <td>
                        {{ reg_std.prog_name }}
                        </td>
                        <td>
                        {{ reg_std.className }}
                        </td>
                        <td>
                            <div
                                class="mb-2 mr-2 badge badge-pill badge-success"
                                :class="{'badge-success': reg_std.sync_status == 'yes',
                                'badge-danger': reg_std.sync_status == 'no'}"
                            >
                                {{reg_std.sync_status == 'yes' ? 'Synced' : 'Not Synced'}}
                            </div>
                        </td>
                        <td>
                            <div v-if="reg_std.learner_id" class="badge badge-pill badge-dark" style="font-size: 12px; text-spacing: 5px">
                                {{ reg_std.learner_id }}
                            </div>
                            <div v-else>
                                -
                            </div>
                        </td>
                        <td class="'text-center'" v-if="reg_std.sync_status == 'yes'" width="7%">
                          <button class="btn btn-alternate btn-sm" @click="filterSynced(reg_std.id); $bvModal.show('select-class')">
                            Re-sync
                          </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div v-else class="alert alert-info text-center">
                    <h5>No Student record found !!</h5>
                </div>
                </div>
            </div>
          <!-- <div class="text-right card-footer">
                <pagination :links="students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div> -->
        </div>

        <!-- Select Class -->
        <b-modal size="md" id="select-class" hide-footer title="Select Class from OGSERA to sync learners' details">
            <SelectClass :my_modal="this.$bvModal" :regStudents = "unsyncedStudents" @sync-successful="searchRegistered"/>
        </b-modal>
    </div>
  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
// import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import SelectClass from '@/components/App/Ogsera/RegisteredStudents/SelectClass'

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
  name: "OgseraRegisteredStudents",
  props: {

  },
  components: {
    PageTitle,
    // Pagination,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    stats: Statistics,
    SelectClass
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
        heading: "OGSERA Registered Students",
        subheading: "Sync registered students to OGSERA",
        icon: "vsm-icon pe-7s-tools",
        loading: false,
        sesTermAll: "",
        programmes: {},
        classes: {},
        classDescName: "",
        regStudents: {},
        showButton:true,
        filter: {
            search: "",
            sessTermId: "",
            classId: "",
            progId: "",
        },
        currentStudent: {},
        currentPg: false,
        stats: {},
        componentKey: 0,
        statistics: {},
        stats: [
            { heading: "Total", user_type: "Students", value: 0 },
            { heading: "Total", user_type: "Students with LIN", value: 0 },
            { heading: "Total", user_type: "Students without LIN", value: 0 },
        ],
        withLearner: 0,
        withoutLearner: 0,
        subscriptionStatus: {},
        unsyncedClasses: {},
        unsyncedStaff: {},
        session_term: '',
        unsyncedStudents: {},
        school_code:'',
        schoolcode:'',
        showCertificateButton: true,
    }
  },

  methods: {
    getStatus(student) {
      if(student.fname && student.lname && student.lga_of_birth_id && student.lga_id &&
      student.dob && student.sex) {
        return true
      } else {
        return false
      }
    },
    checkSchoolSubscription(sess_term = null) {
       this.loading = true;
       let uri = sess_term ? '/ogsera/registration/subscription/'+sess_term : '/ogsera/registration/subscription';
        axios.get(uri)
            .then((res) => {
                this.subscriptionStatus = res.data;
            })
            .catch((err) => {
            })
            .finally(() => {
              this.loading = false
            })
    },
    showPopUp() {
      this.$swal({
        icon: "warning",
        title: "Subscription Alert",
        html: 
          'You need to <b>Subscribe</b> to a plan for the current term to continue <br><br>' +
          '<a class="btn btn-success" href="/subscription">Subscribe Now</a> ',
        type: "warning",
        showCancelButton: false,
        showConfirmButton: false,
        confirmButtonText: "",
        cancelButtonText: "Close",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      })
    },
    showPopUpTwo() {
      let message = ''
      if(this.unsyncedClasses.length > 0) {
          message  = 'One or more classes contain students yet to be synced<br><br>' +
          '<a class="btn btn-success" href="/ogsera/registration/sync">Sync Students</a> '
      }
      if(this.unsyncedStaff.length > 0) {
          message  = 'One or more staff are yet to be synced<br><br>' +
          '<a class="btn btn-success" href="/ogsera/staff">Sync Students</a> '
      }
      if(this.unsyncedClasses.length > 0 && this.unsyncedStaff.length > 0) {
          message  = 'One or more classes contain students that are yet to be synced' +
          '<a class="btn btn-success ml-2" href="/ogsera/registration/sync">Sync Students</a> <br><br>' +
          'One or more staff are yet to be synced' +
          '<a class="btn btn-alternate ml-2" href="/ogsera/staff">Sync Staff</a> '  
      }

      this.$swal({
        icon: "error",
        title: "Notification",
        html: message,
        type: "warning",
        showCancelButton: false,
        showConfirmButton: false,
        confirmButtonText: "",
        cancelButtonText: "Close",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      })
    },
    showRegStudents(filters = null, url = false) {
      this.loading = true;
      this.withLearner = 0;
      this.withoutLearner = 0;
      let uri = url ? url : this.$route("ogsera.registration.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.regStudents = res.data.data;
          this.unsyncedClasses = res.data.unsynced
          this.unsyncedStaff = res.data.unsyncedStaff
          this.stats[0].value = this.regStudents.length
          this.regStudents.forEach((student) => {
            if(student.learner_id) {
                this.withLearner += 1
            }
            if(!student.learner_id) {
                this.withoutLearner += 1
            }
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
            Object.assign(student, {
              className:
                student.class_name + "  " + student.arm_name.toUpperCase(),
            });
          });
          this.stats[1].value = this.withLearner
          this.stats[2].value = this.withoutLearner
        })
        .catch((err) => {
        //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
          this.setSessionTermName(this.filter.sessTermId)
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
      this.filter.session_term_id = this.filter.sessTermId;
        axios
        .post(this.$route('result.admin.broadsheet.classes'), this.filter)
        .then((res) => {
            this.classes = res.data;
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
      this.classes.forEach((cls) => {
        if (id == "") {
          this.classDescName = "";
        }
        if (cls.id == id) {
          this.classDescName = cls.class_name;
        }
      });
    },
    setSessionTermName(id) {
      this.sesTermAll.forEach((ses_term) => {
        if (id == "") {
          this.classDescName = "";
        }
        if (ses_term.id == id) {
          this.session_term = ses_term.session.sesname + " - " + ses_term.term.term_name;
        }
      });
    },
    filterUnregistered() {
      this.unsyncedStudents = this.regStudents.filter(e => {
            return e.sync_status == 'no'
      })
    },
    filterSynced(id) {
      this.unsyncedStudents = this.regStudents.filter(e => {
            return e.id == id
      })
    },
    searchRegistered() {
      this.showRegStudents(this.filter);
      this.checkSchoolSubscription(this.filter.sessTermId);
    },
    reloadData() {
      this.getAllTerm();
      this.getClasses();
      this.showRegStudents();
      this.getAllProgrammes();
    },
    checkIfRequiredCertificate(){
      axios.post(this.getOgseraUrl('/api/edutams/check-certificate-status'), {schoolCode:this.schoolcode})
      .then(res => {
        if(res.data.required_certificate =='yes') {
          this.showCertificateButton=true;
        } else {
          this.showCertificateButton=false;

        }
      }).catch(err => {
        console.log(err);
      })
    },
    downloadCertificate(){
      this.loading = true;
      let payload ={
        code: this.schoolcode,
      }
      axios
      .post("/ogsera/certificate/create_entry", payload)
      .then((res) => {
        location.href="/ogsera/certificate/download"
      })
      .catch((err) => {
        //   swal("Error", this.getMessage('failedMessage'), "error");
      })
      .finally(() => {
        this.loading = false;
      });
    },
    getSchoolCode(){
      axios
      .get('/dashboard/admin/subSchool')
      .then((res) => {
        this.schoolcode = res.data.school_state_code == null ? this.$page.tenant.school_code : res.data.school_state_code;
        // this.checkIfRequiredCertificate()

      })
    },

  },
  mounted : function(){
    axios
    .get(this.$route('check_status'))
    .then((res) => {
      if(res.data.enable_sync_button =="yes")
        this.showButton = true;
      else this.showButton = false;
    })
    .catch((err) => {
    })
    .finally(() => {
      this.loading = false;
    });
    this.getSchoolCode()
    this.reloadData();
    this.checkSchoolSubscription()
  },
  beforeCreate() {
    axios
      .get(this.$route("sessionterm.active"))
      .then((res) => {
        this.st_active = res.data.data.id;
        this.filter.sessTermId = res.data.data.id;
      })
      .catch((err) => {
      })
      .finally(() => {
        this.loading = false;
      });
  },
  watch: {
    'filter.sessTermId':function(){
      this.showRegStudents(this.filter);
      this.getAllTerm()
      this.withLearner = 0;
      this.withoutLearner = 0;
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
  width: 50px;
  height: 50px;
}
</style>
