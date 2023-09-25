<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

       <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Finance</li>
        </ol>
        </nav> 

      <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row">
        <div class="col-md-2" v-for="(mod,index) in moduleParent" :key="index">
            <inertia-link class="widget-link-tag" :href="$route(JSON.parse(mod.mod_links).link)">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="mod.mod_icon + ' text-primary'"></i>
                </div>
                <div class="widget-numbers"> {{mod.mod_name}}</div>         
            </div>
            </inertia-link>
        </div>
        <!-- <div class="col-md-2">
            <inertia-link class="widget-link-tag" :href="$route('result.setup')">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
                </div>
                <div class="widget-numbers">Setup</div>         
            </div>
            </inertia-link>
        </div>
        <div class="col-md-2">
            <inertia-link class="widget-link-tag" :href="$route('result.upload')">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-cloud-upload text-primary'"></i>
                </div>
                <div class="widget-numbers"> Upload Score</div>         
            </div>
            </inertia-link>
        </div>
        <div class="col-md-2">
            <inertia-link class="widget-link-tag" :href="$route('result.consider.result')">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-switch text-primary'"></i>
                </div>
                <div class="widget-numbers"> Result Consideration </div>         
            </div>
            </inertia-link>
        </div>
        <div class="col-md-2">
            <inertia-link class="widget-link-tag" :href="$route('result.view')">
            <div class="card mb-3 widget-chart">
                <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-look text-primary'"></i>
                </div>
                <div class="widget-numbers"> Report Sheet </div>         
            </div>
            </inertia-link>
        </div> -->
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
    heading: "Finance",
    subheading:
      "School Finance Management",
    icon: "vsm-icon pe-7s-credit",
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
      title: "Finance - EDUTAMS"
    };
  },

  methods: {
    getModuleParent(){
            this.loading = true;      
            axios
            .post(this.$route("get.module"), {data: 'finance'})  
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
