<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
           Manage Student Course Registration  &nbsp;
          <b-badge href="#" variant="info" id="regManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'regManager'"
          :placement="'right'"
          title="Manage Course Registration"
          triggers="hover focus"
          :content="'Here, you can manage student courses in class.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <manageCourses />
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
import manageCourses from '@/components/App/StudentsRegistration/Courses/manage-courses';

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    manageCourses,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Manage Course Registration",
    subheading: "Manage Student Course Registration",
    icon: "pe-7s-note2 icon-gradient bg-tempting-azure",
    loading: false,
    my_modal: Object,
  }),

};
</script>
<style scoped>
</style>
