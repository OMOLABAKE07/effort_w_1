<template>
 <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Quiz</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Take Quiz </li>
        </ol>
    </nav>
    <div class="main-card mb-4 card">
        <div class="card-header">
            <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i>{{quiz.title}}  &nbsp; <b-badge href="#" variant="info" id="liveClass" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'liveClass'"
                :placement="'right'"
                title="Live Class"
                triggers="hover focus"
                :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
            </b-popover>

            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">            
            <button class="mb-3 mr-2 mt-3 btn btn-danger" @click="endExamButton()">End Quiz
                <span class="badge badge-focus badge-dot badge-dot-lg"></span>
            </button>           
          </div>
        </div>
       <div class="card-body">
           <div class="bg-animation  pb-5">
            <div class="d-flex justify-content-center align-items-center">
                <b-col md="8" class="mx-auto app-login-box">
                    <center>
                         <vue-countdown-timer
                            @start_callback="startCallBack('event started')"
                            @end_callback="endCallBack('event ended')"
                            :start-time="startTime"
                            :end-time="endTime"
                            :interval="1000"
                            :start-label="''"
                            :end-label="''"
                            label-position="begin"
                            :end-text="'Event ended!'"
                            :day-txt="'days'"
                            :hour-txt="'hours'"
                            :minutes-txt="' :'"
                            :seconds-txt="''">
                            <template slot="countdown" slot-scope="scope">
                                <button class="mb-3 mr-2 mt-3 btn btn-info btn-xl">Time
                                    <span class="badge badge-pill badge-light badge-xl" style="font-size:15px;"><strong>{{scope.props.minutes}} : {{scope.props.seconds}}</strong> </span>
                                </button>                              
                            </template>
                        </vue-countdown-timer>
                    </center>
                    <div class="w-100 card mb-3">
                        <div class="modal-content">
                            <div class="modal-body">
                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                <div class="card-body">
                                    <div v-for="(q, index) in questionItems" :key="index">
                                        <multipleChoiceTiles v-if="q.style.name == 'Multiple Choice (Tiles)'"  @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion" :question="q" :quiz="quiz" :index="initialPage" :key="randomNum"/>
                                        <multipleChoiceList v-if="q.style.name == 'Multiple Choice (List)'" @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion" :question="q" :quiz="quiz" :index="initialPage"  :key="randomNum"/>
                                        <multipleChoiceShapes v-if="q.style.name == 'Multiple Choice (Shapes)'" @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion" :question="q" :quiz="quiz" :index="initialPage"  :key="randomNum"/>
                                        <multipleChoiceTrueFalse v-if="q.style.name == 'True or False'" @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion" :question="q" :quiz="quiz" :index="initialPage"  :key="randomNum"/>
                                    </div>                                        
                                </div>                       
                            </div>
                        </div>
                    </div> 
                   <center> <jw-pagination :items="questionData" @changePage="onChangePage" :pageSize="1" :initialPage="initialPage" :key="initialPage" class="mb-4"></jw-pagination> </center>                     
                </b-col>
            </div>
        </div> 
       </div>   
    </div>     
 </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import Vue from "vue";
import JwPagination from 'jw-vue-pagination';
Vue.component('jw-pagination', JwPagination);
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
import multipleChoiceTiles from "./MultipleChoiceTiles";
import multipleChoiceList from "./MultipleChoiceList";
import multipleChoiceShapes from "./MultipleChoiceShapes";
import multipleChoiceTrueFalse from "./MultipleChoiceTrueFalse";
export default {
  props: {
    quizProp: Object,
  },
  components: {
    VueElementLoading, 
    multipleChoiceTiles,
    PageTitle,
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner, 
    multipleChoiceList,
    multipleChoiceShapes,
    multipleChoiceTrueFalse,
  },
layout: (h, page) => h(Main, [page]),
  data () {
    return {
        heading: "Take Quiz",
        subheading:"Start your Quiz",
        icon: "pe-7s-note2 icon-gradient bg-happy-fisher",
        tenant: {},
        loading: false,
        agent: {},
        colorScheme: "",
        startTime: moment(),
        computeStartTime: moment(),
        endTime: moment().add(this.quizProp.duration, 'm'),
        questionItems: [],
        quiz: this.quizProp,
        questionData: this.quizProp.questions ,
        randomNum: Math.random(),
        initialPage: 1,
        user_id: this.$page.auth.user.id
    }
  },
  methods: {  
    
    endExamButton(){
        this.$swal({
            icon: "warning",
            title: "End Assessment?",
            text: "Are you sure you want to perform this operation?",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
        }).then((result) => {
            if (result.value) {
                this.endExam()
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.Loading = false;
            }
        });
    },
    startCallBack(x) {

    },
    endCallBack(event) {
      this.endExam()
    },
    endExam(){
        this.saveTime()
        var formData = new Form ({
            id: this.quiz.id,
            start: this.startTime, 
            end: this.endTime, 
        })
        formData.post('/quiz/client/endExam')
        .then((res) => {
            toastr["success"](this.getMessage("SuccessMessage"),"Success");
            eventBus.$emit('exam-ended', res.data);
            this.$inertia.visit("/quiz/client/show-report/" + this.quiz.id + "/" + this.$page.auth.user.id);/////to display report component            
        })
        .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
        }) 
    },
    saveAnswer(event){
        var formData = new Form ({
            question: event.question,
            chosen: event.selectedAnswer,
            text: event.answer
        })
        formData.post('/quiz/client/saveAnswer')
        .then((res) => {
            toastr["success"](this.getMessage("SuccessMessage"),"Success");
            this.getQuiz()
            this.saveTime()
        })
        .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
        })
    },
    saveTime(){
        var formData = new Form ({
            id: this.quiz.id,
            start: this.computeStartTime,            
        })
        formData.post('/quiz/client/saveTIme')
        .then((res) => {
            this.computeStartTime = this.computeStartTime.add(res.data.minutes, 'm')
            this.computeStartTime = this.computeStartTime.add(res.data.seconds, 's')                       
        })        
    },
    getQuiz(){
         axios
        .get("/quiz/client/started/getquiz/"+this.quizProp.id)
        .then((res) => {
            this.quiz = res.data; 
            this.handleShuffle("NO") 
            this.randomNum = Math.random()          
            this.nextQuestion()
        })       
    },
    nextQuestion(){
        this.randomNum = Math.random()
        this.questionData.forEach((q, index) => {
            if(q.id == this.questionItems[0].id){             
               this.initialPage = index+2
            }
        });
        this.saveTime()
    },
    previousQuestion(){
        this.randomNum = Math.random()
        this.questionData.forEach((q, index) => {
            if(q.id == this.questionItems[0].id){             
               this.initialPage = (index+2) - 2
            }
        });
        this.saveTime()
    },
    onChangePage(questionItems) {
        this.randomNum = Math.random()
        this.questionItems = questionItems;
         this.saveTime()
    },
    shuffle(array) {
        var currentIndex = array.length, temporaryValue, randomIndex;

        // While there remain elements to shuffle...
        while (0 !== currentIndex) {
            // Pick a remaining element...
            randomIndex = Math.floor(Math.random() * currentIndex);
            currentIndex -= 1;

            // And swap it with the current element.
            temporaryValue = array[currentIndex];
            array[currentIndex] = array[randomIndex];
            array[randomIndex] = temporaryValue;
        }
        

    return array;
    },
    handleShuffle(getShuffle){ 
        if(this.quiz.enable_random == 'yes'){
            var UnDoneQuestions = []
            var DoneQuestion = [] 
            var AllQuestions = this.quiz.questions   
            AllQuestions.forEach((e) => {
                if(e.answer.length == 0){
                    UnDoneQuestions.push(e)
                } else {
                    DoneQuestion.push(e)
                }
            });
            AllQuestions = []
            DoneQuestion.forEach(e => {
                AllQuestions.push(e) 
            });    
            UnDoneQuestions = this.shuffle(UnDoneQuestions)
            UnDoneQuestions.forEach(e => {
                AllQuestions.push(e) 
            });

            if (getShuffle == "YES") {
                this.questionData = AllQuestions
            }

            this.questionData.forEach((e,index) => {
                    if(e.id == AllQuestions[index].id){
                        e.answer = AllQuestions[index].answer
                    }
            });
        } else {
             this.questionData = this.quiz.questions
        }
    },

  },
  created() {
    
  },
  beforeMount: function(e) {
    axios
        .get("/quiz/client/started/checkRoute", {
            params: {
                id: this.quizProp.id,
                user_id: this.user_id
            }
        })
        .then((res) => {
            this.quiz = res.data; 
            this.handleShuffle("NO"); 
            this.randomNum = Math.random();          
            this.nextQuestion();
        })
        .catch((error) => {
            console.error(error);
        });
    
  },
  mounted: function () {
    window.onpopstate = (event) => {
        
        const newUrl = '/quiz/quiz-list'; 
        window.history.replaceState({}, document.title, newUrl);
        this.$inertia.visit(newUrl);
    };
    this.handleShuffle("YES")
    
    
    this.endTime = this.quizProp.quiz_time_spent[0] ? moment().add(this.quizProp.duration, 'm').subtract(this.quizProp.quiz_time_spent[0].minutes, 'm').subtract(this.quizProp.quiz_time_spent[0].seconds, 's') :  moment().add(this.quizProp.duration, 'm')
    
    // window.onbeforeunload = function(){
    //     eventBus.$emit("saveTimeEvent");             
    // }

    // var blurCount = 0
    // window.onblur = function(){            
    //     blurCount = blurCount + 1 
    //     if(blurCount == 1){
    //         window.alert('You just left this page.')
    //     }
    //     if(blurCount == 2){
    //         window.alert('If you leave this page one more time your quiz will end.')
    //     }
    //     if(blurCount == 3){
    //         eventBus.$emit("endExamEvent"); 
    //     } 
    // }

    // eventBus.$on('saveTimeEvent', ()=>{      
    //     this.saveTime()
    // })
    // eventBus.$on('endExamEvent', ()=>{      
    //     this.endExam()
    // })

  },

}
</script>