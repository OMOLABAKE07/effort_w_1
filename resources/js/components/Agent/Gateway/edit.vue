<template>
  <div class="main-card card">
    <form @submit.prevent="updateGateway">
      <VueElementLoading :active="EditLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row"> 

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Gateway Name</span>
              </div>
              <input type="text" class="form-control" v-model="gateway_details.gateway_name" required />
            </div>
            <p style="color:red">{{validationError('name')}}</p>
          </div>                        

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="gateway_details.status" >
                  <option value="">-- choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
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
    gateway_details: {},
    pack: Object,
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading   
  },
  data: () => ({
    EditLoading : false
  }),
  
  methods: {
       async updateGateway() {
        this.EditLoading = true

        this.$inertia
            .visit(this.$route("agent.gateway.update"), {
            method: "post",
            data: this.gateway_details,
            replace: true,
            preserveState: true,
            preserveScroll: false,
            only: []
            })
            .then(() => {
            if (Object.entries(this.$page.errors).length > 0) {
                this.$swal("Error", this.getMessage('editFailed', ['gateway']), "error");
                this.EditLoading = false;
            } else {
                this.$swal(
                "Done",
                this.getMessage('editSuccess', ['Gateway']),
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

         setCurrent(gateway) {
            this.current_gateway = gateway;
          },

    closeMe() {
      this.my_modal.hide("edit-gateway");
    },    
  },

  mounted: function() {
    //this.get_referer();      
  }
};
</script>

<style scoped>
</style>
