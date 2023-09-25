<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
            School Setup
          </div>
        </div>
        <div class="card-body">
          <b-tabs pills card>
            <b-tab active>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">1</i> Institution Info.
              </template>
              <div class="row">
                    <div class="col-md-6">
                    <Institution />
                    </div>
                    <div class="col-md-6">
                    <School  />
                    </div>
                </div>
            </b-tab>

            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">2</i> Schools Info.
              </template>
              <div class="main-card mb-3 card shadow-none border-primary">
                <div class="card-header">
                  <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>School Information
                </div>
                <div class="card-body mb-1">
                  <classManager />
                </div>
              </div>
            </b-tab>

            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">3</i> Session Mgt.
              </template>
              <div class="shadow mb-3 card card-body border-primary">
                <session-index />
              </div>
            </b-tab>

            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">4</i> Subscription
              </template>
              <div class="main-card mb-3 card shadow-none border-primary">
                <div class="card-header">
                  <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>Subscription
                </div>
                <subscription :plans="this.plans" />
              </div>
            </b-tab>

            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">5</i> User Mgt.
              </template>
              <div class="shadow mb-3 card card-body border-primary">
                <!-- <user-index /> -->
              </div>
            </b-tab>

            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">6</i> Curriculum
              </template>
              <div class="shadow mb-3 card card-body border-primary">
                <curriculum />
              </div>
            </b-tab>

            <b-tab title="User Allocation">
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">7</i> User Allocation
              </template>
              <div class="shadow mb-3 card card-body border-primary">
                <b-tabs card>
                  <b-tab active>
                    <template v-slot:title>
                      <i class="badge badge-pill badge-primary">7a</i> Administrative Positions
                    </template>
                    <position-allocation></position-allocation>
                  </b-tab>
                  <b-tab>
                    <template v-slot:title>
                      <i class="badge badge-pill badge-primary">7b</i> Subject Teacher
                    </template>
                    <subject-allocation></subject-allocation>
                  </b-tab>
                  <b-tab>
                    <template v-slot:title>
                      <i class="badge badge-pill badge-primary">7c</i> Class Teacher
                    </template>
                    <teacher-allocation></teacher-allocation>
                  </b-tab>
                </b-tabs>
              </div>
            </b-tab>
          </b-tabs>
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
import classManager from "@/components/App/Setup2/InstitutionSetup/class-manager.vue";
import Institution from "@/components/App/Academic/Schools/index.vue";
import School from "@/components/App/Academic/Sub-Schools/index.vue";
// import SubjectAllocation from "@/components/App/Setup/allocation/SubjectAllocation.vue";
// import ClassTeacherAllocation from "@/components/App/Setup/allocation/ClassTeacherAllocation.vue";
// import PositionAllocation from "@/components/App/Setup/allocation/PositionAllocation.vue";

//import Index from "@/components/App/Setup/Users/Index";
import Curriculum from "@/components/App/Setup/Curriculum/Index";
import SessionIndex from "@/components/App/SessionWeekManager/Index";

import Trend from "vuetrend";
import Subscription from "@/components/App/Setup/Subscription/Index";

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
    plans: {},
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Subscription,
    Curriculum,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    classManager,
    "subject-allocation": SubjectAllocation,
    "teacher-allocation": ClassTeacherAllocation,
    "position-allocation": PositionAllocation,
    "user-index": Index,
    "session-index": SessionIndex,
    Institution,
    School
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Institution Setup ",
    subheading:
      "",
    icon: "vsm-icon pe-7s-tools",

    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },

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
    // getPositions(){
    //   axios
    //     .get(this.$route("app.positions"))
    //     .then((res) => {
    //       console.log(res.data)
    //       this.positions = res.data;
    //     })
    //     .catch((err) => {
    //       swal("Error", this.getMessage("fetchLgaError"), "error");
    //     })
    //     .finally(() => {
    //       this.loading = false;
    //     });
    //   }
  },
  mounted : function(){
    // this.getPositions();
  }
};
</script>
<style scoped>

</style>
