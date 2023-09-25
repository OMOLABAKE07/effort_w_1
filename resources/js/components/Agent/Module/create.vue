<template>
  <div class="main-card card">
    <form @submit.prevent="createModule">
      <VueElementLoading :active="CreateLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row"> 

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Module Name</span>
              </div>
              <input type="text" class="form-control" v-model="module_details.mod_name" required />
            </div>
            <p style="color:red">{{validationError('name')}}</p>
          </div>                        

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Link</span>
              </div>
              <input type="text" class="form-control" v-model="module_details.mod_link" required />
            </div>
            <p>{{validationError('link')}}</p>
          </div> 

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Module Description</span>
              </div>
              <textarea class="form-control" v-model="module_details.mod_description" required />
            </div>
            <p>{{validationError('description')}}</p>  
          </div>          

          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="module_details.mod_status" >
                  <option value="">-- choose --</option>
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
            </div>
            <p style="color:red">{{validationError('status')}}</p>
          </div> 

        

      
        <div class="d-block text-right card-footer col-md-12">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    states: {},
    packages: {},
    pack: Object,
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading   
  },
  data: () => ({
    module_details: {
      mod_name: "",
      mod_status:"",
      mod_link: "" ,         
      mod_description: "" ,
    },
    CreateLoading : false
  }),
  
  methods: {
    async createModule() {
      this.CreateLoading = true
      let data = new FormData();
      data.append("mod_name", this.module_details.mod_name);
      data.append("mod_status", this.module_details.mod_status);
      data.append("mod_link", this.module_details.mod_link);
      data.append("mod_description", this.module_details.mod_description);      


       this.$inertia
        .visit(this.$route("agent.module.create"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Error", this.getMessage('createFailed', ['Module']), "error");
            this.CreateLoading = false;
          } else {
            this.$swal(
              "Done",
              this.getMessage('createSuccess', ['Module']),
              "success"
            );
            this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });
          }
        });

    },

    closeMe() {
      this.my_modal.hide("create-Module");
    },    
  },

  mounted: function() {
    //this.get_referer();      
  }
};
</script>

<style scoped>
</style>
