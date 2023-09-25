<template>
  <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <div class="row mb-3">
            <div class="col-md-4 col-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Term</span>
                </div>
                <select class="custom-select form-control" v-model="filter.sessionTermID" >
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
              <input type="checkbox" class="form-check-input" id="exampleCheck1" v-model="newHomework" >
              <label class="form-check-label mr-4" for="exampleCheck1">New Homework</label>
            </div>
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="exampleCheck2" v-model="historyHomework" >
              <label class="form-check-label" for="exampleCheck2">Attempted Homework</label>
            </div>
          </div>
            <div class="row p-3 ">              
                <div class="col-md-12 scroll-area-xl">
                  <div v-if="Homeworks == ''"
                  class="alert alert-info text-center">
                    <b>No New Homework</b>
                  </div>
              <div class="">
                  <table  class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                  >
                    <thead>
                      <tr>
                        <th width="4%">#</th>
                        <th>Title</th> 
                        <th width="9%">No of Questions</th> 
                        <th>Closing Date</th> 
                        <th>Created By</th> 
                        <th width="10%">Status</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(qz, index) in Homeworks" :key="index" v-if="newHomework != false">
                        <td > {{index + 1}}  </td>
                        <td> {{qz.title}} </td>
                        <td> {{qz.questions.length}} </td>
                        <td> {{qz.closing_date}} </td>
                        <td> {{qz.lname}} {{qz.fname}} </td>
                        <td>
                          <div class="ml-1 badge badge-pill badge-success"> new </div>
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
                                      @click="attemptHomework(qz.id)"
                                    >
                                      <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                      <span>Do Homework</span>
                                    </button>
                                  </div>                 
                                </b-dropdown>
                              </div>
                        </td>                 
                      </tr> 
                      <tr v-for="(qz, i) in Homeworkes" :key="'a' +i" v-if="historyHomework != false">
                        <td> {{Homeworks.length + i + 1}}  </td>
                        <td> {{qz.title}} </td>
                        <td> {{qz.questions.length}} </td>
                        <td> {{qz.lname}} {{qz.fname}} </td>
                        <td> {{qz.closing_date}} </td>
                        <td>
                          <div class="ml-1 badge badge-pill badge-info"> Elasped </div>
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
                                      @click="homeworkReport(qz.id)"
                                    >
                                      <i class="pe-7s-mail-open-file icon-gradient bg-primary mr-2"></i>
                                      <span>View Homework</span>
                                    </button>
                                  </div>                         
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
          Homeworks:{},
          Homeworkes:{},
          sesterm:{},
          historyHomework:true,
          newHomework:true,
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
     getNewHomework(url = false){
      this.loading = true;
      let uri = url ? url : this.$route("homework.admin.get-new-homeworks");
      axios
        .post(uri, {filters: this.filter})
        .then((res) => {
          this.Homeworks = res.data;
          this.loading = false;         
        })
        .catch((err) => {
          swal("Error", "No Homework found", "error");
        })
        .finally(() => {
          // this.POSloading = false;
        });
     },

     getHomeworkHistory(url = false){
      this.loading = true;
      let uri = url ? url : this.$route("homework.admin.get-homework-history");
      axios
        .post(uri, {filters: this.filter})
        .then((res) => {
          this.Homeworkes = res.data;
          this.loading = false;         
        })
        .catch((err) => {
          swal("Error", "No Homework found", "error");
        })
        .finally(() => {
          // this.POSloading = false;
        });
     },
     homeworkReport(id){
       this.$inertia.visit("/homework/client/show-report/" + this.$page.auth.user.id + "/" + id);
     },
     attemptHomework(id){
       Inertia.visit(this.$route("homework.client.attempt", id));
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
      this.getHomeworkHistory();
      this.getNewHomework();
    },
    },
    mounted(){
      this.getAllTerm();
    },
}
</script>

<style scoped>

</style>