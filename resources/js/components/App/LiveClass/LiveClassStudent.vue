<template>
  <div>
      <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="header-icon pe-7s-video icon-gradient bg-plum-plate"></i>Live Class  &nbsp; <b-badge href="#" variant="info" id="liveClass" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'liveClass'"
                :placement="'right'"
                title="Live Class"
                triggers="hover focus"
                :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
            </b-popover>
        </div>
       <div class="card-body">
         <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important">
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">Live Classes</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span> {{ClassCount.classCount}} </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">Student Participation</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span>{{ClassCount.totalJoined}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">Scheduled Live Classes</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span>{{ClassCount.scheduledClass}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3" >
                <div class="card mb-3 widget-content" style="height:80px">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">Ongoing Live Classes</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span>{{ClassCount.ongoingClass}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" > Subject</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.selectedSubj" @change="getLiveClass(); getClassCount()">
                        <option value="">-- Select Subject --</option>
                        <option v-for="(subj,index) in class_subject" :key="index" 
                        :value="subj.subject_id">{{subj.subject_name}}</option>
                    </select>
                </div>
            </div>
            </div><br><br>
           <div class="row" >              
              <div class="col-md-12">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                       v-if="liveClasses.data != ''">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Subject</th>
                      <th>Topic</th>
                      <th width="10%">Date</th>
                      <th width="10%">Start Time</th>
                      <th width="10%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(live, index) in liveClasses.data" :key="index">
                      <td>{{index + 1 }}</td>
                      <td> {{live.subject_name}} </td>
                      <td> {{live.topic}} </td>
                      <td> {{live.date}} </td>
                      <td>{{live.time}}</td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': live.status == '1',
                                'badge-danger': live.status == '3',
                                'badge-info': live.status == '2' }">
                            <span v-if="live.status == '1'"> ONGOING</span>
                            <span v-if="live.status == '2'"> SCHEDULED</span>
                            <span v-if="live.status == '3'"> ELASPED</span>   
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
                                       @click="OpenUrl(live.meeting_url); JoinCount(live)"
                                       v-if="live.status == '1'"
                                  >
                                      <i class="pe-7s-video icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>join Class</span>
                                  </button>

                                  <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="setCurrent(live); $bvModal.show('rate-class')"
                                      v-if="live.status != '2'"
                                  >
                                      <i class="pe-7s-star icon-gradient bg-happy-itmeo mr-2"></i>
                                      <span>Rate Class</span>
                                  </button>

                              </b-dropdown>
                          </div>
                      </td>                    
                    </tr>
                  </tbody>
                </table>
                <div v-if="liveClasses.data == '' "  class="alert alert-info text-center">
                  <b>No Live Class Set</b>
                </div>
                <div v-if="liveClasses.data != '' " class="card-footer">
                  <pagination :links="liveClasses.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
              </div>
          </div>
        </div>
       </div> 
      </div>

        <!-- rate live class modal  -->
        <b-modal id="rate-class" hide-footer size="sm">
          <template v-slot:modal-title>
            Rate Live Class
            <b-badge href="#" variant="info" id="rateclass" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'rateclass'"
            :placement="'right'"
            title="Rate Live Class"
            triggers="hover focus"
            :content="'Students can rate Live Class Performance.'"
          ></b-popover>
            <rateLiveClass :my_modal="this.$bvModal" :live="current_live"/>
        </b-modal>
  </div>
</template>

<script>
import Vue from 'vue'
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import createLiveClass from "./CreateLiveClass";
import editLiveClass from "./EditLiveClass";
import rateLiveClass from "./RateLiveClass";
import meetingLink from "./EditMeetingLink"
import rate from 'vue-rate'
import 'vue-rate/dist/vue-rate.css'
Vue.use(rate);
import Pagination from "@/AppLayouts/Components/Pagination.vue";


export default {
components:{
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    createLiveClass,
    editLiveClass,
    rateLiveClass,
    meetingLink,
    Pagination,
},

data () {
return {  
  loading: false,
  disable:true,
  getSubjectLoading:false,
  filter: {
    selectedSubj:"",
  },
  current_live:{},
  subj_id:"",
  ClassCount:0,
  class_descriptions:{},
  class_subject:{},
  liveClasses:{},
}},
methods: {
  //set current live class
  setCurrent(live) {
    this.current_live = live;
  },
  OpenUrl(url){
    window.open(url,'popup','width=600,height=600'); return false;
  },

  //func to get subjects
  getSubject(){
      this.getSubjectLoading = true;
      axios
      .get("/live_class/student/subject" )
      .then((res) => {
          this.class_subject = res.data;
      })
      .catch((err) => {
        // swal("Error", this.getMessage("failedMessage"), "error");
      })
      .finally(() => {
        this.getSubjectLoading = false;
      });
  },

  // get all live classes
  getLiveClass(filters = null, url = false) {
    this.updateStatus();
        this.loading = true;
        let uri = url ? url : this.$route("liveclass.get.student.liveclasses");
        axios
          .post(uri, { filters: this.filter }) 
          .then((res) => {
          this.liveClasses = res.data;
          
          })
          .catch((err) => {
          // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
          })
          .finally(() => {
          this.loading = false;
          });
      
  },

  //func to update status
  updateStatus(){
      this.loading = true;
    axios
    .get("/live_class/status/update")
    .then((res) => {
    })
    .catch((err) => {
      // swal("Error", this.getMessage("failedMessage"), "error");
    })
    .finally(() => {
      this.loading = false;
    });
  },

  //get next page 
  getNextPage(k) {
      this.getLiveClass(this.filter,k);
  },

  // get all live classes
  getClassCount(filters = null, url = false) {
        this.loading = true;
        let uri = url ? url : this.$route("liveclass.get.student.liveclasses.count");
        axios
          .post(uri, { filters: this.filter }) 
          .then((res) => {
          this.ClassCount = res.data;
          })
          .catch((err) => {
          // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
          })
          .finally(() => {
          this.loading = false;
          });
      
  },
      
  //populate user monitors table when a student joins a class
  JoinCount(live){
      axios({
          method: 'post',
          url: this.$route("liveclass.student.join.class"),
          data: { 
              class_id: live.id,
          }            
      }) 
        .then(({ data }) => {
            this.$emit("class-Joined");
            this.closeMe();
        })
        .catch((err) => {
        })
        .finally(() => {
        });
  },
      
},
mounted(){
  
  this.getLiveClass(this.filter);
  this.getSubject();
  this.getClassCount(this.filter);
},
created() {
this.updateStatus();
}


}
</script>

<style >
 .ratingstyle .Rate__star  {
    padding: 0 !important
  }
</style>