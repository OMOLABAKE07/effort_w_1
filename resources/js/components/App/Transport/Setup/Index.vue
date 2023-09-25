<template>
  <transition name="fade" mode="out-in">
    <div v-if="userHasPermission('bursary.setup')">      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Transport</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Transport Schedule</li>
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
        <div class="main-card mb-4 card">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <div class="card-header">
            <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Transport Setup  &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'classManager'"
                :placement="'right'"
                title="Bursary Setup"
                triggers="hover focus"
                :content="'Here is the overview of the bursary setup, where you will define your active session/term, fee collection method, choose installment type, set payment category for both returning and new students.'">
            </b-popover>         
          </div>
          <div class="card-body"> 
            <div class="row">
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-12">
                        <vehicleIndex @loading="getData($event)"></vehicleIndex>  
                    </div>
                    <div class="col-md-6">
                        <routeIndex @loading="getData($event)"></routeIndex> 
                    </div>                    
                    <div class="col-md-6">
                        <batchIndex @loading="getData($event)"></batchIndex> 
                    </div>
                  </div>                                  
                </div>
            </div>      
          </div>
        </div> 
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab2'">
        <driversIndex @loading="getData($event)"></driversIndex> 
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab3'">
        <transportSettings @loading="getData($event)"></transportSettings>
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

import vehicleIndex from './Vehicles/Index'
import routeIndex from "./Route/Index"
import driversIndex from "./Drivers/Index"
import batchIndex from "./Batch/Index" 
import transportSettings from "./Settings/Index"

import Trend from "vuetrend";
import Tabs from 'vue-tabs-with-active-line';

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
const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Vehicle.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Driver.',
    value: 'tab2',
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  Settings.',
    value: 'tab3',
    disabled: false,
  }];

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
    Tabs,
    vehicleIndex,
    routeIndex,
    driversIndex,
    batchIndex,
    transportSettings,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Transport Setup ",
    subheading:
      "Manage Transport Setup",
    icon: "vsm-icon pe-7s-tools",
    currentTab: 'tab1',    
    loading: false,
    subschid: this.$cookies.get("current_sub_school"),
    tabs: TABS,
    currentTab: 'tab1',

  }},

  methods: {
    getData(data){
            if(data == true){
              this.loading =true;
              // this.loading =false;

            }else{
              this.loading = false;
            }
        },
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
          
        },
         
 
  },
  mounted : function(){
       
  },   
};
</script>
<style scoped>

</style>
