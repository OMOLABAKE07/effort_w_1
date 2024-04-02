<template>
    <transition name="fade" mode="out-in">
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
              <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
              <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
              <li class="breadcrumb-item active" aria-current="page">Payment List</li>
          </ol>
        </nav>
          <ClassPay/>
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
  import ClassPay from './ClassPay';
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
      ClassPay,
    },
    layout: (h, page) => h(Main, [page]),
    data () {
      return {
      heading: "Payment List",
      subheading:"Manage Payment List",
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