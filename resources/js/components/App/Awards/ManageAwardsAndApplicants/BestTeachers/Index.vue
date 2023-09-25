<template>
  <transition name="fade" mode="out-in">
    <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <div v-if="award_status == true" class="alert alert-info m-2">
        Please Click on the <b>Sync</b> 
        button to Sychronize your data into the Award Application
        <button @click="sychTeachersData" class="btn btn-warning btn-sm">Sych</button>
      </div>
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
          <template v-slot:title>Section A <b-badge href="#" variant="info" id="rolePerm" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
            <b-popover :target="'rolePerm'"
                      :placement="'right'"
                      title="Role Perm Help"
                      triggers="hover focus"
                      :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
            </b-popover>
            <div class="row">
                <div class="col-md-12">
                  <SectionA />
                </div>
            </div>
      </b-card>
  </div>
  <div class="col-md-12" v-if="currentTab === 'tab2'">
     <b-card class="mb-3" no-body>  
      <template v-slot:title>Manage User Permission/Role <b-badge href="#" variant="info" id="manageRolePerm" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
        <b-popover :target="'manageRolePerm'"
                  :placement="'right'"
                  title="Section B"
                  triggers="hover focus"
                  :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
        </b-popover>
        <div class="row">
            <div class="col-md-12">
              <SectionB />
            </div>
        </div>                
    </b-card>  
  </div> 
   <div class="col-md-12" v-if="currentTab === 'tab3'">
     <b-card class="mb-3" no-body>  
      <template v-slot:title>Manage User Permission/Role <b-badge href="#" variant="info" id="manageRolePerm" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
        <b-popover :target="'manageRolePerm'"
                  :placement="'right'"
                  title="Section B"
                  triggers="hover focus"
                  :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
        </b-popover>
        <div class="row">
            <div class="col-md-12">
              <Uploads />
            </div>
        </div>                
    </b-card>  
  </div>      
           
    </div>
  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";

// import Pagination from "@/AppLayouts/Components/Pagination.vue";

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";

import SectionA from "@/components/App/Awards/ManageAwardsAndApplicants/BestTeachers/SectionA/Index";
import SectionB from "@/components/App/Awards/ManageAwardsAndApplicants/BestTeachers/SectionB/Index";
import Uploads from "@/components/App/Awards/ManageAwardsAndApplicants/BestTeachers/Uploads/Index";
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
// import Uploads from '../../../Result/Uploads/Index.vue';

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Section A.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Section B.',
    value: 'tab2',
    disabled: false,
  },{
    title: '<i class="badge badge-pill badge-primary">3</i>  Uploads.',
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
    SectionA,
    SectionB,
    Uploads,
    Tabs,
    Uploads
},
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Best Teachers Award",
    subheading:
      "Apply for Best Teachers Award",
    icon: "pe-7s-lock icon-gradient bg-tempting-azure",
    tabs: TABS,
    currentTab: 'tab1',
    award_status: true,
    loading:false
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
        if(tab == '3'){
            this.currentTab = newTab; 
        } 
      },
      sychTeachersData(){
        this.loading = true
        let teacher_data = this.$page.auth.user
        teacher_data.userid=teacher_data.user_id
        axios.post(this.getOgseraUrl('/api/edutams/awards/best_teachers/sych_teacher'), teacher_data)
        .then(res => {
        this.loading = false
                toastr.success('Your data has been successfully Sychchronized');
        }).catch( err => {
            if(err.response.status == 405) {
                return this.$swal("Error", "Failed to synchronized data", "error");
            }
        this.loading = false
        })
        // .finally(() => this.loading = false)
      },
      check_synch_status(){
            let phone = this.$page.auth.user.phone
            let user_id = this.$page.auth.user.user_id
            axios.post(this.getOgseraUrl('/api/edutams/awards/best_teachers/check_teacher_sych_status/'+user_id+'/'+phone))
            .then(res => {
                this.award_status = false;
            })
            .catch(err => {
                if(err.response.status == 405){
                    this.$swal("Cancelled",err.response.data , "info");
                }
            })
      },
  },
  mounted(){
      this.check_synch_status()
      // console.log(this.$page.auth.user)
  }
};
</script>

