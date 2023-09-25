<template>
  <div class="main-card mb-4 card">
    <VueElementLoading
      :active="Loading"
      spinner="line-scale"
      color="var(--primary)"
    />    
    
    <div class="card-header">

              <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Buildings &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="Grade Settings"
                  triggers="hover focus"
                  :content="'Set the score range with the appropriate grade and remarks.Kindly note that whatever is set here is what will appear on the students result.'">
              </b-popover> 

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
                        >
                            <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                            <span>Add Building</span>
                        </button>
                        </div>
                    </b-dropdown>
                </div>   
      </div>

    <div class="card-body">  
     
          <div class="row">        
            <div class="col-md-12">
              <!-- <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> -->
              <table class="table table-sm table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="10%">#</th>
                    <th width="65%">Building Description</th>
                    <th width="25%">Action</th>
                  </tr>
                </thead>
                <tbody>
                   <tr>
                     <td>1</td>
                     <td>Adebayo Building</td> 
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
                              >
                                <i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
                                <span>Edit</span>
                              </button>
                             
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                   </tr>
                   <tr>
                     <td>2</td>
                     <td>Adesanjo Building</td> 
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
                              >
                                <i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
                                <span>Edit</span>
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
    <!-- <b-modal :id="'set-grade'" hide-footer>
        <template v-slot:modal-title>
          Set Grade
          <b-badge href="#" variant="info" id="sessTermCreate" pill>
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
    </b-modal> -->

     <!-- Edit Building Modal  -->
    <!-- <b-modal :id="'edit-grade'" hide-footer>
        <template v-slot:modal-title>
          Edit Grade
          <b-badge href="#" variant="info" id="editGradeInfo" pill>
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
    </b-modal> -->
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
// import SetGrade from "./SetGrade";
// import EditGrade from "./EditGrade";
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



export default {
   components: {
    "font-awesome-icon": FontAwesomeIcon,
    // "set-grade" : SetGrade,
    VueElementLoading,
    // EditGrade,
    // "set-resumption" :SetResumption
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
  mounted: function () {
      // this.getSettings(this.filter)
      // this.getAllSesTerm()
      // this.getAllDivisions()
  },
};
</script>

<style scoped>

</style>