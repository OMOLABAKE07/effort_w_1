<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createAdmissionLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
      <div class="card-body">
        <div class="row">
                <div class="col-sm-12">
                    <div class="text-info mb-2">
                        Kindly enter the applicant's form number in the input field below to check admission status.
                    </div>
                    <form @submit.prevent="CheckAdmissionStatus">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Form Number</span>
                            </div>
                            <input type="text"  v-model="form.formno" required  class="form-control" placeholder="Enter Form Number...">
                        </div>
                        <div class="col-12 text-right mt-4 mb-4">
                            <button type="submit" class="btn btn-primary btn-sm">Check Admission Status</button>
                        </div>
                    </form>
                </div>
            <div class="col-12" v-if="prospective == null" >
                <div class="alert alert-danger text-center">
                    <h4>Applicant does not exist on our record.</h4>
                </div>
            </div>
            <div v-if="prospective" class="col-12">
                <table class="table table-sm table-border table-stripe">
                    <th>#</th>
                    <th>Fullname</th>
                    <th>Session</th>
                    <th>Programme</th>
                    <th>Status</th>
                    <tr>
                        <td>1</td>
                        <td>{{prospective.lname}} {{prospective.fname}} {{prospective.mname}}</td>
                        <td>{{prospective.sesname}}</td>
                        <td>{{prospective.batchname}}</td>
                        <td>
                         
                            <div class="badge badge-pill badge-danger" v-if="prospective.admission_status=='declined'">{{prospective.admission_status}}</div>
                            <div class="badge badge-pill badge-success" v-if="prospective.admission_status=='admitted'">{{prospective.admission_status}}</div>
                            <div class="badge badge-pill badge-info" v-if="prospective.admission_status=='pending'">{{prospective.admission_status}}</div>
                        </td>
                    </tr>
                </table>
                <div class="row ">
                  <div class="col-12 text-center">
                    <button class="btn btn-primary" @click="showLogin()">
                      Login to Continue
                    </button>
                  </div>
                  <div class="col-12" v-if="loginFormStatus">
                    <div class=" mx-auto p-4" >
                    <form @submit.prevent="doLogin">
                      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div class="p-4 border">
                          <div class="h3 modal-title text-center">
                            <h4 class="">
                              <div>Account Login</div>
                            </h4>
                          </div>
                          <b-form-group id="exampleInputGroup1" label-for="email" class="mb-4 ">
                            <div class="mb-2">
                                Single Login Interface for (Parent, Staff and Student)
                            </div>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                      <i class="fa fa-user"></i>
                                    </span>
                                </div>
                                <input
                                  id="email"
                                  style="padding:1.4rem .99rem;"
                                  type="text"
                                  required
                                  class="form-control"
                                  placeholder="Enter email, Userid or Phone Number"
                                  v-model="form.email"
                                  :class="{ 'is-invalid': form.errors.has('email') }"
                                  name="email"
                                >
                            <has-error :form="form" field="email"></has-error>
                            </div>
                          </b-form-group>
                          <b-form-group id="exampleInputGroup2" label-for="password" class="mb-4">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                      <i class="fa fa-lock"></i>
                                    </span>
                                </div>
                                <input
                                  id="password"
                                  style="padding:1.4rem .99rem;"
                                  type="password"
                                  required
                                  class="form-control"
                                  placeholder="Enter Password..."
                                  v-model="form.password"
                                  :class="{ 'is-invalid': form.errors.has('password') }"
                                  name="email"
                                >
                            <has-error :form="form" field="password"></has-error>
                            </div>
                            
                          </b-form-group>
                         
                          <div class="divider " />
                          <div class="row">
                            <div class="col-md-7">
                              <div class="form-group text-dark" style="font-size:18px;">
                                Forgot Password?
                                <inertia-link
                                  class=" "
                                  href="password/reset"
                                  
                                >
                                <!-- <i class="fa fa-fw fa-exclamation-triangle mr-2"></i> -->
                                Reset
                                </inertia-link>
                              </div>
                            </div>
                            <div class="col-md-5">
                              <div class="form-group">
                                <b-button type="submit" class=" w-100" variant="primary" size="lg">
                                  <i class="fa fa-sign-in mr-2"></i>
                                  Login 
                                </b-button>
                              </div>
                            </div>
                          </div>                          

                        </div>
                    </form>
                  </div>
                  </div>
                </div>
            </div>
            
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
      </div>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props: {
    my_modal: Object,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Add Session/Term",
    };
  },
  data() {
    return {
      createAdmissionLoading: false,
      prospective : false,
      loginFormStatus : false,
      loading : false,
      form: new Form({
        formno:''
      }),
    };
  },
  methods: {
    // function to create new admission
    CheckAdmissionStatus(){
      this.createAdmissionLoading = true;
      this.form
        .post("/admission/setup/student-info")
        .then(({ data }) => {
          this.prospective = data.prospective;
            this.createAdmissionLoading = false;
            if(this.prospective == null){
              toastr["error"](
                "No Record Found",
                "Error"
              );
              
            }else{
              toastr["success"](
                "Operation Successful!!!",
                "success"
              );

            }
            
          
        })
        .catch((err) => {
          this.createAdmissionLoading = false;
          toastr["error"](
                "Record Not Found",
                "Error"
              );
        });
    },
    showLogin(){
      this.loginFormStatus = !this.loginFormStatus
    },
    doLogin() {
      this.$cookies.remove("current_sub_school"); 
      this.loading = true;
      this.form
        .post("/login")
        .then(({ data }) => {
          this.loading = false;
          this.$inertia.visit('/', {
              replace: false,
              preserveState: false,
              preserveScroll: false,
              only: [],
            })
        })
        .catch((error) => {
          this.loading = false;
          toastr["error"](
                error.response.data.message,
                "Error"
              );
        })
    },
    closeMe() {
      this.my_modal.hide("admission_status");
    },
  },
  mounted: function () {
    
  },
};
</script>
<style scoped>
</style>