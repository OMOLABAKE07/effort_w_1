<template>
  <div>
    <title>{{ tenant.sch_name }}</title>
    <transition name="fade" mode="out-in" appear>
      <div class="bg-light">
        <b-row class="no-gutters">
          <!-- this is the log in page code below -->
          <b-col
            lg="12"
            md="12"
            sm="12"
            class="d-flex bg-animation justify-content-center align-items-center"
            :class="colorScheme.sidecolor"
          >
            <b-col
              lg="12"
              md="12"
              sm="12"
              class="mx-auto app-login-box p-4"
              style="
                background-color: hsla(120, 2%, 1%, 0.2);
                border-radius: 4px;
                box-shadow: 0px 0px 20px white;
              "
            >
              <b-row class="">
                <b-col lg="12" md="12" sm="12">
                  <div class="align-center mt-4">
                    <center>
                      <img
                        v-if="tenant.image != ''"
                        :src="tenant.image"
                        width="100px"
                        height="100px"
                        alt
                      />
                      <img
                        v-else
                        :src="agent.image"
                        width="100px"
                        alt
                      />
                    </center>
                  </div>
                  <div class="">
                    <form @submit.prevent="doLogin">
                      <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div>
                        <div class="modal-title text-center text-white">
                          <div class="mb-3 h4">
                            {{ tenant.sch_name }}
                          </div>
                          <div class="mb-2">
                            Admin Login
                          </div>
                        </div>
                        <b-form-group
                          id="exampleInputGroup1"
                          label-for="email"
                          class="mb-4"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                <i class="fa fa-user"></i>
                              </span>
                            </div>
                            <input
                              id="email"
                              style="padding: 1.4rem 0.99rem"
                              type="text"
                              required
                              class="form-control"
                              placeholder="Enter email, Userid or Phone Number"
                              v-model="form.email"
                              :class="{
                                'is-invalid': form.errors.has('email'),
                              }"
                              name="email"
                            />
                            <has-error :form="form" field="email"></has-error>
                          </div>
                        </b-form-group>
                        <b-form-group
                          id="exampleInputGroup2"
                          label-for="password"
                          class="mb-4"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                <i class="fa fa-lock"></i>
                              </span>
                            </div>
                            <input
                              id="password"
                              style="padding: 1.4rem 0.99rem"
                              type="password"
                              required
                              class="form-control"
                              placeholder="Enter Password..."
                              v-model="form.password"
                              :class="{
                                'is-invalid': form.errors.has('password'),
                              }"
                              name="email"
                            />
                            <has-error
                              :form="form"
                              field="password"
                            ></has-error>
                          </div>
                        </b-form-group>

                        <div class="divider mb-4" />
                        <div class="row">
                          <div class="col-md-7">
                            <div
                              class="form-group text-white"
                              style="font-size: 15px"
                            >
                              Forgot Password?
                              <inertia-link class=" " href="password/reset">
                                <!-- <i class="fa fa-fw fa-exclamation-triangle mr-2"></i> -->
                                Reset
                              </inertia-link>
                            </div>
                          </div>
                          <div class="col-md-5">
                            <div class="form-group">
                              <b-button
                                type="submit"
                                class="mb-4 w-100"
                                variant="primary"
                                size="lg"
                              >
                                <i class="fa fa-sign-in mr-2"></i>
                                Login
                              </b-button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <b-row class="mt-4">
                        <b-col
                          md="12"
                          sm="12"
                          lg="12"
                          style="height: 80px; visibility: hidden"
                          class="hiddenText"
                        >
                          Lorem ipsum dolor sit, amet consectetur adipisicing
                          elit. Voluptatibus, est ab earum vitae molestiae
                          aspernatur natus dolorem. Exercitationem voluptate,
                          delectus nobis iure facere recusandae repellendus
                          accusantium non aliquam magnam assumenda!
                        </b-col>
                      </b-row>
                    </form>
                  </div>
                </b-col>
              </b-row>

              <div class="text-center text-white opacity-8">
                <span style="font-size: 10px">Powered By </span> <br />
                <img
                  :src="agent.image"
                  height="30px"
                  width="30px"
                  style="border-radius: 50%"
                  class="mr-2 ml-2"
                />
                {{ agent.org_name }}
              </div>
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
import Slick from "vue-slick";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    Spinner,
    slick: Slick,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      tenant: {},
      agent: {},
      colorScheme: "",
      form: new Form({
        email: null,
        password: null,
        remember: null, //
      }),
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
        adaptiveHeight: true,
      },

      slide: 0,
      sliding: null,
    };
  },
  layout: (h, page) => h(Layout, [page]),
  methods: {
    doLogin() {
      this.$cookies.remove("current_sub_school");
      this.loading = true;
      this.form
        .post("/minipay/login")
        .then(({ data }) => {
          this.loading = false;

          // this will add record to the users table

          this.$inertia.visit("/minipay/admin", {
            replace: false,
            preserveState: false,
            preserveScroll: false,
            only: [],
          });
          window.location = "/minipay/admin";
        })
        .catch(() => {
          this.loading = false;
        });
    },
    
    getTenant() {
      axios.get(this.$route("app.tenant.details")).then((res) => {
        this.tenant = res.data.tenant;
        this.agent = res.data.agent[0];
        this.colorScheme = JSON.parse(res.data.colorScheme);
        this.admission = res.data.admission;
        this.adm_batch = res.data.adm_batch;
        this.admissionBatchDetails = res.data.admissionBatchDetails;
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
      this.sliding = true;
    },
    onSlideEnd(slide) {
      this.sliding = false;
    },
  },
  created() {
    this.getTenant();
  },
};
</script>

<style scoped>
#pack {
  max-height: 600px;
  overflow-y: scroll;
  overflow-x: hidden;
}
.fa {
  font-size: 20px !important;
}
/* width */
::-webkit-scrollbar {
  width: 10px;
}

/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey;
  border-radius: 10px;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: grey;
  border-radius: 10px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: grey;
}
.hiddenText {
  display: none;
}
@media (max-width: 576px) {
  .hiddenText {
    display: block;
  }
}

.text-lighter .text-admission {
  color: #fff;
}

.text-darker .text-admission {
  color: #000;
}
</style>
