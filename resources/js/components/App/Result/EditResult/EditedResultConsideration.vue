<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result.edit.tiles')">Result Edit</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Vet Results </li>
        </ol>
    </nav>
    <div class="card-hover-shadow-2x mb-3 card" v-if="userHasPermission('result.edit.vet')">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-news-paper icon-gradient bg-amy-crisp"></i>
             Edited Results
            </div>
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
            <button type="submit" class="btn btn-alternate mr-3"
                @click="viewTreated()"><i class="pe-7s-pen mr-2"></i> View Treated 
            </button>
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
                        <!-- <option value="">-- Select Programme -- </option> -->
                        <option v-for="prog in programmes" :key="prog.id"
                            :value="prog.id">{{prog.prog_name}}
                        </option>
                      </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text" v-if="getClassesLoading == true">
                        <i class="fa fa-spinner fa-pulse fa-1x"></i>
                      </span>
                      <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.classDescId" @change="getSubject(filter.classDescId)">
                        <!-- <option value="">-- Select Class --</option> -->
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
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-warning" v-if="results.length > 0">
                <div class="col-sm-12">
                    <div class="text-center bg-body-light py-2 mb-2">
                          <h6><b> Please consider the result changes carefully. Your action cannot be undone unless the result is re-edited. </b></h6>
                    </div>
                </div>
            </div>
            <div v-if="results.length > 0" class="scroll-area-lg">
            
                <div class="mb-3 card card-body shadow-none">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th width="7%">Photo</th>
                      <!-- <th width="10%">Student Reg</th> -->
                      <th>Student Details</th>
                      <th v-for="(type, index) in caType" :key="type.display_name" 
                            :value="index">Old {{type.display_name}}</th>
                      <th> Old Exam</th>
                      <th>Old Total</th>
                      <th v-for="(type, index) in caType" :key="type.display_name +2" 
                            :value="index">New {{type.display_name}}</th>
                      <th> New Exam</th>
                      <th>New Total</th>
                      <th width="6%">Status</th>
                      <th width="6%">Entry Type</th>
                      <th >Edited By</th>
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
                        :src="res.st_image"
                        alt="Student Image"
                      />
                      </td>
                       <!-- <td> 
                       {{res.st_user_id}}
                      </td> -->
                      <td>
                       {{res.st_fullname }} <br> ({{res.st_user_id}})
                      </td>
                      <td v-for="(ca,i) in JSON.parse(res.old_ca)" :key="i+2"  :class="{ 'display' : res.old_ca == null  }"> 
                          {{ca.entities | entityTotal(JSON.parse( res.new_ca))}}
                      </td>
                      <td v-for="(ca,i) in JSON.parse(res.new_ca)" :key="i+22" :class="{ 'display' : res.old_ca != null  }"> 
                          {{ca.entities | entityTotalForNull(JSON.parse( res.new_ca))}}
                      </td>
                       <td v-if="res.old_exam_score != null">
                       {{res.old_exam_score}}
                      </td>
                      <td v-else>
                        -
                      </td>
                      <td v-if="res.old_exam_score != null">
                        {{res.old_exam_score | overallTotal(JSON.parse(res.old_ca))}}
                      </td>
                      <td v-else>
                        -
                      </td>
                       <td v-for="(ca,i) in JSON.parse(res.new_ca)" :key="i+1"> 
                          {{ca.entities | entityTotal}}
                      </td>
                      <td> 
                       {{res.new_exam_score}}
                      </td>
                      <td>
                        {{res.new_exam_score | overallTotal(JSON.parse(res.new_ca))}}
                      </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': res.status == 'approved',
                                    'badge-danger': res.status == 'dissapproved',
                                    'badge-info': res.status == 'pending' }"> {{res.status}} </div>
                      </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': res.type == 'new',
                                    'badge-warning': res.type == 'edit' }"> {{res.type}} </div>
                      </td>
                      <td> {{res.fullname}} <br> ({{res.us_user_id}}) </td>
                      <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right> 
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <!-- <div v-if="userHasPermission('result.admin.consideration')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="setCurrent(res); considerResult(res, 'approved')"
                              >
                                <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                <span>Approve Result Changes</span>
                              </button>
                            </div>
                            <div v-if="userHasPermission('result.admin.consideration')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="setCurrent(res); considerResult(res, 'dissapproved')"
                              >
                                <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                <span>Disapprove Result Changes</span>
                              </button>
                            </div> -->
                            <div v-if="userHasPermission('result.admin.consideration')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="setCurrent(res); $bvModal.show('vet-result')"
                              >
                                <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                <span>Vet Result </span>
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
            <div v-if="results.length <= 0 && filter.selectedSubj != ''" class="alert alert-info text-center">
              <b>No Edited Result to Consider</b>
            </div>
                
        </div>   
        
    </div>

    <!-- vet result modal  -->
        <b-modal id="vet-result" hide-footer size="lg">
          <template v-slot:modal-title>
            Vet Student Result
          </template>
            <vetresult :my_modal="this.$bvModal" :result="current_result" :filtering="filter" @result-vetted="getResults(filter)" />
        </b-modal>
    
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { Inertia } from '@inertiajs/inertia';
import swal from "sweetalert";
import vetresult from "./VetResult";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    trend: Trend,
    Spinner,
    "font-awesome-icon": FontAwesomeIcon,
    vetresult,
  },
layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Result"
    };
  },
data(){
    return{
        heading: "Edited Results",
        subheading:"",
        icon: "pe-7s-news-paper icon-gradient bg-mean-fruit",  
        loading:false,
        getSubjectLoading:false,
        getClassesLoading:false,
        sesterm:{},
        class_descriptions:{},
        class_subject:{},
        results:[],
        resultsCA:{},
        caType:{},
        programmes: {},
        current_result:{},
        filter:{
            sessionTermID:"",
            // classDescID:"",
            selectedSubj:"",
            progId:"",
            classDescId:"",
            sessName:"",
            className:"",
            subjName:"",
        }
    }
},
filters: {
   //total CA
  entityTotal(ent, newca){
    if (ent != null) {
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].score);
      });
      return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';
      
    }else{
      // console.log(newca)
      let entity = Object.entries(newca);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].max_score);
      });
      return '-';
    }
  },

   //total CA for null
  entityTotalForNull(ent, newca){
    if (ent != null) {
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].max_score);
      });
      return '-';
      
    }
  },

  //overall total
  overallTotal(ex,ca){
    if (ca != null) {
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
      
    }else{
      return '-';
    }
  }
},
methods:{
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
            this.filter.sessionTermID = res.data.burActiveSesTerm.value
        })
        .catch(err => {
            swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },
    // function to get all programmes
    getProgramme(){
      this.loading = true;
      axios
          .get('/result/admin/uploads/programme')
          .then((res) => {
            this.programmes = res.data;
            this.filter.progId = this.programmes[0].id;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },

    // function to get all classes
    getClasses(id){
        this.getClassesLoading = true;
        axios
        .post(this.$route('result.admin.upload.classes'), {progId: id})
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
   

    //func to get subject based on the class selected
    getSubject(){
          this.Tot_Classes = 0;
          this.subj_id = "";
          this.getSubjectLoading = true;
          axios
          .get("/live_class/subject/" + this.filter.classDescId)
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
    //get ca type
    getType(){
      this.loading = true;
      this.errors = [];
      axios
          .post(this.$route('result.admin.get_ca_type'),{filter:this.filter.classDescId, ses_id:this.filter.sessionTermID})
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
    ////get student results
    getResults(filters = null, url = false){
        this.loading = true;
        let uri = url ? url: this.$route("result.admin.get.edited-result")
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

            this.results.forEach((res) => {
              if (res.st_mname == null) {
                Object.assign(res, {
                  st_fullname: res.st_lname + "  " + res.st_fname,
                });
              } else {
                Object.assign(res, {
                  st_fullname:
                    res.st_lname + "  " + res.st_fname + "  " + res.st_mname,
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
    viewTreated(){
      Inertia.visit(this.$route("result.treated.view"));
    },
    //func to change result status
    considerResult(results, status){
      this.$swal({
        icon: "warning",
        title: "Approve Result Changes ",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let uri = this.$route("result.admin.consider.edited-result")
          axios
            .post(uri,{ results, status})
            .then(() => {
              this.$swal("Success", "Operation Successful", "success");
              this.getResults(this.filter);
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

},
watch : {
  'filter.classDescId':function() {
      this.getSubject();
      this.getResults(this.filter);
      this.getType();
      this.class_descriptions.forEach(st => {
          if(this.filter.classDescId == st.class_description_id){
              this.filter.className = st.className
          }
      });
      
    }, 
  'filter.selectedSubj':function() {
    this.getResults(this.filter);
    this.getType();
    this.class_subject.forEach(st => {
        if(this.filter.selectedSubj == st.subject_id){
            this.filter.subjName = st.subject_name
        }
    });
    },  
  'filter.sessionTermID':function() {
        this.getResults(this.filter);
        this.getType();
        this.sesterm.forEach(st => {
            if(this.filter.sessionTermID == st.id){
                this.filter.sessName = st.session.sesname + " " + st.term.term_name
            }
        });
      }, 
  'filter.progId':function() {
        this.getClasses(this.filter.progId);
        this.getType();
        this.getResults(this.filter);
      }, 
},
mounted(){
    this.getAllSesterm();
    this.getProgramme();
},
}
</script>

<style scoped>
.profile{
      color: #16181b !important;
    }
    .profile:hover{
      text-decoration: none !important;
    }
    .img{
      width: 40px;
      height: 40px;
    }

    .display{
      display: none;
    }
</style>