<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">E-Learning</li>
            </ol>
        </nav>         

        <div class="main-card mb-3 card shadow" v-if="userHasPermission('elearning.view')">
            <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-display1 icon-gradient bg-primary"></i>Lessons  &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover :target="'classManager'"
                    :placement="'right'"
                    title="Lesson Note"
                    triggers="hover focus"
                    :content="'Here, subject teacher can upload their lesson content of their respective subject by making use of the action button for student perusal'">
                </b-popover> 
                <div class="btn-actions-pane-right">
                        <button v-if="userHasPermission('elearning.settings')" class="btn btn-md btn-primary float-right" type="button" @click="$bvModal.show('setup')">
                        <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                            <span>Setup</span>
                        </button>
                    </div>        
            </div>
            <div class="card-body">
                <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important" v-if="userHasPermission('elearning.settings')">
                    <div class="col-md-3" >
                        <div class="card mb-3 widget-content" style="height:80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Total</div>
                                    <div class="widget-subheading">Students</div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span> {{stat.totalStudents}} </span>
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
                                    <div class="widget-subheading">Avg. Number of Students Participated</div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span>{{avgJoined}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3"  v-if="rating == true">
                        <div class="card mb-3 widget-content" style="height:80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Total</div>
                                    <div class="widget-subheading">Week Ratings</div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span>{{stat.totalRate}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3"  v-if="rating == true">
                        <div class="card mb-3 widget-content">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Average Rating</div>
                                    <rate :length="5" :value="stat.avgRating"  :readonly="true" />
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-primary">
                                        <span> {{stat.avgRating}} </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <SelectSTClassSubject :module="'Lesson Notes'" @classSubjectSelected="setSelected"/> -->
                <div class="row mb-3">

                  <!-- <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Session Term</span>
                      </div>
                      <select class="custom-select form-control" v-model="filter.selectedSesTerm" >
                          <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option> 
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Program</span>
                      </div>
                      <select class="form-control custom-select" v-model="filter.progId" @change="getClasses(filter.progId)">
                          <option v-for="prog in programmes" :key="prog.id"
                              :value="prog.id">{{prog.prog_name}}
                          </option>
                        </select>
                    </div>
                  </div> -->

                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true">
                          <i class="fa fa-spinner fa-pulse fa-1x"></i>
                        </span>
                        <span class="input-group-text" v-else>Class</span>
                      </div>
                      <select class="form-control custom-select" v-model="filter.selectedClass" @change="getSubject(filter.selectedClass)">
                          <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id" 
                          :value="class_desc.class_description_id">{{class_desc.className}}</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text" v-if="getSubjectLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                            <span class="input-group-text" v-else> Subject</span>
                          </div>
                          <select class="form-control custom-select" v-model="filter.selectedSubject" >
                              <option v-for="(subj,index) in class_subject" :key="index" 
                              :value="subj.subject_id">{{subj.subject_name}}</option>
                          </select>
                      </div>
                  </div>

                  <div class="col-md-6 mb-2" v-if="existingNotes.length > 0">
                    <div class="alert alert-info">
                      Lesson note content available from previous session. Do you want to import?
                      <button @click="importNotes" class="btn btn-alternate btn-sm ml-3">Yes, Import</button>
                    </div>
                  </div>
              </div><br>
              <div v-if="userHasPermission('elearning.add.content')" class="alert alert-warning text-center">
                <b>Note: Upload content that has been formatted using microsoft word only.</b>
              </div>
              <br>
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                    <th>Week</th>
                    <th>Teacher's Fullname</th>
                    <th>Topic</th>
                    <th v-if="userHasPermission('recorded.settings') || userHasPermission('elearning.add.content')">Stat.</th>
                    <th v-if="rating == true">Rating</th>
                    <th>Approval Status</th>
                    <th width="8%">Action </th>
                    </thead>
                    <tbody>
                    <tr v-for="ls in lessons" :key="ls.id">
                            <td>Week {{ls.week_id}} </td>
                            <td> 
                                <div v-if="ls.fname != null">
                                    {{ls.lname + ' ' + ls.fname}}
                                </div>
                                <div v-else>
                                        -
                                </div> 
                            </td>
                            <td>
                                    {{ls.topic}}
                            </td>
                            <td v-if="userHasPermission('recorded.settings') || userHasPermission('elearning.add.content')">
                                   Student: <b> {{ls.studentJoined}} of {{stat.totalStudents}} </b> <br>
                                   <!-- Video Material: <b v-if="ls.word"> {{ls.wordLength}} of 5 </b> <b v-else> 0 of 5 </b> <br> -->
                                   Material: <b v-if="ls.word"> {{ls.wordLength}} of 5 </b> <b v-else> 0 of 5 </b>
                            </td> 
                            <td v-if="rating == true">
                                <rate :length="5" :value="ls.avgRating == null ? 0 : ls.avgRating" :readonly="true" />
                            </td> 
                            <td>
                                <div class="mb-2 mr-2 badge badge-pill" :class="{ 'badge-success': ls.lsstatus == 'active', 'badge-danger':  ls.lsstatus == 'inactive', 'badge-warning':  ls.lsstatus == null }">
                                    {{ls.lsstatus == null ? 'pending' : ls.lsstatus}}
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
                                             v-if="ls.content == null"                                      
                                        >
                                            <i class="alert alert-info">No Content Added </i>
                                        </button>
                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"  
                                            @click="$bvModal.show('add-content'); setCurrent(ls);" 
                                            v-if=" userHasPermission('elearning.add.content')"                                      
                                        >
                                        <!-- (ls.wordLength < 5) && -->
                                            <i class="pe-7s-plus icon-gradient bg-primary mr-2"></i>
                                            Add New Content
                                        </button>
                                          <inertia-link
                                              type="button"
                                              tabindex="0"
                                              class="dropdown-item"                                              
                                              v-if="ls.content != null && userHasPermission('elearning.manage.content')"
                                              :href="'/learning/content?st='+ls.staff_subject_id+'&sow='+ls.scheme_of_work_id+'&stid='+filter.selectedSesTerm+'&sid='+filter.selectedSubject+'&cid='+Selectedclassid"                                                                                
                                          >
                                          <!-- filter.selectedClass.split(', ')[1] -->
                                              <i class="pe-7s-plus icon-gradient bg-primary mr-2"></i>
                                            View/Manage Content
                                          </inertia-link>
                                        <inertia-link
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item" 
                                            v-if="ls.content != null && userHasPermission('elearning.join.class')" 
                                            @click="studentJoined(ls);;" 
                                            :href="'/learning/classroom?st='+ls.staff_subject_id+'&sow='+ls.scheme_of_work_id+'&stid='+filter.selectedSesTerm+'&sid='+filter.selectedSubject+'&cid='+Selectedclassid"                                          
                                        >
                                        <!-- .split(', ')[1] -->
                                            <i class="pe-7s-right-arrow icon-gradient bg-primary mr-2"></i>
                                            Join Class
                                        </inertia-link>
                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item" 
                                            @click="$bvModal.show('rate-lesson'); setCurrent(ls);" 
                                            v-if="$page.auth.user.student && ls.lsid != null && userHasPermission('elearning.rate')"                                        
                                        >
                                            <i class="pe-7s-star icon-gradient bg-primary mr-2"></i>
                                            Rate Class
                                        </button>
                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"  
                                             v-if="ls.lsstatus == 'inactive' && ls.lsid != null && userHasPermission('elearning.approve')"
                                            @click="activateLesson(ls, 'active')"                                         
                                        >
                                            <i class="pe-7s-check icon-gradient bg-primary mr-2"></i>
                                            Approve
                                        </button>
                                    </b-dropdown>
                                </div>
                            </td>
                    </tr>                                     
                    </tbody>
                </table>
            </div>
        </div>


        <!-- Edit payname bank modal  here -->
        <b-modal id="add-content" hide-footer v-if="userHasPermission('elearning.add.content')">
          <template v-slot:modal-title>
            Add Content
            <b-badge href="#" variant="primary" id="editpayname" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'editpayname'"
            :placement="'right'"
            title="E-Learning Rating"
            triggers="hover focus"
            :content="'Here, subject teacher switch the rating button to YES to allow student give their feedback'"
          ></b-popover>

          <addContent :my_modal="this.$bvModal" :currentLesson="currentLesson" @contentAdded="getLesson"/>
        </b-modal>

        <!-- Edit payname bank modal  here -->
        <b-modal id="setup" hide-footer v-if="userHasPermission('elearning.settings')">
          <template v-slot:modal-title>
            E-Learning
            <b-badge href="#" variant="primary" id="setupinfo" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'setupinfo'"
            :placement="'right'"
            title="E-Learning Rating"
            triggers="hover focus"
            :content="'Here, subject teacher switch the rating button to YES to allow student give their feedback.'"
          ></b-popover>

          <ELearningSetup :my_modal="this.$bvModal" :value="rating"/>
        </b-modal>

        <!-- Edit payname bank modal  here -->
        <b-modal id="rate-lesson" hide-footer v-if="userHasPermission('elearning.rate')">
          <template v-slot:modal-title>
            Rating
            <b-badge href="#" variant="primary" id="rating" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'rating'"
            :placement="'right'"
            title="Rating"
            triggers="hover focus"
            :content="'Here allows you to rate live classes.'"
          ></b-popover>
          

          <rateTeacher :my_modal="this.$bvModal" :lesson="currentLesson" @lessonRated="getLesson()"/>
        </b-modal>

    </div>
  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import addContent from "./AddContent"
import ELearningSetup from "./ELearningSetup"
import rateTeacher from "./RateTeacher"
import SelectSTClassSubject from "@/components/App/E-Learning/SelectSTClassSubject"

import Trend from "vuetrend";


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
import Vue from 'vue'
import rate from 'vue-rate';
import 'vue-rate/dist/vue-rate.css'
Vue.use(rate);



library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {

  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    addContent,
    ELearningSetup,
    rateTeacher,
    SelectSTClassSubject,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "E-Learning",
    subheading:
      "E-Learning",
    icon: "vsm-icon pe-7s-display1",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    Loading: false,
    subschid: this.$cookies.get("current_sub_school"),
    filter: {},    
    currentLesson: '',
    lessons: [],
    rating: false,
    stat: {},
    avgJoined:0,
    getSubjectLoading:false,
        getClassesLoading:false,
        sesterm:{},
        class_descriptions:{},
        class_subject:{},
        results:[],
        resultsCA:{},
        caType:{},
        programmes: {},
        filter:{
            selectedSesTerm:"",
            // classDescID:"",
            selectedSubject:"",
            progId:"",
            selectedClass:"",
        },
        loading:false,
        Selectedclassid:"",
        existingNotes: []

  }},
  metaInfo() {
    return {
      title: "E-Learning - Wedu"
    };
  },

  methods: {
    ////get all session term
    getAllSesterm(){
            this.Loading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;
                this.filter.selectedSesTerm = res.data.activeSesTerm.id                
            })
            .catch(err => {
                // swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            }); 
        },
   
    // function to get all programmes
    getProgramme(){
      this.loading = true;
      axios
          .get('/learning/get/programme')
          .then((res) => {
            this.programmes = res.data;
            this.filter.progId = this.programmes[0].id;
          }) 
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },

    // function to get all classes
    // getClasses(id){
    getClasses(){
        this.getClassesLoading = true;
        axios
        // .post(this.$route('learning.get.classes'), {progId: id})
        .post(this.$route('learning.get.classes'))
        .then((res) => {
            this.class_descriptions = res.data;
            this.filter.selectedClass = res.data[0].class_description_id;
            this.class_descriptions.forEach(class_description => {
                Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
            });
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },
    //func to get subject based on the class selected
    getSubject(){
          this.Tot_Classes = 0;
          this.subj_id = "";
          this.getSubjectLoading = true;
          axios
          .get("/learning/subject/" + this.filter.selectedClass)
          .then((res) => {
              this.class_subject = res.data;
              this.filter.selectedSubject = res.data[0].subject_id
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getSubjectLoading = false;
          });
      },
      setCurrent(data){
          this.currentLesson = data
      },
      // setSelected(data){
      //     this.filter = data
      //     this.getLesson()
      // },
        //get all subject
        getLesson(){
            this.Loading = true;
            let uri = '/learning/get/lesson';
            axios
                .post(uri, this.filter)
                .then((res) => {
                this.Loading = false;
                this.lessons = res.data.lessons;
                this.stat = res.data.stat;
                this.existingNotes = res.data.existing_lesson_notes;
                this.avgJoined = math.round(this.stat.avgJoined);
                 this.lessons.forEach(ls => {
                   if (ls.content) {
                      //  console.log(3);
                        ls.content = JSON.parse(ls.content)
                        ls.word = ls.content.word                 
                        ls.wordLength = ls.content.word.length 

                     } else {
                      //  console.log(3476);
                         ls.videoLength = 0
                        ls.wordLength = 0
                     }                   
                 });
                })
                .catch((err) => {
                    this.Loading = false;
                    // swal("Error", "Unable to fetch Data", "error");
                })
        },
        importNotes() {
          this.Loading=true
          this.filter.teacher_id  = this.lessons[0].ssid
          this.filter.importData =  this.existingNotes
          axios.post('/learning/content/import', this.filter)
                .then(res => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getLesson()
                })
                .catch(err => {
                  this.$swal("Error", this.getMessage("failedMessage"), "error")
                  console.log(err.response.data.message)
                })
                .finally(() => this.Loading = false)
        },      
          // Method Payment Name module status
        activateLesson(ls, status) {
          this.$swal({
            icon: "warning",
            title: "Approve Lesson Note",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.Loading = true;
              axios
                .get(
                  "/learning/activate?id=" + ls.lsid + "&status=" + status
                )
                .then((data) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getLesson();
                })
                .catch((error) => {
                  // this.$swal("Error", this.getMessage("failedMessage"), "error");
                  this.Loading = false;
                });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });
        },
        studentJoined(data){
            if (this.$page.auth.user.student) {
                let uri = '/learning/student/joined';
                axios
                    .post(uri, data)
                    .then((res) => {
                        
                    })                     
            }
        },
  },
  watch : {
  'filter.selectedClass':function() {
      this.getSubject();
      this.getLesson();
      this.class_descriptions.forEach(ses => {
          if(this.filter.selectedClass == ses.class_description_id){
              this.Selectedclassid = ses.cID
              // console.log(this.Selectedclassid)
          }
      });
    }, 
  'filter.selectedSubject':function() {
      this.getLesson();
  },  
  // 'filter.selectedSesTerm':function() {
  //     this.getLesson();
    
  //     }, 
  // 'filter.progId':function() {
  //       this.getClasses(this.filter.progId);
  //     this.getLesson();
        
  //     }, 
},
  mounted : function(){
   this.getClasses();
  //  this.getAllSesterm();
  //   this.getProgramme();
  },  
   beforeCreate: function() {
        let uri = '/learning/settings';
            axios
            .get(uri,)
            .then((res) => {
                if(res.data != 0){
                    var arr = JSON.parse(res.data.settings)
                    this.rating = arr['rating']
                }
            })                              
   },
};
</script>
<style scoped>

</style>

