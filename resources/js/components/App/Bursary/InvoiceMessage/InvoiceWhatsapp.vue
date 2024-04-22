<template>
  <div>
 <!-- first card body -->
    <div class="card-body">
        <div class="mb-3 p-3">
          <div class="row" style="justify-content: space-around;">
            <div class="col-sm-6 col-md-6 col-lg-5">
              <div
                class="card widget-content bg-pink justify-content-center"
                style="height: 130px"
              >
                    <div class="widget-subheading px-auto">
                      <h6 class="text-secondary">
                        <strong
                          >Total sent Invoice </strong>
                          <h1>197</h1>
                      </h6>
                    </div>
                  </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-5 ml-2">
              <div
                class="card widget-content bg-pink justify-content-center"
                style="height: 130px"
              >
               <div class="widget-subheading px-auto">
                      <h6 class="text-secondary">
                        <strong
                          >Total Sent Invoice </strong> <br>
                          (Active Term)
                          <h1>97</h1> 
                      </h6>
                    </div>
                  </div>
            </div>
          </div>
        </div>
        <div class="card mb-3">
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
                  >
                    <option value="">-- Select Term --</option>
                    <option
                      v-for="ses_term in sesTermAll"
                      :key="ses_term.id"
                      :value="ses_term.id"
                    >
                      {{
                        ses_term.session.sesname +
                        " - " +
                        ses_term.term.term_name
                      }}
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
                    v-model="filter.progId"
                    @change="getClasses()"
                  >
                    <option value="">-- Select Division --</option>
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
                    <span
                      class="input-group-text"
                      v-if="getClassesLoading == true"
                    >
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <span class="input-group-text" v-else>Class</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.classDescId"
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
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Student</span>
                  </div>
                  <input
                    class="form-control"
                    v-model="filter.search"
                    type="text"
                    placeholder="Search By lastName,firstName or User ID"
                    :disabled="!smsDataload"
                  />
                  <div class="input-group-append">
                    <button
                      type="button"
                      class="input-group-text"
                      @click="FetchSmsData()"
                    >
                      Search
                    </button>
                  </div>
                </div>
              </div>
              <div
                class="col-md-6 text-center">
                <button
                  class="btn btn-alternate"
                  type="button"
                  @click="populate()"
                >
                  Fetch Parent Phone Number
                </button>
              </div>
              <div
                class="col-md-6 text-center"
                v-if="filter.classDescId && filter.progId && filter.sessTermId"
              >
                <button
                  class="btn btn-success "
                  type="button"
                  @click="populate()"
                >
                  Fetch Parent Number
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="card px-3">
          <div
            class="row p-3 d-flex justify-content-between"
          >
          <!-- v-if="smsDataload" -->
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6">
                <!-- v-if="loader" -->
                <div class="card-body">
                  <div class="scroll-area-lg">

                    <table
                      class="table table-striped table-sm table-bordered table-hover table-responsive-sm"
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
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td>Akidehin Isiaka <h6>FUNMC/212</h6></td>
                          <td>oladele@gmail.com</td>
                          <td><i class="fa fa-th" aria-hidden="true"></i></td>
                        </tr>
                        <tr>
                          <td>2</td>
                          <td>Badmus Kenny<h6>FUNMC/213</h6></td>
                          <td>badmus@gmail.com</td>
                          <td><i class="fa fa-th" aria-hidden="true"></i></td>
                        </tr>
                        <tr>
                          <td>3</td>
                          <td>Ishola Kenny <h6>FUNMC/214</h6></td>
                          <td class="text-success text-center"><b>Add</b></td>
                          <td><i class="fa fa-th" aria-hidden="true"></i></td>
                        </tr>
                        <tr>
                          <td>4</td>
                          <td>Folas Kenny <h6>FUNMC/216</h6></td>
                          <td>badmus@gmail.com</td>
                          <td><i class="fa fa-th" aria-hidden="true"></i></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                      <!-- <tbody>
                        <tr v-for="(user, index) in smsData" :key="index">
                          <td>{{ index + 1 }}</td>
                          <td>
                            <strong>{{
                              user.lname + " " + user.fname + " " + user.mname
                            }}</strong
                            ><br />
                            <span>
                              {{ user.user_id }}
                            </span>
                          </td>
                          <td class="text-center">
                            {{ user.res_msg_phone_number }}
                          </td>
                          <td>
                            <span
                              class="badge"
                              :class="{
                                'badge-danger':
                                  user.res_msg_status == 'pending',
                                'badge-success': user.res_msg_status == 'sent',
                              }"
                            >
                              {{ user.res_msg_status }}
                            </span>
                          </td>
                          <td class="text-center">
                            <p
                              class="d-flex justify-content-kbetween remove-space"
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                title="Edit"
                                @click="
                                  form.id = user.res_msg_id;
                                  form.phone = user.res_msg_phone_number;
                                  $bvModal.show('edit-phone');
                                "
                              >
                                <i
                                  class="pe-7s-note text-primary font-weight-bolder mr-2"
                                ></i>
                                 <span>Edit </span> 
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                title="Remove"
                                @click="
                                  deleteStudent(
                                    user.res_msg_id,
                                    user.reg_id,
                                    index
                                  )
                                "
                              >
                                <i
                                  class="pe-7s-trash text-danger font-weight-bolder mr-2"
                                ></i> 
                                <span>Remove</span>
                              </button>
                            </p>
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
                                    @click="
                                      form.id = user.res_msg_id;
                                      form.phone = user.res_msg_phone_number;
                                      $bvModal.show('edit-phone');
                                    "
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
                                    @click="
                                      deleteStudent(
                                        user.res_msg_id,
                                        user.reg_id,
                                        index
                                      )
                                    "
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
                      </tbody>   -->
                   
      
              <!-- v-else -->
              <!-- <div class="row">
                <div class="col-md-12">
                  <div class="alert alert-warning text-center p-3 my-5">
                    <h4>No Student For the class Select</h4>
                  </div>
                </div>
              </div> -->
            </div>
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6 pb-5">
              <h5 class="mt-2"><strong>Sample WhatsApp</strong></h5>

              <div class="card p-5 fw-bold card-border">
                <h6><b>Dear Parent,</b></h6>
                <p class="mt-3">
                  <b>Invoice for 1st Term 2023/2024 Session is ready.</b>
                </p>
                <p class="mt-3 font-weight-bold">
                  <b><strong>View Here:</strong></b>
                </p>
                <a class="text-success text-decoration-underline">
                  https//ademolabadmus-invoice-jss2.potters-college.net</a
                >
                <p>
                    <b> You can login to the School portal to download your child
                      Invoice</b>
                    </p>
                    <p><b>Regards,</b></p>
                    <p><b>Potter's Model College</b></p>
              </div>
              <div class="mt-3">
                <div class="d-flex">
                <button
                class="btn btn-alternate mt-2 mr-5 ml-4"
                @click="sendResultByWhatsapp()"
              >
                <b>Edit Sample Mail </b>
              </button>
              <button
                class="btn btn-success mt-2 float-right"
                style="background-color: #157324"
                @click="sendResultByWhatsapp()"
              >
              <i class="fa-regular fa-file text-white"></i>
                <b>Send invoice</b>
              </button>
              </div>
              </div>
            </div>
          </div>
          <div class="row">
            <!-- v-else -->
            <div class="col-md-12">
              <div class="alert alert-warning text-center p-3 my-5">
                <h4>Select The Filters to Fetch Student</h4>
              </div>
            </div>
          </div>
        </div>
      </div>


    <!-- Create Multiple Entry  -->
    <b-modal size="md" id="edit-phone" hide-footer>
      <template v-slot:modal-title> Edit Parent Whatsapp Number </template>

      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <form @submit.prevent="editpHONE">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Whatsapp Number</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    placeholder="08102345678"
                    v-mask="'###########'"
                    v-model="form.phone"
                    required
                  />
                </div>
                <!-- <p class="text-danger ml-2">{{validationError('name')}}</p> -->
              </div>
            </div>
          </div>
          <div class="d-block text-right card-footer">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              Update Parent whatsapp Number
            </button>
          </div>
        </form>
      </div>
    </b-modal>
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
import toastr from "toastr";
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
      whatsappData: {},
      form: {
        phone: "",
        id: "",
      },
      total_active_sess_term_result_whatsapp: 0,
      total_result_whatsapp: 0,
      whatsappLoad: false,
      loader: false,
    };
  },
  methods: {
    fetchData() {
      this.loading = true;
      axios
        .post("/result/messaging/whatsapp/fetch_whatsapp_populate", {
          filter: this.filter,
        })
        .then((res) => {
          this.loading = false;
          this.FetchSmsData();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Fetch Transfer History");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },

    getTotal() {
      this.loading = true;
      axios
        .post("/result/messaging/whatsapp/fetch_whatsapp_analytic", {
          filter: this.filter,
        })
        .then((res) => {
          this.loading = false;
          this.total_active_sess_term_result_whatsapp =
            res.data.total_active_sess_term_result_whatsapp;
          this.total_result_whatsapp = res.data.total_result_whatsapp;
          // this.fetchData();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Fetch Total Sent History");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },

    FetchSmsData(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("result.messaging.whatsapp.fetch");
      this.loading = true;
      axios
        .post(uri, {
          filter: this.filter,
        })
        .then((res) => {
          // this.whatsappLoad = true;
          this.whatsappData = res.data.data;

          this.whatsappLoad = true;
          if (res.data.data.length > 0) {
            this.loader = true;
          } else {
            this.loader = false;
          }
          this.loading = false;
          // this.getTotal();
          // this.smsDataload = true;
          // if (res.data.data.length > 0) {
          //   this.loader = true;
          // }
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Fetch whatsapp data");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },

    editpHONE() {
      this.loading = true;

      axios
        .post("/result/messaging/whatsapp/update_phone", this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("Parent Phone Changed");
          this.closeMe();
          this.FetchSmsData();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to perform action");
        })
        .finally(() => {
          this.loading = false;
          this.FetchSmsData();
          this.closeMe();
        });
    },

    closeMe() {
      this.$bvModal.hide("edit-phone");
    },

    deleteStudent(rec, stu_reg_id, idx) {
      this.$swal({
        icon: "warning",
        title: "Delete Student For Email",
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
          this.loading = true;

          this.whatsappData.splice(idx, 1);

          axios
            .post(this.$route("result.messaging.whatsapp.delete_whatsapp"), {
              id: rec,
              reg_id: stu_reg_id,
            })
            .then(({ data }) => {
              this.loading = false;

              toastr["success"]("operation Successful", "success");
            })
            .catch((err) => {
              this.loading = false;
              this.$swal("Error", "Operation Failed", "error");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    sendResultByWhatsapp() {
      this.loading = true;
      axios
        .post(
          "/result/messaging/whatsapp/send_result_by_whatsapp",
          this.whatsappData
        )
        .then((res) => {
          if (res.status == 200) {
            toastr["success"]("Mail Sent Successfully", "success");
          }

          this.FetchSmsData();
          this.getTotal();
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
          this.FetchSmsData();
          this.getTotal();
        });
    },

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
    this.getTotal();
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
.bg-pink {
  background-color: #fff5f5;
}
</style>

