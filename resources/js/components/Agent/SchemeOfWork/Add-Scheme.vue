<template>
  <div class="main-card card">
    <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
    <form>
      <!-- @submit.prevent="addScheme()" -->
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
            <div class="input-group p-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Week</span>
              </div>
              <select class="form-control custom-select" style="width: 80%">
                <!-- v-model="schemes.scheme_weeks" -->
                <option value="">-- Select Week --</option>
                <option>
                  <!-- v-for="scheme_week in schemeWeeks" :key="scheme_week.id" :value="scheme_week.id" -->
                  <!-- {{ scheme_week.week_name }} -->
                </option>
              </select>
            </div>
          </div>
          <!-- <div class="col-sm-12 mb-3">
            <div class="input-group p-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Period</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="schemes.period"
              />
            </div>
          </div> -->

          <div class="col-md-12">
            <div class="col-md-12 text-right pr-4 mb-3">
              <button class="btn btn-alternate" type="button">
                <!-- @click="addTopicData()" -->
                Add Topic
              </button>
            </div>

            <div>
              <!-- v-for="(topic, i) in topics" :key="i" -->
              <div>
                <!-- :class="`alert ${alertBg[i]} mb-5`" -->
                <div class="col-md-12 text-right pr-4 mb-3">
                  <button class="btn btn-alternate btn-sm" type="button">
                    <!-- @click="removeTopicData()" -->
                    x
                  </button>
                </div>

                <div class="col-sm-12 mb-3 mt-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Topic</span>
                    </div>
                    <input type="text" class="form-control" />
                    <!-- v-model="schemes[`topic-${i}`]" -->
                  </div>
                </div>

                <div class="col-md-12 text-right pr-4 mb-2">
                  <div>
                    <button class="btn btn-alternate" type="button">
                      <!-- @click="addSub(i)" -->
                      Add Subtopic
                    </button>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 mt-2 mb-3">
                    <!-- v-for="(subtopic, j) in topic.subtopics" :key="j" -->
                    <div class="col-md-12 text-right pr-4 mb-2 mt-4">
                      <div>
                        <button class="btn btn-alternate btn-sm" type="button">
                          <!-- @click="removeSub(i)" -->
                          x
                        </button>
                      </div>
                    </div>
                    <div class="row p-3">
                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Subtopic</span>
                          </div>
                          <!-- v-model="schemes[`subtopic[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>

                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Starter</span>
                          </div>
                          <!-- v-model="schemes[`starter[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>

                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Learning Objectives</span>
                          </div>
                          <!-- v-model="schemes[`learning_objectives[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>
                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Teacher's Activivty</span>
                          </div>
                          <!-- v-model="schemes[`teachers_activity[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>

                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Learner's Activivty</span>
                          </div>
                          <!-- v-model="schemes[`learners_activity[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>
                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Practical Approach</span>
                          </div>
                          <!-- v-model="schemes[`practical_approach[${j}-${i}]`]" -->
                          <input type="text" class="form-control" />
                        </div>
                      </div>

                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Evaluation/Assessment</span>
                          </div>
                          <!-- v-model="schemes[`evaluation_assessment[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>
                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Instructional <br />Resources <br />And <br />
                              References</span>
                          </div>
                          <!-- v-model="schemes[`instructional_resources[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>

                      <div class="col-sm-4 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Teaching Note</span>
                          </div>
                          <!-- v-model="schemes[`teaching_note[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                      </div>
                      <div class="col-md-12 col-12">
                        <div class="alert alert-info text-center">
                          <b>Endeavor to input the Youtube's video link (e.g
                            "https://www.youtube.com/watch?v=BPPuqDjtN9Y")</b>
                        </div>
                      </div>
                      <div class="col-sm-12 mb-3">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Resource Link</span>
                          </div>
                          <!-- @change="validateYoutubeLinks(j, i)" -->
                          <!-- v-model="schemes[`resource_link[${j}-${i}]`]" -->
                          <textarea class="form-control">
                          </textarea>
                        </div>
                        <p class="text-danger">
                          <!-- v-if="message" -->
                          <!-- {{ message }} -->
                        </p>
                      </div>
                      <!-- <div
                        class="alert alert-info text-center"
                        style="width: 100%"
                      ></div> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          <!-- :disabled="message != ''" -->
          Save
        </button>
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
    scheme: Object,
    filter: Object,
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
      title: "Edit Content",
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      schemeLoading: false,
      loading: false,
      schemes: {},
      message: "",
      schemeWeeks: {},
      topics: [
        {
          subtopics: [{}],
        },
      ],
      alertBg: [
        "alert-success",
        "alert-warning",
        "alert-danger",
        "alert-info",
        "alert-primary",
        "alert-secondary",
        "alert-success",
        "alert-warning",
        "alert-danger",
        "alert-info",
        "alert-primary",
        "alert-secondary",
      ],
    };
  },

  methods: {
    addScheme(filters = null, url = false) {
      //   console.log(this.schemes);

      let topicArr = [];
      for (let i = 0; i < this.topics.length; i++) {
        for (let j = 0; j < this.topics[i].subtopics.length; j++) {
          topicArr.push({
            week: this.schemes.scheme_weeks,
            period: this.schemes.period,
            topic: this.schemes[`topic-${i}`],
            subdata: [
              {
                subtopic: this.schemes[`subtopic[${j}-${i}]`],
                starter: this.schemes[`starter[${j}-${i}]`],
                learning_objectives:
                  this.schemes[`learning_objectives[${j}-${i}]`],
                teachers_activity: this.schemes[`teachers_activity[${j}-${i}]`],
                learners_activity: this.schemes[`learners_activity[${j}-${i}]`],
                practical_approach:
                  this.schemes[`practical_approach[${j}-${i}]`],
                evaluation_assessment:
                  this.schemes[`evaluation_assessment[${j}-${i}]`],
                instructional_resources:
                  this.schemes[`instructional_resources[${j}-${i}]`],
                teaching_note: this.schemes[`teaching_note[${j}-${i}]`],
                resource_link: this.schemes[`resource_link[${j}-${i}]`],
              },
            ],
          });
        }
      }
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route("digital_class.scheme_of_work.add_scheme");
      axios
        .post(uri, { filters: this.filter, data: topicArr })
        .then((res) => {
          toastr["success"]("Scheme of work added successfully", "Success");
          this.$emit("scheme-added");

          this.closeMe();
        })
        .catch((err) => {
          swal("Error", "An error occured. Please, try again", "error");
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    closeMe() {
      this.$bvModal.hide("add-multiple-scheme");
    },
    validateYoutubeLinks(j, i) {
      this.message = "";
      var youtubeUrlPattern =
        /^https?:\/\/(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/;
      var textareaInput = this.schemes[`resource_link[${j}-${i}]`];

      // Check if the input value matches the YouTube URL pattern
      if (youtubeUrlPattern.test(textareaInput)) {
        // Input is a valid YouTube link
        return true;
      } else {
        // Input is not a valid YouTube link
        this.message = "Please enter a valid YouTube link";
        return false;
      }
    },

    getWeeks() {
      this.loading = true;
      axios
        .get(this.route("digital_class.scheme_of_work.get_weeks"))
        .then((res) => {
          this.schemeWeeks = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    addTopicData() {
      this.topics.push({
        subtopics: [{}],
      });
    },

    removeTopicData() {
      this.topics.pop({
        subtopics: [{}],
      });
    },
    addSub(topicIndex) {
      this.topics[topicIndex].subtopics.push({});
    },

    removeSub(topicIndex) {
      this.topics[topicIndex].subtopics.pop({});
    },
  },
  mounted() {
    this.getWeeks();
  },
};
</script>
<style scoped></style>
