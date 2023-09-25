<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">

        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
               Change  of class and Biodata record update
              </div>
            </div>
            <div class="card-body" >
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
              <b-card class="" no-body>          
                <template v-slot:title>Not synced <b-badge href="#" variant="info" id="placed" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover 
                :target="'schools'"
                :placement="'right'"
                title="Schools Help"
                triggers="hover focus"
                :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
                </b-popover>
                
                  <NotSynced  />
              </b-card>
            </div>
            <div class="col-md-12" v-if="currentTab === 'tab2'">
              <b-card class="" no-body>          
                <template v-slot:title>Not synced <b-badge href="#" variant="info" id="placed" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover 
                :target="'schools'"
                :placement="'right'"
                title="Schools Help"
                triggers="hover focus"
                :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
                </b-popover>
                  <Synced  />
                
                    
              </b-card>
             
            </div>
        
          </div>
        </div>
      </div>
    </transition>
   

  </div>
</template>

<script>
import Main from '@/AppLayouts/Wrappers/baseLayout'
import PageTitle from '@/AppLayouts/Components/PageTitle.vue'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import NotSynced from "./NotSynced/index"
import Synced from "./Synced/index"

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import Tabs from 'vue-tabs-with-active-line';

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)
const TABS = [{
    title: '<span  style="color:black !important"><i  style="color:black !important" class="badge badge-pill badge-primary">1</i>  Yet to update to Ogsera.</span>',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<span  style="color:black !important"><i  class="badge badge-pill badge-primary">2</i>  Updated to Ogsera.</span>',
    value: 'tab2',
    disabled: false,
  }];
export default {
  components: {
    PageTitle,
    Pagination,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading,Tabs,NotSynced,Synced,
  },
  props:['migrate','prev_ses_term'],
  data() {
    return {
      heading:'Data Update',
      subheading: '.',
      icon: 'pe-7s-user icon-gradient bg-tempting-azure',
      current: {},
      filters: {},
      currentTab: 'tab1',
       tabs: TABS,
      loading: false,
      currentLink:'',
      schoolcode:'',
    }
  },
  methods: {
    
    handleClick(newTab) {
      var tab = newTab.replace('tab', '')
      if(tab == '1'){
          this.currentTab = newTab;       
      }  
      if(tab == '2'){
        this.currentTab = newTab; 
      } 
    },
    
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink =k;
    },
    


  },
  computed: {},
  mounted() {
   
    
  },
  layout: (h, page) => h(Main, [page]),
}
</script>
