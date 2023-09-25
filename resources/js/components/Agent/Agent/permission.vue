<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateAgentPermission">
      <div class="card-body">
        <div>
          <div class="alert alert-info">
              <VuePerfectScrollbar class="scrollbar-container" v-once>
                <div class="form-group">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Access Level </span>
                    </div>
                    <select v-model="agent.access_level" id="" class="form-control custom-select" required>
                      <option value="">--Choose Access Level--</option>
                      <option value="1">Access Level 1</option>
                      <option value="2">Access Level 2</option>
                      <option value="3">Access Level 3</option>
                    </select>
                  </div>
                </div>
                <ul class="todo-list-wrapper list-group list-group-flush">
                  <li class="list-group-item" v-for="(perms, index) in permissions" :key="index">
                    <div class="todo-indicator bg-warning"></div>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-2">
                          <div class="custom-checkbox custom-control">
                            <input
                              type="checkbox"
                              :id="index"
                              class="custom-control-input"
                              :value="perms.name"
                              v-bind:checked="checkPermission(perms.name)" 
                              />
                            <label class="custom-control-label" :for="index">&nbsp;</label>
                          </div>
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">{{perms.display}}</div>
                          <div class="widget-subheading">
                            <i>{{perms.description}}</i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </li>  
                </ul>
              </VuePerfectScrollbar>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import perm from './permission.js';
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

export default {
  name: "permission",
  props: {
    agent: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,

  },
  data: function() {
   return {
     agent_details: {
          name: "",
          phone: "",
          email: "",
          acess_level : '',
          address: ""
    },
    acess_level : '',
    status:true,
    loading : false,
    permissions:{}
   }
  } ,
  methods: {
    async updateAgentPermission() {
      var arr = [];
      var rec = $(".custom-control-input");
        for(var i = 0; i < rec.length; i++){
          if(rec[i].checked){
            arr.push(rec[i].value);
          }
        }
      this.loading = true;
      this.$inertia
        .visit(this.$route("agent.agent.update"), {
          method: "post",
          data: {permissions: arr, id: this.agent.id, access_level:this.agent.access_level},
          replace: true,
          preserveState: false,
          preserveScroll: false,
          only: [],
         
        })
        .then(() => {
           this.$swal(
              "Agent Updated",
              "Agent Permission Updated.",
              "success"
            );
      this.loading = false;

        });
    },

    checkPermission(p){
      return JSON.parse(this.agent.permissions).includes(p);
    },
    

    closeMe() {
      this.my_modal.hide("agent-permission");
    }
  },

  mounted: function() {
    
  },
created: function(){
  this.permissions = perm.permissions_data
}

};
</script>

<style scoped>
</style>