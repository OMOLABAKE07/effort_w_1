<template>
  <div class="main-card mb-4 card">
    <VueElementLoading
      :active="Loading"
      spinner="line-scale"
      color="var(--primary)"
    />    
    <div class="card-header">
      <i class="header-icon pe-7s-check icon-gradient bg-primary"></i>Grade Range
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
                 @click="$bvModal.show('set-grade')"
              >
                <i class="pe-7s-plus icon-gradient bg-primary mr-2"></i>
                <span>Set New Grade</span>
              </button>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                 @click="$bvModal.show('set-resumption')"
              >
                <i class="pe-7s-plus icon-gradient bg-primary mr-2"></i>
                <span>Set Resumption</span>
              </button>
            </div>
          </b-dropdown>
        </div>
    </div>
    <div class="card-body">  

          <div role="alert" class="mbg-3 alert alert-info alert-dismissible fade show">
            <span class="fa fa-info-circle"></span> <strong>Use the select input fields below to switch between session-terms and divisions to see the grades for each session-term and division respectively.</strong>
          </div>

          <div class="row">
             <div class="col-sm-4 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Session/Term</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.sesterm_id" @change="getRecord()">
                        <option value="">-- Select Session/Term --</option>
                        <option v-for="st in sesterms" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                    </select>
                </div>
              </div>  

               <div class="col-sm-4 mb-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Division</span>
                      </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.div_id"
                    @change="getRecord()"
                  >
                    <option value="">-- Select Division --</option>
                    <option
                      v-for="division in divisions"
                      :key="division.id"
                      :value="division.id"
                    >
                      {{ division.div_name }}
                    </option>
                  </select>
                  </div>
              </div> 
               
          </div>      
          <div class="row">        
            <div class="col-md-12">
              <!-- <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> -->
              <table class="table table-sm table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="15%">Maximum Score</th>
                    <th width="15%">Minimum Score</th>
                    <th width="15%">Grade</th>
                    <th width="20%">Remark</th>
                    <th width="10%">Grade Point</th>
                    <th width="20%">Status</th>
                    <th width="15%">Action</th>
                  </tr>
                </thead>
                <tbody>
                   <tr v-for="(g, index) in grades" :key="index">
                     <td> {{ index + 1}} </td>
                     <td>{{g.max_score}}</td>
                     <td>{{g.min_score}}</td>
                     <td>{{g.grade}}</td>
                     <td>{{g.remark}}</td>
                     <td>{{g.point}}</td>
                     <td>
                        <div class="mb-2 mr-2 badge badge-pill" :class="{ 'badge-success': g.status == 'active', 'badge-danger':  g.status == 'inactive' }">
                          {{g.status}}
                        </div>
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
                                 @click="$bvModal.show('edit-grade'); setCurrent(g);"
                              >
                                <i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
                                <span>Edit</span>
                              </button>
                            </div>
                            <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="g.status == 'inactive'"
                                    @click="changeStatus(g, 'active')"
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
                                    v-if="g.status == 'active'"
                                    @click="changeStatus(g, 'inactive')"
                                  >
                                    <i class="pe-7s-switch icon-gradient bg-danger mr-2"></i>
                                    <span>Deactivate</span>
                                  </button>
                                </div> 
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"                            
                                    @click="deleteGrade(g.id)"
                                  >
                                    <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                    <span>Delete</span>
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


    <!-- Create Session/Term Modal  -->
    <b-modal :id="'set-grade'" hide-footer>
        <template v-slot:modal-title>
          Set Grade
          <b-badge href="#" variant="primary" id="sessTermCreate" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'sessTermCreate'"
          :placement="'right'"
          title="Set New Grade"
          triggers="hover focus"
          :content="'Here allow admin to add new grade to the existing one of their preference then click on save button.'"
        ></b-popover>
        <set-grade
          :my_modal="this.$bvModal" @gradeCreated="getSettings"
        />
    </b-modal>

    <!-- Set Resumption Modal  -->
    <b-modal id="set-resumption" hide-footer>
        <template v-slot:modal-title>
          Set resumption And Closing Date
          <b-badge href="#" variant="primary" id="sessTermCreate" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'sessTermCreate'"
          :placement="'right'"
          title="attach Session/Term Help"
          triggers="hover focus"
          :content="'Here, you can attach term to session and set it active.'"
        ></b-popover>
        <set-resumption
          :my_modal="this.$bvModal"
        />
    </b-modal> 

     <!-- Edit Session/Term Modal  -->
    <b-modal :id="'edit-grade'" hide-footer>
        <template v-slot:modal-title>
          Edit Grade
          <b-badge href="#" variant="primary" id="editGradeInfo" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'editGradeInfo'"
          :placement="'right'"
          title="Edit Grade"
          triggers="hover focus"
          :content="'Here allow you to edit your grade to your own preference by filling the dialog box appropriately then click on save button.'"
        ></b-popover>
        <EditGrade
          :my_modal="this.$bvModal" @gradeUpdated="getSettings" :grade="currentGrade"
        />
    </b-modal>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import SetGrade from "./SetGrade";
import EditGrade from "./EditGrade";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import SetResumption from "@/components/App/Result/Settings/SetStartAndClosingDate.vue";


export default {
   components: {
    "font-awesome-icon": FontAwesomeIcon,
    "set-grade" : SetGrade,
    VueElementLoading,
    EditGrade,
    "set-resumption" :SetResumption
  },
  data() {
    return {
      grades: [],
      Loading: false,
      subschid: this.$cookies.get("current_sub_school"),
      sesterms: [],
      currentGrade: {},
      divisions:{},
      filter: {
        div_id: "",
        sesterm_id: '',
      },
    };
  },
  methods: {
      setCurrent(data){
          this.currentGrade = data;
      },
     getAllSesTerm(){
            this.Loading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterms = res.data.sesterm;   
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            }); 
        },
      getAllDivisions() {
        this.Loading = true;
        axios
          .get(this.$route("academics.subschool.divisions", this.subschid))
          .then((res) => {
            this.divisions = res.data;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
          this.Loading = false;
          });
      },
      getSettings(filters = null, url = false){
            this.Loading = true;
            let uri = url ? url : this.$route("result.get.grade");
            axios
            .post(uri, { filters: filters })
            .then(res => {            
                this.grades = res.data;   
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            });
        }, 
        getRecord() {
            this.getSettings(this.filter);
        },
        deleteGrade(id){
          this.$swal({
            icon: "warning",
            title: "Delete Grade",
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
              .get('/result/delete/grade/'+id)
              .then(res => {            
                  this.getSettings();
              })
              .catch(err => {
                  swal("Error", err.response.data.message, "error");
              })
              .finally(er => {
                  this.Loading = false;
              });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });         
        },
         changeStatus(g, status) {
          this.$swal({
            icon: "warning",
            title: "Change Grade Status",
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
                  "/result/admin/grade/manage_status?id=" + g.id + "&status=" + status
                )
                .then((data) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getSettings();
                })
                .catch((error) => {
                  this.$swal("Error", this.getMessage("failedMessage"), "error");
                  this.Loading = false;
                });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });
        },   
  },
 beforeCreate(){
      axios
        .get(this.$route('sessionterm.active'))
        .then((res) => {
            // this.st_active = res.data.data.id;
            this.filter.sesterm_id = res.data.data.id;
            //this.session_term = res.data.session + ' - ' + res.data.term;
        })
        .catch((err) => {
            swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
            // this.loading = false;
        });

      axios
        .get(this.$route("academics.subschool.divisions", this.$cookies.get("current_sub_school")))
        .then((res) => {
            this.filter.div_id = res.data[0].id;
   
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });
    },
  mounted: function () {
      this.getSettings(this.filter)
      this.getAllSesTerm()
      this.getAllDivisions()
  },
};
</script>

<style scoped>

</style>