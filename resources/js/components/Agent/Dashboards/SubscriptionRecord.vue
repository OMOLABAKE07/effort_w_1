<template>
    <div>
        <b-row>
            <div>
                <div class="row mb-4 mt-3">
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessionId" @change="reload()">
                                <option value="">-- Select Session --</option>
                                <option v-for="ses in sessions" :key="ses.id" :value="ses.id">{{ses.sesname}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.termId" @change="reload()">
                                <option value="">-- Select Term -- </option>
                                <option v-for="ter in terms" :key="ter.id" :value="ter.id">{{ter.term_name}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="float-right">
                            <inertia-link
                              :href="
                                $route('agent.subscription-transaction-details')
                                "
                              method="get"
                              class="btn btn-success"
                              >View Transaction Details</inertia-link
                            >
                        </div>
                    </div>
                </div>
              <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
              <div class="row">
                <div class="col-md-4" v-for="(pl, index) in firstSub" :key="index">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title"  >
                                  <span class="text-primary"> <small> {{pl.name}}</small></span> <br>
                                  <span class="text-dark">{{pl.data.students_limit}} Student's Limit</span>
                                </div>

                                <!-- Subscription Analytics for Basic -->
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-if="pl.name == 'Basic' && pl.data.students_limit == '0 - 99'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.primaryBasic}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.juniorBasic}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.seniorBasic}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.combinedBasic}}</span></span>  
                                </div>

                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic' && pl.data.students_limit == '100 - 199'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.primaryBasic}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.juniorBasic}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.seniorBasic}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.combinedBasic}}</span></span>  
                                </div>

                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic' && pl.data.students_limit == '200 and above'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.primaryBasic}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.juniorBasic}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.seniorBasic}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.combinedBasic}}</span></span>  
                                </div>

                   <!---------------------=====================================  Subscription Analytics for Basic +    =============================================-->
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic +' && pl.data.students_limit == '0 - 99'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.primaryBasicp}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.juniorBasicp}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.seniorBasicp}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.combinedBasicp}}</span></span>  
                                </div>

                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic +' && pl.data.students_limit == '100 - 199'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.primaryBasicp}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.juniorBasicp}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.seniorBasicp}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.combinedBasicp}}</span></span>  
                                </div>

                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic +' && pl.data.students_limit == '200 and above'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.primaryBasicp}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.juniorBasicp}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.seniorBasicp}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.combinedBasicp}}</span></span>  
                                </div>

                                <!-- =======================================Subscription Analytics for Basic ++ ==============================================-->
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic ++' && pl.data.students_limit == '0 - 99'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.primaryBasicpp}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.juniorBasicpp}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.seniorBasicpp}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{firstSubCount.sub_records.combinedBasicpp}}</span></span>  
                                </div>

                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic ++' && pl.data.students_limit == '100 - 199'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.primaryBasicpp}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.juniorBasicpp}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.seniorBasicpp}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{secondSubCount.sub_records.combinedBasicpp}}</span></span>  
                                </div>

                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black" v-else-if="pl.name == 'Basic ++' && pl.data.students_limit == '200 and above'">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.primaryBasicpp}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.juniorBasicpp}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.seniorBasicpp}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{thirdSubCount.sub_records.combinedBasicpp}}</span></span>  
                                </div>

                                
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Basic + <small>(< 100)</small></span>
                                  <span class="widget-numbers text-dark">{{firstSubCount.totalBasicp}}</span>
                                </div>
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.primaryBasicp > 0) ? firstSubCount.primaryBasicp  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.juniorBasicp > 0) ? firstSubCount.juniorBasicp :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.seniorBasicp > 0) ? firstSubCount.seniorBasicp :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.combinedBasicp > 0) ? firstSubCount.combinedBasicp :0}}</span></span>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Basic ++ <small>(< 100)</small></span>
                                  <span class="widget-numbers text-dark">{{firstSubCount.totalBasicpp}}</span>
                                </div>
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.primaryBasicpp > 0) ? firstSubCount.primaryBasicpp  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.juniorBasicpp > 0) ? firstSubCount.juniorBasicpp :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.seniorBasicpp > 0) ? firstSubCount.seniorBasicpp :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(firstSubCount.combinedBasicpp > 0) ? firstSubCount.combinedBasicpp :0}}</span></span>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">  
                              <div class="widget-title">
                                <span class="text-primary">Basic <small>(< 200)</small></span>
                                <span class="widget-numbers text-dark">{{secondSub.totalBasic}}</span>
                              </div>
                              <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-righ text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.primaryBasic > 0) ? secondSub.primaryBasic  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.juniorBasic > 0) ? secondSub.juniorBasic :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.seniorBasic > 0) ? secondSub.seniorBasic :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.combinedBasic > 0) ? secondSub.combinedBasic :0}}</span></span>   
                              </div>  
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Basic + <small>(< 200)</small></span>
                                  <span class="widget-numbers text-dark">{{secondSub.totalBasicp}}</span>
                                </div> 
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.primaryBasicp > 0) ? secondSub.primaryBasicp  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.juniorBasicp > 0) ? secondSub.juniorBasicp :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.seniorBasicp > 0) ? secondSub.seniorBasicp :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.combinedBasicp > 0) ? secondSub.combinedBasicp :0}}</span></span>    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Basic ++ <small>(< 200)</small></span>
                                  <span class="widget-numbers text-dark">{{secondSub.totalBasicpp}}</span>
                                </div> 
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.primaryBasicpp > 0) ? secondSub.primaryBasicpp  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.juniorBasicpp > 0) ? secondSub.juniorBasicpp :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.seniorBasicpp > 0) ? secondSub.seniorBasicpp :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(secondSub.combinedBasicpp> 0) ? secondSub.combinedBasicpp :0}}</span></span>     
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">  
                              <div class="widget-title">
                                <span class="text-primary">Basic <small>(200 >)</small></span>
                                <span class="widget-numbers text-dark">{{thirdSub.totalBasic}}</span>
                              </div>
                              <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.primaryBasic > 0) ? thirdSub.primaryBasic  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.juniorBasic > 0) ? thirdSub.juniorBasic :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.seniorBasic > 0) ? thirdSub.seniorBasic :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.combinedBasic > 0) ? thirdSub.combinedBasic :0}}</span></span>   
                              </div>  
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Basic + <small>(200 >)</small></span>
                                  <span class="widget-numbers text-dark">{{thirdSub.totalBasicp}}</span>
                                </div> 
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.primaryBasicp > 0) ? thirdSub.primaryBasicp   :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.juniorBasicp  > 0) ? thirdSub.juniorBasicp  :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.seniorBasicp  > 0) ? thirdSub.seniorBasicp  :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.combinedBasicp  > 0) ? thirdSub.combinedBasicp  :0}}</span></span>   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Basic ++ <small>(200 >)</small></span>
                                  <span class="widget-numbers text-dark">{{thirdSub.totalBasicpp}}</span>
                                </div> 
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.primaryBasicpp > 0) ? thirdSub.primaryBasicpp  :0}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.juniorBasicpp  > 0) ? thirdSub.juniorBasicpp  :0}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.seniorBasicpp  > 0) ? thirdSub.seniorBasicpp  :0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(thirdSub.combinedBasicpp  > 0) ? thirdSub.combinedBasicpp :0}}</span></span> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                
              </div>

            </div>
       </b-row>
    </div>
</template>

<script>

  import VuePerfectScrollbar from 'vue-perfect-scrollbar';
  import SchoolInfo from './Area'
  import Trend from 'vuetrend'
  import Tabs from 'vue-tabs-with-active-line';
  import Spinner from 'vue-spinkit'
  import VueElementLoading from 'vue-element-loading'
  import {library} from '@fortawesome/fontawesome-svg-core'
    import {
        faTrashAlt,
        faAngleDown,
        faAngleUp,
        faDotCircle,
        faArrowLeft,
    } from '@fortawesome/free-solid-svg-icons'
    import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'

    library.add(
        faTrashAlt,
        faAngleDown,
        faAngleUp,
        faDotCircle,
        faArrowLeft,
    );

  export default {
    components: {
      Spinner,
      VueElementLoading,
      VuePerfectScrollbar,
      'font-awesome-icon': FontAwesomeIcon,
      'trend': Trend,
    },
    props : {
      sessions:{},
      terms:{},
    },

    data: () => ({
      filter: {
        sessionId: '',
        termId: ''
      },
      firstSub:{},
      firstSubCount: {},
      secondSubCount: {},
      thirdSubCount:{},
      loading:false
    }),

   filters: {
      toNumber(value) {
        return Number(value).toLocaleString();
      },
    },
    methods: {
      async getFirstSubscriptionRec(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.subscription-limit-record");
        let data = {value: "100 - 199"} 
        await axios.post(uri, { filters: filters , data: data})
        .then(res=>{
          this.firstSub = res.data.tenant.map(item => {
            return {
              data: JSON.parse(item.data),
              description: item.description,
              id: item.id,
              name: item.name,
              price: item.price,
              status: item.status,
              created_at: item.created_at,
              updated_at: item.updated_at,
            }
          })
          this.firstSubCount = res.data
          
          this.loading = false
        }).catch(err=>{
            this.loading = false
        })
      },
      async getSecondSubscriptionRec(filters = null, url = false){
          this.loading = true;
       let uri = url ? url : this.$route("agent.subscription-limit-record");
        let data = {value: "100 - 199"}
        await axios.post(uri, { filters: filters , data: data})
        .then(res=>{
          this.secondSubCount = res.data

          this.loading = false
        }).catch(err=>{
            this.loading = false  
        })
      },
      async getThirdSubscriptionRec(filters = null, url = false){
          this.loading = true
        let uri = url ? url : this.$route("agent.subscription-limit-record");
        let data = {value: "200 and above"}
        await axios.post(uri, { filters: filters , data: data})
        .then(res=>{
          this.thirdSubCount = res.data

          this.loading = false
        }).catch(err=>{
            this.loading = false
        })
      },
      reload(){
        this.getFirstSubscriptionRec(this.filter);
        this.getSecondSubscriptionRec(this.filter);
        this.getThirdSubscriptionRec(this.filter);
      }
    },
    mounted() {
      this.reload();
    },
   beforeCreate(){
      axios
        .get(this.$route('agent.terms'))
        .then((res) => {
            this.filter.termId = res.data[0].id;
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });

      axios
        .get(this.$route('agent.get_sessions'))
        .then((res) => {
            this.filter.sessionId = res.data[0].id;
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });
    },
}
</script>
<style scoped>
  .widget-chart {
    text-align: center;
    padding: 1.5rem !important;
    position: relative;
  }
  .widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
  }

  .widget-chart2 .widget-chart-flex .widget-title{
    font-size: 1.25rem !important;
  }

  .widget-chart2 .widget-chart-flex .widget-subtitle{
    font-size: 1.0rem !important;
    line-height: 1.75;
  }  

  .widget-chart .widget-numbers {
    font-weight: 700 !important;
    font-size: 2.5rem !important;
    display: block;
    line-height: 1;
    margin: 1rem auto;
  }
</style>  
