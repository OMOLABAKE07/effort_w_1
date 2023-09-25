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
              <th
                width="15%"
                v-for="ca in caType"
                :key="ca.display_name"
                :colspan="getColspan(ca)"
              >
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
                <td
                  v-for="(entity, ind) in ca.entities"
                  :key="entity.display_name + ind"
                >
                  <!-- {{ allocation['students'][index]['ca_details'][caIndex]['entities'][ind] }} -->
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control"
                      :key="index"
                      :id="'index' + index"
                      v-model="
                        all['ca_details'][caIndex]['entities'][ind]['score']
                      "
                      @input="validateScore(index, caIndex)"
                    />
                  </div>
                  <!-- v-model="all['ca_details'][caIndex]['entities'][ind]['score']" -->
                  <!-- v-model="caScores[index][caIndex]" -->
                  <p v-if="caScoreErrors[index][caIndex]" style="color: red">
                    Invalid score
                  </p>
                </td>
              </template>
              <td>
                <div class="input-group">
                  <input
                    type="text"
                    class="form-control"
                    v-model="all['examScores']"
                    @input="validateExamScore(index)"
                  />
                </div>
                <p v-if="examScoreErrors[index]" style="color: red">
                  Invalid score
                </p>
              </td>
              <td>Total score</td>

              <td>
                <div>
                  <button
                    class="btn btn-md btn-success"
                    type="button"
                    tabindex="0"
                    @click="saveResults(index)"
                  >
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

      caType: {},
      caScores: [],
      caScoreErrors: [],
      examScores: [],
      examScoreErrors: [],
      settings: {},
      loading: false,
    };
  },
  //   filters: {
  //     ca1Count(caCount, index) {
  //       var scoreCount = 0;
  //       if (caCount.length > 0) {
  //         caCount.forEach((ca) => {
  //           var ca = JSON.parse(ca.ca);
  //           if (ca[index].entities.entity1.score != undefined) {
  //             scoreCount++;
  //           }
  //         });
  //         return scoreCount;
  //       } else {
  //         return 0;
  //       }
  //     },
  //   },
  methods: {
    getColspan(ca) {
      // console.log(typeof(ca));
      return Object.keys(ca.entities).length;
    },

    saveResults(index) {
      const student = this.students[index];
      student.loading = true;
      const resultsData = {
        students: this.students,
        score: this.score,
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
        })
        .catch((err) => {
          // Handle error
        })
        .finally(() => {
          //   this.loading = false;
          student.loading = false;
        });
    },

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

    validateScore(studentIndex, caIndex) {
      this.caScores[studentIndex][caIndex] = this.caScores[studentIndex][caIndex].replace(/[^0-9.]/g, "");
      const parsedValue = parseFloat(this.caScores[studentIndex][caIndex]);

      if (isNaN(parsedValue) || parsedValue < 0 || parsedValue > 10) {
        this.caScoreErrors[studentIndex][caIndex] = true;
        this.caScores[studentIndex][caIndex] = "";
      } else {
        this.caScoreErrors[studentIndex][caIndex] = false;
      }
    },

    validateExamScore(studentIndex) {
      this.examScores[studentIndex] = this.examScores[studentIndex].replace(
        /[^0-9.]/g,
        ""
      );
      const parsedValue = parseFloat(this.examScores[studentIndex]);

      if (isNaN(parsedValue) || parsedValue < 0 || parsedValue > 70) {
        this.examScoreErrors[studentIndex] = true;
        this.examScores[studentIndex] = "";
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
  },
  computed: {},
};
</script>
  <style scoped>
</style>