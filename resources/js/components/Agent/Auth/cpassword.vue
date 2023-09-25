<template>
  <div class="main-card card">
    <VueElementLoading :active="ChangePasswordLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updatePassword">
       <div class="card-body">
        <div class="card-body">
        <div v-if="errorMsg.length" class="alert alert-danger">
          <ul v-for="(msg, i) in errorMsg" :key="i">
            <li>{{msg.error}}</li>
          </ul>
        </div>
        <div>
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Old Password</span>
            </div>
            <input type="password" class="form-control"  v-model="form.oldpassword" required />
          </div>
          <br/>
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">New Password</span>
            </div>
            <input type="password" class="form-control" v-model="form.password" required />
          </div>
          <br>
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Confirm Password</span>
            </div>
            <input type="password" class="form-control" v-model="form.confirm" required />
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Change</button>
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
  name: "password",
  props: {
    agent: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data: () => ({
    form: {
      oldpassword: "",
      password: "",
      confirm: ""
    },
    filter:{},
    current_agent: null,
    ChangePasswordLoading : false,
    errorMsg: {}
  }),
  methods: {
    setCurrent(agent) {
      
      this.current_agent = agent;
    },
    async updatePassword() {
      this.ChangePasswordLoading = true;
      let data = new FormData();
      
      data.append("current_password", this.form.oldpassword);
      data.append("new_password", this.form.password);
      data.append("confirm_new_password", this.form.confirm);
      data.append("id", this.agent.id);
      axios.post(this.$route("agent.agent.change_password"), data)
            .then((res) => {
              if(res.status == 280) {
                this.$swal("Success", res.data.success, "success");
                this.$inertia.reload({
                  method: "get",
                  data: {},
                  preserveState: false,
                  preserveScroll: false,
                  only: []
                });
              }
              if(res.status == 250) {
                this.errorMsg = res.data
              }
            })
            .finally(() => this.ChangePasswordLoading = false)

    },
    closeMe() {
      this.my_modal.hide("change-password");
    }
  },

  mounted: function() {
    console.log(this.agent)
  }
};
</script>

<style scoped>
</style>