<template>
    <div>
          <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Scheme of Work for  <b> - {{selectedTerm}} - {{selectedClas}} - {{selectedSubj}} </b>
              </div>

              <div v-if="$page.auth.user.is_admin != null" class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="loadScheme()"
                    >
                      <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                      <span>Load Approved Scheme</span> 
                    </button>
                  </div>
                </b-dropdown>
              </div> 
            </div>

            <div class="card-body">
              <div class="row mb-3">

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Select Term</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.term_id" >
                      <option v-for="t in term" :value="t.id" :key="t.id">{{t.term_name}}</option> 
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Programme</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.prog_id">
                          <option v-for="program in programmes" :key="program.id" :value="program.id">
                              {{program.prog_name}}
                          </option>
                      </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                      <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.class_id" >
                      <option v-for="cl in prog_classes" :key="cl.id" :value="cl.id">{{cl.class_name}}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                      <span class="input-group-text" v-else>Subject</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.subject_id">
                      <option v-for="sb in current" :key="sb.id" :value="sb.id">{{sb.subject_name}}</option>
                    </select>
                  </div>
                </div>
              </div><br>
              <div class="scroll-area-lg">
                <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
                <div class="mb-3 card card-body shadow-none">
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th width="6%">Week</th>
                      <th>Topic</th>
                      <th>Sub-topic</th>
                      <th>resource Links</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(sc,index) in scheme" :key="sc.id">
                      <td>
                        {{index+1}}
                      </td>
                      <td>
                        {{sc.week_name}}
                      </td>
                      <td>
                       {{sc.topic}}
                      </td>
                      <td>
                        {{sc.subtopic}}
                      </td>
                      <td>
                        {{sc.resource_links}}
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
                                @click="editModal(); setCurrent(sc)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Edit Content</span>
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
          </div>

   <!-- Update scheme of work modal  here -->
    <b-modal id="edit-scheme"  hide-footer>
      <template v-slot:modal-title>
        Edit for {{selectedTerm}} - {{selectedClas}} - {{selectedSubj}}
      </template>
      <EditScheme :scheme="currentScheme" :filter="filter" @scheme-Edited='getScheme(filter)'/>
    </b-modal>
    </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import EditScheme from './Edit-Scheme.vue';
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
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    EditScheme,
  },
  metaInfo() {
    return {
      title: "Scheme Of Work"
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Scheme Of Work ",
      subheading:
      "Manage Scheme Of Work",
      icon: "vsm-icon pe-7s-menu",
      schemeLoading: false,
      programmes: {},
      getClassesLoading:false,
      scheme: {},
      term:[],
      classes:{},
      subjects:{},
      currentScheme: {},
      prog_classes:[],
      current:[],
      subschid: this.$cookies.get("current_sub_school"),
      filter:{
          term_id: '',                
          class_id: '',                    
          subject_id: '',
          prog_id:"",
      },                      
     filters: {
      name: { value: "", keys: [module.name] },
     },
    }
  },
  methods : {
    //func to get scheme
    getScheme(filters = null, url = false){
      this.schemeLoading = true; 
      let uri = url ? url : this.$route("academics.get-scheme-of-work")
      axios 
      .post(uri,{filters: filters}) 
      .then((res) => { 
        this.scheme = res.data;  
        this.schemeLoading = false;  
      }) 
      .catch((err) => { 
        // swal("Error", this.getMessage('failedMessage'), "error"); 
        this.schemeLoading = false; 
      }) 
      .finally(() => { 
        this.schemeLoading = false; 
      }); 
    }, 
    
    //func to get term
    getTerm() {
      axios
      .get(this.$route("app.terms"))
      .then((res) => {
        this.term = res.data.terms; 
        this.filter.term_id = res.data.terms[2].id;
      })
      .catch((err) => {
        // swal("Error", this.getMessage('failedMessage'), "error");
      })
      .finally(() => {
        this.schemeLoading = false;
      });
    }, 

    //func to get all programmes
    getAllProgrammes(){
        this.subAllocationLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data; 
                this.filter.prog_id = res.data[0].id;        
            })
            .catch((err) => {
                // swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.subAllocationLoading = false;
            });
    },

    //get classes based on program
    getClassesProgram() {
      this.getClassesLoading = true 
      axios
        .get(this.$route("academics.subschool.program.classes", this.filter.prog_id))
        .then((res) => {
            this.getClassesLoading = false;
            this.prog_classes = res.data
            this.filter.class_id = res.data[0].id;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
          this.getClassesLoading = false;
        })        
    },

    //get subjects based on programme
    getRegisteredSubject(id) {
      this.searchStatus = false;
      this.current = [];
      if (this.progid != "") {
        this.searchStatus = true;
      }
      this.loading = true;
      axios
        .post(this.$route("app.subschool.subject.getRegSubj"), { id: id })
        .then((res) => {
          this.loading = false;
          this.current = res.data;
          this.filter.subject_id = res.data[0].id;
        })
        .catch((err) => {
          this.loading = false;
          //   swal("Error", "unable to get data", "error");
          // console.log("error");
        });
    },

    //load scheme of work automatically
    loadScheme() {
      this.$swal({
        icon:'warning',
        title: 'Load Scheme ',
        text: 'Are you sure you want to perform this operation?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
        showLoaderOnConfirm: true
        }).then((result) => {
        if(result.value) {
            this.schemeLoading = true;
            axios
              .post(this.$route("academics.scheme-of-work.load"))
              .then((res) => {
                this.schemeLoading = false;
                this.getScheme(this.filter);
              })
              .catch((err) => {
                this.schemeLoading = false;
              });
        } else {
                this.$swal('Cancelled', 'Operation Cancelled', 'info');
                this.schemeLoading = false;
        }
    });
    },

//show edit scheme modal
    editModal(){
        this.$bvModal.show('edit-scheme')
    },
    setCurrent(scheme){
      this.currentScheme = scheme
    },
  },
  watch : {
  'filter.prog_id':function() {
        this.getClassesProgram();
        this.getRegisteredSubject(this.filter.prog_id);
        this.getScheme(this.filter);
      }, 
  'filter.subject_id':function() {
        this.getScheme(this.filter);

      },   
  'filter.term_id':function() {
        this.getScheme(this.filter);
      },
  'filter.class_id':function() {
        this.getScheme(this.filter);
      },
},
computed:{
        selectedTerm(){
            let val
            this.term.forEach(st => {
                if(st.id == this.filter.term_id){
                    val = st.term_name 
                }
            });
            return val;
        },
         selectedSubj(){
            let val
            this.current.forEach(cur => {
                if(cur.id == this.filter.subject_id){
                    val = cur.subject_name
                }
            });
            return val;
        },
        selectedClas(){
            let val
            this.prog_classes.forEach(cl => {
                if(cl.id == this.filter.class_id){
                    val = cl.class_name
                }
            });
            return val;
        },        
    },
mounted: function() {
     this.getTerm();
     this.getAllProgrammes();
}

}
</script>



<style scoped>

</style>