<template>
    <div>
      <form action="" method="post" @submit.prevent="savePosition()">
        <VueElementLoading :active="MCLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">  
          <div class="col-12">
              <h5 class="text-muted" style="display:inline;"><b>Position </b></h5>
              <h5 class="text-muted" style="display:inline; float:right;"><b-badge href="#" variant="primary" id="newpos" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover :target="'newpos'"
                        :placement="'right'"
                        title="Add Position"
                        triggers="hover focus"
                        :content="'This section allow you to add more position of your preference.'">
                </b-popover>
              </h5> 
          </div>
          <div class="col-md-12 mt-4">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Position Name</span>
                </div>
                    <input type="text"  class="form-control" v-model="form.position_name" 
                    :class="{ 'is-invalid': form.errors.has('position_name') }" name="position_name" required/>
                    <has-error :form="form" field="position_name"></has-error>
              </div>                          
          </div>
          <div class="col-md-12 mt-4">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Position Abbreviation</span>
                </div>
                    <input type="text"  class="form-control" v-model="form.abbreviation" 
                    :class="{ 'is-invalid': form.errors.has('abbreviation') }" name="abbreviation" required/>
                    <has-error :form="form" field="abbreviation"></has-error>
              </div>                          
          </div> 
          <div class="col-md-12 mt-4">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                </div>
                <select class="form-control custom-select" id="" v-model="form.status"
                :class="{ 'is-invalid': form.errors.has('status') }" name="status" required>
                    <option value>--Select Status--</option>
                    <option value="inactive">Inactive</option>
                    <option value="active">Active</option>
                </select>
                <has-error :form="form" field="status"></has-error>
              </div>                          
          </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
      </form>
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
    class_arm : null,
    class : '',
    form : new Form({
      position_name : '',
      abbreviation : '',
      status:''
    }),
    positions : []
  }),
  
  methods: {
    
    savePosition(){
      this.MCLoading = true;
      this.form.post('/app/positions/create')
            .then(({ data }) => {
                this.MCLoading = false;
                this.$emit('position-created');
                this.closeMe();
                toastr["success"](this.getMessage("createSuccess", ['Position']), "Success");
            })
            .catch((err) => {
                this.MCLoading = false;
                this.$swal("Error", this.getMessage("createFailed", ['Position']), "error");
                console.log(err)
            });
    },
    closeMe() {
      this.my_modal.hide("Add-Position");
    },    

  },

  mounted: function() {
    // this.getPositions()  ;
  }
};
</script>

<style scoped>
</style>

