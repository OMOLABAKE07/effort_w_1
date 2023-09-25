<template>
  <div>
       <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="header-icon pe-7s-calculator icon-gradient bg-plum-plate"></i>{{quizData.title}} report  &nbsp; <b-badge href="#" variant="info" id="reportTable" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'reportTable'"
                :placement="'right'"
                title="Quiz Report"
                triggers="hover focus"
                :content="'Here the Quiz creator can see list of participants that took the Quiz'">
            </b-popover>          
        </div>
       <div class="card-body">        
        <div class="card-body">
           <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Name Filter</span>
                        </div>
                        <input
                        type="text"                       
                        v-on:keyup.enter="searchData" v-model="filter.search"                       
                        class="form-control"
                        />
                    </div>
                </div>
                <div class="col-12 col-md-8 mb-3 text-right">
                    <button v-if="userHasPermission('quiz.admin.create.library')" type="button" tabindex="0" class="btn btn-alternate mr-2"
                        @click="clearAllScores()">
                        <i ></i>
                        <span>Reset All Quiz Score</span>
                    </button>
                    <button class="btn btn-alternate mr-2" @click="printDemo">Print Scoresheet</button>
                    <inertia-link class="btn btn-info" :href="'/quiz/report/analytics/' + quizData.id" target='_blank'>
                        View Performance Analytics
                    </inertia-link>
                    <button class="btn btn-success mr-2" @click="exporToExcel()">Export to Excel</button>
                </div>                
            </div><br>
          <div>
           <div class="row scroll-area-lg">              
              <div class="col-md-12">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="filteredData.length">
                  <thead>
                    <tr>
                        <th>#</th>
                        <th width="5%">Image</th>
                        <th>Student</th>
                        <th>Quiz Score</th>
                        <th>Student Score</th>
                        <th>Total No. of Question</th>
                        <th>Time Used</th>     
                        <th>Time Started</th>                         
                        <th>Action</th> 
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(examined, index) in filteredData" :key="examined.id">
                        <td>{{index+1}}</td>
                        <td>
                            <div class="img mx-2">
                                <a href="" target="_blank"><img class="img-fluid rounded-circle" 
                                    :src="examined.image" 
                                    alt="Examinee Image"></a>
                            </div>
                        </td>
                        <td>{{examined.fullname}} <br> {{examined.user_id == null ? '-' : examined.user_id}}</td>
                        <td>{{totalMark}}</td>
                        <td>{{examined.score}}</td>                        
                        <td>{{questionCount}}</td>
                        <td>{{examined.timeSpent}}</td>
                        <td>{{examined.time_started | moment("dddd, Do MMM. YYYY, h:mm a")}}</td>                                            
                        <td>
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                    <span slot="button-content">
                                    <font-awesome-icon icon="th" />
                                    </span>                                    

                                    <button v-if="userHasPermission('quiz.admin.create.library')"
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"  
                                        @click="$bvModal.show('scoreBreakdown'); setCurrentExamined(examined)"                                 
                                    >
                                        <i class="pe-7s-news-paper icon-gradient bg-alternate mr-2"></i>
                                            <span>Score Breakdown</span>
                                        
                                    </button>

                                    <button v-if="userHasPermission('quiz.admin.create.library')"
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"  
                                        @click="clearScores(examined); setCurrentExamined(examined)"                                 
                                    >
                                        <i class="pe-7s-news-paper icon-gradient bg-alternate mr-2"></i>
                                            <span>Reset Quiz Score</span>
                                    </button>

                                    <button v-if="userHasPermission('quiz.admin.create.library') && (progId[0] != null && divId != null)"
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"  
                                        @click="$bvModal.show('export-modal'); setCurrentExamined(examined)"                                 
                                    >
                                        <i class="pe-7s-news-paper icon-gradient bg-alternate mr-2"></i>
                                            <span>Export Score to Result</span>
                                    </button>

                                </b-dropdown>
                            </div>
                        </td>                    
                    </tr>
                  </tbody>
                </table>            
                <!-- <div v-if="liveClasses.data != '' " class="card-footer">
                  <pagination :links="liveClasses.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div> class="scroll-area-lg"-->

                <div class="alert alert-info text-center" v-else>
                    <h5>No Record</h5>
                </div>
              </div>
          </div>
            <vue-easy-print tableShow ref="easyPrint">
                <div class="row score-sheet" id="scoreSheetDiv" style="display: none">
                    <div class="col-12">
                        <PrintHeaderInfo/>
                        <div class="text-center mb-4">
                            <h4><b><span style="text-transform: capitalize">{{quizData.title}}</span> Score Sheet</b></h4>
                        </div>
                        <div class="row mb-4">
                            <div class="col-6 mb-2">Quiz Date:&nbsp; &nbsp; <b>{{quizData.created_at | moment("dddd, Do MMM. YYYY, h:mm a")}}</b></div>
                            <div class="col-6 mb-2">Quiz Score:&nbsp; &nbsp; <b>{{totalMark}}</b></div>
                            <div class="col-6 mb-2">Total Quiz Question:&nbsp; &nbsp; <b>{{questionCount}}</b></div>
                            <div class="col-6 mb-2">Highest Score:&nbsp; &nbsp; <b>{{highestScore}}</b></div>
                            <div class="col-6 mb-2">Lowest Score:&nbsp; &nbsp; <b>{{lowestScore}}</b></div>
                        </div>
                    </div>
                    <div class="col-12">
                    <table class="table table-sm table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th width="7%">Image</th>
                            <th>Student</th>
                            <th width="15%">No. of Questions</th>
                            <th width="10%">Score</th>
                            <th width="10%">Time Used</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(examined, index) in filteredData" :key="examined.id">
                            <td>{{index+1}}</td>
                            <td>
                                <div class="img mx-2">
                                    <a href="" target="_blank"><img class="img-fluid rounded-circle" 
                                        :src="examined.image" 
                                        alt="Examinee Image"></a>
                                </div>
                            </td>
                            <td>{{examined.fullname}} &nbsp;{{examined.user_id == null ? '-' : '(' + examined.user_id + ')'}}</td>
                            <td>{{questionCount}}</td> 
                            <td>{{examined.score}}</td>
                            <td>{{examined.timeSpent}}</td>                  
                        </tr>
                    </tbody>
                    </table>
                    </div>
                </div>
            </vue-easy-print>
        </div>
        </div>
       </div> 
      </div>

    <!-- View Quiz Breakdown Modal  -->
    <b-modal id="scoreBreakdown" hide-footer v-if="userHasPermission('quiz.admin.create.library')" size="lg">
        <template v-slot:modal-title>
           {{quizData.title}} <b-badge href="#" variant="info" id="quizReportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'quizReportHelp'"
                :placement="'right'"
                title="Quiz Score Breakdown"
                triggers="hover focus"
                :content="'Here a detailed breakdown of the Quiz questions and answers is presented'">
            </b-popover>
        </template>
        <studentScoreBreakdown :my_modal="this.$bvModal" :currentexamined="currentExamined" :questioncount="questionCount" :totalMark="totalMark"/>    
    </b-modal>

    <!-- Export Quiz Score Modal  -->
    <b-modal id="export-modal" hide-footer v-if="userHasPermission('quiz.admin.create.library')" size="md">
        <template v-slot:modal-title>
           {{quizData.title}} <b-badge href="#" variant="info" id="exportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'exportHelp'"
                :placement="'right'"
                title="Export Quiz Score to Result"
                triggers="hover focus"
                :content="'Export Participant Quiz score to Result'">
            </b-popover>
        </template>
        <ExportScore :my_modal="this.$bvModal" :currentexamined="currentExamined" :divId="divId"
            :quizTotalMark="totalMark" :quizTitle="quizData.title" :progId="progId[0]"
        />    
    </b-modal>       
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { Inertia } from '@inertiajs/inertia';
import rate from 'vue-rate'
import 'vue-rate/dist/vue-rate.css'
import Vue from 'vue'
Vue.use(rate);
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import studentScoreBreakdown from "./StudentScoreBreakdown"
import toastr from "toastr";
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
import { library } from "@fortawesome/fontawesome-svg-core";
import ExportScore from './ExportScore';
import vueEasyPrint from "vue-easy-print";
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
        quizData: Object, 
        examinedData: Array, 
        questionCount: Number,
        totalMark: Number,
        progId:Array,
        divId: Number
    },
    components:{
        VueElementLoading,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
        studentScoreBreakdown,
        PrintHeaderInfo,
        ExportScore,
        'vue-easy-print' : vueEasyPrint,
    },
    data() {
        return {
            loading: false,
            currentExamined: {},
            filter: {
                search: ''
            },
            highestScore: '',
            lowestScore: ''
        }
    },
    methods: {
        setCurrentExamined(examined){
            this.currentExamined = examined;
        },
        calculateTime(minutes, seconds){
            if(seconds >= 60){
                let min = parseInt(minutes);
                let sec = parseInt(seconds);
                let final_value = (sec / 60) + min;
                if (final_value % 1 === 0){
                    let time = final_value+':'+'00';
                    return time;
                }
                else {
                    let time_to_string = final_value.toString();
                    let time_array =time_to_string.split(".");
                    let time_min = time_array[0];
                    if (parseInt(time_array[1]) > 60){
                        let seconds_string = '0.' + time_array[1];
                        let seconds_decimal = Number(seconds_string);
                        let seconds = (seconds_decimal * 60).toFixed(2); 
                        let seconds_array = seconds.split(".");
                        let time_sec =seconds_array[0];
                        let time = time_min + ':' + time_sec; 
                        return time;
                    } else {
                        let time = time_min + ':' + time_array[1];
                        return time;
                    }
                }
                // let time_to_string = final_value.toFixed(2);
                // let time_array =time_to_string.split(".");
                // return time_array[0] + ':' + time_array[1];
            }else{
                let time = minutes + ':' + seconds;
                return time;
            }
        },
        clearScores(data){
            this.loading = true;
            this.$swal({
                icon: "warning",
                title: "Clear Student Quiz Score",
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                axios.post("/quiz/admin/quiz/scores/delete", {
                        quizId: this.quizData.id,
                        userId: data.examinee_id
                    })
                    .then((res) => {
                        toastr["success"](this.getMessage("SuccessMessage"),"Success");
                        window.location.reload();
                    })
                    .catch((err) => {
                        this.$swal("Error", 'Cannot clear Quiz Score.', "error");
                        this.loading = false;
                    });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },

        clearAllScores() {
            this.loading = true;
            this.$swal({
                icon: "warning",
                title: "Clear All Student Quiz Score",
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    axios.post("/quiz/admin/quiz/all_scores/delete", {
                        quizId: this.quizData.id,
                        
                    })
                        .then((res) => {
                            toastr["success"](this.getMessage("SuccessMessage"), "Success");
                            window.location.reload();
                        })
                        .catch((err) => {
                            this.$swal("Error", 'Cannot clear Quiz Score.', "error");
                            this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },
        printPage(){
            this.$htmlToPaper("scoreSheetDiv");
        },
        printDemo(){
            this.$refs.easyPrint.print();
        },
        getMinY(arrayData) {
            this.lowestScore = arrayData.reduce((min, data) => data.score < min ? data.score : min, arrayData[0].score);
        },
        getMaxY(arrayData) {
            this.highestScore = arrayData.reduce((max, p) => p.score > max ? p.score : max, arrayData[0].score);
        },
        exporToExcel() {
            let data = this.examinedData.map(el => {
                return {
                    fullName: el.fullname,
                    userId: el.user_id,
                    score: el.score,
                }
            })
            
            axios({
                url: this.$route('quiz.admin.export'),
                method: 'post',
                data: {data, quiz:this.quizData},
                responseType: 'blob',
            }).then((response) => {
                var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                var fileLink = document.createElement('a');

                fileLink.href = fileURL;
                fileLink.setAttribute('download', 'quiz Report.xlsx');
                document.body.appendChild(fileLink);

                fileLink.click();
            });
            // console.log(data);
            // console.log(this.quizData);
        },
    },
    created() {
        this.examinedData.forEach(examined => {
            if (examined.mname == null) {
              Object.assign(examined, {
                fullname: examined.lname + "  " + examined.fname,
              });
            } else {
              Object.assign(examined, {
                fullname:
                  examined.lname + "  " + examined.fname + "  " + examined.mname,
              });
            }
            Object.assign(examined, { timeSpent: this.calculateTime(examined.minutes, examined.seconds)});
        })

        this.getMinY(this.examinedData);
        this.getMaxY(this.examinedData);
    },
    mounted() {
        if(this.examinedData.length == 0){
            Inertia.visit("/quiz/admin/library");
        }
    },
    computed: {
        filteredData: function () {
            return this.examinedData.filter((student) => {
                return student.fullname
                .toLowerCase()
                .match(this.filter.search.toLowerCase());
            });
        }
    }
}
</script>

<style scoped>
    @media Print{
        .score-sheet{
            display: block !important
        }
    }
</style>