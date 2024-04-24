<template>
  <transition name="fade" mode="out-in">
  <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Payment Report</li>
        </ol>
      </nav>

      <div class="pt-4">
          <tabs
          :tabs="tabs"
          :currentTab="currentTab"
          :wrapper-class="'body-tabs shadow-tabs'"
          :tab-class="'tab-item'"
          :tab-active-class="'tab-item-active'"
          :line-class="'tab-item-line'"
          @onClick="handleClick"
        />
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab1'">
          <payoverview v-if="userHasPermission('bursary.report.view')"/>
      </div>
      <!-- <div class="col-md-12" v-if="currentTab === 'tab2'">
        <paylist v-if="userHasPermission('bursary.paylist.view')"/>
      </div> -->
      <!-- <div class="col-md-12" v-if="currentTab === 'tab2'">
        <ClassPayment v-if="userHasPermission('bursary.paylist.view')"/>
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab3'">
        <debtlist v-if="userHasPermission('bursary.debtorlist.view')"/>
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab4'">
        <studentLedger v-if="userHasPermission('bursary.debtorlist.view')"/>
      </div> -->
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
import payoverview from "./PayOverview";
import paylist from '../PayList/PayList';
import debtlist from '../DebtorList/DebtorList';
import studentLedger from '../StudentLedger/Ledger'
import { library } from "@fortawesome/fontawesome-svg-core";
import Tabs from 'vue-tabs-with-active-line';
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
// import ClassPayment from "../NewPaymentList/classPayment.vue";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Payment Overview.',
    value: 'tab1',
    disabled: false,
  }, 
  // {
  //   title: '<i class="badge badge-pill badge-primary">2</i>  Payment List.',
  //   value: 'tab2',
  //   disabled: false,
  // }, {
  //   title: '<i class="badge badge-pill badge-primary">3</i>  Debtors List.',
  //   value: 'tab3',
  //   disabled: false,
  // }, {
  //   title: '<i class="badge badge-pill badge-primary">4</i>  Student Ledger.',
  //   value: 'tab4',
  //   disabled: false,
  // }
];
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
    payoverview,
    Tabs,
    paylist,
    debtlist,
    // ClassPayment,
    // studentLedger
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Payment Report",
    subheading:"Manage Payment Report",
    icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
    tabs: TABS,
    currentTab: 'tab1',
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },

  }},
  methods:{
    handleClick(newTab) {

        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;
        }
        if(tab == '2'){
            this.currentTab = newTab;
        }
        if(tab == '3'){
            this.currentTab = newTab;
        }
        if(tab == '4'){
            this.currentTab = newTab;
        }
    }
  },

}
</script>

<style scoped>

</style>
