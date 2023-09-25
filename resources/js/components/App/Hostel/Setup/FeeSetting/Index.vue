<template>
  <div class="main-card mb-4 card shadow-none">
    <VueElementLoading
      :active="Loading"
      spinner="line-scale"
      color="var(--primary)"
    />    


    <div class="card-body">  
     
          <div class="row">        
            <div class="col-md-12">
              <!-- <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> -->
              <table class="table table-sm table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="20%">Name</th>
                    <th width="30%">Description</th>
                    <th width="45%">Action</th>
                  </tr>
                </thead>
                <tbody>
                   <tr>
                     <td>1</td>
                     <td>Hostel Fees</td> 
                     <td>Set the mode of payment for hostel</td>
                     <td>
                        <div class="position-relative form-group">
                            <div>
                                    <div class="custom-radio custom-control">
                                    <input type="radio" id="exampleCustomRadio" name="customRadio" class="custom-control-input">
                                    <label for="exampleCustomRadio" class="custom-control-label">Make Hostel Fee a Separate Payment</label>
                                    </div>
                                    
                                    <div class="custom-radio custom-control">
                                        <input type="radio" id="exampleCustomRadio2" name="customRadio" class="custom-control-input">
                                        <label for="exampleCustomRadio2" class="custom-control-label">Attach Hostel fee to School Fee</label>
                                    </div>
                            </div>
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