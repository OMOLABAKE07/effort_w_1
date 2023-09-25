<template>
  <div>   
    <div class="content">
      <div class="row"></div>
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                <span
                  >All Schools in
                  <b>{{ agent.org_name }}</b></span
                >
              </div>
            </div>

            <div class="card-body">
              <VueElementLoading
                :active="SSLoading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <table
                class="table table-sm table-striped table-bordered table-hover"
                v-if="filteredSchools.length > 0"
              >
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">School Name</th>
                    <th scope="col">Email</th>
                    <!-- <th scope="col">Status</th> -->
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(ss, index) in filteredSchools" :key="ss.id">
                    <th scope="row">{{ index + 1 }}</th>
                    <td>{{ ss.tenant_name }}</td>
                    <td>{{ ss.admin_email }}</td>
                    <!-- <td>
                      <div
                        class="mb-2 mr-2 badge badge-pill badge-success"
                        v-bind:class="{
                          'badge-success': ss.stage.status == 'live',
                          'badge-dark': ss.stage.status == 'preview',
                          'badge-info': ss.stage.status == 'pending',
                          'badge-danger': ss.stage.status == 'inactive',
                        }"
                      >
                        {{ ss.stage.status }}
                      </div>
                    </td> -->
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
                          <ul class="nav flex-column">       
                            <!-- <li
                              class="nav-item"
                              v-if="agentHasPermission('add_tenant')"
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSubschool(ss);

                                  $bvModal.show('manage-subscription');
                                "
                              >
                                Manage Subscription
                              </button>
                            </li> -->
                          </ul>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
              <div class="alert alert-info" v-else>
                <h3><b>No school registered yet</b></h3>
              </div>
            </div>
            <div class="d-block text-right card-footer">
              <pagination
                :links="schools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
   
  </div>
</template>

<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import previewSetup from "@/components/App/Setup/previewSetup.vue";
import manageSubscription from "@/components/Agent/Subscription/ManageSubscription/manage-subscription.vue";
import VueElementLoading from "vue-element-loading";
import PageTitle from "@/AppLayouts/Components/PageTitle";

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
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    previewSetup,
    manageSubscription,
    Pagination,
    VueElementLoading,
    PageTitle,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Sub-Schools",
    };
  },
  layout: (h, page) => h(Main, [page]),

  props: {
    agent: "",
  },

  data: function () {
    return {
      schools: { data: [] },
      search: "",
      current_ss: "",
      SSLoading: false,
    };
  },
  methods: {
    getNextPage(k) {
      this.getSchools(this.agent.id, k);
    },
    getSchools(id, url = false) {
      this.SSLoading = true;
      let uri = url ? url : "/agent/agent/all/schools/" + id;
      axios
        .get(uri)
        .then((res) => {
          this.schools = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.SSLoading = false;
        });
    },
  },
  mounted: function () {
    this.getSchools(this.agent.id);
  },
  //function to filter the schools by name
  computed: {
    filteredSchools: function () {
      return this.schools.data.filter((ss) => {
        return ss.tenant_name.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped>
</style>
