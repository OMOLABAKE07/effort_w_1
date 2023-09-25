<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <div class="row justify-content-center">
          <div class="col-md-8">
              <previewSetup :tenant="true" />
          </div>
        </div>

    </div>

  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import previewSetup from "@/components/App/Setup/previewSetup.vue";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";

import { library } from "@fortawesome/fontawesome-svg-core";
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
  props: {
    my_modal: Object,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    previewSetup,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Institution Setup ",
    subheading:
      "",
    icon: "vsm-icon pe-7s-tools",
  }},

  methods: {

  },
  mounted : function(){

  },
  beforeCreate: function() {
      /////////axios request to get colors from DB
       this.$cookies.set("school_title", this.$page.tenant.id);
  },
};
</script>
<style scoped>

</style>
