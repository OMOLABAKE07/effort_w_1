<template>
  <div>
    <!-- <div class="main-card mb-4 mt-4 card"> -->
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <!-- <div class="card-header">
          <i class="header-icon pe-7s-ribbon icon-gradient bg-plum-plate"></i>New Quiz   &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Quiz Category"
              triggers="hover focus"
              :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
          </b-popover> -->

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

        <!-- </div> -->
        <!-- <div class="card-body">   -->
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

          <div class="row mb-3">
            <div class="col-md-4 col-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Term</span>
                </div>
                <select class="custom-select form-control" v-model="filter.sessionTermID" >
                    <!-- <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>  -->
                    <option
                      v-for="ses_term in sesTermAll"
                      :key="ses_term.id"
                      :value="ses_term.id"
                    >
                      {{
                        ses_term.session.sesname + " - " + ses_term.term.term_name
                      }}
                    </option>
                </select>
              </div>
            </div>

            <div class="form-check ml-2">
              <input type="checkbox" class="form-check-input" id="exampleCheck1" v-model="newQuiz" >
              <label class="form-check-label mr-4" for="exampleCheck1">New Quiz</label>
            </div>
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="exampleCheck2" v-model="historyQuiz" >
              <label class="form-check-label" for="exampleCheck2">Attempted Quiz</label>
            </div>
          </div>

          <div class="row p-3">              
              <div class="col-md-12 table-responsive">
                <div v-if="Quizs == ''"
                 class="alert alert-info text-center">
                  <b>No New Quiz</b>
                </div>
            <div class="scroll-area-xl">
                <!-- v-if="Quizs != '' && Quizes != ''"-->
                <table  class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                 >
                 <!-- v-else -->
                  <thead>
                    <tr>
                      <th width="4%">#</th>
                      <th>Name</th> 
                      <th width="9%">Duration (Min)</th> 
                      <th>Created By</th> 
                      <th>Closing Date</th> 
                      <th width="10%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(qz, index) in Quizs" :key="index" v-if="newQuiz != false">
                      <!-- <input type="text" v-model="index"> -->
                      <td > {{index + 1}}  </td>
                      <td> {{qz.title}} </td>
                      <td> {{qz.duration}} </td>
                      <td> {{qz.lname}} {{qz.fname}} </td>
                      <td> {{qz.closing_date}} </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success"> new </div>
                        <!-- <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': qz.status == 'active',
                                    'badge-danger': qz.status == 'inactive' }"> {{qz.status}} </div> -->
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
                                    @click="attemptQuiz(qz.id)"
                                  >
                                    <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                    <span>Take Quiz</span>
                                  </button>
                                </div>                         
                                <!-- <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                  >
                                    <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                    <span>Activate</span>
                                  </button>
                                </div>
                                <div>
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
                    <tr v-for="(qz, i) in Quizes" :key="'a' +i" v-if="historyQuiz != false">
                      <td> {{Quizs.length + i + 1}}  </td>
                      <td> {{qz.title}} </td>
                      <td> {{qz.duration}} </td>
                      <td> {{qz.lname}} {{qz.fname}} </td>
                      <td> {{qz.closing_date}} </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-info"> Attempted </div>
                        <!-- <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': qz.status == 'active',
                                    'badge-danger': qz.status == 'inactive' }"> {{qz.status}} </div> -->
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
        <!-- </div> -->
        <div class="d-block text-right card-footer">
          <!-- <pagination :links="paymentNames.links" v-on:fetchDataFrom="getNextPage($event)"></pagination> -->
        </div>
      <!-- </div> -->
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { Inertia } from '@inertiajs/inertia';
import Vue from 'vue';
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
    },
    data(){
        return {
          loading: false,
          sesTermAll: "",
          Quizs:{},
          Quizes:{},
          sesterm:{},
          historyQuiz:true,
          newQuiz:true,

          filter:{
            sessionTermID:"",
            selectedSubj:"",
            progId:"",
            classDescId:"",
          }
        }
    },
    methods: {
      getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
      ////get all session term
    // getAllSesterm(){
    //     this.loading = true;
    //     axios
    //     .get(this.$route("bursary.get.all-ses-term"))
    //     .then(res => {     
    //       console.log(res.data);       
    //         this.sesterm = res.data.sesterm;
    //         this.filter.sessionTermID = res.data.burActiveSesTerm.value
    //     })
    //     .catch(err => {
    //         swal("Error", "Unable to fetch Data ", "error");
    //     })
    //     .finally(er => {
    //         this.loading = false;
    //     });
    // },
     getNewQuiz(url = false){
      //  console.log(this.filter);
      this.loading = true;
      let uri = url ? url : this.$route("quiz.admin.get-new-quizzes");
      axios
        .post(uri, {filters: this.filter})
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

     getQuizHistory(url = false){
      this.loading = true;
      let uri = url ? url : this.$route("quiz.admin.get-quiz-history");
      axios
        .post(uri, {filters: this.filter})
        .then((res) => {
          this.Quizes = res.data;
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
     },
     attemptQuiz(id){
       Inertia.visit(this.$route("quiz.student.attempt", id));
     }
    },
    beforeCreate() {
    axios
      .get(this.$route("sessionterm.active"))
      .then((res) => {
        this.st_active = res.data.data.id;
        this.filter.sessionTermID = res.data.data.id;
        //this.session_term = res.data.session + ' - ' + res.data.term;
      })
      .catch((err) => {
        swal("Error", "Unable to fetch active session-term", "error");
      })
      .finally(() => {
        this.loading = false;
      });
  },
    watch : {
  'filter.sessionTermID':function() {
      this.getQuizHistory();
      this.getNewQuiz();
    },
    },
    mounted(){
      // this.getNewQuiz();
      // this.getAllSesterm();
      this.getAllTerm();

    },
}
</script>

<style scoped>

</style>