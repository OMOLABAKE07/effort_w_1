<template>
  <div class="main-card card">
    <form @submit.prevent="createSession">
      <VueElementLoading :active="CreateLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row"> 

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Name</span>
              </div>
              <input type="text" class="form-control" v-model="session_details.sesname" v-mask="'####/####'" required/>
            </div>
            <p style="color:red" class="ml-2">{{validationError('sess_name')}}</p>
          </div>

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="session_details.status" >
                  <option value="">-- choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
            </div>
            <p style="color:red">{{validationError('status')}}</p>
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
import VueMask from 'v-mask';
export default {
  props: {
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading   
  },
  data: () => ({
    session_details: {
      name: "",
      status:""
    },
    errors:null,
    CreateLoading : false
  }),
  
  methods: {
    async createSession() {
      let data = new FormData();
      data.append("sess_name", this.session_details.sesname);
      data.append("status", this.session_details.status);
     
      // use inertia to send post request

      this.$inertia
        .visit(this.$route("agent.session.create"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          this.loading = false;
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Validation Error", this.getMessage('createFailed', ['Session']), "error");
          } else {
            this.$swal(
              "Done",
              this.getMessage("sessionCreateSuccess"),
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
      this.$page.errors = {};
      this.my_modal.hide("create-session");
    },    
  },

  mounted: function() {      
  }
};
</script>

<style scoped>
</style>
