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
                BackUp Schools
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-6 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search Filter</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-2 mb-2">
                  <button
                    class="btn btn-primary btn-block"
                    @click="getTenant(filters)"
                  >
                    Search
                  </button>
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
                      <th width="3%">#</th>
                      <th width="30%">School Name</th>
                      <th width="15%">School URL</th>
                      <th width="3%">Shortname</th>
                      <th width="25%">LGA</th>
                      <th width="10%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <template v-if="backup_tenant.data.length > 0">
                      <tr v-for="(tnt, i) in backup_tenant.data" :key="i">
                        <td>{{ i + 1 }}</td>
                        <td>{{ tnt.tenant_name }}</td>
                        <td>{{ tnt.tenant_short_name }}.edutams.net</td>
                        <td>{{ tnt.tenant_short_name }}</td>
                        <td>{{ tnt.lganame }} {{ tnt.address }}</td>
                        <td>
                          <button
                            class="btn btn-primary btn-block"
                            @click="
                              setCurrentSession(tnt);
                              $bvModal.show('input-passcode');
                            "
                          >
                            Restore
                          </button>
                        </td>
                      </tr>
                    </template>
                    <template v-else>
                      <tr>
                        <td colspan="6">
                          <div class="alert alert-info text-center">
                            No Record found
                          </div>
                        </td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="d-block text-right card-footer">
              <pagination
                :links="backup_tenant.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal to add new session  -->
    <b-modal id="input-passcode" hide-footer title="Input Passcode">
      <inputPasscode
        :my_modal="this.$bvModal"
        :curr_bckup_sch="curr_bckup_sch"
        @tenant_restored="refetchTenants"
      />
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
import inputPasscode from "@/components/Agent/BackupSchools/inputPasscode.vue";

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

    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    inputPasscode,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Backup Schools",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getTenant();
  },
  data: function () {
    return {
      loading: false,
      MPloading: false,
      heading: "BackUp Schools",
      subheading: "This where to manage all Backed Up Schools",
      icon: "pe-7s-safe icon-gradient bg-tempting-azure",
      current_session: null,
      search: "",
      backup_tenant: { data: [] },
      filters: {
        search: "",
      },
      curr_bckup_sch: null,
      currentPg: false,
    };
  },
  methods: {
    // method to get all sessions
    getTenant(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.fetch_tenant");
      axios
        .post(uri, { filter: filters })
        .then((res) => {
          this.backup_tenant = res.data;
          console.log(this.backup_tenant);
        })
        .catch((err) => {
          // swal("Error", this.getMessage("fetchSessionError"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getTenant(this.filters, k);
      this.currentPg = k;
    },

    setCurrentSession(tnt) {
      this.curr_bckup_sch = tnt;
    },

    refetchTenants() {
      this.getTenant(this.filters, this.currentPg);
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
  },
  computed: {
    // backup_tenant: function () {
    //   return this.backup_tenant.data.filter((backup) => {
    //     return backup.tenant_name.match(this.search);
    //   });
    // },
  },
};
</script>

<style scoped>
</style>
