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
          <div class="card-body">
            <div class="row">
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Select Term</span>
                  </div>
                  <select class="custom-select form-control" v-model="filter.term_id"
                    @change="getSchoolProgrammes(filter.term_id)">
                    <option v-for="t in term" :value="t.id" :key="t.id">{{ t.term_name }}</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Programme</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.prog_id" @change="getClassesProgram(filter.prog_id)">
                    <option v-for="program in programmes" :key="program.id" :value="program.id">
                      {{ program.prog_name }}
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
                    <span class="input-group-text" v-else>Class</span>
                  </div>
                  <select class="custom-select form-control" v-model="filter.class_id">
                    <option value="">---select class---</option>
                    <option v-for="cl in prog_classes" :key="cl.id" :value="cl.id">{{ cl.class_name }}</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" v-if="getSubjectLoading == true">
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <span class="input-group-text" v-else>Subject</span>
                  </div>
                  <select class="custom-select form-control" v-model="filter.subject_id">
                    <option value="">---select subject---</option>
                    <option v-for="sb in prog_classes_subject" :key="sb.id" :value="sb.sub_id">{{ sb.sub_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-1 mt-2 btn-actions-pane-right">
                <button v-if="Selectedfilters" class="btn btn-sm btn-alternate" @click="fetchScheme">
                  FETCH
                </button>
              </div>
            </div>
          </div>
        </div>
        
        <div>
          <template v-if="!filter.term_id ||
          !filter.prog_id ||
          !filter.class_id ||
          !filter.subject_id
          ">
            <div class="alert alert-warning text-center">
              <i class="fas fa-info-circle"></i>
              <b>Select all filters to fetch the weekly topic and assessment.</b>
            </div>
          </template>

          
        </div>
          <div class=" button-container mt-2 mr-2" v-if="weeks.length > 0">
            <button @click="toggleContent" class="mobile-toggle-button btn-success btn-sm">Weekly Topic</button>
          </div>
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <div class="card mx-auto mb-3" style="width: 70% !important;">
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
  
                <div class="p-2" v-for="(week, ind) in weeks" :key="ind" @click="selectWeek(week.id)">
                  <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                    :class="{ 'selected-week': week.id === selectedWeekId }">
                    <span class="btn" style="font-weight: 700; font-size: 15px;">
                      {{ week.week_name }}
                    </span>
                    <span v-if="week.id === selectedWeekId" class="text-right pt-1 pr-2">
                      <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                    </span>
  
                  </div>
                </div>
  
              </div>
            </div>
          </div>

        
        
        <div class="row">
          <div class="col-md-9">
            <div class="row card ml-0 mb-4" style="border-bottom: 1px solid #dddddd !important">
              <div class="" v-if="weeks.length > 0">
                <div class="px-3 py-lg-1 py-md-1 py-2" style="background-color: #038700">
                  <div class="row">
                    <div class="col-8">
                      <span class="text-sm" style="font-size:20px; font-weight: 700; color: #fff;">
                        {{ week_name && week_name }} : <strong>Topic</strong>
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
                          <div v-for="(topic, index) in topics" :key="index" class="mb-3">

                            <div v-b-toggle="'collapse' + index" variant="primary"
                              class="p-2 mb-4 d-flex justify-content-between" style="
                                        font-size: 15px;
                                        font-weight: 800;
                                        background-color: #b4cd93 !important;
                                        border-bottom: none !important; 
                                        border-radius: 5px;
                                      " @click="toggleCollapse(index)">
                              <div class="d-flex ">
                                <div class="d-flex my-auto">
                                  <div class="mr-2"><img src="/images/Vector_icon.png" class="image-fluid"
                                      style="width: 23px; height: auto;" alt="" /></div>
                                  <div class="text-capitalize" style="color: #000000 !important">Topic:</div>
                                </div>
                                <div style="color: #000000 !important; font-size: 13px;" class="pl-md-3 text-sm w-80">
                                  {{ topic.topic }}
                                </div>
                              </div>
                              <div class="float-left mr-2 my-auto">
                                <span v-if="topic && topic.showLessonNotes == true"
                                  class="fa fa-angle-up ml-auto float-right mr-2" style="
                                            font-weight: 800 !important;
                                            font-size: 23px; ">
                                </span>
                                <span class="fa fa-angle-down ml-auto float-right mr-2"
                                  v-if="topic && topic.showLessonNotes == false" style="
                                            font-weight: 800 !important;
                                            font-size: 23px;
                                          ">
                                </span>
                              </div>
                            </div>
                            <template v-for="(subtopic, subtopicIndex) in topic.subtopics">
                              <b-collapse :id="'collapse' + index" class="mt-2" :visible="index === 0"
                                :key="subtopicIndex">
                                <b-card>
                                  <p class="card-text lesson p-2" style="color: #000000 !important">
                                    <template v-if="subtopic.lesson_content !== null">
                                      <inertia-link
                                        :href="`/digital_clasZs/teacher_lesson_note/view_content/` + subtopic.scheme_of_work_id"
                                        style="text-decoration: none;">
                                        <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                          
                                          {{ subtopicIndex + 1 }} :
                                        </strong>&nbsp;
                                        <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                      </inertia-link>
                                    </template>
                                    <template v-else>
                                      <!-- <inertia-link
                                        :href="`/digital_class/teacher_lesson_note/view_content/` + subtopic.scheme_of_work_id"
                                        style="text-decoration: none;"> -->
                                      <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex + 1 }} :</strong>&nbsp;
                                      <span style="font-weight: 400; cursor:pointer !important"> {{ subtopic.subtopic }}</span>
                                    <!-- </inertia-link> -->
                                    </template>
                                  </p>
                                </b-card>
                              </b-collapse>
                            </template>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-5">
                      <div v-for="(topic, index) in topics" :key="index" class="card mt-4 mt-lg-5 mt-md-5 shadow-md"
                        style="
                                  border-radius: 13px !important;
                                  background-color: #fafffc !important;
                                ">
                        <div class="card-body card_hover">
                          <div v-if="topics[0].totalQuizCount > 0">
                            <inertia-link
                               :href="`/digital_class/teacher_lesson_note/assessement/?weekId=${topics[0].subtopics[0].weekId}&sessTermId=${filter.term_id}&class_prog_id=${prog_classes_subject[0].clas_prog_id}&subjectId=${filter.subject_id}&topic_reference_id=${topic.topic_reference_id}`"
                              style="text-decoration: none;">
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
                            </inertia-link>
                          </div>
                          <div v-else>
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
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3 large-dropdown-content"  v-if="weeks.length > 0">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div style="background-color: #0B6914;" class="p-2 text-center">
              <h1 style="font-size:15px; font-weight: 700; color: white;">Weekly Topic</h1>
            </div>
            <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
              <p style="font-size:12px;">
                <span style="color: black; font-weight: 700;">Note:</span> Click on each button to view weekly topic and
                assessment.
              </p>
            </div>

            <div class="card p-2 scroll-area-lg" v-if="weeks.length > 0">

              <div class="" v-for="(week, ind) in weeks" :key="ind" @click="selectWeek(week.id)">

                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                  :class="{ 'selected-week': week.id === selectedWeekId }">
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                    {{ week.week_name }}
                  </span>
                  <span v-if="week.id === selectedWeekId" class="text-right pr-2 pt-1">
                    <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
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
      loading: false,
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      schemeLoading: false,
      school_programmes: {},
      programmes: {},
      getClassesLoading: false,
      getSubjectLoading: false,
      term: [],
      weeks: {},
      classes: {},
      subjects: {},
      currentScheme: {},
      prog_classes: [],
      class_descriptions: {},
      current: [],
      subschid: this.$cookies.get("current_sub_school"),
      filter: {
        // classDescId: "",
        subject_id: "",
        prog_id: "",
        term_id: "",
        class_id: "",
      },
      sesTermAll: "",
      groupedScheme: {},
      api_prog_id: "",
      prog_code: '',
      class_name: '',
      prog_classes_subject: '',
      showLessonNotes: false,
      selectedWeekId: null,
      week_name: '',
      main_topic: [],
      week_Topic: [],
      topics:{},
    };
  },
  methods: {

    goBack() {
      window.history.back();
    },

    reloadData() {
      this.getAllTerm();
      this.getSchoolProgrammes(this.filter.sessTermId);
    },

    selectWeek(weekId) {
      // Set the selected week id
      this.selectedWeekId = weekId;

      // Call getScheme with the selected week id
      this.getScheme(weekId);
    },
    loadWeeks() {
      this.loading = true;
      axios.get('/digital_class/student_lesson_note/weeks')
        .then(response => {
          this.weeks = response.data;
          if (this.weeks.length > 0) {
            this.selectedWeekId = this.weeks[0].id;
            this.selectWeek(this.selectedWeekId);
          }
        })
        .catch(error => {
          this.loading = false;
        })
        .finally(() => (this.loading = false));
    },

    fetchScheme() {
      // eventBus.$emit('update-filter', this.filter.progId );
      // console.log('Emitted update-filter event with filter:',  this.filter.progId);
      this.getScheme(this.filter);
      this.loadWeeks()

    },

    calculateTotalQuizCount() {
      let totalQuizCount = 0;
      this.topics.forEach(topic => {
        topic.subtopics.forEach(subtopic => {
          totalQuizCount += subtopic.quiz_count || 0; // Ensure to handle null values
        });
      });
      return totalQuizCount;
    },

    fetchTopicSubtopic(data) {
      const topics = [];
      data.forEach(item => {
        const existingTopic = topics.find(topic => topic.topic_reference_id === item.topic_reference_id);
        if (existingTopic) {
          existingTopic.subtopics.push({
            subtopic: item.subtopic,
            weekId: item.week_id,
            scheme_of_work_id: item.scheme_of_work_id,
            lesson_content: item.content,
            quiz_count: item.quiz_count || 0,
          });
          // Increment the totalQuizCount for the existing topic
          existingTopic.totalQuizCount = (existingTopic.totalQuizCount || 0) + (item.quiz_count || 0);
        } else {
          topics.push({
            topic: item.topic,
            topic_reference_id: item.topic_reference_id,
            showLessonNotes: false,
            subtopics: [{
              subtopic: item.subtopic,
              weekId: item.week_id,
              scheme_of_work_id: item.scheme_of_work_id,
              lesson_content: item.content,
              quiz_count: item.quiz_count || 0,
            }],
            totalQuizCount: item.quiz_count || 0,
          });
        }
      });
      return topics;
    },
    getTerm() {
      axios
        .get(this.$route("app.terms.teachers"))
        .then((res) => {
          this.term = res.data.terms;
          this.filter.term_id = res.data.terms[2].id;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },

    toggleCollapse(index) {
      // Toggle the showLessonNotes property for the clicked topic
      this.topics[index].showLessonNotes = !this.topics[index].showLessonNotes;
    },

    toggleLessonNotes(index) {
      // Close all other topics
      this.topics.forEach((topic, i) => {
        if (i !== index) {
          topic.showLessonNotes = false;
        }
      });

      // Toggle the selected topic
      this.topics[index].showLessonNotes = !this.topics[index].showLessonNotes;
    },

    toggleContent() {
      const content = document.querySelector(".mobile-dropdown-content");
      const button = document.querySelector(".mobile-toggle-button");
      if (content.style.display === "none" || content.style.display === "") {
        content.style.display = "block";
        button.classList.add("active");
      } else {
        content.style.display = "none";
        button.classList.remove("active");
      }
    },

    //func to get all programmes
    getAllProgrammes() {
      this.subAllocationLoading = true;
      axios
        .post(this.$route("academics.subschool.programs", this.subschid))
        .then((res) => {
          this.programmes = res.data;

          this.filter.prog_id = res.data[0].id;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },

    getClassesProgram() {
      this.getClassesLoading = true
      axios
        .get(this.$route("academics.subschool.program.classes.teachers", this.filter.prog_id))
        .then((res) => {
          this.getClassesLoading = false;
          this.prog_classes = res.data
          this.prog_code = this.programmes.find(prog => prog.id === this.filter.prog_id).prog_code
          this.getIdForApi(this.prog_code)
        })
        .catch((err) => {
          this.getClassesLoading = false;
        })
    },


    getIdForApi(prog_code) {
      this.class_name = this.prog_classes.find(classDe => classDe.id === this.filter.class_id).class_name;
      this.getSubjectLoading = true;
      axios.post(this.$route('api.digital_lesson_note.for.teacher'), {
        prog_code: prog_code,
        class_name: this.class_name,
      })
        .then((res) => {
          this.prog_classes_subject = res.data.data;
        })
        .catch((err) => {
          this.getSubjectLoading = false;
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
  
    },

    //func to get scheme
    getScheme(weekId) {
      this.loading = true;
      axios
      
        .get (this.$route('api.digital_lesson_note.get_topic'), {
          
          params: {
            weekId: weekId,
            sessTermId: this.filter.term_id,
            class_prog_id: this.prog_classes_subject[0].clas_prog_id,
            subjectId: this.filter.subject_id,
        }
        })
        .then((res) => {
          this.main_topic = res.data
          this.week_Topic = res.data[0].week_name
          this.week_name = this.week_Topic
          // Organize the data into topics and subtopics
          this.topics = this.fetchTopicSubtopic(res.data);
          this.loading = false;
        })
        .catch((err) => {
          // Handle errors
          this.loading = false;
        });
    },

    getData() {
      this.selectedTerm = this.sesTermAll.filter(
        (e) => e.id == this.filter.sessTermId
      );
      this.selectedSubj = this.subjects.filter(
        (e) => e.id == this.filter.subject_id
      );
      this.selectedClass = this.class_descriptions.filter(
        (e) => e.id == this.filter.classDescId
      );
      this.selectedProg = this.school_programmes.filter(
        (e) => e.id == this.filter.prog_id
      );
    },
   

    reloadData() {
    },


  },
  computed: {
    Selectedfilters() {
      return (
        this.filter.term_id &&
        this.filter.prog_id &&
        this.filter.subject_id &&
        this.filter.class_id
      );
    },
  },
  mounted() {
    console.log(this.prog_classes_subject, 333);


    if (this.weeks.length > 0) {
      this.selectedWeekId = this.weeks[0].id;
      this.selectWeek(this.selectedWeekId);
    }

    this.$watch('topics', (newVal, oldVal) => {
      if (newVal.length > 0) {
        this.toggleLessonNotes(0);
      }
    });

    // this.filter.sessTermId = this.$page.props.active_session.term_id;
    


    this.reloadData();
    this.getTerm();
    // this.getClassesProgram();
    this.getAllProgrammes();

  },

  

  watch: {
    "filter.prog_id": function () {
      this.getClassesProgram();
      // this.getScheme(this.selectedWeekId);
    },

    "filter.class_id": function () {
      this.getClassesProgram();
      // this.getScheme(this.selectedWeekId);
    },

    "filter.subject_id": function () {
      // this.getScheme(this.selectedWeekId);
    },

    "filter.class_id": function () {
      this.getClassesProgram()
      // this.getIdForApi();
    },

    // "filter.term_id": function () {
    //   this.api_prog_id = this.filter.prog_id;
    // },
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped lang="scss">
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity 0s, transform 1s;
}

.slide-fade-enter,
.slide-fade-leave-to {
  opacity: 4s;
  transform: translateY(-50px);
}

.list {

  li {

    &:hover {
      background-color: #e6ffe6;
      // background-color: #e6f7ff;
    }
  }
}

.card_hover:hover {
  background-color: #e6ffe6;
}

.selected-week {
  background-color: #7DB117 !important;
  display: flex !important;
  justify-content: space-between !important;
  padding-left: 20px !important;
  padding-right: 20px !important;
}

.selectedWeekId {
  width: 20px;
  height: 20px;
}

.mobile-dropdown-content {
  display: none;
}

.button-container {
  display: flex;
  justify-content: flex-end;
  margin-bottom: 10px;
}

.mobile-toggle-button {
  color: black;
  border: none;
  cursor: pointer;
  font-size: 15px;
  display: flex;
  display: none;
}

.mobile-toggle-button.active {
  background-color: #FDF0D3;
  color: black;
}

/* Style for the content */
.mobile-dropdown-content {
  background-color: #FDF0D3;
  border: 2px dotted black;
}

@media (max-width: 768px) {
  .mobile-dropdown-content {
    display: none;
  }

  .large-dropdown-content {
    display: none;
  }

  .mobile-toggle-button {
    display: block;

  }

  // .progress-label {
  //     position: absolute;
  //     top: 50%;
  //     left: 50%;
  //     transform: translate(-50%, -50%);
  //     font-size: 10px;
  // }
}
</style>
