<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <!--<div class="app-logo-inverse mx-auto mb-3" />-->
          <div class="align-center">
            <center>
              <img :src="'/images/tams@2x.png'" width="150px" alt />
            </center>
          </div>
          <div class="modal-dialog w-100 mx-auto">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <form @submit.prevent="requestPasswordLink">
              <div class="modal-content">
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Reset your Password</div>
                    </h4>
                  </div>
                  <b-form-group id="exampleInputGroup1" label-for="email">
                    <b-form-input
                      id="email"
                      type="email"
                      required
                      placeholder="Enter your Email"
                      v-model="form.email"
                    ></b-form-input>
                    <div v-if="$page.errors.email" class="text-danger">{{ $page.errors.email[0] }}</div>
                  </b-form-group>
                  <div class="divider" />
                  <h6 class="mb-0">
                    You've Remembered?
                    <inertia-link
                      class=" btn-link"
                      :href="$route('agent.login') "
                    > Sign-in</inertia-link>
                  </h6>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-right">
                    <b-button type="submit" variant="primary" size="lg">
                      <i class="fa fa-circle-o-notch fa-spin"></i>Send Password Reset Link
                    </b-button>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div
            class="text-center text-white opacity-8 mt-3"
          >Copyright &copy; TAMS {{ new Date().getFullYear() }}</div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
import Spinner from "vue-spinkit";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    Spinner,
    VueElementLoading
  },
  data() {
    return {
      loading: false,
      form: {
        email: null
      }
    };
  },
  methods: {
    requestPasswordLink() {
      this.loading = true;
      this.$inertia
        .visit(this.$route("agent.password.email"), {
          method: "post",
          data: this.form,
          replace: true,
          preserveState: false,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          swal("Success", this.$page.flash.success, "success");
        })
        .catch(err => {
          //swal('Error', err, 'error')
        });
    }
  },
  mounted: function() {
    console.log(this.$page.flash.success);
  }
};
</script>

<style scoped>
</style>
