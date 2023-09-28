<template>
  <div class="main-card card">
    <VueElementLoading spinner="line-scale" color="var(--primary)" />
    <div class="row">
      <div class="col-md-12">
        <!-- <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> -->
        <table class="table table-sm table-striped table-bordered table-hover">
          <thead>
            <tr>
              <th width="5%" rowspan="2">#</th>
              <th width="20%" rowspan="2">Student Info</th>
              <th width="15%" v-for="ca in caType" :key="ca.display_name" :colspan="getColspan(ca)">
                {{ ca.display_name }}
                <!-- {{ ca.entities.entity1.display_name }} -->
              </th>
              <th width="15%" rowspan="2">Exam Score</th>
              <th width="10%" rowspan="2">Total</th>
              <th width="10%" rowspan="2">Action</th>
            </tr>
            <tr>
              <template v-for="ca in caType">
                <th v-for="entity in ca.entities" :key="entity.display_name">
                  {{ entity.display_name }}
                </th>
              </template>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(all, index) in students" :key="all.id">
              <td>{{ index + 1 }}</td>
              <td>
                {{ all.fullname }}
              </td>
              <template v-for="(ca, caIndex) in caType">
                <td v-for="(entity, ind) in ca.entities" :key="entity.display_name + ind">
                  <div class="input-group">
                    <input type="text" class="form-control" :key="index" :id="'index' + index" v-model="all['ca_details'][caIndex]['entities'][ind]['score']
                      " @input="validateScore(index, caIndex, ind, $event.target.value)" />
                  </div>
                  <p v-if="caScoreErrors[index][caIndex]" style="color: red">
                    Invalid score
                  </p>
                </td>
              </template>
              <td>
                <div class="input-group">
                  <input type="text" class="form-control" :key="index" :id="'index' + index"  v-model="all['examScores']"
                    @input="validateExamScore(index, $event.target.value)" />
                </div>
                <p v-if="examScoreErrors[index]" style="color: red">
                  Invalid score
                </p>
              </td>
              <td>Total score</td>

              <td>
                <div>
                  <button class="btn btn-md btn-success" type="button" tabindex="0" @click="saveResults(index)">
                    <span v-if="all.loading">
                      <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span v-else>Save</span>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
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
    filter: Object,
    allocation: Object,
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
      title: "EDUTAMS - Input Score",
    };
  },
  data() {
    return {
      // filter: {
      //   progId: "",
      //   sessTermId: "",
      // },
      caScore: "",
      students: {},

      caType: [],
      caScores: [],
      caScoreErrors: [],
      examScores: [],
      examScoreErrors: [],
      settings: {},
      // exam_max_score:this.$page.data.settings.exam_max_score,
      loading: false,
    };
  },

  methods: {
    getColspan(ca) {
      // console.log(typeof(ca));
      return Object.keys(ca.entities).length;
    },

    // saveResults(index) {

    //   const student = this.students[index];
    //   // console.log("CA Scores:", this.caScores[index]);
    //   // console.log("Exam Score:", this.examScores[index]);

    //   // Check if at least one CA score or the exam score is filled for the student
    //   const atLeastOneCAFilled = this.caScores[index].some(score => score !== "");
    //   const isExamScoreFilled = this.examScores[index] !== "";

    //   if (!atLeastOneCAFilled && !isExamScoreFilled) {
    //     // Display an error message or handle the case where no score is filled
    //     console.error("At least one CA score or the exam score must be filled.");
    //     return;
    //   }

    //   student.loading = true;
    //   const resultsData = {
    //     students: this.students,
    //     // score: this.score,
    //     examScores: this.examScores,
    //   };

    //   this.loading = true;
    //   console.log(resultsData);
    //   axios
    //     .post(
    //       this.$route("result.admin.manual.upload"),
    //       {
    //         progId: this.filter.progId,
    //         sessTerm: this.filter.sessTermId,
    //       },
    //       resultsData
    //     )
    //     .then((res) => {
    //       console.log(
    //         `Results for student ${student.id}: Results saved successfully:`,
    //         res
    //       );
    //     })
    //     .catch((err) => {
    //       // Handle error
    //     })
    //     .finally(() => {
    //       student.loading = false;
    //     });
    // },

    saveResults(index) {
      const student = this.students[index];
      const hasFilledCAScores = this.caScores[index].some(score => score !== "");
      const hasFilledExamScore = this.examScores[index] !== "";

      if (!hasFilledCAScores && !hasFilledExamScore) {

        toastr.error("Please enter at least one CA score  the Exam score.");
        // this.$swal({
        //     icon: "warning",
        //     title: "Delete Message",
        //     text: "Are you sure you want to perform this operation?",
        //     type: "warning",
        //     // showCancelButton: true,
        //     // confirmButtonText: "Yes Continue!",
        //     // cancelButtonText: "Okay",
        //     // cancelButtonColor: "#d92550",
        //     showCloseButton: true,
        //     showLoaderOnConfirm: true,
        //   })
        return;
      }


      student.loading = true;
      const resultsData = {
        students: this.students,
        examScores: this.examScores,
      };

      this.loading = true;

      axios
        .post(
          this.$route("result.admin.manual.upload"),
          {
            progId: this.filter.progId,
            sessTerm: this.filter.sessTermId,
          },
          resultsData
        )
        .then((res) => {
          console.log(
            `Results for student ${student.id}: Results saved successfully:`,
            res
          );
          // Clear loading and potentially show a success message.
          student.loading = false;
        })
        .catch((err) => {
          // Handle error
          // Clear loading and potentially show an error message.
          student.loading = false;
        })
        .finally(() => {
          // Clear the loading flag for the student.
          student.loading = false;
        });
    },

    // ...
    getCaConfig() {
      axios
        .post(this.$route("result.admin.upload.marks_configuration"), {
          progId: this.filter.progId,
          sessTerm: this.filter.sessTermId,
        })
        .then((res) => {
          this.settings = res.data[0];
          this.caType = JSON.parse(res.data[0].ca_content);

          this.students = this.allocation.students.map((student) => ({
            ...student,
            ca_details: JSON.parse(JSON.stringify(this.caType)),
            loading: false,
          }));

          // Initialize arrays for each student's scores and errors
          this.caScores = new Array(this.allocation.students.length)
            .fill([])
            .map(() => new Array(this.caType.length).fill(""));
          this.caScoreErrors = new Array(this.allocation.students.length)
            .fill([])
            .map(() => new Array(this.caType.length).fill(false));
          this.examScores = new Array(this.allocation.students.length).fill("");
          this.examScoreErrors = new Array(
            this.allocation.students.length
          ).fill(false);

          this.$emit("input-scores", response.data);
        })
        .catch((err) => {
          // Handle error
        });
    },
    validateScore(studentIndex, caIndex, ind, value) {
      value = value.replace(/[^0-9.]/g, "");

      this.students[studentIndex]['ca_details'][caIndex]['entities'][ind]['score'] = value;

      const maxScore = parseFloat(this.caType[caIndex].entities[ind].max_score);

      // Update the caScores array with the entered value
      this.caScores[studentIndex][caIndex] = value;

      if (value === "") {
        this.caScoreErrors[studentIndex][caIndex] = false;
        return;
      }

      const parsedValue = parseFloat(value);

      if (isNaN(parsedValue) || parsedValue < 0 || parsedValue > maxScore) {
        this.caScoreErrors[studentIndex][caIndex] = true;
        this.students[studentIndex]['ca_details'][caIndex]['entities'][ind]['score'] = "";
      } else {
        this.caScoreErrors[studentIndex][caIndex] = false;
      }
    },


    validateExamScore(studentIndex, value) {
      value = value.replace(/[^0-9.]/g, "");

      this.students[studentIndex]['examScores'] = value;

      const examMaxScore = parseFloat(this.settings.exam_max_score);

      // Update the examScores array with the entered value
      this.examScores[studentIndex] = value;

      if (value === "") {
        this.examScoreErrors[studentIndex] = false;
        return;
      }

      const parsedValue = parseFloat(value);

      if (isNaN(parsedValue) || parsedValue < 0 || parsedValue > examMaxScore) {
        this.examScoreErrors[studentIndex] = true;
        this.students[studentIndex]['examScores'] = "";
      } else {
        this.examScoreErrors[studentIndex] = false;
      }
    },



    closeMe() {
      this.my_modal.hide("input-score");
    },
  },

  watch: {
    "filter.progId": function () {
      this.getCaConfig();
    },
  },
  mounted: function () {
    this.getCaConfig();
    this.students = this.allocation.students;
    // console.log(this.exam_max_score)
  },
  computed: {

  },
};
</script>
<style scoped></style>

