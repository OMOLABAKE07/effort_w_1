<template>
  <div class="main-card card">    
      <VueElementLoading :active="MCLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">  

        <!-- <div class="col-12">
            <h5 class="text-muted"><b>Class </b><small>(Note: You can only edit class name) &nbsp; <b-badge href="#" variant="info" id="classHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge> </small></h5><hr>            
            <b-popover :target="'classHelp'"
                       :placement="'right'"
                       title="Class Help"
                       triggers="hover focus"
                       :content="'Here, you can rename your class name like changing creche to reception.'">
            </b-popover>
        </div> -->

          <!-- Elements to edit class name -->
          <div class="col-md-12 mb-5">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Class</span>
              </div>
              <input type="text" class="form-control" v-model="selected_class.my_class.class_name" :disabled="classAction == false" v-on:keyup.enter="updateClassName(selected_class)"/>
               <div class="input-group-append">
                    <b-dropdown toggle-class="btn btn-light" variant="link" v-show="classOption">
                        <span slot="button-content">
                            <font-awesome-icon icon="th" />
                        </span>
                        <div>
                            <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="editClassName()"
                             v-if="userHasPermission('setup.academics.class.edit')"
                            >
                            <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                            <span> Edit Class Name </span>
                            </button>
                        </div>
                    </b-dropdown>
                    <button class="btn btn-light" type="button" v-show="classAction" @click="updateClassName(selected_class)" ref="updateClass">Save</button>
                    <button class="btn btn-light" type="button" v-show="classActionLoading"><i class="fa fa-spinner fa-spin"></i></button>
                </div>
            </div>
          </div> 

            <div class="col-12">
                <h5 class="text-muted"><b>Class Arm </b><small>(Note: add class arm) &nbsp; <b-badge href="#" variant="info" id="armHelp" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge> </small></h5><hr>
                <b-popover :target="'armHelp'"
                          :placement="'right'"
                          title="Arm Help"
                          triggers="hover focus"
                          :content="'You can add more arms to your class, for instance KG1 A, KG1 B etc.'">
                </b-popover>
            </div>

            <!-- Elements to add class arm -->
            <div class="col-md-12 mb-4">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Add Arm</span>
                </div>
                <!-- <input type="text" class="form-control" v-model="class_arm"  v-on:keyup.enter="addClassArm()" required/> -->
                <b-form-tags
                  input-id="tags-pills"
                  v-model="class_arm"
                  tag-variant="secondary"
                  placeholder="Enter arm name"
                  tag-pills
                  add-button-text = "add"
                  separator=" ,"
                ></b-form-tags>
                <div class="input-group-append">               
                      <button class="btn btn-primary" type="button" @click="addClassArm()">Save</button>
                </div>
                </div>
            </div> 

            <div class="col-md-12">
                <h5 class="text-muted"><small>(List of arms in {{selected_class.my_class.class_name}} {{selected_class.my_programme.prog_name}}) </small></h5><hr>
            </div>
            
            <!-- Elements to manage class arms -->
            <div class="col-md-12" v-if="class_desc_l == 0">
                <div class="alert alert-warning">
                  You need to specify arms to your class name using alphabet or colour of your preference e.g JSS1A, JSS1B or JSS1Blue, JSS1Yellow etc
                </div>
            </div>            
            <div class="col-md-12 mb-3" v-for="(aEdit, index) in armEdit" :key="aEdit.id" >
                  <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">{{selected_class.class_name }} </span>
                      <!-- <span class="input-group-text">{{selected_class.my_class.class_name }} </span> -->
                  </div>
                  <!-- <input type="text" class="form-control" v-model="schclass.class_description[index].arm_name" :disabled="aEdit.armAction == false" v-on:keyup.enter="updateClassArm(schclass.class_description[index], index)" required/> -->
                  <input type="text" class="form-control" v-model="schclass.my_class_description[index].arm_name" :disabled="aEdit.armAction == false" v-on:keyup.enter="updateClassArm(schclass.class_description[index], index)" required/>
                  <div class="input-group-append">
                          <b-dropdown toggle-class="btn btn-light" variant="link" v-show="aEdit.armOption">
                              <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                              </span>
                              <div>
                                  <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="editClassArm(schclass.my_class_description[index], index)"
                                   v-if="userHasPermission('setup.academics.class.edit')"
                                  >
                                  <!-- @click="editClassArm(schclass.class_description[index], index)" -->
                                  <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                  <span> Edit Class Name </span>
                                  </button>
                                  <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="deleteClassArm(schclass.my_class_description[index], index)"
                                   v-if="userHasPermission('setup.academics.class.delete')"
                                  >
                                  <!-- @click="deleteClassArm(schclass.class_description[index], index)" -->
                                  <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                  <span> Delete Class Arm </span>
                                  </button>
                              </div>
                          </b-dropdown>
                          <button class="btn btn-light" type="button" v-show="aEdit.armAction" @click="updateClassArm(schclass.my_class_description[index], index)" :ref="'updateArm'+index">Save</button>
                          <button class="btn btn-light" type="button" v-show="aEdit.armActionLoading"><i class="fa fa-spinner fa-spin"></i></button>
                      </div>
                  </div>
              </div>                                 
        </div>
      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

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
    selected_class: Object,
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
  },
  data: () => ({  
    MCLoading : false,
    classEdit : false,
    classOption : true,
    classAction : false,
    classActionLoading: false,
    class_arm : [],
    armEdit: [],
    schclass: {},
    class_desc_l: '',
  }),
  
  methods: {

    closeMe() {
      this.my_modal.hide(this.selected_class.id + "Manage-Class");
    },

    editClassName(){
        this.classOption = false
        this.classAction = true
    },

    updateClassName(data){

        this.classActionLoading = true
        this.classAction = false

            axios({
              method: 'post',
              url: this.$route("academics.subschool.classname.update"),
              data: data           
            })            
            .then(({ data }) => {
                this.$emit('classUpdated');
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.classActionLoading = false
                this.classOption = true
                this.classAction = false
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.classOption = false
                this.classAction = true
                this.classActionLoading = false
            })            

    },

     editClassArm(arm, index){
        this.armEdit[index]['armOption'] = false
        this.armEdit[index]['armAction'] = true   
    },

    updateClassArm(arm, index){

        this.armEdit[index]['armActionLoading'] = true
        this.armEdit[index]['armAction'] = false

        axios({
          method: 'post',
          url: this.$route("academics.subschool.classarm.update"),
          data: arm           
        })            
        .then(({ data }) => {
            this.$emit('classUpdated');
            this.getClass()
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            this.armEdit[index]['armActionLoading'] = false
            this.armEdit[index]['armOption'] = false
            this.armEdit[index]['armAction'] = true
        })
        .catch((err) => {
            swal("Error", this.getMessage('failedMessage'), "error");
            this.armEdit[index]['armActionLoading'] = false
            this.armEdit[index]['armOption'] = true
            this.armEdit[index]['armAction'] = false
        }) 

    },

    addClassArm(){
        this.MCLoading = true

         axios({
              method: 'post',
              url: this.$route("academics.subschool.classarm.create", this.schclass.id),
              data: this.class_arm      
            })            
            .then(({ data }) => {
                this.$emit('classUpdated');
                this.getClass()
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.class_arm = []
            })
            .catch((err) => {
                swal("Error", err.response.data.error, "error");
                this.MCLoading = false 
            })                  

    },
    getClass(){
        this.MCLoading = true;
        axios
            .get(this.$route("academics.subschool.class",{'id': this.selected_class.class_id, prog_id:this.selected_class.program_id}))
            .then((res) => {
                this.schclass = res.data; 
                // this.class_desc_l = res.data.class_description.length 
                this.class_desc_l = res.data.my_class_description.length 
                var i = 1
                this.armEdit = [];
                // res.data.class_description.forEach(arm => {                                      
                res.data.my_class_description.forEach(arm => {                                      
                      this.armEdit.push({id: i++, armAction: false, armOption: true, armActionLoading: false},)
                })              
            })
            .catch((err) => {
                // swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.MCLoading = false;
            });
      },

    deleteClassArm(arm, index){
          this.$swal({
              icon:'warning',
              title: 'Delete Class Arm',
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
                  this.MCLoading = true;
                axios
                    .post(this.$route("academics.subschool.classarm.delete", arm.id))
                    .then((data) => {
                        toastr["success"](this.getMessage('SuccessMessage'), "Success");
                         this.$emit('classUpdated');
                        this.getClass()
                    })
                    .catch((error) => {
                    this.$swal("Error", "cannot delete class arm", "error");
                    this.MCLoading = false;
                    })
              } else {
                    this.$swal('Cancelled', 'Operation Cancelled', 'info')
              }
            })
    }


  },

  mounted: function() {
        this.getClass()      
        console.log(this.selected_class);  
  }
};
</script>

<style scoped>
</style>
