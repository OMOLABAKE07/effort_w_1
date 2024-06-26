<template>
  <div>
       <div class="main-card mb-4 card">
        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="header-icon pe-7s-culture icon-gradient bg-primary"></i>Homework Bank  &nbsp; <b-badge href="#" variant="primary" id="homeworkLibrary" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'homeworkLibrary'"
                :placement="'right'"
                title="Homework Bank"
                triggers="hover focus"
                :content="'Manage Homework here '">
            </b-popover>
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
              <!-- v-if="userHasPermission('homework.admin.create.library')" -->
            <button class="btn btn-alternate mr-3"
               @click="$bvModal.show('createName')"><i class="pe-7s-plus"></i> Create Homework 
            </button>      
                
          </div>
        </div>
       <div class="card-body">
         <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important">
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">Homework</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span> {{filteredHomework.length}} </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Average  </div>
                            <div class="widget-subheading"> Participation</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span v-if="filteredHomework.length > 0">{{averageParticipation}}</span>
                                <span v-else>0</span>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Average  </div>
                            <div class="widget-subheading"> Homework / Category</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span v-if="filteredHomework.length > 0">{{homeworkCat}}</span>
                                <span v-else>0</span>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Average Ratings</div>
                            <div >
                                <rate :length="5" :value="stats.averageRate"  :readonly="true" class="ratingstyle" />
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span v-if="filteredHomework.length > 0">{{avr}}</span>
                                <span v-else>0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
           <div class="row">
               <div class="col-12  col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Session</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.stid">
                            <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                        </select>
                    </div>
                </div> 
                <div class="col-12 col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Category</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.cid" required>
                            <option value="">-- All Category -- </option>                           
                            <option v-for="(c, index) in categories" :key="index" :value="c.id">{{c.name}}</option>                   
                        </select>
                    </div>
                </div>  
                 
                <div class="col-12 col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Title Filter</span>
                        </div>
                        <input
                        type="text"
                        v-model="filter.search"
                        v-on:keyup.enter="searchData"
                        placeholder
                        class="form-control"
                        />
                    </div>
                </div>            
            </div><br><br>
          <div>
           <div class="row" v-if="filteredHomework.length > 0" >          
                  
              <div class="col-md-12">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>No. of Questions</th>
                        <th>Participants</th>     
                        <th v-if="showCreatedBy">Created By</th>  
                        <th>Rating</th> 
                        <th>Enable Report</th>                 
                        <th>Status</th> 
                        <th>Action</th> 
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(homework, index) in filteredHomework" :key="index">
                      <td>{{index + 1}}</td>
                      <td>{{homework.title}}</td>
                      <td>{{homework.category.name}}</td>
                      <td>{{homework.questions.length}}</td>
                      <td>expected: {{homework.students}} <br> number: {{homework.totalParticipated.length}} </td>
                      <!-- Participated: {{homework.homework_duration.length}} <br> -->
                      <td v-if="showCreatedBy">{{homework.user.lname + ' ' + homework.user.fname}}</td>
                      <td><rate :length="5" :value="homework.avgRating"  :readonly="true" class="ratingstyle" /></td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': homework.view_report == 'yes',
                                'badge-info': homework.view_report == 'no'}">
                            {{homework.view_report}}
                         </div>
                       </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': homework.status == 'active',
                                'badge-info': homework.status == 'inactive'}">
                            <span v-if="homework.status == 'active'"> LIVE</span>
                            <span v-if="homework.status == 'inactive'">NOT LIVE</span>
                         </div>
                       </td>                      
                      <td>
                          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                  <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                  </span>

                                  <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"  
                                      @click="$bvModal.show('edit-homework'); setCurrentHomework(homework)"
                                  >
                                      <i class="pe-7s-pen icon-gradient bg-info mr-2"></i>
                                        <span>Edit Homework</span>
                                      
                                  </button>
                                  
                                  <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item" 
                                      v-if="homework.status == 'inactive' && homework.questions.length > 1"
                                      @click="changeHomeworkStatus(homework,'active')"
                                  >
                                  <!-- v-if="homework.status == 'inactive' && homework.questions.length > 4 && userHasPermission('homework.admin.create.library')" -->
                                      <i class="pe-7s-paper-plane icon-gradient bg-success mr-2"></i>
                                        <span>Set to Live</span>
                                      
                                  </button>

                                 <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"  
                                        v-if="homework.status == 'active'"
                                        @click="changeHomeworkStatus(homework,'inactive')"
                                  >
                                  <!-- && userHasPermission('homework.admin.create.library') -->
                                      <i class="pe-7s-close-circle icon-gradient bg-danger mr-2"></i>
                                        <span>Remove from Live</span>
                                      
                                  </button>

                                  <inertia-link
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"  
                                         
                                       :href="'/homework/admin/manage/'+homework.id"                                
                                  >
                                  <!-- v-if="userHasPermission('homework.admin.create.library')" -->
                                      <i class="pe-7s-note icon-gradient bg-info mr-2"></i>
                                        <span>Manage Questions</span>
                                      
                                  </inertia-link>

                                  <inertia-link
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"  
                                    v-if="homework.questions.length > 1"
                                    :href="'/homework/admin/assess/'+homework.id"                                
                                  >
                                  <!-- v-if="userHasPermission('homework.admin.create.library')" -->
                                      <i class="pe-7s-check icon-gradient bg-info mr-2"></i>
                                        <span>Assess Homework</span>
                                      
                                  </inertia-link>

                                  <inertia-link
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"  
                                        
                                      :href="'/homework/admin/report/'+homework.id"                                
                                  >
                                  <!-- v-if="homework.homework_duration.length > 0 && userHasPermission('homework.admin.create.library')"  -->
                                      <i class="pe-7s-news-paper icon-gradient bg-alternate mr-2"></i>
                                        <span>View/Print Report</span>
                                  </inertia-link>

                                  <inertia-link
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"  
                                        
                                      :href="'/homework/admin/export/report/'+homework.id"                                
                                  >
                                  <!-- v-if="homework.homework_duration.length > 0 && userHasPermission('homework.admin.create.library')"  -->
                                      <i class="pe-7s-news-paper icon-gradient bg-alternate mr-2"></i>
                                        <span>Export Score to Result</span>
                                  </inertia-link>
                              </b-dropdown>
                          </div>
                      </td>                    
                    </tr>
                  </tbody>
                </table>                           
              </div>
          </div>
            <div v-else class="alert alert-info">
                <center>NO RECORD</center>
            </div>
          </div>
        </div>
            <div v-if="homework.data != '' " class="card-footer">
                <pagination :links="homework.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
       </div> 
      </div>
    <!-- create homework name  -->
    <b-modal id="createName" hide-footer size="xl" >
        <!-- v-if="userHasPermission('homework.admin.create.library')" -->
        <template v-slot:modal-title>
            Create Homework <b-badge href="#" variant="primary" id="creatNameHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'creatNameHelp'"
                :placement="'right'"
                title="Create Homework"
                triggers="hover focus"
                :content="'Here a teacher can create homework'">
            </b-popover>
        </template>
        <createName :my_modal="this.$bvModal" @homeworkCreated="showAdded"/>      
    </b-modal>      

    <!-- Edit homework Details  -->
    <b-modal id="edit-homework" hide-footer size="xl" >
        <!-- v-if="userHasPermission('homework.admin.update.library')" -->
        <template v-slot:modal-title>
            Edit homework <b-badge href="#" variant="primary" id="edithomeworkHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'edithomeworkHelp'"
                :placement="'right'"
                title="Update homework"
                triggers="hover focus"
                :content="'Update homework details here'">
            </b-popover>
        </template>

        <createName :my_modal="this.$bvModal" @homeworkUpdated="showAdded" :homework="currenthomework"/>    
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import rate from 'vue-rate'
import toastr from "toastr";
import 'vue-rate/dist/vue-rate.css'
import createName from "@/components/App/HomeWork/Create/CreateHomework"
import Vue from 'vue'
Vue.use(rate);
import Pagination from "@/AppLayouts/Components/Pagination.vue";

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

export default {
    components:{
        VueElementLoading,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
        createName,
    },
    data() {
        return {
            Loading: false,
            homework: {data: []}, 
            categories: [],
            sesterm: [],
            stats:{},
            averageParticipation:0,
            avr:0,
            homeworkCat:0,
            filter: {
                cid:'',
                stid: '',
                search: '',
            },
            currentPg: '',
            currenthomework: {},
            showCreatedBy: false
        }
    },
    methods:{
        allHomework(filters = null, url = false){
            this.Loading = true;
            let uri = url ? url : '/homework/admin/all/homework';              
            axios
            .post(uri, { filters: filters })      
            .then((res) => {
            this.homework = res.data;

            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
        },
        getAllCategories(){
            this.Loading = true;
            axios
              .get(this.$route("homework.admin.settings.get.category"))
              .then((res) => {
                this.categories = res.data;
              })
              .catch((err) => {
                // swal("Error", this.getMessage("failedMessage"), "error");
              })
              .finally(() => {
                this.Loading = false;
              });
          },
          //get all session term
        getAllSesTerm(){
            this.Loading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;    
                this.filter.stid =res.data.activeSesTerm.id  
            })
            .catch(err => {
                // swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            }); 
        },
        searchData(){
            this.allHomework(this.filter);
            this.Statistics(this.filter);

        },
        getNextPage(k) {
            this.allHomework(this.filter, k);
            this.currentPg = k
        },
        showAdded(){
            this.allHomework(this.filter, this.currentPg);
        },

        setCurrentHomework(homework){
            this.currenthomework = homework;
        },

         //change homework status
      changeHomeworkStatus(homework,status){
        this.Loading = true;
        this.$swal({
        icon: "warning",
        title: "Change Homework Status",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
            // && homework.questions.length > 4
          axios
            .get(
              "/homework/admin/homework/manage_status?id=" +
                homework.id +
                "&status=" +
                status
            )
            .then(() => {
                toastr["success"](this.getMessage("SuccessMessage"),"Success");
                this.allHomework(this.filter);
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.Loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
           this.Loading = false;
        }
      });
      },
      Statistics(filters = null, url = false){
            this.Loading = true;
            let uri = url ? url : '/homework/admin/get/stats';              
            axios
            .post(uri, { filters: filters })      
            .then((res) => {
            this.stats = res.data;
            this.avr = Math.floor(this.stats.averageRate);
            this.averageParticipation = Math.ceil(this.stats.averageParticipation);
            this.homeworkCat = this.stats.homeworkCat.toFixed(2); 
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
        },
    },
    watch:{
        'filter.stid': function(){
         this.allHomework(this.filter);
         this.Statistics(this.filter);
        },
        'filter.cid': function(){
            this.allHomework(this.filter);
             this.Statistics(this.filter);
            
        },
     
    },
    mounted(){
        this.getAllCategories();      
        this.getAllSesTerm();  
        // this.allHomework();  
        if(this.$page.auth.roles.length){
            this.showCreatedBy = this.$page.auth.roles.includes('admin');
        }

    },
    computed: {
    filteredHomework: function () {
      return this.homework.data.filter((homework) => {
        return homework.title
          .toLowerCase()
          .match(this.filter.search.toLowerCase());
      });
    },
  },
}
</script>

<style scoped>
.ratingstyle .Rate__star  {
    padding: 0 !important
  }
</style>
