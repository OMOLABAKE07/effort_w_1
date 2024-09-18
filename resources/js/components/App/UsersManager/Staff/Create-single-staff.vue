<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createStaffLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createStaff">
      <div class="card-body">
        <div class="row">
          <div class="col-12">
            <div
              class="btn-actions-pane-right text-capitalize actions-icon-btn float-right"
            >
              <b-badge href="#" variant="primary" id="staffCreate" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
              </b-badge>
              <b-popover
                :target="'staffCreate'"
                :placement="'right'"
                title="Add a single Staff"
                triggers="hover focus"
                :content="'Kindly fill in the information of your staff  appropriately then click on the save button.'"
              ></b-popover>
            </div>
            <h5 style="color: #777777">
              <b>BASIC INFORMATION</b>
              <small>(Note: The following fields are required)</small>
            </h5>
            <hr />
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Staff ID</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.userId"
                :class="{ 'is-invalid': form.errors.has('userId') }"
                name="userId"
                required
              />
              <has-error :form="form" field="userId"></has-error>
            </div>
            <!-- <p >{{errorMsg.staffId}}</p> -->
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Firstname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.firstName"
                :class="{ 'is-invalid': form.errors.has('firstName') }"
                name="firstName"
                required
              />
              <has-error :form="form" field="firstName"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Lastname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.lastName"
                :class="{ 'is-invalid': form.errors.has('lastName') }"
                name="lastName"
              />
              <has-error :form="form" field="lastName"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Other Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.middleName"
                :class="{ 'is-invalid': form.errors.has('middleName') }"
                name="middleName"
              />
              <has-error :form="form" field="middleName"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Staff Email</span>
              </div>
              <input
                type="email"
                class="form-control"
                v-model="form.email"
                :class="{ 'is-invalid': form.errors.has('email') }"
                name="email"
                required
              />
              <has-error :form="form" field="email"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Date of Birth</span>
              </div>
              <input
                type="date"
                class="form-control"
                :class="{ 'is-invalid': form.errors.has('birthDate') }"
                name="birthDate"
                v-model="form.birthDate"
                required
              />
              <has-error :form="form" field="birthDate"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">State</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.state"
                @change="getLga()"
                name="state"
                required
              >
                <option value>-- Choose --</option>
                <option
                  v-for="state in states"
                  :key="state.id"
                  :value="state.id"
                >
                  {{ state.stname }}
                </option>
              </select>
            </div>
          </div>

          <div class="col-sm-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getLgaLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Lga</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.lga_id"
                name="lga_id"
                required
              >
                <option>-- Choose --</option>
                <option v-for="lga in lgas" :key="lga.id" :value="lga.id">
                  {{ lga.lganame }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Staff Phone</span>
              </div>
              <input
                type="text"
                class="form-control"
                placeholder="(e.g. 08051111111)"
                v-model="form.phone"
                :class="{ 'is-invalid': form.errors.has('phone') }"
                name="phone"
                v-mask="'###########'"
                required
              />
              <has-error :form="form" field="phone"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Sex</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.sex"
                name="sex"
                :class="{ 'is-invalid': form.errors.has('sex') }"
                required
              >
                <option value>-Choose-</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
              </select>
              <has-error :form="form" field="sex"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Staff Type</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.staff_type"
                name="staff_type"
                :class="{ 'is-invalid': form.errors.has('staff_type') }"
              >
                <option value>-Choose-</option>
                <option value="teaching">Teaching</option>
                <option value="non-teaching">Non-Teaching</option>
              </select>
              <has-error :form="form" field="staff_type"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Date Of First Appointment</span>
              </div>
              <input
                type="date"
                class="form-control"
                v-model="form.date_of_first_appointment"
              />
            </div>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Employment Status</span>
              </div>
              <select
                name=""
                class="form-control custom-select"
                v-model="form.employment_status_id"
              >
                <option value="">--Select--</option>
                <option
                  v-for="emp in employement_status"
                  :value="emp.id"
                  :key="emp.id"
                >
                  {{ emp.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Grade</span>
              </div>

              <select
                name=""
                class="form-control custom-select"
                v-model="form.grade_id"
              >
                <option value="">--Select--</option>
                <option
                  v-for="(gr, i) in teachers_grade"
                  :key="i"
                  :value="gr.id"
                >
                  {{ gr.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mt-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Specialization</span>
              </div>

              <select
                name=""
                class="form-control custom-select"
                v-model="form.specialization_id"
              >
                <option value="">--Select--</option>
                <option
                  v-for="(sp, i) in specializations"
                  :key="i"
                  :value="sp.id"
                >
                  {{ sp.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mt-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Date posted to school</span>
              </div>
              <input
                type="date"
                class="form-control"
                v-model="form.date_posted_to_school"
              />
            </div>
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Employment Date</span>
              </div>
              <input
                type="date"
                class="form-control"
                :class="{ 'is-invalid': form.errors.has('empDate') }"
                name="empDate"
                v-model="form.empDate"
              />
              <has-error :form="form" field="empDate"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Confirmation Date</span>
              </div>
              <input
                type="date"
                class="form-control"
                :class="{ 'is-invalid': form.errors.has('confDate') }"
                name="confDate"
                v-model="form.confDate"
              />
              <has-error :form="form" field="confDate"></has-error>
            </div>
            <p></p>
          </div>

          <div class="col-md-12 col-12 mt-1 mb-2">
            <button
              type="button"
              @click="addSearchResult(searchInputs)"
              class="btn btn-primary btn-md float-right mr-2"
            >
              <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
              Add Qualifications
            </button>
          </div>
          <div class="row col-md-12">
            <div class="col-md-8"></div>
            <div class="col-md-2">
              <span class="hide_heading"
                >Select Highest <br />
                Qualification</span
              >
            </div>
            <div class="col-md-2"></div>
          </div>
          <div
            class="row col-md-12 col-12 mobile_resp"
            v-if="searchInputs.length > 0"
          >
            <div
              class="row col-md-12 col-12 mobile_resp"
              v-for="(inp, i) in searchInputs"
              :key="'inp' + i"
            >
              <div class="col-md-4 col-12 mb-3 mobile_padding">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Qualification</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="inp.qualification"
                    :id="`search${i}`"
                    @change="runProcess(i)"
                    required
                  >
                    <option value="">--Select--</option>
                    <option
                      v-for="(qns, i) in qualifications"
                      :key="i"
                      :value="qns.id"
                    >
                      {{ qns.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 col-12 mobile_padding">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Date</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="inp.qualification_date"
                    required
                  >
                    <option value="">--Select Year--</option>
                    <option v-for="(year, i) in years" :key="i" :value="year">
                      {{ year }}
                    </option>
                  </select>

                  <!-- <input type="year" name="yearpicker" id="yearpicker" class="form-control" v-model="inp.qualification_date"  /> -->
                </div>
              </div>

              <div class="col-md-2 col-12 text-center display">
                <span>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Highest
                  Qualification</span
                >
              </div>

              <div class="col-md-2 col-12 mt-2 ml-4 mobile_padding1">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input
                  class="form-check-input centered mt-1 mobile_padding3"
                  :id="'flexRadioDefault' + i"
                  type="radio"
                  required
                  name="flexRadioDefault"
                  :value="inp.is_highest"
                  v-model="inp.is_highest"
                  @click="runProcess(i)"
                />
              </div>
              <div class="col-md-1 col-12 ml-4 mobile_padding2">
                <button
                  v-if="i > 0"
                  type="button"
                  @click="removeSearchResult(i, searchInputs)"
                  class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash"
                ></button>
              </div>
            </div>
          </div>
          <div class="col-md-6 mt-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Major Subject</span>
              </div>

              <select
                name=""
                class="form-control custom-select"
                v-model="form.major_subject_id"
                required
              >
                <option value="">--Select--</option>
                <option
                  v-for="(sub, i) in teachers_subject"
                  :key="i"
                  :value="sub.id"
                >
                  {{ sub.subject_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mt-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Minor Subject</span>
              </div>

              <select
                name=""
                class="form-control custom-select"
                v-model="form.minor_subject_id"
                required
              >
                <option value="">--Select--</option>
                <option
                  v-for="(subj, i) in teachers_subject"
                  :key="i"
                  :value="subj.id"
                >
                  {{ subj.subject_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-sm-6 mt-3" v-if="form.staff_type == 'teaching'">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Division</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.type_id"
                name="staff_type"
                :class="{ 'is-invalid': form.errors.has('staff_type') }"
              >
                <option value>-Choose-</option>
                <option
                  v-for="(div, index) in division"
                  :key="index"
                  :value="div.id"
                >
                  {{ div.div_name }}
                </option>
              </select>
              <has-error :form="form" field="staff_type"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6 mb-3 mt-3">
            <a class="btn btn-light" @click="showForm">{{ text }}</a>
          </div>
        </div>
        <div class="row" v-if="showmore == true">
          <div class="col-12">
            <h5 style="color: #777777">
              <b>OTHER INFORMATION</b>
              <small>(Note: The following fields are optional)</small>
            </h5>
            <hr />
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Religion</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.religion"
                name="religion"
                :class="{ 'is-invalid': form.errors.has('religion') }"
              >
                <option value>-Choose-</option>
                <option value="islam">Islam</option>
                <option value="christianity">Christianity</option>
                <option value="traditional">Traditional</option>
                <option value="others">Others</option>
              </select>
              <has-error :form="form" field="religion"></has-error>
            </div>
            <p></p>
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Contact Address</span>
              </div>
              <textarea
                class="form-control"
                v-model="form.address"
                name="address"
                :class="{ 'is-invalid': form.errors.has('address') }"
              ></textarea>
              <has-error :form="form" field="address"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-12">
            <hr />
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Guarantor Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                :class="{ 'is-invalid': form.errors.has('guarantorName') }"
                name="guarantorName"
                v-model="form.guarantorName"
              />
              <has-error :form="form" field="guarantorName"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Guarantor Phone</span>
              </div>
              <input
                type="text"
                class="form-control"
                placeholder="(e.g. 08051111111)"
                v-model="form.guarantorPhone"
                :class="{ 'is-invalid': form.errors.has('guarantorPhone') }"
                name="guarantorPhone"
                v-mask="'###########'"
              />
              <has-error :form="form" field="guarantorPhone"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Guarantor Address</span>
              </div>
              <textarea
                class="form-control"
                v-model="form.guarantorAddress"
                name="guarantorAddress"
                :class="{ 'is-invalid': form.errors.has('guarantorAddress') }"
              ></textarea>
              <has-error :form="form" field="guarantorAddress"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-12">
            <hr />
            <h5 style="color: #777777">
              <b>Next of Kin details</b>
            </h5>
            <hr />
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                :class="{ 'is-invalid': form.errors.has('nxtName') }"
                name="nxtName"
                v-model="form.nxtName"
              />
              <has-error :form="form" field="nxtName"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Phone Number</span>
              </div>
              <input
                type="text"
                class="form-control"
                placeholder="(e.g. 08051111111)"
                v-model="form.nxtPhone"
                :class="{ 'is-invalid': form.errors.has('nxtPhone') }"
                name="nxtPhone"
                v-mask="'###########'"
              />
              <has-error :form="form" field="nxtPhone"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Relationship</span>
              </div>
              <input
                type="text"
                class="form-control"
                :class="{ 'is-invalid': form.errors.has('nxtRel') }"
                name="nxtRel"
                v-model="form.nxtRel"
              />
              <has-error :form="form" field="nxtRel"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Address</span>
              </div>
              <textarea
                class="form-control"
                v-model="form.nxtAddress"
                name="nxtAddress"
                :class="{ 'is-invalid': form.errors.has('nxtAddress') }"
              ></textarea>
              <has-error :form="form" field="nxtAddress"></has-error>
            </div>
            <p></p>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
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
  props: {
    my_modal: Object,
    states: {},
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Create Staff",
    };
  },
  mounted() {
    this.setYears();
    this.getDivision();
    this.fetch_employement_status();
    this.get_teachers_grades();
    this.fetch_specialization();
    this.qualification();
    this.get_teachers_subjects();
    this.searchInputs = [{ qualification: "", qualification_date: "" }];
  },
  data() {
    return {
      showmore: false,
      text: "Show More",
      lgas: {},
      division: {},
      createStaffLoading: false,
      form: new Form({
        userId: "",
        firstName: "",
        lastName: "",
        middleName: "",
        email: "",
        phone: "",
        birthDate: "",
        sex: "",
        address: "",
        lga_id: "",
        religion: "",
        state: "",
        empDate: "",
        confDate: "",
        guarantorName: "",
        guarantorPhone: "",
        guarantorAddress: "",
        nxtName: "",
        nxtPhone: "",
        nxtRel: "",
        nxtAddress: "",
        staff_type: "",
        type_id: "",
        date_posted_to_school: "",
        grade_id: "",
        date_of_first_appointment: "",
        employment_status_id: "",
        specialization_id: "",
        major_subject_id: "",
        minor_subject_id: "",
      }),
      getLgaLoading: false,
      // errorMsg : {},
      employement_status: "",
      teachers_grade: "",
      specializations: "",
      qualifications: "",
      years: [],
      searchInputs: [],
      teachers_subject: "",
    };
  },
  methods: {
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-single-staff");
    },
    showForm() {
      if (this.text == "Show More") {
        this.text = "Show Less";
      } else if (this.text == "Show Less") {
        this.text = "Show More";
      }
      this.showmore = !this.showmore;
    },
    createStaff() {
      this.createStaffLoading = true;
      this.form.qualifications = JSON.stringify(this.searchInputs);
      this.form
        .post("/users/staff/create_staff")
        .then(({ data }) => {
          this.createStaffLoading = false;
          this.$emit("staff-created", data);
          toastr["success"](
            this.getMessage("createSuccess", ["Staff"]),
            "success"
          );
          this.closeMe();
        })
        .catch((err) => {
          // this.errorMsg = err.response.data.errors;
          this.createStaffLoading = false;

          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Staff"]),
            "error"
          );
          console.log(err);
        });
    },
    getLga() {
      this.getLgaLoading = true;
      axios
        .get(this.$route("app.lgas", this.form.state))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          this.getLgaLoading = false;
        });
    },
    getDivision() {
      axios
        .get("/academics/subschool/divisions")
        .then((res) => {
          this.division = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          this.getLgaLoading = false;
        });
    },

    fetch_employement_status() {
      this.loading = true;
      axios
        .get("/get-employment-status")
        .then((res) => {
          this.employement_status = res.data;
          this.employement_status.splice(2, 1);
        })
        .catch((err) => {
          toastr.error("Unable to fetch employement try again later");
        })
        .finally(() => (this.loading = false));
    },

    get_teachers_grades() {
      this.loading = true;
      axios
        .get("/get-teacher-grade")
        .then((res) => {
          this.teachers_grade = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch teachers grades, try again later");
        })
        .finally(() => (this.loading = false));
    },

    fetch_specialization() {
      this.loading = true;
      axios
        .get("/get-specializations")
        .then((res) => {
          this.specializations = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch specializations, try again later");
        })
        .finally(() => (this.loading = false));
    },

    addSearchResult(searchInputs) {
      this.searchInputs.push({});
    },

    runProcess(ind) {
      this.searchInputs.forEach((item, i) => {
        this.searchInputs[i].is_highest = false;
      });

      this.searchInputs[ind].is_highest = true;
    },

    removeSearchResult(i) {
      this.searchInputs.splice(i, 1);
    },

    qualification() {
      this.loading = true;
      axios
        .get("/get-qualification")
        .then((res) => {
          this.qualifications = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch qualification, try again later");
        })
        .finally(() => (this.loading = false));
    },

    setYears() {
      let currentYear = new Date().getFullYear();
      let startYear = 1980;
      while (startYear <= currentYear) {
        this.years.push(startYear++);
      }
    },

    get_teachers_subjects() {
      this.loading = true;
      axios
        .get("/get-teacher-subjects")
        .then((res) => {
          this.teachers_subject = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch teachers subjects, try again later");
        })
        .finally(() => (this.loading = false));
    },
  },
};
</script>
<style scoped>
.display {
  display: none;
}

@media only screen and (max-width: 850px) {
  .mobile_resp {
    padding-bottom: 35px;
    padding-left: 35px;
  }

  .display {
    display: block;
  }

  .mobile_padding {
    padding-bottom: 10px;
    padding-top: 20px;
  }

  .mobile_padding1 {
    padding-bottom: 40px;
    display: flex;
    justify-content: center;
  }

  .mobile_padding2 {
    display: flex;
    justify-content: center;
    padding-left: 15px;
  }

  .hide_heading {
    display: none;
  }
}
</style>