<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Manage Student Registration &nbsp;
          <b-badge href="#" variant="info" id="regManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'regManager'"
          :placement="'right'"
          title="Manage Registration"
          triggers="hover focus"
          :content="'Here, you can add or delete student information in already created class and also view the student information, follow the process appropriately.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-reg-students
                :migrate="migrate"
                :prev_ses_term="prev_ses_term"
              />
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
import ShowRegistered from "@/components/App/StudentsRegistration/Show-registered";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    "show-reg-students": ShowRegistered,
  },
  layout: (h, page) => h(Main, [page]),
  props: ["migrate", "prev_ses_term"],
  data: () => ({
    heading: "Manage Registration",
    subheading: "Manage Student Registration",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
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
