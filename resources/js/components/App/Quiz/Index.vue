<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

       <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Quiz</li>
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
import { Inertia } from '@inertiajs/inertia';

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
    heading: "Quiz",
    subheading:
      "Manage Quiz.",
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
      title: "Quiz Setup - EDUTAMS"
    };
  },

  methods: {
    getModuleParent(){
            this.loading = true;      
            axios
            .post(this.$route("get.module"), {data: 'quiz'})  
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
    if(this.$page.auth.user.student){
        Inertia.visit(this.$route("quiz.quiz-list"));
    }
  },   
};
</script>
<style scoped>

</style>
