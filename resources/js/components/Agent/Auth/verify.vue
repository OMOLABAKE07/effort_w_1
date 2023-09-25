<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <!--<div class="app-logo-inverse mx-auto mb-3" />-->
          <div class="align-center">
            <center>
              <img :src ="'/images/tams@2x.png'" width="150px" alt ="" >
            </center>
          </div>

          <div class="modal-dialog w-100 mx-auto">
            <form @submit.prevent="doLogin">
              <div class="modal-content">
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Verify Your Email Address</div>
                      <span>Please sign in to your account below.</span>
                    </h4>
                  </div>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-right">
                    <b-button type="submit" variant="primary" size="lg">Login to Dashboard</b-button>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="text-center text-white opacity-8 mt-3">Copyright &copy; TAMS {{ new Date().getFullYear() }}</div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
import Layout from "@/AgentLayouts/Wrappers/pagesLayout";
export default {
  data() {
    return {};
  },
  // Using a render function
  layout: (h, page) => h(Layout, [page]),

  methods: {}
};
</script>

<style scoped>
</style>
