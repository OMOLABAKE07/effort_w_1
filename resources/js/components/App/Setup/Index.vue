<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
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

        <div class="card-body">

              <div class="col-md-12" v-if="currentTab === 'tab1'">
                  <div class="main-card mb-3 card shadow">
                    <div class="card-header">
                      <div class="col-md-6">
                        <i class="header-icon lnr-laptop-phone icon-gradient bg-primary"></i>Institution Information &nbsp;
                        <b-badge href="#" variant="primary" :id="'insthelp'" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                          <b-popover :target="'insthelp'"
                                    :placement="'right'"
                                    :title="' Institution Setup'"
                                    triggers="hover focus"
                                    :content="'In this section, kindly upload your school logo, fill in your school details approriately and you can as well change your colour scheme NB: All input field are required to be filled before you can proceed to next stage'">
                          </b-popover>
                      </div>
                      <!-- <div class="col-md-2 mr-2"></div> -->
                      <div class="col-md-6">

                        <a href="setup_stage_manual/stage1.pdf" target="_blank" class="btn btn-primary btn-sm  float-right" download>Download Manual</a>
                        <a href="https://youtu.be/T4pVk6V-5Zo" target="_blank" class="btn btn-info btn-sm  float-right mr-2">Setup Video</a>
                      </div>
                          
                    </div>
                    <div class="card-body mb-1">
                      <div class="row justify-content-center">
                        <div class="col-md-6">
                          <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
                          <ImageUpload
                            :formTitle="formTitle"
                            :imgType="imgType"
                            v-on:imgData="getImgData($event)"
                          ></ImageUpload>
                          <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
                          </div>
                        </div>
                      </div> <hr>
                      <EditSchool :key="institution.id" :inst="institution" @update-school="reLoadData" :show="'setup'"/> <hr>
                      <schoolLicense :key="instLoaded" :inst="institution"/> <hr>
                      <EditSchoolColor :key="tenant.id" :user="tenant" :show="'setup'"/>
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3" @click="nextStage('1')">Complete Stage One</button>
                    </div>
                  </div>
              </div>



              <div class="col-md-12" v-if="currentTab === 'tab2'">
                <div class="main-card mb-3 card shadow">
                  <div class="card-header">
                    <div class="col-md-6">
                      <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>School Information
                    </div>
                    <!-- <div class="col-md-2 mr-2"></div> -->
                      <div class="col-md-6">

                        <a href="setup_stage_manual/stage2.pdf" target="_blank" class="btn btn-primary btn-sm  float-right" download>Download Manual</a>
                        <a href="https://youtu.be/XgUWAI0anOU" target="_blank" class="btn btn-info btn-sm  float-right mr-2">Setup Video</a>
                      </div>
                  </div>
                  <div class="card-body mb-1">
                    <subSchool :subschool="subschool" />
                  </div>
                  <div class="d-block text-right card-footer">
                      <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3" @click="nextStage('2')">Complete Stage Two</button>
                  </div>
                </div>
              </div>



              <div class="col-md-12" v-if="currentTab === 'tab3'">
                <div class="main-card mb-3 card shadow">
                    <div class="card-header">
                      <div class="col-md-6">
                        <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>Session/Term Manager
                      </div>
                      <!-- <div class="col-md-2 mr-2"></div> -->
                      <div class="col-md-6">

                        <a href="setup_stage_manual/stage3.pdf" target="_blank" class="btn btn-primary btn-sm  float-right" download>Download Manual</a >
                        <a href="https://youtu.be/f66pd6fIrNw" target="_blank" class="btn btn-info btn-sm  float-right mr-2">Setup Video</a >
                      </div>
                    </div>
                    <div class="card-body mb-1">
                      <session-index/>
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3" @click="nextStage('3')">Complete Stage Three</button>
                    </div>
                </div>
              </div>

              <div class="col-md-12" v-if="currentTab === 'tab4'">
                <div class="main-card mb-3 card shadow">
                  <div class="card-header">
                    <div class="col-md-6">
                      <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>Subscription
                    </div>
                    <!-- <div class="col-md-2 mr-2"></div> -->
                      <div class="col-md-6">

                        <a href="setup_stage_manual/stage4.pdf" target="_blank" class="btn btn-primary btn-sm  float-right" download>Download Manual</a>
                        <a href="https://youtu.be/Sd1bZUfrMtU" target="_blank" class="btn btn-info btn-sm  float-right mr-2">Setup Video</a>
                      </div>
                  </div>
                  <div class="card-body mb-1">
                    <subscription :subSchoolId="subschool.id" :subschname="subschool.sub_sch_name"/>
                  </div>
                   <div class="d-block text-right card-footer">
                      <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3"  @click="nextStage('4')">Complete Stage Four</button>
                   </div>
                 </div>
              </div>

              <div class="col-md-12" v-if="currentTab === 'tab5'">
                <div class="main-card mb-3 card shadow">
                    <div class="card-header">
                      <div class="col-md-8">
                        <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>User Managerment
                      </div>
                      <!-- <div class="col-md-2 mr-2"></div> -->
                      <div class="col-md-4">

                        <a href="setup_stage_manual/stage5.pdf" target="_blank" class="btn btn-primary btn-sm  float-right" download>Download Manual</a>
                        <!-- <a href="#" target="_blank" class="btn btn-info btn-sm  float-right mr-2">Setup Video</a> -->
                      </div>
                    </div>
                    <div class="card-body mb-1">
                      <user-index  />
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3" @click="nextStage('5')">Complete Final Stage</button>
                    </div>
                </div>
              </div>

              <!-- <div class="col-md-12" v-if="currentTab === 'tab6'">
                <div class="main-card mb-3 card shadow">
                    <div class="card-header">
                      <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>Curriculum
                    </div>
                    <div class="card-body mb-1">
                      <SubjectAndClassSubject  :key="subschool.id" :sub_school_id="subschool.id" :sub_school_name="subschool.sub_sch_name" />
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3" @click="nextStage('6')">Complete Stage Six</button>
                    </div>
                </div>
              </div> -->

              <!-- <div class="col-md-12" v-if="currentTab === 'tab7'">
                <div class="main-card mb-3 card shadow">
                    <div class="card-header">
                      <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>User Allocation
                    </div>
                    <div class="card-body mb-1">
                      <div class="mb-1 card-body ">
                        <b-tabs card>
                          <b-tab active>
                            <template v-slot:title>
                              <i class="badge badge-pill badge-primary">7a</i> Administrative Positions
                            </template>
                            <position-allocation :key="subschool.id" :subschid="subschool.id"></position-allocation>
                          </b-tab>
                          <b-tab>
                            <template v-slot:title>
                              <i class="badge badge-pill badge-primary">7b</i> Subject Teacher
                            </template>
                            <subject-allocation :key="subschool.id" :subschid="subschool.id"></subject-allocation>
                          </b-tab>
                          <b-tab>
                            <template v-slot:title>
                              <i class="badge badge-pill badge-primary">7c</i> Class Teacher
                            </template>
                            <teacher-allocation :key="subschool.id" :subschid="subschool.id"></teacher-allocation>
                          </b-tab>
                        </b-tabs>
                      </div>
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="submit" class="btn btn-primary btn-lg  float-right mb-3 mt-3" @click="nextStage('7')">Complete Final Stage</button>
                    </div>
                </div>
              </div> -->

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
import subSchool from "@/components/App/Setup/InstitutionSetup/sub-school.vue";
import Institution from "@/components/App/Academic/Schools/index.vue";
import School from "@/components/App/Academic/Sub-Schools/index.vue";
import SubjectAllocation from "@/components/App/Allocations/Subject-Teacher/SubjectAllocation.vue";
import ClassTeacherAllocation from "@/components/App/Allocations/Class-Teacher/ClassTeacherAllocation.vue";
import PositionAllocation from "@/components/App/Allocations/Position-Allocation/AllocatePosition.vue";
import ImageUpload from "@/components/App/Setup/InstitutionSetup/ImageUpload.vue";
import schoolLicense from "@/components/App/Setup/InstitutionSetup/schoolLicense.vue";
import EditSchool from "@/components/App/Academic/Schools/edit-school";
import EditSchoolColor from "@/components/App/Academic/Schools/edit-colorscheme";
import toastr from "toastr";


import Index from "@/components/App/Setup/Users/Index";
import SubjectAndClassSubject from "@/components/App/Academic/CurriculumManager/SubjectClassSubject";
import SessionIndex from "@/components/App/SessionWeekManager/Index";

import Trend from "vuetrend";
import Subscription from "@/components/App/Subscription/ManageSubscription/manage-subscription";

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

 const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Institution Info.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Schools Info.',
    value: 'tab2',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">3</i>  Session Mgt.',
    value: 'tab3',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">4</i> Subscription',
    value: 'tab4',
    disabled: false,
  },{
    title: '<i class="badge badge-pill badge-primary">5</i>  User Mgt.',
    value: 'tab5',
    disabled: false,
  },
//   {
//     title: '<i class="badge badge-pill badge-primary">6</i> Curriculum',
//     value: 'tab6',
//     disabled: false,
//   },
//   {
//     title: '<i class="badge badge-pill badge-primary">7</i>  User Allocation',
//     value: 'tab7',
//     disabled: false,
//   }
];


library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    school: "",
    plans: {},
    suschid: "",
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Subscription,
    SubjectAndClassSubject,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    subSchool,
    "subject-allocation": SubjectAllocation,
    "teacher-allocation": ClassTeacherAllocation,
    "position-allocation": PositionAllocation,
    "user-index": Index,
    "session-index": SessionIndex,
    Institution,
    School,
    ImageUpload,
    EditSchool,
    EditSchoolColor,
    Tabs,
    schoolLicense,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Institution Setup ",
    subheading:
      "",
    icon: "vsm-icon pe-7s-tools",
    tabs: TABS,
    currentTab: 'tab1',
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    institution: {},
    picLoading:false,
    instLoaded: '',
    tenant: {},
    formTitle: "Logo ",
    imgType: "image/x-png,image/gif,image/jpeg",
    fileName: "Select image",
    filetype: "",
    form: new Form({
        img: "",
        id: "",
        title: "",
      }),
    stage: [],
    SSLoading: false,
    subschid: this.$cookies.get("current_sub_school"),
    activeSub:{},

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
  }},

  methods: {
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.institution.id;
      this.form.title = this.institution.sch_title;
    },
    nextStage(stage){
      this.SSLoading = true;
      axios.post("/setup/stage", {stage: stage, id: this.subschid})
        .then(({ data }) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          if(data == 'complete'){
              this.$inertia.visit("/setup/", { preserveScroll: true });
          } else{
              this.getStages()
              this.currentTab = data;
              this.SSLoading = false;
          }
        })
        .catch((err) => {
          this.SSLoading = false;
          swal("Error", err.response.data.error, "error");
        });


    },
    changeImage() {
      this.picLoading = true;
      this.form
        .post("/school/changeimage")
        .then(({ data }) => {
          this.getInstitution()
          this.picLoading = false;
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.picLoading = false;
          swal("Error", this.getMessage('failedMessage'), "error");
        });
    },
    handleClick(newTab) {

        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;
        }
        if(tab == '2'){
          if(this.stage.stage1 == '1'){
            this.currentTab = newTab;
          } else {
            swal("Not Allowed", 'Complete this stage before you move to the next stage.', "info");
          }
        }
        if(tab == '3'){
          if(this.stage.stage2 == '1'){
            this.currentTab = newTab;
          } else {
            swal("Not Allowed", 'Complete this stage before you move to the next stage.', "info");
          }
        }
        if(tab == '4'){
          if(this.stage.stage3 == '1'){
            this.currentTab = newTab;
          } else {
            swal("Not Allowed", 'Complete this stage before you move to the next stage.', "info");
          }
        }
        if(tab == '5'){
          if(this.stage.stage4 == '1'){
            this.currentTab = newTab;
          } else {
            swal("Not Allowed", 'Complete this stage before you move to the next stage.', "info");
          }
        }
        // if(tab == '6'){
        //   if(this.stage.stage5 == '1'){
        //     this.currentTab = newTab;
        //   } else {
        //     swal("Not Allowed", 'Complete this stage before you move to the next stage.', "info");
        //   }
        // }
        // if(tab == '7'){
        //   if(this.stage.stage6 == '1'){
        //     this.currentTab = newTab;
        //   } else {
        //     swal("Not Allowed", 'Complete this stage before you move to the next stage.', "info");
        //   }
        // }

      },
      getInstitution() {
        axios
          .get(this.$route("app.school"))
          .then((res) => {
            this.institution = res.data;
            this.instLoaded = Math.random();

            //////get school color from agent database
            axios.get("/tenant/" + this.institution.sch_title)
              .then(res => {
                this.tenant = res.data;
                var color = JSON.parse(this.tenant.color)
                Object.assign(this.tenant, {'headcolor': color.headcolor})
                Object.assign(this.tenant, {'sidecolor': color.sidecolor})
                Object.assign(this.tenant, {'bodycolor': color.bodycolor})
                })
              .catch(err => {
                swal("Error", "No record found ", "error");
              })

          })
          .catch((err) => {
              swal("Error", "unable to get data", "error");
          });
      },
    getSubSchool(id){
      if(this.subschid != undefined || this.subschid != null){
          this.SSLoading = true;
          axios
            .get(this.$route("app.sub-school", id))
            .then((res) => {
                this.subschool = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SSLoading = false;
            });
        }
      },
      getStages(){
        if(this.subschid != undefined || this.subschid != null){
          this.SSLoading = true;
          axios
            .get("/academics/subschool/setup/stage/"+this.subschid)
            .then((res) => {
                this.stage = res.data.data;
                this.currentTab = res.data.stage;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SSLoading = false;
            });
          }
      },
      getSubscholAgain(){
          axios
        .get(this.$route("app.user.subschools"))
        .then(res => {

            this.$cookies.set("current_sub_school", res.data[0].id);
            this.subschid = res.data[0].id
            this.getSubSchool(this.subschid)

        })
      },
      reLoadData(){
        this.getInstitution()
        this.getSubSchool(this.subschid)
        this.getStages()
        this.checkActiveSubscription();

      },
      checkActiveSubscription(){
        this.loading= false;
        axios
        .get(this.$route("app.get.active.subscription"))
        .then(res => {
          this.activeSub= res.data;
          console.log(this.activeSub);
          this.loading= false;
        })
        .catch((err) => {
              // swal("Error", "unable to get active subscription", "error");
          this.loading= false;

            })
      }

  },
  mounted : function(){
    this.reLoadData();

    this.instLoaded = Math.random();
    eventBus.$on('colourChanged', ()=>{
        this.reLoadData()
    })

  },
};
</script>
<style scoped>
  .shadow-tabs .tab-item-active:after {
    position: absolute;
    content: "";
    border-style: solid;
    border-width: 20px;
    border-color: transparent transparent transparent #7db117;
    transition: all 0.5s cubic-bezier(0.29, 1.42, 0.79, 1) 0s;
    left: 96%;
    top: 50%;
    margin-top: -20px;
    z-index: 5;
  }
</style>
