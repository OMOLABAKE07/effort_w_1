<template>
  <div id="app">
    <transition name="fade" mode="out-in">
      <div>
        <page-title
          :heading="heading"
          :subheading="subheading"
          :icon="icon"
        ></page-title>

            <div class="main-card mb-3 card">
              <div class="card-body"><h5 class="card-title">Subscription Expired</h5>
                    <div class="alert alert-success">
                        <b>Contact your school administrator</b>
                    </div>
              </div>              
            </div>
        
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Trend from "vuetrend";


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
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Subscription Expired",
    subheading: "",
    icon: "pe-7s-refresh-2 icon-gradient bg-tempting-azure",

    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    Loading: false,
    packages: [],

  }),

  methods: {
   
  },  
  mounted: function () {

  }
};
</script>
