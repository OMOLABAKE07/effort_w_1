<template>
    <transition name="fade" mode="out-in">
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
  
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">E-Learning</li>
          </ol>
        </nav>
  
        <div class="main-card mb-3">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <div class="button-container">
            <button @click="toggleContent" class="mobile-toggle-button btn-success btn-sm">
              View Topic Assessment
            </button>
          </div>
          <div class="card mx-auto mb-3" style="width: 70% !important;">
  
            <div class="p-2 m-4 mobile-dropdown-content">
              <div class="">
                <div style="background-color: #0b6914" class="p-3 text-center">
                  <h1 style="font-size: 15px; color: white">Weekly Topic Assessment</h1>
                </div>
                <div class="p-2" style="background-color: #fdf0d3; border: 2px dotted black">
                  <p style="font-size: 12px">
                    <span style="color: black; font-weight: 700">Note:</span>
                    Click on each button to view weekly topic assessment.
                  </p>
                </div>
  
                <div class="p-2" v-for="(topics, ind) in weeks_topic" :key="ind">
                      
                  <div style="background-color: #d6dbd4"
                    class="mb-1 mx-2 text-center" >
                    <span class="btn" @click="getQuestions(topics.id, topics.topic_reference_id, ind + 1)" style="font-weight: 700; font-size: 15px">
                      {{ topics.topic_reference_id}} Assessment
                      <span v-if="ind + 1 === selectedWeekId" class="text-right">
                        <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-9">
              <div class="text-right mb-2">
                <div class="">
                  <!-- <div> -->
                  <inertia-link href =" `/digital_class/teacher_lesson_note/view_content/{scheme_of_work}`" style="text-decoration: none;">
                    <button class="p-2" style="
                        background: #7db117 !important;
                        color: #f8f8f8;
                        border-radius: 4px;
                      ">
                      Go back to Content
                    </button>
                  </inertia-link>
                  <!-- </div> -->
                  <!-- <div> -->
                  <button class="btn btn-alternate" @click ="printDemo">
                    <i class="fa fa-print" style="
                      font-size: 14px;
                      color: #038700 !important;
                      font-weight: 700 !important;
                    ">
                    </i>&nbsp;&nbsp;
                    <strong style="
                    color: #ffff !important;
                    font-size: 13px;
                    font-weight: 500 !important;
                  ">Print
                    </strong>
                  </button>
                  <!-- </div> -->
                </div>
  
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-9">
  
              <vue-easy-print tableShow ref="easyPrint">
                <div class="card">
                  <div class="card-header d-flex justify-content-between shadow-sm p-4 px-2 py-4" style="
                        background-color: #fafffc !important;
                        border-bottom: 3px solid gainsboro !important;
                        padding-top: 25px !important;
                        padding-bottom: 25px !important;
                      ">
                    <div class="text-left">
                      <strong style="
                            font-size: 13px;
                            color: #000000 !important;
                            font-weight: 500 !important;
                          ">Week {{ weekId }} Assessment Questions</strong>
                    </div>
  
                  </div>
                  <div class="card-body">
                    <div class="">
                      <div>
                        <div class="row">
                          <div class="col-md-12">
                            <b-card header-tag="header" v-for ="(c, index) in breakDown" :key="index" class="mb-5">
                              <div class="card mb-3 p-2 " style="border-radius: 20px; background-color: #c0dcb9;">
                                <p class="text-center text-dark my-auto" style="font-weight: 800; font-size: 14px;">
                                  {{ c.subtopic }}
                                </p>
                              </div>
                              <div class="" v-for="(q, ind) in c.questions" :key="ind" 
                                style="margin-left: 10px; margin-right: 10px;">
                                <div>
                                  <div class="card-header p-0 mb-2">
                                    <h6 class="mb-0"><b>Question {{ ind + 1 }} </b></h6> &nbsp; &nbsp; <b-badge pill 
                                    variant="info">  {{ q.mark }} Mark(s)</b-badge>
                                  </div>
                                  <p v-html ="q.question" style="font-size: 16px !important"></p>
                                </div>
                                <div class="separator">answer choices</div>
                                <div class="row mt-3 mb-3">
                                  <div class="col-md-6 mb-3" v-for="(op, index) in JSON.parse(q.options)" :key="index">
                                    <div tabindex="0" class="center-elem breakdown">
                                      <div v-if="op.status === true" 
                                        class="ml-0 mr-3">
                                        <i class="pe-7s-check" style="
                                          color: #3ac47d;
                                          font-size: 20px;
                                          font-weight: bolder !important;
                                        " v-if="op.status == true"></i>
                                        <i class="pe-7s-close-circle ml-2" style="
                                        color: #d92550;
                                        font-weight: bolder !important;"
                                        v-if="c.chosen_option == index && op.status == false"></i>
                                      </div>
                                      <div v-if= "op.status == false" class = "ml-o mr-3 badge badge-dot badge-ddot xl"
                                      :class ="{
                                        'badge-secondary' : op.status == false,
                                        'badge-danger' : 
                                          c.chosen_option == index && op.status == false,
                                      }">
                                      </div>
                                      <div :class="{
                                        'correct-answer' : op.status == true,
                                        'wrong-answer' : 
                                        c.chosen_option == index && 
                                        op.status == false,
                                        'text-underline' : c.chosen_option == index,
                                        }" v-html="op.text">
                                      </div>
                                      <h3 class = "mt-2 mr-2 ml-2" v-if="op.shape">{{ op.shape }}</h3>
                                      <div v-if="op.status == true" class="ml-2 text-success font-weight-bold">
                                        (Correct Answer)
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </b-card>
                            </div>
                          </div>
                        </div>
                      </div>
                     </div>
                    </div>
                   </vue-easy-print>
                   </div>
                   <div class="col-md-3 large-dropdown-content">
              <div style="background-color: #0b6914" class="p-2 text-center">
                <h1 style="font-size: 15px; font-weight: 700; color: white">
                  Weekly Topic Assessment
                </h1>
              </div>
              <div class="p-2" style="background-color: #fdf0d3; border: 2px dotted black">
                <p style="font-size: 12px">
                  <span style="color: black; font-weight: 700">Note:</span>
                  Click on each button to view weekly topic assessment.
                </p>
              </div>
  
              <div class="card p-2">
                <div class="card p-2">
                  <div  v-for="(topics, ind) in weeks_topic" :key= "ind" style="background-color: #d6dbd4" 
                  class="mb-1 mx-2 text-center">
                    <span class="btn" @click="getQuestions(topics.id, topics.topic_reference_id, ind + 1)" 
                    style="font-weight: 700; font-size: 13px">
                      {{ topics.topic }} Assess.
                    </span>
                    <span v-if= "ind + 1 === selectedWeekId" class="text-right">
                      <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                    </span>
                  </div>
                </div>
              </div>
            </div>
            </div>
          </div>
        </div>
    </transition>
  </template>
  
  
  
  <script>
  import Main from "@/AppLayouts/Wrappers/baseLayout";
  import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
  import Pagination from "@/AppLayouts/Components/Pagination.vue";
  import VueElementLoading from "vue-element-loading";
  import VueCircle from "vue2-circle-progress";
  import Slick from "vue-slick";
  import Spinner from "vue-spinkit";
  import toastr from "toastr";
  import swal from "sweetalert";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import VuePerfectScrollbar from "vue-perfect-scrollbar";
  // import moment from "moment";
  // import JwPagination from "jw-vue-pagination";
  // import Pagination from "@/Layout/Components/Pagination";
  // Vue.component("jw-pagination", JwPagination);
  import vueEasyPrint from "vue-easy-print";
  
  import Trend from "vuetrend";
  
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
  import Vue from "vue";
  export default {
    props: {
        weekId: String,
        subjectId: String,
        class_prog_id: String,
        sessTermId: String,
        topic_reference_id: String
      },
    components: {
      PageTitle,
      VuePerfectScrollbar,
      VueElementLoading,
      VueCircle,
      Slick,
      "font-awesome-icon": FontAwesomeIcon,
      trend: Trend,
      Spinner,
      Pagination,
      'vue-easy-print': vueEasyPrint,
    },
  
    layout: (h, page) => h(Main, [page]),
    data() {
      return {
        heading: "Lesson Note",
        subheading: "E-Learning",
        icon: "vsm-icon pe-7s-display1",
  
  
        // classDescId: "14",
        // weekId: "1",
        // subjectId: "15",
        // class_prog_id: "14",
        // sessTermId: "2",
        // topic_reference_id: "49CM",
  
  
        breakDown: [],
        loading: false,
        initialPage: 1,
        page: 1,
        questions: [],
        selectedWeekId: {},
        weeks_topic: null,
        weeks: [],
        displayDiv: false,
        // localTopic: this.topic,
      };
    },
    metaInfo() {
      return {
        title: "Lesson Notes",
      };
    },
    methods: {
      printDemo() {
        this.$refs.easyPrint.print();
      },
      toggleCollapse() {
        this.displayDiv = !this.displayDiv;
      },
      getQuestions(weekId, topic_reference_id = null, ind) {
        if (topic_reference_id === null) {
          topic_reference_id = this.localTopic;
        }
        this.Loading = true;
        this.selectedWeekId = ind !== undefined ? ind : weekId;
        // this.topic = localTopic;
  
  
        axios
          .get(`${this.$page.app.ogsera_url}/lms/teacher_lesson_note/get_quiz_assesment/${weekId}/${topic_reference_id}`, {
            params: {
              sessTermId: this.sessTermId,
              // classDescId: this.classDescId,
              class_prog_id: this.class_prog_id,
              subjectId: this.subjectId,
  
              // page: pageNumber
            },
  
          })
          .then((res) => {
            this.breakDown = res.data.data
            // console.log(this.breakDown,);
            let correctVal = this.breakDown.filter(function (elem) {
              if (elem.chosen_opton == elem.correct_opton) return elem.id;
            });
  
            let wrongVal = this.breakDown.filter(function (elem) {
              if (elem.chosen_opton != elem.correct_opton) return elem.id;
            });
            this.correctAnswer = correctVal.length;
            this.wrongAnswer = wrongVal.length;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.Loading = false;
          });
      },
      toggleLessonNotes(index) {
        this.weeks[index].showLessonNotes = !this.weeks[index].showLessonNotes;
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
      loadWeekTopics() {
        this.loading = true;
  
        axios
          .get(`${this.$page.app.ogsera_url}/lms/teacher_lesson_note/weeks`, {
            params: {
              weekId: this.weekId,
              sessTermId: this.sessTermId,
              class_prog_id: this.class_prog_id,
              subjectId: this.subjectId,
            },
          })
          .then((response) => {
            this.weeks_topic = response.data;
            // console.log(this.weeks_topic);
  
            if (this.weeks_topic.length > 0) {
              this.selectedWeekId = Number(this.weeks_topic[0].id);
              // this.topic = this.weeks_topic[0].topic;
              this.getQuestions(this.selectedWeekId, this.topic_reference_id);
            }
          })
          .catch((error) => {
            this.loading = false;
          })
          .finally(() => (this.loading = false));
      },
    },
    mounted() {
      this.loadWeekTopics();
      this.getQuestions()
    },
  
    watch: {},
  };
  </script>
  
  <style scoped lang="scss">
  .separator {
    display: flex;
    align-items: center;
    text-align: center;
    background-color: #666666;
    color: #ffffff;
    border-radius: 10px;
  }
  
  .separator::before,
  .separator::after {
    content: "";
    flex: 1;
    border-bottom: 1px solid #d2d2d2;
    background-color: #ffffff !important;
  }
  
  .separator::before {
    margin-right: 0.25em;
  }
  
  .separator::after {
    margin-left: 0.25em;
  }
  
  .button-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 10px;
    margin-right: 20px !important;
    margin-top: 10px !important;
  }
  
  .mobile-dropdown-content {
    background-color: #fdf0d3;
    border: 2px dotted black;
    display: flex;
    display: none;
  }
  
  @media (max-width: 768px) {
    .f {
      margin-left: 30px !important;
    }
  
    .mobile-dropdown-content {
      display: none;
    }
  
    .border-bottom-sm {
      border-bottom: 1px solid rgb(0, 0, 0, 0.2);
      margin: 0 14px 0 14px;
    }
  
    .large-dropdown-content {
      display: none;
    }
  
    .mobile-toggle-button {
      display: block;
    }
  }
  
  .selected-week {
    background-color: #7db117 !important;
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
    background-color: #fdf0d3;
    color: black;
  }
  
  /* Style for the content */
  .mobile-dropdown-content {
    background-color: #fdf0d3;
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
  }
  
  .week-heading {
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
  }
  
  .lesson {
    font-size: 9px;
    color: #000000;
    font-weight: 500;
    // padding-right: 40px !important;
    // word-wrap: break-word;
  }
  
  .qm {
    background: #7db117;
    padding-left: 3px;
    padding-right: 3px;
    font-size: 20px !important;
    height: fit-content;
    font-weight: 800;
    border-radius: 5px;
    color: #f8f8f8;
  }
  
  .qr {
    font-family: Poppins;
    font-size: 14px;
    font-weight: 600;
    line-height: 18px;
    letter-spacing: 0px;
    text-align: left;
    color: #747171;
  }
  
  .q-title {
    font-family: Poppins;
    font-size: 20px;
    font-weight: 600;
    line-height: 26px;
    letter-spacing: 0px;
    text-align: left;
    color: #000000;
  }
  
  .question {
    padding: 7px;
    background: #e4ecd4;
    border-radius: 8px;
  }
  
  .bg-gray {
    background: #f8f8f8 !important;
    padding: 20px !important;
  }
  
  .inputClass[type="radio"] {
    display: none;
  
    &:not(:disabled)~label {
      cursor: pointer;
    }
  
    &:disabled~.labelClass {
      color: hsla(150, 5%, 75%, 1);
      border-color: hsla(150, 5%, 75%, 1);
      box-shadow: none;
      cursor: not-allowed;
    }
  
    ///
    .separator {
      display: flex !important;
      align-items: center !important;
      text-align: center;
      background-color: #666666 !important;
      color: #ffffff !important;
      border-radius: 10px;
    }
  
    .separator::before,
    .separator::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid #d2d2d2 !important;
      background-color: #ffffff !important;
    }
  
    .separator::before {
      margin-right: 0.25em;
    }
  
    .separator::after {
      margin-left: 0.25em;
    }
  
    .scroll-area-xl {
      height: 600px;
      overflow-x: hidden;
    }
  
    .text-underline {
      text-decoration: underline !important;
    }
  
    .wrong-answer {
      color: #d92550 !important;
      font-weight: 600 !important;
      font-size: 14px;
    }
  
    .correct-answer {
      color: #3ac47d !important;
      font-weight: 600 !important;
      font-size: 14px;
    }
  
    .breakdown p {
      margin: 0 !important;
    }
  
    @namespace "http://www.w3.org/1998/Math/MathML";
  
    math {
      line-height: 1.3em;
      text-indent: 0;
    }
  
    math[display="block"] {
      display: block;
      text-align: center;
      page-break-inside: avoid;
    }
  
    mfrac {
      display: inline-table;
      white-space: nowrap;
      border-collapse: collapse;
      text-align: center;
      vertical-align: 0.9em;
      margin: 0 2px;
      font-size: 1em;
    }
  
    mfrac>* {
      line-height: 1.3em;
      font-size: 0.9em;
    }
  
    mfrac>*:first-child {
      display: inline-table;
      vertical-align: text-bottom;
    }
  
    mfrac>*+* {
      border-top: solid thin;
      display: table-row;
    }
  
    mfrac[linethickness="0"]>*+* {
      border-top: none;
    }
  
    mfrac[linethickness="2"]>*+*,
    mfrac[linethickness="thick"]>*+* {
      border-top: solid medium;
    }
  
    mfrac[numalign="left"]>*:first-child,
    mfrac[denalign="left"]>*+* {
      text-align: left;
    }
  
    mfrac[numalign="right"]>*:first-child,
    mfrac[denalign="right"]>*+* {
      text-align: right;
    }
  
    msub,
    msup,
    msubsup,
    mmultiscripts {
      display: inline-table;
      line-height: 0.4em;
    }
  
    msubsup,
    msup,
    mmultiscripts {
      margin-top: 0.4ex;
      table-baseline: 2;
    }
  
    msubsup,
    msub,
    mmultiscripts {
      margin-bottom: 0.4ex;
    }
  
    msubsup,
    msup {
      direction: rtl;
    }
  
    msub>* {
      display: table-row;
    }
  
    none {
      content: "\A0";
    }
  
    msubsup>*,
    msup>* {
      display: table-row;
      direction: ltr;
      text-align: left;
    }
  
    mmultiscripts>* {
      display: none;
    }
  
    mmultiscripts>*:first-child,
    mmultiscripts>mprescripts+* {
      display: table-row;
    }
  
    mmultiscripts>mprescripts+*+* {
      display: table-header-group;
    }
  
    msub>*:first-child:after,
    msub>*+*:before,
    msubsup>*:first-child:before,
    msup>*:first-child:before,
    mmultiscripts>*:first-child:before {
      display: table-cell;
      content: "\A0";
    }
  
    msubsup>*+*+*,
    msup>*+* {
      display: table-header-group;
    }
  
    msub>*+*,
    msup>*+*,
    msubsup>*+*,
    munder>*+*,
    mover>*+*,
    munderover>*+*,
    mmultiscripts>*+* {
      font-size: 0.7em;
    }
  
    munder,
    munderover,
    mover {
      display: inline-table;
      margin: 1px;
      text-align: center;
    }
  
    munder>*,
    munderover>*,
    mover>* {
      display: table-row;
    }
  
    mover>*+*,
    munderover>*+*+* {
      display: table-header-group;
    }
  
    mover,
    munderover {
      table-baseline: 2;
    }
  
    msqrt {
      display: inline-block;
      margin: 1px 0 1px 22px;
      border-top: solid 1px;
      border-left: groove 2px;
      padding: 2px 5px 0 0;
    }
  
    msqrt:before {
      display: inline-block;
      vertical-align: bottom;
      content: "";
      width: 22px;
      height: 14px;
      background-repeat: no-repeat;
      margin: 0 3px 0 -22px;
    }
  
    msqrt:before,
    mroot>*+*:after {
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABYAAAAOCAYAAAArMezNAAAArklEQVR42mNgIAzkgJiRgYpAGIgnAfFvIF4JxKyUGsgOxKVA/ASI5wCxHRBvA+K9QMxHrqGRQLweiDOBmBdJnAWI5wPxeSAWJ8VAPSBOAWJTAuo6gPguEKsQY6gQEPOQ4Ih8IH4JxCYMNABhQPwOiN1pYbgzEL8C4hhaGG4AxM+BuJgWhisB8W0g7qOF4SJAfBqIl1EjI6EDbiDeAcQ7SUxlRAGQa5cA8RkGGoFeACG1GGdqegJfAAAAAElFTkSuQmCC");
    }
  
    mroot {
      display: inline-table;
      direction: rtl;
    }
  
    mroot>* {
      display: table-cell;
      direction: ltr;
      text-align: left;
    }
  
    mroot>*:first-child {
      border-top: solid 1px;
      border-left: groove 2px;
      padding: 2px 5px 0 3px;
    }
  
    mroot>*+* {
      vertical-align: bottom;
      text-align: right;
      font-size: 0.7em;
      line-height: 1em;
    }
  
    mroot>*+*:after {
      display: block;
      content: "";
      width: 22px;
      height: 14px;
      margin-right: -1px;
      margin-left: auto;
    }
  
    mfenced {
      display: inline-table;
      border-collapse: separate;
      border-spacing: 0.2ex 0;
      white-space: nowrap;
      margin: 1px;
    }
  
    mfenced>*:first-child {
      display: table-row;
    }
  
    mfenced>*+* {
      display: none;
    }
  
    mfenced>*:before,
    mfenced>*:after {
      display: table-cell;
      content: "\A0";
      background-repeat: no-repeat;
      background-size: 100% 100%;
    }
  
    mfenced>*:before {
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABtElEQVR42s2ZK0hEURCGr8UiPhYVRJAFoxssFtsafDXRKLogNpNNDDazTSxiMYhoMdtWsAibtKhssCj4ALWIoM4s58Awdb7gD3+45eO8z5z/FgWnfnEfAWoTz4tHCJhCdsQDBGxKXBd3EbBl8a14kIBtiF+pMdsS/4pnCNic+Ed8SMAq4g/xM7HWetIEaFdrROtOEuySgE0kmHqB2FKNBLtP3yGtmtatRWGd4scEexF3RIHrpnV7xGRcG+BsFDZuYO/i9ihw3wCPicn4NMDFKHDJwNS9UeCBgTWJ2W0a4GkUVnbd3YwCaw44TY6fOnyQ3hjYE3FUfRngVRQ45Lp7FgVWHXA3Clyhl8y2A4ZvtyMHnIwCzx1wLAq8cMDRKLDhgMNR4J0DlqPABwcsRYFvDtgdBX47YPHvgHiX8UnBlw2+sPGthx8O+PGFH7D4FVAt4EsKv0bxi16FliIqvFjCyzm84FShJbEfR6Rox58V+MNHhT7NVPjjUYU+b1X4AxyPCFRoiKHCYxYVGgRloVGVCg/TVGjcl4UGklloZJqFhrpZaOychQbjWWh0b7co9nPBqvX74w/Kju1j59IjnwAAAABJRU5ErkJggg==");
    }
  
    mfenced>*:after {
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABl0lEQVR42s3ZPyhFYRjH8ddiEa5cJaVbd2SwWGwM/m1yR3FKNpNNBpvZJossBonFbKMs6k4s6A4Wyp/CIoXfqXd4etbnOzj1Wz+97znv3+eklFJV6UvwM6TMK20k2q9sZxx7upRzZYpEB5RbZYl+p6/KOonOKL/KJokeKD/KHAWWY/RZ+VCGKbTIXS8/VIVCLzN6TIGNDJaZIMBySt5nsElN0VXTyhUC7FBeMviodBLormnlGgHOGvCaANuVd4OOEeiRAfcIcMGAn8TH6TVgmUWilS0D7hPgiQFbBLjhul2LgtMOLKJg1YHIe3wy4A0BXhnwKwFL2qnr9mAU3HHgOD10lqNg4cCtKDjpwMMoOOrAsyg44sCLKFh3YDMK1hx4FwV7HPgQBbsd+EbMZwt+/zsQ7zL+UfBhgw9sfOrhiwO+fOELLL4F4JsUvo3iGz16FMEPS/hxDj9w4kdi9NCOXyvwiw96NcMvj/j1Fr2A4yUCtIiBl1nwQhBaqkKLaXi5Dy1IoiVTtKiLlp3Rwjhaukd/LqC/P/4AwHbtY0GeJ20AAAAASUVORK5CYII=");
    }
  
    mfenced[open="["]>*:before {
      border-style: solid;
      border-width: 1px 0 1px 1px;
      background-image: none;
    }
  
    mfenced[close="]"]>*:after {
      border-style: solid;
      border-width: 1px 1px 1px 0;
      background-image: none;
    }
  
    mfenced[open="\2016"]>*:before {
      border-style: double;
      border-width: 0 0 0 3px;
      background-image: none;
    }
  
    mfenced[close="\2016"]>*:after {
      border-style: double;
      border-width: 0 3px 0 0;
      background-image: none;
    }
  
    mfenced[open="\27e6"]>*:before {
      border-style: double;
      border-width: 2px 0 2px 3px;
      background-image: none;
    }
  
    mfenced[close="\27e7"]>*:after {
      border-style: double;
      border-width: 2px 3px 2px 0;
      background-image: none;
    }
  
    mfenced[open="|"]>*:before {
      border-style: solid;
      border-width: 0 0 0 1px;
      background-image: none;
    }
  
    mfenced[close="|"]>*:after {
      border-style: solid;
      border-width: 0 1px 0 0;
      background-image: none;
    }
  
    mfenced[open="\230a"]>*:before {
      border-style: solid;
      border-width: 0 0 1px 1px;
      background-image: none;
    }
  
    mfenced[close="\230b"]>*:after {
      border-style: solid;
      border-width: 0 1px 1px 0;
      background-image: none;
    }
  
    mfenced[open="\2308"]>*:before {
      border-style: solid;
      border-width: 1px 0 0 1px;
      background-image: none;
    }
  
    mfenced[close="\2309"]>*:after {
      border-style: solid;
      border-width: 1px 1px 0 0;
      background-image: none;
    }
  
    mfenced[open="{"]>*:before {
      content: "\A0\A0";
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABuklEQVR42rWZuy9EURCHj0c8Qta7pRMh0WgUqBQqG4leNGRL2VZpO6GiIYobHf+DhIiSf8AjFBIkmwiNRNZvsmdjtM53J/naL+fec+7MnLkhpMeoWBZDoi1F1C12REW0pK6qQ1yIY+AJQ5M4ES+inxCWRU2UCFmXeBWfokAIN+PqMkJmG1GNwnlCWIyyL9FJCI+i8IqQNcfNMOE2IZyNMmOJPHvGGCHMouw7NQE04iYKHwlZazwqJjwjhJPu/R0SwkUn3CKEa05YJhOCsUoI95ywSAhPnXCGEF464QQhvHbCEUJ4SwvvnXCQED47YQ8hrNLCdydEUlfNkRwFJ3sjhONOeE4IF5zwgBD61LVBCPfDb3GaSpUNiI8o3CVWV4myu1Bv45J3176QBzGdKlsRT6FeP9r/I7DPqU8MizmxLnpTVoQL8UfOfVNyOTa5HGz808slOeDpC0+weAkIAS5SFngZxQs93orgzRLezuENJ94S4007fq3ALz741Qy/POLXW/wCboGOCCzwIQY+ZsEHQfioygIdpoWQw7gPH0j6RJFRQnyo689kiRLig/HGBmGj+0agPxd8/Pn98QMoXcSZw6bNQwAAAABJRU5ErkJggg==");
    }
  
    mfenced[close="}"]>*:after {
      content: "\A0\A0";
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABQCAYAAAAZQFV3AAABoklEQVR42sWZvUpDQRBGxx+iosS/2GoXJIKNjYVapbAyCPbBRrEMaS1NJ1ppo1gEO30HQZGU+gIxooWgQkC0ESR+iwOZBzjghdMe9t7dnZ39rplZRkyJDZE38OkTNXEgRkjxubgRg5RwQryKC9FDSXdER1QpYVZ8iTcxTEnrPspdSlh0YZuaoCHx7dISNcqGC88o4b4L0+T0EsJ1FyaWCeFsECJrMhWOHxfWqe/45MJ7SnjlwrSE+gnhafiO84RwLwjXCGE1CLcI4WYQIoWiFIRHhHApCC8J4VwQ3hLCmSC8o4VNQpgLwhYhHA3CF1rYJoSZIPygKk4ngDzvQZglhNdBWCCEJ0G4SggrBpewBeseVsfUxBy68FNMEsLU1j24tEaNclE8+o4pUNIB+ztnnkXZwGdMbIsVMS3GfZv+vxB9ZXRS8GWDLmx86+HFAS9feIHFjwD0kMKPUfygx1sRvFnC2zm84cRbYrxpx68V+MUHv5rhl0f8eotfwNGIAA8x8JgFD4LwqAoN0/C4Dw8k0cgUD3XR2BkPxrHoHvu5gP7++AUnfMSZodLInwAAAABJRU5ErkJggg==");
    }
  
    mfenced[open="\27e8"]>*:before,
    mfenced[open="\2329"]>*:before {
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABZCAYAAAA+TwS/AAAB50lEQVR42s2ZPyiFURiHj7+Lrkhks0goEqtFWSilW8oqg5GULExWk5K6g26ZrFI3i24Go8kkkWQwSPkTA673lzOcvu7kfZSnfuvTe77vnO+c834hsORgX+gjZR2WIVI4T8oaLGukcNYyTgoPLfWUbNiyR1ZXtOQpWbvl0dJECfVmDyhZneXWMkcJZywfljZKeGIpUzKt2YplkRLuRmEXIdMze7OcUdWtxurWqalyE4UDhDAfZZfUcMtRuEnIBqNMGSWEhSi7t9R4Za2W1ygsENWtJMOd9MpqLddR9mRp9Aqnk+r2ieEeJ8JZr6zf8hVl75Zmr3Anqa7klbVYXhLhgle4nMg+LZ0emVbCVSI89VY3lcgqcWK7OMoIuz2y3mSqKOfe6rYz1W14ZJq4zxnhiEe4lJHdeKfKRUa45RFOZGTKmEdYysgews+2+St6MlNFKXqq26oy3GmP8K6KsPVfVYg/Q/wt/8k8xFcKvpb/5GuDfw8F/sUW6J4i8F0P35cFenIQ+NlGoKcvgZ8PBXqCFfgZG78FhADfUwR+kwoBvusJ/DYqygG8Lwv8Ro/3HATaFRF430agnSWB974E2p0TeP8Q73AKtAcr8C6xKAawjy3wTrtA/wUI/G8F/j9FzNNC/J+U6KOFuW87Lt0vtp6NAwAAAABJRU5ErkJggg==");
    }
  
    mfenced[close="\27e9"]>*:after,
    mfenced[close="\232A"]>*:after {
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAABZCAYAAAA+TwS/AAAByElEQVR42s2ZPSjFURiH/z4XkZvIZpFQJFaLslDqdkvdVQYjqZuFyWq6JXUH3TJZpW4WyWA0mSS6yWCQ8hGDr9+pdzid7vY+g1PP+vSe//89H+97sizLOjN4jNDCCdFHS5dp4aZoI4WzokgKW8UxPe0DMUkKC6JKCjvEs+glpUf2x7GxJO5FCyXsEV9ikYzyTJyTwlXxa2scGQMm3CejvBQf9k2RsWVRblDCMRPWyRS6MWmBEu6Y8IwSTpswME4Im8SjCStUlBUTvoscIZyPpl0ihO3ixYR3opmQHkZR5glhMRKeEsIu8WnCHzFKSGtRlHuEcCUSvolur7BffEfSdSLKi0h4ayvJNUqRMLDgFQ4mwhNi2leRMKTQsFe4nUS56xVOJcJXS3zXqCfSNa+wnAivvSk0kwgDcx5hOFafEmHNO+1qIgwpNOQR5htMu+wR5hoIH/5VhOg3xP8ynof4SkHXMr7b4PshumPjZwp+6qHnMn5zwO826O0Lvx/iN1j0jo1XAXidglZSeK2HV6N4vYxW9HjPAe+KoH0bvLOE975CmmDdObx/iHc40R4s3iXG+9hopx1/C8BfK/D3FPTFB3+Twl/N0He9P0bV3S+iamc2AAAAAElFTkSuQmCC");
    }
  
    mfenced[open=""]>*:before,
    mfenced[close=""]>*:after {
      content: normal;
    }
  
    mover>*+mo[fence="true"],
    munder>*+mo[fence="true"] {
      content: "\A0";
      line-height: 1ex;
      background-size: 100% 100%;
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAAAUCAYAAAAa2LrXAAABxElEQVR42u2YsUsCURzHnxlncmJlttYWkeDi4pBNDU6J0C4tRmPc2phb2KSL0iBt9T8EhTjWP2CFDoInCFKLINe3+gaH1ekdZ6S8L3yWd+/d7/v7+t5xpxD/WwqRcqhlIuVQa0TKoXaIlANlwCHJyDjsaQs0wRJpckxqhFZADnSBZhrXOJbjHCkoyF2VBFlQBC/AAM/AZ5rr45jBOUWuSfIewWkNYR5EwR4bOgEFcA2q4B7UwRNocRf1GMRvPIL4D7XivGa1tscaLdas00OVngr0mKXnKHv4E82BBI9TBTyA/oiG7DAA50C18KByzsDFun32UmFvCfbqihZAClwA3UXT73TALSiBYxCz4SvGNSXeo+OyN509p5iBbanc6l2L3dIAN6AMTvnrHbDoNoiAdRIGi2SSn2aKqU7YVD9CTyl61Oi5zB4aFru6yyzUcQx4eHN9aIvXwBlIg00xm9+nCntLs9fa0CNKZzYeq+N6xcmvfCbsAv8MhjWu/MygwkwMZvTtWAfAHWiDIzHFrwUTVJDZtJlVwHwxDy5BSOY0UiFmlf8a2BCfb/hS9pRjdmIfeGUetuVldmJVZuFYH9nJv8ydS3kDn8bEmYaXZFsAAAAASUVORK5CYII=");
    }
  
    munder>*+mo[fence="true"] {
      background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAAAUCAYAAAAa2LrXAAABzElEQVR42u2Xv0tCURzFrxlPRbEyW2uLSHBxccimBqdEaJcWozFcG3MLm3RRGqSt/oegEEf7B6zQQVBBkFoEsfPsCA8zX+9m0Y974LNc773f7znvPrlPCCE0oSSrYXYrKgdpDbPbA3aVhWXZmZ1YB2mVh2Wlmd1QGXABfCoXU/mYVcY46AG3oAkOgVfl9EZeZtNkVp7xCU5wCQbgGRTBDnD949BczKDITAbMyPneAhtIgRYn6/RAGZyCONgQf/Pqo9FbnF7L9D7KocVsbB/ZzA2OQcewgZE+qIFrUAAn3HwfxMAWCIA14gcLRPviEEZ1/Ib6AfYUY48p9lyghxo9TfLaYRZumYacLHo+dipnQRvcgDw4AiELfYW4Js892jPurUXPsWmvq1XNgQifnv6fcDd2xD+LfgLOTJ60m3P6M6zbo5civUXo9Vs0D4JgFyR51LPgCpRABVTBA2jwdeiaGLoH4Qm1wvxt2touazRYs8oeSuwpyx6T7DlID79S+rVgE0RpKAeeGMQjcBjmOjg24Jwc10S5h7p2Ucvi9Ybf4es0Uopjac5RMpF+qupgkdQ5pmRBCXBAEioOOW0TJUmtEiVJLRElSWnih393vwCZOsSZn592GQAAAABJRU5ErkJggg==");
    }
  
    menclose {
      display: inline-table;
      border-collapse: separate;
      border-spacing: 0.4ex 0;
    }
  
    menclose[notation="top"] {
      border-top: solid thin;
    }
  
    menclose[notation="bottom"] {
      border-bottom: solid thin;
    }
  
    menclose[notation="right"] {
      border-right: solid thin;
    }
  
    menclose[notation="left"] {
      border-left: solid thin;
    }
  
    menclose[notation="box"] {
      border: solid thin;
    }
  
    menclose[notation="horizontalstrike"] {
      text-decoration: line-through;
    }
  
    mtable {
      display: inline-table;
      line-height: 1.5em;
      text-align: center;
      vertical-align: middle;
    }
  
    mtr {
      display: table-row;
    }
  
    mtd {
      display: table-cell;
      padding: 0 0.5ex;
    }
  
    mtable[columnalign="left"],
    mtr[columnalign="left"],
    mtd[columnalign="left"] {
      text-align: left;
    }
  
    mtable[columnalign="right"],
    mtr[columnalign="right"],
    mtd[columnalign="right"] {
      text-align: right;
    }
  
    mtable[rowalign="top"] mtd,
    mtable mtr[rowalign="top"] mtd,
    math mtable mtr mtd[rowalign="top"] {
      vertical-align: top;
    }
  
    mtable[rowalign="bottom"] mtd,
    mtable mtr[rowalign="bottom"] mtd,
    math mtable mtr mtd[rowalign="bottom"] {
      vertical-align: bottom;
    }
  
    mtable[rowalign="center"] mtd,
    mtable mtr[rowalign="center"] mtd,
    math mtable mtr mtd[rowalign="center"] {
      vertical-align: middle;
    }
  
    mtable[frame="solid"] {
      border: solid thin;
    }
  
    mtable[frame="dashed"] {
      border: dashed thin;
    }
  
    mtable[rowlines="solid"],
    mtable[rowlines="dashed"],
    mtable[columnlines="solid"],
    mtable[columnlines="dashed"] {
      border-collapse: collapse;
    }
  
    mtable[rowlines="solid"]>mtr+mtr {
      border-top: solid thin;
    }
  
    mtable[rowlines="dashed"]>mtr+mtr {
      border-top: dashed thin;
    }
  
    mtable[columnlines="solid"]>mtr>mtd+mtd {
      border-left: solid thin;
    }
  
    mtable[columnlines="dashed"]>mtr>mtd+mtd {
      border-left: dashed thin;
    }
  
    mspace[linebreak="goodbreak"]:before {
      content: "\200B";
      white-space: normal;
    }
  
    mspace[linebreak="newline"]:before,
    mspace[linebreak="indentingnewline"]:before {
      content: "\000A";
      white-space: pre;
    }
  
    mspace[width]:before {
      content: normal;
    }
  
    mspace[width="verythinmathspace"] {
      padding: 0 0.05em;
    }
  
    mspace[width="thinmathspace"] {
      padding: 0 0.08em;
    }
  
    mspace[width="mediummathspace"] {
      padding: 0 0.11em;
    }
  
    mspace[width="thickmathspace"] {
      padding: 0 0.14em;
    }
  
    mspace[width="verythickmathspace"] {
      padding: 0 0.17em;
    }
  
    mo[largeop="true"] {
      font-size: 1.3em;
      vertical-align: -0.1ex;
    }
  
    mo[form="infix"],
    *+mo {
      padding: 0 0.3ex;
    }
  
    mo[form="prefix"] {
      padding: 0 0 0 0.5ex;
    }
  
    mo[form="postfix"] {
      padding: 0 0.5ex 0 0;
    }
  
    mo[fence="true"],
    mo[separator="true"] {
      padding: 0;
    }
  
    mi[mathvariant="bold"],
    mi[mathvariant="bold-italic"],
    mi[mathvariant="bold-sans-serif"],
    mi[mathvariant="sans-serif-bold-italic"],
    mn[mathvariant="bold"],
    mn[mathvariant="bold-italic"],
    mn[mathvariant="bold-sans-serif"],
    mn[mathvariant="sans-serif-bold-italic"],
    mo[mathvariant="bold"],
    mo[mathvariant="bold-italic"],
    mo[mathvariant="bold-sans-serif"],
    mo[mathvariant="sans-serif-bold-italic"],
    ms[mathvariant="bold"],
    ms[mathvariant="bold-italic"],
    ms[mathvariant="bold-sans-serif"],
    ms[mathvariant="sans-serif-bold-italic"],
    mtext[mathvariant="bold"],
    mtext[mathvariant="bold-italic"],
    mtext[mathvariant="bold-sans-serif"],
    mtext[mathvariant="sans-serif-bold-italic"] {
      font-weight: bold;
      font-style: normal;
    }
  
    mi[mathvariant="monospace"],
    mn[mathvariant="monospace"],
    mo[mathvariant="monospace"],
    ms[mathvariant="monospace"],
    mtext[mathvariant="monospace"] {
      font-family: monospace;
      font-style: normal;
    }
  
    mi[mathvariant="sans-serif"],
    mi[mathvariant="bold-sans-serif"],
    mi[mathvariant="bold-sans-serif"],
    mi[mathvariant="sans-serif-italic"],
    mi[mathvariant="sans-serif-bold-italic"],
    mn[mathvariant="bold-sans-serif"],
    mn[mathvariant="sans-serif"],
    mn[mathvariant="bold-sans-serif"],
    mn[mathvariant="sans-serif-italic"],
    mn[mathvariant="sans-serif-bold-italic"],
    mo[mathvariant="sans-serif"],
    mo[mathvariant="bold-sans-serif"],
    mo[mathvariant="bold-sans-serif"],
    mo[mathvariant="sans-serif-italic"],
    mo[mathvariant="sans-serif-bold-italic"],
    ms[mathvariant="sans-serif"],
    ms[mathvariant="bold-sans-serif"],
    ms[mathvariant="bold-sans-serif"],
    ms[mathvariant="sans-serif-italic"],
    ms[mathvariant="sans-serif-bold-italic"],
    mtext[mathvariant="sans-serif"],
    mtext[mathvariant="bold-sans-serif"],
    mtext[mathvariant="bold-sans-serif"],
    mtext[mathvariant="sans-serif-italic"],
    mtext[mathvariant="sans-serif-bold-italic"] {
      font-family: sans-serif;
      font-style: normal;
    }
  
    mi,
    mi[mathvariant="italic"],
    mi[mathvariant="bold-italic"],
    mi[mathvariant="sans-serif-italic"],
    mi[mathvariant="sans-serif-bold-italic"],
    mn[mathvariant="italic"],
    mn[mathvariant="bold-italic"],
    mn[mathvariant="sans-serif-italic"],
    mn[mathvariant="sans-serif-bold-italic"],
    mo[mathvariant="italic"],
    mo[mathvariant="bold-italic"],
    mo[mathvariant="sans-serif-italic"],
    mo[mathvariant="sans-serif-bold-italic"],
    ms[mathvariant="italic"],
    ms[mathvariant="bold-italic"],
    ms[mathvariant="sans-serif-italic"],
    ms[mathvariant="sans-serif-bold-italic"],
    mtext[mathvariant="italic"],
    mtext[mathvariant="bold-italic"],
    mtext[mathvariant="sans-serif-italic"],
    mtext[mathvariant="sans-serif-bold-italic"] {
      font-style: italic;
    }
  
    mi[mathvariant="normal"],
    mn[mathvariant="normal"],
    mo[mathvariant="normal"],
    ms[mathvariant="normal"],
    mtext[mathvariant="normal"] {
      font-style: normal;
    }
  
    ms:before,
    ms:after {
      content: "\0022";
    }
  
    ms[lquote]:before {
      content: attr(lquote);
    }
  
    ms[rquote]:after {
      content: attr(rquote);
    }
  
    mphantom {
      visibility: hidden;
    }
  
    merror {
      outline: solid thin red;
    }
  
    merror:before {
      content: "Error: ";
    }
  
    mrow {
      white-space: nowrap;
    }
  
    math[display="block"] {
      display: block;
      margin: 1em 0 1em 3em;
    }
  
    mstack,
    mlongdiv {
      display: inline-table;
      font-family: monospace;
    }
  
    mstack {
      text-align: right;
      border-collapse: collapse;
    }
  
    mstack[align="top"],
    mlongdiv[align="top"] {
      vertical-align: top;
    }
  
    mstack[align="bottom"],
    mlongdiv[align="bottom"] {
      vertical-align: bottom;
    }
  
    mstack[align="center"],
    mlongdiv[align="center"] {
      vertical-align: middle;
    }
  
    msline {
      display: block;
      border-bottom: solid thin;
    }
  
    mstack>*,
    mlongdiv>mn:first-child {
      display: table-row;
    }
  
    mlongdiv>*:first-child+* {
      display: table-cell;
    }
  
    mlongdiv>*:first-child+*+* {
      border-top: solid thin;
    }
  
    mlongdiv>*:first-child:before {
      display: table-cell;
      content: "\a0";
    }
  
    mlongdiv>*:first-child+*:after {
      content: ")";
    }
  
    mlongdiv>* {
      display: block;
    }
  
    mscarry {
      display: none;
    }
  
    maction>*+* {
      display: none;
    }
  
    maction[actiontype="tooltip"]:focus>*+*,
    maction[actiontype="tooltip"]:hover>*+* {
      position: fixed;
      display: block;
      top: 0;
      left: 0;
      background-color: InfoBackground;
      color: InfoText;
      padding: 0.5ex;
      border: solid 1px;
    }
  
    annotation,
    annotation-xml {
      display: none;
    }
  }
  </style>