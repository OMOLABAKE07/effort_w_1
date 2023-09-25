<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Result</li>
            </ol>
        </nav>         

        <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
            Score Sheet
            </div> 
        </div> 
        <div class="card-body">              
              <div>
                  <div class="row">
                    <div class="col-12  col-md-3 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessionTermID">
                                <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                            </select>
                        </div>
                    </div> 

                      <!-- <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Program</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.progId" @change="getClasses(filter.progId)">
                        <option value="">-- Select Programme -- </option>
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
                    <select class="form-control custom-select" v-model="filter.classDescId" @change="getSubject(filter.classDescId)">
                        <option value="">-- Select Class --</option>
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
                        <select class="form-control custom-select" v-model="filter.selectedSubj" >
                            <!-- <option value="">-- Select Subject --</option> -->
                            <option v-for="(subj,index) in class_subject" :key="index" 
                            :value="subj.subject_id">{{subj.subject_name}}</option>
                        </select>
                    </div>
                </div>
              </div><br>  
                <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                    <div class="col-sm-12">
                        <div class="text-center bg-body-light py-2 mb-2">
                            <h4><b> Result for {{selectedSubjectName}} {{selectedClassName}} ({{selectedSesTermName}}) </b></h4>
                        </div>
                    </div>
                </div>
              </div><br>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div v-if="results.length > 0">            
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
                       {{roundToTwo(res.exam_score)}}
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
                             <div v-if="userHasPermission('result.admin.view.scoresheet')">
                              <inertia-link
                                :href="'/result/client/cabreakdown/'+res.u_id"
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>View CA Report</span>
                              </inertia-link>
                            </div>
                            <div v-if="userHasPermission('result.admin.view.scoresheet')">
                              <inertia-link
                                :href="'/result/client/reportsheet/'+res.u_id+'/'+filter.sessionTermID"
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>View Result</span>
                              </inertia-link>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
                </div>
            </div>
            <div v-if="results.length <= 0" class="alert alert-info text-center">
              <b>No Record</b>
            </div>               
        </div>   
        
    </div>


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
    SelectSTClassSubject,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result",
    subheading:
      "Score Sheet",
    icon: "vsm-icon pe-7s-map",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    filter: {},   
    loading:true,
    getSubjectLoading:false,
    getClassesLoading:false,
    sesterm:{},
    class_descriptions:{},
    class_subject:{},
    results:[],
    resultsCA:{},
    caType:{},
    filter:{
        sessionTermID:"",
        selectedSubj:"",
        progId:"",
        classDescId:"",
    },
    programmes: {},
    subjects: [],
    class_descriptions: [],
    sesterm: [],
    selectedSubjectName: '',
    selectedClassName: '',    
    selectedSesTermName: '',
    subschid: this.$cookies.get("current_sub_school"),   

  }},
  metaInfo() {
    return {
      title: "Result - EDUTAMS"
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
methods:{
    
    ////get student results
    getResults(filters = null, url = false){
        this.loading = true;
        let uri = url ? url: this.$route("result.admin.consideration.get")
        axios
        .post(uri,{filters:filters})
        .then(res => {            
            this.results = res.data;
              //  this.caType = this.results ? this.results[0].ca: '' ;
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
        .catch(err => {
            // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },

    // function to get all classes
    getClasses(id){
        this.getClassesLoading = true;
        axios
        .get(this.$route('result.admin.upload.myClass'))
        .then((res) => {
            this.class_descriptions = res.data;
            this.filter.classDescId = res.data[0].class_description_id;
            this.class_descriptions.forEach(class_description => {
                Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
            });
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    roundToTwo(num) {    
      return +(Math.round(num + "e2")  + "e-2");
    },

    //get ca type
    getType(){
            this.loading = true;
            this.errors = [];
            axios
                .post(this.$route('result.admin.get_ca_type'),{filter:this.filter.classDescId, ses_id:this.filter.sessionTermID})
                .then((res) => {
                    console.log(res);
                    this.caType = JSON.parse(res.data[0].ca_content);
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },

     //func to get subject based on the class selected
    getSubject(){
          this.Tot_Classes = 0;
          this.subj_id = "";
          this.getSubjectLoading = true;
          axios
          .get("/result/admin/mySubjects?id="+ this.filter.classDescId)
          .then((res) => {
              this.class_subject = res.data;
              this.filter.selectedSubj = res.data[0].subject_id
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getSubjectLoading = false;
          });
      },    
        //get all session term
        getAllSesterm(){
            this.Loading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;
                this.filter.sessionTermID = res.data.activeSesTerm.id                
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            }); 
        },
        roundToTwo(num) {    
            return +(Math.round(num + "e+2")  + "e-2");
        },
        selectedDataName(){
            this.subjects.forEach(subj => {
                if(subj.subject_id == this.filter.selectedSubj){
                    this.selectedSubjectName = subj.subject_name
                }
            });
            this.class_descriptions.forEach(cd => {
              // return console.log(cd);
                if(cd.class_description_id == this.filter.classDescId){
                    this.selectedClassName = cd.className.toUpperCase()
                }
            });
            this.sesterm.forEach(st => {
                if(st.id == this.filter.sessionTermID){
                    this.selectedSesTermName = st.session.sesname + " " + st.term.term_name
                }
            });
        },  
         // function to get all programmes 

},
watch : {
  'filter.classDescId':function() {
      this.getSubject();
      this.getType();
      this.getResults(this.filter);
      this.selectedDataName();
    }, 
  'filter.selectedSubj':function() {
      this.getResults(this.filter);
      this.selectedDataName();
      },  
  'filter.sessionTermID':function() {
        this.getClasses();
        this.getType();
        this.selectedDataName();
      },
    // 'filter.progId':function() {
    //   this.getClasses(this.filter.progId);
    //   this.getType();
    //   this.getResults(this.filter);
    // },  
},
mounted(){
    this.getAllSesterm();  
    this.getClasses();
    this.getType();

},



};
</script>
<style scoped>
 
</style>

