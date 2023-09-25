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
                  <input type="hidden" v-model="form.token" name="token" />
                  <b-form-group
                    id="authEmailInputGroup"
                    label-for="authEmailInput"
                    description="Provide a valid email"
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
                    <b-form-invalid-feedback id="authEmailInputFeedback">
                    </b-form-invalid-feedback>
                  </b-form-group>

                  <b-form-group
                    id="authPasswordInputGroup"
                    label-for="authPasswordInput"
                  >
                    <b-form-input
                      id="authPasswordInput"
                      type="password"
                      v-model="form.password"
                      required
                      autocomplete="new-password"
                      aria-describedby="authPasswordInputFeedback"
                      placeholder="New Password"
                    >
                    </b-form-input>
                    <p class="text-danger" id="authPasswordInputFeedback" v-if="errors.password">
                        <ul>
                            <li v-for="(pass_err, i) in errors.password" :key="i">{{ pass_err }}</li>
                        </ul>
                    </p>
                  </b-form-group>

                  <b-form-group
                    id="authPasswordConfirmInputGroup"
                    label-for="authPasswordConfirmInput"
                  >
                    <b-form-input
                      id="authPasswordConfirmInput"
                      type="password"
                      v-model="form.password_confirmation"
                      required
                      autocomplete="new-password"
                      aria-describedby="authPasswordConfirmInputFeedback"
                      placeholder="Confirm password..."
                    >
                    </b-form-input>
                  </b-form-group>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-right">
                    <b-button variant="primary" type="submit" size="lg"
                      >Reset Password</b-button
                    >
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
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    email: "",
    token: "",
    email: ""
  },
  components: {
      VueElementLoading
  },
  data() {
    return {
        loading: false,
      form: {
        token: this.token,
        password: null,
        email: this.email,
        password_confirmation: null
      },
      errors: {}
    };
  },
  methods: {
    submit() {
        this.loading = true
      axios.post(this.$route('password.update'), this.form)
            .then((res) => {
                toastr["success"](res.data.message, "success");
                this.$inertia.visit('/')
            })
            .catch((err) => {
                this.errors = err.response.data.errors;
            })
            .finally(() => this.loading = false);
    },
  },
  mounted() {
  },
};
</script>

<style>
</style>
