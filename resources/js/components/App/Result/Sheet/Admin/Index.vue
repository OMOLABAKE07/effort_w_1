<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item active"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">View Student List</li>
        </ol>
    </nav>  

    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon pe-7s-id icon-gradient bg-plum-plate"></i>
           View Class Student Result  &nbsp;
          <b-badge href="#" variant="info" id="regManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'regManager'"
          :placement="'right'"
          title="View Students\' Result"
          triggers="hover focus"
          :content="'Here, you view list of students and their respective report cards'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-students />
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ShowStudents from '@/components/App/Result/Sheet/Admin/Show-students';

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    "show-students": ShowStudents
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Result",
    subheading: "View Class Students and their Results",
    icon: "pe-7s-id icon-gradient bg-tempting-azure",
    loading: false,
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
};
</script>
<style scoped>
</style>
