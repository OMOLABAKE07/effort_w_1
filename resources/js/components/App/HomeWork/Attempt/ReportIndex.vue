<template>
 <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework')">Homework</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Homework Report </li>
        </ol>
    </nav>
    <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
       <div class="card-body">
           <div class="row text-center mb-4 mt-4 mb-2">
                <div class="col-md-12">
                    <img :src="'/images/checkmark.png'" style="width:70px; border-radius:10%" class="mb-2">
                    <h4>Congratulations, you have done your <span style="text-transform: capitalize">{{homeworkData.title}} </span> homework!</h4>
                    <p class="text-warning" v-if="homeworkData.view_report == 'no'">Report not enabled for this Homework</p>
                    <div class="mt-3">
                        <button type="button" v-if="homeworkData.view_report == 'yes'" @click="$bvModal.show('scoreBreakdown')" class="btn btn-alternate mr-2">View Report</button>
                        <button type="button" class="btn btn-success" @click=" $bvModal.show('rate-homework')">Rate Homework</button>
                    </div>
                </div>
            </div>         
       </div>
       <div class="d-block text-right card-footer">
            <button class="btn btn-focus btn-lg float-right" @click="back"><i class="fa fa-undo mr-2"></i>Return</button> 
       </div>
    </div>

     <!-- Homework Report Modal  -->
    <b-modal id="scoreBreakdown" size="xl" hide-footer>
        <template v-slot:modal-title>
           {{homeworkData.title}} report<b-badge href="#" variant="info" id="homeworkReportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'homeworkReportHelp'"
                :placement="'right'"
                title="Homework Report"
                triggers="hover focus"
                :content="'Here a detailed breakdown of the Homework questions and answers is presented'">
            </b-popover>
        </template>
        <StudentScoreBreakdown :my_modal="this.$bvModal" :currentexamined="examinedData[0]" :questioncount="questionCount" :totalMark="totalMark" :homeworkData="homeworkData"/>
        
    </b-modal>  
    <!-- rate Homework modal  -->
        <b-modal id="rate-homework" hide-footer size="sm">
          <template v-slot:modal-title>
            Rate homework
            <b-badge href="#" variant="info" id="ratehomework" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'ratehomework'"
            :placement="'right'"
            title="Rate Homework"
            triggers="hover focus"
            :content="'users can rate Homework.'"
          ></b-popover>
            <rateHomework :my_modal="this.$bvModal" :current_homework="homeworkData"/>
        </b-modal>    
 </div>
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
import Vue from "vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import rateHomework from '@/components/App/HomeWork/HomeworkList/RateHomework';
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import StudentScoreBreakdown from '../Report/StudentScoreBreakdown.vue';
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
  props: {
    homeworkData: Object, 
    examinedData: Array, 
    questionCount: Number,
    totalMark: Number,
  },
  components: {
    VueElementLoading,  
    PageTitle,
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    StudentScoreBreakdown,
    rateHomework,
  },
layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Homework Success Page" 
    };
  },
  data () {
    return {
    heading: "Homework Report",
    subheading:"View Homework Report",
    icon: "pe-7s-note2 icon-gradient bg-happy-fisher",   
    loading:false,
  }},
  methods: {
    back(){
      this.$inertia.visit("/homework/homework-list");
    },
  },
  created() {
  },
  mounted: function () {
    // console.log(this.examinedData) 
  },

}
</script>