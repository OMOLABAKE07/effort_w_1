<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

       <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('quiz')">Quiz</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('quiz.admin.library')">Quiz Bank</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Report</li>
        </ol>
        </nav> 

      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      
      <reportTable :quizData="quizData" :examinedData="examinedData" :questionCount="questionCount" 
        :totalMark="totalMark" :progId="progId" :divId="divId"
      />
      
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
import reportTable from "./ReportTable";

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
    quizData: Object, 
    examinedData: Array, 
    questionCount: Number,
    totalMark: Number,
    progId: Array,
    divId: Number
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    reportTable,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Quiz Report",
    subheading:
      "Quiz name here",
    icon: "vsm-icon pe-7s-tools",
    loading:false,

  }},

   metaInfo() {
    return {
      title: "Quiz Report - EDUTAMS"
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
