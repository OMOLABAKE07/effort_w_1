<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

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
      <b-card class="mb-3" no-body>          
          <template v-slot:title>Roles & Permission <b-badge href="#" variant="info" id="rolePerm" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
            <b-popover :target="'rolePerm'"
                      :placement="'right'"
                      title="Role Perm Help"
                      triggers="hover focus"
                      :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
            </b-popover>
            <div class="row">
                <div class="col-md-12">
                  <rolesPermission />
                </div>
            </div>
      </b-card>
  </div>
  <div class="col-md-12" v-if="currentTab === 'tab2'">
     <b-card class="mb-3" no-body>  
      <template v-slot:title>Manage User Permission/Role <b-badge href="#" variant="info" id="manageRolePerm" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
        <b-popover :target="'manageRolePerm'"
                  :placement="'right'"
                  title="Manage Role Permission"
                  triggers="hover focus"
                  :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
        </b-popover>
        <div class="row">
            <div class="col-md-12">
              <assignRolePerm />
            </div>
        </div>                
    </b-card>  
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

import rolesPermission from "@/components/App/RoleAndPermission/rolesPermission.vue";
import assignRolePerm from "@/components/App/RoleAndPermission/assignRolePerm.vue";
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
    title: '<i class="badge badge-pill badge-primary">1</i>  Roles & Permission.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Manage User Permission/Role.',
    value: 'tab2',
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
    assignRolePerm,
    rolesPermission,
    Tabs,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Roles & Permission",
    subheading:
      "Manage Roles & Permission.",
    icon: "pe-7s-lock icon-gradient bg-tempting-azure",
    tabs: TABS,
    currentTab: 'tab1',
  }),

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
  },
};
</script>

