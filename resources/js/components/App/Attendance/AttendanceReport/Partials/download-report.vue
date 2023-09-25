<template>
  <div>
    <page-title
      class="mt-1"
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>

    <div class="card-hover-shadow-2x mb-3 card">
      
      <div class="card-body">

        
          <div
           
            class="scroll-area-lg"
            style="overflow-x: scroll !important; height: 400px"
          >
           <!-- v-else -->
            <VueElementLoading
              :active="schemeLoading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="mb-3 card card-body shadow-none table-wrapper table-responsive-lg"
            v-if="attendance_report.length != ''"
            >
              <table
                class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
                style="width: 2000px !important"
              >
                <thead>
                  <tr>
                    <!-- <th width="5%" rowspan="2">#</th> -->
                    <th width="1%" rowspan="2" class="fixed-column">Student</th>
                    <th width="1%" rowspan="2">Gender</th>
                    <th width="1%" colspan="5" class="text-center" v-for="(wk, index) in attendance_report.weeks" :key="index">
                      {{ wk.week_name }}
                    </th>
                    <th width="3%" rowspan="2">Total</th>
                    <th width="3%" rowspan="2">Percentage</th>
                  </tr>
                  <tr>
                    <th v-for="(wk, index) in days" :key="index + '_' + wk" class="text-center">{{ wk }}</th>
                  </tr>
                </thead>

                <tbody v-for="(wk, index) in extractedContentsPerStudent" :key="index">
                  <td width="3%" class="fixed-column">
                    {{ wk.student.fname +' '+ wk.student.mname +' '+ wk.student.lname }}
                  </td>
                  <td width="3%">
                      {{ wk.student.sex}}
                  </td>
                  <td width="5%" v-for="(wk, index) in extractedContentsPerStudent[index].contents" :key="index">
                   
                    <tr class="d-flex justify-content-center align-items-center">
                      <td class="no-padding-cell">
                        <p style="font-size: 15px" class="text-center"  v-if="wk.morning.is_present == true">
                          <i
                            class="
                              fa fa-check
                              text-success
                            "
                          ></i>
                        </p>
                        <p style="font-size: 15px" class="text-center" v-else-if="wk.morning.is_present == false">
                          <i
                            class="fa fa-times  font-weight-bold text-success"
                          ></i>
                        </p>

                        <p style="font-size: 15px" v-else>
                          <i
                            class="fa fa-minus text-success"
                          ></i>
                          
                        </p>
                      </td>
                      <td class="no-padding-cell">
                          <p style="font-size: 15px" class="text-center" v-if="wk.afternoon.is_present == true">
                            <i
                              class="
                              fa fa-check
                              text-dark
                            "
                            ></i>
                          </p>
                          <p style="font-size: 15px" class="text-center" v-else-if="wk.afternoon.is_present == false">
                            <i
                              class="fa fa-times text-dark"
                            ></i>
                          </p>

                          <p style="font-size: 15px" v-else>
                            <i
                              class="fa fa-minus text-dark"
                            ></i>
                            
                          </p>   
                      </td>
                      
                    </tr>
                  </td>
                  <td>
                    <tr>
                      <td v-if="wk.length !=''" class="font-weight-bold text-center " style="font-size: 15px">
                        {{ wk.totalContent }}
                      </td>
                      <td  v-else class="font-weight-bold text-center " style="font-size: 15px">
                        -
                      </td>
                    </tr>
                  </td>
                  <td>
                    <tr>
                      <td v-if="wk.length !=''" class="font-weight-bold text-center " style="font-size: 15px">
                        {{ wk.percentageAttendance }} %
                      </td>
                      <td  v-else class="font-weight-bold text-center " style="font-size: 15px">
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
</template>

<script>
// import Main from "@/Layout/Wrappers/baseLayout";
// import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import Spinner from "vue-spinkit";
import PageTitle from "@/AppLayouts/Components/PageTitle";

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
    // attendance_filter,
  },
  computed: {
    flattenedNumbers() {
      return this.attendance_report.students.flatMap((num) =>
        num.attendance.flatMap((d) => d)
      );
    },
  },
  components: {
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Spinner,
  },
  metaInfo() {
    return {
      title: "Attendance Report",
    };
  },
  //   layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Attendance Report",
      subheading: "Manage Attendance Report",
      icon: "vsm-icon pe-7s-menu",
      schemeLoading: false,
      school_programmes: {},
      getClassesLoading: false,
      getSubjectLoading: false,
      sesTermAll: "",
      class_descriptions: {},
      filters: {},
      school_id: "",
      attendance_report: [],
      days: [],
      contentValues: [],
      extractedContentsPerStudent: {},
      selectedTerm: "",
      selectedClass: "",
      selectedProg: "",
      DaysSchoolOpened: "",
      totalExpectedMarking: "",
      totalMarkedPercentage: "",
      totalMarkedAttendance: "",
    };
  },
  methods: {
    getAttendanceReport(filter) {
      this.loading = true;

      let uri = this.$route("app.attendance.attendance_report.overview");
      axios
        .post(uri, {
          filters: filter,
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
    // Get all Term
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_session_term"))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getSchoolProgrammes() {
      let url = this.route("api.getAllProgrammes");
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },

    getClasses() {
      this.filter.classDescId = "";
      this.getClassesLoading = true;

      axios
        .get("/api/classes/" + this.filter.progId)
        .then((res) => {
          this.class_descriptions = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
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

    reloadData() {
      this.getAllTerm();
      this.getSchoolProgrammes();
    },
  },

  selectedTerm: "checkDropdownsFilled",
  selectedProg: "checkDropdownsFilled",
  selectedClass: "checkDropdownsFilled",

  mounted: function () {
    const urlParams = new URLSearchParams(window.location.search);
    const filter = urlParams.get("filter");
    this.filters = JSON.parse(decodeURIComponent(filter));
    this.getAttendanceReport(this.filters);
  },
};
</script>

<style>
.no-padding-cell {
  padding: 0;
}
@media screen and (max-width: 768px) {
  .scheme-table {
    width: 1000px !important;
  }
}
.subtopic-list {
  list-style-type: none;
  margin: 0;
  padding: 0;
}
.grid-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
  grid-gap: 10px;
}
/* .table-wrapper table {
  table-layout: fixed;
} */
.fixed-column {
  position: sticky;
  left: 0;
  z-index: 1;
  background-color: #ffffff;
}

@media print {
  /* Set the page layout to landscape */
  @page {
    size: landscape;
    margin: 20mm;
  }

  /* Adjust the scale for printing */
  body {
    transform: scale(0.305);
    transform-origin: top left;
    width: 530%;
  }
}
</style>
