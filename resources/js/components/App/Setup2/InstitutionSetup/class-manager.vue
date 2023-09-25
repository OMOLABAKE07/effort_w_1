<template>
  <div>
    <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row">

      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header">Nursary & Primary Section
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
              <b-badge href="#" variant="info" id="schOne" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'schOne'"
                        :placement="'right'"
                        title="Nur/Pry School"
                        triggers="hover focus"
                        :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
              </b-popover>
            </div>
          </div>
          <div class="card-body">
              <!-- /////////classs ordering -->
              <selectClass :preclasses="preclassess" :classes="classes" />
                       <!-- /////////classs manager -->
                    <manageClasses :classes="classes" />

                <div class="mb-3" style="border-bottom:1px solid #7db117"></div> 

                    <!-- /////////classs ordering -->
                  <classOrder :classes="classes" />

          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header">Secondary Section
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
              <b-badge href="#" variant="info" id="schTwo" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'schTwo'"
                        :placement="'right'"
                        title="Secondary School"
                        triggers="hover focus"
                        :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
              </b-popover>
            </div>
          </div>
          <div class="card-body">           

                <!-- /////////classs manager -->
                    <manageClasses :classes="classes" />

                <div class="mb-3" style="border-bottom:1px solid #7db117"></div> 

                    <!-- /////////classs ordering -->
                  <classOrder :classes="classes" />


          </div>
        </div>
      </div>

    </div>

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import manageClasses from "@/components/App/Academic/Classes/manage-classes.vue";
import classOrder from "@/components/App/Academic/Classes/class-order.vue";
import {ToggleButton} from 'vue-js-toggle-button'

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
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    manageClasses,
    classOrder,
    ToggleButton,
  },

  data() {
    return {
        SSLoading: false,
        classes: [
            { name: "CRECHE", tags: [] },
            { name: "KG 1", tags: [] },
            { name: "KG 2", tags: [] },
            { name: "NUR 1", tags: [] },
            { name: "NUR 2", tags: [] },
            { name: "PRY 1", tags: [ {id: '1', name: 'Apple', armAction: false, armOption: true, armActionLoading: false}, {id: '2', name: 'Orange', armAction: false, armOption: true, armActionLoading: false}] },
            { name: "PRY 2", tags: [ {id: '1', name: 'Strawberry', armAction: false, armOption: true, armActionLoading: false}]},
            { name: "PRY 3", tags: [ {id: '1', name: 'Peach', armAction: false, armOption: true, armActionLoading: false}] },
            { name: "PRY 4", tags: [] },
            { name: "PRY 5", tags: [ {id: '1', name: 'Banana', armAction: false, armOption: true, armActionLoading: false}]},
            { name: "PRY 6", tags: [ {id: '1', name: 'Lime', armAction: false, armOption: true, armActionLoading: false}, {id: '2', name: 'Chocolate', armAction: false, armOption: true, armActionLoading: false}]},
        ],       
        selected: [],
        options: ['Nursery & Primary ', 'Secondary'],
        selectedValue: [],
        disabled:false,
        showSave:true,
        showEdit:false
    };
  },
  methods: {
      saveSubschool(){
          this.$swal({
        icon: "warning",
        title: "Save your Changes",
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
          this.disabled = true;
          this.showSave = false;
          this.showEdit = true;
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
      },
      editSubschool(){
          this.$swal({
        icon: "warning",
        title: "Edit your changes",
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
          this.disabled = false;
          this.showSave = true;
          this.showEdit = false;
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });

      }

  },
  computed: {
      availableOptions() {
        return this.options.filter(opt => this.selectedValue.indexOf(opt) === -1)
      }
    }
};
</script>

<style scoped>
</style>
