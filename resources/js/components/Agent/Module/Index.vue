<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-lighter icon-gradient bg-amy-crisp"></i>
                Available modules
              </div>

              <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-Module')"
                    >
                      <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                      <span>Add New Module</span>
                    </button>
                  </div>
                </b-dropdown>
              </div> -->
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>

                    <input type="text" v-model="search" class="form-control" v-on:keyup.enter="searchData" placeholder="Search Module Name" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
               <div>
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="20%">Module Name</th>
                      <th width="30%">Description</th>
                      <th width="15%">Link</th>
                      <th width="10%">Status </th>
                      <th width="5%">Action </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(module, index) in filteredModules" :key="module.id">
                        <td>{{index+1}}</td>
                        <td>{{module.mod_name}}</td>
                        <td>{{module.mod_description}}</td>
                        <td>{{module.mod_links}}</td>
                        <td>
                        <div
                        class="mb-2 mr-2 badge badge-pill badge-success"
                        :class="{ 'badge-success': module.mod_status == 'active',
                        'badge-danger': module.mod_status == 'inactive' }"
                        >{{module.mod_status}}</div>
                        </td>
                        <td>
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
                                @click="setCurrent(module); $bvModal.show('edit-module')"
                              >
                                <i class="pe-7s-wallet icon-gradient bg-plum-plate mr-2"></i>
                                <span @click="setModuleName(module)">Edit Module</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="module.mod_status == 'inactive'"
                                @click="changeModuleStatus(module, 'active')"
                              >
                                <i class="pe-7s-check icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Activate Module</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="module.mod_status == 'active'"
                                @click="changeModuleStatus(module, 'inactive')"
                                >
                                <i class="pe-7s-switch icon-gradient bg-love-kiss mr-2"></i>
                                <span>Deactivate Module</span>
                              </button>

                              <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              v-if="module.mod_status == 'active'"
                              @click="deleteModule(module.id)"
                              >
                              <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                              <span>Delete Module</span>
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
              <pagination :links="modules.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- add new module  -->
    <b-modal id="create-Module" hide-footer title="Create Module">
    <create-Module :my_modal="this.$bvModal" :packages="packages.data"  :pack="null" />
    </b-modal>

    <!-- Edit Module modal  -->
    <b-modal id="edit-module" hide-footer :title="'Update ' + module_name +' Module'">
    <edit :my_modal="this.$bvModal" :module="current_module" :packages="packages.data" />
    </b-modal>
    <!-- End Manage module domain modal -->
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Module/create.vue";
import edit from "@/components/Agent/Module/edit.vue";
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
    edit,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    "create-Module": create,
    Spinner,
    VueElementLoading


  },
  metaInfo() {
    return {
      title: "EDUTAMS - Module management"
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function() {
    this.getAllModules();
    this.getAllPackages();
  },

  props: {},

  data: function() {
    return {
      loading: false,
      heading: "Module Manager",
      subheading: "Manage all modules",
      icon: "pe-7s-users icon-gradient bg-tempting-azure",
      current_module: null,
      modules: { data: [] }, 
      packages: Object,
      filter: {},
      search:'',
      module_name:''


    };
  },

  methods: {
    setCurrent(module) {
      this.current_module = module;
    },

     searchData() {
      this.filter.search = this.search
      this.getAllModules(this.filter)
    },

     //function to bind the module name to the modal title
    setModuleName(mode){
            this.module_name=mode.mod_name.charAt(0).toUpperCase()
             + mode.mod_name.slice(1);
    },

    // Method tochange module status
    changeModuleStatus(module, status) {
       this.$swal({
          icon:'warning',
          title: 'Change Module Status',
          text: 'Are you sure you want to perform this operation?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes Continue!',
          cancelButtonText: 'No, Exit!',
          cancelButtonColor: '#d92550',
          showCloseButton: true,
          showLoaderOnConfirm: true
        }).then((result) => {
          if(result.value) {
               this.loading = true;
            axios
                .get("/agent/module/manage_status?id=" + module.id + "&status=" + status)
                .then(()=>{
                    this.$swal('Success', 'Operation Successful', 'success')
                    this.$inertia.reload({
                    method: "get",
                    data: {},
                    preserveState: false,
                    preserveScroll: false,
                    only: []
                    });
                })
                .catch(error => {
                this.$swal("Error", error, "error");
                this.loading = false;
                this.errored = true;
                })
          } else {
                    this.$swal('Cancelled', 'Operation Cancelled', 'info')
          }
        })
    },

    closeMe() {
      this.my_modal.hide("create-module");
    },

    requery() {
      this.getAllModules(this.filter);
    },
    getNextPage(k) {
      this.getAllModules(this.filter, k);
    },

    getAllModules(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.modules");
      axios
        .post(uri, { filters: filters })
        .then(res => {
          this.modules = res.data;
          
        })
        .catch(err => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },


// function to get all packages
    getAllPackages() {
      this.loading = true;
      axios
        .post(this.$route("agent.packages"))
        .then(res => {
          this.packages = res.data;
        })
        .catch(err => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

            // Method to delete module
      deleteModule(mod) {
        this.$swal({
            icon:'warning',
            title: 'Delete Module',
            text: 'Are you sure you want to perform this operation?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes Continue!',
            cancelButtonText: 'No, Exit!',
            cancelButtonColor: '#d92550',
            showCloseButton: true,
            showLoaderOnConfirm: true
          }).then((result) => {
            if(result.value) {
                this.Mloading = true;
              axios
                  .post(this.$route("agent.module.delete", mod))
                  .then(()=>{
                      this.$swal('Success', 'Operation Successful', 'success')  
                      this.$inertia.reload({
                      method: "get",
                      data: {},
                      preserveState: false,
                      preserveScroll: false,
                      only: []
                      });                                     
                  })
                  .catch(error => {
                  this.$swal("Error", 'Operation Failed', "error");
                  this.Mloading = false;
                  this.errored = true;
                  })
            } else {
                  this.$swal('Cancelled', 'Operation Cancelled', 'info')
            }
          })
      }, 

  },
  computed:{ 
    filteredModules:function(){ 
      return this.modules.data.filter((module)=>{ 
        return  module.mod_name.toLowerCase().match(this.search.toLowerCase()); 
      }); 
    } 
  }, 
}; 
</script>

<style scoped>
</style>
