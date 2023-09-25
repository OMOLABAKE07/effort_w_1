<template>
  <div class="row">
        <div class="col-md-6 col-xl-4">
            <div class="card mb-3 widget-content bg-facebook">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Like us</div>
                        <div class="widget-subheading">on Facebook</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span><i class="fa fa-facebook" aria-hidden="true"></i></span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card mb-3 widget-content bg-twitter">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Follow us</div>
                        <div class="widget-subheading">on twitter</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span><i class="fa fa-twitter" aria-hidden="true"></i></span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card mb-3 widget-content bg-linkedin">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Follow us</div>
                        <div class="widget-subheading">on linkedin</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span><i class="fa fa-linkedin" aria-hidden="true"></i></span></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-md-6 col-xl-3">
            <div class="card mb-3 widget-content bg-premium-dark">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Products Sold</div>
                        <div class="widget-subheading">Revenue streams</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-warning"><span>$14M</span></div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</template>

<script>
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
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    Loading: false,    
  }),

  methods: {

  },
  mounted: function () {

  },
};
</script>


<style scoped>

</style>