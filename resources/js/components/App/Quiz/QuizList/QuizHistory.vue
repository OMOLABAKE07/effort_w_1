<template>
  <div>
    <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-ribbon icon-gradient bg-plum-plate"></i>Quiz History  &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Quiz Category"
              triggers="hover focus"
              :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
          </b-popover>

          <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
              <span slot="button-content">
                <font-awesome-icon icon="th" />
              </span>
              <div>
                <button
                  type="button"
                  tabindex="0"
                  class="dropdown-item"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Add Quiz Category</span>
                </button>
              </div>
            </b-dropdown>
          </div> -->

        </div>
        <div class="card-body">  
          <!-- <div class="row mb-3">
            <div class="col-md-6 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Name Filter</span>
                </div>
                <input
                  type="text"
                  placeholder
                  class="form-control"
                />
              </div>
            </div>
          </div> -->

          <div class="row p-3">              
              <div class="col-md-12 table-responsive">
                <div v-if="Quizs == ''"
                 class="alert alert-info text-center">
                  <b>No Quiz Attempted</b>
                </div>
                <table v-else class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                 >
                  <thead>
                    <tr>
                      <th width="4%">#</th>
                      <th>Name</th> 
                      <th>Duration (Min)</th> 
                      <th>Created By</th> 
                      <th>Closing Date</th> 
                      <th width="10%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(qz, index) in Quizs" :key="index" >
                      <td> {{index + 1}}  </td>
                      <td> {{qz.title}} </td>
                      <td> {{qz.duration}} </td>
                      <td> {{qz.lname}} {{qz.fname}} </td>
                      <td> {{qz.closing_date}} </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': qz.status == 'active',
                                    'badge-danger': qz.status == 'inactive' }"> {{qz.status}} </div>
                      </td>                       
                       
                      <td>
                           <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="quizReport(qz.id)"
                                  >
                                    <!-- @click="setCurrent(qz); $bvModal.show('scoreBreakdown')" -->
                                    <i class="pe-7s-mail-open-file icon-gradient bg-primary mr-2"></i>
                                    <span>View Quiz</span>
                                  </button>
                                </div>                         
                                <!-- <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="setCurrent(qz); $bvModal.show('rate-quiz')"
                                  >
                                    <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                    <span>Rate Quiz</span>
                                  </button> 
                                </div> -->
                                <!-- <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                  >
                                    <i class="pe-7s-switch icon-gradient bg-love-kiss mr-2"></i>
                                    <span>Deactivate</span>
                                  </button>
                                </div>                               -->
                              </b-dropdown>
                            </div>
                      </td>                 
                    </tr>                
                  </tbody>
                </table>
              </div>
          </div>       
        </div>
        <div class="d-block text-right card-footer">
          <!-- <pagination :links="paymentNames.links" v-on:fetchDataFrom="getNextPage($event)"></pagination> -->
        </div>
      </div>

      <!-- rate quiz modal  -->
        <b-modal id="rate-quiz" hide-footer size="sm">
          <template v-slot:modal-title>
            Rate Quiz
            <b-badge href="#" variant="info" id="ratequiz" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'ratequiz'"
            :placement="'right'"
            title="Rate Quiz"
            triggers="hover focus"
            :content="'Students and staff can rate Quiz.'"
          ></b-popover>
            <rateQuiz :my_modal="this.$bvModal" :current_quiz="current_quiz"/>
        </b-modal>
      
        <!-- View Quiz Breakdown Modal  -->
        <b-modal id="scoreBreakdown" hide-footer>
            <template v-slot:modal-title>
              Quiz Report <b-badge href="#" variant="info" id="quizReportHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover :target="'quizReportHelp'"
                    :placement="'right'"
                    title="Quiz Report"
                    triggers="hover focus"
                    :content="'Here a detailed breakdown of the Quiz questions and answers is presented'">
                </b-popover>
            </template>

            <studentScoreBreakdown :my_modal="this.$bvModal" :currentexamined="current_quiz" :questioncount="4"/>
            
        </b-modal> 
      
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { Inertia } from '@inertiajs/inertia';
import Vue from 'vue';
import rateQuiz from "./RateQuiz";
import studentScoreBreakdown from "../Report/StudentScoreBreakdown";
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
    components: {
        VueElementLoading,  
        "font-awesome-icon": FontAwesomeIcon, 
        rateQuiz,
        studentScoreBreakdown,
    },
    data(){
        return {
            loading: false,
            Quizs:{},
            current_quiz:{},
        }
    },
    methods: {
     //set current live class
      setCurrent(quiz) {
        this.current_quiz = quiz;
      },
     getQuizHistory(url = false){
      this.loading = true;
      let uri = url ? url : this.$route("quiz.admin.get-quiz-history");
      axios
        .get(uri)
        .then((res) => {
          this.Quizs = res.data;
          this.loading = false;         
        })
        .catch((err) => {
          swal("Error", "No Quiz found", "error");
        })
        .finally(() => {
          // this.POSloading = false;
        });
     },
     quizReport(id){
       this.$inertia.visit("/quiz/client/show-report/" + id + "/" + this.$page.auth.user.id);
     }
    },
    mounted(){
      this.getQuizHistory();
    },
}
</script>

<style scoped>

</style>