<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <VueElementLoading :active="false" spinner="line-scale" color="var(--primary)" />
      <div class="row">
        <div class="col-md-6">
          <School />
        </div>
        <div class="col-md-6">
          <SubSchool />
        </div>
      </div>
    </div>
  </div>
</template>




<script>
import Main from "@/AModularLayouts/Wrappers/baseLayout";
import PageTitle from "@/AModularLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import VueCircle from "vue2-circle-progress";
import { library } from "@fortawesome/fontawesome-svg-core";
import School from "@/components/App/Academic/Schools/index";
import SubSchool from "@/components/App/Academic/Sub-Schools/index";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    School,
    SubSchool,
    VueCircle,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Schools Configuration ",
    subheading: "Manage Profile Information",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    fileName: "Select an image...",
    filetype: "",
    formTitle: "Upload Image ",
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
