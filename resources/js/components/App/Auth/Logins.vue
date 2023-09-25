<template>
  <div>
    <transition name="fade" mode="out-in" appear>
      <div class="h-100 bg-light">
          <b-row class="h-100 no-gutters">
              <!-- this is the aside mini web page code below -->
              <b-col lg="7" sm="12" class="d-lg-block h-100">
                  <b-col lg="12">
                    <b-row>
                      <b-col lg="2" class="border-right">
                        <img :src="'/images/tams-logo.png'" width="100px" alt />
                      </b-col>
                      <b-col lg="10">
                        <h1 style="text-align:center; ">Tai Solarin University Of Education</h1>
                      </b-col>
                    </b-row>
                    <div class="slider-light">
                        <slick ref="slick" :options="slickOptions6">
                            <div
                                class="position-relative d-flex justify-content-center align-items-center bg-plum-plate" style="height:300px;">
                                <div class="slide-img-bg" style="height:300px;" />
                                <div class="slider-content text-light">
                                    <h3>Real-time Class Interaction</h3>
                                    <p>
                                      Live chat sessions between the teacher and students to extend class room discussion
                                    </p>
                                </div>
                            </div>
                            <div
                                class="position-relative d-flex justify-content-center align-items-center bg-premium-dark" style="height:300px;">
                                <div class="slide-img-bg" style="height:300px;"/>
                                <div class="slider-content text-light">
                                    <h3>E-learning Materials</h3>
                                    <p>
                                        Text and video content is made available by the teacher for topics in the scheme of work to enhance students' self-study
                                    </p>
                                </div>
                            </div>
                            <div
                                class="position-relative d-flex justify-content-center align-items-center bg-sunny-morning" style="height:300px;">
                                <div class="slide-img-bg opacity-6" style="height:300px;" />
                                <div class="slider-content text-light">
                                    <h3>Assessment</h3>
                                    <p>
                                        Teacher can set quizes and assignments to evaluate students' understanding of class discussions
                                    </p>
                                </div>
                            </div>
                        </slick>
                    </div>
                    <b-row class="p-4">
                      <b-col lg="6" md="12" sm="12" class="border-right">
                        <h4>Welcome Note</h4>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad distinctio quibusdam animi nemo facere velit sunt quaerat, magni iste quos perspiciatis suscipit illum dolorem dicta? Placeat nemo magnam quam iure!</p>
                      </b-col>
                      <b-col lg="6" md="12" sm="12">
                        <h4>Notification</h4>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad distinctio quibusdam animi nemo facere velit sunt quaerat, magni iste quos perspiciatis suscipit illum dolorem dicta? Placeat nemo magnam quam iure!</p>
                      </b-col>
                    </b-row>
                  </b-col>
                <div class="text-center text-white opacity-8 bg-dark" style="position: fixed;bottom: 0px;width: 60%;">
                    Copyright &copy; TAMS {{ new Date().getFullYear() }}
                </div>
              </b-col>
              <!-- this is the log in page code below -->
              <b-col lg="5" md="12"  sm="12" class="h-100 d-flex bg-plum-plate bg-animation justify-content-center align-items-center">
                  <b-col lg="9" md="10" sm="12" class="mx-auto app-login-box">
                      <div class="align-center">
                      <center>
                        <img :src="'/images/tams-logo.png'" width="150px" alt />
                      </center>
                    </div>
                    <div class="modal-dialog w-100 mx-auto">
                      <form @submit.prevent="doLogin">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div class="modal-content">
                          <div class="modal-body">
                            <div class="h5 modal-title text-center">
                              <h4 class="mt-2">
                                <div>Login</div>
                              </h4>
                            </div>
                            <b-form-group id="exampleInputGroup1" label-for="email">
                              <b-form-input
                                id="email"
                                type="email"
                                required
                                placeholder="Enter email..."
                                v-model="form.email"
                              ></b-form-input>
                              <div v-if="$page.errors.email">{{ $page.errors.email[0] }}</div>
                            </b-form-group>
                            <b-form-group id="exampleInputGroup2" label-for="password">
                              <b-form-input
                                id="password"
                                type="password"
                                required
                                v-model="form.password"
                                placeholder="Enter password..."
                              ></b-form-input>
                              <div v-if="$page.errors.password">{{ $page.errors.password[0] }}</div>
                            </b-form-group>
                            <b-form-checkbox
                              v-model="form.remember"
                              name="remember"
                              id="exampleCheck"
                            >Keep me logged in</b-form-checkbox>
                            <div class="divider" />
                            <h6 class="mb-0">
                              No account?
                              <a href="javascript:void(0);" class="text-primary">Sign up</a>
                            </h6>
                          </div>
                          <div class="modal-footer clearfix">
                            <div class="float-left">
                              <inertia-link class="btn-lg btn btn-link" href="password/reset">Recover Password</inertia-link>
                            </div>
                            <div class="float-right">
                              <b-button type="submit" variant="primary" size="lg">Login to Dashboard</b-button>
                            </div>
                          </div>
                        </div>
                      </form>
                    </div>
                      <div class="text-center text-white opacity-8 mt-3">
                        Copyright &copy; TAMS {{ new Date().getFullYear() }}</div>
                  </b-col>
              </b-col>
          </b-row>
      </div>
  </transition>
 
  </div>
  
      
 
</template>

<script>
import Layout from "@/AgentLayouts/Wrappers/pagesLayout";
import Spinner from "vue-spinkit";
import Slick from 'vue-slick';
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    Spinner,
    "slick" : Slick,
    VueElementLoading
  },
  data() {
    return {
      loading: false,
      form: {
        email: null,
        password: null,
        remember: null
      },
      slickOptions6: {
                dots: true,
                infinite: true,
                speed: 500,
                arrows: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                fade: true,
                initialSlide: 0,
                autoplay: true,
                adaptiveHeight: true
            },

            slide: 0,
            sliding: null
    };
  },
  layout: (h, page) => h(Layout, [page]),
  methods: {
    doLogin() {
      this.loading = true;
      this.$inertia.post("/login", this.form).finally(() => {
        this.loading = false;
      });
    },
    handleClick(newTab) {
                this.currentTab = newTab;
            },
            next() {
                this.$refs.slick.next();
            },

            prev() {
                this.$refs.slick.prev();
            },

            reInit() {
                this.$nextTick(() => {
                    this.$refs.slick.reSlick();
                });
            },

            onSlideStart(slide) {
                this.sliding = true
            },
            onSlideEnd(slide) {
                this.sliding = false
            }
  }
};
</script>

<style scoped>
</style>
