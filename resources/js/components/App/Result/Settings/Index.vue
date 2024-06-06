<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Result Setup</li>
        </ol>
      </nav>

      <div v-if="setup == 'set'">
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
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-tools icon-gradient bg-primary"></i>Grade Settings &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="Grade Settings"
                  triggers="hover focus"
                  :content="'Set the score range with the appropriate grade and remarks.Kindly note that whatever is set here is what will appear on the students result.'">
              </b-popover> 
                 
            </div>
            <div class="card-body shadow-none"> 
                          
              <div class="row">
                  <div class="col-md-1"></div>
                  <div class="col-md-10">   
                    <GradeSetup></GradeSetup>                                
                  </div>
                  <div class="col-md-1"></div>
              </div>      
            </div>
          </div> 
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab2'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-display1 icon-gradient bg-primary"></i>Result Templates &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="RESULT LAYOUTS"
                  triggers="hover focus"
                  :content="'Here allow you to choose your own preference of result layout by clicking it.'">
              </b-popover>         
            </div>
            <div class="card-body">        
              <div class="row">
                  <div class="col-md-12"> 
                    <ResultTemplate :value="value"/>                                 
                  </div>
              </div>      
            </div>
          </div> 
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab3'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-primary"></i>Marks Configuration  &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="MARKS CONFIGURATION"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>        
            </div>
            <div class="card-body">        
              <div class="row">
                  <div class="col-md-12"> 
                    <Marks/>                                 
                  </div>
              </div>      
            </div>
          </div> 
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab4'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-primary"></i>Affective & Psychomotor Domain Settings  &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="AFFECTIVE & PSYCHOMOTOR DOMAIN"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>        
            </div>
            <div class="card-body">        
              <div class="row">
                  <div class="col-md-12"> 
                    <APDomain/>                                 
                  </div>
              </div>      
            </div>
          </div> 
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab5'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-primary"></i>Comment Nomenclature &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="Comment Nomenclature"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>        
            </div>
            <div class="card-body">        
              <!-- <div class="row"> -->
                  <div class="col-md-12"> 
                    <CommentNomenclature/>                                 
                  </div>
              <!-- </div>       -->
            </div>
          </div> 
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab6'">
          <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-primary"></i>Promotion Settings &nbsp; <b-badge href="#" variant="primary" id="promotion" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'promotion'"
                  :placement="'right'"
                  title="Promotion Settings"
                  triggers="hover focus"
                  :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'">
              </b-popover>        
            </div>
            <div class="card-body">        
              <!-- <div class="row"> -->
                  <div class="col-md-12"> 
                    <promotion/>                                 
                  </div>
              <!-- </div>       -->
            </div>
          </div> 
        </div>

      </div>

      <div v-if="setup == 'not set'">
        <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">        
              <div class="row">
                  <div class="col-md-12"> 
                      <div class="alert alert-warning">
                        <p>Result is not configured yet for this school, click the <b>Sync Configuration</b> button below to synchronize result configurations</p>
                        <button class="btn btn-primary" @click="syncConfig">Sync Configuration</button>
                      </div>                              
                  </div>
              </div>      
            </div>
          </div> 
        </div>
      <!-- </div> -->

   </div>
 </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import GradeSetup from "./Grade/GradeSetup";
import Marks from "./Marks/MarksConfiguration";
import APDomain from "./APDomain/Index.vue";
import ResultTemplate from "./ResultTemplates.vue";
import MarkConfiguration from "./Marks/ConfigureMark";
import CommentNomenclature from "./CommentNomenclature/Index";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import promotion from "./Promotion/Promotion"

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
    title: '<i class="badge badge-pill badge-primary">1</i>  Grade Settings',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Result Templates',
    value: 'tab2',
    disabled: false,
  },
   {
    title: '<i class="badge badge-pill badge-primary">3</i>  Marks Configuration',
    value: 'tab3',
    disabled: false,
  },
   {
    title: '<i class="badge badge-pill badge-primary">4</i>  Affective & Psychomotor Domain',
    value: 'tab4',
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">5</i>  Comment Nomenclature',
    value: 'tab5',
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">6</i>  Promotion Settings',
    value: 'tab6',
    disabled: false,
  },
  ];

export default {
  props: {

  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    GradeSetup,
    Marks,
    ResultTemplate,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Tabs,
    "marks-configuration": MarkConfiguration,
    APDomain,
    CommentNomenclature,
    promotion,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return { 
    heading: "Result Setup ",
    subheading:
      "Manage Result Setup",
    icon: "vsm-icon pe-7s-tools",
    currentTab: 'tab1',    
    loading: false,
    subschid: this.$cookies.get("current_sub_school"),
    tabs: TABS,
    currentTab: 'tab1',
    value:Boolean,
    setup:String
  }},

  methods: {
    getData(data){
            if(data == true){
              this.loading =true;
              // this.loading =false;

            }else{
              this.loading = false;
            }
        },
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
        if(tab == '4'){
            this.currentTab = newTab; 
          } 
        if(tab == '5'){
            this.currentTab = newTab; 
          }
        if(tab == '6'){
            this.currentTab = newTab; 
          }  
        
        },
    checkSetup(){
      this.loading = true;
        axios
        .get("/result/admin/setup/check_setup")
        .then((res) => {
          this.setup = res.data;
        //  console.log(this.setup)
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    syncConfig (){
      this.loading = true;
        axios({
          method: 'get',
          url: this.$route("result.admin.setup.sync_setup"),        
        })   
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.loading  = false;
          this.checkSetup();
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch configuration data", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },

  created(){
    this.checkSetup();
  },  
  mounted(){

  } 
};
</script>
<style scoped>

</style>
