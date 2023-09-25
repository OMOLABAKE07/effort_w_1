<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
           Manage Subscription  &nbsp;
          <b-badge href="#" variant="info" id="classManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'classManager'"
          :placement="'right'"
          title="Manage Subscription"
          triggers="hover focus"
          :content="'Kindly select and manage the available subscription plan based on your preference.'"
        ></b-popover>
        <div class="card-body">
          
          <div class="row justify-content-center">
            <div class="col-md-12">
              <Subscription  v-if="userHasPermission('setup.app.subscription')"/>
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
import Subscription from "./ManageSubscription/Index";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Subscription,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Manage Subscription",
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
