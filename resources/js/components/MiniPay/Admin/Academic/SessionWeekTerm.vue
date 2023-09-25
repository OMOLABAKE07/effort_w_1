<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Session-Term and Week Manager &nbsp;
          <b-badge href="#" variant="info" id="classManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'classManager'"
          :placement="'right'"
          title="Session-Term and Week Manager"
          triggers="hover focus"
          :content="'Here, you can set your session, term and also your week to your preference.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <SessionWeekTerm />
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AModularLayouts/Wrappers/baseLayout";
import PageTitle from "@/AModularLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import SessionWeekTerm from "./SessionWeekTerm/Index";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    SessionWeekTerm,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Session-Term and Week Manager",
    subheading: "Manage Session/Term and Weeks",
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
