<template>
  <transition name="fade" mode="out-in">
    <div>  
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />    
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
          <li v-if="componentName == 'uploads'" class="breadcrumb-item"><inertia-link :href="$route('result.admin.upload')">Uploads</inertia-link></li>
          <li v-if="componentName == 'consider-result'" class="breadcrumb-item"><inertia-link :href="$route('result.admin.consideration')">Consider Result</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Result Analytics</li>
        </ol>
        </nav>  
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <i class="header-icon pe-7s-graph1 icon-gradient bg-plum-plate"></i>
              {{results[0].subject_name + ' (' + results[0].class_name + ' ' + results[0].arm_name + ')'}} Performance Analytics  
          </div>
          <div class="card-body">            
            <div class="row">
              <div class="col-12 col-md-9">
                <b-card title="Bar-Chart View" class="main-card mb-3">
                  <Bar :classDistribution="distribution"/>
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
                                  <td width="30%">Score Range</td>
                                  <td> No. of Participants</td>
                                  <td> Cummulative Score</td>
                              </tr>
                          </thead>
                          <tbody>
                          <tr v-for="(dist) in distribution.range_array" :key="dist.range">
                              <td>{{dist.range}}</td>
                              <td><a href="#" @click="$bvModal.show('show-participants'); setCurrentRange(dist)">{{dist.range_count}}</a></td>
                              <td><a href="#" @click="$bvModal.show('show-participants'); setCurrentCum(dist)">{{dist.cummulative}}</a></td>
                          </tr>                   
                          </tbody>
                      </table> 
                    </div>                                                    
                </div> 
            </div>
          </div>
        </div>


      <b-modal size="lg" id="show-participants" hide-footer title="View Participants">
        <show-participants 
          :currentDistribution="currentDistribution"
          :resultData="results[0].result" 
          :my_modal="this.$bvModal"/>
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
import Bar from '@/components/App/Quiz/Report/Bar';
import ParticipantDetails from '@/components/App/Result/View/ParticipantDetails'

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
    results: Array,
    componentName: String
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Bar,
    "show-participants": ParticipantDetails
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result Analytics ",
    subheading:"",
    loading: false,
    icon: "vsm-icon pe-7s-graph1",
    ranges: [5, 10],
    filter: {
      score_range: Number,
      resultData: this.results[0].result
    },
    distribution: {},
    currentDistribution: {},
    currentCummulative: {}
  }},

  methods: {
    getQuizAnalyticScore(filters = null, url = false){
      this.loading = true;
      let uri = url ? url : this.$route("result.admin.report.analytics.report_data");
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
    setCurrentRange(data){
      this.currentDistribution = data;
    },
    setCurrentCum(dist){
      eventBus.$emit('cummulative', dist)
    }
  },
  mounted : function(){
    this.filter.score_range = 5;
    eventBus.$on('cummulative', (data) => {
      data.low_interval = 0;
      this.currentDistribution = data;
    })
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
