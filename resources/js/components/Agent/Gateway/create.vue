<template>
  <div class="main-card card">
    <form @submit.prevent="createGateway">
      <VueElementLoading :active="CreateLoading" spinner="line-scale" color="var(--primary)" />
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
    gateway_details: {
      gateway_name: "",
      status:"",
    },
    CreateLoading : false
  }),
  
  methods: {
    async createGateway() {
      this.CreateLoading = true
        let formData = new Form(this.gateway_details)
        formData.post(this.$route("agent.gateway.create"))
        .then(() => {
          this.CreateLoading = false;
          this.my_modal.hide("create-gateway");
          this.$emit('gatewaySaved');
          toastr["success"](this.getMessage("SuccessMessage"),"Success");
        });

    },

    closeMe() {
      this.my_modal.hide("create-gateway");
    },    
  },

  mounted: function() {
    //this.get_referer();      
  }
};
</script>

<style scoped>
</style>
