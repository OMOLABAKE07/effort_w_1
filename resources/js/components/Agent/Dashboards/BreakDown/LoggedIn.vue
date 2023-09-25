<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="row">
        <div class="col-md-3">
          <div class="card mb-3 widget-content">
              <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                  <div class="widget-heading">Today</div>
                  <div class="widget-subheading">Logged in User</div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers text-success">
                        <span>{{loggedInUserBasedOnDate.today}}</span>
                    </div>
                  </div>
              </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card mb-3 widget-content">
              <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                  <div class="widget-heading">This Week</div>
                  <div class="widget-subheading">Logged in User</div>
                  </div>
                  <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                      <span>{{loggedInUserBasedOnDate.this_week}}</span>
                  </div>
                  </div>
              </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card mb-3 widget-content">
              <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                  <div class="widget-heading">This Month</div>
                  <div class="widget-subheading">Logged in User</div>
                  </div>
                  <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                      <span>{{loggedInUserBasedOnDate.this_month}}</span>
                  </div>
                  </div>
              </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card mb-3 widget-content">
              <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                  <div class="widget-heading">This Year</div>
                  <div class="widget-subheading">Logged in User</div>
                  </div>
                  <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                     <span>{{loggedInUserBasedOnDate.this_year}}</span>
                  </div>
                  </div>
              </div>
          </div>
        </div>

        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Logged In Users Today
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">User Type</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.userType" @change="requery()">
                                <option value="">-- Select User Type -- </option>
                                <option value="teacher">Teacher</option>
                                <option value="admin">Admin</option>
                                <option value="parent">Parents</option>
                                <option value="student">Students</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8">
                      <form action="" method="post" @submit.prevent="requery()">
                        <div class="row">
                            <div class="col-md-5 mb-3">
                              <div class="input-group">
                                  <div class="input-group-prepend">
                                      <span class="input-group-text">From</span>
                                  </div>
                                  <input type="date" required class="form-control" v-model="filter.from" name="" id="">
                              </div>
                            </div>
                            <div class="col-md-7 mb-3">
                              <div class="input-group">
                                  <div class="input-group-prepend">
                                      <span class="input-group-text">To</span>
                                  </div>
                                  <input type="date" required class="form-control" v-model="filter.to" name="" id="">
                                  <div class="input-group-append">
                                      <button type="submit" class="btn btn-primary">search</button>
                                  </div>
                              </div>
                            </div>
                        </div>
                      </form>
                    </div>
                    
              </div>
              <div class="scroll-area-lg">
                <div class="table-responsive-sm" v-if="loggedIn.length != 0">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-sm table-bordered table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th>School</th>
                        <th>URL</th>
                        <th>Number</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      {{lg}}
                      <tr v-for="(lg,index) in loggedIn" :key="index">
                        <th scope="row">{{index+1}}</th>
                        <td>{{lg[0]}}</td>
                        <td><a target="_blank" :href="lg[1][2]">{{lg[1][2]}}</a></td>
                        <td>{{lg[1][0]}}</td>
                        <td>
                          <div
                            class="btn-actions-pane-right text-capitalize actions-icon-btn"
                          >
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="setCurrent(lg,lg[1][1]); $bvModal.show('users-list');"
                                >
                                 View Users List
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info" v-else>
                  <h5>No record found</h5>
                </div>
              </div>
            </div>
            <!-- <div class="d-block text-right card-footer">
              <pagination
                :links="transactions.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div> -->
          </div>
        </div>
      </div>
    </div>

    <!-- View users list modal  -->
    <b-modal id="users-list" size="md" hide-footer :title="'Logged in users today for '+sch_name">
      <user-breakdown :my_modal="this.$bvModal" :tenantId="tenantId" :userType="filter.userType" :from="filter.from" :to="filter.to" />
    </b-modal> 

  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import UserBreakdown from "./login-users-breakdown.vue";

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
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "user-breakdown": UserBreakdown
  },
  metaInfo() {
    return {
      title: "EDUTAMS -Subscription Transaction Details",
    };
  },
  layout: (h, page) => h(Main, [page]),
  props: {},
  data: function () {
    return {
      loading: false,
      heading: "Agents - Logged In Users ",
      subheading: "View detailed breakdown of users that logged in today per school",
      icon: "pe-7s-users icon-gradient bg-tempting-azure",
      current_school: [],
      sch_name:"",
      tenantId:"",
      loggedIn: { data: [] },
      loggedInUserBasedOnDate : {},
      filter: {
        userType:''
      },
      filters: {
        name: { value: "", keys: [module.name] },
      },
    };
  },

  methods: {
    setCurrent(sch,t) {
      this.current_school = sch;
      this.sch_name = sch[0];
      this.tenantId = t;
    },
    closeMe() {
      this.my_modal.hide("users-list");
    },

    requery() {
      this.getData(this.filter);
    },

    getNextPage(k) {
      this.getData(this.filter, k);
    },

    getData(filters = null, url = false) {

      this.loading = true;
      let uri = url ? url : this.$route("agent.get-logged-in-users-by-school");

      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loggedIn = Object.entries(res.data);
        })
        .catch((err) => {
          swal("Error", "Unable to fetch record");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getDataDays(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : "/agent/get_logged_in_users_by_days";

      axios
        .post(uri, { filters: filters })
        .then((res) => {
          
          this.loggedInUserBasedOnDate = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch record");
        })
        .finally(() => {
          this.loading = false;
        });
    },

  },
  filters: {
    toNumber(value) {
      return Number(value).toLocaleString();
    },
  },
  mounted: function () {
     this.getData(this.filter)
     this.getDataDays(this.filter);

  },
  created() {
    const urlParams = new URLSearchParams(window.location.search);
    const userType = urlParams.get("user_type");

    if (userType != null) {
      this.filter.userType = userType;
      this.requery();
    } else {
      this.getData(this.filter);
      
    }
  }
  
};
</script>

<style scoped>
</style>
