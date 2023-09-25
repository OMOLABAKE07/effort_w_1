<template>
    <transition name="fade" mode="out-in">
        <div v-if="userHasPermission('bursary.setup')">      
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Transport</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Setup</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Trips</li>
            </ol>
        </nav>
            <tripVue></tripVue>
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

import tripVue from "./Trip"

import Trend from "vuetrend";
import Tabs from 'vue-tabs-with-active-line';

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
    Tabs,  
    tripVue,  
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Transport Setup ",
    subheading:
      "Manage Trips",
    icon: "vsm-icon pe-7s-tools",
    loading: false,
    subschid: this.$cookies.get("current_sub_school"),

  }},

  methods: {
 
  },
  mounted : function(){
       
  },   
};
</script>
<style scoped>

</style>