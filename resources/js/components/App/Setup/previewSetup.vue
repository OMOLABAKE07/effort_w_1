<template>
  <transition name="fade" mode="out-in">
    <div>
        <div class="main-card mb-3 card">
            <VueElementLoading :active="SCLoading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body"><h5 class="card-title">Setup Process</h5>
            <div class="vertical-time-icons vertical-timeline vertical-timeline--animate vertical-timeline--one-column">

                <div class="vertical-timeline-element">
                <div v-if="stage.stage1 == '1'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-primary bg-primary">
                        <i class="fa fa-check text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Institution Info.</h4>
                    <p class="text-info">{{school.sch_name}} -  <span class="text-uppercase">{{school.sch_title}}</span> </p>
                    <p class="text-info">{{school.sch_address}} </p>
                    </div>
                </div>
                <div v-if="stage.stage1 == '0'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-danger bg-danger">
                        <i class="fa fa-times text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Institution Info.</h4>
                    <p> - </p>
                    </div>
                </div>
                </div>
                <div class="vertical-timeline-element">

                <div v-if="stage.stage2 == '1'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-primary bg-primary">
                        <i class="fa fa-check text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Schools Info.</h4>
                    <p class="text-info">{{subschool.sub_sch_name}} -  <span class="text-uppercase">{{subschool.sub_sch_title}}</span> </p>
                    <p class="text-info" v-if="subschool.sub_sch_type == 1 "> Nursery & Primary School </p>
                    <p class="text-info" v-if="subschool.sub_sch_type == 2 "> Secondary School (Junior) </p>
                    <p class="text-info" v-if="subschool.sub_sch_type == 3 "> Secondary School (Senior) </p>
                    <p class="text-info" v-if="subschool.sub_sch_type == 4 "> Secondary School (Combined) </p>
                    </div>
                </div>
                <div v-if="stage.stage2 == '0'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-danger bg-danger">
                        <i class="fa fa-times text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Schools Info.</h4>
                    <p> - </p>
                    </div>
                </div>

                </div>
                <div class="vertical-timeline-element">

                <div  v-if="stage.stage3 == '1'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-primary bg-primary"><i class="fa fa-check text-white"></i></div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Session Term Mgt.</h4>
                    <p class="text-info" >{{session}} - {{term}}</p>

                    </div>
                </div>
                <div  v-if="stage.stage3 == '0'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-danger bg-danger"><i class="fa fa-times text-white"></i></div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Session Term Mgt.</h4>
                    <p> - </p>

                    </div>
                </div>

                </div>
                <div class="vertical-timeline-element">

                <div v-if="stage.stage4 == '1'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-primary bg-primary">
                        <i class="fa fa-check text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Subscription.</h4>
                    <p class="text-info">Active Subscription: {{subscription}} </p>
                    </div>
                </div>
                <div v-if="stage.stage4 == '0'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-danger bg-danger">
                        <i class="fa fa-times text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Subscription.</h4>
                    <p> - </p>
                    </div>
                </div>

                </div>
                <div class="vertical-timeline-element">

                <div v-if="stage.stage5 == '1'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-primary bg-primary">
                        <i class="fa fa-check text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">User Mgt.</h4>
                    <p class="text-info">Total Number of Student: {{students}} </p>
                    <p class="text-info">Total Number of Staff: {{staff}} </p>
                    <p class="text-info">Total Number of Parents: {{parent}} </p>
                    </div>
                </div>
                <div v-if="stage.stage5 == '0'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-danger bg-danger">
                        <i class="fa fa-times text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">User Mgt.</h4>
                    <p> - </p>
                    </div>
                </div>

                </div>
                <!-- <div class="vertical-timeline-element">

                <div v-if="stage.stage6 == '1'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-primary bg-primary">
                        <i class="fa fa-check text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Curriculum.</h4>
                    <p class="text-info">Active Curriculum: {{curriculum}} </p>
                    <p class="text-info">Total Number of Subjects: {{subject}} </p>
                    </div>
                </div>
                <div v-if="stage.stage6 == '0'">
                    <div class="vertical-timeline-element-icon bounce-in">
                    <div class="timeline-icon border-danger bg-danger">
                        <i class="fa fa-times text-white"></i>
                    </div>
                    </div>
                    <div class="vertical-timeline-element-content bounce-in">
                    <h4 class="timeline-title">Curriculum.</h4>
                    <p> - </p>
                    </div>
                </div>

                </div>
                <div class="vertical-timeline-element">

                <div  v-if="stage.stage7 == '1'">
                  <span class="vertical-timeline-element-icon bounce-in"><div class="timeline-icon bg-primary border-primary"><i class="fa fa-check text-white"></i></div></span>
                    <div class="vertical-timeline-element-content bounce-in">
                      <h4 class="timeline-title">User Allocation.</h4>
                      <p class="text-info">Total Position Allocated: {{position}} </p>
                      <p class="text-info">Total Subject Teacher Allocated: {{subt}} </p>
                      <p class="text-info">Total Class Teacher: {{clt}} </p>
                    </div>
                </div>
                <div  v-if="stage.stage7 == '0'">
                  <span class="vertical-timeline-element-icon bounce-in"><div class="timeline-icon bg-danger border-danger"><i class="fa fa-times text-white"></i></div></span>
                    <div class="vertical-timeline-element-content bounce-in">
                      <h4 class="timeline-title">User Allocation.</h4>
                      <p> - </p>
                    </div>
                </div>

                </div> -->
            </div>
            <div class="row mt-3 mb-3" style="margin: inherit;" v-show="tenant">
                <div class="col-md-6 col-sm-6 col-xs-6">
                    <!-- <inertia-link :href="$route('setup')" type="submit" class="btn btn-secondary btn-lg float-left">Back to Setup</inertia-link> -->
                    <button type="button" class="btn btn-secondary btn-lg float-left" @click="goBack()">Back to Setup</button>
                </div>
                <div class="col-md-6 col-sm-6 col-xs-6">
                    <button type="button" class="btn btn-primary btn-lg float-right" @click="finishSetup()">Finish Setup</button>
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
    my_modal: Object,
    tenant: Boolean,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,

    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Institution Setup ",
    subheading:
      "",
    icon: "vsm-icon pe-7s-tools",
    SCLoading: false,
    subschool: {},
    school: {},
    subschid: this.$cookies.get("current_sub_school"),
    session: '',
    term: '',
    staff: '',
    parent: '',
    students: '',
    curriculum: '',
    subject: '',
    subscription: '',
    position: '',
    stage: {},
    subt: '',
    clt: '',



  }},

  methods: {

    finishSetup(){
        this.$swal({
            icon: "info",
            title: "Complete Setup",
            text: "Are you sure you want to perform this operation?",
            type: "info",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#6c757d",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {

                 this.SCLoading = true;
                //   axios.post("/setup/finish")
                axios.post("/setup/pending")
                    .then(({ data }) => {
                        eventBus.$emit("subscriptionSuccessful");
                        this.$inertia.visit("/setup/", { preserveScroll: false });
                    })
                    .catch((err) => {
                      this.SCLoading = false;
                      swal("Error", this.getMessage('failedMessage'), "error");
                    });

            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
            }
        });
    },
    goBack(){
        this.SCLoading = true;
        axios.post("/setup/back")
          .then(({ data }) => {
            this.$inertia.visit("/setup/", { preserveScroll: true });
          })
          .catch((err) => {
            this.SCLoading = false;
            swal("Error", this.getMessage('failedMessage'), "error");
          });
    },
    getSubSchool(){
            this.SCLoading = true;
            axios
            .get('/sub-school/preview')
            .then((res) => {
                this.subschool = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SCLoading = false;
            });
    },
    getSchool(){
          this.SCLoading = true;
          axios
              .get('/school/preview')
              .then((res) => {
                  this.school = res.data;
              })
              .catch((err) => {
                  swal("Error", this.getMessage('failedMessage'), "error");
              })
              .finally(() => {
                  this.SCLoading = false;
              });
      },
      sesionTerm(){
        axios
          .get('/activeterm/preview')
          .then(res => {
              if (res.data.session) {
                  this.session = res.data.session
                  this.term = res.data.term
              }
          });
      },
      getSubcription(){
          this.SCLoading = true;
          axios
              .get('/active/subscription')
              .then((res) => {
                  this.subscription = res.data.plans.name + ' ' + JSON.parse(res.data.plans.data).students_limit + ' Students';
              })
              .catch((err) => {
                  swal("Error", this.getMessage('failedMessage'), "error");
              })
              .finally(() => {
                  this.SCLoading = false;
              });
      },
      getUserStats() {
        axios
            .get('/user/stats/preview')
            .then((res) => {
              this.staff = res.data.staff;
              this.parent = res.data.parent;
              this.students = res.data.students;
            })
            .catch((err) => {
                swal("Error", "Unable to fetch User Statistics ", "error");
            })
      },
       getCurriculumStat() {
        axios
            .get('/curriculum/details/preview')
            .then((res) => {
              this.curriculum = res.data.curriculum;
              this.subject = res.data.subject;
            })
            .catch((err) => {
                swal("Error", "Unable to fetch User Statistics ", "error");
            })
      },
      userAlot() {
        axios
            .get('/user/allocation/preview')
            .then((res) => {
              this.position = res.data.position;
              this.subt = res.data.subject_teacher;
              this.clt = res.data.class_teachers;
            })
            .catch((err) => {
                swal("Error", "Unable to fetch User Statistics ", "error");
            })
      },
      getStage() {
        this.SCLoading = true;
          axios
            .get("/subschool/setup/stage")
            .then((res) => {
                this.stage = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SCLoading = false;
            });
      },
      closeMe() {
        this.my_modal.hide("tenant-stage");
      }

  },
  mounted : function(){

    this.getSubSchool()
    this.getSchool()
    this.sesionTerm()
    this.getSubcription()
    this.getCurriculumStat()
    this.getUserStats()
    this.userAlot()
    this.getStage()

  },
};
</script>
<style scoped>

</style>
