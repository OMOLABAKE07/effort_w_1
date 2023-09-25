<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

       <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">View Result </li>
        </ol>
        </nav> 

    <div class="row">       
        <div class="col-md-2" v-if="(this.$page.auth.user.student) && userHasPermission('result.client.cabreakdown')">
            <inertia-link class="widget-link-tag" :href="'/result/cabreakdown/'+ this.$page.auth.user.id">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-display2 text-primary'"></i>
                </div>
                <div class="widget-numbers"> View CA Result</div>         
            </div>
            </inertia-link>
        </div>
        <div class="col-md-2" v-if="(this.$page.auth.user.student) && userHasPermission('result.client.reportsheet')">
            <inertia-link class="widget-link-tag" :href="'/result/student/reportsheet/'+this.$page.auth.user.id">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-map text-primary'"></i>
                </div>
                <div class="widget-numbers"> View Full Result</div>         
            </div>
            </inertia-link>
        </div>
        <div class="col-md-2" v-if="(this.$page.auth.user.student) && userHasPermission('result.client.reportsheet')">
            <inertia-link class="widget-link-tag" :href="'/result/admin/view/scoresheet'">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-map text-primary'"></i>
                </div>
                <div class="widget-numbers"> View Score Sheet</div>         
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
    heading: "Result",
    subheading:
      "Result Bursary.",
    icon: "vsm-icon pe-7s-tools",
    currentTab: 'tab1',  
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    SSLoading: false,
    subschid: this.$cookies.get("current_sub_school"),
    moduleParent:{},

  }},

   metaInfo() {
    return {
      title: "Result - EDUTAMS"
    };
  },

  methods: {
    getModuleParent(){
            this.loading = true;      
            axios
            .post(this.$route("get.module"), {data: 'bursary'})  
            .then(res => {
              this.moduleParent = res.data; 
            })
            .catch(err => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(er => {
              this.loading = false;
              this.$emit('loading', this.loading);
            });
        }
  },
  mounted : function(){
    this.getModuleParent();
 
  },   
};
</script>
<style scoped>

</style>
