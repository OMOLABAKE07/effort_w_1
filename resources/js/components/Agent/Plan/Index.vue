<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header ">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal col-md-8">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Plans
              </div>
              <div class="col-md-3 mt-2 ">
                <b>Lock Subscription</b>
                  <toggle-button
                      v-model="lock_subscription_status"
                      :color="'var(--primary)'"
                      :labels="{checked: lock_subscription_status, unchecked: lock_subscription_status}"
                      @change="toggle_lock_subscription($event)"/>

              </div>

              <div class="btn-actions-pane-right text-capitalize actions-icon-btn col-md-1">
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>

                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-plan')"
                    >
                      <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                      <span>Add New Plan</span>
                    </button>

                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <!-- <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
              </div> -->
              <div class="scroll-area-lg">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="30%">Name</th>
                      <th width="35%">Description</th>
                      <th width="15%">Price</th>
                      <th width="10%">Students Limit</th>
                      <th width="5%">Status </th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr  v-for="(pln, index) in plans.data" :key="pln.id">
                      <td>
                        {{index+1}}
                      </td>
                      <td>
                        {{pln.name}}
                      </td>
                      <td>
                        {{pln.description}}
                      </td>
                      <td>
                        {{pln.price}}
                      </td>
                      <td>
                        {{JSON.parse(pln.data).students_limit}}
                      </td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{ 'badge-success': pln.status == 'active',
                          'badge-danger': pln.status == 'inactive' }"
                        >
                          {{pln.status}}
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
                                @click="setCurrent(pln); $bvModal.show('edit-plan')"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span @click="setPlanName(pln)">Edit Plan</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"

                                @click="getAllPackages(pln.id); $bvModal.show('show-packages')"
                              >
                                <i class="pe-7s-display1 icon-gradient bg-strong-bliss mr-2"></i>
                                <span @click="setPlanName(pln)">Manage Packages</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="pln.status == 'inactive'"
                                @click="changePlanStatus(pln, 'active')"
                              >
                                <i class="pe-7s-check icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Activate Plan</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="pln.status == 'active'"
                                @click="changePlanStatus(pln, 'inactive')"
                              >
                                <i class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"></i>
                                <span>Deactivate Plan</span>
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
            <!-- <div class="d-block text-right card-footer">
            <pagination :links="plans.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div> -->
          </div>
        </div>
      </div>
    </div>

    <!-- Create Plan Modal  -->
    <b-modal id="create-plan" hide-footer title="Add Plan">
      <create-plan :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Edit Plan modal  -->
    <b-modal id="edit-plan" hide-footer :title="'Update ' +  plan_name +' Plan'">
      <edit-plan :my_modal="this.$bvModal" :plan="current_plan" />
    </b-modal>

     <!-- Manage Package modal  -->
    <b-modal id="show-packages" size="xl" hide-footer :title="'Manage ' +  plan_name +'  Plan'">
      <VueElementLoading :active="PPloading" spinner="line-scale" color="var(--primary)" />
      <showPackages :my_modal="this.$bvModal" :packages="packages.data" :single_pack="single_pack" />
    </b-modal>

  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Plan/create.vue";
import edit from '@/components/Agent/Plan/edit.vue';
import showPackages from '@/components/Agent/Plan/show-packages.vue'
import {ToggleButton} from 'vue-js-toggle-button';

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
    VuePerfectScrollbar,
    Pagination,
    "create-plan":create,
    "edit-plan":edit,
    "font-awesome-icon": FontAwesomeIcon,
    showPackages,
    // Permission,
    Spinner,
    VueElementLoading,
    ToggleButton,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Plans Management"
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function() {
    // this.getAllPlan();
    this.lock_subscription();
    

  },
  props: {
    plans: {},
  },
  data: function() {
    return {
      loading: false,
      PPloading: false,
      heading: "Plan",
      subheading: "Manage all plans",
      icon: "pe-7s-plugin icon-gradient bg-tempting-azure",
      current_plan: null,
      filter: {},
      packages: {},
      plan_name:'',
      single_pack : '',
      search: '',
      lock_subscription_status:'',
      // lock_status:$page.auth.user.lock_subscription,
    };
  },

  methods: {
  ///// This method when triggered gets the data of the selected plan
    setCurrent(pln) {
      this.current_plan = pln;
    },
    // searchData() {
    //   this.filter.search = this.search
    //   this.getAllModules(this.filter)
    // },
     //function to bind the plan name to the modal title
    setPlanName(mode){
            this.plan_name=mode.name.charAt(0).toUpperCase()
             + mode.name.slice(1);

             this.single_pack = mode.id
    },

  ///// This method  passes the id and status to the plan controller to change the status of a plan
    changePlanStatus(pln, status) {
       this.$swal({
          icon:'warning',
          title: 'Change Plan Status',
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
                .get("/agent/plan/manage_status?id=" + pln.id + "&status=" + status)
                .catch(error => {
                this.$swal("Error", error, "error");
                this.errored = true;
                })
                .finally(() => {
                this.$inertia.visit("/agent/plan/", { preserveScroll: true });
                this.loading = false;
                });
                    this.$swal('Success', 'Operation Successful', 'success')
          } else {
                    this.$swal('Cancelled', 'Operation Canceled', 'info')
          }
        })
    },

     // Method to get packages
    getAllPackages(plan_id) {
      this.PPloading = true;
      this.packages = [];
      axios
        .get(this.$route("agent.plan.package_plan", plan_id))
        .then(res => {

          ////////return the packages with their relationships
            this.packages = res;
            ///for each to check through package
            res.data.forEach(pack=>{

                ///////foreach to check through modules
                pack.modules.forEach(plan => {

                    ////////check if module is assign to the selected paln
                    if(plan.plans.length == 0){
                      Object.assign(plan, {'ckmstatus': false})  
                      Object.assign(pack, {'ckpstatus': false})                    
                    }  else {                       
                      Object.assign(plan, {'ckmstatus': true})                                            
                    }  
                    
                    ///////check if all modules in the package is attached to the selected plan
                    if(pack.ckpstatus != false){
                      Object.assign(pack, {'ckpstatus': true}) 
                    }
                })                 
                                             
            })          
        })
        .catch(err => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.PPloading = false;
        });
    },

    lock_subscription(event){
      axios.post("/agent/plan/lock_subscription")
      .then((data) => {
          this.loading = false;
          this.lock_subscription_status = data.data.data.lock_subscription;
          console.log(this.lock_subscription_status);
          })
          .catch((err) => {
            // alert()
             this.loading = false;
          });
    },

     toggle_lock_subscription(event){
      console.log(event);
      axios.post("/agent/plan/toggle_lock_subscription", {value: event.value})
      .then(({ data }) => {
          this.loading = false;
          toastr["success"](this.getMessage("SuccessMessage"),"Success");
          // eventBus.$emit("setTemplate");
          })
          .catch((err) => {
             this.loading = false;
          //  swal("Error", this.getMessage("failedMessage"), "error");
          });
    },



  get_lock_subscription_status() {
      this.loading = true;
      axios
        .post("/agent/plan/get_lock_subscription_status")
        .then((res) => {
            this.lock_subscription_status = res.data;
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getlock(){
      this.loading = true;
      axios.post(this.$route("plan.get_the_lock"))
      .then((res) => {
          this.loading = false;
          toastr["success"](this.getMessage('SuccessMessage'), "Success");
      })
      .catch((err) => {
          swal("Error", this.getMessage('failedMessage'), "error");
          this.loading = false
      })
      .finally(() => {
          this.loading = false;
        });
 
    },
  }


};
</script>

<style scoped>
</style>
