<template>
  <transition name="fade" mode="out-in">
  <div  v-if="userHasPermission('bursary.payfees.client.new')">
    
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Payment Information</li>
        </ol>
      </nav>

        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />

          <div v-if="FeeSetting == 'single'">
            <payinfosingle :studentID="studentID" :payChannel="'card'"/>
          </div>
          <div v-if="FeeSetting == 'gross'">
            <payinfocombined :studentID="studentID" :payChannel="'card'"/>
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
import Trend from "vuetrend";
import payinfosingle from "./PayInfoSingle";
import payinfocombined from "./PayInfoCombined";
import { Inertia } from '@inertiajs/inertia';
import Vue from 'vue';
import swal from "sweetalert";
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
    payinfosingle,
    payinfocombined,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Payment Information",
    subheading:"Manage Payment Information",
    icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    FeeSetting: '',
    Loading: false,
    studentID: this.$page.auth.user.id,
    userType:{},

  }},
  methods: {
      getBursaryFeeCollectSetting(){
          this.Loading = true;
          axios
          .get(this.$route("bursary.get.feecollect-setting"))
          .then(res => {            
              this.FeeSetting = res.data;
          })
          .catch(err => {
              swal("Error", err.response.data.message, "error");
          })
          .finally(er => {
              this.Loading = false;
          });
      },
      checkUserType(){
        this.Loading = true;
        axios
        .get(this.$route("bursary.user.type"))
        .then(res => {
          this.userType = res.data;

          if(this.userType != ''){
            this.getBursaryFeeCollectSetting();
          }else{
            Inertia.visit(this.$route("bursary"));
            swal("Error", "Sorry, You do not have the permission to view this module", "error");
          }
        })
        .catch(err =>{
            swal("Error", "error", "error");

        })
    },
  },
  mounted(){
    this.checkUserType();

      // if(this.$page.auth.user.student){
      //   this.getBursaryFeeCollectSetting();
      // }else{
      //   Inertia.visit(this.$route("bursary"));
      //   swal("Error", "Sorry, You do not the have permission to view this module", "error");

      // }
    
  }

}
</script>

<style scoped>

</style>