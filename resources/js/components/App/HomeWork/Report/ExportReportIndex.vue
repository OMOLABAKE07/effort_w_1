<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework')">Homework</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework.admin.bank')">Homework Bank</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Export Homework </li>
        </ol>
        </nav>  
        <div class="main-card mb-4 mt-4 card" > 
           <div class="card-header">
            <i class="header-icon pe-7s-news-paper icon-gradient bg-plum-plate"></i>  Export Homework Score 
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
                          @click="$bvModal.show('export-modal');  
                          setCurrentHomework(an)"
                          :disabled="an.mark_status"><i class="pe-7s-news-paper"></i>
                         Export To Result </button> 
                    </td>
                  </tr>
                </tbody>
              </table>
              </div>
            </div>
          </div>
        </div>
        <!-- Export Homework Report Modal  -->
        <!-- v-if="userHasPermission('homework.admin.create.library')"  -->
    <b-modal id="export-modal" hide-footer size="md">
        <template v-slot:modal-title>
           Export to result <b-badge href="#" variant="info" id="exportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'exportHelp'"
                :placement="'right'"
                title="Export homework Score to Result"
                triggers="hover focus"
                :content="'Export Participant homework score to Result'">
            </b-popover>
        </template>
        <ExportScore :my_modal="this.$bvModal" :currentexamined="currenthomework" :homeworkTotalMark="total_mark" :homeworkTitle="currenthomework.title" />    
        <!-- :homeworkTotalMark="totalMark" :homeworkTitle="homeworkData.title" -->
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
import ExportScore from './ExportScore';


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
    ExportScore,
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
      console.log(this.currenthomework);
    },
  },
  mounted : function(){
  },   
};
</script>
<style scoped>

</style>
