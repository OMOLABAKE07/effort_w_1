<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="$route('home')">Dashboard</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="$route('bursary')">Bursary</inertia-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Payment List
          </li>
        </ol>
      </nav>
      <div class="px-3">

        <div class="bg-light p-1 pt-3 mb-2 round">
          <p class="pl-3">
            Here, you will be able to send your Student Result via
            <b>MAIL, SMS, & PARENT'S WATSAPP</b>
          </p>
        </div>
        <!-- <div class="d-flex bg-white p-4 round  mb-3 justify-content-between">
          <div
            class="col-xl-3 col-sm-6 col-md-4 col-lg-4 bg-blue borderr text-center p-3"
          >
            <h5><b>Send Result by SMS</b></h5>
          </div>
          <div
            class="col-xl-3 col-sm-6 col-lg-4 col-md-4 border border-blue borderr text-center p-3"
          >
            <h5><b>Send Result by Whatsapp</b></h5>
          </div>
          <div
            class="col-sm-12 col-md-4 col-lg-4 col-xl-3 border border-blue borderr text-center p-3"
          >
            <h5><b>Send Result by Mail</b></h5>
          </div>
        </div> -->
      </div>
      <SmsResult />
    </div>
  </transition>
</template>
  
  <script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import SmsResult from "./SmsResult";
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
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    SmsResult,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Payment List",
      subheading: "Manage Payment List",
      icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
    };
  },
};
</script>
  
  <style scoped>
.borderr {
  border-radius: 30px;
}
.bg-blue {
  background: #cbe8fb;
}
.border-blue {
  border: 1px solid #cbe8fb;
}
.round {
  border-radius: 5px;
}
</style>