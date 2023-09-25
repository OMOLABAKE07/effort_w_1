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
                Available Gateways
              </div>
              <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                  v-if="$page.auth.user.access_level!=3"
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
                      @click="$bvModal.show('create-gateway')"
                    >
                      <i class="dropdown-icon lnr-file-empty"></i>
                      <span>Register Gateway</span>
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
                      <th width="20%">Gateway Name</th>                    
                      <th width="10%">Status </th>
                      <th width="5%">Action </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(gateway, index) in filteredGateways" :key="gateway.id">
                        <td>{{index+1}}</td>
                        <td>{{gateway.gateway_name}}</td>                       
                        <td>
                          <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{ 'badge-success': gateway.status == 'active',
                          'badge-danger': gateway.status == 'Inactive' }"
                          >{{gateway.status}}
                          </div>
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
                                @click="setCurrent(gateway); $bvModal.show('edit-gateway')"
                              >
                                <i class="pe-7s-wallet icon-gradient bg-plum-plate mr-2"></i>
                                <span @click="setGatewayName(gateway)">Edit Gateway</span>
                              </button>                           

                              <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              v-if="gateway.mod_status == 'active'"
                              @click="deleteGateway(gateway.id)"
                              >
                              <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                              <span>Delete Gateway</span>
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
              <pagination :links="gateways.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- add new module  -->
    <b-modal id="create-gateway" hide-footer title="Create Gateway">
    <create-Gateway :my_modal="this.$bvModal" @gatewaySaved="getAllGateways" />
    </b-modal>

    <!-- Edit Module modal  -->
    <b-modal id="edit-gateway" hide-footer :title="'Update ' + gateway_name +' Gateway'">
    <edit :my_modal="this.$bvModal" :gateway_details="current_gateway"/>
    </b-modal>
    <!-- End Manage module domain modal -->
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Gateway/create.vue";
import edit from "@/components/Agent/Gateway/edit.vue";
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
    "create-Gateway": create,
    Spinner,
    VueElementLoading


  },
  metaInfo() {
    return {
      title: "EDUTAMS - Gateway management"
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function() {
    this.getAllGateways();
    
  },

  props: {},

  data: function() {
    return {
      loading: false,
      heading: "Gateway Manager",
      subheading: "Manage all gateways",
      icon: "pe-7s-users icon-gradient bg-tempting-azure",
      current_gateway: null,
      gateways: { data: [] },
      packages: Object,
      filter: {},
      search:'',
      gateway_name:''

    };
  },

  methods: {
    setCurrent(gateway) {
      this.current_gateway = gateway;
    },

     searchData() {
      this.filter.search = this.search
      this.getAllGateways(this.filter)
    },

     //function to bind the module name to the modal title
    setGatewayName(mode){
            this.gateway_name=mode.mod_name.charAt(0).toUpperCase()
             + mode.mod_name.slice(1);
    },

    // Method tochange module status
    changeModuleStatus(gateway, status) {
       this.$swal({
          icon:'warning',
          title: 'Change Gateway Status',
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
                .get("/agent/gateway/manage_status?id=" + gateway.id + "&status=" + status)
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
      this.my_modal.hide("create-gateway");
    },

    requery() {
      this.getAllGateways(this.filter);
    },
    getNextPage(k) {
      this.getAllGateways(this.filter, k);
    },

    getAllGateways(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.gateways");
      axios
        .post(uri, { filters: filters })
        .then(res => {
          this.gateways = res.data;
        })
        .catch(err => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

            // Method to delete module
      deleteGateway(mod) {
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
                  .post(this.$route("agent.gateway.delete", mod))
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
    filteredGateways:function(){
      return this.gateways.data.filter((gateway)=>{
        return  gateway.gateway_name.toLowerCase().match(this.search.toLowerCase());
      });
    }
  },
};
</script>

<style scoped>
</style>
