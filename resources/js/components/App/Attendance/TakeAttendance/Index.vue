<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.attendance')">Attendance</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Take Attendance</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
            <VueElementLoading
              :active="attendanceLoading"
              spinner="line-scale"
              color="var(--primary)"
            />
        <div class="card-header">

          <i class="header-icon lnr-checkmark-circle icon-gradient bg-plum-plate"></i>
            Take Attendance &nbsp;
          <b-badge href="#" variant="info" id="takeAttendance" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('attendance.config')">
            <button class="btn btn-outline-success" @click="$bvModal.show('total-school-open')"><span class="pe-7s-settings"></span> No. of days school opened</button>

            <!-- <inertia-link :href="$route('result.admin.mark_affective_and_psychomotor')" method="get" class="btn btn-outline-focus"><span class="pe-7s-settings"></span> Rate Student Affective Domain</inertia-link> -->
            <button class="btn btn-outline-focus" @click="$bvModal.show('attendance-config')"><span class="pe-7s-settings"></span> Attendance Config.</button>
          </div>

        </div>
        <b-popover
          :target="'takeAttendance'"
          :placement="'right'"
          title="Take Attendance Help"
          triggers="hover focus"
          :content="'Here teacher can select week and day from the dialog box below and switch between Morning and Afternoon to take morning or afternoon attendance for each student.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="alert alert-info text-center" v-if="config.length == 0">
                 <p>Please click on <b>Attendance Config</b> to setup the attendance module and start taking attendance</p>
                </div>
               <simple :class_descriptions = "class_descriptions" :weeks = "weeks" v-if="(config.length != 0) && (config.value == 'simple') && userHasPermission('attendance.takeattendance')"/>
               <extended :class_descriptions = "class_descriptions" :weeks = "weeks" v-if="(config.length != 0) && (config.value == 'extended') && userHasPermission('attendance.takeattendance')"/>
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
    <!-- Enter Number of days  modal -->
    <b-modal id="total-school-open" hide-footer :title="'Number of days school open'">
      <daysSchoolOpen :my_modal="$bvModal" />
    </b-modal>
      <!-- Create Admission Modal  -->
    <b-modal id="attendance-config" hide-footer>
        <template v-slot:modal-title>
          Attendance Configuration
          <b-badge href="#" variant="info" id="atConfig" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'atConfig'"
          :placement="'right'"
          title="Attendance Configuration"
          triggers="hover focus"
          :content="'Based on class teacher preference, you can choose between simple or extended attendance type and make it active through the action button.'"
        ></b-popover>
        <attendance-config
           @setConfig="getConfig"
          :my_modal="this.$bvModal"
        />
    </b-modal>

  </div>
</template>

<script>
  import Main from "@/AppLayouts/Wrappers/baseLayout";
  import VueElementLoading from "vue-element-loading";
  import PageTitle from "@/AppLayouts/Components/PageTitle";
  import VuePerfectScrollbar from "vue-perfect-scrollbar";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import { faTh } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
  import Statistics from "@/components/App/UsersManager/Partials/Statistics";
  import Simple from "./Partials/simple.vue";
  import Extended from "./Partials/extended.vue";
  import daysSchoolOpen from "./Partials/total-school-open";
  import Config from "@/components/App/Attendance/Setup/Partials/attendance-config";
  library.add(faTh);

  export default {
      props: {
        my_modal: Object,
      },
      components: {
          Main,
          PageTitle,
          VuePerfectScrollbar,
          "font-awesome-icon": FontAwesomeIcon,
          "attendance-config" :  Config,
          VueElementLoading,
          stats: Statistics,
          simple:Simple,
          extended:Extended,
            daysSchoolOpen,
      },
      layout: (h, page) => h(Main, [page]),
      data(){
      return {
          heading: "Take Attendance",
          icon: "pe-7s-check icon-gradient bg-tempting-azure",
          attendanceLoading: false,
          config:{},
          class_descriptions:{},
          weeks:{},
          classId:'',
          stats: [
          { heading: "Total Days School Opened", user_type: "This Term", value: 57 },
          { heading: "Students Punctuality Rate", user_type: "In Percentage", value: 43},
          { heading: "Total", user_type: "Declined", value: 0 },
          { heading: "Total", user_type: "Pending", value: 0 },
        ],
        componentKey: 0,
        }
  },

    methods: {
      closeMe() {
          this.my_modal.hide("total-school-open");
      },
      getConfig(){
      this.attendanceLoading= true;
        axios
          .get(this.$route("app.attendance.setup.config"))
          .then((res) => {
            this.config = res.data;

          })
          .catch((err) => {

          })
          .finally(() => {
              this.attendanceLoading = false;
          });
        },
        getClasses(){
          this.attendanceLoading = true;
          axios
          .get("/attendance/attendance_get_classes")
          .then((res) => {
              this.class_descriptions = res.data;
              this.class_descriptions.forEach(class_description => {
                  Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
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
        getWeek(){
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
      reloadData() {
        this.getConfig();
        this.getClasses();
        this.getWeek();
      }
    },
    created() {
        this.reloadData();
      }
  };
</script>
<style scoped>
</style>
