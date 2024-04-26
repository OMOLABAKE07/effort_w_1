<template>
  <div>
    <transition name="fade" mode="out-in">
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">
              Teacher LessonNote
            </li>
          </ol>
        </nav>
        <div class="card mb-3">
          <div class="card-body py-1">
            <div class="row py-1">
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Term</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.sessTermId"
                   >
                    <option value="">-- Select Term --</option>
                    <option >
                     
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Prog.</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.progId"
                  >
                    <option value="">--Select Programme--</option>
                    <option >
                     
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-2 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <!-- <span class="input-group-text" v-if="getClassesLoading == true">
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span> -->
                    <span class="input-group-text" >Class</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.classDescId"
                   >
                    <option value="">-- Select Class --</option>
                    <option >
                     
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <!-- <span class="input-group-text" v-if="getSubjectLoading == true">
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span> -->
                    <span class="input-group-text" >Subject</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.subjectId">
                    <option value="">-- Select Subject --</option>
                    <!-- <option v-for="subj in subjects" :key="subj.subject_id" :value="subj.sub_id">
                      {{ subj.subject_name }}
                    </option> -->
                  </select>
                </div>
              </div>
              <div class="btn-actions-pane-right mr-1">
                <button  class="btn btn-sm btn-alternate">
                  FETCH
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" /> -->
          <div class="col-md-9">
              <!-- <div class="alert alert-warning text-center" v-if="!filter.sessTermId ||
                !filter.progId ||
                !filter.subjectId ||
                !filter.classDescId
                ">
                <i class="fas fa-info-circle"></i>
                <b>Select all filters to fetch the weekly topic and assessment.</b>
              </div> -->
  
              <!-- <div class=" button-container mt-2 mr-2" >
                <button  class="mobile-toggle-button btn-success btn-sm">Weekly Topic</button>
              </div> -->
              <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
              <!-- <div class="card mx-auto mb-3" style="width: 70% !important;">
                <div class="p-2 m-4 mobile-dropdown-content">
                  <div class="">
                    <div style="background-color: #0B6914;" class="p-3 text-center">
                      <h1 style="font-size:15px; color: white;">Weekly Topic</h1>
                    </div>
                    <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                      <p style="font-size:12px;"><span style="color: black; font-weight: 700;">Note:</span>
                        Click on each button to view weekly topic and assessment.
                      </p>
                    </div>
  
                    <div class="p-2" >
                      <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                       >
                        <span class="btn" style="font-weight: 700; font-size: 15px;">
                         
                        </span>
                        <span  class="text-right pt-1 pr-2">
                          <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                        </span>
                        
                      </div>
                    </div>
  
                  </div>
                </div>
              </div> -->
              <div class="row card ml-0 mb-4" style="border-bottom: 1px solid #dddddd !important">
                <div class="" >
                    <div class="px-3 py-lg-1 py-md-1 py-2" style="background-color: #038700">
                      <div class="row">
                        <div class="col-8">
                          <span class="text-sm" style="font-size:20px; font-weight: 700; color: #fff;">
                           Week 1: <strong>Topic</strong> &nbsp; 
                          </span>
                        </div>
                        <div class="col-4 text-right">
                          <span style=" font-size: 13px; color: black; background-color: #FDFEF4;" class="btn"
                            @click="goBack">
                            <i class="fa fa-arrow-left mr-2"></i> Back
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row mt-lg-2 mt-2 mt-sm-1">
                        <div class="col-md-7">
                          <div class="" style="background-color: transparent !important">
                            <div class="p-3 mt-2">
                              <div class="mb-3">
  
                                <div  variant="primary"
                                  class="p-2 mb-4 d-flex justify-content-between" style="
                                        font-size: 15px;
                                        font-weight: 800;
                                        background-color: #b4cd93 !important;
                                        border-bottom: none !important; 
                                        border-radius: 5px;
                                      " >
                                  <div class="d-flex ">
                                    <div class="d-flex my-auto">
                                      <div class="mr-2"><img src="/images/Vector_icon.png" class="image-fluid"
                                          style="width: 23px; height: auto;" alt="" /></div>
                                      <div class="text-capitalize" style="color: #000000 !important">Topic:&nbsp;</div>
                                    </div>
                                    <div style="color: #000000 !important; font-size: 13px;" class="pl-md-3 text-sm w-80"> Set Theory                                   
                                    </div>
                                  </div>
                                  <div class="float-left mr-2 my-auto">
                                    <span
                                      class="fa fa-angle-up ml-auto float-right mr-2" style="
                                            font-weight: 800 !important;
                                            font-size: 23px; ">
                                    </span>
                                    <span class="fa fa-angle-down ml-auto float-right mr-2"
                                      style="
                                            font-weight: 800 !important;
                                            font-size: 23px;
                                          ">
                                    </span>
                                  </div>
                                </div>
                                <template >
                                  <!-- <b-collapse  class="mt-2" 
                                    > -->
                                    <b-card class="mb-2" >
                                      <p class="card-text lesson p-2" style="color: #000000 !important">
                                        <template >
                                          <inertia-link
                                            :href="'/digital_class/teacher_lesson_note/view_content/'"
                                            style="text-decoration: none;">
                                            <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                              1: &nbsp; <span Introduction style="color:  #b4cd93"> DAY 1: &nbsp; Introduction to Sets and Set notation </span> 
                                            </strong>&nbsp;
                                            <span style="font-weight: 400 !important"></span>
                                          </inertia-link>
                                        </template>
                                        <!-- <template v-else>
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                            +
                                            1 }} :</strong>&nbsp;
                                          <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                        </template> -->
                                      </p>
                                    </b-card>

                                    <b-card class="mb-2">
                                      <p class="card-text lesson p-2" style="color: #000000 !important">
                                        <template >
                                          <inertia-link
                                            :href="'/digital_class/teacher_lesson_note/view_content/'"
                                            style="text-decoration: none;">
                                            <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                              2: &nbsp; Day 2: &nbsp; Element of a Set
                                            </strong>&nbsp;
                                            <span style="font-weight: 400 !important"></span>
                                          </inertia-link>
                                        </template>
                                        <!-- <template v-else>
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                            +
                                            1 }} :</strong>&nbsp;
                                          <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                        </template> -->
                                      </p>
                                    </b-card>

                                    <b-card class="mb-2" >
                                      <p class="card-text lesson p-2" style="color: #000000 !important">
                                        <template >
                                          <inertia-link
                                            :href="'/digital_class/teacher_lesson_note/view_content/'"
                                            style="text-decoration: none;">
                                            <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                              3: &nbsp; Day 3: &nbsp; Types of Sets e.g. Empty set, infinite sex e.t.c
                                            </strong>&nbsp;
                                            <span style="font-weight: 400 !important"></span>
                                          </inertia-link>
                                        </template>
                                        <!-- <template v-else>
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                            +
                                            1 }} :</strong>&nbsp;
                                          <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                        </template> -->
                                      </p>
                                    </b-card>
                                    <b-card class="mb-2">
                                      <p class="card-text lesson p-2" style="color: #000000 !important">
                                        <template >
                                          <inertia-link
                                            :href="'/digital_class/teacher_lesson_note/view_content/'"
                                            style="text-decoration: none;">
                                            <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                              4: &nbsp; Day 4: &nbsp; Subset of a Set & Complement of a Set
                                            </strong>&nbsp;
                                            <span style="font-weight: 400 !important"></span>
                                          </inertia-link>
                                        </template>
                                        <!-- <template v-else>
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                            +
                                            1 }} :</strong>&nbsp;
                                          <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                        </template> -->
                                      </p>
                                    </b-card>
                                    <b-card class="mb-2">
                                      <p class="card-text lesson p-2" style="color: #000000 !important">
                                        <template >
                                          <inertia-link
                                            :href="'/digital_class/teacher_lesson_note/view_content/'"
                                            style="text-decoration: none;">
                                            <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                              5: &nbsp; Day 5: &nbsp; Operations on a Set, Union and Intersection
                                            </strong>&nbsp;
                                            <span style="font-weight: 400 !important"></span>
                                          </inertia-link>
                                        </template>
                                        <!-- <template v-else>
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                            +
                                            1 }} :</strong>&nbsp;
                                          <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                        </template> -->
                                      </p>
                                    </b-card>


                                  <!-- </b-collapse> -->
                                </template>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-5">
                          <div  class="card mt-4 mt-lg-5 mt-md-5 shadow-md"
                            style="
                                  border-radius: 13px !important;
                                  background-color: #fafffc !important;
                                ">
                            <div class="card-body card_hover">
                              <div >
                                <inertia-link
                     
                                  style="text-decoration: none;">
                                  <div class="row">
                                    <div class="ml-2 mb-3" style="background-color: #0a6914 !important;
                                          border-radius: 10px;
                                          color: white;
                                          font-weight: 500;">
                                      <div class="px-3 py-2">
                                        <span>
                                            Set Theory
                                        </span>
                                      </div>
                                    </div>
                                    <div class="col-md-12 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                      <div class="" style="margin-left:33px">
                                        <img style="
                                                font-weight: 700 !important; width: 23px; height: auto;
                                              " src="/images/Assessment.png" alt="" class="image-fluid mr-2" />
                                        <span style="
                                                font-weight: 700;
                                                font-size: 600;
                                                color: #000000;
                                              ">
                                          Week Assessment:1
                                        </span>
                                      </div>
                                    </div>
                                  </div>
                                </inertia-link>
                              </div>
                              <!-- <div >
                                <div class="row">
                                  <div class="ml-2 mb-3" style="background-color: #0a6914 !important;
                                          border-radius: 10px;
                                          color: white;
                                          font-weight: 500;">
                                    <div class="px-3 py-2">
                                      <span>
                                        {{ topic.topic }}
                                      </span>
                                    </div>
                                  </div>
                                  <div class="col-md-12 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                    <div class="" style="margin-left:33px">
                                      <img style="
                                                font-weight: 700 !important; width: 23px; height: auto;
                                              " src="/images/Assessment.png" alt="" class="image-fluid mr-2" />
                                      <span style="
                                                font-weight: 700;
                                                font-size: 600;
                                                color: #000000;
                                              ">
                                        Week Assessment:{{ topic.totalQuizCount }}
                                      </span>
                                    </div>
                                  </div>
                                </div>
                              </div> -->
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
              </div>
          </div>

          <div class="col-md-3 large-dropdown-content">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div style="background-color: #0B6914;" class="p-2 text-center">
              <h1 style="font-size:15px; font-weight: 700; color: white;">Weekly Topic</h1>
            </div>
            <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
              <p style="font-size:12px;">
                <span style="color: black; font-weight: 700;">Note:</span> Click on each button to view weekly topic and assessment.
              </p>
            </div>

            <div class="card p-2 scroll-area-lg">

              <div class="" >

                <div style=" background-color: #b4cd93;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 1
                  </span>
                  <span class="text-right pr-2 pt-1">
                    <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                  </span>

                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week  2
                  </span>
                 

                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 3
                  </span>
                 
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 4
                  </span>
                  

                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 5
                  </span>
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 6
                  </span>
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 7
                  </span>
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 8
                  </span>
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 9
                  </span>
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 10
                  </span>
                </div>
                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                 >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    Week 11
                  </span>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
  <style scoped>
  .btn-g {
    color: #F5F5F5;
    background: #0a6914 !important;
    font-weight: 500;
    font-size: 14px !important;
    border-radius: 35px !important;
  }
  </style>
    
  <script>
  import Trend from "vuetrend";

import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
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

  library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
   
  );
  
  export default {
    components: {
      PageTitle,
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      VueElementLoading,
    },
    data() {
      return {
        session_term: {},
        student_analytics: [],
        heading: "Lesson Note",
        loading:false,
        subheading: ".",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        schemeLoading: false,
        school_programmes: {},
        getClassesLoading: false,
        getSubjectLoading: false,
        term: [],
        classes: {},
        subjects: {},
        currentScheme: {},
        prog_classes: [],
        class_descriptions: {},
        current: [],
        subschid: this.$cookies.get("current_sub_school"),
        filter: {
          classDescId: "",
          subjectId: "",
          progId: "",
          sessTermId: "",
        },
        sesTermAll: "",
        groupedScheme: {},
  
      };
    },
    methods: {

      goBack(){
        window.history.back();
      },
  
      //func to get scheme
      getScheme(filters = null, url = false) {
        this.schemeLoading = true;
        this.getData(this.filters);
        axios
          .post("/digital_class/teacher_lesson_note/get_scheme_of_work", { filters: filters })
          .then((res) => {
            this.groupedScheme = res.data;
            this.schemeLoading = false;
          })
          .catch((err) => {
            // swal("Error", this.getMessage('failedMessage'), "error");
            this.schemeLoading = false;
          })
          .finally(() => {
            this.schemeLoading = false;
          });
      },
  
      fetchScheme() {
        // eventBus.$emit('update-filter', this.filter.progId );
        // console.log('Emitted update-filter event with filter:',  this.filter.progId);
        this.getScheme(this.filter);
        
      },
      // Get all Term
      // getAllTerm() {
      //   this.loading = true;
      //   axios
      //     .get("/digital_class/teacher_lesson_note/get_all_term")
      //     .then((res) => {
      //       this.sesTermAll = res.data;
      //     })
      //     .catch((err) => {
      //       this.$swal("Error", "Error", "error");
      //     })
      //     .finally(() => {
      //       this.loading = false;
      //     });
      // },
  
  
      reloadData() {
      },
  
      getSchoolProgrammes() {
        axios.get("/digital_class/teacher_lesson_note/get_all_programmes/" + this.filter.sessTermId).then((res) => {
          this.school_programmes = res.data.data;
        });
      },
  
      getClasses() {
        this.filter.classDescId = "";
        this.getClassesLoading = true;
  
        axios
          .get("/digital_class/teacher_lesson_note/get_class_only/" + this.filter.progId)
          .then((res) => {
            this.class_descriptions = res.data.data;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getClassesLoading = false;
          });
      },
  
      getSubject() {
        // this.filter.subjectId = "";
        this.getSubjectLoading = true;
        axios
          .get("/digital_class/teacher_lesson_note/get_programme_subject/" + this.filter.progId)
          .then((res) => {
            this.subjects = res.data.data;
          })
          .catch((err) => {
            //   swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getSubjectLoading = false;
          });
      },
  
      getData() {
        this.selectedTerm = this.sesTermAll.filter(
          (e) => e.id == this.filter.sessTermId
        );
        this.selectedSubj = this.subjects.filter(
          (e) => e.id == this.filter.subjectId
        );
        this.selectedClass = this.class_descriptions.filter(
          (e) => e.id == this.filter.classDescId
        );
        this.selectedProg = this.school_programmes.filter(
          (e) => e.id == this.filter.progId
        );
      },
    },
    computed: {},
    mounted() {
   
      this.reloadData();
    },
  
    watch: {
      "filter.progId": function () {
        this.getClasses();
      },
    },
    layout: (h, page) => h(Main, [page]),
  };
  </script>
  
  <style scoped lang="scss">
  
    .card-hover {
  
      &:hover {
        background-color: #e6ffe6;
        // background-color: #e6f7ff;
      }
    }
  </style>