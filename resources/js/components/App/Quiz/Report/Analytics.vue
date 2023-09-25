<template>
  <transition name="fade" mode="out-in">
    <div>  
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />    
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('quiz')">Quiz</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('quiz.admin.library')">Quiz Bank</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Analytics </li>
        </ol>
        </nav>  
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <i class="header-icon pe-7s-graph1 icon-gradient bg-plum-plate"></i>{{quizData[0].title}} Performance Analytics  
          </div>
          <div class="card-body">            
            <div class="row">
              <div class="col-12 col-md-9">
                <b-card title="Bar-Chart View" class="main-card mb-3">
                  <bar :classDistribution="distribution"/>
                </b-card>
              </div>
               <div class="col-12 col-md-3 card pt-2">
                    <h5 class="mb-3 mt-2">Analysis Table</h5>
                    <div class="row">
                        <div class="col-md-12">
                          <div class="col-md-9 col-12 float-right">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Choose a Range</span>
                                </div>
                                <select class="custom-select form-control" v-model="filter.score_range" >
                                    <option v-for="range in ranges" :key="range" :value="range">{{range}}</option> 
                                </select>
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="scroll-area-lg">
                      <table class="table table-sm  table-bordered table-hover mt-4">
                          <thead>
                              <tr>
                                  <td>Score Range</td>
                                  <td> No. of Participants</td>
                                  <td> Cummulative Score</td>
                              </tr>
                          </thead>
                          <tbody>
                          <tr v-for="(dist) in distribution.range_array" :key="dist.range">
                              <td>{{dist.range}}</td>
                              <td>{{dist.range_count}}</td>
                              <td>{{dist.cummulative}}</td>
                          </tr>                     
                          </tbody>
                      </table> 
                    </div>                                                    
                </div> 
            </div>
          </div>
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
import Trend from "vuetrend";
import bar from './Bar'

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
    quizData: Array
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    bar,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Quiz Analytics ",
    subheading:"",
    loading: false,
    icon: "vsm-icon pe-7s-graph1",
    currentTab: 'tab1',  
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    SSLoading: false,
    subschid: this.$cookies.get("current_sub_school"),
    ranges: [1, 5],
    filter: {
      score_range: Number,
      quizId: this.quizData[0].quiz_id
    },
    distribution: {},
  }},

  methods: {
    getQuizAnalyticScore(filters = null, url = false){
      this.loading = true;
      let uri = url ? url : this.$route("quiz.analytics.get_score");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.distribution = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        })
    },
  },
  mounted : function(){
    this.filter.score_range = 1;
  },   
  watch: {
    'filter.score_range':function(){
      this.getQuizAnalyticScore(this.filter);
    }
  }
};
</script>
<style scoped>

</style>
