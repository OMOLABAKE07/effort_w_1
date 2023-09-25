<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="row">
        <div class="col-sm-4">
          <div class="card-shadow-primary profile-responsive card-border mb-3 card">
            <div class="dropdown-menu-header">
              <div class="dropdown-menu-header-inner bg-success">
                <div class="menu-header-image opacity-3"></div>
                <div class="menu-header-content btn-pane-right">
                  <div class="avatar-icon-wrapper mr-3 avatar-icon-xl">
                    <div class="avatar-icon rounded">
                      <img :src="agent_data.image" alt="Avatar 5" />
                    </div>
                  </div>
                  <div>
                    <h5 class="menu-header-title">{{agent_data.name}}</h5>
                  </div>
                  <div class="menu-header-btn-pane">
                    <button class="btn btn-pill btn-info">Agent Level {{agent_data.access_level}}</button>
                  </div>
                </div>
              </div>
            </div>
            <ul class="list-group list-group-flush">
              <li class="list-group-item" style="background:black;">
                <div class="widget-content p-0" v-if="agent_data.access_level > 1">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-subheading opacity-10">
                        <span class="pr-2 text-white">Referred By:</span>
                      </div>
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-subheading opacity-10">
                        <span class="pr-2 text-white">
                          <b>
                            <inertia-link
                              :href="$route('agent.agent.profile',{id:agent_data.super_agent.id})"
                              method="get"
                            >{{agent_data.super_agent.org_name}}</inertia-link>
                          </b>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </li>
              <li class="p-0 list-group-item">
                <div class="grid-menu grid-menu-2col overflow-hidden">
                  <div class="no-gutters row">
                    <div class="col-sm-6">
                       <inertia-link :href="$route('agent.tenant')" method="get" :data="{ ex_filt_agent_id: agent_data.id }" class="nav-link">
                            <button class="btn-icon-vertical btn-square btn-transition btn btn-outline-link">
                                <h4 class="btn-icon-wrapper btn-icon-lg mb-3">{{agent_data.tenants.length}}</h4> <small class="text-sm">Total Schools</small>
                            </button>
                       </inertia-link>
                    </div>
                    <div class="col-sm-6">
                      <inertia-link :href="$route('agent.agent')" class="nav-link">
                            <button class="btn-icon-vertical btn-square btn-transition btn btn-outline-link">
                                <h4 class="btn-icon-wrapper btn-icon-lg mb-3">{{ agent_data.sub_agents.length }}</h4> <small class="text-sm">Total Sub-Agents</small>
                            </button>
                       </inertia-link>
                    </div>
                    <div class="col-sm-6" v-if="agent_data.access_level > 1">
                      <button
                        class="btn-icon-vertical btn-square btn-transition btn btn-outline-link"
                      >
                        <h4 class="btn-icon-wrapper btn-icon-lg mb-3" v-if="agent_data.commission != null">{{agent_data.commission}}% <small style="font-size:14px;">Commission</small></h4>
                         <p  class="text-warning" v-if="agent_data.commission == null">Commission not set yet</p>
                      </button>
                    </div>
                   <div class="col-sm-6" v-if="agent_data.access_level > 1">
                      <button
                        class="btn-icon-vertical btn-square btn-transition btn btn-outline-link"
                      >
                        <!-- <i class="lnr-heart btn-icon-wrapper btn-icon-lg mb-3"></i>Successful Tasks -->
                      </button>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-sm-8">
          <div class="row">
            <div class="col-sm-12">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                  <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    Other Information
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
                          v-if="agent_data.id == $page.auth.user.id"
                          @click="$bvModal.show('edit-profile')"
                        >
                          <span>Edit Profile Details</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          v-if="agent_data.id == $page.auth.user.id"
                          @click="$bvModal.show('change-image')"
                        >
                          <span>Change Profile Picture</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          v-if="agent_data.id == $page.auth.user.id"
                          @click="$bvModal.show('change-password')"
                        >
                          <span>Change Password</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          v-if="agent_data.id == $page.auth.user.id"
                          @click="$bvModal.show('account-details')"
                        >
                          <span>Edit Bank Account Details</span>
                        </button>
                        <button type="button" tabindex="0" class="dropdown-item">
                          <span>Print Profile</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          v-if="agent_data.id == $page.auth.user.id"
                          @click="$bvModal.show('change-color')"
                        >
                          <span>Change Colour Scheme</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </div>
                <div class="card-body">
                  <b-tabs pills card>
                    <b-tab title="Contact Details" active>
                      <div class="row">
                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Organization Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.org_name"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Organization Email</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.email"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Organization Phone</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.phone"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Organization Address</span>
                            </div>
                            <textarea
                              name
                              id
                              class="form-control"
                              v-model="agent_data.address"
                              disabled
                            >Address here</textarea>
                          </div>
                        </div>
                      </div>
                    </b-tab>

                    <b-tab title="Bank Account Details">
                      <div role="alert" class="mbg-3 alert alert-danger fade show" v-if="agent_data.bank_name == null && agent_data.access_level > 1">
                        <span class="pr-2 text-center">Please <a href="javascrip:void(0)" v-if="agent_data.id == $page.auth.user.id"   @click="$bvModal.show('account-details')" style="color:#71132a; font-weight:bold;">Click here</a> to update your bank account details as it is required to settle your commission. </span>
                      </div>
                      <div class="row" v-if="agent_data.bank_name != null">
                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Bank Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.bank_name"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Bank Code</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.bank_code"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Account Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.account_name"
                              disabled
                              required
                            />
                          </div>
                        </div>

                        <div class="col-md-6 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Account Number</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              value
                              v-model="agent_data.account_number"
                              disabled
                              required
                            />
                          </div>
                        </div>
                      </div>
                    </b-tab>
                  </b-tabs>
                </div>
                <div class="d-block text-right card-footer"></div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="widget-chart widget-chart2 text-left p-0">
                  <div class="widget-chat-wrapper-outer">
                    <div class="widget-chart-content widget-chart-content-lg pb-0">
                      <div class="widget-chart-flex">
                        <div class="widget-title opacity-5 text-muted text-uppercase">Sales</div>
                      </div>
                      <div class="widget-numbers">
                        <div class="widget-chart-flex">
                          <div>
                            <span class="text-warning">34</span>
                          </div>
                          <div class="widget-title ml-2 font-size-lg font-weight-normal text-dark"></div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-chart-wrapper he-auto opacity-10 m-0">
                      <chart1 :height="145" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="widget-chart widget-chart2 text-left p-0">
                  <div class="widget-chat-wrapper-outer">
                    <div class="widget-chart-content widget-chart-content-lg pb-0">
                      <div class="widget-chart-flex">
                        <div
                          class="widget-title opacity-5 text-muted text-uppercase"
                        >Commission Analysis</div>
                      </div>
                      <div class="widget-numbers">
                        <div class="widget-chart-flex">
                          <div>
                            <span class="opacity-10 text-success pr-2">
                              <font-awesome-icon icon="angle-up" />
                            </span>
                            <span>78</span>
                            <small class="opacity-5 pl-1">%</small>
                          </div>
                          <div class="widget-title ml-2 font-size-lg font-weight-normal text-muted"></div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-chart-wrapper he-auto opacity-10 m-0">
                      <chart2 :height="145" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Edit Profile modal  -->
    <b-modal id="edit-profile" hide-footer title="Edit Profile">
      <edit :my_modal="this.$bvModal" :agent="agent_data" :states="this.states" />
    </b-modal>
    <!-- End Profile modal -->

    <!-- Change Password modal  -->
    <b-modal id="change-password" hide-footer title="Change Password">
      <cpassword :my_modal="this.$bvModal" :agent="agent_data" />
    </b-modal>
    <!-- End Change Password modal -->

    <!-- Change Display image modal  -->
    <b-modal id="change-image" hide-footer title="Change Display Image">
      <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
      <ImageUpload :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)" />
      <div class="d-blk text-right card-footer">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe('change-image')"
        >Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
      </div>
    </b-modal>
    <!-- End Change Display image modal -->

    <!-- Change Password modal  -->
    <b-modal id="account-details" hide-footer title="Edit Bank Account Details">
      <Account :my_modal="this.$bvModal" :agent="agent_data" />
    </b-modal>
    <!-- End Change Password modal -->

     <!-- Edit Agent colour scheme  -->
    <b-modal id="change-color" hide-footer size="lg" :title="'Change Colour Scheme'">
      <ChangeUserColor :my_modal="this.$bvModal" :user="agent_data" :type="'agent'" :userPage="'profile'" />
    </b-modal>
    <!-- End agent colour scheme -->
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import chart1 from "@/components/Agent/Dashboards/Analytics/chart1";
import chart2 from "@/components/Agent/Dashboards/Analytics/chart2";
import chart3 from "@/components/Agent/Dashboards/Analytics/chart3";
import Tabs from "vue-tabs-with-active-line";

import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import Edit from "@/components/Agent/Agent/edit";
import Cpassword from "./cpassword";
import Account from "./account";
import ImageUpload from "@/AgentLayouts/Components/ImageUpload.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import ChangeUserColor from "@/AgentLayouts/Components/ChangeUserColor.vue";

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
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
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    edit: Edit,
    cpassword: Cpassword,
    ImageUpload,
    Account,
    VueCircle,
    Spinner,
    chart1,
    chart2,
    chart3,
    VueElementLoading,
    Tabs,
    ChangeUserColor
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Agent Profile"
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function() {
    this.getAllState();
    this.getUserColor();
  },
  props: {

    agent_data: Object
  },
  data: function() {
    return {
      filters: {},
      loading: false,
      picLoading: false,
      heading: "Profile.",
      subheading: "Manage profile information",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_agent: null,
      filter: {},
      states: {},
      lgas: {},
      formTitle: "Upload Image",
      imgType: "image/x-png,image/gif,image/jpeg",
      img: "",
      userData: {}
    };
  },

  methods: {
    getUserColor(){
        var color = JSON.parse(this.agent_data.color)
        Object.assign(this.agent_data, {'headcolor': color.headcolor})
        Object.assign(this.agent_data, {'sidecolor': color.sidecolor})
        Object.assign(this.agent_data, {'bodycolor': color.bodycolor})
    },
    setCurrent(agent) {
      this.current_agent = agent;
    },

    getAllState() {
      this.loading = true;
      axios
        .get(this.$route("app.states"))
        .then(res => {
          this.states = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getLga() {
      this.loading = true;
      axios
        .get(this.$route("app.lgas", this.filter.state))
        .then(res => {
          this.lgas = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getImgData(data) {
      this.img = data;
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },

    changeImage() {
      let data = new FormData();
      data.append("image", this.img);
      data.append("id", this.$page.auth.user.id);
      this.picLoading = true;

      this.$inertia
        .visit(this.$route("agent.agent.change_image"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal(
              "Validation Error",
              "Check the image you are uploading",
              "error"
            );
            this.picLoading = false;
          } else {
            this.$swal(
              "Image Updated",
              "Display image updated successfully",
              "success"
            );
            this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });
          }
        });
    },
    getAllState() {
      this.loading = true;
      axios
        .get(this.$route("app.states"))
        .then(res => {
          this.states = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getUser(filters = null, url = false) {
      // var str = window.location.href.split('?');
      // str = (str[1])?str[1].split("=")[1]:null;
      // var filters = (filters)?filters:str;

      let uri = this.$route("agent.agent.getuser");

      axios
        .post(uri, { filters: filter })
        .then(res => {
          this.userData = res.data;
        })
        .catch(err => {
          swal("Error", "No agent record found ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    }
  }
};
</script>

<style scoped>
</style>
