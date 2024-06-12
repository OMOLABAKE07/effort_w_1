<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="'/'">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Subject Mapping</li>
            </ol>
        </nav>
        <!-- <div class="col-sm-12 mt-2">
            <stats :statistics="stats" :key="componentKey" />
        </div> -->
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <div class="col-md-6 col-6">
              <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>SUBJECT MAPPING
            <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                v-if="userHasPermission('ogsera.admin.learnerid.generate')">
                <button class="btn btn-info btn-lg">Generate Learners ID</button>
            </div> -->
            </div>
            
            <div class="col-md-6 col-6" v-if="subjects.length== 0">
            
              <!-- <a href="setup_stage_manual/stage4.pdf" target="_blank" class="btn btn-primary btn-sm  float-right" download>Download Manual</a> -->
              <button  @click="getAllSubjects" target="_blank" class="btn btn-primary btn-md  float-right ">Generate Moest Subjects</button>
            </div>
          </div>
          
          <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Search Filter</span>
                      </div>
                      <input type="text" @keyup.enter="searchData" v-model="filter.search" class="form-control" placeholder="Search By Subjects"/>
                    </div>
                </div>

                <div class="col-md-4 mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Programme</span>
                        </div>
                        <select v-model="filter.programme" class="form-control custom-select" @change="searchData">
                            <option value="">-- Select Programme -- </option>
                            <option 
                            v-for="(p, index) in programme" 
                            :key="index"
                            :value="p.id"

                            >
                                {{p.prog_name}}
                            </option>
                        </select>
                      </div>
                </div>
            </div>

            <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info" v-if="subjects.length != 0">
            
                 Select from the list of subjects below and map subjects

            </div>
            <div class="scroll-area-xlg">
              <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                
                  <div  class="mb-3 card card-body">
                      <table class="table table-hover">
                          <thead>
                              <th>#</th>
                              <th>Moest Subjects</th>
                              <th>Programme</th>
                              <th>Ogsera Subjects</th>
                              <th></th>
                          </thead>
                          <tbody v-for="(subject, index) in subjects" :key="index" >
                              <td>{{ index +1 }}</td>
                              <td>{{ subject.subject_name}}</td>
                              <td>{{subject.prog_name}}</td>
                              
                              <td>
                                  <select  class="form-control custom-select" v-model="subjects[index].ogsera_school_prog_subject_id" >
                                      <option value="">--Choose Subject--</option>
                                      <option v-for="(apiSubj, i) in ApiSubjects"
                                      :key="i"
                                      :value="apiSubj.subj_id">
                                          {{apiSubj.subject_name}} ({{apiSubj.name}})
                                      </option>
                                  </select>
                              </td>
                          </tbody>
                      </table>   
                  </div>
              </div>
            </div>
            <b-row >
                <b-col lg="12" v-if="subjects.length != 0">
                    <button type="submit" tabindex="0" class="btn btn-primary btn-md float-right mr-5 mb-5" @click="saveMapping" style="margin-right:40px;">
                        
                        <span> Save All</span>
                    </button>
                </b-col>
            </b-row>
            <!-- <div class="text-right card-footer">
                <button type="submit" tabindex="0" class="btn btn-primary btn-lg p-3" @click="updateSubject()">       
                    <span> Save </span>
                </button>    
            </div> -->
        </div>
    </div>

  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";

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
    name: "SubjectMapping",
  props: {
      subjectMapping: Array,
  },
  components: {
    PageTitle,
    Pagination,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    stats: Statistics,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
        loading: false,
        heading: "Subject Mapping",
        subjects: [],
        subheading: "Mapping of Subjects",
        icon: "vsm-icon pe-7s-tools",
        search: "",
        // stats: [
        //     { heading: "Total", user_type: "Students", value: 0 },
        //     { heading: "Total", user_type: "Generated LIN", value: 0 },
        //     { heading: "Total", user_type: "", value: 0 },
        // ],
        filter: {},
        componentKey: 0,
        currentPg: false,
        programme: {},
        school_code:'',
        ApiSubjects:'',
        schoolcode:'',
        subject_mapping: '',
        div_code:'',
        
    }
  },

  methods: {
    getAllSubjectsOnMounted(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("ogsera.subjects.fetch.two");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.subjects = res.data;

          // this.getAPIDivCode();
          // res.data.forEach((subject) => {
          //   if (subject.subject_name == null) {
          //     Object.assign(subject, {
          //       subject: subject.subject_name,
          //     });
          //   } else {
          //     Object.assign(subject, {
          //       Subject:
          //         subject.subject_name,
          //     });
          //   }
          // });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Student"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAllSubjects(filters = null, url = false){
            
            this.$swal({
            icon: "warning",
            title: "Are you Sure?",
            html: "Are you sure you want to Generate Subject Mapping",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {

            if (result.value) {
                // this.Loading = true;
                let uri = url ? url : this.$route("ogsera.subjects.fetch");
                axios
                .post(uri, { filters: filters })
                .then(({ data }) => {
                    this.Loading = false;
                    toastr["success"]("Subjects Generated Successfully", "Generated Successfully");
                    eventBus.$emit('schLicenseTypeUpdated')
                })
                .catch((err) => {
                    this.Loading = false;
                swal("Error", this.getMessage('failedMessage'), "error");
                })
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }

          });
        },

    getProgrammes(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("ogsera.programme.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.programme = res.data;
          res.data.forEach((programme) => {
            if (programme.prog_name == null) {
              Object.assign(programme, {
                subject: programme.prog_name,
              });
            } else {
              Object.assign(programme, {
                Programme:
                  programme.prog_name,
              });
            }
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Student"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    // getAPIDivCode(div_code){
    //     axios.post('https://ogsera.ogunstate.gov.ng/api/edutams/subject/fetch?divisionCode=',{divisionCode: div_code})
    //     .then(res => {
    //         return res.data.data;
    //     })

    // },

      

    saveMapping(){
      this.loading = true;
      axios.post("/ogsera/save_subject_mapping", {data:this.subjects})
      .then((res) => {
          this.loading = false;
          toastr["success"](this.getMessage('SuccessMessage'), "Success");
      })
      .catch((err) => {
          swal("Error", this.getMessage('failedMessage'), "error");
          this.loading = false
      })
      .finally(() => {
          this.loading = false;
        });;
            
      
    },

    fetchApiSubjects() {
        axios.post('https://ogsera.ogunstate.gov.ng/api/edutams/subject/fetch')
        .then(res => {
            this.ApiSubjects = res.data.data;

        })

    },

    searchData() {
      this.getAllSubjects(this.filter);
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllSubjects(this.filter, k);
      this.currentPg = k
    },
  },

  
  mounted : function(){
    //  axios
    //   .get('/dashboard/admin/subSchool')
    //   .then((res) => {
    //       this.schoolcode = res.data.school_state_code == null ? this.$page.tenant.school_code : res.data.school_state_code;
    //       this.fetchApiSubjects();
    //   })
    // if (this.subjectMapping.length){
    //   this.subjectMapping = this.subjects
    // };
    // this.getDivCode();
    this.fetchApiSubjects();
    this.getProgrammes();
    this.getAllSubjectsOnMounted();
  },


  computed: {
    filteredStudents: function () {
      return this.students.data.filter((student) => {
        return student.fullname.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>
<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>
