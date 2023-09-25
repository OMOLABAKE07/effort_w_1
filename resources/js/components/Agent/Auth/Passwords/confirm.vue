<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <!-- <div class="app-logo-inverse mx-auto mb-3" />-->
          <div class="align-center">
            <center>
              <img :src="'/images/tams@2x.png'" width="150px" alt />
            </center>
          </div>
          <div class="modal-dialog w-100 mx-auto">
            <form @submit.prevent="requestPasswordLink">
              <div class="modal-content">
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Confirm Password,</div>
                      <span>Use the form below to recover it.</span>
                    </h4>
                  </div>
                  <b-form-group id="exampleInputGroup1" label-for="password">
                    <b-form-input
                      id="password"
                      type="password"
                      required
                      placeholder="Password"
                      v-model="form.password"
                    ></b-form-input>
                  </b-form-group>
                  <b-form-group id="exampleInputGroup1" label-for="password">
                    <b-form-input
                      id="password"
                      type="password"
                      required
                      placeholder="Password"
                      v-model="form.password"
                    ></b-form-input>
                  </b-form-group>
                  <div class="divider" />
                  <h6 class="mb-0">
                    <inertia-link class="btn-lg btn btn-link" href="/login">Sign in existing account</inertia-link>
                  </h6>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-right">
                    <b-button type="submit" variant="primary" size="lg">Send Password Reset Link</b-button>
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
export default {
  data() {
    return {
      form: {
        email: null
      }
    };
  },
  methods: {
    requestPasswordLink() {
      this.$inertia.post("/password/email", this.form);
    }
  }
};
</script>

<style scoped>
</style>
