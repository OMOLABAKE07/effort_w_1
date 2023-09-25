<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">

        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
               Placement Registration for Primary 6  students
              </div>
            </div>
            <div class="card-body" v-if="placementEligibility &&apply_status">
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
            <div class="col-md-12" v-if="currentTab === 'tab1' && apply_status">
              <b-card class="" no-body>          
                <template v-slot:title>Placed <b-badge href="#" variant="info" id="placed" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover 
                :target="'schools'"
                :placement="'right'"
                title="Schools Help"
                triggers="hover focus"
                :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
                </b-popover>
                    <Place :placement_admission_details="placement_admission_details" v-if="placementEligibility&&sessionActive.id" :session="session" :sessionActive="sessionActive" />
              </b-card>
            </div>
            <div class="col-md-12" v-if="currentTab === 'tab2' && apply_status">
              <b-card class="" no-body>          
                <template v-slot:title>UnPlaced <b-badge href="#" variant="info" id="placed" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover 
                :target="'schools'"
                :placement="'right'"
                title="Schools Help"
                triggers="hover focus"
                :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
                </b-popover>
                    <UnPlace :placement_admission_details="placement_admission_details" v-if="placementEligibility&&sessionActive.id" :session="session" :sessionActive="sessionActive" />
              </b-card>
             
            </div>
            <div class="card-body">
              <div v-if="placementEligibility==false" class="alert alert-info">
                 <p>Your school is not eligible for placement</p>
               </div>
                <div v-if="apply_status==false" class="alert alert-info">
                 <p>Placement admission is not active for this session</p>
               </div>

            </div>
          </div>
        </div>
      </div>
    </transition>
   

  </div>
</template>

<script>
import Main from '@/AppLayouts/Wrappers/baseLayout'
import PageTitle from '@/AppLayouts/Components/PageTitle.vue'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import Place from "./place/index"
import UnPlace from "./unplace/index"

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import Tabs from 'vue-tabs-with-active-line';

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)
const TABS = [{
    title: '<span style="color:black !important"><i class="badge badge-pill badge-primary">1</i>  Place Student.</span>',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<span style="color:black !important"><i class="badge badge-pill badge-primary">2</i>  Placement List.</span>',
    value: 'tab2',
    disabled: false,
  }];
export default {
  components: {
    PageTitle,
    Pagination,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading,Tabs,Place,UnPlace
  },
  props:['migrate','prev_ses_term'],
  data() {
    return {
      heading: 'Placement',
      subheading: '.',
      icon: 'pe-7s-user icon-gradient bg-tempting-azure',
      all_students: {data:[]},
      current: {},
      filters: {},
      currentTab: 'tab2',
       tabs: TABS,
      lgas: {},
      analyticsLoading: false,
      loading: false,
      session_term:[],
      currentLink:'',
      lgas:[],
      session:[],
      sessionActive:{},
      placementEligibility:true,
      schoolcode:'',
      apply_status:false,
      placement_admission_details:{},
      apply_status:false,
    }
  },
  methods: {
    
    handleClick(newTab) {
      var tab = newTab.replace('tab', '')
      if(tab == '1'){
          this.currentTab = newTab;       
      }  
      if(tab == '2'){
        this.currentTab = newTab; 
      } 
    },
    
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink =k;
    },
    getAllSession(){
      this.loading = true;
      axios
      .get("/session")
      .then((res) => {
        this.session = res.data;
      })
      .catch((err) => {
        this.$swal("Error", "Error", "error");
      })
      .finally(() => {
        this.loading = false;
      });
    },
    getActiveSession(){
      this.loading = true;
      axios
      .get("/session/active")
      .then((res) => {
        this.sessionActive= res.data;
      })
      .catch((err) => {
        this.$swal("Error", "Error", "error");
      })
      .finally(() => {
        this.loading = false;
      });
    },
    checkEligibility(){
      this.loading = true;
      axios
      .post(this.getOgseraUrl('/api/edutams/placement/eligible_for_placement/'+this.schoolcode))
      .then((res) => {
        if(res.data.approval_status =='eligible') {
          this.placementEligibility=true;
        } else {
          this.placementEligibility=false;

        }
      })
      .catch((err) => {
        this.$swal("Error", "Error", "error");
      })
      .finally(() => {
        this.loading = false;
      });
    },
    checkForOpenPlacementAdmission()
    {
      axios
      .get(this.getOgseraUrl(`/api/edutams/placement/check_placement_admission/${this.schoolcode}`))
      .then((res) => {
        this.admission_session_record = res.data
        
        if(res.data == null) return this.apply_status=false;

        if(res.data.status=="active" && res.data.apply_status=="active") {
          this.checkEligibility()
          localStorage.setItem("admd", JSON.stringify({id: res.data.session_id,name: res.data.session.session_name }))
          this.placement_admission_details=res.data;
          return  this.apply_status=true
        }
      })
      .catch((err) => {
        this.$swal("Error", "Error", "error");
      })
      .finally(() => {
        this.loading = false;
      });
    }


  },
  computed: {},
  mounted() {
    this.getAllSession();
    this.getActiveSession();
    axios
    .get('/dashboard/admin/subSchool')
    .then((res) => {
      this.schoolcode = res.data.school_state_code ?? this.$page.tenant.school_code;
      this.checkForOpenPlacementAdmission()
    })

    
  },
  layout: (h, page) => h(Main, [page]),
}
</script>
