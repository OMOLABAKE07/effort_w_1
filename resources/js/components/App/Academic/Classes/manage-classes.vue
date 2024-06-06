<template>
  <div>

    <div class="main-card mb-3 card shadow" v-if="userHasPermission('setup.academics.class.view')">
      <VueElementLoading :active="MCLLoading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-config icon-gradient bg-primary"></i>Manage Classes &nbsp;
          <b-badge href="#" variant="primary" :id="subschid + 'schTwoClassManage'" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="subschid+'schTwoClassManage'"
                      :placement="'right'"
                      title="Manage Classes"
                      triggers="hover focus"
                      :content="'Here is where you edit, and add classes of your choice.'">
            </b-popover>
         <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show(subschid+'add-class')"
                 v-if="userHasPermission('setup.academics.class.create')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add New Class</span>
              </button>
            </div>
          </b-dropdown>
        </div> -->
        </div>
        <div class="card-body">
          
            <div>              
              <div class="card-body">
                <div class="alert alert-info">This section is where you can edit, add class name and class arms of your choice.</div>
                <div class="alert alert-danger"><strong>If your class structure is not populated, kindly go back to stage one to regenerate your school structure.
                Please don't proceed if your class structure is not generated or contact the support team.</strong>
                </div>
                <div class="row">  

                        <div class="col-md-12 mb-3">
                             <table class="table table-sm table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th width="10%">#</th>
                                    <th width="30%">Class</th>
                                    <th width="40%">Arms</th>
                                    <th width="10%">Order</th>
                                    <th width="10%">Action</th>
                                </tr>
                                </thead>
                                <draggable v-model="classes" tag="tbody"  handle=".handle">
                                    <tr v-for="(cl, i) in classes" :key="cl.my_class.order+'e'+i">
                                        <td style="cursor: move;" class="handle"><i class="fa fa-sort fa-lg"></i> &nbsp; {{cl.my_class.order}}</td>
                                        <td><b> {{cl.my_class.class_name}} {{cl.my_programme.prog_name}}</b></td>
                                        <td>
                                        <small v-if="cl.my_class_description.length == 0">
                                            <b-badge  variant="danger">NO RECORD</b-badge> &nbsp;
                                        </small>
                                        <small v-for="arm in cl.my_class_description" :key="arm.id" v-else>
                                            <b-badge  variant="secondary">{{arm.arm_name}}</b-badge> &nbsp;
                                        </small>
                                        </td>
                                        <td><b-badge href="#" variant="secondary" id="schTwoClassManage" pill>{{cl.my_class.order}}</b-badge></td>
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
                                                        @click="$bvModal.show(subschid+'Manage-Class'); SelectedClass(cl)"
                                                         v-if="userHasPermission('setup.academics.class.manage')"
                                                        >
                                                        <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                        <span> Manage Class </span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="deleteClass(cl.id); SelectedClass(cl)"
                                                         v-if="userHasPermission('setup.academics.class.delete')"
                                                        >
                                                        <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                                        <span> Delete Class </span>
                                                        </button>
                                                    </div>
                                                    <div v-if="$page.auth.user.is_admin =='1'">
                                                        <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="$bvModal.show(subschid+'Manage-Class-Order'); SelectedClass(cl)"
                                                         v-if="userHasPermission('setup.academics.class.manage')"
                                                        >
                                                        <i class="fa fa-cog icon-gradient bg-grow-early mr-2"></i>
                                                        <span> Fix Class Order</span>
                                                        </button>
                                                    </div>
                                                </b-dropdown>
                                            </div>
                                        </td>
                                    </tr>
                                </draggable>
                            </table>      
                        </div> 

                        <!-- <div class="col-md-12 mb-3">
                            <b-button variant="primary" class="float-right" @click="updateClass(subschid)">Save</b-button>
                        </div>  -->
                                              

                </div>
              </div>                
            </div>


        </div>
      </div>      

      <!-- Manage class modal  -->
        <b-modal :id="subschid+'Manage-Class'" size="md" :title="'Manage ' + class_name" v-if="userHasPermission('setup.academics.class.manage')">
            <manage-class :my_modal="this.$bvModal" :selected_class="selected_class"  @classUpdated="getClasses(subschid)"/>
            <template v-slot:modal-footer="{ cancel }">
                <b-button size="sm" variant="secondary" @click="cancel()">
                    Close
                </b-button>        
            </template>
        </b-modal>

        <b-modal :id="subschid+'Manage-Class-Order'" size="md" :title="'Manage ' + class_name + ' Class Order'" v-if="userHasPermission('setup.academics.class.manage')">
            <manage-class-order :my_modal="this.$bvModal" :selected_class="selected_class"  @classUpdated="getClasses(subschid)" :classes="classes"/>
            <template v-slot:modal-footer="{ cancel }">
                <b-button size="sm" variant="secondary" @click="cancel()">
                    Close
                </b-button>        
            </template>
        </b-modal>

        <!-- Create class modal  here -->
        <b-modal :id="subschid+'add-class'" hide-footer  v-if="userHasPermission('setup.academics.class.create')">
            <template v-slot:modal-title>
              Add New Class to {{subschName}}
              <b-badge href="#" variant="info" :id="subschid + 'create-subschool'" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
              </b-badge>
            </template>
            <b-popover
              :target="subschid+'create-subschool'"
              :placement="'right'"
              title="Add New Class"
              triggers="hover focus"
              :content="'You can add new class name like Creche, KG, pry etc and click on save button to continue.'"
            ></b-popover>

            <AddNewClass :my_modal="this.$bvModal" :subschid="subschid" @classUpdated="getClasses(subschid)"/>

        </b-modal>


  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import draggable from 'vuedraggable';
import manageClass from "@/components/App/Academic/Classes/manage-class.vue";
import manageClassOrder from "@/components/App/Academic/Classes/manage-class-order.vue"; 
import AddNewClass from "@/components/App/Academic/Classes/add-class.vue"; 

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
    subschid: '',
    subschName: String
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
    draggable,
    "manage-class" :manageClass,
    "manage-class-order" :manageClassOrder,
    AddNewClass,
  },
  data: () => ({  
    MCLLoading : false,
    selected_class: {},
    class_name: '',
    classes: [],
  }),
  
  methods: {
       SelectedClass(data){
        //  console.log(data);
          this.selected_class = data
          this.class_name =  data.my_class.class_name+ ' ' +data.my_programme.prog_name 
      },
      getClasses(subschid){
        this.MCLLoading = true;
        axios
            .get('/academics/subschool/classes/'+ subschid)
            .then((res) => {
                this.classes = res.data;           
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.MCLLoading = false;
            });
      },
      updateClass(subschid){
        this.MCLLoading = true; 
            axios({
              method: 'post',
              url: this.$route("academics.subschool.classes.update", subschid),
              data: this.classes            
            })            
            .then(({ data }) => {
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.getClasses(this.subschid);
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.MCLLoading = false
            })
      },
      deleteClass(id){
          this.$swal({
              icon:'warning',
              title: 'Delete Class',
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
                  this.MCLLoading = true;
                axios
                    .post(this.$route("academics.subschool.class.delete", {id:id, prog_id:this.selected_class.program_id}))
                    .then((data) => {
                        toastr["success"](this.getMessage('SuccessMessage'), "Success");
                        this.getClasses(this.subschid); 
                    })
                    .catch((error) => {
                    this.$swal("Error", error.response.data.error, "error");
                    this.MCLLoading = false;
                    })
              } else {
                    this.$swal('Cancelled', 'Operation Cancelled', 'info')
              }
            })
      }
  },

  mounted: function() {
    this.getClasses(this.subschid);      
  }
};
</script>

<style scoped>
</style>
