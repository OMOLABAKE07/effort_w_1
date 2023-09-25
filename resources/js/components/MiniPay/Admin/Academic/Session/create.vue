<template>
  <div class="main-card card">
    <form @submit.prevent="createSession">
      <VueElementLoading :active="CreateSessionLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row"> 

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Name</span>
              </div>
                <select  class="form-control custom-select" v-model="form.session">
                  <option value="">-- choose --</option>
                  <option  v-for="ses in agent_sessions" :key="ses.id" :value="ses.id+','+ses.sesname">{{ses.sesname}}</option>
                </select>
            </div>
            <has-error :form="form" field="session"></has-error>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                <select  class="form-control custom-select" v-model="form.status" >
                  <option value="">-- choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
            </div>
            <has-error :form="form" field="status"></has-error>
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
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading   
  },
  data: () => ({
    form: new Form({
        session: "",
        status: "",
        sesid: "",
        sesname: ""
      }),
    agent_sessions: {},
    errors:null,
    CreateSessionLoading : false
  }),
  
  methods: {
    getAgentSessions() {
      this.CreateSessionLoading  = true;
      axios
        .get(this.$route("session.get_agent_sessions"))
        .then((res) => {
          this.agent_sessions = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.CreateSessionLoading  = false;
        });
    },
    createSession() {
      this.CreateSessionLoading  = true;
      this.form.sesid = this.form.session.split(",")[0];
      this.form.sesname = this.form.session.split(",")[1];
      this.form
        .post("/session/create")
        .then(({ data }) => {
          this.CreateSessionLoading  = false;
          toastr["success"](
            this.getMessage("createSuccess", ["Session"]),
            "Success"
          );
          this.$emit("sessionCreated");
          this.closeMe();
        })
        .catch((err) => {
          this.CreateSessionLoading  = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Session"]),
            "error"
          );
          // console.log(err)
        });
    },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-session");
    },    
  },

  mounted: function() { 
      this.getAgentSessions()
  }
};
</script>

<style scoped>
</style>
