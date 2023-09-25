<template>
  <transition name="fade" mode="out-in">
  <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
              <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
              <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
              <li class="breadcrumb-item active" aria-current="page">Debtor List</li>
          </ol>
        </nav>
        <debtlist/>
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
import debtlist from './DebtorList';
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
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    debtlist,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Debtor List",
    subheading:"Manage Debtor List",
    icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },

  }},

}
</script>

<style scoped>

</style>