<template>
  <div>
    <title>{{ tenant.sch_name }}</title>
    <transition name="fade" mode="out-in" appear>
        <div class="h-100 bg-plum-plate bg-animation">
            <div class="d-flex h-100 justify-content-center align-items-center">
                <b-col md="8" class="mx-auto app-login-box">
                <!-- <div class="app-logo-inverse mx-auto mb-3" /> -->
                <div class="align-center">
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
                <b-form @submit.prevent="authenticate">
                    <div class="modal-dialog w-100 mx-auto">
                    <div class="modal-content">
                        <div class="modal-body">
                        <div class="h5 modal-title text-center">
                            <h4 class="mt-2">
                            <div>Welcome back</div>
                            <span>Two Factor Authentication.</span>
                            </h4>
                        </div>
                        <b-form-group
                            id="authEmailInputGroup"
                            label-for="authEmailInput"
                           
                        >
                            <b-form-input
                            id="authEmailInput"
                             style="width:100%;"
                            type="number"
                            v-model="form.token"
                            required
                            placeholder="Enter Token..."
                            :class="{
                                'is-invalid': form.errors.has('token'),
                              }"
                            aria-describedby="authEmailInputFeedback"
                            >
                            </b-form-input>
                        </b-form-group>

                        </div>
                        <div class="modal-footer" style="display:block !important;">
                            <div class="row">
                                <div class=" col-12 text-center">
                                    <b-button variant="primary" type="submit" size="lg"
                                    >
                                    <i class="fa fa-fw fa-sign-in-alt mr-1"></i>
                                    Authenticate</b-button>
                                </div>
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
    </transition>
  </div>
</template>

<script>
import toastr from "toastr";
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
      parent: {},
      form: new Form({
        token: null,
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
    authenticate() {
    //   this.$cookies.remove("current_sub_school");
      this.loading = true;
      this.form
        .post("/2fa/authenticate", this.form)
        .then(({ data }) => {
          this.loading = false;
           
          // this will add record to the users table
            toastr["success"]("User Authenticated", "Success");
          this.$inertia.visit("/", {
            replace: false,
            preserveState: false,
            preserveScroll: false,
            only: [],
          });
          window.location = "/";
        })
        .catch((err) => {
          this.loading = false;
          toastr["error"]("Invalid Token Supplied", "Error");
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

#authEmailInput{
    padding : 15px !important;
    text-align: center;
}
#authEmailInput::placeholder{
    text-align: center;

}
</style>
