<template>
  <div>
    <page-title :heading=heading :subheading=subheading :icon=icon></page-title>
    <tabs
      :tabs="tabs"
      :currentTab="currentTab"
      :wrapper-class="'body-tabs shadow-tabs'"
      :tab-class="'tab-item'"
      :tab-active-class="'tab-item-active'"
      :line-class="'tab-item-line'"
      @onClick="handleClick"
    />
    <div class="content">
        <div v-if="currentTab === 'tab1'">
          <b-row>
            <div>
              <SchoolInfo :sessions="sessions" :terms="terms" @sesterm="getSessionTermData($event) " @getDistributionData="getDistributionInfo($event)"/>
              <div class="divider mt-0" style="margin-bottom: 30px;"></div>
              <b-row>
                <b-col lg="12">
                  <div class="row">
                    <b-col md="6">
                      <VueElementLoading :active="schoolLoading" spinner="line-scale" color="var(--primary)"/>
                      <b-card  class="main-card mb-3">
                        <div class="card-header mb-2 " style="height: 1.6rem; padding-left: 0; border-bottom: none;">
                          <div class="card-title mr-3">School Distributions</div>
                            <div class="row">
                              <div class="col-6 col-md-6">
                                <select  class="form-control custom-select" v-model="state_id" >
                                  <option value="">-- Select State--</option>
                                  <option :value="state.state_id" v-for="(state, index) in uniqueState" :key="index">{{state.stname}}</option>
                                </select>
                              </div>
                              <div class="col-6 col-md-6">
                                <select  class="form-control custom-select" v-model="division" @change="getLgaSchool(state_id, division)">
                                  <option value="">-- Select School Division --</option>
                                  <span>Primary Sch.:<span class="ml-3 text-right" style="color: #b2fc21; font-weight:500; font-size: 16px">0</span></span><br>
                                  <option value="1">Primary</option>
                                  <option value="2">Junior</option>
                                  <option value="3">Senior</option>
                                  <option value="4">Combined</option>
                                </select>
                              </div>
                            </div>
                        </div>
                        <areaeg :lineChartData="line_chart_data"></areaeg>
                      </b-card>
                    </b-col>
                    <b-col md="6">
                       <VueElementLoading :active="userLoading" spinner="line-scale" color="var(--primary)"/>
                      <b-card class="main-card mb-3">
                        <div class="card-header mb-2" style="height: 1.6rem; padding-left: 0; border-bottom: none;">
                          <div class="card-title mr-3">User Distributions</div>
                          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                            <div class="row">
                              <div class="col-6 col-md-6">
                                <select  class="form-control custom-select" v-model="user_state_id" >
                                  <option value="">-- Select State--</option>
                                  <option :value="state.state_id" v-for="(state, index) in uniqueState" :key="index">{{state.stname}}</option>
                                </select>
                              </div>
                              <div class="col-6 col-md-6">
                                <select  class="form-control custom-select" v-model="division" @change="getLgaUser(user_state_id, division)" >
                                  <option value="">-- Select User Distribution --</option>
                                  <span>Primary Sch.:<span class="ml-3 text-right" style="color: #b2fc21; font-weight:500; font-size: 16px">0</span></span><br>
                                  <option value="Student">Student</option>
                                  <option value="Staff">Staff</option>
                                  <option value="Parent">Parent</option>
                                  <option value="Administrator">Administrator</option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                        <bar :chartData="chart_data"></bar>
                      </b-card>
                    </b-col>
                  </div>
                </b-col>
              </b-row>
              <div class="divider mt-0" style="margin-bottom: 30px;"></div>
              <b-col lg="12" v-if="$page.auth.user.access_level == 1">
                <b-card class="main-card shadow-lg mb-2">
                    <VueElementLoading :active="monthlyAnaLoading" spinner="line-scale" color="var(--primary)"/>
                    <div class="d-flex mb-5 align-items-center">
                      <h4 class="mb-0 card-title">Analytic Distribution by Month</h4>
                      <span class="ml-auto">
                        <div class="row">
                          <div class="col-md-12 text-right">
                            <select  class="form-control custom-select w-50" v-model="selected_year">
                              <option value="">-- Select Year--</option>
                              <option v-for="(year, i) in yearsArray" :key="i" :value="year">{{year}}</option>
                            </select>
                          </div>
                        </div>
                      </span>
                    </div>
                    <div v-if="monthly_analytics != ''">
                      <SchoolAnalyticsChart :monthlyAnalytics="monthly_analytics" :key="renderKey"/>
                    </div>
                  </b-card>
              </b-col>
            </div>
          </b-row>
        </div> 
     
      <div v-if="currentTab === 'tab2'">
        <div v-if="$page.auth.user.access_level == 1">
          <subscription-record :sessions="sessions" :terms="terms"/>
        </div>
        <div class="alert alert-warning text-center p-3 my-5">
          <h4>You do not have the permission to view this content</h4>
        </div>
      </div>

    </div>
  </div>
</template>

<script>

  import Main from "@/AgentLayouts/Wrappers/baseLayout";
  import PageTitle from "@/AgentLayouts/Components/PageTitle";
  import chart1 from './Management/chart1';
  import VuePerfectScrollbar from 'vue-perfect-scrollbar';
  import MixedExample from '../Charts/Apex/MixedExample'
  import polar from './Polar'
  import pie from './Pie'
  import bar from './Bar'
  import areaeg from './Area'
  import Trend from 'vuetrend'
  import Tabs from 'vue-tabs-with-active-line';
  import Spinner from 'vue-spinkit'
  import VueElementLoading from 'vue-element-loading'
  import {library} from '@fortawesome/fontawesome-svg-core'
  import SubscriptionRecord from './SubscriptionRecord.vue'
  import SchoolInfo from './SchoolInfo.vue'

  import {
        faTrashAlt,
        faAngleDown,
        faAngleUp,
        faDotCircle,
        faArrowLeft,
    } from '@fortawesome/free-solid-svg-icons'
    import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'
import SchoolAnalyticsChart from "./SchoolAnalyticsChart.vue";

    library.add(
        faTrashAlt,
        faAngleDown,
        faAngleUp,
        faDotCircle,
        faArrowLeft,
    );
  const TABS = [{
    title: 'Schools Analytics',
    value: 'tab1',
  }, {
    title: 'Subscription Analytics',
    value: 'tab2',
  }];

  export default {
    components: {
    PageTitle,
    Tabs,
    Spinner,
    VueElementLoading,
    VuePerfectScrollbar,
    'font-awesome-icon': FontAwesomeIcon,
    'trend': Trend,
    areaeg,
    chart1,
    MixedExample,
    pie,
    polar,
    bar,
    SubscriptionRecord,
    SchoolInfo,
    SchoolAnalyticsChart
},
    props : {
      schoolCount : {},
      studentDivision : {},
      teacherDivisionCode : {},
      administrators : Number,
      parent : Number,
      loggedUser : {},
    },
    layout: (h, page) => h(Main, [page]),
    data: () => ({
      heading: 'Dashboard',
      subheading: 'Analytics on schools in a single view.',
      icon: 'pe-7s-settings icon-gradient bg-amy-crisp',
      uniqueState : {},
      tenants : [],
      myLgaData : [],
      state_id : '',
      filteredTenants : [],
      lgas : [],
      lgaSchool : [],
      tabs: TABS,
      currentTab: 'tab1',
      division : '',
      user_state_id : '',
      show1: false,
      show2: false,
      show3: false,
      show4: false,
      male : [],
      female : [],
      chart_data: {},
      my_data: {},
      line_chart_data: {},
      schoolLoading : true,
      userLoading : true,
      monthlyAnaLoading: false,
      sessions:{},
      terms:{},
      filterData:null,
      filter: {
        userType: '',
        schoolType: '',
        sessionId: '',
        termId: ''
      },
      selected_year: '',
      yearsArray: [],
      monthly_analytics: '',
      firstSub: {},
      secondSub: {},
      thirdSub:{},
      renderKey: 0
    }),

    methods: {
      handleClick(newTab) {
        this.currentTab = newTab;
      },
      setYears() {
        let currentYear = new Date().getFullYear()
        let startYear = 2020
        while (startYear <= currentYear) {
          this.yearsArray.push(startYear++)
        };
        this.selected_year = currentYear
      },

      updateLineChart(state_id, division=null, data=null){
          let data_1 = [];
          // this.myLgaData.forEach(e => {
          //     data_1[e.lganame] = 0
          // })
          
          axios.get('/agent/lgas/state/school_per_state/'+state_id+'/'+division, data)
          .then(res=>{
            this.tenants = Object.entries(res.data)

            for(var i = 0; i < this.tenants.length; i++){
              
                data_1[this.tenants[i][0]] = this.tenants[i][1]
            }

            this.line_chart_data = {
              data: Object.values(data_1),
              labels : this.lgaSchool
            }

          })
          //  console.log(data_1);
          // this.tenants.forEach(e => {
          //     data_1[e.lganame] += 1
          // })
                 
          
      },
      updateChart(state_id, lga=null, utype=null, data=null) {
          if(state_id){
            axios.get('/agent/lgas/state/student_per_state/'+state_id+'/'+utype+'?data='+JSON.stringify(data))
            .then(res=>{
              var users = Object.values(res.data);
              
              this.male = [];
              this.female = [];
              users.forEach(element => {
                this.male.push(element.male)
                this.female.push(element.female)
              });
               this.chart_data = {
                data1: this.male,
                data2: this.female,
                labels : lga
              }
            })
          }
      },
      getLgaUser(state_id, utype=null){
        this.userLoading = true;
        this.chart_data = {}
        this.lgas = [];
        axios.get('/lgas/state/'+state_id)
        .then(res=>{
          this.myLgaData = res.data
          
          res.data.forEach(element => {
            this.lgas.push(element.lganame)
          });
          
          this.updateChart(state_id, this.lgas, utype, this.filterData)
           this.userLoading = false;
          }).catch(err=>{
            this.userLoading = false;
            
        })
      },
      getSessionTermData(data){
        this.my_data = data
        
        this.filterData = data
      },
      getMonthlyAnalyticData() {
        this.monthlyAnaLoading = true
        axios.post("/agent/monthly_analysis", {year: this.selected_year})
            .then(res => {
              this.monthly_analytics = res.data
              this.renderKey +=  1
            })
            .catch(err => {})
            .finally(() => this.monthlyAnaLoading = false)
      },
      getLgaSchool(state_id, division=null){
        this.schoolLoading = true;
        this.lgaSchool = [];
        axios.get('/lgas/state/'+state_id)
        .then(res=>{
          this.myLgaData = res.data
          res.data.forEach(element => {
            this.lgaSchool.push(element.lganame)
          });


          this.line_chart_data = {
            labels : this.lgaSchool
          }
          
          this.updateLineChart(state_id, division);
          this.schoolLoading = false;
        }).catch(err=>{
          this.schoolLoading = false;
        })
      },
      getSession(){
        // this.attendanceLoading = true;
        axios
        .get("/agent/sessions/")
        .then((res) => {
            this.sessions = res.data.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          // this.attendanceLoading = false;
        });
      },
      getTerm(){
        // this.attendanceLoading = true;
        axios
        .get("/agent/terms/")
        .then((res) => {
            this.terms = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          // this.attendanceLoading = false;
        });
      },

      filterTenants(state_id){
        this.filteredTenants = this.tenants.filter(element=>{
          return element.state_id == state_id;
        })
        
      },
     
      getAgentState(){
        axios.get("/agent/getUniqueState", this.my_data)
        .then(res=>{
          this.uniqueState = res.data.stateData;
          this.state_id = Object.values(res.data.stateData)[0].state_id;
          this.user_state_id = Object.values(res.data.stateData)[0].state_id;
          this.tenants = res.data.tenant;
        }).catch(err=>{ 

        })
      },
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
    mounted() {
      this.filter.userType = 'student';
      this.filter.schoolType = 'primary';
      this.getAgentState();
      this.getSession();
      this.getTerm();
      this.schoolLoading = true;
      this.userLoading = true;
      this.setYears()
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
    watch: {
      'user_state_id':function(){
        this.getLgaUser(this.user_state_id);
      },

      'state_id':function(){
        this.getLgaSchool(this.state_id);
      },

      'selected_year': function() {
        this.getMonthlyAnalyticData()
      }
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
