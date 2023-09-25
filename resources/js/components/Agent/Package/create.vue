<template>
  <div class="main-card card">
    
    <form @submit.prevent="createPackage">
      <VueElementLoading :active="CreateLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Name</span>
              </div>
              <input type="text" class="form-control" v-model="package_details.pac_name" required />
            </div>
            <p class="text-danger ml-2">{{validationError('name')}}</p>
          </div>
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Icon</span>
              </div>
              <input type="text" class="form-control" v-model="package_details.pac_icon" required />
            </div>
            <p>{{validationError('icon')}}</p>
          </div>
                  
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Package Description</span>
              </div>
              <textarea class="form-control" v-model="package_details.pac_description" required />
            </div>
            <p>{{validationError('description')}}</p>
          </div>
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="package_details.pac_status" required>
                  <option value="">-- Choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
            </div> 
            <p>{{validationError('status')}}</p>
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
  props: {
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data: () => ({
    package_details: {
      pac_name: "",
      pac_icon: "",
      pac_description:"",
      pac_status:"",
    },
    CreateLoading : false
  }),
  methods: {
    async createPackage() {
      this.CreateLoading = true
      let data = new FormData();
      data.append("pac_name", this.package_details.pac_name);
      data.append("pac_icon", this.package_details.pac_icon);
      data.append("pac_description", this.package_details.pac_description);
      data.append("pac_status", this.package_details.pac_status);      


      this.$inertia
        .visit(this.$route("agent.package.create"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Error", this.getMessage('createFailed', ['Package']), "error");
            this.CreateLoading = false;
          } else {
            this.$swal(
              "Done",
              this.getMessage('createSuccess', ['Package']),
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
      this.my_modal.hide("create-package");
    }
  },

  mounted: function() {
    //this.get_referer();
  }
};
</script>

<style scoped>
</style>
