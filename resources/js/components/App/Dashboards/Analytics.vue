<template>
  <div id="app">
    <transition name="fade" mode="out-in">
      <div>
        <page-title
          :heading="heading"
          :subheading="subheading"
          :icon="icon"
        ></page-title>

        <VueElementLoading
          :active="Loading"
          spinner="line-scale"
          color="var(--primary)"
        />


        <AdminDashboard :user="user" v-if="userHasRole('admin')"/>
        <StudentDashboard v-if="userHasRole('student')"/>
        <ParentDashboard v-if="userHasRole('parent')"/>
        <BursaryDashboard v-if="userHasRole('bursar')"/>

        <!-- <div
          class="mb-3 card"
          v-if="userHasPermission('setup.academics.school.create')"
        >
          <div class="no-gutters row">
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card no-shadow rm-border bg-transparent widget-chart text-left"
              >
                <div class="icon-wrapper rounded-circle">
                  <div class="icon-wrapper-bg opacity-10 bg-warning"></div>
                  <i class="lnr-laptop-phone text-dark opacity-8"></i>
                </div>
                <div class="widget-chart-content">
                  <div class="widget-subheading">Staff</div>
                  <div class="widget-numbers" style="font-size: 20px">
                    {{ user.staff }}
                  </div>                  
                </div>
              </div>
              <div class="divider m-0 d-md-none d-sm-block"></div>
            </div>
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card no-shadow rm-border bg-transparent widget-chart text-left"
              >
                <div class="icon-wrapper rounded-circle">
                  <div class="icon-wrapper-bg opacity-9 bg-danger"></div>
                  <i class="lnr-graduation-hat text-white"></i>
                </div>
                <div class="widget-chart-content">
                  <div class="widget-subheading">Students</div>
                  <div class="widget-numbers">
                    <span style="font-size: 20px">{{ user.student }}</span>
                  </div>                
                </div>
              </div>
              <div class="divider m-0 d-md-none d-sm-block"></div>
            </div>
            <div class="col-sm-12 col-md-4 col-xl-4">
              <div
                class="card no-shadow rm-border bg-transparent widget-chart text-left"
              >
                <div class="icon-wrapper rounded-circle">
                  <div class="icon-wrapper-bg opacity-9 bg-success"></div>
                  <i class="lnr-apartment text-white"></i>
                </div>
                <div class="widget-chart-content">
                  <div class="widget-subheading">Parents</div>
                  <div class="widget-numbers text-success">
                    <span style="font-size: 20px">{{ user.parent }}</span>
                  </div>                  
                </div>
              </div>
            </div>
          </div>
        </div> -->

        <div  v-if="userHasPermission('e-resources.view')">
          <div class="mb-3 card" v-if="$page.auth.user.student">
            <EResourceStudent />
          </div>
          <!-- <div v-if="$page.auth.user.staff || $page.auth.user.is_admin != null"> -->
          <div class="mb-5" v-if="$page.auth.user.staff">
            <StaffDashboard :user="user" />
          </div>
          <!-- <div class="mb-5" v-if="$page.auth.user.bursar">
            <BursaryDashboard :user="user" />
          </div> -->
        </div>        
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import EResourceStudent from "@/components/App/E-Resources/EResourceStudent";
import eresource from "@/components/App/E-Resources/EResource";
import Trend from "vuetrend";

import chart1 from "./Analytics/chart1";
import chart2 from "./Analytics/chart2";
import chart3 from "./Analytics/chart3";
import Chart1 from './Crypto/Chart1.vue';
import AdminDashboard from './AdminDashboard';
import StudentDashboard from './StudentDashboard';
import StaffDashboard from './StaffDashboard';
import ParentDashboard from './ParentDashboard';
import BursaryDashboard from './BursaryDashboard';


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
    school: "",
    user: Object,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    chart1,
    chart2,
    chart3,
    VueElementLoading,
    EResourceStudent,
    eresource,
    Chart1,
    AdminDashboard,
    StudentDashboard,
    ParentDashboard,
    StaffDashboard,
    BursaryDashboard,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Dashboard",
    subheading: "",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",

    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    Loading: false,
    packages: [],

    fields: [
      {
        key: "last_name",
        sortable: true,
      },
      {
        key: "first_name",
        sortable: true,
      },
      {
        key: "age",
        label: "Person age",
        sortable: true,
        // Variant applies to the whole column, including the header and footer
      },
    ],
    items: [
      {
        isActive: true,
        age: 40,
        first_name: "Dickerson",
        last_name: "Macdonald",
      },
      { isActive: false, age: 21, first_name: "Larsen", last_name: "Shaw" },
      { isActive: false, age: 89, first_name: "Geneva", last_name: "Wilson" },
      { isActive: true, age: 38, first_name: "Jami", last_name: "Carney" },
    ],
  }),

  methods: {
    getPackages() {
      this.Loading = true;
      axios
        .get(this.$route("get.packages"))
        .then((res) => {
          this.packages = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally((er) => {
          this.Loading = false;
        });
    },
  },  
  mounted: function () {
    this.getPackages();
  },
};
</script>
