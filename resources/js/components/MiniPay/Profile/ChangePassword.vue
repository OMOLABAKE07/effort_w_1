<template>
  <div class="main-card card">
    <VueElementLoading :active="ChangePasswordLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updatePassword">
       <div class="card-body">
        <div class="card-body">
        <div v-if="errors.length" class=" alert alert-danger alert-dismissible col-md-12">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <ul>
                <li v-for="err in errors" :key="err.error">{{err.error}}</li>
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
  props: {
    user:Object,
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data: function () {
    return {
    form: {
      oldpassword: "",
      password: "",
      confirm: "",
      id: this.user.id
    },
    ChangePasswordLoading : false,
    errors: {}
  }},
  methods: {
    
    updatePassword() {
      this.ChangePasswordLoading = true;      
        axios.post(this.$route("app.change_password"), this.form)
        .then((response) => {
            if(response.status == 250){
                this.errors = response.data;
            }
            else {
                this.$emit('password-changed', response);
                toastr["success"]("Password Changed Successfully", "success"); 
                this.closeMe();
            }
        })
        .finally(() => {
          this.ChangePasswordLoading =  false;
        })
    },
    closeMe() {
      this.my_modal.hide("change-password");
    }
  },

  mounted: function() {
    
  }
};
</script>

<style scoped>
</style>
