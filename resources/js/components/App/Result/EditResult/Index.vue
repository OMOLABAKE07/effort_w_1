<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

       <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result </inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Result Edit</li>
        </ol>
        </nav> 

      <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row">
        <div class="col-md-2" v-if="userHasPermission('result.edit')">
            <inertia-link class="widget-link-tag" :href="$route('result.edit.view')">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
                </div>
                <div class="widget-numbers">Edit Result</div>         
            </div>
            </inertia-link>
        </div>
        <div class="col-md-2" v-if="userHasPermission('result.edit.vet')">
            <inertia-link class="widget-link-tag" :href="$route('result.edited.view')">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-cloud-upload text-primary'"></i>
                </div>
                <div class="widget-numbers"> Vet Edited Results</div>         
            </div>
            </inertia-link>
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
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";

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
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result Edit",
    subheading:
      "Result Edit Management",
    icon: "vsm-icon pe-7s-news-paper",
    currentTab: 'tab1',  
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    SSLoading: false,
    subschid: this.$cookies.get("current_sub_school"),

  }},

   metaInfo() {
    return {
      title: "Result Edit - EDUTAMS"
    };
  },

  methods: {
   
  },
  mounted : function(){
 
  },   
};
</script>
<style scoped>

</style>
