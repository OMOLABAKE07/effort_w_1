<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
        <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
        <li class="breadcrumb-item"><inertia-link :href="$route('result.admin.setup')">Result Setup</inertia-link></li>
        <li class="breadcrumb-item active" aria-current="page">Marks Configuration</li>
      </ol>
    </nav>

    <div class="">
      <!-- main-card card -->
      <!-- <VueElementLoading
      :active="setGradeLoading"
      spinner="line-scale"
      color="var(--primary)"
    /> -->
      <div class="card-header">
        <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i>Marks Configuration For
        {{ configurations.division.div_name }} Division
        <div class="btn-actions-pane-right text-capitalize">
          <button class="btn btn-focus" @click="resetConfig()">Reset</button>
          <inertia-link :href="'/result/admin/setup'" class="btn btn-alternate">
            Return To Settings
          </inertia-link>
        </div>
      </div>
      <div class="">
        <!-- card-body -->
        <form @submit.prevent="setConfiguration">

          <div class="card p-4">
            <div class="mb-3">
              <p style="margin-bottom:0.2rem !important;" class="font-weight-bold">
                EXAM/C.A RATIO <small><i>(Enter the maximum obtainable score for C.A and Exam)</i></small>
              </p>
            </div>
            <div class="row">
              <div class="col-sm-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Exam (Max. Obtainable Score)</span>
                  </div>
                  <input type="number" class="form-control" placeholder="70" v-model="form.exam"
                    v-on:keyup="checkTotalScore()" required>
                </div>
                <!-- <p style="color:red">{{validationError('max')}}</p> -->
              </div>

              <div class="col-sm-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">C.A (Max. Obtainable Score)</span>
                  </div>
                  <input type="number" class="form-control" placeholder="30" v-model="form.ca"
                    v-on:keyup="checkTotalScore()" required>
                </div>
                <p style="color:red">{{ totalErr }}</p>
              </div>

              <div class="col-sm-6 mb-3">
                <div class="alert alert-info">
                  <p>You need to Specify the maximum obtainable Point if you want to implement <b>CPGA</b> system.</p>
                </div>
              </div>

              <div class="col-sm-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Maximum Obtainable Point</span>
                  </div>
                  <input type="number" class="form-control" v-model="form.max_point" required>
                </div>
              </div>

              <div class="col-sm-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Student Position By</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.studentPosition">
                    <option value="arm">Class Arm</option>
                    <option value="class">Class</option>
                  </select>
                </div>
              </div>

              <div class="col-sm-6 mb-3">
                <div class="alert alert-info">
                  <p>Specify the percentage of each term you want to use for the computation of third term result
                    <b>(starting from 1st term to 2nd term and finally 3rd term)</b>
                  </p>
                </div>
              </div>

              <div class="col-sm-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Term Percentage</span>
                  </div>
                  <input type="number" class="form-control" v-model="form.term_percentage.first_term" required
                    @keyup="checkTermPercentage">
                  <input type="number" class="form-control" v-model="form.term_percentage.second_term" required
                    @keyup="checkTermPercentage">
                  <input type="number" class="form-control" v-model="form.term_percentage.third_term" required
                    @keyup="checkTermPercentage">
                </div>
                <p v-if="term_error" style="color:red">{{ term_error }}</p>
              </div>

              <div class="col-sm-6 mb-3">
                <div class="alert alert-info">
                  <p> Specify if you want to use <b> decimal or whole numbers</b> in result computation </p>
                </div>
              </div>

              <div class="col-sm-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Use Decimals</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.use_decimal">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                  </select>
                </div>
                <!-- <p v-if="term_error" style="color:red">{{term_error}}</p> -->
              </div>

              <div class="col-sm-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Result Upload</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.result_upload_choice">
                    <option value="per_subject">Per Subject</option>
                    <option value="combined_subject">Combined Subject</option>
                  </select>
                </div>
                <!-- <p v-if="term_error" style="color:red">{{term_error}}</p> -->
              </div>

              <div class="col-sm-6 mb-3">
                <div class="alert alert-info">
                  <p>To add more C.As, click on the appended <b>Add More</b> button beside the input field.</p>
                </div>
              </div>

              <div class="col-sm-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Number of C.As</span>
                  </div>
                  <input type="text" class="form-control" v-model="form.numofCA" disabled required>
                  <div class="input-group-append">
                    <button class="btn btn-primary" type="button" @click="addCA()">Add More</button>
                  </div>
                </div>
              </div>

            </div>
          </div><br><br>

          <div class="row">

            <div class="col-sm-12 mb-3" v-if="form.numofCA != ''">
              <div v-for="(c, index) in tests" :key="index" class="card p-4 mb-3">
                <h5>C.A {{ index + 1 }}</h5>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Display Name</span>
                      </div>
                      <input type="text" placeholder="Enter Display Name" class="form-control" v-model="c[1].display_name"
                        required>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Max. Score</span>
                      </div>
                      <input type="number" placeholder="Enter Maximum Obtainable Score" class="form-control"
                        v-model="c[1].max_score" v-on:keyup="checkCATotal(); checkEntityTotal(entities[index], index)"
                        required>
                    </div>
                    <p style="color:red">{{ caErr }}</p>
                  </div>

                  <div class="input-group col-md-6 mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Breakdown</span>
                    </div>
                    <input type="text" class="form-control" v-model="entities[index].length" disabled>
                    <div class="input-group-append">
                      <button class="btn btn-primary" type="button" @click="addEntity(index)">Add More</button>
                    </div>
                  </div>
                  <div class="col-md-10">
                    <div v-for="e in entities[index]" :key="e.key" class="mb-3">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Display Name</span>
                            </div>
                            <input type="text" placeholder="Enter Display Name" class="form-control"
                              v-model="e[1].display_name" required>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Max. Score</span>
                            </div>
                            <input type="number" placeholder="Enter Max. Score " class="form-control"
                              v-model="e[1].max_score" v-on:keyup="checkEntityTotal(entities[index], index)" required>
                          </div>
                          <p style="color:red">{{ entityErr }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="d-block text-center card-footer">
                <button type="submit" class="btn btn-info btn-lg" style="width:200px; height:50px">SUBMIT
                  CONFIGURATION</button>
              </div>
            </div>
          </div>

        </form>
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
    configurations: {}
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
      title: "EDUTAMS - Mark Configuration",
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      term_error: "",
      setGrade: false,
      form: new Form({
        id: this.configurations.id,
        exam: this.configurations.exam_max_score,
        ca: this.configurations.ca_max_score,
        numofCA: this.configurations.no_of_ca,
        tests: [],
        entities: [],
        max_point: 5,
        studentPosition: this.configurations.student_position_method,
        use_decimal: this.configurations.use_decimal,
        result_upload_choice: this.configurations.result_upload_choice,
        term_percentage: {
          first_term: JSON.parse(this.configurations.term_percentage) == null ? 0 : JSON.parse(this.configurations.term_percentage).first_term,
          second_term: JSON.parse(this.configurations.term_percentage) == null ? 0 : JSON.parse(this.configurations.term_percentage).second_term,
          third_term: JSON.parse(this.configurations.term_percentage) == null ? 0 : JSON.parse(this.configurations.term_percentage).third_term,
        },
      }),
      entities: [],
      tests: Object.entries(JSON.parse(this.configurations.ca_content)),
      heading: "Result Setup - Marks Configuration",
      subheading: "Configure C.A and marks",
      icon: "vsm-icon pe-7s-check",
      totalErr: '',
      caErr: '',
      entityErr: ''
    };
  },
  methods: {

    addCA() {
      this.form.numofCA = Number(this.form.numofCA) + 1;
      let arr = [
        "ca" + this.form.numofCA, {
          display_name: "", max_score: '',
          entities: { entity1: { display_name: '', max_score: '' } },
        }
      ];
      this.tests.push(arr);

      //Add the entities for the test to array

      let ent_arr = [
        [
          "entity1", { display_name: '', max_score: '' }
        ]
      ];
      this.entities.push(ent_arr);

    },

    addEntity(en) {

      let sum = (this.entities[en].length) + 1;
      let arr = [
        "entity" + sum, { display_name: '', max_score: '' }
      ];
      this.entities[en].push(arr);
    },
    //check if term percentage is greater than 100
    checkTermPercentage() {
      let total = parseInt(this.form.term_percentage.first_term) + parseInt(this.form.term_percentage.second_term) + parseInt(this.form.term_percentage.third_term);
      if (total > 100) {
        this.term_error = "Term Percentage total should not be greater than 100%";
      } else {
        this.term_error = "";
      }
    },

    //method to check exam + ca total
    checkTotalScore() {

      let calc = Number(this.form.exam) + Number(this.form.ca);
      if (calc < 100) {
        this.totalErr = "The overall score can not be less than 100";
      }
      else if (calc == 100) {
        this.totalErr = "";
      }
      else if (calc > 100) {
        this.totalErr = "The overall score can not be greater than 100";
      }

    },

    // method to check that each ca merges to the total C.A
    checkCATotal() {
      let tot = 0;
      this.tests.forEach(e => {
        tot = tot + Number(e[1].max_score);
      });

      if (tot < Number(this.form.ca)) {
        this.caErr = "The sum of the all C.As can not be less than the overall C.A score";
      }
      else if (tot == Number(this.form.ca)) {
        this.caErr = "";
      }

      else if (tot > Number(this.form.ca)) {
        this.caErr = "The sum of the all C.As can not be greater than the overall C.A score";
      }
    },

    //method to check that each entity is same with the total CA
    checkEntityTotal(en, i) {

      let tot = 0;
      en.forEach(e => {
        tot = tot + Number(e[1].max_score);
      });

      if (tot < Number(this.tests[i][1].max_score)) {
        this.entityErr = "The sum of the all breakdown can not be less than the total C.A score";
      }
      else if (tot == Number(this.tests[i][1].max_score)) {
        this.entityErr = "";
      }

      else if (tot > Number(this.tests[i][1].max_score)) {
        this.entityErr = "The sum of the all breakdown can not be greater than the total C.A score";
      }

    },

    //this method pushes the entities of each test into an external array entity
    pushEntity() {
      this.tests.forEach(e => {
        this.entities.push(Object.entries(e[1].entities))
      });
    },

    setConfiguration() {

      this.form.tests = this.tests;
      this.form.entities = this.entities;

      this.form
        .post("/result/admin/setup/set_marks_configuration")
        .then(({ data }) => {
          toastr["success"](
            this.getMessage("marksConfigurationSuccess"),
            "Success"
          );
          this.$inertia.visit('/result/admin/setup/', { method: 'get' })
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {

        });
    },

    resetConfig() {
      this.$swal({
        icon: "warning",
        title: "Reset Marks Configuration",
        text: "The action you are about to perform will purge all result record for this term and reset the marks configuration to default, are you sure you want to proceed?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios({
            method: 'get',
            url: this.$route("result.admin.setup.reset_config"),
            params: {
              div_id: this.configurations.division.id
            }
          })
            .then((res) => {
              if (res.data.status === 'success') {
                toastr["success"](this.getMessage("SuccessMessage"), "Success");
                this.$inertia.visit('/result/admin/setup/', { method: 'get' });
              } else {
                // Handle other success scenarios if needed
              }
            })
            .catch((error) => {
              // Handle error response from the server
              if (error.response && error.response.data) {
                this.$swal("Error", error.response.data.message, "error");
              } else {
                this.$swal("Error", "Unable to fetch configuration data", "error");
              }
            })
            .finally(() => {
              // this.configurationLoading  = false;
            });
        } else {
          this.$swal("Canceled", "Operation Canceled", "info");
        }
      });
    }

  },
  created() {
    this.pushEntity();
  },
};
</script>
<style scoped>
.right {
  margin-left: 365px !important;
}
</style>