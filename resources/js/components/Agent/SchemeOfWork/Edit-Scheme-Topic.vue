<template>
  <div class="main-card card">
    <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
    <form>
      <!-- @submit.prevent="saveScheme()" -->
      <div class="card-body">
        <div class="row">
          <!-- <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Term</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="filter.sessTermId"
              />
            </div>
          </div> -->

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Term</span>
              </div>
              <select class="form-control custom-select">
                <!-- v-model="filter.sessTermId" -->
                <option value="">-- Select Term --</option>
                <option>
                  <!-- v-for="scheme_term in scheme_term_all" :key="scheme_term.id" :value="scheme_term.id" -->
                  <!-- {{ scheme_term.term_name }} -->
                </option>
              </select>
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Programme</span>
              </div>
              <select class="form-control custom-select">
                <!-- v-model="filter.progId" -->

                <!-- @change="get_scheme_class(filter.progId)" -->
                <option value="">-- Select Programme --</option>
                <option>
                  <!-- v-for="scheme_prog in scheme_prog_all" :key="scheme_prog.id" :value="scheme_prog.id" -->
                  <!-- {{ scheme_prog.name }} -->
                </option>
              </select>
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <!-- v-if="getClassesLoading == true" -->
                  <!-- <i class="fa fa-spinner fa-pulse fa-1x"></i> -->
                </span>
                <span class="input-group-text">
                  <!-- v-else -->
                  Class</span>
              </div>
              <select class="form-control custom-select">
                <!-- v-model="filter.classDescId" -->
                <option value="">-- Select Programme --</option>
                <option>
                  <!-- v-for="class_desc in class_descriptions" :key="class_desc.id" :value="class_desc.id" -->
                  <!-- {{ class_desc.name }} -->
                </option>
              </select>
            </div>
          </div>

          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Week</span>
              </div>
              <select class="form-control custom-select">
                <!-- v-model="scheme.week_id" -->
                <option value="">-- Select Week --</option>
                <option>
                  <!-- v-for="scheme_week in schemeWeeks" :key="scheme_week.id" :value="scheme_week.id" -->
                  <!-- {{ scheme_week.week_name }} -->
                </option>
              </select>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Topic</span>
              </div>
              <input type="text" class="form-control" />
              <!-- v-model="schemes.topic" -->
            </div>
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
    scheme_term_all: "",
    scheme_prog_all: "",
    scheme_class_desc: "",
    get_scheme_class: {
      type: Function,
      default: null,
    },
    getClassesLoading: "",
    class_descriptions: "",
    schemeWeeks: "",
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
      scheme_term: "",
    };
  },

  methods: {
    //func to save scheme of work
    saveScheme(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route("digital_class.scheme_of_work.update_scheme_topic");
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
      this.$bvModal.hide("edit-scheme-topic");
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
