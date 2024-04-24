<template>
  <transition name="fade" mode="out-in">
  <div>
    
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Cash Payment</li>
        </ol>
      </nav>
      
      <div class="card-hover-shadow-2x mb-3 card">
        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
            Cash Payment     &nbsp;
            <b-badge href="#" variant="info" id="cash" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="cash"
                      :placement="'right'"
                      title="Cash Payment"
                      triggers="hover focus"
                      :content="'Kindly enter payments received in cash on behalf of the student appropriately.'">
            </b-popover>
          </div>
        </div>
        <div class="card-body">
          <cashpay :FeeSetting="FeeSetting" :studentID = "studentId"/>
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
import Trend from "vuetrend";
import cashpay from "./CashPay";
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
    studentId: String
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    cashpay,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Cash Payments",
    subheading:"Manage Cash Payment",
    icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
     Loading: false,
    FeeSetting: '',

  }},

  methods:{
    getBursaryFeeCollectSetting(){
          this.Loading = true;
          axios
          .get(this.$route("bursary.get.feecollect-setting"))
          .then(res => {            
              this.FeeSetting = res.data;
          })
          .catch(err => {
              swal("Error", "Unable to fetch Data ", "error");
          })
          .finally(er => {
              this.Loading = false;
          });
      }
  },
  mounted(){
    if(this.$page.auth.user.staff || this.$page.auth.user.is_admin != null){
      this.getBursaryFeeCollectSetting()
    }else{
      Inertia.visit(this.$route("bursary"));
      swal("Error", "Sorry, You do not have the permission to view this module", "error");

    }

  }


  }


</script>

<style scoped>

</style>