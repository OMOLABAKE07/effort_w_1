<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <div class="align-center">
            <center>
              <img :src="'/images/tams@2x.png'" width="150px" alt />
            </center>
          </div>
          <div class="modal-dialog w-100 mx-auto">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <form @submit.prevent="passwordUpdate">
              <div class="modal-content">
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Reset Password</div>
                      <span>Enter a new password</span>
                    </h4>
                  </div>
                  <b-form-group id="passwordUpdateEmail" label-for="email">
                    <b-form-input
                      id="email"
                      type="email"
                      required
                      placeholder="Enter email..."
                      v-model="form.email"
                    ></b-form-input>
                    <div v-if="$page.errors.email" class="text-danger">{{ $page.errors.email[0] }}</div>
                  </b-form-group>

                  <b-form-group id="passwordUpdatePassword" label-for="password">
                    <b-form-input
                      id="password"
                      type="password"
                      required
                      v-model="form.password"
                      placeholder="Enter password..."
                      autocomplete="new-password"
                    ></b-form-input>
                    <div
                      v-if="$page.errors.password"
                      class="text-danger"
                    >{{ $page.errors.password[0] }}</div>
                  </b-form-group>

                  <b-form-group id="passwordUpdateEmailConf" label-for="passwordconf">
                    <b-form-input
                      id="passwordconf"
                      type="password"
                      required
                      v-model="form.password_confirmation"
                      placeholder="Confirm Password"
                      autocomplete="new-password"
                    ></b-form-input>
                  </b-form-group>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-right">
                    <b-button type="submit" variant="primary" size="lg">Reset Password</b-button>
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
import Layout from "@/AgentLayouts/Wrappers/pagesLayout";
import Spinner from "vue-spinkit";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    Spinner,
    VueElementLoading
  },
  props: {
    email: "",
    token: "",
    email: ""
  },
  // Using a render function
  layout: (h, page) => h(Layout, [page]),
  data() {
    return {
      loading: false,
      form: {
        token: this.token,
        password: null,
        email: this.email,
        password_confirmation: null
      }
    };
  },
  methods: {
    passwordUpdate() {
      (this.loading = true),
        this.$inertia
          .post(this.$route("agent.password.update"), this.form, {
            replace: true,
            preserveState: false,
            preserveScroll: false,
            only: []
          })
          .then(() => {
            if (this.$page.errors.email) {
              swal("Error !", this.$page.errors.email[0], "danger");
              this.loading = false;
            }
            if (this.$page.errors.token) {
              swal("Error !", this.$page.errors.token[0], "danger");
              this.loading = false;
            }
          });
    }
  }
};
</script>

<style scoped>
</style>
