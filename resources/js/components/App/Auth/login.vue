<template>
  <div>
    <title>{{ tenant.sch_name }}</title>
    <transition name="fade" mode="out-in" appear>
      <div class="h-100 bg-light">
        <b-row class="h-100 no-gutters">
          <!-- this is the log in page code below -->
          <b-col
            lg="12"
            md="12"
            sm="12"
            class="h-100 d-flex bg-animation justify-content-center align-items-center"
            :class="colorScheme.sidecolor"
          >
            <b-col
              :lg="admission != 0 ? '8' : '4'"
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
                <b-col
                  lg="6"
                  md="12"
                  sm="12"
                  class="align-self-center pl-5 pr-5 pb-5 pt-2"
                  v-if="admission != 0"
                >
                  <div class="text-center text-admission">
                    <h1 class="text-bolder">
                      {{ activeSessionTerm }}
                    </h1>
                    <h3 class="mt-4">Online Application</h3>
                    <h1
                      class="display"
                      style="font-size: 80px; font-family: rockwell extrabold"
                    >
                      {{ adm_batch != 0 ? "NOW OPEN" : "CLOSED" }}
                    </h1>
                  </div>
                  <b-row class="text-center mt-5">
                    <b-col md="6" sm="12" v-if="adm_batch != 0">
                      <inertia-link
                        class="btn-lg btn btn-primary btn-block"
                        variant="primary"
                        href="/admission/open-admission"
                        >Apply Now</inertia-link
                      >
                    </b-col>
                    <b-col md="6" sm="12" v-if="adm_batch != 0">
                      <button
                        class="btn-lg btn btn-warning btn-block"
                        variant="primary"
                        href=""
                        @click.prevent="$bvModal.show('parent_verify')"
                      >
                        Continue Application
                      </button>
                    </b-col>
                    <b-col md="12" sm="12" class="mt-3">
                      <button
                        class="btn-lg btn btn-info w-100"
                        variant="primary"
                        href="/admission/open-admission"
                        @click="$bvModal.show('admission_status')"
                      >
                        Check Admission Status
                      </button>
                    </b-col>
                  </b-row>
                </b-col>
                <b-col :lg="admission != 0 ? '6' : '12'" md="12" sm="12">
                  <div class="align-center mt-4">
                    <center>
                      <img
                        v-if="tenant.image != ''"
                        :src="tenant.image"
                        width="100px"
                        height="100px"
                        alt
                      />
                      <img v-else :src="agent.image" width="100px" alt />
                    </center>
                  </div>
                  <div class="mx-auto p-3">
                    <form @submit.prevent="doLogin">
                      <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div
                        class="  "
                        :class="admission != 0 ? 'border-left pl-5' : ''"
                      >
                        <div class="modal-title text-center text-white">
                          <div class="mb-3 h4">
                            {{ tenant.sch_name }}
                          </div>
                          <div class="mb-2">
                            (Single Login Interface for Staff, Student and
                            Parent)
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
    <!-- modal -->
    <b-modal id="admission_status" hide-footer size="lg">
      <template v-slot:modal-title>
        Check Admission Status
        <b-badge href="#" variant="info" id="editAdmission" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'editAdmission'"
        :placement="'right'"
        title="Edit Admission Details"
        triggers="hover focus"
        :content="'Here you can edit already created admission to your preference.'"
      ></b-popover>
      <AdmissionStatus :my_modal="this.$bvModal" />
    </b-modal>
    <!-- end modal -->
    <!-- modal -->
    <b-modal id="parent_verify" hide-footer size="lg">
      <template v-slot:modal-title>
        Continue Application
        <b-badge href="#" variant="info" id="editAdmission" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'editAdmission'"
        :placement="'right'"
        title="Edit Admission Details"
        triggers="hover focus"
        :content="'Here you can edit already created admission to your preference.'"
      ></b-popover>

      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <form @submit.prevent="processParent">
              <div class="row">
                <div class="col-12">
                  <b-form-group
                    id="exampleInputGroup1"
                    label-for="email"
                    class="mb-4"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">
                          Open Applications
                        </span>
                      </div>
                      <select
                        name=""
                        class="form-control"
                        id=""
                        v-model="admid"
                        required
                      >
                        <option value="">--Choose Admissions--</option>
                        <option
                          :value="add.id"
                          v-for="(add, index) in admissionBatchDetails"
                          :key="index"
                        >
                          {{ add.sub_sch_name }}/{{ add.batchname }}/{{
                            add.sesname
                          }}
                        </option>
                      </select>
                      <has-error :form="form" field="email"></has-error>
                    </div>
                  </b-form-group>
                </div>
                <div class="col-sm-6">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Surname</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="parent.lname"
                      required
                    />
                    <b class="text-danger">*</b>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Firstname</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="parent.fname"
                      required
                    />
                    <b class="text-danger">*</b>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Phone</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="parent.phone"
                      placeholder="(e.g. 08051111111)"
                      v-mask="'###########'"
                      required
                    />
                    <b class="text-danger">*</b>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Gender</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="parent.sex"
                      required
                    >
                      <option value="male">Male</option>
                      <option value="female">Female</option>
                    </select>
                    <b class="text-danger">*</b>
                  </div>
                </div>
              </div>
              <div class="text-right">
                <button type="submit" class="btn-shadow btn-lg btn-primary">
                  Save & Continue
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </b-modal>
    <!-- end modal -->
  </div>
</template>

<script>
import Layout from "@/AgentLayouts/Wrappers/pagesLayout";
import AdmissionStatus from "./Admission-Status";
import Spinner from "vue-spinkit";
import Slick from "vue-slick";
import VueElementLoading from "vue-element-loading";
import VerifyParent from "@/components/App/Admission/Client/Application/verify-parent";
export default {
  components: {
    Spinner,
    slick: Slick,
    VueElementLoading,
    AdmissionStatus,
    VerifyParent,
  },
  data() {
    return {
      loading: false,
      tenant: {},
      agent: {},
      colorScheme: "",
      admission: "",
      adm_batch: "",
      admid: "",
      admissionBatchDetails: {},
      activeSessionTerm: [],
      parent: {},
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
      // this.$inertia.post("/login", this.form).finally(() => {
      //   this.loading = false;
      // });

      this.form
        .post("/login")
        .then(({ data }) => {
          this.loading = false;

          // this will add record to the users table

          this.$inertia.visit("/", {
            replace: false,
            preserveState: false,
            preserveScroll: false,
            only: [],
          });
          window.location = "/";
        })
        .catch(() => {
          this.loading = false;
        });
    },

    getActiveSessionTerm() {
      this.Loading = true;
      axios
        .post("/admission/getNextTerm")
        .then((res) => {
          this.activeSessionTerm = res.data.session.sesname;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.Loading = false;
        });
    },
    processParent() {
      this.verifyLoading = true;
      this.form = new Form(this.parent);
      this.$inertia
        .post("/admission/application/form/" + this.admid, this.form)
        .finally(() => {
          this.verifyLoading = false;
          eventBus.$emit("verifyParent");
          toastr["success"](this.getMessage("processParentSuccess"), "Success");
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

  mounted: function () {
    this.getActiveSessionTerm();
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
