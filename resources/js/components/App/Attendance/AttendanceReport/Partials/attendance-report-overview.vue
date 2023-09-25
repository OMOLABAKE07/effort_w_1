<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 p-3 card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-header mb-3">
          <i class="header-icon lnr-chart-bars icon-gradient bg-plum-plate"></i>
          Take Attendance &nbsp;
          <b-badge href="#" variant="info" id="takeAttendance" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
          <div
            v-if="attendance_report.length != ''"
            class="btn-actions-pane-right text-capitalize mt-3 mb-3"
          >
            <button
              class="btn btn-lg btn-focus mr-2"
              @click="get_attendance_report_download"
            >
              <i class="fa fa-print mr-2"></i> Download Attendance Report
            </button>
          </div>
        </div>
        <b-popover
          :target="'takeAttendance'"
          :placement="'right'"
          title="Attendance Report Help"
          triggers="hover focus"
          :content="'Here, class teacher can generate attendance report for the term based on class assigned to him or her and can as well print it.'"
        ></b-popover>

        <br class="card-body" id="printReport" />
        <div class="row justify-content-center">
          <div class="col-md-12">
            <div class="mb-3 card">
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
                  <div class="col-md-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filter.progId"
                        @change="getClasses()"
                      >
                        <option value="">-- Select Programme --</option>
                        <option
                          v-for="program in programmes"
                          :key="program.id"
                          :value="program.id"
                        >
                          {{ program.prog_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Class</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filter.classDescId"
                        ref="sess"
                        @change="getData()"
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
                  <div
                    v-if="selectedTerm && selectedClass && selectedProg"
                    class="col-md-3 col-12 text-center"
                  >
                    <button
                      class="btn btn-success btn-lg btn-block"
                      @click="get_attendance_report"
                    >
                      Fetch Report
                    </button>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-3">
                    <div class="mb-3 widget-chart text-left card">
                      <div class="widget-content p-0 w-100">
                        <div class="widget-content-outer">
                          <div class="widget-content-left mb-4">
                            <div class="text-dark text-center fsize-1">
                              <b>Colors</b>
                            </div>
                          </div>
                          <div class="widget-content-left fsize-1">
                            <span style="font-size: 15px">
                              <i
                                class="fa fa-square font-weight-bold text-success"
                              ></i>
                              Morning
                            </span>
                            &nbsp;&nbsp;
                            <span style="font-size: 15px">
                              <i
                                class="fa fa-square font-weight-bold text-dark"
                              ></i>
                              Afternoon
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="mb-3 widget-chart text-left card">
                      <div class="widget-content p-0 w-100">
                        <div class="widget-content-outer">
                          <div class="widget-content-left mb-3">
                            <div class="text-dark text-center fsize-1">
                              <b>Marking Indicators</b>
                            </div>
                          </div>
                          <div class="widget-content-left fsize-1">
                            <span style="font-size: 15px">
                              <i
                                class="fa fa-check font-weight-bold text-success"
                              ></i>
                              Present
                            </span>
                            &nbsp;&nbsp;
                            <span style="font-size: 15px">
                              <i
                                class="fa fa-close font-weight-bold text-dark"
                              ></i>
                              Absent
                            </span>
                            &nbsp;&nbsp;
                            <div style="font-size: 15px">
                              <i
                                class="fa fa-minus font-weight-bold text-success"
                              ></i>
                              Yet to be marked
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-3 col-12">
                    <div class="card widget-chart text-left px-0">
                      <div class="card-body">
                        <div class="d-flex">
                          <span
                            >No. of time <br />
                            school opened</span
                          >
                          <span class="ml-auto text-right"
                            ><h1 class="text-success font-weight-bold">
                              {{
                                this.attendance_report.opened
                                  ? Number(this.attendance_report.opened)
                                  : "-"
                              }}
                            </h1></span
                          >
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="widget-chart text-left card">
                      <div class="widget-content p-0 w-100">
                        <div class="widget-content-outer">
                          <div class="widget-content-left">
                            <div class="text-dark text-center fsize-1">
                              <b>Marking Progress</b>
                            </div>
                          </div>
                          <span class="text-dark">
                            Total Expected Markings:
                            {{ totalExpectedMarking }}
                          </span>
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                              <div
                                class="widget-numbers mt-0 fsize-1 text-alternate"
                              >
                                {{ totalMarkedPercentage }}%
                              </div>
                            </div>
                            <div class="widget-content-right w-100">
                              <div class="progress-bar-xs progress">
                                <div
                                  class="progress-bar bg-alternate"
                                  role="progressbar"
                                  :aria-valuenow="totalMarkedPercentage + '%'"
                                  aria-valuemin="0"
                                  aria-valuemax="100"
                                  :style="{
                                    width: totalMarkedPercentage + '%',
                                  }"
                                ></div>
                              </div>
                            </div>
                          </div>
                          <div class="widget-content-left fsize-1">
                            <div class="text-dark">
                              Completed Markings:

                              {{ totalMarkedAttendance }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div
                  class="alert alert-warning text-center"
                  v-if="
                    !filter.sessTermId || !filter.progId || !filter.classDescId
                  "
                >
                  <i class="fas fa-info-circle"></i>
                  <b>Select all filters to fetch Attendance Report</b>
                </div>
                <div
                  class="scroll-area-lg"
                  style="overflow-x: scroll !important; height: 700px"
                >
                  <div
                    class="mb-3 card card-body shadow-none table-wrapper table-responsive-lg"
                    v-if="attendance_report.length != ''"
                  >
                    <div class="">
                      <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <table
                        class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
                        style="width: 2000px !important"
                      >
                        <thead>
                          <tr>
                            <!-- <th width="5%" rowspan="2">#</th> -->
                            <th width="1%" rowspan="2" class="fixed-column">
                              Student
                            </th>
                            <th width="1%" rowspan="2">Gender</th>
                            <th
                              width="1%"
                              colspan="5"
                              class="text-center"
                              v-for="(wk, index) in attendance_report.weeks"
                              :key="index"
                            >
                              {{ wk.week_name }}
                            </th>
                            <th width="3%" rowspan="2">Total</th>
                            <th width="3%" rowspan="2">Percentage</th>
                          </tr>
                          <tr>
                            <th
                              v-for="(wk, index) in days"
                              :key="index + '_' + wk"
                              class="text-center"
                            >
                              {{ wk }}
                            </th>
                          </tr>
                        </thead>

                        <tbody
                          v-for="(wk, index) in extractedContentsPerStudent"
                          :key="index"
                        >
                          <td width="3%" class="fixed-column">
                            {{
                              wk.student.lname +
                              " " +
                              wk.student.fname +
                              " " +
                              wk.student.mname
                            }}
                          </td>
                          <td width="3%">
                            {{ wk.student.sex }}
                          </td>
                          <td
                            width="5%"
                            v-for="(wk, index) in extractedContentsPerStudent[
                              index
                            ].contents"
                            :key="index"
                          >
                            <tr
                              class="d-flex justify-content-center align-items-center"
                            >
                              <td>
                                <p
                                  style="font-size: 15px"
                                  class="text-center"
                                  v-if="wk.morning.is_present == true"
                                >
                                  <i class="fa fa-check text-success"></i>
                                </p>
                                <p
                                  style="font-size: 15px"
                                  class="text-center"
                                  v-else-if="wk.morning.is_present == false"
                                >
                                  <i
                                    class="fa fa-times font-weight-bold text-success"
                                  ></i>
                                </p>

                                <p style="font-size: 15px" v-else>
                                  <i class="fa fa-minus text-success"></i>
                                </p>
                              </td>
                              <td>
                                <p
                                  style="font-size: 15px"
                                  class="text-center"
                                  v-if="wk.afternoon.is_present == true"
                                >
                                  <i class="fa fa-check text-dark"></i>
                                </p>
                                <p
                                  style="font-size: 15px"
                                  class="text-center"
                                  v-else-if="wk.afternoon.is_present == false"
                                >
                                  <i class="fa fa-times text-dark"></i>
                                </p>

                                <p style="font-size: 15px" v-else>
                                  <i class="fa fa-minus text-dark"></i>
                                </p>
                              </td>
                            </tr>
                          </td>
                          <td>
                            <tr>
                              <td
                                v-if="wk.length != ''"
                                class="font-weight-bold text-center"
                                style="font-size: 15px"
                              >
                                {{ wk.totalContent }}
                              </td>
                              <td
                                v-else
                                class="font-weight-bold text-center"
                                style="font-size: 15px"
                              >
                                -
                              </td>
                            </tr>
                          </td>
                          <td>
                            <tr>
                              <td
                                v-if="wk.length != ''"
                                class="font-weight-bold text-center"
                                style="font-size: 15px"
                              >
                                {{ wk.percentageAttendance }} %
                              </td>
                              <td
                                v-else
                                class="font-weight-bold text-center"
                                style="font-size: 15px"
                              >
                                -
                              </td>
                            </tr>
                          </td>

                          <!-- <div v-if="wk.length !=''">
                    <td   class="font-weight-bold text-center" style="font-size: 15px">
                      
                    </td>
                  </div>
                   
                  <div v-else>
                     <td  class="font-weight-bold text-center " style="font-size: 15px">
                      
                    </td>
                  </div> -->
                        </tbody>
                      </table>
                    </div>
                    <!-- <div class="alert alert-info text-center" v-else>
              No Record Found
            </div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>

          <br />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import vueEasyPrint from "vue-easy-print";
import PrintHeaderInfo from "@/components/App/Academic/PrintHeaderInfo";

library.add(faTh);

export default {
  props: {
    sesterm: {},
  },
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    vueEasyPrint,
    PrintHeaderInfo,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      filter: {
        classDescId: "",
        sesTermId: "",
        progId: "",
      },
      weeks: [],
      report: [],
      totalDays: "",
      sesTermAll: "",
      programmes: {},
      class_descriptions: {},
      selectedTerm: "",
      selectedClass: "",
      selectedProg: "",
      attendance_report: [],
      totalExpectedMarking: "",
      totalMarkedPercentage: "",
      totalMarkedAttendance: "",
    };
  },
  methods: {
    // getweeklyReport(filters = null, url = false) {
    //   this.loading = true;
    //   let uri = url ? url : this.$route("app.attendance.weekly-report");
    //   axios
    //     .post(uri, { filters: filters })
    //     .then((res) => {
    //       this.report = res.data.report;
    //       this.weeks = res.data.weeks;
    //       this.totalDays = res.data.total_days;
    //     })
    //     .catch((err) => {})
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },
    // requery() {
    //   this.getweeklyReport(this.filter);
    // },
    printPage() {
      // this.$htmlToPaper("printReport");
      this.$refs.easyPrint.print();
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

    getAllProgrammes() {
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

    getClasses() {
      this.filter.classDescId = "";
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

    getData() {
      this.selectedTerm = this.sesTermAll.filter(
        (e) => e.id == this.filter.sessTermId
      );
      this.selectedProg = this.programmes.filter(
        (e) => e.id == this.filter.progId
      );
      this.selectedClass = this.class_descriptions.filter(
        (e) => e.id == this.filter.classDescId
      );
    },

    checkDropdownsFilled() {
      if (
        this.selectedTerm !== "" &&
        this.selectedProg !== "" &&
        this.selectedClass !== ""
      ) {
        this.allDropdownsFilled = true;
      } else {
        this.allDropdownsFilled = false;
      }
    },

    get_attendance_report_download() {
      const objectAsString = JSON.stringify(this.filter);

      // console.log(objectAsString);
      // this.$inertia.visit(
      //   this.$route(
      //     "app.attendance.attendance_report.attendance_report_download"
      //   )
      // );

      // this.$inertia.visit(
      //   "/attendance_report_download/?filter=" +
      //     encodeURIComponent(objectAsString)
      // );

      this.$inertia.visit(
        this.$route(
          "app.attendance.attendance_report.attendance_report_download",
          {
            filter: encodeURIComponent(objectAsString),
          }
        )
      );
    },

    get_attendance_report() {
      this.getAttendanceReport(this.filter);
    },

    getAttendanceReport(filter = null, url = false) {
      this.loading = true;

      this.getData();
      let uri = this.$route("app.attendance.attendance_report.overview");
      axios
        .post(uri, {
          filters: this.filter,
          current_week: this.current_week,
          school_id: this.school_id,
        })
        .then((res) => {
          this.loading = false;
          this.attendance_report = res.data;

          this.fetchDays();
          this.getContents(this.attendance_report.students);
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    fetchDays() {
      // Assuming the response contains an array of weeks with days
      const weeks = this.attendance_report.weeks;

      // Extract the days from the first week
      const days = weeks.length > 0 ? weeks[0].days : [];

      // Shorten the days to their abbreviated form
      const abbreviatedDays = days.map((day) => {
        switch (day) {
          case "Sunday":
            return "Sun";
          case "Monday":
            return "M";
          case "Tuesday":
            return "T";
          case "Wednesday":
            return "W";
          case "Thursday":
            return "Th";
          case "Friday":
            return "F";

          default:
            return day;
        }
      });

      // Duplicate the abbreviated days for each week
      const replicatedDays = [];

      weeks.forEach(() => {
        replicatedDays.push(...abbreviatedDays);
      });

      // Update the days array with the replicated abbreviated days
      this.days = replicatedDays;
    },

    getContents() {
      // Assuming you already have the data object from the API response.
      // For example, you can set the data object in the created() hook.
      const studentsData = this.attendance_report.students;
      const totalDays = this.attendance_report.weeks.reduce(
        (total, week) => total + week.days.length,
        0
      );

      this.DaysSchoolOpened = totalDays;

      // Multiply totalDays by the number of students
      const totalDaysTimesStudents = totalDays * studentsData.length;
      this.totalExpectedMarking = totalDaysTimesStudents * 2;

      // Initialize an array to store the extracted contents for all students
      this.extractedContentsPerStudent = [];

      // Variable to store the total marked attendance for all students
      let totalMarkedAttendanceAllStudents = 0;

      // Loop through each student's data
      studentsData.forEach((student) => {
        // Check if the student has attendance data
        if (student.attendance && Array.isArray(student.attendance)) {
          // Extract the contents array for the current student
          const studentContents = student.attendance.flatMap(
            (item) => item.content || [] // Provide an empty array as default if 'content' is undefined
          );

          // Calculate the total of attendance content and the number of days with attendance for the current student
          let totalContent = 0;
          let daysWithAttendance = 0;
          studentContents.forEach((content) => {
            const morningPresent = content.morning.is_present;
            const afternoonPresent = content.afternoon.is_present;

            // Update the calculation for totalContent
            if (morningPresent && afternoonPresent) {
              totalContent += 2; // Both morning and afternoon are marked, so add 2 for the day
              daysWithAttendance += 1;
            } else if (morningPresent || afternoonPresent) {
              totalContent += 1; // Either morning or afternoon is marked, so add 1 for the day
              daysWithAttendance += 1;
            }
          });

          // Calculate the overall percentage of marked days and round it off to the nearest whole number

          // Calculate the percentage of attendance for the current student
          const percentageAttendance = (daysWithAttendance / totalDays) * 100;

          // Round up the percentageAttendance to 2 decimal places
          const roundedPercentageAttendance = parseFloat(
            percentageAttendance.toFixed(1)
          );

          // Push an object representing the student and their extracted contents to the array
          this.extractedContentsPerStudent.push({
            student: student,
            contents: studentContents,
            totalContent: totalContent,
            percentageAttendance: roundedPercentageAttendance,
          });

          // Add the totalContent of the current student to the total marked attendance for all students
          totalMarkedAttendanceAllStudents += totalContent;
        }
      });

      const overallPercentage = Math.round(
        (totalMarkedAttendanceAllStudents / (totalDaysTimesStudents * 2)) * 100
      );

      this.totalMarkedPercentage = overallPercentage;

      this.totalMarkedAttendance = totalMarkedAttendanceAllStudents;
    },
  },

  selectedTerm: "checkDropdownsFilled",
  selectedProg: "checkDropdownsFilled",
  selectedClass: "checkDropdownsFilled",

  filters: {
    total(value) {
      let tot = 0;
      value.forEach((e) => {
        tot = Number(tot + e.present);
      });
      return tot;
    },
  },
  beforeCreate() {
    axios
      .get(this.$route("app.attendance.take-attendance.get-classes"))
      .then((res) => {
        this.filter.classDescId = res.data[0].class_description_id;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active week", "error");
      })
      .finally(() => {
        // this.simpleLoading = false;
      });

    axios
      .get(this.$route("sessionterm.active"))
      .then((res) => {
        // this.st_active = res.data.data.id;
        this.filter.sessTermId = res.data.data.id;
        //this.session_term = res.data.session + ' - ' + res.data.term;
      })
      .catch((err) => {
        swal("Error", "Unable to fetch active session-term", "error");
      })
      .finally(() => {
        // this.loading = false;
      });
  },
  mounted() {
    this.getAllTerm();
    this.getAllProgrammes();
    this.getClasses();
    this.checkDropdownsFilled();
  },
  created() {},
};
</script>
<style scoped>
.attnd-header {
  display: none;
}

@media print {
  .attnd-header {
    display: block;
  }
}
</style>
