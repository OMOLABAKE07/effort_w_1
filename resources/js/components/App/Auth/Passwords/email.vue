<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">

            <!-- <div class="app-logo-inverse mx-auto mb-3" /> -->
          <div class="align-center">
              <center>
                  <a href="/">
                      <img :src="'/images/ministry_logo.png'" width="250px" alt />
              </a>
            </center>
          </div>
          <b-form @submit.prevent="submit">
            <div class="modal-dialog w-100 mx-auto">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <div class="modal-content">
                    <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Reset Password,</div>
                    </h4>
                  </div>
                  <b-form-group
                    id="authEmailInputGroup"
                    label-for="authEmailInput"
                  >
                    <b-form-input
                      id="authEmailInput"
                      type="email"
                      v-model="form.email"
                      required
                      placeholder="Enter email..."
                      aria-describedby="authEmailInputFeedback"
                    >
                    </b-form-input>
                  </b-form-group>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-left">
                    <inertia-link
                      class="btn-lg btn btn-link"
                      :href="$route('login')"
                      >Cancel
                    </inertia-link>
                  </div>
                  <div class="float-right">
                    <b-button variant="primary" type="submit" size="lg"
                      >Send Password Reset Link
                    </b-button>
                  </div>
                </div>
              </div>
            </div>
          </b-form>

          <div class="text-center text-white opacity-8 mt-3">
            Powered by &nbsp;
            <a href="https://edutams.net/" target="_blank"
              ><img
                class="img-fluid"
                src="/images/tams@2x.png"
                alt="logo"
                width="120"
            /></a>
          </div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
import swal from "sweetalert";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
      VueElementLoading
  },
  remember: {
    data: ["form"],
  },
  data() {
    return {
        loading: false,
      form: {
        email: null,
      },
    };
  },
  methods: {
    submit() {
        this.loading = true
      axios.post(this.$route("password.email"), this.form)
        .then((res) => {
            swal("Success", res.data.message, "success");;
        })
        .catch((err) => {
            swal("Error", err.response.data.errors.email[0], "error");
        })
        .finally(() => this.loading = false)
    },
  },
};
</script>

<style>
</style>
