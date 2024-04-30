<template>
  <div>
    <div class="card-body">
      <div class="mb-3 p-3">
        <div
          class="row mb-4"
          style="border-bottom: 1px solid #dddddd !important"
        >
          <div class="col-md-6">
            <div class="card mb-3 widget-content bg-pink" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">
                    <strong>Total</strong>
                  </div>
                  <div class="widget-subheading text-dark">
                    Invoice sent by mail
                  </div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-dark">
                    <h1 class="font-weight-bold">{{ total_invoice_email }}</h1>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card mb-3 widget-content bg-pink" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">
                    <strong>Total</strong>
                  </div>
                  <div class="widget-subheading text-dark">
                 Invoice sent in Active Term
                  </div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-dark">
                    <h1 class="font-weight-bold">
                      {{ total_active_sess_term_invoice_email }}
                    </h1>
                  </div>
                </div>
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
                      ses_term.session.sesname + " - " + ses_term.term.term_name
                    }}
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Division</span>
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
                  :disabled="!emailLoad"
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
              class="col-md-6 text-center"
              v-if="filter.classDescId && filter.progId && filter.sessTermId"
            >
              <button
                class="btn btn-success"
                type="button"
                @click="fetchMail()"
              >
                Fetch Parent Email
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="card px-3">
        <div v-if="emailLoad" class="row p-3 d-flex justify-content-between">
          <!-- v-if="emailload" -->
          <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6">
            <!-- v-if="loader" -->
            <div class="card-body">
              <div class="scroll-area-lg">
                <button
                  v-if="checkedData != null && checkedData.length > 0"
                  type="button"
                  class="mr-2 btn btn-alternate float-right mb-3"
                  @click="ResendMail"
                >
                  Resend Invoice
                </button>
                <table
                  class="table table-striped table-md table-bordered table-hover table-responsive-sm"
                >
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <thead>
                    <tr class="text-left">
                      <th class="d-flex justify-content-between" v-if="show">
                        <input
                          type="checkbox"
                          v-model="selectAll"
                          ref="rolesSelected"
                          @change="calcSelected"
                        />
                        <span class="ml-1">Resend</span>
                      </th>
                      <th>#</th>
                      <th>Student Name</th>
                      <th>Parent Email</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(user, index) in emailData" :key="index">
                      <td v-if="user.res_msg_status == 'sent'">
                        <input
                          type="checkbox"
                          v-model="selected"
                          :value="user.res_msg_id"
                          number
                          :name="'check' + index"
                          :checked="user.res_msg_id"
                          @change="calcSelected"
                        />
                      </td>
                      <td v-if="user.res_msg_status == 'pending' && show"></td>

                      <td>{{ index + 1 }}</td>
                      <td style="max-width: 100px; word-wrap: break-word">
                        {{ user.fname + " " + user.lname + " " + user.mname }}
                        <br />

                        {{ user.user_id }}
                      </td>
                      <td>
                        {{ user.res_email }}
                      </td>
                      <td>
                        <span
                          class="badge 'text-center'"
                          :class="{
                            'badge-warning': user.res_msg_status == 'pending',
                            'badge-success': user.res_msg_status == 'sent',
                          }"
                        >
                          {{ user.res_msg_status }}
                        </span>
                      </td>

                      <td class="text-center" width="50%">
                        <span
                          @click="
                            form.id = user.res_msg_id;
                            form.email = user.res_email;
                            $bvModal.show('edit-email');
                          "
                          style="cursor: pointer"
                          class="text-success font-weight-bolder"
                        >
                          Edit
                        </span>
                        <span>|</span>
                        <span
                          @click="
                            delete_email(user.res_msg_id, user.reg_id, index)
                          "
                          style="cursor: pointer"
                          class="text-danger font-weight-bolder"
                        >
                          Delete
                        </span>
                      </td>

                      <!-- <td>{{ index + 1 }}</td>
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
                        {{ user.res_email }}
                      </td> -->
                      <!-- <td>
                        <span
                          class="badge"
                          :class="{
                            'badge-danger': user.res_msg_status == 'pending',
                            'badge-success': user.res_msg_status == 'sent',
                          }"
                        >
                          {{ user.res_msg_status }}
                        </span>
                      </td>
                      <td class="text-center">
                        <p class="d-flex justify-content-between remove-space">
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            title="Edit"
                            @click="
                              form.id = user.res_msg_id;
                              form.email = user.res_email;
                              $bvModal.show('edit-email');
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
                              delete_email(user.res_msg_id, user.reg_id, index)
                            "
                          >
                            <i
                              class="pe-7s-trash text-danger font-weight-bolder mr-2"
                            ></i>
                            <span>Remove</span>
                          </button>
                        </p>
                      </td> -->
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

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
            <h5 class="mt-2"><strong>Sample Mail</strong></h5>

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
                <b>
                  You can login to the School portal to download your child
                  Invoice</b
                >
              </p>
              <p><b>Regards,</b></p>
              <p><b>Potter's Model College</b></p>
            </div>
            <div class="mt-3">
              <button
                class="btn btn-success mt-2 float-right"
                style="background-color: #157324"
                @click="sendInvoiceByEmail()"
              >
                <i class="fa-regular fa-file text-white"></i>
                <b>Send invoice</b>
              </button>
            </div>
          </div>
        </div>
        <div class="row" v-else>
          <!-- v-else -->
          <div class="col-md-12">
            <div class="alert alert-warning text-center p-3 my-5">
              <h4>Select The Filters to Fetch Student</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
    <b-modal size="md" id="edit-email" hide-footer>
      <template v-slot:modal-title> Edit Parent Email </template>

      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <form @submit.prevent="editEmail">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Email address</span>
                  </div>
                  <input
                    type="email"
                    class="form-control"
                    placeholder="johndoe@gmail.com"
                    v-model="form.email"
                    required
                  />
                </div>
                <!-- <p class="text-danger ml-2">{{validationError('name')}}</p> -->
                <div class="d-block text-right card-footer">
                  <button
                    type="button"
                    class="mr-2 btn btn-link btn-sm"
                    @click="closeMe"
                  >
                    Cancel
                  </button>
                  <button type="submit" class="btn btn-primary btn-sm">
                    Update Parent Email Address
                  </button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </b-modal>
  </div>

  <!-- create quiz name  -->
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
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
      emailData: {},
      emailLoad: false,
      form: {
        email: "",
        id: "",
      },
      loader: false,
      total_active_sess_term_invoice_email: 0,
      total_invoice_email: 0,
      send_invoice_by_email: {},
      selected: [],
      checkedData: null,
      show: false,
      // subjects: {},
      // duplicates: {},
      // allocations: {},
      // currentAllocation: {},
      // caType: {},
      // duplicates: {},
      // settings: {},
      // allocation: {},
    };
  },
  computed: {
    selectAll: {
      get() {
        return (
          this.selected.length === this.emailData.length &&
          this.emailData.length > 0
        );
      },
      set(value) {
        if (value) {
          this.selected = this.emailData.map((user) => user.res_msg_id);
        } else {
          this.selected = [];
        }
        this.calcSelected();
      },
    },
  },
  methods: {
    ResendMail() {
      this.loading = true;
      let data = this.checkedData;
      axios
        .post("/invoice/messaging/mail/send_invoice_by_email", data)
        .then((res) => {
          if (res.status == 200) {
            toastr["success"]("Mail Sent Successfully", "success");
          }

          this.fetchMailData();
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
          this.fetchMailData();
          this.fetch_email_analytics();
        });
    },
    toggleSelectAll() {
      this.selectAll = !this.selectAll;
    },
    calcSelected() {
      this.checkedData = this.emailData.filter((user) =>
        this.selected.includes(user.res_msg_id)
      );
      // console.log(this.checkedData, 1222);
    },
    fetchMailData(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("invoice.messaging.fetch_email");
      axios
        .post(uri, {
          filter: this.filter,
        })
        .then((res) => {
          // console.log(res);
          this.emailData = res.data.data;
          // this.getAnalytic();
          let sentExists = res.data.data.some(
            (ele) => ele.res_msg_status === "sent"
          );

          if (sentExists) {
            this.show = true;
          } else {
            this.show = false;
          }
          this.emailLoad = true;
          if (res.data.data.length > 0) {
            this.loader = true;
          } else {
            this.loader = false;
          }
          // this.quickTransfer = res.data.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to fecth email data");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    fetchMail() {
      this.loading = true;
      axios
        .post(this.$route("invoice.messaging.email_message"), {
          filter: this.filter,
        })
        .then((res) => {
          this.fetchMailData();
          // this.loading = false;
          // this.emailLoad = false;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to fecth history");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    editEmail() {
      this.loading = true;

      axios
        .post(this.$route("invoice.messaging.edit_email"), this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("Parent Email Changed");
          this.closeMe();
          this.fetchMailData();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to perform action");
        })
        .finally(() => {
          this.loading = false;
          this.fetchMailData();
          this.closeMe();
        });
    },

    closeMe() {
      this.$bvModal.hide("edit-email");
    },

    delete_email(rec, stu_reg_id, idx) {
      this.$swal({
        icon: "warning",
        title: "Remove Student From Email ",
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

          this.emailData.splice(idx, 1);

          axios
            .post(this.$route("invoice.messaging.delete_email"), {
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
    fetch_email_analytics() {
      this.loading = true;
      axios
        .post(this.$route("invoice.messaging.fetch_email_analytics"))
        .then((res) => {
          // console.log(res, 1233);
          this.loading = false;
          this.total_invoice_email =
            res.data.total_active_sess_term_invoice_email;
          this.total_active_sess_term_invoice_email =
            res.data.total_invoice_email;
        })

        .finally(() => {
          this.loading = false;
        });
    },
    // search_email(){
    //   this.fetchMailData();
    // },
    sendResultByEmail() {
      this.loading = true;
      axios
        .post(
          this.$route("invoice.messaging.send_invoice_by_email"),
          this.emailData
        )
        .then((res) => {
          if (res.status == 200) {
            toastr["success"]("Mail Sent Successfully", "success");
          }

          this.fetchMailData();
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
          this.fetchMailData();
          this.fetch_email_analytics();
        });
    },
    getProgramme() {
      this.loading = true;
      axios
        .get(this.$route("invoice.messaging.get_programme_invoice_message"))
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
        .post(
          this.$route("invoice.messaging.get_all_classes_invoice_message"),
          {
            progId: this.filter.progId,
          }
        )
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
    this.fetch_email_analytics();
    // this.emailLoad = true;
  },
};
</script>

<style scoped>
.ratingstyle .Rate__star {
  padding: 0 !important;
}

.bg-pink {
  background-color: #fff5f5;
}

.btn-deep {
  background-color: #157323 !important;
}

.parent {
  border: 1px solid green;
  font-size: 16px;
  font-weight: 20px;
}
</style>
