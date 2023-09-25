<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active"><inertia-link :href="$route('result')">Result</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">View Student Reportsheet</li>
            </ol>
        </nav>

            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
               <broad-sheet />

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
import Broadsheet from '@/components/App/Result/Template/Broadsheet2.vue';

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
    reportsheet:{},
    configuration:{},
    user:{},
    sesterm:{},
    grade:{},
    class_population:Number,
    studentScore : Number,
    studentPosition : String
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    "broad-sheet":Broadsheet,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result",
    subheading:
      "Score Sheet",
    icon: "vsm-icon pe-7s-map",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    template:{}
  }},
  metaInfo() {
    return {
      title: "Result - EDUTAMS"
    };
  },

  methods: {
   getActiveTemplate(){
      this.loading = true;
        axios
        .post("/result/admin/setup/get_template")
        .then((res) => {
          this.template = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
 created(){
    this.getActiveTemplate();
    // console.log(this.reportsheet)
  }
};
</script>
<style scoped>
  .box-div > div{
      width: 33.3%;
      min-height: 70px;
      float: left;
      /* border:1px solid black; */
  }
  .box1{
      border:1px solid black;
      border-radius: 15px 0px 0px 15px !important;
  }
  .midbox{
      border:1px solid black;
  }
  .box2{
        border:1px solid black;
        border-radius: 0px 15px 15px 0px  !important;
  }
  .align-right {
      text-align: right;
  }
</style>

