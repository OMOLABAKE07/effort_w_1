<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <!--  <div class="app-logo-inverse mx-auto mb-3" />-->
          <div class="align-center">
            <center>
              <img :src="'/webassets2/img/tams_logo.png'" width="150px" alt />
            </center>
          </div>
          <div class="modal-dialog w-400 mx-auto">
            <div class="modal-content">
              <div class="modal-body">
                <div class="h5 modal-title text-center">
                  <h4 class="mt-2">
                    <div>Inactive Agent Account</div>
                  </h4>
                </div>
                <div class="alert alert-warning">
                  Your Account is still being reviewed for activation.
                  <br />You will be contacted for further neccesary action.
                </div>
                <div class="social-medias">
                  <ul>
                    <li>
                      <a target="_blank" href="https://www.facebook.com/edutams"
                        ><i style="color: #1877F2;"
                        class="fa fa-facebook"
                        ></i
                      ></a>
                    </li>
                    <li>
                      <a
                        target="_blank"
                        href="https://t.me/EduTAMSconnect"
                      >
                        <i style="color: #fa7e1e;" class="fa fa-telegram"></i
                      ></a>
                    </li>
                    <li>
                      <a
                        target="_blank"
                        href="whatsapp://send?phone=+2349039855429"
                      >
                        <i style="color: #25D366.;" class="fa fa-whatsapp"></i
                      ></a>
                    </li>
                    <li>
                      <a
                        target="_blank"
                        href="mailto:sales@edutams.net.com"
                      >
                        <i class="fa fa-envelope"></i
                      ></a>
                    </li>
                    
                  </ul>
                </div>
              </div>
              <div class="modal-footer clearfix d-flex">
                <div class="d-flex justify-content-between">
                  <div class="fa-phones">
                      <a target="_blank" href=""
                        ><i class="fa fa-phone"></i
                      ></a> 08054105670
                  </div>
                  <div>
                    <b-button
                    type="button"
                    @click="doLogout"
                    ariant="primary"
                    size="lg"
                    class="float-right"
                    >Logout</b-button
                  >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center text-white opacity-8 mt-3">
            Copyright &copy; TAMS {{ new Date().getFullYear() }}
          </div>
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

  methods: {
    doLogout() {
      this.$inertia.post(
        "/agent/logout",
        {},
        {
          replace: false,
          preserveState: true,
          preserveScroll: false,
          only: [],
        }
      );
    },
  },
};
</script>

<style scoped>

.social-medias{
  display: flex;
  justify-content: center; /* Center horizontally */
  align-items: center;
}
.social-medias ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.social-medias ul li {
  display: inline-block;
  margin-right: 10px;
}

.social-medias ul li:last-child {
  margin-right: 0;
}

.social-medias ul li a i {
  font-size: 24px;
  border-radius: 50%; 
  padding: 10px; 
  background-color: #ccc; 
  /* color: #fff;  */
  text-align: center;
  width: 40px; 
  height: 40px; 
  display: inline-flex;
  justify-content: center;
  align-items: center;
  transition: background-color 0.3s ease; 
}
.fa-phones {
  display: flex;
  align-items: center;
  font-size: 18px; 
  color: #333; 
  padding: 10px; 
  border-radius: 5px; 
}

.fa-phones i {
  font-size: 24px; 
  margin-right: 10px; 
  color: #007bff; 
}

.fa-phones a {
  text-decoration: none; 
  color: #007bff; 
}

.fa-phones a:hover {
  text-decoration: underline; 
}

/* .social-medias ul li a i:hover {
  background-color: #007bff; 
} */


</style>
