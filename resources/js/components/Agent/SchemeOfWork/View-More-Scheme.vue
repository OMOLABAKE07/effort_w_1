<template>
  <div class="main-card card">
    <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
    <div class="scroll-area-lg" style="overflow-x: scroll !important">
      <table class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
        style="width: 2000px !important">
        <thead>
          <tr>
            <!-- <th width="5%" rowspan="2">#</th> -->
            <th width="1%" rowspan="2">Week</th>
            <th width="1%" rowspan="2">Period</th>
            <th width="5%" rowspan="2">Topic</th>
            <th width="3%" rowspan="2">Subtopic</th>
            <th width="1%" rowspan="2">Starter</th>
            <th width="5%" rowspan="2">Learning Objectives</th>
            <th width="1%" class="text-center" colspan="2">Activities</th>
            <th width="4%" rowspan="2">Practical Approach</th>
            <th width="7%" rowspan="2">Evaluation /Assessment</th>
            <th width="8%" rowspan="2">
              Instructional Resources And References
            </th>
            <th width="4%" rowspan="2">Teaching Note</th>
            <th width="1%" rowspan="2">Resource Links</th>
          </tr>
          <tr>
            <th width="5%">Teacher's Activivty</th>
            <th width="5%">Learner's Activivty</th>
          </tr>
        </thead>

        <tbody>
          <template>
            <tr>
              <td>
                <!-- {{ scheme.week_name }} -->
              </td>

              <td>
                <!-- {{ scheme.period }} -->
              </td>

              <td>
                <div class="d-flex">
                  <span>
                    <!-- {{ scheme.topic }} -->
                  </span>
                  <span class="ml-2">
                    <!-- v-if="userHasPermission('digital_class.scheme_of_work.edit')" -->
                  </span>
                </div>
              </td>
              <td>
                <!-- {{ scheme.subtopic }} -->
              </td>
              <td>
                <!-- {{ scheme.starter }} -->
              </td>
              <td>
                <!-- {{ scheme.learning_objective }} -->
              </td>
              <td>
                <!-- {{ scheme.teacher_activity }} -->
              </td>
              <td>
                <!-- {{ scheme.learner_activity }} -->
              </td>
              <td>
                <!-- {{ scheme.practical_approach }} -->
              </td>
              <td>
                <!-- {{ scheme.evaluation }} -->
              </td>
              <td>
                <!-- {{ scheme.instructional_resources }} -->
              </td>
              <td>
                <!-- {{ scheme.teaching_note }} -->
              </td>
              <td>
                <!-- {{ scheme.resource_links }} -->
              </td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>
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

    closeMe() {
      this.$bvModal.hide("view-more-scheme");
    },
  },
  mounted() { },
};
</script>
<style scoped></style>
