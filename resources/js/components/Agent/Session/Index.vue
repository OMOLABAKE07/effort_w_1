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
                All Sessions
              </div>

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
                      @click="$bvModal.show('create-session')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New Session</span>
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
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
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
                      <th width="5%">#</th>
                      <th width="65%">Session Name</th>
                      <th width="15%">Status</th>
                      <th width="10%">Is Current</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(sess, index) in filteredSessions"
                      :key="sess.id"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>{{ sess.sesname }}</td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{
                            'badge-success': sess.status == 'active',
                            'badge-danger': sess.status == 'inactive',
                          }"
                        >
                          {{ sess.status }}
                        </div>
                      </td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{
                            'badge-success': sess.is_current == 'yes',
                            'badge-danger': sess.is_current == 'no',
                          }"
                        >
                          {{ sess.is_current }}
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
                                @click="
                                  setCurrentSession(sess);
                                  $bvModal.show('edit-session');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Edit Session</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="sess.is_current == 'no'"
                                @click="changeSessiontoCurrent(sess)"
                                title="Set the selected session to the current Session"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Set to Current</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="sess.status == 'inactive'"
                                @click="changeSessionStatus(sess, 'active')"
                              >
                                <i
                                  class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Activate Session</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="sess.status == 'active'"
                                @click="changeSessionStatus(sess, 'inactive')"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Deactivate Session</span>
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
            <div class="d-block text-right card-footer">
              <pagination
                :links="sessions.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal to add new session  -->
    <b-modal id="create-session" hide-footer title="Create Session">
      <create-session :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Modal to edit session details -->
    <b-modal id="edit-session" hide-footer title="Edit Session">
      <edit-session :my_modal="this.$bvModal" :current_sess="current_session" />
    </b-modal>
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Session/create.vue";
import edit from "@/components/Agent/Session/edit.vue";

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
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "create-session": create,
    "edit-session": edit,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Sessions Management",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllSessions();
  },
  data: function () {
    return {
      loading: false,
      MPloading: false,
      heading: "Sessions",
      subheading: "This where to manage all Sessions",
      icon: "pe-7s-safe icon-gradient bg-tempting-azure",
      current_session: null,
      sessions: { data: [] },
      search: "",
    };
  },
  methods: {
    // method to get all sessions
    getAllSessions(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.sessions");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.sessions = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchSessionError"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllSessions(this.filter, k);
    },

    // Method to change session status
    changeSessionStatus(session, status) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Change Session Status",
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
            .get(
              "/agent/session/manage_status?id=" +
                session.id +
                "&status=" +
                status
            )
            .then(() => {
              this.$swal("Success", "Operation Successful", "success");
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    changeSessiontoCurrent(session) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Change Session Status",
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
            .get("/agent/session/switch_current?id=" + session.id)
            .then(() => {
              this.$swal("Success", "Operation Successful", "success");
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    setCurrentSession(sess) {
      this.current_session = sess;
    },
  },
  computed: {
    filteredSessions: function () {
      return this.sessions.data.filter((session) => {
        return session.sesname.match(this.search);
      });
    },
  },
};
</script>

<style scoped>
</style>
