<template>
  <div class="main-card mb-4 card">
    <VueElementLoading
      :active="Loading"
      spinner="line-scale"
      color="var(--primary)"
    />    

    <div class="card-header">

              <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Room Categories &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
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
                            <span>Add Category</span>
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
                    <th width="5%">#</th>
                    <th width="30%">Category Name</th>
                    <th width="40%">Facilities</th>
                    <th width="25%">Action</th>
                  </tr>
                </thead>
                <tbody>
                   <tr>
                     <td>1</td>
                     <td>Executive</td> 
                     <td>Air Conditioner</td>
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
      Loading: false,
      currentGrade: {},
    };
  },
  methods: {
      setCurrent(data){
          this.currentGrade = data;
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