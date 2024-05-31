<template>
  <div class="main-card card">
    <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
    <form>
      <!-- @submit.prevent="saveScheme()" -->
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Week</span>
              </div>
              <input type="text" class="form-control" disabled />
              <!-- v-model="schemes.week_name" -->
            </div>
          </div>
          <!-- <div class="col-sm-12 mb-3">
            <div class="input-group">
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
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Subtopic</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.subtopic" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Starter</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.starter" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Learning Objectives</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.learning_objective" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Teacher's Activivty</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.teacher_activity" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Learner's Activity</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.learner_activity" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Practical Approach</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.practical_approach" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Evaluation /Assessment</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.evaluation" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Instructional Resources And References</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.instructional_resources" -->
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Teaching Note</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- v-model="schemes.teaching_note" -->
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
                <span class="input-group-text">Resource Links</span>
              </div>
              <textarea class="form-control"></textarea>
              <!-- @change="validateYoutubeLinks" -->
              <!-- v-model="schemes.resource_links" -->
            </div>
            <p class="text-danger">
              <!-- {{ message }} -->
            </p>
            <!-- v-if="message" -->
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm">
          <!-- @click="closeMe" -->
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
      schemes: this.scheme,
      message: "",
    };
  },

  methods: {
    //func to save scheme of work
    saveScheme(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route("digital_class.scheme_of_work.update_scheme");
      axios
        .post(uri, { filters: this.filter, schemes: this.schemes })
        .then((res) => {
          toastr["success"]("Scheme of work updated successfully", "Success");
          this.$emit("scheme-edited");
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
      this.$bvModal.hide("edit-scheme");
    },
    validateYoutubeLinks() {
      this.message = "";
      var youtubeUrlPattern =
        /^https?:\/\/(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/;
      var textareaInput = this.schemes.resource_links;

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
  },
  mounted() { },
};
</script>
<style scoped></style>
