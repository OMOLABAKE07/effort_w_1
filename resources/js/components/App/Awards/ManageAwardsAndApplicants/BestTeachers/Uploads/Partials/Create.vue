<template>
  <div class="main-card card">
    <form @submit.prevent="createRole" v-if="has_permission('core.acl.role.create')">
      <div class="card-body">
        <div class="row"> 

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Role Name</span>
              </div>
              <input type="text" class="form-control" v-model="role_details.name"  required/>
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Role Description</span>
              </div>
              <input type="text" class="form-control" v-model="role_details.description"  required/>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Create Role</button>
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
    my_modal: Object
  },
  components: {
    VueMask
  },
  data: () => ({
    role_details: {
      name: "",
      description:""
    },
    errors:null,
  }),
  
  methods: {
      createRole(){
          axios.post(route('core.acl.role.create'), this.role_details)
          .then(res=>{
              if(res.data.status){
                toastr.success("New Role Created ");
                this.$emit('role-created', res.data);
                this.my_modal.hide("create-role");
              }
          }).catch(err=>{
          })
      },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-role");
    },    
  },

  mounted () {      
  }
};
</script>

<style>
</style>
