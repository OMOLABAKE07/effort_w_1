<template>
  <transition name="fade" mode="out-in">
  <div >
     <!-- v-if="userHasPermission('bursary.payhistory.view')" -->
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Payment History</li>
        </ol>
      </nav>
      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-primary mr-2 "></i>
            Payment History   &nbsp;
            <b-badge href="#" variant="primary" id="hist" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="hist"
                      :placement="'right'"
                      title="Payment History"
                      triggers="hover focus"
                      :content="'Here you can view the payment history per session/term and class.'">
            </b-popover>
          </div>
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="($page.auth.roles.includes('admin'))">
            <inertia-link class="btn btn-alternate mr-3 text-light"
              href="/bursary/wallet"
            > View student wallet
            </inertia-link>
          </div>
        </div>
        <div v-if="($page.auth.user.student !=null) || ($page.auth.roles.includes('prospective')) || type==='admin_search'">
          <div class="card-body">
            <payhistory :auth_id="id" :key="id" :type="type"/>
          </div>
        </div>
        <div v-else class="card-body">
          <div class="row justify-content-center">
              <div class="col-md-12 mb-3">
                  <AdminNameFilter  @studentID="getData($event)" :componentType="'bursary'"  @payPurpose="getPurpose($event)"
                                        @batchId="getBatchId($event)" />
              </div>               
          </div>
          <div class="card-body" v-if="studentID != '' && studentID != undefined">
            <payhistory :id="studentID" :key="studentID" :purpose="purpose"/>
          </div>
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
import AdminNameFilter from "../AdminFilter"
import payhistory from "./PayHistory";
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
  props:{
        id:String,
        type:String,
    },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    payhistory,
    AdminNameFilter,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Payment History",
    subheading:"Manage Payment History",
    icon: "lnr-history text-danger",
    studentID:'',
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    batchId:'',
    purpose:'',

  }},
  methods:{
    getData(data){
        this.studentID = data;
    },
    getPurpose(data){ 
        // console.log(data);
        this.purpose = data;
    },
    getBatchId(data){ 
        // console.log(data);
        this.batchId = data;
    },
  },
  mounted(){
    // console.log(this.id);
  }

}
</script>

<style scoped>

</style>