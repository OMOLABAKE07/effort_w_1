<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <!-- <div class="app-logo-inverse mx-auto mb-3" /> -->
          <div class="align-center">
            <center>
              <img
                :src="'/webassets2/img/partners/wema-logo.png'"
                color="white"
                width="150px"
  
                alt
              />
            </center>
          </div>
          <div class="modal-dialog w-100 mx-auto">

            <form @submit.prevent="doLogin">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="modal-content">
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      
                      <div>Agent Login</div>
                      <!-- <span>Sign in to your account.</span> -->
                    </h4>
                  </div>

                  <b-form-group
                    id="exampleInputGroup1"
                    label-for="email"
                    description
                  >
                    <b-form-input
                      id="input-email"
                      class="mt-3"
                      type="email"
                      required
                      placeholder="Enter username or email..."
                      v-model="form.email"
                      :class="{ 'is-invalid': form.errors.has('email') }"
                      name="email"
                    ></b-form-input>
                    <has-error :form="form" field="email"></has-error>
                  </b-form-group>
                  <b-form-group id="exampleInputGroup2" label-for="password">
                    <b-form-input
                      id="input-password"
                      class="mt-3"
                      type="password"
                      required
                      v-model="form.password"
                      placeholder="Enter password..."
                      :class="{ 'is-invalid': form.errors.has('password') }"
                      name="password"
                    ></b-form-input>
                    <has-error :form="form" field="password"></has-error>
                  </b-form-group>
                  <b-form-checkbox
                    v-model="form.remember"
                    name="remember"
                    id="exampleCheck"
                    class="mt-3"
                    >Keep me logged in</b-form-checkbox
                  >
                  <div class="divider m-4" />
                  <h6 class="mb-0">
                    No account?
                    <a
                      href="http://mysaas.test/#agent-registration"
                      class="text-primary"
                      >Sign-up Now</a
                    >
                  </h6>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-left">
                    <inertia-link
                      class="btn-lg btn btn-link"
                      :href="$route('agent.password.request')"
                      >Recover Password</inertia-link
                    >
                  </div>
                  <div class="float-right">
                    <b-button type="submit" variant="primary" size="lg"
                      >Login</b-button
                    >
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="text-center text-white opacity-8 mt-3">
            &copy; EduTAMS {{ new Date().getFullYear() }}
          </div>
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
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      // form: {
      //   email: null,
      //   password: null,
      //   remember: null
      // },
      form: new Form({
        email: null,
        password: null,
        remember: null, //
      }),
    };
  },
  // Using a render function
  layout: (h, page) => h(Layout, [page]),

  methods: {
    doLogin() {
      this.loading = true;
      // this.$inertia.post("/agent/login", this.form).then(res=>{
      // }).catch(error=>{
      //   console.log(error)
      // })
      // .finally(() => {
      //   this.loading = false;
      // });
      this.form
        .post("/agent/login")
        .then(({ data }) => {
          this.loading = false;
          this.$inertia.visit("/agent", {
            replace: false,
            preserveState: false,
            preserveScroll: false,
            only: [],
          });
        })
        .catch(() => {
          this.loading = false;
        });
    },
  },
};
</script>

<style scoped>
</style>
