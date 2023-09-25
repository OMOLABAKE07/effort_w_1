<template>
  <div class="main-card card">
    <form @submit.prevent="updateModule">
      <VueElementLoading :active="EditLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Module Name</span>
              </div>
              <input type="text" class="form-control" v-model="module.mod_name" required />
            </div>
            <p class="text-danger">{{validationError('name')}}</p>
          </div>          
          
           <div class="col-md-12">
             <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Link</span>
              </div>
              <input type="text" class="form-control" v-model="module.mod_links" required readonly/>
            </div>
            <p class="text-danger">{{validationError('link')}}</p>
           </div>
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Module Description</span>
              </div>
              <textarea class="form-control" v-model="module.mod_description" required />
            </div>
            <p>{{validationError('description')}}</p>
          </div>
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="module.mod_status" >
                  <option value="active" >Active</option>
                  <option value="inactive">Inactive</option>
                </select>
            </div>
            <p class="text-danger">{{validationError('status')}}</p>
          </div>
        </div>

      </div>
      <div class="d-block text-right card-footer">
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
export default {
    name: "edit-module",
  props: {
      module: {},
      packages: {},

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
        mod_links: "",
        id: "",
        description: ""
    },
    EditLoading : false,
    modules:{},
  }),
  methods: {
      setCurrent(module) {
      this.current_module = module;
    },
    async updateModule() {
      this.EditLoading = true
      let data = new FormData();
      data.append("mod_name", this.module.mod_name);
      data.append("mod_status", this.module.mod_status);
      data.append("mod_link", this.module.mod_links);
      data.append("id", this.module.id);
      data.append("mod_description", this.module.mod_description);


       this.$inertia
        .visit(this.$route("agent.module.update"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Error", this.getMessage('editFailed', ['Module']), "error");
            this.EditLoading = false;
          } else {
            this.$swal(
              "Done",
              this.getMessage('editSuccess', ['Module']),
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
      this.my_modal.hide("edit-module");
    }
  },

  mounted: function() {
   // this.getAllModules();
  }
};
</script>

<style scoped>
</style>
