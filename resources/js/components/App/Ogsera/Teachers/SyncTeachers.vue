<template>
    <transition name="fade" mode="out-in">
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
  
          <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                  <li class="breadcrumb-item active" aria-current="page">Teachers</li>
              </ol>
          </nav>
          <div class="col-sm-12 mt-2">
              <stats :statistics="stats" :key="componentKey" />
          </div>
          <div class="row">
                <div class="col-6">
                    <div class="alert alert-success">
                        <b>The following fields are required to sync staff successfully to OGSERA</b>
                        <ul>
                            <li>Staff ID</li>
                            <li>Name (Firstname and lastname, middle name is optional)</li>
                            <li>Phone</li>
                            <li>Email</li>
                            <li>Date of birth</li>
                            <li>Date of first appointment</li>
                            <li>Address</li>
                            <li>LGA of origin</li>
                            <li>Gender</li>
                            <li>Highest Qualification and Date</li>
                            <li>Specialization</li>
                            <li>Major Subject</li>
                        </ul>
                    </div>
                </div>
                <div class="col-6">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-danger" v-if="unsyncedStaff.length > 0">
                                <b>Note</b> One or more Staff are yet to be synced to OGSERA
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="alert alert-warning" v-if="withoutStaffId > 0">
                                <b>Note</b> One or more Staff are without Staff ID and prevents syncing to OGSERA
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <!-- <div v-if="subscriptionStatus == '' || (subscriptionStatus && subscriptionStatus.status != 'active')">
                                <div class="alert alert-warning" v-if="session_term">
                                    You need an Active Subscription for <b>{{session_term}}</b>
                                    <a target="tabs" href="/subscription" class="btn btn-success btn-sm ml-4">PAY NOW</a>
                                </div>
                            </div> -->
                            <div class="alert alert-info">
                                <h4><b>Note:</b> This service is <b>FREE</b></h4>
                            </div>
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
                  All Staff
              </div>
              <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                 <!-- <a class="btn btn-success btn-lg"
                  :href="`/ogsera/certificate/create_entry/${schoolcode}`"
                  target="_blank"
                  v-if="showCertificateButton"
                  >
                    <i class="fa fa-cogs mr-2"></i> Download certificate
                  </a> -->
                  <button v-if="
                    userHasPermission('ogsera.admin.registration.sync') && showButton
                    "
                    :disabled="withoutStaffId > 0"
                    class="btn btn-dark btn-lg"
                      @click="syncStaff"
                  >
                     <i class="fa fa-cogs mr-2"></i> Sync to OGSERA
                </button>
              </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 col-8 mb-2">
                        <div class="input-group">
                            <input type="text" 
                                v-model="filter.search" class="form-control" 
                                placeholder="Name, email or Phone Number"
                            />
                        </div>
                    </div>
                    <div class="col-md-3 col-4">
                        <button @click="searchStaff" 
                            class="btn btn-success btn-sm px-3 mt-1">
                            Filter
                        </button>
                    </div>
                </div>
              <div class="scroll-area-xlg">
                  <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                  <table v-if="staff.length"
                      class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                  >
                      <thead>
                      <tr>
                          <th width="3%">#</th>
                          <th width="15%">Staff ID</th>
                          <th width="30%">Staff Info</th>
                          <th>Email</th>
                          <th width="15%">Phone</th>
                          <th width="10%">Status</th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr
                          v-for="(user, index) in staff"
                          :key="user.id"
                      >
                          <td>
                            {{ index + 1 }}
                          </td>
                          <td>
                            {{ user.stf_id }}
                          </td>
                          <td>
                            <div class="img float-left mr-2">
                                <a href="" target="_blank"
                                ><img
                                    class="img-fluid rounded-circle"
                                    :src="user.image"
                                    alt="Student Image"
                                /></a>
                            </div>
                            <div class="float-left details">
                                <p style="margin-bottom: 2px !important">{{ user.fullname }}</p>
                                <p style="font-size: 12px !important; margin-bottom: 1px !important">
                                {{ user.sex }}
                                </p>
                                <p v-if="getStatus(user)" class="text-success font-weight-bold">Complete Sync data</p>
                                <p v-else class="text-danger font-weight-bold">Incomplete Sync data</p>
                            </div>
                          </td>
                          <td>
                            {{ user.email ? user.email : '' }}
                          </td>
                          <td>
                            {{ user.phone ? user.phone : '-' }}
                          </td>
                          <td>
                              <div
                                  class="mb-2 mr-2 badge badge-pill badge-success"
                                  :class="{'badge-success': user.sync_status == 'yes',
                                  'badge-danger': user.sync_status == 'no'}"
                              >
                                  {{user.sync_status == 'yes' ? 'Synced' : 'Not Synced'}}
                              </div>
                          </td>
                          <td v-if="user.sync_status == 'yes'" @click="syncPrincipal(user.staff_id)">
                             <button class="btn btn-sm btn-alternate">
                                Sync as School Head
                             </button>
                          </td>
                      </tr>
                      </tbody>
                  </table>
                  <div v-else class="alert alert-info text-center">
                      <h5>No Staff record found !!</h5>
                  </div>
                  </div>
              </div>
            <!-- <div class="text-right card-footer">
                  <pagination :links="students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
              </div> -->
          </div>
  
          <!-- Select Class -->
          <!-- <b-modal size="md" id="select-class" hide-footer title="Select Class from OGSERA to sync learners' details">
              <SelectClass :my_modal="this.$bvModal" :regStudents = "unsyncedStudents" @sync-successful="searchStaff"/>
          </b-modal> -->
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
          heading: "OGSERA Staff",
          subheading: "Sync Staff to OGSERA",
          icon: "vsm-icon pe-7s-tools",
          loading: false,
          sesTermAll: "",
          programmes: {},
          classes: {},
          classDescName: "",
          regStudents: {},
          staff: {},
          showButton: false,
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
              { heading: "Total", user_type: "Staff", value: 0 },
              { heading: "Total", user_type: "Staff with ID", value: 0 },
              { heading: "Total", user_type: "Staff without ID", value: 0 },
              { heading: "Total", user_type: "Synced", value: 0 },
          ],
          withStaffId: 0,
          withoutStaffId: 0,
          subscriptionStatus: {},
          unsyncedStaff: {},
          unsyncedStaffData: {},
          session_term: '',
          unsyncedStaff: {},
          school_code:'',
          schoolcode:'',
          showCertificateButton:false,
      }
    },
  
    methods: {
      getStatus(staff) {
        if(staff.fname && staff.lname && staff.dob && staff.sex && staff.stf_id && staff.phone &&
        staff.email && staff.qualification_id && staff.specialization_id && staff.year &&
        staff.address && staff.lga_id && staff.date_of_first_appointment && staff.major_subject_id) {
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
      showStaff(filters = null, url = false) {
        this.loading = true;
        let uri = url ? url : this.$route("ogsera.staff.fetch");
        axios
          .post(uri, { filters: filters })
          .then((res) => {
            this.staff = res.data.data;
            this.unsyncedStaff = res.data.unsynced
            this.withStaffId = res.data.analytics.WITH_ID
            this.withoutStaffId = res.data.analytics.WITHOUT_ID
            this.staff.forEach((user) => {
              if (user.mname == null) {
                Object.assign(user, {
                  fullname: user.lname + "  " + user.fname,
                });
              } else {
                Object.assign(user, {
                  fullname:
                    user.lname + "  " + user.fname + "  " + user.mname,
                });
              }
            });
            if(this.filter.search == '') {
                this.stats[0].value = this.staff.length
                this.stats[1].value = this.withStaffId
                this.stats[2].value = this.withoutStaffId
                this.stats[3].value = res.data.analytics.TOTAL_SYNC
            }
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
      syncStaff() {
        this.loading = true;
        axios.post("/ogsera/staff/synchronize", this.unsyncedStaff)
            .then((res) => {
                toastr.success('Staff synced successfully')
                this.reloadData()
            })
            .catch((err) => {
              this.$swal("Error", 
                "An error occured. This might be due to incomplete staff data such as " + 
                "Date of birth, LGA of Origin, Email, Phone, Address, Highest Qualification and date, Specialization, Major Subject and Date of first appointment. Make sure " +
                "all data listed above are filled for all staff before syncing", 
                "error");
            })
            .finally(() => {
              this.loading = false
            })
      },
      syncPrincipal(principalId) {
        this.loading = true;
        axios.post("/ogsera/staff/synchronize/schoolhead", {id: principalId})
            .then((res) => {
                toastr.success('School Head synced successfully')
                this.reloadData()
            })
            .catch((err) => {
              this.$swal("Error", 
                "An error occured.", "error");
            })
            .finally(() => {
              this.loading = false
            })
      },
      searchStaff() {
        this.showStaff(this.filter);
        this.checkSchoolSubscription(this.filter.sessTermId);
      },
      reloadData() {
        this.getAllTerm();
        this.getClasses();
        this.showStaff();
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
          this.checkIfRequiredCertificate()
  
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
        this.showStaff(this.filter);
        this.getAllTerm()
        this.withStaffId = 0;
        this.withoutStaffId = 0;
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
  