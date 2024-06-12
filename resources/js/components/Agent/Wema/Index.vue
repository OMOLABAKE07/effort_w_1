<template>
  <div>
    <div class="body-wrapper">
      <!-- The Navbar -->
      <!-- <div class="container"> -->
      <div class="topnav p-0 m-0" id="myTopnav">
        <div class="container">
          <div class="row">
            <div class="col-md-6  pt-0">

              <a href="https://wemabank.com/">
                <img
                  src="data:image/png;base64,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"
                  class="logo-img" alt="Logo" />
              </a>
            </div>

            <div class="col-md-6 pt-4">
              <button class="helpdesk-btn" @click="helpdesk">Helpdesk</button>
              <a href="javascript:void(0);" class="icon" @click="myFunction">
                <i class="fa fa-bars fa-1x"></i>
              </a>
            </div>
          </div>



        </div>
      </div>
      <!-- </div> -->
      <!-- The body -->
      <div class="rapo">
        <div class="container">
          <div class="row">
            <div class="col-md-6 mb-3 mb-lg-3">

              <div class="content1">
                <h1>Zero Subscription for School & Payment Solutions.</h1>
                <p>
                  Register your school and experience the administration of
                  teaching and learning activities in the digital space.
                </p>

                <h6>Already Registered?</h6>
                <div class="input-field">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Enter Your School Name Or Abbreviation"
                      v-model="filterSchool.search_school" @keyup="searchSchool(filterSchool.search_school)" />
                    <div class="input-group-append">
                      <button class="btn btn-secondary" type="button" @click="
                searchSchool(filterSchool.search_school)
                ">
                        <i :class="'bi bi-search' + ' ' + none"></i>
                        <div :class="'spinner-border text-light' + ' ' + none2"></div>
                      </button>
                    </div>
                  </div>
                </div>
                <div style="
                        border: solid 1px white;
                        color: white;
                        border-radius: 2%;
                        background-color: white;
                        height: auto;
                      " class="mt-3 pt-3" v-if="schools.result && this.filterSchool.search_school">
                  <ul>
                    <li v-for="(ser, i) in schools.result" :key="i" style="color:black;">
                      {{ ser.tenant_name }} -
                      <a :href="'https://@' + ser.domains[0].domain" target="_blank"
                        style="font-weight: bold; color: #B442A2">
                        <i class="fa fa-external-link fa-1x"></i></a>
                    </li>
                  </ul>
                </div>
                <p class="pt-5">
                  Explore other plan with school functionalities.
                </p>
                <button class="helpdesk-btn" @click="$bvModal.show('pick-winner')">All Plans</button>
                <b-modal size="xl" id="pick-winner" hide-footer :title="'All Plans'">
                  <PlansModal :my_modal="$bvModal" />
                </b-modal>
              </div>
            </div>
            <div class="col-md-6 mb-3 registration-wrapper">
              <div class="jumbotron">
                <div class="container">
                  <h1>Register Your School</h1>

                  <form action="" @submit.prevent="registerSchool()">
                    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                    <input type="text" class="form-control" name="" id="" placeholder="School Name"
                      v-model="form.tenant_name" />
                    <span class="text-danger float-left" v-if="errors.tenant_name">{{ errors.tenant_name[0] }}</span>
                    <input type="text" class="form-control mt-3" name="" id="" placeholder="School Short Name"
                      v-model="form.tenant_short_name" />
                    <h6 class="text-danger float-left d-block" style="display: block !important"
                      v-if="errors.tenant_short_name">
                      {{ errors.tenant_short_name[0] }}
                    </h6>
                    <p class="special-p pt-2">
                      Note: This will be used as your school domain name e.g
                      https://shortname.edutams.net
                    </p>
                    <div class="row col-md-12 col-12 ">
                      <textarea class="form-control mt-3 special-text" name="" id="" cols="30" rows="10"
                        placeholder="Institution Address" v-model="form.address"></textarea>
                      <span class="text-danger float-left" v-if="errors.address">{{ errors.address[0] }}</span>
                    </div>


                    <div class="row">
                      <div class="col-sm-12 mb-1 mt-2 font-size-lg ">
                        <span class="mr-3 ">Do you have a WEMA Account?</span>
                        <div class="custom-control custom-radio custom-control-inline mt-2">
                          <input type="radio" class="custom-control-input" v-model="form.wemaAccount" id="customRadio1"
                            name="example1" value="yes">
                          <label class="custom-control-label" for="customRadio1">Yes</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline mt-2">
                          <input type="radio" class="custom-control-input" v-model="form.wemaAccount" id="customRadio2"
                            name="example1" value="no">
                          <label class="custom-control-label" for="customRadio2">No</label>
                        </div>
                        <has-error :form="form" field="payCondition"></has-error>
                        <p></p>
                      </div>
                    </div>

                    <div class="row mb-1" v-show="form.wemaAccount == 'yes'">
                      <div class="col-md-6">
                        <input type="text" class="form-control" name="" id="" placeholder="WEMA Account Number"
                          v-model="form.wema_account_number" @keyup="verifyAccount" />
                      </div>
                      <div v-if="form.wema_account_number" class="col-md-6">
                        <div v-if="verifyLoading" class="mt-2">
                          <i class="fa fa fa-2x fa-circle-o-notch fa-spin"></i>
                        </div>
                        <div v-else-if="verifiedAccount">
                          <b>{{ verifiedAccount.name }}</b>
                        </div>
                        <div v-else class="py-2">
                          <b class="text-danger" style="font-size: 12px !important">
                            Invalid Wema Account Number
                          </b>
                        </div>
                      </div>

                    </div>
                    <div class="row col-md-12 col-12" v-show="form.wemaAccount == 'yes'">
                      <p class="special-p font-weight-bold text-dark">
                        Note: This account will be used for all fees collection
                      </p>
                    </div>
                    <div class="row mt-1" v-show="form.wemaAccount == 'yes'">
                      <div class="col-md-6">
                        <input type="text" class="form-control spec-form" name="" id=""
                          placeholder="Administrator First Name" v-model="form.admin_fname" />
                        <span class="text-danger float-left" v-if="errors.admin_fname">{{ errors.admin_fname[0]
                          }}</span>
                        <input type="text" class="form-control spec-form mt-3" name="" id=""
                          placeholder="Administrator Phone No" v-model="form.admin_phone" />
                        <span class="text-danger float-left" v-if="errors.admin_phone">{{ errors.admin_phone[0]
                          }}</span>
                        <select name="" id="" class="form-control spec-form3 mt-3" v-model="form.state"
                          @change="getLga">
                          <option value="">--Select State--</option>
                          <option :value="s.id" v-for="(s, i) in states" :key="i">
                            {{ s.stname }}
                          </option>
                        </select>
                        <span class="text-danger float-left" v-if="errors.state">{{ errors.state[0] }}</span>
                      </div>
                      <div class="col-md-6">
                        <input type="text" class="form-control spec-form2" name="" id=""
                          placeholder="Administrator Last Name" v-model="form.admin_lname" />
                        <span class="text-danger float-left" v-if="errors.admin_lname">{{ errors.admin_lname[0]
                          }}</span>
                        <input type="email" class="form-control spec-form2 mt-3" name="" id=""
                          placeholder="Administrator Email" v-model="form.admin_email" />
                        <span class="text-danger float-left " v-if="errors.admin_email">{{ errors.admin_email[0]
                          }}</span>
                        <select name="" id="" class="form-control spec-form4 mt-3" v-model="form.lga_id">
                          <option value="">--Select LGA--</option>
                          <option :value="l.id" v-for="(l, i) in lgas" :key="i">
                            {{ l.lganame }}
                          </option>
                        </select>
                        <span class="text-danger float-left" v-if="errors.lga_id">{{ errors.lga_id[0] }}</span>
                      </div>
                      <!-- <div class="col-md-12 check mt-3">
                        <input type="checkbox" name="" id="check" />
                        <label for="check">
                          I accept to the terms and conditions
                        </label>
                      </div> -->
                      <div class="col-md-12 mt-4">
                        <button class="register-btn" :disabled="form.wemaAccount == 'yes' && !verifiedAccount">
                          Register School
                        </button>
                      </div>
                    </div>

                    <div class="alert alert-info" v-show="form.wemaAccount == 'no'">
                      <p>
                        <b>You will need a wema account to proceed with your registration. </br> Kindly click on the
                          button below to create a wema business
                          account.</b>
                      </p>

                      <div class="col-md-12 mt-4 text-center mb-3 ">
                        <a href="https://business.alat.ng" target="_blank" class="register-btn wema_biz_acc">
                          Create Wema Business Account
                        </a>

                      </div>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>
          <!-- <div class="footer">
            <h5>Powered by:</h5>
            <img class="tams-img" src="https://edutams.net/images/tams@2x.png" alt="" />
          </div> -->
        </div>
      </div>
    </div>
  </div>
</template>
<style scoped>
.text-danger {
  font-size: 9px !important;
}

.none {
  display: none !important;
}
</style>
<script>
import Layout from "@/AgentLayouts/Wrappers/pagesLayout";
import Spinner from "vue-spinkit";
import VueElementLoading from "vue-element-loading";
import PlansModal from "./PlansModal.vue";
// import toastr from "toastr";
// import axios from "axios"

export default {
  components: {
    Spinner,
    VueElementLoading,
    PlansModal
  },
  data() {
    return {
      loading: false,
      lgas: {},
      filterSchool: {},
      states: {},
      filteredState: {},
      errors: {},
      none: "",
      none2: "none",
      verifyLoading: false,
      form: {
        email: null,
        password: null,
        remember: null,
        lga_id: "",
        state: "",
        wema_account_number: '',
        wemaAccount: 'yes'
      },
      verifiedAccount: null,
      schools: {},
      //   form: new Form({
      //     email: null,
      //     password: null,
      //     remember: null,//
      //   }),
    };
  },
  // Using a render function
  layout: (h, page) => h(Layout, [page]),

  methods: {
    closeMe() {
      this.my_modal.hide("pick-winner");
    },
    registerSchool() {
      this.loading = true;
      axios
        .post("api/agent/wema/register_schools", this.form)
        .then((res) => {
          this.loading = false;
          this.form = "";
          this.$swal(
            "Congrats",
            "Your school has been registered successfully. Visit your email for the school credentials",
            "success"
          );
        })
        .catch((error) => {
          this.loading = false;
          this.errors = error.response.data.errors;
          this.$swal("Error", "An error occured. Please, try again", "error");
          console.log(error);
        })
        .finally(() => {
          this.loading = false;
        });
      //   this.form
      //     .post("/agent/login")
      //     .then(({ data }) => {
      //       this.loading = false;
      //       this.$inertia.visit('/agent', {
      //           replace: false,
      //           preserveState: false,
      //           preserveScroll: false,
      //           only: [],
      //         })
      //     })
      //     .catch(() => {
      //       this.loading = false;
      //     })
    },
    getAllState() {
      this.loading = true;
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
          this.states.splice(26, 1);
          // console.log(this.filteredState);
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchStateError") + err, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getLga() {
      this.loading = true;
      axios
        .get(this.$route("app.lgas", this.form.state))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchLgaError"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    myFunction() {
      var x = document.getElementById("myTopnav");
      if (x.className === "topnav") {
        x.className += " responsive";
      } else {
        x.className = "topnav";
      }
    },
    searchSchool(search_school) {
      this.none = "none";
      this.none2 = "";
      let payload = {
        seed: this.filterSchool.search_school,
      };
      axios
        .post("/tenant/search", payload)
        .then((response) => {
          this.none = "";
          this.none2 = "none";
          if (response.data.status) {
            this.schools = response.data;
          }
          // else {
          //   swal({
          //     text: "No Record found",
          //     title: "Error",
          //     icon: "error",
          //   });
          // }
        })
        .catch((err) => {
          this.none = "";
          this.none2 = "none";
        });
    },
    helpdesk() {
      window.open('https://helpdesk.edutams.net', '_blank');
    },
    verifyAccount() {
      if (this.form.wema_account_number.length == 10) {
        this.verifyLoading = true
        axios.post("/wema/verify_account", this.form)
          .then(res => {
            this.verifiedAccount = res.data.response
          })
          .finally(() => { this.verifyLoading = false })
      }
    }
  },
  mounted() {
    this.getAllState();
  },
};
</script>

<style scoped>
.wema_biz_acc {
  text-decoration: none;
}

a:hover {
  text-decoration: none;
}
</style>