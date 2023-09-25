<template>
  <div class="main-card card">
    <form @submit.prevent="updatePackage">
      <VueElementLoading :active="EditLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">

          <div class="row">
            <div class="col-md-12">
                <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Name</span>
                </div>
                <input type="text" class="form-control" v-model="pack.pac_name" required /><br>
              </div>
              <p class="text-danger ml-2">{{validationError('name')}}</p>  
            </div>

            <div class="col-md-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Icon</span>
                </div>
                <input type="text" class="form-control" v-model="pack.pac_icon" required />
              </div>
              <p>{{validationError('icon')}}</p> 
            </div>

            <div class="col-md-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Package Description</span>
                </div>
                <textarea class="form-control" v-model="pack.pac_description" required />
              </div>
              <p>{{validationError('description')}}</p> 
            </div>

            <div class="col-md-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Status</span>
                </div>
                    <select  class="form-control custom-select" v-model="pack.pac_status" required>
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
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
    name: "edit-package",
  props: {
    pack: {},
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
      id: "",
    },
    EditLoading : false,
  }),
  methods: {
    //   setCurrent(packag) {
    //   console.log(module)
    //   this.current_package = packag;
    // },
    async updatePackage() {
      this.EditLoading = true
      let data = new FormData();
      data.append("pac_name", this.pack.pac_name);
      data.append("pac_description", this.pack.pac_description);
      data.append("pac_icon", this.pack.pac_icon);
      data.append("pac_status", this.pack.pac_status);
      data.append("id", this.pack.id);


        this.$inertia
        .visit(this.$route("agent.package.update"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Error", this.getMessage('editFailed', ['Package']), "error");
            this.EditLoading = false;
          } else {
            this.$swal(
              "Done",
              this.getMessage('editSuccess', ['Package']),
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
      this.my_modal.hide("edit-package");
    }
  },

  mounted: function() {

  }
};
</script>

<style scoped>
</style>
