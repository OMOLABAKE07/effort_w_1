<template>
  <div>
    <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
    <div class="content">
      <div class="row">
        <Stat v-for="(data, index) in data" :key="index" :data="data"></Stat>
      </div>
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Schools
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
                v-if="agentHasPermission('add_tenant')"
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
                      v-if="agentHasPermission('add_tenant')"
                      @click="$bvModal.show('create-tenant')"
                    >
                      <i class="dropdown-icon lnr-file-empty"></i>
                      <span>Register New School</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Agent</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="filters.agent_id"
                      @change="requery()"
                    >
                      <option value>-- Choose --</option>
                      <option
                        v-if="$page.auth.user.access_level == 1"
                        :value="$page.auth.user.id"
                      >
                        {{ $page.auth.user.org_name }}
                      </option>
                      <option
                        v-for="agent in agents"
                        :key="agent.id"
                        :value="agent.id"
                      >
                        {{ agent.org_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Country</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="filters.country"
                    >
                      <option value>-- Choose --</option>
                      <option value="1">Nigeria</option>
                      <option value="2">Others</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">State</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="filters.state_id"
                      @change="
                        requery();
                        getLga();
                      "
                    >
                      <option value>-- Choose --</option>
                      <option
                        v-for="state in this.states"
                        :key="state.id"
                        :value="state.id"
                      >
                        {{ state.stname }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Lga</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="filters.lga_id"
                      @change="requery()"
                    >
                      <option value>-- Choose --</option>
                      <option v-for="lga in lgas" :key="lga.id" :value="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>

                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name</span>
                    </div>
                    <input
                      type="text"
                      v-model="search"
                      v-on:keyup.enter="searchData"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">From</span>
                    </div>
                    <input
                      type="date"
                      v-model="filters.from"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">To</span>
                    </div>
                    <input
                      type="date"
                      v-model="filters.to"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-2">
                  <button class="btn btn-primary btn-sm mr-2" v-if="isFetchButtonVisible" @click="searchData">Fetch</button>
                  <button class="btn btn-danger btn-sm" v-if="isFetchButtonClear" @click="clearInputs(); searchData()" >Clear</button>

                </div>
              </div>
              <div class="scroll-area-lg">
                <div class="table-responsive-sm">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">School Name</th>
                        <th scope="col">School Url</th>
                        <th scope="col">Agent</th>
                        <th scope="col">Gateway</th>
                        <th scope="col">Date</th>
                        <th scope="col">Colour Scheme</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(tenant, index) in filteredSchools"
                        :key="tenant.id"
                      >
                        <th scope="row">{{ index + 1 }}</th>
                        <td>{{ tenant.tenant_name }}</td>
                        <td>
                          <ul>
                            <li
                              v-for="(domain, ind) in tenant.domains"
                              :key="ind"
                            >
                              <a
                                :href="'https://' + domain.domain"
                                target="_blank"
                                >https://{{ domain.domain }}
                                <i class="lnr-link"></i
                              ></a>
                            </li>
                          </ul>
                        </td>
                        <td>
                          <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                              <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                    <img
                                      width="40"
                                      class="rounded"
                                      :src="tenant.agent.image"
                                      alt
                                    />
                                  </div>
                                  <div class="widget-content-left">
                                    <inertia-link
                                      :href="
                                        $route('agent.agent.profile', {
                                          id: tenant.agent.id,
                                        })
                                      "
                                      method="get"
                                    >
                                      <div class="widget-heading">
                                        {{ tenant.agent.org_name }}
                                      </div>
                                      <div class="widget-heading">
                                        {{ tenant.agent.name }}
                                      </div>
                                    </inertia-link>
                                    <div class="widget-heading">
                                      <div class="widget-content-right">
                                        <div
                                          class="badge"
                                          v-bind:class="{
                                            'badge-success':
                                              tenant.agent.access_level == 1,
                                            'badge-warning':
                                              tenant.agent.access_level == 2,
                                            'badge-danger':
                                              tenant.agent.access_level == 3,
                                          }"
                                        >
                                          Level: {{ tenant.agent.access_level }}
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </li>
                          </ul>
                        </td>
                        <td>
                          {{
                            tenant.tenant_gateway
                              ? tenant.tenant_gateway.gateway.gateway_name
                              : "NO GATEWAY"
                          }}
                        </td>
                        <td>
                          {{ tenant.created_at | moment("DD-MM-YYYY") }}
                        </td>
                        <td>
                          <div
                            id="agentcolor"
                            :class="
                              tenant.bodycolor == 'null'
                                ? 'bg-heavy-rain'
                                : tenant.bodycolor
                            "
                          >
                            <div
                              id="sidecolor"
                              :class="
                                tenant.sidecolor == 'null'
                                  ? 'bg-heavy-rain'
                                  : tenant.sidecolor
                              "
                            ></div>
                            <div
                              id="headcolor"
                              :class="
                                tenant.headcolor == 'null'
                                  ? 'bg-heavy-rain'
                                  : tenant.headcolor
                              "
                            ></div>
                          </div>
                        </td>
                        <td>
                          <div
                            class="mb-2 mr-2 badge badge-pill badge-success"
                            v-bind:class="{
                              'badge-success': tenant.status == 'active',
                              'badge-dark': tenant.status == 'pending',
                              'badge-danger': tenant.status == 'inactive',
                            }"
                          >
                            {{ tenant.status }}
                          </div>
                        </td>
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
                                <li
                                  class="nav-item"
                                  v-if="agentHasPermission('edit_tenant')"
                                >
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('domain');
                                    "
                                    class="nav-link"
                                  >
                                    Manage School Domain
                                  </button>
                                </li>
                                <li class="nav-item">
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('gateway');
                                    "
                                    class="nav-link"
                                  >
                                    Manage Payment Gateway
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="agentHasPermission('add_tenant')"
                                >
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('change-agent');
                                    "
                                    class="nav-link"
                                  >
                                    Change Agent
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="
                                    tenant.status == 'pending' &&
                                    $page.auth.user.access_level == 1
                                  "
                                >
                                  <button
                                    @click="activateTenant(tenant)"
                                    class="nav-link"
                                  >
                                    Initialize School
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="
                                    tenant.status == 'active' &&
                                    $page.auth.user.access_level == 1
                                  "
                                >
                                  <inertia-link
                                    :href="
                                      '/agent/tenant/sub-schools/' + tenant.id
                                    "
                                    class="nav-link"
                                    style="color: #495057"
                                    >View Schools</inertia-link
                                  >
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="
                                    tenant.status == 'active' &&
                                    $page.auth.user.access_level == 1
                                  "
                                >
                                  <button
                                    @click="clear2faSetting(tenant)"
                                    class="nav-link"
                                  >
                                    Clear 2fa settings
                                  </button>
                                </li>
                                <!-- v-if="tenant.status == 'pending'" -->
                                <li class="nav-item">
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('edit-tenant');
                                    "
                                    class="nav-link"
                                  >
                                    Edit School Details
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="tenant.status == 'active'"
                                ></li>
                                <li
                                  class="nav-item"
                                  v-if="
                                    tenant.status == 'active' &&
                                    $page.auth.user.access_level == 1
                                  "
                                >
                                  <button
                                    @click="
                                      changeTenantStatus(tenant, 'inactive')
                                    "
                                    class="nav-link"
                                  >
                                    Deactivate School
                                  </button>
                                </li>

                                <li
                                  class="nav-item"
                                  v-if="
                                    tenant.status == 'inactive' &&
                                    $page.auth.user.access_level == 1
                                  "
                                >
                                  <button
                                    @click="
                                      changeTenantStatus(tenant, 'active')
                                    "
                                    class="nav-link"
                                  >
                                    Activate School
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="agentHasPermission('edit_tenant_plan')"
                                >
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('attach-plan');
                                    "
                                    class="nav-link"
                                  >
                                    Attach Plan
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="agentHasPermission('add_tenant')"
                                >
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('tenant-details');
                                    "
                                    class="nav-link"
                                  >
                                    Details
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="agentHasPermission('add_tenant')"
                                >
                                  <button
                                    @click="
                                      setCurrentTenant(tenant);
                                      $bvModal.show('change-color');
                                    "
                                    class="nav-link"
                                  >
                                    Change School Colour Scheme
                                  </button>
                                </li>
                                <li
                                  class="nav-item"
                                  v-if="$page.auth.user.access_level == 1"
                                >
                                  <button
                                    @click="deleteTenant(tenant)"
                                    class="nav-link"
                                  >
                                    Delete School
                                  </button>
                                </li>
                              </ul>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer">
              <pagination
                :links="tenants.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create Tenant modal  -->
    <b-modal id="create-tenant" size="lg" hide-footer title="Register School">
      <create :my_modal="this.$bvModal" :agent="current_tenant" />
    </b-modal>

    <!-- Manage tenat domain modla  -->
    <b-modal id="domain" hide-footer title="Manage Tenant Domain">
      <domain :tenant="current_tenant" />
    </b-modal>
    <!-- End Manage tenat domain modla -->

    <!-- Attach Plan to school Modal -->
    <b-modal id="attach-plan" hide-footer title="Select a Plan to attach">
      <school-plan
        :my_modal="this.$bvModal"
        :tenant="current_tenant"
        :plans="this.plans"
      />
    </b-modal>
    <!-- End of attach Plan to school Modal -->

    <!-- Details of tenant modal  -->
    <b-modal id="tenant-details" title="Tenant Details">
      <tenantdetails :tenant="current_tenant" />
    </b-modal>
    <!-- End Details of tenat modal -->

    <!-- Attach Plan to school Modal -->
    <b-modal id="change-agent" hide-footer title="Change School's Agent">
      <ChangeAgent
        :my_modal="this.$bvModal"
        :agents="tenant_agents"
        :tenant="current_tenant"
        @agentChanged="getAllTenant"
      />
    </b-modal>
    <!-- End of attach Plan to school Modal -->

    <!-- Edit Agent colour scheme  -->
    <b-modal
      id="change-color"
      hide-footer
      size="lg"
      :title="'Change Colour Scheme'"
    >
      <ChangeUserColor
        :my_modal="this.$bvModal"
        :user="current_tenant"
        :type="'tenant'"
      />
    </b-modal>
    <!-- End agent colour scheme -->

    <!-- Details of tenat modal  -->
    <b-modal id="edit-tenant" size="lg" hide-footer title="Edit School Details">
      <edit
        :my_modal="this.$bvModal"
        :tenant_details="current_tenant"
        :states="this.states"
      />
    </b-modal>
    <!-- End Details of tenat modal -->

    <!-- gateway modal  -->
    <b-modal id="gateway" size="md" hide-footer title="Manage School Gateway">
      <TenantGateway
        :my_modal="this.$bvModal"
        :tenant_details="current_tenant"
      />
    </b-modal>
    <!-- End gateway modal -->
  </div>
</template>

<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import Domain from "./ManageDomain";
import ChangeAgent from "./ChangeAgent";
import Edit from "./edit";
import Create from "./create";
import AttachPlan from "./AttachPlan";
import TenantGateway from "../Gateway/TenantGateway";
import ChangeUserColor from "@/AgentLayouts/Components/ChangeUserColor.vue";
import Stat from "@/AgentLayouts/Components/Stat.vue";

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
    Domain,
    Create,
    Edit,
    // Tenantdetails,
    VueElementLoading,
    Pagination,
    "school-plan": AttachPlan,
    ChangeUserColor,
    Stat,
    TenantGateway,
    ChangeAgent,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Schools Management",
    };
  },
  layout: (h, page) => h(Main, [page]),

  props: {
    schStat: {},
  },

  data: function () {
    return {
      agents: {},
      tenant_agents: {},
      tenants: { data: [] },
      current_tenant: null,
      states: {},
      lgas: {},
      filters: {
        from: '',
        to: '',
      },
      plans: {},
      data: {},
      search: "",
      loading: false,
    };
  },

  methods: {
    setCurrent(tenant) {
      this.current_tenant = tenant;
    },

    getNextPage(k) {
      this.getAllTenant(this.filters, k);
    },

    setCurrentTenant(tenant) {
      this.current_tenant = tenant;
    },
    searchData() {
      this.loading = true;
      this.filters.search = this.search;
      this.getAllTenant(this.filters);
    },

    getAllTenant(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.tenants");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.tenants = res.data;
          //////get agentcolor
          res.data.data.forEach((tenant) => {
            var color = JSON.parse(tenant.color);
            Object.assign(tenant, { headcolor: color.headcolor });
            Object.assign(tenant, { sidecolor: color.sidecolor });
            Object.assign(tenant, { bodycolor: color.bodycolor });
          });
        })
        .catch((err) => {
          swal("Error", "No School record found ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    ////Method to get the list of all agents

    getAllAgent(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.agents.all");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.agents = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch agent record", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAllTenantAgent(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.tenant-agents");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.tenant_agents = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch tenant agent record", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    //
    requery() {
      this.getAllTenant(this.filters);
    },
    getStat() {
      axios
        .get("/agent/tenant/getstat")
        .then((res) => {
          this.data = res.data.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch record ", "error");
        });
    },
    activateTenant(tenant) {
      this.$swal({
        icon: "warning",
        title: "Initialize School",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .get("/agent/tenant/activate?id=" + tenant.id)
            .catch((error) => {
              this.errored = true;
            })
            .finally(() => {
              this.$inertia.visit("/agent/tenant/");
            });
          this.$swal("Success", "Operation Successful", "success");
        } else {
          this.$swal("Canceled", "Operation Canceled", "info");
        }
      });
    },

    getTenantRecord(tenant, status) {
      axios
        .get(
          "/agent/tenant/manage_status?id=" + tenant.id + "&status=" + status
        )
        .then((response) => {
          this.$swal("Success", "Operation Successfull", "success");
        })
        .catch((error) => {
          this.$swal("Error", error, "error");
          this.errored = true;
        })
        .finally(() => {
          this.$inertia.visit("/agent/tenant/");
        });
    },

    getAllState() {
      this.loading = true;
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    // Get list of selcted state LGA
    getLga() {
      this.loading = true;
      axios
        .get(this.$route("app.lgas", this.filters.state_id))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAllPlans() {
      this.loading = true;
      axios
        .get(this.$route("agent.tenant.get_plans"))
        .then((res) => {
          this.plans = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Plans ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    changeTenantStatus(tenant, status) {
      this.$swal({
        icon: "warning",
        title: "Change School Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .get(
              "/agent/tenant/manage_status?id=" +
                tenant.id +
                "&status=" +
                status
            )
            .then((response) => {
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
            })
            .finally(() => {
              this.$inertia.visit("/agent/tenant/");
            });
          this.$swal("Success", "Operation Successful", "success");
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    clear2faSetting(tenant) {
      this.$swal({
        icon: "warning",
        title: "Clear 2fa for admin account",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .get("/agent/tenant/clear2fa?id=" + tenant.id)
            .then((response) => {
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
            })
            .finally(() => {
              this.$inertia.visit("/agent/tenant/");
            });
          this.$swal("Success", "Operation Successful", "success");
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    logInAsAdmin(domain) {
      this.$swal({
        icon: "warning",
        title: "Login as School Admin",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios
            .get(`http://${domain}/get_admin`)
            .then(() => {})
            .catch((error) => {})
            .finally(() => {
              // this.$inertia.visit("/agent/tenant/");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    deleteTenant(tenant) {
      this.$swal({
        icon: "warning",
        title: "Delete School",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .get("/agent/tenant/delete?id=" + tenant.id)
            .then((response) => {
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", error.response.data.message, "error");
              this.errored = true;
            })
            .finally(() => {
              this.$inertia.visit("/agent/tenant/");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    clearInputs() {
      this.filters.from = '';
      this.filters.to = '';
    }
  },
  mounted: function () {
    this.getAllAgent();
    this.getAllTenantAgent();
    this.getAllState();
    this.getAllPlans();
    this.getStat();

    const urlParams = new URLSearchParams(window.location.search);
    const myParam = urlParams.get("ex_filt_agent_id");

    if (myParam != null) {
      this.filters.agent_id = myParam;
      this.requery();
    } else {
      this.getAllTenant();
    }
  },
  //function to filter the schools by name
  computed: {
    filteredSchools: function () {
      return this.tenants.data.filter((tenant) => {
        return tenant.tenant_name
          .toLowerCase()
          .match(this.search.toLowerCase());
      });
    },
    isFetchButtonVisible() {
      return !!this.filters.from && !!this.filters.to;
    },
    isFetchButtonClear() {
      return !!this.filters.from || !!this.filters.to;
    },
  },
};
</script>

<style scoped>
</style>
