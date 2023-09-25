<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="row">
        <div class="col-sm-4">
              <center>
                  <img :src="user.image" alt="Avatar 5" style="width:300px; height:300px; border: 4px solid #eee; border-radius: 15px;"/>
              </center>
        </div>
        <div class="col-sm-8">
          <div class="row">
            <div class="col-sm-12">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                  <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    Basic Information
                  </div>

                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-profile')"
                          v-if="$page.auth.user.staff || $page.auth.user.is_admin" 
                        >
                          <span>Edit Profile Details</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-image')"
                        >
                          <span>Change Profile Picture</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-password')"

                        >
                          <span>Change Password</span>
                        </button>

                        <button type="button" tabindex="0" class="dropdown-item" >
                          <inertia-link style="width: 100% !important" :href="('/activitylog/singleuser/'+ user.id)" 
                            class="profile"><span>View Activity Log</span>
                          </inertia-link>
                        </button>

                        <button type="button" tabindex="0" class="dropdown-item"
                        >
                          <span>Print Profile</span>
                        </button>
                        <button type="button" tabindex="0" class="dropdown-item" v-if="$page.auth.user.staff || $page.auth.user.is_admin">
                          <inertia-link style="width: 100% !important" :href="('/2fa/settings/'+ user.id)" 
                            class="profile"><span>2FA Settings2FA Settings</span>
                          </inertia-link>
                        </button>

                      </div>
                    </b-dropdown>
                  </div>
                </div>
                <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">First Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.fname"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Last Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.lname"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Other Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.mname"

                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Email</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.email"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">DOB</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.dob"

                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Sex</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.sex"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>

                        <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Phone</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.phone"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"> Address</span>
                            </div>
                            <textarea
                              name
                              id
                              class="form-control"
                              v-model="user.address"
                              disabled
                            ></textarea>
                          </div>
                        </div>
                      </div>
                </div>
                <div class="d-block text-right card-footer"></div>
              </div>
            </div>

          </div>
        </div>
        <div class="col-sm-12" v-if="user.staff">
          <div class="row">
            <div class="col-sm-12">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                  <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    Other Information
                  </div>
                </div>
                <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Employment Date</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.emp_date"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Confirmation Date</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.confirm_date"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Guarantor Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.guarantor_name"

                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Guarantor Phone</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.guarantor_phone"
                              disabled
                              required
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Guarantor Address</span>
                            </div>
                            <textarea
                              name
                              id
                              class="form-control"
                              v-model="user.staff.guarantor_address"
                              disabled
                            ></textarea>
                          </div>
                        </div>
                      <!-- </div>

                      <div class="row"> -->
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Next of Kin's Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.nxt_kin_name"

                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Next of kin's relationship</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.nxt_kin_relationship"
                              disabled
                              required
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Next of kin's Phone</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.staff.nxt_kin_phone"
                              disabled
                              required
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Next of kin's Address</span>
                            </div>
                            <textarea
                              name
                              id
                              class="form-control"
                              v-model="user.staff.nxt_kin_address"
                              disabled
                            ></textarea>
                          </div>
                        </div>
                      </div>
                </div>
                <div class="d-block text-right card-footer"></div>
              </div>
            </div>

          </div>
        </div>
        <div class="col-sm-12" v-if="user.guardian">
          <div class="row">
            <div class="col-sm-12">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                  <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    Other Information
                  </div>
                </div>
                <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Marital Status</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.guardian.marital_status"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Occupation</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.guardian.occupation"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>
                </div>
                <div class="d-block text-right card-footer"></div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
     <!-- Edit Profile modal  -->
    <b-modal id="edit-profile" size="lg" hide-footer title="Edit Profile">
      <EditProfile :my_modal="this.$bvModal" :user="user" @update-user="getUser" />
    </b-modal>
    <!-- End Profile modal -->

    <!-- Change Password modal  -->
    <b-modal id="change-password" hide-footer title="Change Password">
      <ChangePassword :my_modal="this.$bvModal" :user="user" @password-changed="getUser" />
    </b-modal>
    <!-- End Change Password modal -->

    <!-- Change Display image modal  -->
    <b-modal id="change-image" hide-footer title="Change Display Image">
      <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />

      <ImageUpload
        :formTitle="formTitle"
        :imgType="imgType"
        v-on:imgData="getImgData($event)"        
      ></ImageUpload>
      <div class="d-block text-right card-footer">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe('change-image')"
        >Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
      </div>
    </b-modal>
  </div>
</template>




<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import chart1 from "@/components/Agent/Dashboards/Analytics/chart1";
import chart2 from "@/components/Agent/Dashboards/Analytics/chart2";
import chart3 from "@/components/Agent/Dashboards/Analytics/chart3";
import Tabs from "vue-tabs-with-active-line";
import ChangePassword from "@/components/App/Profile/ChangePassword.vue";
import EditProfile from "@/components/App/Profile/EditProfile.vue";
import ImageUpload from "@/components/App/Setup/InstitutionSetup/ImageUpload.vue";
import VueCircle from "vue2-circle-progress";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
props:{
  id:{},
},
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    chart1,
    chart2,
    chart3,
    Tabs,
    VueCircle,
    EditProfile,
    ChangePassword,
    ImageUpload,

  },
  layout: (h, page) => h(Main, [page]),
  data: function () {
    return {
    heading: "Profile ",
    subheading:
      "Manage Profile Information",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    fileName: 'Select an image...',
    filetype:'',
    formTitle: "Upload Image ",
    imgType: "image/x-png,image/gif,image/jpeg",
    img: "",
    my_modal: Object,
    user:{},
    picLoading:false,
    form: new Form({
        img: "",
        id: "",
        // title: "",
      }),


  }},

  methods: {
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.id;
    },

    changeImage() {
      this.picLoading = true;
      this.form
        .post("/user/changeimage")
        .then(({ data }) => {
          this.user = data;
          this.$page.auth.user.image = data.image;
          this.picLoading = false;
          this.closeMe();
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.picLoading = false;
          swal("Error", "Error", "error");
        });
    },

      closeMe() {
      this.$bvModal.hide('change-image');
    },
    getUser() {
        this.loading = true;
      axios
        .get(this.$route("app.getUser", this.id))
        .then((res) => {
          this.user = res.data;
          this.loading = false;
          // console.log(this.user);

        })
        .catch((err) => {
          //   swal("Error", "unable to get data", "error");
          // console.log("error");
        });
    },
  },
  mounted : function(){
    this.getUser();
  }
};
</script>
<style scoped>
  .profile{
      color: #16181b !important;
    }
    .profile:hover{
      text-decoration: none !important;
    }
    .img{
      width: 40px;
      height: 40px;
    }
</style>
