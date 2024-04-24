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
  
          <div class="main-card mb-3 card shadow">
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="row mb-3">
                    <div class="col-md-3 mb-2">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Term</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.sessTermId"
                          @change="getSchoolProgrammes(filter.sessTermId)">
                          <option value="">-- Select Term --</option>
                          <option v-for="term in sesTermAll" :key="term.id" :value="term.id">
                            {{ term.term_name }}
                          </option>
                        </select>
                      </div>
                    </div>
  
                    <div class="col-md-3 mb-2">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Programme</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.progId"
                          @change="getClasses(filter.progId)">
                          <option value="">--Select Programme--</option>
                          <option v-for="prog in school_programmes" :key="prog.id" :value="prog.id">
                            {{ prog.name }}
                          </option>
                        </select>
                      </div>
                    </div>
  
                    <div class="col-md-2 mb-2">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          
                          <span class="input-group-text" v-if="getClassesLoading == true">
                            <i class="fa fa-spinner fa-pulse fa-1x"></i>
                          </span>
                          
                          <span class="input-group-text" >Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.classDescId"
                          @change="getSubject(filter.classDescId)">
                          <option value="">-- Select Class --</option>
                          <option v-for="class_desc in class_descriptions" :key="class_desc.id" :value="class_desc.id">
                            {{ class_desc.name }}
                          </option>
                        </select>
                      </div>
                    </div>
  
                    <div class="col-md-3 mb-2">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"  v-if="getSubjectLoading == true">
                            
                            <i class="fa fa-spinner fa-pulse fa-1x" ></i>
                          </span>
                         
                          <span class="input-group-text"  v-else >Subject</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.subjectId">
                          <option value="">-- Select Subject --</option>
                          <option v-for="subj in subjects" :key="subj.subject_id" :value="subj.sub_id">
                            {{ subj.subject_name}}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-1 mb-2 d-flex align-items-center">
                      <button class="btn btn-sm btn-alternate btn-block" @click="fetchScheme">
                        FETCH
                      </button>
                    </div>
                  </div>
                  <br />
                  <div class="alert alert-warning text-center">
                    <!-- v-if="!filter.sessTermId ||
                    !filter.progId ||
                    !filter.subjectId ||
                    !filter.classDescId -->

                    <i class="fas fa-info-circle"></i>
                    <b>Select all filters to fetch scheme of work</b>
                  </div>
                 <div class="col-md-12 d-flex">
                  <div class="card d-flex col-md-9 " style="margin-top: 100px;">
                    <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header px-3 bg-success text-light d-flex fs-3">
                        <p><b>WEEK 1:TOPIC</b></p> 
                       <div class="col-md-1  d-flex text-center ">
                       <button class="btn btn-sm btn-light text-dark btn-block mt-2 mb-2 ">
                        <p> <b>back</b></p>
                      </button>
                       </div>
                    </div>
                   
                    <div class="card-body d-flex">
                      <div class="col-md-8">
                            <div class="row pl-5 pr-5">
                                <div class="col-md-12 mt-3 mb-3 bg-success p-2 fw-5" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <h4><b>Topic: Set Theory</b></h4>
                                </div>

                                <div class="col-md-12 mb-4 mt-3 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <div class="d-flex">
                                        <h5><b>Sub-Topic 1:</b></h5>
                                        <h6><b>DAY 1:</b></h6>
                                        <P class="fs-3">Introduction to sets and Set notations</P>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4 mb-4 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <div class="d-flex">
                                        <h5><b>Sub-Topic 2:</b></h5>
                                        <h6><b>DAY 2:</b></h6>
                                        <p class="fs-3">Element of a set</p>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4 mb-4 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                     <div class="d-flex">
                                        <h5><b>Sub-Topic 3:</b></h5>
                                        <h6><b>DAY 3:</b></h6>
                                        <p class="fs-3">Types of sets e.g Empty set,infinite sex e.t.c</p>
                                    </div>
                                </div>
                                <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                     <div class="d-flex">
                                        <h5><b>Sub-Topic 4:</b></h5>
                                        <h6><b>DAY 4 :</b></h6>
                                        <p class="fs-3">Subset of a Set & Complement of a Set</p>
                                    </div>
                                </div>
                                <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                     <div class="d-flex">
                                        <h5><b>Sub-Topic 5:</b></h5>
                                        <h6><b>DAY 5 :</b></h6>
                                        <p>Operations on Set, Union and Intersection</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                      <div class="card mt-4 mt-lg-5 mt-md-5 shadow-lg" style="border-radius: 13px !important">
                            <div class="card-body card-hover">
                              <div>
                                    <div class="p-2 btn-g text-center mt-md-2 fw-5 fs-3" style="border-radius: 10px !important">
                                    <button>Set Theory</button>
                                    </div>
                                  </div>
                                  <div class="d-flex">
                                    <div class="col-md-9 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                    <div class="d-flex">
                                      <div>
                                        <img style="font-weight: 700 !important;font-size: 20px !important;"
                                          src="/images/Assessment.png" alt="" class="img-fluid" />
                                      </div>
                                      <div>
                                        <h5 style="
                                              font-weight: 600;
                                              font-size: 500;
                                              color: #000000;
                                            ">
                                          Week Assessment :1
                                        </h5>
                                      </div>
                                    </div>
                                   </div>
                                  </div>
                                
                            </div>
                          </div>
                    </div>
                    </div>
                   
                   

                  </div>
                  <div class="col-md-3">
                        <div class="card mt-3" style="width: 100%;">
                          <div class="card-tittle mt-2 text-center fs-4 fw-4 p-3" style="background-color: green; color: white;" height="20px">
                            <h5>Weekly Topic</h5>
                          </div>
                            <p class="card-text ms-2 pt-2 pb-4 fs-5 fw-4" style="border: 2px dotted black; background-color: lightyellow" height="40px">
                            <b>Note :</b> Click on each button to view weekly topic and assessment.</p>
                        </div>
                        <div class="card-body text-center">
                      <div>
                            <div class="row pl-5 pr-5">
                                <div class="col-md-12 mt-3 mb-3 bg-primary p-2 fw-5" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    <h4><b>Week 1</b></h4>
                                </div>

                                <div class="col-md-12 mb-4 mt-3 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                   
                                        <h4><b>Week 2</b></h4>
                                     
                                
                                </div>
                                <div class="col-md-12 mt-4 mb-4 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                   
                                        <h4><b>Week 3</b></h4>
                               
                                </div>
                                <div class="col-md-12 mt-4 mb-4 p-3" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                        <h4><b>Week 4</b></h4>
                                       
                                </div>
                                <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                     
                                        <h5><b>Week 5</b></h5>
                                       
                                </div>
                                <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    
                                        <h5><b>Week 6:</b></h5>
                                        
                                </div>
                                <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    
                                        <h5><b>Week 7:</b></h5>
                                        
                                </div>
                                 <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    
                                        <h5><b>Week 8:</b></h5>
                                        
                                </div>
                                 <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    
                                        <h5><b>Week 9:</b></h5>
                                        
                                </div>
                                 <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    
                                        <h5><b>Week 10:</b></h5>
                                        
                                </div>
                                 <div class="col-md-12 p-4" style="
                                        border: 2px solid #d9d9d9;
                                        border-radius: 7px;
                                        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.15);
                                    ">
                                    
                                        <h5><b>Week 11:</b></h5>
                                </div>
                            </div>
                        </div>
                 </div>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <!-- <pagination
                :links="all_student_request.students.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination> -->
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