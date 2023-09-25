<template>
    <div class="main-card mb-4 mt-4 card" v-if="userHasPermission('bursary.instalment.view')">
        <!-- <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" /> -->
        <div class="card-header">
          <i class="header-icon pe-7s-timer icon-gradient bg-plum-plate"></i>Payment Installment  &nbsp; <b-badge href="#" variant="info" id="installment" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'installment'"
              :placement="'right'"
              title="Payment Installment"
              triggers="hover focus"
              :content="'Here allows you to set the type of installment plan you want for your fees payments e.g 50-50%, 70-30% etc.'">
          </b-popover>
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('bursary.instalment.create')">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('add-install')"
              >
                <i class="pe-7s-edit icon-gradient bg-grow-early mr-2"></i>
                <span>Add New</span>
              </button>
            </div>
          </b-dropdown>
        </div>
        </div>
        <div class="card-body">        
          <div class="row">              
              <div class="col-md-12">
                <table v-if="installments.data != ''" class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th>Installment Options (%)</th>
                      <th>Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(install,index) in installments.data" :key="index">
                      <td>{{index + 1}}</td>
                      <td>{{install.inst1}} : {{install.inst2}} </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': install.status == 'active',
                                    'badge-danger': install.status == 'inactive' }"> {{install.status}} </div>
                      </td>
                      <td>
                          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                  <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                  </span>
                                  <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      v-if="install.is_sys == 'NO' && userHasPermission('bursary.instalment.edit')"
                                      @click="setCurrent(install); $bvModal.show('edit-install')"
                                  >
                                      <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                      <span>Edit Installment</span>
                                  </button>

                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="install.status == 'inactive' && userHasPermission('bursary.instalment.status')"
                                    @click="changeInstallStatus(install, 'active')"
                                  >
                                    <i class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"></i>
                                    <span>Activate Installment</span>
                                  </button>

                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="install.status == 'active' && userHasPermission('bursary.instalment.status')"
                                    @click="changeInstallStatus(install, 'inactive')"
                                  >
                                    <i class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"></i>
                                    <span>Deactivate Installment</span>
                                  </button>
                              </b-dropdown>
                          </div>
                      </td>                    
                    </tr>
                  </tbody>
                </table>
                <div v-if="installments.data == ''" class="alert alert-info text-center">
                  <b>No Payment Installment Set</b>
                </div>
                <div v-if="installments.data != ''" class="card-footer">
                  <pagination :links="installments.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
              </div>
          </div>      
        </div>
        <!-- Add installment modal  -->
        <b-modal id="add-install" hide-footer title="Add Installment" v-if="userHasPermission('bursary.instalment.create')">
          <addinstall :my_modal="this.$bvModal" @install-Created="getAllInstallments"/>
        </b-modal>
        <!-- edit installment modal  -->
        <b-modal id="edit-install" hide-footer title="Edit Installment" v-if="userHasPermission('bursary.instalment.edit')">
          <editinstall :install="current_install" :my_modal="this.$bvModal" @install-Edited="getAllInstallments"/>
        </b-modal>
      </div>
</template>

<script>
import addinstall from "./AddInstallment"
import editinstall from "./EditInstallment"
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
export default {
    components: {
        VueElementLoading,  
        "font-awesome-icon": FontAwesomeIcon,
        addinstall,
        editinstall, 
        Pagination,    
    },
    data(){
        return {
            loading: false,
            installments:{},
            current_install:{},
        }
    },
    methods:{
      //set current installment
      setCurrent(install) {
        this.current_install = install;
      },
      //get all installments
      getAllInstallments(url = false) {  
      this.loading = true;
      this.$emit('loading', this.loading);
      let uri = url ? url : this.$route("bursary.instalment.get");
      axios
        .get(uri)
        .then((res) => {
          this.installments = res.data;
          this.loading = false;
          this.$emit('loading', this.loading);          
        })
        .catch((err) => {
          // swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.POSloading = false;
        });
    },
    getNextPage(k) {
      this.getAllInstallments(k);
    },
    // Method to change installment status
    changeInstallStatus(install, status) {
      this.$swal({
        icon: "warning",
        title: "Change installation Status",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .get(
              "/instalment/manage_status?id=" +
                install.id +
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
              // this.$swal("Error", error, "error");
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
    mounted:function(){
      this.getAllInstallments();
    },
}
</script>

<style scoped>

</style>