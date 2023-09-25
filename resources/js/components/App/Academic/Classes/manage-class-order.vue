<template>
  <div class="main-card card">    
      <VueElementLoading :active="MCLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">  

          <div class="col-md-12 mb-4">
            
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Fix Class Order</span>
                </div>
                <input
                  type="text" class="form-control"
                  v-model="selected_class.my_class.order"
                  tag-variant="secondary"
                  required
                />
                <div class="input-group-append">               
                      <button class="btn btn-primary" type="button" @click="manageClassOrder(selected_class)">Save</button>
                </div>
                </div>
            </div>                                  
        </div>

        <!-- <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Type</span>
            </div>
            <select
              class="form-control custom-select"
              
              name="schooltype"
              
            >
              <option value>-- choose --</option>
              <option v-for="cl in classes" :key="cl.id" :value="cl.id">{{cl.my_class.id}}</option>
              
            </select>
            
          </div>
        </div> -->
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
    my_modal: Object,
    classes: Array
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
   
  }),
  
  methods: {

    closeMe() {
      this.$bvModal.hide(this.selected_class.id + "Manage-Class-Order");
    },

    editClassName(){
        this.classOption = false
        this.classAction = true
    },


  
    manageClassOrder(data){
      console.log(data)
       
        if(data == '' || Number(data) < 1){
          return this.$swal("Error", "You Need To Input An Order Number", "error");
        } else{

          this.MCLoading = true
 
          axios({
               method: 'post',
               url: this.$route("academics.subschool.editClassOrder",{id:data.my_class.order, order_id:data.my_class.id, 
               class_name:data.my_class.class_name, prog_name: data.my_programme.prog_name})    
             })            
             .then(({ data }) => {
 
                 this.closeMe()
 
                 this.MCLoading = false
                 toastr["success"](this.getMessage('SuccessMessage'), "Success");
                 
                 
             })
             .catch((err) => {
               
                 this.$swal("Error", err.response.data.error, "error");
                 this.MCLoading = false 
             })                  

        }


    },

    


  },

  mounted: function() {
  }
};
</script>

<style scoped>
</style>
