<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Agent
              </div>

              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                  v-if="$page.auth.user.access_level != 3"
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      v-if="agentHasPermission('add_agent')"
                      @click="$bvModal.show('create-agent')"
                    >
                      <i class="dropdown-icon lnr-file-empty"></i>
                      <span>Register Agent</span>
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
                      <span class="input-group-text">Agent Level</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="filter.level"
                      @change="
                        requery();
                        getLga();
                      "
                    >
                      <option value>-- Choose --</option>
                      <option
                        value="2"
                        v-if="this.$page.auth.user.access_level <= 1"
                      >
                        Level 2
                      </option>
                      <option
                        value="3"
                        v-if="this.$page.auth.user.access_level <= 2"
                      >
                        Level 3
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Country</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>Nigeria</option>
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
                      v-model="filter.state_id"
                      @change="
                        requery();
                        getLga();
                      "
                    >
                      <option value>-- Choose --</option>
                      <option
                        v-for="state in states"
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
                      v-model="filter.lga_id"
                      @change="requery()"
                    >
                      <option value>-- Choose --</option>
                      <option v-for="lga in lgas" :key="lga.id" :value="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Referer</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="filter.referer"
                    >
                      <option value>Odeda</option>
                      <option>Yewa</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"> Agent Name</span>
                    </div>
                    <input
                      type="text"
                      v-model="search"
                      class="form-control"
                      @keypress.enter="searchSchool()"
                    />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <div class="table-responsive-sm">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-sm table-bordered table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="35%">Agent Details</th>
                        <th width="25%">Contact Details</th>
                        <th width="15%">Performance</th>
                        <th width="15%">Gateway</th>
                        <th width="10%">Colour Scheme</th>
                        <th width="5%">Status</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(agent, index) in filteredAgents"
                        :key="agent.id"
                      >
                        <th scope="row">{{ index + 1 }}</th>
                        <td>
                          <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                              <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                    <img
                                      width="40"
                                      class="rounded"
                                      :src="agent.image"
                                      alt
                                    />
                                  </div>
                                  <div class="widget-content-left">
                                    <div class="widget-heading">
                                      {{ agent.org_name }}
                                    </div>
                                    <div class="widget-heading">
                                      {{ agent.name }}
                                    </div>
                                    <div class="widget-heading">
                                      <div class="widget-content-right">
                                        <div
                                          class="badge"
                                          v-bind:class="{
                                            'badge-success':
                                              agent.access_level == 1,
                                            'badge-warning':
                                              agent.access_level == 2,
                                            'badge-danger':
                                              agent.access_level == 3,
                                          }"
                                        >
                                          Level: {{ agent.access_level }}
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
                          <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                              <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left">
                                    <div class="widget-heading">
                                      {{ agent.email }}
                                    </div>
                                    <div class="widget-heading">
                                      {{ agent.phone }}
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </li>
                          </ul>
                        </td>
                        <td>
                          <div class="pt-3">
                            <button
                              class="btn-shadow btn-wide btn btn-focus ml-1"
                            >
                              <div
                                class="badge badge-dot badge-dot-lg badge-warning badge-pulse"
                              >
                                Badge
                              </div>
                              Schools: {{ agent.tenants.length }}
                            </button>
                          </div>
                        </td>
                        <td>
                          {{
                            agent.agent_gateway
                              ? agent.agent_gateway.gateway.gateway_name
                              : "NO GATEWAY"
                          }}
                        </td>
                        <td>
                          <div
                            id="agentcolor"
                            :class="
                              agent.bodycolor == 'null'
                                ? 'bg-heavy-rain'
                                : agent.bodycolor
                            "
                          >
                            <div
                              id="sidecolor"
                              :class="
                                agent.sidecolor == 'null'
                                  ? 'bg-heavy-rain'
                                  : agent.sidecolor
                              "
                            ></div>
                            <div
                              id="headcolor"
                              :class="
                                agent.headcolor == 'null'
                                  ? 'bg-heavy-rain'
                                  : agent.headcolor
                              "
                            ></div>
                          </div>
                        </td>
                        <td v-if="$page.auth.user.access_level != 3">
                          <div
                            class="badge ml-2"
                            v-bind:class="{
                              'badge-success': agent.status == 'active',
                              'badge-dark': agent.status == 'pending',
                              'badge-danger': agent.status == 'inactive',
                            }"
                          >
                            {{ agent.status }}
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
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    $page.auth.user.access_level == 1 ||
                                    $page.auth.user.access_level == 2
                                  "
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('edit-agent');
                                  "
                                >
                                  Update Agent Info
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    $page.auth.user.access_level == 1 ||
                                    $page.auth.user.access_level == 2
                                  "
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('show-schools');
                                  "
                                >
                                  View Schools
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="$page.auth.user.access_level == 1"
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('agent-permission');
                                  "
                                >
                                  Manage Permission
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    $page.auth.user.access_level == 1 ||
                                    $page.auth.user.access_level == 2
                                  "
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('edit-commission');
                                  "
                                >
                                  Update Commission
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="$page.auth.user.access_level == 1"
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('manage-referer');
                                  "
                                >
                                  Manage Referral
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    agent.status == 'inactive' &&
                                    ($page.auth.user.access_level == 1 ||
                                      $page.auth.user.access_level == 2) &&
                                    agent.agent_gateway != null
                                  "
                                  @click="changeAgentStatus(agent, 'active')"
                                >
                                  Activate
                                </button>

                                <button
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('gateway');
                                  "
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                >
                                  Manage Payment Gateway
                                </button>

                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    agent.status == 'active' &&
                                    ($page.auth.user.access_level == 1 ||
                                      $page.auth.user.access_level == 2)
                                  "
                                  @click="changeAgentStatus(agent, 'inactive')"
                                >
                                  Deactivate Agent
                                </button>

                                <inertia-link
                                  :href="
                                    $route('agent.agent.profile', {
                                      id: agent.id,
                                    })
                                  "
                                  method="get"
                                  class="dropdown-item"
                                  >View Agent Profile</inertia-link
                                >
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    $page.auth.user.access_level == 1 ||
                                    $page.auth.user.access_level == 2
                                  "
                                  @click="
                                    setCurrent(agent);
                                    $bvModal.show('change-color');
                                  "
                                >
                                  Change Agent Colour Scheme
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    agent.tenants.length == 0 &&
                                    $page.auth.user.access_level == 1
                                  "
                                  @click="
                                    setCurrent(agent);
                                    deleteAgent(agent);
                                  "
                                >
                                  Delete Agent
                                </button>
                              </div>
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
                :links="agents.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Create Agent modal  -->
    <b-modal id="create-agent" size="lg" hide-footer title="Create Agent">
      <create :my_modal="this.$bvModal" :states="this.states" />
    </b-modal>

    <!-- Create Agent modal  -->
    <b-modal id="show-schools" size="lg" hide-footer :title="'List of schools'">
      <viewSchools :my_modal="this.$bvModal" :agent="current_agent" />
    </b-modal>

    <!-- Edit Agent modal  -->
    <b-modal id="edit-agent" size="lg" hide-footer title="Edit Agent">
      <edit
        :my_modal="this.$bvModal"
        :agent="current_agent"
        :states="this.states"
      />
    </b-modal>
    <!-- End Manage tenat domain modal -->

    <!-- Edit Agent modal  -->
    <b-modal
      size="md"
      id="edit-commission"
      hide-footer
      :title="'Set Commission for' + ' ' + agent_name"
    >
      <commission :my_modal="this.$bvModal" :agent="current_agent" />
    </b-modal>
    <!-- End Manage tenat domain modal -->

    <!-- Edit Agent modla  -->
    <b-modal id="agent-permission" hide-footer title="Edit Permission">
      <permission :my_modal="this.$bvModal" :agent="current_agent" />
    </b-modal>
    <!-- End Manage tenat domain modla -->

    <!-- Edit Agent modla  -->
    <b-modal
      id="manage-referer"
      hide-footer
      :title="'Manage Referer for ' + current_agent.org_name"
    >
      <referer :my_modal="this.$bvModal" :agent="current_agent" />
    </b-modal>
    <!-- End Manage tenat domain modla -->

    <!-- Edit Agent colour scheme  -->
    <b-modal
      id="change-color"
      hide-footer
      size="lg"
      :title="'Change Colour Scheme'"
    >
      <ChangeUserColor
        :my_modal="this.$bvModal"
        :user="current_agent"
        :type="'agent'"
      />
    </b-modal>
    <!-- End agent colour scheme -->

    <!-- Details of tenant modal  -->
    <b-modal id="agent-details" title="Agent Details ">
      <code>Todo</code>
    </b-modal>
    <!-- End Details of tenat modla -->

    <!-- gateway modal  -->
    <b-modal id="gateway" size="md" hide-footer title="Manage Gateway">
      <TenantGateway
        :my_modal="this.$bvModal"
        :tenant_details="current_agent"
      />
    </b-modal>
    <!-- End gateway modal -->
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
import Create from "./create";
import Edit from "./edit";
import viewSchools from "./viewSchools";
import Commission from "./commission";
import Permission from "./permission.vue";
import Referer from "./Referer";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import TenantGateway from "../Gateway/TenantGateway";
import ChangeUserColor from "@/AgentLayouts/Components/ChangeUserColor.vue";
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
    permission: Permission,
    Create,
    Edit,
    Commission,
    Spinner,
    VueElementLoading,
    referer: Referer,
    ChangeUserColor,
    TenantGateway,
    viewSchools,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Agent management",
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function () {
    this.getAllState();
    this.getAllAgents();
  },
  props: {},
  data: function () {
    return {
      loading: false,
      heading: "Agents Dashboard",
      subheading: "Manage all agents",
      icon: "pe-7s-users icon-gradient bg-tempting-azure",
      current_agent: "",
      search: "",
      agents: { data: [] },
      agent_name: "",
      filter: {},
      states: {},
      lgas: {},
      filters: {
        name: { value: "", keys: [module.name] },
      },
    };
  },

  methods: {
    setCurrent(agent) {
      this.current_agent = agent;
      this.agent_name = agent.org_name;
    },

    onEmitEvent(cur_agt) {
      this.$emit("checkPermission", cur_agt);
    },

    changeAgentStatus(agent, status) {
      this.$swal({
        icon: "warning",
        title: "Change Agent Status",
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
              "/agent/agent/manage_status?id=" + agent.id + "&status=" + status
            )
            .then((response) => {
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
            })
            .finally(() => {
              this.$inertia.visit("/agent/agent/", { preserveScroll: true });
              this.loading = false;
            });
          // this.$swal("Success", "Operation Successfull", "success");
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    sendData(agent) {
      let uri = this.$route("agent.agent.getuser");
      axios
        .post(uri, { filters: agent })
        .then((res) => {
          this.userData = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("sendAgentDataError"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAllState() {
      this.loading = true;
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
          this.states= this.states.filter(el=>el.id !=27)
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
        .get(this.$route("app.lgas", this.filter.state_id))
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

    closeMe() {
      this.my_modal.hide("create-agent");
    },

    requery() {
      this.getAllAgents(this.filter);
    },

    getNextPage(k) {
      this.getAllAgents(this.filter, k);
    },
    getAllAgents(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.agents");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.agents = res.data;

          //////get agentcolor
          res.data.data.forEach((agent) => {
            var color = JSON.parse(agent.color);
            Object.assign(agent, { headcolor: color.headcolor });
            Object.assign(agent, { sidecolor: color.sidecolor });
            Object.assign(agent, { bodycolor: color.bodycolor });
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("agentRecordError") + err, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    createAgentSuccess(agent) {
      this.$swal(
        "Operation successful",
        this.getMessage("agentCreatedSuccess"),
        "success"
      );
      this.getAllAgents();
    },
    searchSchool() {
      this.filter.search = this.search;
      this.getAllAgents(this.filter);
    },
    deleteAgent(agent) {
      this.$swal({
        icon: "warning",
        title: "Delete Agent",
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
            .get("/agent/agent/delete?id=" + agent.id)
            .then((response) => {
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
            })
            .finally(() => {
              this.$inertia.visit("/agent/agent/", { preserveScroll: true });
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
  },
  //function to filter the agents by name
  computed: {
    filteredAgents: function () {
      return this.agents.data.filter((agent) => {
        return agent.name.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped>
</style>
