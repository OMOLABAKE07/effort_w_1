<template>
  <div>
    <title>School Name</title>
    <transition name="fade" mode="out-in" appear>
      <div class="bg-light">
        <b-row class=" no-gutters">
          <!-- this is the log in page code below -->
          <b-col
            lg="12"
            md="12"
            sm="12"
            class=" d-flex bg-animation  justify-content-center align-items-center"
            :class="colorScheme.sidecolor"
          >
            <b-col
              :lg="'8'"
              md="12"
              sm="12"
              class="mx-auto app-login-box p-4"
              style="
                background-color: hsla(120, 2%, 1%, 0.2);
                border-radius: 4px;
                box-shadow: 0px 0px 20px white;
                width:83% !important;
              "
            >
              <b-row>
                <b-col :lg="'12'" md="12" sm="12">
                  
                  <div class="mx-auto p-3">
                      <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div
                        class="  "
                      >
                        <div class="modal-title text-center text-white">
                          <div class="mb-3 h4">
                            <h2 class="font-weight-bold"> EDUTAMS School Registration Form for NAPPS</h2>
                          </div>
                          <div class="mb-2">
                            <div class="alert alert-warning">
                                This registration form is for private schools in Ogun State to kick-start the onboarding of interested private schools on the EDUTAMS platform. It is a demonstration of the  partnership with the Ogun State Chapter of NAPPS to promote quality and functional education at highly subsidised and competitive rate.
                            </div>
                          </div>
                        </div>
                        <b-row>
                            <b-col :lg="'6'" md="6" sm="6" class="px-4">
                               <form @submit.prevent="registerSchool">
                                 <b-form-group
                                    id="exampleInputGroup1"
                                    label-for="school_name"
                                    class="mb-4"
                                    >
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            School Name
                                        </span>
                                        </div>
                                        <input
                                        id="school_name"
                                        style="padding: 1.4rem 0.99rem"
                                        type="text"
                                        required
                                        class="form-control"
                                        placeholder="Enter your school name"
                                        v-model="form.tenant_name"
                                        :class="{
                                            'is-invalid': form.errors.has('school_name'),
                                        }"
                                        name="email"
                                        />
                                        <has-error :form="form" field="school_name"></has-error>
                                    </div>
                                </b-form-group>
                                <!--  -->
                                 <b-form-group
                                    id="exampleInputGroup1"
                                    label-for="local_govt"
                                    class="mb-4"
                                    >
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            L.G.A
                                        </span>
                                        </div>
                                        <select name="" id="" 
                                          class="form-control"  
                                          v-model="form.lga_id"
                                          style="height: 40px" 
                                          required
                                          :class="{
                                            'is-invalid': form.errors.has('local_govt'),
                                            }"
                                          >
                                          <option value="">--Choose LGA--</option>
                                          <option :value="lga.id" v-for="(lga, index) in lgas" :key="index">{{ lga.lganame }}</option>
                                        </select>
                                        <!--  -->
                                        <has-error :form="form" field="local_govt"></has-error>
                                    </div>
                                </b-form-group>
                                 <div class="my-2">
                                    <fieldset>
                                        <legend class="text-dark">Portal Address:</legend>
                                        <p class="text-dark">
                                          Enter a unique shortname for your school. 
                                          It will be used to set account and web address 
                                          for your school on the EDUTAMS platform. 
                                          Please use single word or abbreviations with no space or special characters.
                                        </p>
                                        <b-form-group
                                            id="exampleInputGroup1"
                                            label-for="email"
                                            class="mb-4"
                                        >
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="">https://</i>
                                                </span>
                                                </div>
                                                <input
                                                id="email"
                                                style="padding: 1.4rem 0.99rem"
                                                type="text"
                                                required
                                                class="form-control"
                                                placeholder="School Shortname"
                                                v-model="form.tenant_short_name"
                                                :class="{
                                                    'is-invalid': form.errors.has('shortname'),
                                                }"
                                                name="shortname"
                                                />
                                                <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="">.edutams.net</i>
                                                </span>
                                                </div>
                                                <has-error :form="form" field="email"></has-error>
                                            </div>
                                        </b-form-group>
                                    </fieldset>
                                </div>

                                 <div class="my-2">
                                    <fieldset>
                                        <legend class="text-dark">Portal Admin Details:</legend>
                                        <p class="text-dark">Kindly provide the details of your technical staff or be willing to share these details with your technical staff. It will be used to login to the platform to complete the School Set-up process.</p>
                                        <b-row>
                                            <b-col :lg="'6'" md="6" sm="6">
                                                <b-form-group
                                                    id="exampleInputGroup1"
                                                    label-for="email"
                                                    class="mb-4"
                                                    >
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="">Surname</i>
                                                        </span>
                                                        </div>
                                                        <input
                                                        id="email"
                                                        style="padding: 1.4rem 0.99rem"
                                                        type="text"
                                                        required
                                                        class="form-control"
                                                        placeholder="Enter Surname"
                                                        v-model="form.admin_lname"
                                                        :class="{
                                                            'is-invalid': form.errors.has('lname'),
                                                        }"
                                                        name="lname"
                                                        />
                                                        
                                                        <has-error :form="form" field="lname"></has-error>
                                                    </div>
                                                </b-form-group>
                                                <b-form-group
                                                    id="exampleInputGroup1"
                                                    label-for="admin_email"
                                                    class="mb-4"
                                                    >
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="">Email</i>
                                                        </span>
                                                        </div>
                                                        <input
                                                        id="email"
                                                        style="padding: 1.4rem 0.99rem"
                                                        type="text"
                                                        required
                                                        class="form-control"
                                                        placeholder="Enter Email"
                                                        v-model="form.admin_email"
                                                        :class="{
                                                            'is-invalid': form.errors.has('admin_email'),
                                                        }"
                                                        name="email"
                                                        />
                                                        <has-error :form="form" field="email"></has-error>
                                                    </div>
                                                </b-form-group>
                                            </b-col>
                                            <b-col :lg="'6'" md="6" sm="6" >
                                                <b-form-group
                                                    id="exampleInputGroup1"
                                                    label-for="email"
                                                    class="mb-4"
                                                    >
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="">Othername</i>
                                                        </span>
                                                        </div>
                                                        <input
                                                        id="fname"
                                                        style="padding: 1.4rem 0.99rem"
                                                        type="text"
                                                        required
                                                        class="form-control"
                                                        placeholder="Enter Othernames"
                                                        v-model="form.admin_fname"
                                                        :class="{
                                                            'is-invalid': form.errors.has('fname'),
                                                        }"
                                                        name="lname"
                                                        />
                                                        
                                                        <has-error :form="form" field="fname"></has-error>
                                                    </div>
                                                </b-form-group>
                                                <b-form-group
                                                    id="exampleInputGroup1"
                                                    label-for="phone_number"
                                                    class="mb-4"
                                                    >
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="">Number</i>
                                                        </span>
                                                        </div>
                                                        <input
                                                        id="phone_number"
                                                        style="padding: 1.4rem 0.99rem"
                                                        type="text"
                                                        required
                                                        class="form-control"
                                                        placeholder="Mobile Number"
                                                        v-model="form.admin_phone"
                                                        :class="{
                                                            'is-invalid': form.errors.has('phone_number'),
                                                        }"
                                                        name="phone_number"
                                                        />
                                                        <has-error :form="form" field="phone_number"></has-error>
                                                    </div>
                                                </b-form-group>

                                                <div class="text-right">
                                                    <div class="form-group">
                                                        <b-button
                                                            type="submit"
                                                            class=" w-100"
                                                            variant="primary"
                                                            size="lg"
                                                        >
                                                            <i class="fa fa-sign-in mr-2"></i>
                                                            Register School
                                                        </b-button>
                                                        </div>
                                                </div>
                                            </b-col>
                                        </b-row>
                                      
                                    </fieldset>
                                </div>
                               </form>
                               
                            </b-col>
                            <b-col :lg="'6'" md="6" sm="6" class="border-left px-4">
                              <h3 class="font-weight bold text-center text-white">Check if you have registered before!</h3>
                                <b-form-group
                                    id="exampleInputGroup2"
                                    label-for="password"
                                    class="mb-4"
                                    >
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class=""> Search School</i>
                                        </span>
                                        </div>
                                        <input
                                        id="password"
                                        style="padding: 1.4rem 0.99rem"
                                        type="text"
                                        required
                                        class="form-control"
                                        placeholder="Search your school fullname"
                                        v-model="form.search"
                                        :class="{
                                            'is-invalid': form.errors.has('password'),
                                        }"
                                        name="school_name"
                                        />
                                         <div class="input-group-append">
                                           <VueElementLoading
                                              :active="searchloading"
                                              spinner="line-scale"
                                              color="var(--primary)"
                                            />
                                              <b-button
                                                    type="button"
                                                    class=""
                                                    variant="primary"
                                                    size="sm"
                                                    @click="searchSchool"
                                                >
                                                    Search
                                                </b-button>
                                            
                                        </div>
                                        <has-error
                                        :form="form"
                                        field="school_name"
                                        ></has-error>
                                    </div>
                                </b-form-group>
                                 <div class="my-2" v-if="search_school.length">
                                     <div class="card">
                                         <div class="card-body">
                                              <table class="table table-borderless table-striped table-hover bg-white">
                                                    <thead class="thead-dark">
                                                        <th>School Name</th>
                                                        <th>School Url</th>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(sch, index) in search_school" :key="index">
                                                            <td>{{sch.tenant_name}}</td>
                                                            <td>
                                                              <i class="text-info">
                                                              <inertia-link :href="'/napps_create_success/'+sch.id">
                                                                 https://{{ sch.id }}.edutams.net
                                                              </inertia-link>
                                                              </i>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                         </div>
                                     </div>
                                    
                                 </div>
                                 

                            </b-col>
                        </b-row>
                       
                        

                        <!-- <div class="divider mb-4" /> -->
                       
                      </div>
                   
            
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
  props:{
    agent:{},
  },
  data() {
    return {
      loading: false,
      searchloading: false,
      tenant: {},
      
      colorScheme: JSON.parse(this.agent.color),
      admission: "",
      adm_batch: "",
      admid: "",
      admissionBatchDetails: {},
      parent: {},
      search_school: [],
      lgas: {},
      form: new Form({
        email: null,
        password: null,
        remember: null, 
        address: "Ogun state", 
        state: 27, 
        remember: null, 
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
  metaInfo() {
    return {
      title: "EDUTAMS School Registration",
    };
  },
  layout: (h, page) => h(Layout, [page]),
  methods: {
    registerSchool() {
    
      this.$cookies.remove("current_sub_school");
      this.loading = true;
      this.$inertia.post("/napps_schools_registration", this.form).finally(() => {
         toastr["success"]("School Created Successfully", "success"); 
        this.loading = false;
      });

      // this.form
      //   .post("/napps_schools_registration")
      //   .then(({ data }) => {
      //     this.loading = false;

      //     toastr["success"]("School Created Successfully", "success"); 
      //     this.$inertia.visit("/napps_schools_registration", {
      //       replace: false,
      //       preserveState: false,
      //       preserveScroll: false,
      //       only: [],
      //     });
      //   })
      //   .catch(() => {
      //     this.loading = false;
      //   });
    },
    getOgunLga(){
      axios.get('/lgas/state/27')
      .then(res=>{
        this.lgas = res.data;
      }).catch(err=>{

      })
    },
    searchSchool(){
      this.searchloading = true;
      axios.post('napps/search', this.form)
      .then(res=>{
        this.search_school = res.data;
         this.searchloading = false;
      }).catch(err=>{})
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
    
    this.getOgunLga();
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
@media (min-width: 992px){
    .col-lg-8 {
        flex: 0 0 66.66667%;
        max-width: 75.66667%;
    }
}


.text-lighter .text-admission {
  color: #fff;
}

.text-darker .text-admission {
  color: #000;
}
</style>
