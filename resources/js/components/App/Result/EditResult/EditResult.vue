<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

       <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result </inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result.edit.tiles')">Result Edit</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Edit Result</li>
        </ol>
        </nav> 
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-news-paper icon-gradient bg-amy-crisp"></i>
             Edit Result
            </div> 
        </div>
      <div class="card-body">
            <div class="row mb-3">

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.sessionTermID" >
                        <option value="">-- Select Session Term --</option>
                        <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option> 
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2" v-if="filter.sessionTermID != ''">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Subject</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.subject_id" >
                        <option value="">-- Select Subject --</option>
                        <option v-for="sub in subjects" :value="sub.subject_id" :key="sub.subject_id">{{sub.subject_name}}</option> 
                    </select>
                  </div>
                </div>

                <div class="col-md-4 mb-2" v-if="filter.sessionTermID != '' && filter.subject_id != ''">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search Student</span>
                    </div>
                    <div>
                        <input autocomplete="off" type="text" v-model="filter.query" @keyup="searchUser"  
                        class="form-control input-circle-right" placeholder="Search for User..." >
                        <div class="panel-footer bg-light" v-if="users.length" style="position:absolute; z-index:1000;">
                        <ul class="list-group">
                            <li v-for="user in users" :key="user.id" class="list-group-item" id="hover" @click="setCurrStudent(user.id)">
                                {{ '  '+ '  '+ user.fullname + '  '+ ' - '+'  ' + '('+ user.user_id + ')' }}
                            </li>
                        </ul>
                        </div>
                    </div>
                  </div>
                </div>
                
            </div>

            <div class="row justify-content-center" v-if="student != '' && filter.sessionTermID != '' && filter.subject_id != ''">
              <div v-if="student != ''" class="col-md-5">
                <div class="card-shadow-primary card-border mb-3 profile-responsive card">
                    <div class="dropdown-menu-header">
                        <div class="dropdown-menu-header-inner">
                            <div class="menu-header-image"></div>
                            <div class="menu-header-content btn-pane-right">
                                <div class="avatar-icon-wrapper mr-3 avatar-icon-xl btn-hover-shine">
                                    <div class="avatar-icon rounded"><img :src="student.image" :alt="student.lname"></div>
                                </div>
                                <div><h5 class="menu-header-title text-focus">{{student.lname}} {{student.fname}} {{student.mname ? student.mname : ''}}</h5>
                                    <h6 class="menu-header-subtitle text-focus">({{student.user_id}})</h6>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            </div><br>

            <div v-if="results.length > 0" class="scroll-area-lg">
                <div class="mb-3 card card-body shadow-none">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th width="7%">Photo</th>
                      <th width="10%">Student Reg</th>
                      <th>Student Name</th>
                      <th v-for="(type, index) in caType" :key="type.display_name" 
                            :value="index">{{type.display_name}}</th>
                      <th>Exam</th>
                      <th>Total</th>
                      <th width="10%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(res, index) in results" :key="index">
                      <td>
                        {{index + 1}}
                      </td>
                      <td>
                        <img style="width:40px"
                        class="img-fluid rounded-circle"
                        :src="res.image"
                        alt="Student Image"
                      />
                      </td>
                      <td>
                       {{res.user_id}}
                      </td>
                      <td>
                       {{res.fullname }}
                      </td>
                      <td v-for="(ca,i) in JSON.parse(res.ca)" :key="i">
                          {{ca.entities | entityTotal}}
                      </td>
                      <td>
                       {{res.exam_score}}
                      </td>
                      <td>
                        {{res.exam_score | overallTotal(JSON.parse(res.ca))}}
                      </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': res.status == 'approved',
                                    'badge-danger': res.status == 'dissapproved',
                                    'badge-info': res.status == 'pending' }"> {{res.status}} </div>
                      </td>
                      <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right> 
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div v-if="(res.status=='approved') && (userHasPermission('result.admin.view.scoresheet'))">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="setCurrent(res); $bvModal.show('edit-score')"
                              >
                                <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                <span>Edit Score</span>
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
            <div v-if="results.length <= 0 " class="alert alert-info text-center">
              <b>This Student has no result for this Subject</b>
            </div>
            <div v-if="results.length <= 0 " class=" text-center">
              <button class="btn btn-primary btn-lg" @click="$bvModal.show('create-score')">Add Result</button>
            </div>
        </div>    
    </div>
    <!-- edit students score modal  -->
        <b-modal id="edit-score" hide-footer>
          <template v-slot:modal-title>
            Edit Score
          </template>
            <editscore :my_modal="this.$bvModal" :result="current_result" />
        </b-modal>

        <!-- create students score modal  -->
        <b-modal id="create-score" hide-footer>
          <template v-slot:modal-title>
            Add {{student.lname}} {{student.fname}} Score
          </template>
            <createscore :my_modal="this.$bvModal" :student="student" :filter="filter" />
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
import editscore from "./EditScore";
import createscore from "./CreateScore";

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
    editscore,
    createscore,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result Edit",
    subheading:
      "Result Edit Management",
    icon: "vsm-icon pe-7s-news-paper", 
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    subschid: this.$cookies.get("current_sub_school"),
    sesterm:{},
    subjects:{},
    users:{},
    student:{},
    results:{},
    caType:{},
    current_result:{},
    filter:{
        sessionTermID:"",
        subject_id:"",
        query:"",
        studentID:"",
    }

  }},

   metaInfo() {
    return {
      title: "Result Edit - EDUTAMS"
    };
  },

  filters: {
   //total CA
  entityTotal(ent){
    let entity = Object.entries(ent);
    let tot = 0;
    entity.forEach(e => {
       tot = tot  + Number(e[1].score);
    });
    return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';
  },

  //overall total
  overallTotal(ex,ca){
    let arr = Object.entries(ca);
    let tot = 0;
    
    arr.forEach(a => {
      let ent = Object.entries(a[1].entities);
      ent.forEach(e => {
        tot = tot  + Number(e[1].score);
      });
    });
    let overall = tot + Number(ex);
    return (overall)?+(Math.round(overall + "e+2")  + "e-2"):'-';
  }
},
  
  methods: {
    //set current result
  setCurrent(res) {
    this.current_result = res;
  },
   ////get all session term
    getAllSesterm(){
        this.loading = true;
        axios
        .get(this.$route("bursary.get.all-ses-term"))
        .then(res => {            
            this.sesterm = res.data.sesterm;
            this.filter.subject_id ="";
            // this.filter.sessionTermID = res.data.burActiveSesTerm.value
        })
        .catch(err => {
            swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },

    //get subjects
    getSubjects(){
        if (this.filter.sessionTermID != '') {
            this.loading = true
            axios
            .post(this.$route("result.edit.get.subjects"),{sesterm_id:this.filter.sessionTermID})
            .then(res => {
                this.subjects = res.data
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.loading = false;
            });
        }
    },

    // function to search student (returns 5 at a time)
    searchUser(filters = null, url = false){
        // this.loading = true;
        let uri = url ? url : this.$route("result.search_user");
        axios
            .post(uri, { filters: this.filter })
            .then((res) => {
                this.users = res.data;
                // this.loading = false;
                this.users.forEach(user => {
                    if(user.mname == null){
                        Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                    }     else{
                        Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                    }             
                });       
            })
            .catch((err) => {
                // toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
            this.users = [];
    },
    getUserDetails(data){
        this.loading = true;
        axios
        .get(this.$route("bursary.student.details", data))
        .then(res => {            
            this.student = res.data;
            // console.log(this.student)
            this.loading = false;
        })
        .catch(err => {
            swal("Error", "Unable to fetch Data", "error");
            this.loading = false;
        })
    },
    // function to query DB based on the Student selected
    setCurrStudent(studentID){
        this.filter.studentID = studentID;
        this.getUserDetails(studentID)
        this.filter.query = '';
        this.searchUser();
        this.getType();
        this.getResult();
        // this.$emit('studentID', studentID)
    },
    //get student result
    getResult(){
      this.loading = true;
      axios
        .post(this.$route('result.get.student.result'), {filter:this.filter})
        .then(res => {
          this.results = res.data;
        this.loading = false;
          
          this.results.forEach((res) => {
              if (res.mname == null) {
                Object.assign(res, {
                  fullname: res.lname + "  " + res.fname,
                });
              } else {
                Object.assign(res, {
                  fullname:
                    res.lname + "  " + res.fname + "  " + res.mname,
                });
            }
            });
        })
    },

    //get ca type
    getType(){
      this.loading = true;
      this.errors = [];
      axios
          .post(this.$route('result.get.student.catype'),{filter:this.filter})
          .then((res) => {
              this.caType = JSON.parse(res.data[0].ca_content);
          })
          .catch((err) => {
              // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
              this.loading = false;
          })
        },
  },
  watch : {
    'filter.sessionTermID':function() {
        this.getSubjects();
        this.filter.subject_id ="";

        // this.getResults(this.filter);
        // this.getType();
        }, 
    // 'filter.selectedSubj':function() {
    //     this.getResults(this.filter);
    //     this.getType();
    //     },  
    // 'filter.sessionTermID':function() {
    //         this.getResults(this.filter);
    //         this.getType();
    //     }, 
    }, 
  mounted : function(){
      this.getAllSesterm();
  },   
};
</script>
<style scoped>

</style>
