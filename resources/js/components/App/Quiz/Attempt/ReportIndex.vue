<template>
 <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('quiz')">Quiz</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Quiz Report </li>
        </ol>
    </nav>
    <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <!-- <div class="card-header">
            <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i> {{quiz.title}} Instructions  &nbsp; <b-badge href="#" variant="info" id="liveClass" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'liveClass'"
                :placement="'right'"
                title="Live Class"
                triggers="hover focus"
                :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
            </b-popover>
        </div> -->
       <div class="card-body">
            <!-- <div class="d-block text-right">
                <button class="btn btn-focus btn-lg float-right"><i class="fa fa-undo mr-2"></i>Return</button>
            </div> -->
           <div class="row text-center mb-4 mt-4 mb-2">
                <div class="col-md-12">
                    <img :src="'/images/checkmark.png'" style="width:70px; border-radius:10%" class="mb-2">
                    <h4>Congratulations, you have completed your <span style="text-transform: capitalize">{{quizData.title}} </span> quiz!</h4>
                    <p class="text-warning" v-if="quizData.view_report == 'no'">Report not enabled for this Quiz</p>
                    <div class="mt-3">
                        <button type="button" v-if="quizData.view_report == 'yes'" @click="$bvModal.show('scoreBreakdown')" class="btn btn-alternate mr-2">View Report</button>
                        <button type="button" class="btn btn-primary" @click=" $bvModal.show('rate-quiz')">Rate Quiz</button>
                    </div>
                </div>
            </div>   
            <div class="row" v-if="showReport == true">
                <div class="col-md-7 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn mt-1">
                                <button class="btn btn-light" @click="closeReportFunc"> 
                                    Close Report 
                                </button>          
                            </div>
                        </div>
                        <div class="card-body">
                            <StudentScoreBreakdown :my_modal="this.$bvModal" :currentexamined="examinedData[0]" :questioncount="questionCount"/>
                        </div>
                    </div>
                    
                </div>
            </div>      
       </div>
       <div class="d-block text-right card-footer">
            <button class="btn btn-focus btn-lg float-right" @click="back"><i class="fa fa-undo mr-2"></i>Return</button> 
       </div>
    </div>


     <!-- Quiz Report Modal  -->
    <b-modal id="scoreBreakdown" size="lg" hide-footer>
        <template v-slot:modal-title>
           {{quizData.title}} <b-badge href="#" variant="primary" id="quizReportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'quizReportHelp'"
                :placement="'right'"
                title="Quiz Report"
                triggers="hover focus"
                :content="'Here a detailed breakdown of the Quiz questions and answers is presented'">
            </b-popover>
        </template>

        <StudentScoreBreakdown :my_modal="this.$bvModal" :currentexamined="examinedData[0]" :questioncount="questionCount" :totalMark="totalMark"/>
        
    </b-modal>  
    <!-- rate quiz modal  -->
        <b-modal id="rate-quiz" hide-footer size="sm">
          <template v-slot:modal-title>
            Rate Quiz
            <b-badge href="#" variant="primary" id="ratequiz" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'ratequiz'"
            :placement="'right'"
            title="Rate Quiz"
            triggers="hover focus"
            :content="'Students and staff can rate Quiz.'"
          ></b-popover>
            <rateQuiz :my_modal="this.$bvModal" :current_quiz="quizData"/>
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
import rateQuiz from '@/components/App/Quiz/QuizList/RateQuiz';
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
    quizData: Object, 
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
    rateQuiz,
  },
layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "Wedu - Quiz Success Page" 
    };
  },
  data () {
    return {
    heading: "Quiz Report",
    subheading:"View Quiz Report",
    icon: "pe-7s-note2 icon-gradient bg-happy-fisher",   
    loading:false,
    showReport: false
  }},
  methods: {
    showReportFunc(){
        this.showReport = true;
    },
    closeReportFunc(){
        this.showReport = false;
    },
    back(){
      this.$inertia.visit("/quiz/quiz-list");
    },
    calculateTime(minutes, seconds){
        if(seconds >= 60){
            let min = parseInt(minutes);
            let sec = parseInt(seconds);
            let final_value = (sec / 60) + min;
            let time_to_string = final_value.toFixed(2);
            let time_array =time_to_string.split(".");
            return time_array[0] + ':' + time_array[1];
        }else{
            let time = minutes + ':' + seconds;
            return time;
        }
    }
  },
  created() {
  },
  mounted: function () {
    this.examinedData.forEach(examined => {
        if (examined.mname == null) {
            Object.assign(examined, {
            fullname: examined.lname + "  " + examined.fname,
            });
        } else {
            Object.assign(examined, {
            fullname:
                examined.lname + "  " + examined.fname + "  " + examined.mname,
            });
        }
        Object.assign(examined, { timeSpent: this.calculateTime(examined.minutes, examined.seconds)});
    }) 
  },

}
</script>