<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('hostel')">Hostel</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Setup</li>
        </ol>
      </nav>

      <div v-if="setup == 'set'">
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
              <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Manage Buildings & Room Categories &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="Grade Settings"
                  triggers="hover focus"
                  :content="'Set the score range with the appropriate grade and remarks.Kindly note that whatever is set here is what will appear on the students result.'">
              </b-popover>                  
            </div>

            <div class="card-body shadow-none"> 
                          
              <div class="row">
                  <div class="col-md-6">   
                    <Building/>                               
                  </div>
                  <div class="col-md-6">   
                    <RoomCategory/>                               
                  </div>
              </div>      
            </div>
          </div> 
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab2'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i>Manage Rooms  &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="MARKS CONFIGURATION"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>  

              
              <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                        <font-awesome-icon icon="th" />
                        </span>
                        <div>
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                        >
                            <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                            <span>Add Room</span>
                        </button>
                        </div>
                    </b-dropdown>
                </div>        
            </div>
            <div class="card-body">        
              <div class="row">
                  <div class="col-md-12"> 
                    <Room/>                                 
                  </div>
              </div>      
            </div>
          </div> 
        </div>
<!-- 

        <div class="col-md-12" v-if="currentTab === 'tab3'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i>Fees Settings  &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="AFFECTIVE & PSYCHOMOTOR DOMAIN"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>        
            </div>
            <div class="card-body">        
              <div class="row">
                  <div class="col-md-12"> 
                    <fees-settings/>                                 
                  </div>
              </div>      
            </div>
          </div> 
        </div> -->

      </div>

   </div>
 </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Building from "./Building/Index";
import RoomCategory from "./RoomCategory/Index";
import Room from "./Room/Index";
import RoomToClass from "./RoomToClass/Index";
import FeeSettings from "./FeeSetting/Index";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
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
    title: '<i class="badge badge-pill badge-primary">1</i>  Buildings & Room Categories',
    value: 'tab1',
    disabled: false,
  },
   {
    title: '<i class="badge badge-pill badge-primary">2</i>  Rooms',
    value: 'tab2',
    disabled: false,
  },

  // {
  //   title: '<i class="badge badge-pill badge-primary">3</i> Fees Settings',
  //   value: 'tab3',
  //   disabled: false,
  //  }
  ];

export default {
  props: {

  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    Building,
    RoomCategory,
    Room,
    "room-to-class": RoomToClass,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Tabs,
    "fees-settings": FeeSettings,
    // APDomain,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return { 
    heading: "Hostel Setup ",
    subheading:
      "Set hostel building , rooms and room categories.",
    icon: "vsm-icon pe-7s-tools",
    currentTab: 'tab1',    
    loading: false,
    tabs: TABS,
    currentTab: 'tab1',
    value:Boolean,
    setup:String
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
        // if(tab == '3'){
        //     this.currentTab = newTab; 
        //   }         
        },
    checkSetup(){
      this.loading = true;
        axios
        .get("/result/admin/setup/check_setup")
        .then((res) => {
          this.setup = res.data;
        //  console.log(this.setup)
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    syncConfig (){
      this.loading = true;
        axios({
          method: 'get',
          url: this.$route("result.admin.setup.sync_setup"),        
        })   
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.loading  = false;
          this.checkSetup();
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch configuration data", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },

  created(){
    this.checkSetup();
  },  
  mounted(){

  } 
};
</script>
<style scoped>

</style>
