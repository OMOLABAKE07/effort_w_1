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
          <div class="card-hover-shadow-2x mb-3 mt-3 card">
            <div class="card-body">
              <b-row>
                <b-col md="6">
                  <div class="main-card mb-3 mt-3 card">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-list icon-gradient bg-amy-crisp"
                        ></i>
                        All Packages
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
                              @click="$bvModal.show('create-package')"
                            >
                              <i
                                class="pe-7s-note icon-gradient bg-grow-early mr-2"
                              ></i>
                              <span>Add New Package</span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row mb-3">
                        <div class="col-md-5 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Name Filter</span>
                            </div>
                            <input
                              type="text"
                              v-model="pac_search"
                              v-on:keyup.enter="searchPacData"
                              class="form-control"
                            />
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
                              <th width="35%">Name</th>
                              <th width="40%">Description</th>
                              <th width="5%">Status</th>
                              <th width="5%">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr
                              v-for="(packag, index) in filteredPackages"
                              :key="packag.id"
                            >
                              <td>
                                {{ index + 1 }}
                              </td>
                              <td>
                                <i
                                  :class="packag.pac_icon"
                                  style="font-size: 18px"
                                ></i>
                                &nbsp; {{ packag.pac_name }}
                              </td>
                              <td>
                                {{ packag.pac_description }}
                              </td>
                              <td>
                                <div
                                  class="mb-2 mr-2 badge badge-pill badge-success"
                                  :class="{
                                    'badge-success':
                                      packag.pac_status == 'active',
                                    'badge-danger':
                                      packag.pac_status == 'inactive',
                                  }"
                                >
                                  {{ packag.pac_status }}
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
                                    <span
                                      slot="button-content"
                                      @click="
                                        getAllPackageModules(packag.id);
                                        setPackageName(packag);
                                        setCurrent(packag);
                                      "
                                    >
                                      <font-awesome-icon icon="th" />
                                    </span>
                                    <div>
                                      <!-- <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"

                                            @click="setCurrent(packag); $bvModal.show('show-modules'); getAllModules(packag.id)"
                                          >
                                            <i class="pe-7s-display1 icon-gradient bg-strong-bliss mr-2"></i>
                                            <span @click="setPackageName(packag)">Manage Modules</span>
                                          </button> -->

                                      <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        @click="
                                          setCurrent(packag);
                                          $bvModal.show('edit-package');
                                        "
                                      >
                                        <i
                                          class="pe-7s-mouse icon-gradient bg-happy-itmeo mr-2"
                                        ></i>
                                        <span @click="setPackageName(packag)"
                                          >Edit Package</span
                                        >
                                      </button>

                                      <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        v-if="packag.pac_status == 'inactive'"
                                        @click="
                                          changePackageStatus(packag, 'active')
                                        "
                                      >
                                        <i
                                          class="pe-7s-check icon-gradient bg-happy-itmeo mr-2"
                                        ></i>
                                        <span>Activate Package</span>
                                      </button>

                                      <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        v-if="packag.pac_status == 'active'"
                                        @click="
                                          changePackageStatus(
                                            packag,
                                            'inactive'
                                          )
                                        "
                                      >
                                        <i
                                          class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"
                                        ></i>
                                        <span>Deactivate Package</span>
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
                        :links="packages.links"
                        v-on:fetchDataFrom="getNextPage($event)"
                      ></pagination>
                    </div>
                  </div>
                </b-col>

                <b-col md="6">
                  <div class="main-card mb-3 mt-3 card">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon pe-7s-display2 icon-gradient bg-amy-crisp"
                        ></i>
                        <span
                          v-if="
                            packageModules.data.length == 0 && packag_id == null
                          "
                        >
                          Modules
                        </span>
                        <span v-else>
                          List of modules in '{{ package_name }}'
                        </span>
                      </div>

                      <div
                        class="btn-actions-pane-right text-capitalize actions-icon-btn"
                        v-if="packageModules != null"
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
                                setCurrent(current_package);
                                $bvModal.show('show-modules');
                                getAllModules(current_package.id);
                                setPackageName(current_package);
                              "
                            >
                              <i
                                class="pe-7s-note icon-gradient bg-grow-early mr-2"
                              ></i>
                              <span>Manage Modules </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row mb-3">
                        <div class="col-md-5 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Name Filter</span>
                            </div>
                            <input
                              type="text"
                              v-model="mod_search"
                              v-on:keyup.enter="searchModData"
                              class="form-control"
                            />
                          </div>
                        </div>
                      </div>

                      <div class="scroll-area-lg">
                        <VueElementLoading
                          :active="Mloading"
                          spinner="line-scale"
                          color="var(--primary)"
                        />
                        <div
                          v-if="
                            packageModules.data.length == 0 && packag_id == null
                          "
                        >
                          <div class="alert alert-info">
                            Here is where you can select, add, edit and manage
                            your package for the existing module of your
                            preference.
                          </div>
                        </div>

                        <div v-else>
                          <table
                            class="table table-sm table-striped table-bordered table-hover"
                            v-if="packageModules.data.length > 0"
                          >
                            <thead>
                              <tr>
                                <th width="5%">#</th>
                                <th width="35%">Module Name</th>
                                <th width="40%">Module Description</th>
                                <th width="5%">Status</th>
                                <th width="5%">Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr
                                v-for="(mod, index) in filteredModules"
                                :key="mod.id"
                              >
                                <td>
                                  {{ index + 1 }}
                                </td>
                                <td>{{ mod.mod_name }}</td>
                                <td>
                                  {{ mod.mod_description }}
                                </td>
                                <td>
                                  <div
                                    class="mb-2 mr-2 badge badge-pill badge-success"
                                    :class="{
                                      'badge-success':
                                        mod.mod_status == 'active',
                                      'badge-danger':
                                        mod.mod_status == 'inactive',
                                    }"
                                  >
                                    {{ mod.mod_status }}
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
                                            setCurrentMod(mod);
                                            $bvModal.show('edit-module');
                                          "
                                        >
                                          <i
                                            class="pe-7s-wallet icon-gradient bg-plum-plate mr-2"
                                          ></i>
                                          <span @click="setModuleName(mod)"
                                            >Edit Module</span
                                          >
                                        </button>

                                        <button
                                          type="button"
                                          tabindex="0"
                                          class="dropdown-item"
                                          v-if="mod.mod_status == 'inactive'"
                                          @click="
                                            changeModuleStatus(mod, 'active')
                                          "
                                        >
                                          <i
                                            class="pe-7s-check icon-gradient bg-plum-plate mr-2"
                                          ></i>
                                          <span>Activate Module</span>
                                        </button>

                                        <button
                                          type="button"
                                          tabindex="0"
                                          class="dropdown-item"
                                          v-if="mod.mod_status == 'active'"
                                          @click="
                                            changeModuleStatus(mod, 'inactive')
                                          "
                                        >
                                          <i
                                            class="pe-7s-switch icon-gradient bg-love-kiss mr-2"
                                          ></i>
                                          <span>Deactivate Module</span>
                                        </button>

                                        <button
                                          type="button"
                                          tabindex="0"
                                          class="dropdown-item"
                                          v-if="mod.mod_status == 'active'"
                                          @click="deleteModule(mod.id)"
                                        >
                                          <i
                                            class="pe-7s-trash icon-gradient bg-danger mr-2"
                                          ></i>
                                          <span>Delete Module</span>
                                        </button>
                                      </div>
                                    </b-dropdown>
                                  </div>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                          <div class="alert alert-warning" v-else>
                            Package not found. Please select your Package
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      class="d-block text-right card-footer"
                      v-if="
                        packageModules.data.length != 0 && packag_id != null
                      "
                    >
                      <pagination
                        :links="packageModules.links"
                        v-on:fetchDataFrom="
                          getNextModulePage($event, current_package.id)
                        "
                        v-if="packageModules.data.length > 0"
                      ></pagination>
                    </div>
                  </div>
                </b-col>
              </b-row>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create Package Modal  -->
    <b-modal id="create-package" hide-footer title="Create Package">
      <create-package :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Edit Package modal  -->
    <b-modal
      id="edit-package"
      hide-footer
      :title="'Update ' + package_name + ' Package'"
    >
      <edit-package :my_modal="this.$bvModal" :pack="current_package" />
    </b-modal>

    <!-- Edit Package modal  -->
    <b-modal
      id="show-modules"
      size="lg"
      hide-footer
      :title="'Manage ' + package_name + ' Module '"
    >
      <VueElementLoading
        :active="SMloading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <showModule
        :my_modal="this.$bvModal"
        :modules="modules"
        :pack="current_package"
      />
    </b-modal>

    <!-- add new module  -->
    <b-modal id="create-Module" hide-footer title="Create Module">
      <createModule
        :my_modal="this.$bvModal"
        :packages="packages.data"
        :pack="null"
      />
    </b-modal>

    <!-- Edit Module modal  -->
    <b-modal
      id="edit-module"
      hide-footer
      :title="'Update ' + module_name + ' Module'"
    >
      <editModule
        :my_modal="this.$bvModal"
        :module="current_module"
        :packages="packages.data"
      />
    </b-modal>
    <!-- End Manage module domain modal -->
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Package/create.vue";
import edit from "@/components/Agent/Package/edit.vue";
import editModule from "@/components/Agent/Module/edit.vue";
import createModule from "@/components/Agent/Module/create.vue";
import showModule from "@/components/Agent/Package/show-module.vue";

import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
// import Permission from "./permission";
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
    "create-package": create,
    "edit-package": edit,
    "font-awesome-icon": FontAwesomeIcon,
    createModule,
    editModule,
    showModule,
    // Permission,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Packages Management",
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function () {
    this.getAllPackages();
  },
  props: {},
  data: function () {
    return {
      loading: false,
      SMloading: false,
      heading: "Packages",
      subheading: "This where to manage all Packages",
      icon: "pe-7s-safe icon-gradient bg-tempting-azure",
      current_package: null,
      current_module: null,
      packages: { data: [] },
      modules: Object,
      packageModules: { data: [] },
      Mloading: false,
      filter: {},
      // p_id: '',
      packag_id: null,
      package_name: "",
      module_name: "",
      pac_search: "",
      mod_search: "",
    };
  },

  methods: {
    setCurrent(packag) {
      this.current_package = packag;
    },
    setCurrentMod(mod) {
      this.current_module = mod;
    },
    setModuleName(mode) {
      this.module_name =
        mode.mod_name.charAt(0).toUpperCase() + mode.mod_name.slice(1);
    },
    searchPacData() {
      this.filter.search = this.pac_search;
      this.getAllPackages(this.filter);
    },
    searchModData() {
      this.filter.search = this.mod_search;
      this.getAllPackageModules(this.packag_id, this.filter);
    },
    //function to bind the package name to the modal title
    setPackageName(packag) {
      this.package_name =
        packag.pac_name.charAt(0).toUpperCase() + packag.pac_name.slice(1);
    },

    getNextPage(k) {
      this.getAllPackages(this.filter, k);
    },
    getNextModulePage(k, pid) {
      this.getAllPackageModules(pid, this.filter, k);
    },
    getAllPackages(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.packages");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.packages = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllPackageModules(param, filters = null, url = false) {
      this.Mloading = true;
      this.packag_id = param;
      let uri = url
        ? url
        : this.$route("agent.package.module_package_show", param);
      // console.log(filters)
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.packageModules = res.data;
          this.Mloading = false;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
          this.Mloading = false;
        });
    },
    getAllModules(param) {
      this.SMloading = true;
      axios
        .get(this.$route("agent.package.module_package", param))
        .then((res) => {
          ////////return the modules with their relationships
          this.modules = res.data;
          ///for each to check through package
          res.data.forEach((mod) => {
            ////////check if module is assign to the selected package
            if (mod.packages.length == 0) {
              Object.assign(mod, { ckstatus: false });
            } else {
              Object.assign(mod, { ckstatus: true });
            }
          });

          this.SMloading = false;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
          this.SMloading = false;
        });
    },

    // Method to change package status
    changePackageStatus(packag, status) {
      this.$swal({
        icon: "warning",
        title: "Change Status",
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
              "/agent/package/manage_status?id=" +
                packag.id +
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
              this.loading = false;
              this.$swal("Error", error, "error");
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    // Method tochange module status
    changeModuleStatus(mod, status) {
      this.$swal({
        icon: "warning",
        title: "Change Module Status",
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
          this.Mloading = true;
          axios
            .get(
              "/agent/module/manage_status?id=" + mod.id + "&status=" + status
            )
            .then(() => {
              this.getAllPackageModules(this.current_package.id);
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", "Operation Failed", "error");
              this.Mloading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    // Method to delete module
    deleteModule(mod) {
      this.$swal({
        icon: "warning",
        title: "Delete Module",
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
          this.Mloading = true;
          axios
            .post(this.$route("agent.module.delete", mod))
            .then(() => {
              this.getAllPackageModules(this.current_package.id);
              this.$swal("Success", "Operation Successful", "success");
            })
            .catch((error) => {
              this.$swal("Error", "Operation Failed", "error");
              this.Mloading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  computed: {
    filteredModules: function () {
      return this.packageModules.data.filter((module) => {
        return module.mod_name
          .toLowerCase()
          .match(this.mod_search.toLowerCase());
      });
    },
    filteredPackages: function () {
      return this.packages.data.filter((pac) => {
        return pac.pac_name.toLowerCase().match(this.pac_search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped></style>
