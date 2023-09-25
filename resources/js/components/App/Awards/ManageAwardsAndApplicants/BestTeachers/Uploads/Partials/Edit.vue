<template>
  <div class="main-card card">
    <form @submit.prevent="updateRole" v-if="has_permission('core.acl.role.update')">
      <div class="card-body">
        <div class="row"> 
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Role Name</span>
              </div>
              <input type="text" class="form-control" v-model="current_role.name"  required/>
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Role Description</span>
              </div>
              <input type="text" class="form-control" v-model="current_role.description"  required/>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Update Role</button>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have permission for this</p>
    </div>
  </div>
</template>

<script>

import VueMask from 'v-mask';
import toastr from "toastr";
export default {
  props: {
    my_modal: Object,
    current_role: Object,
  },
  components: {
    VueMask
  },
  data: () => ({
    errors:null,
  }),
  
  methods: {
    
      updateRole(){
          axios.put(route('core.acl.role.update', {id: this.current_role.id}), this.current_role)
          .then(res=>{
              if(res.data.status){
                toastr.success("Role Update ");
                this.$emit('role-updated', res.data);
                this.my_modal.hide("edit-role");
              }
          }).catch(err=>{

          })
      },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("edit-role");
    },    
  },

  mounted () {      
  }
};
</script>

<style>
</style>
