<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Parent Manager &nbsp; <b-badge href="#" variant="info" id="parentManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'parentManager'"
                  :placement="'right'"
                  title="Manage Parents"
                  triggers="hover focus"
                  :content="'This section allow you to add single or multiple parent and also to manage your parent profile.'">
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">

              <show-parents />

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
import ParentIndex from '@/components/App/UsersManager/Parent/Parent-index';


library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    "show-parents": ParentIndex
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Parent Manager",
    subheading: "Manage Parent Information",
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
