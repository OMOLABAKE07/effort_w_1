<template>
  <div>
    <div class="body-wrapper">
      <!-- The Navbar -->
      <!-- <div class="container"> -->
      <div class="topnav" id="myTopnav">
        <div class="container">
          <a href="#home">
            <img
              src="https://res.cloudinary.com/crownbirthltd/image/upload/v1656939517/g4ur1qggbctkwdnh19vz.jpg"
              class="logo-img"
              alt=""
            />
          </a>
          <button class="helpdesk-btn" @click="helpdesk">Helpdesk</button>
          <a href="javascript:void(0);" class="icon" @click="myFunction">
            <i class="fa fa-bars fa-1x"></i>
          </a>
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
                    <input
                      type="text"
                      class="form-control"
                      placeholder="Enter Your School Name Or Abbreviation"
                      v-model="filterSchool.search_school"
                      @keyup="searchSchool(filterSchool.search_school)"
                    />
                    <div class="input-group-append">
                      <button
                        class="btn btn-secondary"
                        type="button"
                        @click="
                          searchSchool(filterSchool.search_school)
                        "
                      >
                        <i :class="'bi bi-search' + ' ' + none"></i>
                        <div :class="'spinner-border text-light' + ' ' + none2"></div>
                      </button>
                    </div>
                  </div>
                </div>
                <div
                      style="
                        border: solid 1px white;
                        color: white;
                        border-radius: 2%;
                        background-color: white;
                        height: auto;
                      "
                      class="mt-3 pt-3"
                      v-if="schools.result && this.filterSchool.search_school"
                    >
                      <ul>
                        <li v-for="(ser, i) in schools.result" :key="i" style="color:black;">
                          {{ ser.tenant_name }} -
                          <a
                            :href="'https://@' + ser.domains[0].domain"
                            target="_blank"
                            style="font-weight: bold; color: #B442A2"
                          >
                            <i class="fa fa-external-link fa-1x"></i
                          ></a>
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
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <input
                      type="text"
                      class="form-control"
                      name=""
                      id=""
                      placeholder="School Name"
                      v-model="form.tenant_name"
                    />
                    <span
                      class="text-danger float-left"
                      v-if="errors.tenant_name"
                      >{{ errors.tenant_name[0] }}</span
                    >
                    <input
                      type="text"
                      class="form-control mt-3"
                      name=""
                      id=""
                      placeholder="School Short Name"
                      v-model="form.tenant_short_name"
                    />
                    <h6
                      class="text-danger float-left d-block"
                      style="display: block !important"
                      v-if="errors.tenant_short_name"
                    >
                      {{ errors.tenant_short_name[0] }}
                    </h6>
                    <p class="special-p pt-2">
                      Note: This will be used as your school domain name e.g
                      https://shortname.edutams.net
                    </p>
                    <div class="row col-md-12 col-12 ">
                      <textarea class="form-control mt-3 special-text" name="" id="" cols="30" rows="10" placeholder="Institution Address"
                        v-model="form.address"></textarea>
                      <span class="text-danger float-left" v-if="errors.address">{{ errors.address[0] }}</span>
                    </div>
                    

                    <div class="row">
                      <div class="col-sm-12 mb-1 mt-2 font-size-lg ">
                        <span class="mr-3 ">Do you have a WEMA Account?</span>
                        <div class="custom-control custom-radio custom-control-inline mt-2">
                          <input type="radio" class="custom-control-input" v-model="form.wemaAccount" id="customRadio1" name="example1"
                            value="yes">
                          <label class="custom-control-label" for="customRadio1">Yes</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline mt-2">
                          <input type="radio" class="custom-control-input" v-model="form.wemaAccount" id="customRadio2" name="example1"
                            value="no">
                          <label class="custom-control-label" for="customRadio2">No</label>
                        </div>
                        <has-error :form="form" field="payCondition"></has-error>
                        <p></p>
                      </div>
                    </div>

                    <div class="row mb-1" v-show="form.wemaAccount =='yes'">
                      <div class="col-md-6">
                        <input type="text" class="form-control" name="" id="" placeholder="WEMA Account Number" 
                          v-model="form.wema_account_number" @keyup="verifyAccount" 
                        />
                      </div>
                      <div v-if="form.wema_account_number" class="col-md-6">
                        <div v-if="verifyLoading" class="mt-2">
                          <i class="fa fa fa-2x fa-circle-o-notch fa-spin"></i>
                        </div>
                        <div v-else-if="verifiedAccount">
                          <b>{{verifiedAccount.name}}</b>
                        </div>
                        <div v-else class="py-2">
                          <b class="text-danger" style="font-size: 12px !important">
                            Invalid Wema Account Number
                          </b>
                        </div>
                      </div>
                   
                    </div>
                    <div class="row col-md-12 col-12" v-show="form.wemaAccount =='yes'">
                      <p class="special-p font-weight-bold text-dark">
                        Note: This account will be used for all fees collection
                      </p>
                    </div>
                    <div class="row mt-1" v-show="form.wemaAccount =='yes'">
                      <div class="col-md-6">
                        <input
                          type="text"
                          class="form-control spec-form"
                          name=""
                          id=""
                          placeholder="Administrator First Name"
                          v-model="form.admin_fname"
                        />
                        <span
                          class="text-danger float-left"
                          v-if="errors.admin_fname"
                          >{{ errors.admin_fname[0] }}</span
                        >
                        <input
                          type="text"
                          class="form-control spec-form mt-3"
                          name=""
                          id=""
                          placeholder="Administrator Phone No"
                          v-model="form.admin_phone"
                        />
                        <span
                          class="text-danger float-left"
                          v-if="errors.admin_phone"
                          >{{ errors.admin_phone[0] }}</span
                        >
                        <select
                          name=""
                          id=""
                          class="form-control spec-form3 mt-3"
                          v-model="form.state"
                          @change="getLga"
                        >
                          <option value="">--Select State--</option>
                          <option
                            :value="s.id"
                            v-for="(s, i) in states"
                            :key="i"
                          >
                            {{ s.stname }}
                          </option>
                        </select>
                        <span
                          class="text-danger float-left"
                          v-if="errors.state"
                          >{{ errors.state[0] }}</span
                        >
                      </div>
                      <div class="col-md-6">
                        <input
                          type="text"
                          class="form-control spec-form2"
                          name=""
                          id=""
                          placeholder="Administrator Last Name"
                          v-model="form.admin_lname"
                        />
                        <span
                          class="text-danger float-left"
                          v-if="errors.admin_lname"
                          >{{ errors.admin_lname[0] }}</span
                        >
                        <input
                          type="email"
                          class="form-control spec-form2 mt-3"
                          name=""
                          id=""
                          placeholder="Administrator Email"
                          v-model="form.admin_email"
                        />
                        <span
                          class="text-danger float-left "
                          v-if="errors.admin_email"
                          >{{ errors.admin_email[0] }}</span
                        >
                        <select
                          name=""
                          id=""
                          class="form-control spec-form4 mt-3"
                          v-model="form.lga_id"
                        >
                          <option value="">--Select LGA--</option>
                          <option :value="l.id" v-for="(l, i) in lgas" :key="i">
                            {{ l.lganame }}
                          </option>
                        </select>
                        <span
                          class="text-danger float-left"
                          v-if="errors.lga_id"
                          >{{ errors.lga_id[0] }}</span
                        >
                      </div>
                      <!-- <div class="col-md-12 check mt-3">
                        <input type="checkbox" name="" id="check" />
                        <label for="check">
                          I accept to the terms and conditions
                        </label>
                      </div> -->
                      <div class="col-md-12 mt-4">
                        <button class="register-btn" 
                          :disabled="form.wemaAccount == 'yes' && !verifiedAccount">
                          Register School
                        </button>
                      </div>
                    </div>

                    <div class="alert alert-info" v-show="form.wemaAccount =='no'">
                      <p>
                        <b>You will need a wema account to proceed with your registration. </br> Kindly click on the button below to create a wema business
                        account.</b>
                      </p>

                      <div class="col-md-12 mt-4 text-center mb-3 " >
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
          <div class="footer">
            <h5>Powered by:</h5>
            <img
              class="tams-img"
              src="https://edutams.net/images/tams@2x.png"
              alt=""
            />
          </div>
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
    display:none !important;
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
            } else {
                swal({
                text: "No Record found",
                title: "Error",
                icon: "error",
                });
            }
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
      if(this.form.wema_account_number.length == 10)  {
        this.verifyLoading = true
        axios.post("/wema/verify_account", this.form)
              .then(res => {
                this.verifiedAccount = res.data.response
              })
              .finally(() => {this.verifyLoading = false})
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

a:hover{
  text-decoration: none;
}
</style>