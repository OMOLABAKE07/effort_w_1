<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <inertia-link :href="$route('home')">Dashboard</inertia-link>
        </li>
        <li class="breadcrumb-item">
          <inertia-link :href="$route('app.attendance')"
            >Attendance</inertia-link
          >
        </li>
        <li class="breadcrumb-item active" aria-current="page">
          Attendance Report
        </li>
      </ol>
    </nav>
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
    <div class="content">
      <div v-if="currentTab === 'tab1'" class="col-12">
        <div class="main-card mb-3 card">
          <VueElementLoading
            :active="attendanceLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="card-header">
            <i
              class="header-icon lnr-chart-bars icon-gradient bg-plum-plate"
            ></i>
            Overview &nbsp;
            <b-badge href="#" variant="info" id="admissionOverview" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </div>
          <b-popover
            :target="'admissionOverview'"
            :placement="'right'"
            title="Overview Help"
            triggers="hover focus"
            :content="'Here, class teacher can generate attendance report for the term based on class assigned to him or her and can as well print it.'"
          ></b-popover>
          <div class="card-body">
            <div class="row justify-content-center">
              <div class="col-md-12">
                <attendance-report
                  :class_descriptions="class_descriptions"
                  :sesterm="sesterm"
                  v-if="userHasPermission('attendance.report.view')"
                />
              </div>
            </div>
          </div>
          <div class="card-footer"></div>
        </div>
      </div>
      <div class="col-12" v-if="currentTab === 'tab2'">
        <div class="main-card mb-3 card">
          <div class="card-header">
            <i
              class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"
            ></i>
            Analytics &nbsp;
            <b-badge href="#" variant="info" id="admissionList" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </div>
          <b-popover
            :target="'admissionList'"
            :placement="'right'"
            title="Analytics Help"
            triggers="hover focus"
            :content="'Here display graphical representation of the attendance report.'"
          ></b-popover>
          <div class="card-body">
            <div class="row justify-content-center">
              <div class="col-md-12">
                <analytics
                  :class_descriptions="class_descriptions"
                  :sesterm="sesterm"
                  v-if="userHasPermission('attendance.report.view')"
                />
              </div>
            </div>
          </div>
          <div class="card-footer"></div>
        </div>
      </div>
      <div class="col-12" v-if="currentTab === 'tab3'">
        <!-- <div class="main-card mb-3 card"> -->
        <VueElementLoading
          :active="attendanceLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <!-- <div class="card-header">
            <i
              class="header-icon lnr-chart-bars icon-gradient bg-plum-plate"
            ></i>
            Attendance Report &nbsp;
            <b-badge href="#" variant="info" id="admissionOverview" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </div>
          <b-popover
            :target="'admissionOverview'"
            :placement="'right'"
            title="Overview Help"
            triggers="hover focus"
            :content="'Here, class teacher can generate attendance report for the term based on class assigned to him or her and can as well print it.'"
          ></b-popover> -->
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <attendance-report-overview
                :class_descriptions="class_descriptions"
                :sesterm="sesterm"
                v-if="userHasPermission('attendance.report.view')"
              />
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
        <!-- </div> -->
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Tabs from "vue-tabs-with-active-line";
import Slick from "vue-slick";
import Report from "./Partials/attendance-report";
import ReportOverview from "./Partials/attendance-report-overview";
import Analytics from "./Partials/analytics";

library.add(faTh);

const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  Overview',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  Analytics',
    value: "tab2",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">3</i>  Report',
    value: "tab3",
    disabled: false,
  },
];

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Tabs,
    Slick,
    VueElementLoading,
    "attendance-report": Report,
    analytics: Analytics,
    "attendance-report-overview": ReportOverview,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Attendance Report",
      subheading: "Overview and analytics of attendance",
      icon: "pe-7s-graph1 icon-gradient bg-tempting-azure",
      loading: false,
      my_modal: Object,
      tabs: TABS,
      currentTab: "tab1",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      class_descriptions: {},
      weeks: {},
      attendanceLoading: false,
      sesterm: {},
    };
  },

  methods: {
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
      if (tab == "3") {
        this.currentTab = newTab;
      }
    },
    getAllSessionTerm() {
      this.attendanceLoading = true;
      axios
        .get("/sessionterm/get/all-ses-term")
        .then((res) => {
          this.sesterm = res.data.sesterm;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.attendanceLoading = false;
        });
    },
    getClasses() {
      this.attendanceLoading = true;
      axios
        .get("/attendance/attendance_get_classes")
        .then((res) => {
          this.class_descriptions = res.data;
          this.class_descriptions.forEach((class_description) => {
            Object.assign(class_description, {
              className:
                class_description.class_name +
                "  " +
                class_description.arm_name.toUpperCase(),
            });
          });
          this.classId = this.class_descriptions[0].class_description_id;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.attendanceLoading = false;
        });
    },
    getWeek() {
      this.attendanceLoading = true;
      axios
        .get("/weekterm")
        .then((res) => {
          this.weeks = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.attendanceLoading = false;
        });
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    reloadData() {
      this.getClasses();
      this.getWeek();
      this.getAllSessionTerm();
    },
  },
  created() {
    this.reloadData();
  },
};
</script>
<style scoped>
</style>
