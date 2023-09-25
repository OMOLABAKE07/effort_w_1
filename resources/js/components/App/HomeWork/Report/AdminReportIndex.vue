<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework')">Homework</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework.admin.bank')">Homework Bank</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Homework Report</li>
        </ol>
        </nav>  
        <div class="main-card mb-4 mt-4 card" > 
           <div class="card-header">
            <i class="header-icon pe-7s-news-paper icon-gradient bg-plum-plate"></i>  Homework Report  
          </div>
          <div class="card-body">            
            <div class="row">
              <div class="col-12 col-md-12">
                <table
                class="align-middle mb-0 table table-borderless table-striped table-hover"
              >
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Photo</th>
                    <th class="text-center">FullName</th>
                    <th class="text-center">Reg No</th>
                    <th class="text-center">No. of questions Attempted</th>
                    <th class="text-center">Score</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(an, index) in answers" :key="index">
                    <td class="text-center text-muted">{{index + 1}} </td>
                     <td class="text-center">
                      <img style="width:40px"
                        class="img-fluid rounded-circle"
                        :src="an.image"
                        alt="Image"
                      />
                    </td>
                    <td class="text-center">
                      {{an.lname}} {{an.fname}} 
                    </td>
                    <td class="text-center">
                      {{an.user_id}}  
                    </td>
                    <td class="text-center">
                      {{an.count}}  
                    </td>
                    <td v-if="an.mark_status == true" class="text-center">
                      <div class="ml-1 badge badge-pill badge-info"
                        >Not Assesed</div> 
                    </td>
                    <td v-else class="text-center">
                      {{an.sum}}
                    </td>
                    <td class="text-center">
                      <button class="btn btn-alternate mr-3" 
                          @click="$bvModal.show('scoreBreakdown');  
                          setCurrentHomework(an)"
                          :disabled="an.mark_status"><i class="pe-7s-news-paper"></i>
                         View Report </button> 
                    </td>
                  </tr>
                </tbody>
              </table>
              </div>
            </div>
          </div>
        </div>
        <!-- Homework Report Modal  -->
    <b-modal id="scoreBreakdown" size="xl" hide-footer>
        <template v-slot:modal-title>
           Homework report<b-badge href="#" variant="info" id="homeworkReportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'homeworkReportHelp'"
                :placement="'right'"
                title="Homework Report"
                triggers="hover focus"
                :content="'Here a detailed breakdown of the Homework questions and answers is presented'">
            </b-popover>
        </template>
        <StudentScoreBreakdown :my_modal="this.$bvModal" :currentexamined="currenthomework" :totalMark="total_mark" :questioncount="question_count"/>
        
    </b-modal>  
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
import Trend from "vuetrend";
import { Inertia } from '@inertiajs/inertia';
import StudentScoreBreakdown from '../Report/AdminStudentScoreBreakdown.vue';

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
    answers:Array,
    question_count:Number,
    total_mark:Number,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    StudentScoreBreakdown,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Homework Report",
    subheading:
      "",
    icon: "vsm-icon pe-7s-news-paper",
    currentTab: 'tab1',  
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    SSLoading: false,
    currenthomework:{},
    subschid: this.$cookies.get("current_sub_school"),
  }},

  methods: {
    setCurrentHomework(homework){
      this.currenthomework = homework;
    },
  },
  mounted : function(){
  },   
};
</script>
<style scoped>

</style>
