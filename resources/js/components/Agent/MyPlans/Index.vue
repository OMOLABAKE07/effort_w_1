<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Plans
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
                      <th width="10%">Display Name</th>
                      <th width="20%">Students Population Limit</th>
                      <th width="15%">Base Price (&#8358;)</th>
                      <th width="15%">Price (&#8358;)</th>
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
                        {{pln.display_name}}
                      </td>
                      <td>
                        {{pln.plan.data | getLimit}} Students
                      </td>
                      <td>
                        {{pln.plan.price | toNumber}}
                      </td>
                      <td>
                        {{pln.price | toNumber}}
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
                                <span @click="setPlanName(pln)">Edit Plan Details</span>
                              </button>

                              <button type="button" tabindex="0" class="dropdown-item" v-if="pln.status == 'inactive'" @click="changeAppointmentStatus(pln, 'active')">
                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                <span>Activate</span>
                              </button>

                              <button type="button" tabindex="0" class="dropdown-item" v-if="pln.status == 'active'" @click="changeAppointmentStatus(pln, 'inactive')">
                                <i class="pe-7s-switch icon-gradient bg-warning mr-2"></i>
                                <span>Deactivate</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="setCurrent(pln); $bvModal.show('view-plan')"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span @click="setPlanName(pln)">View Plan Details</span>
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



    <!-- Edit Plan modal  -->
    <b-modal id="edit-plan" hide-footer :title="'Update ' +  plan_name +' Details'">
      <edit-plan :my_modal="this.$bvModal" :plan="current_plan" />
    </b-modal>

     <!-- view modal  -->
    <b-modal id="view-plan" size="lg" hide-footer :title="'View ' +  plan_name +'  Details'">
      <VueElementLoading :active="PPloading" spinner="line-scale" color="var(--primary)" />
      <viewPlan :my_modal="this.$bvModal" :plans="current_plan"/>
    </b-modal>

  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import edit from '@/components/Agent/MyPlans/edit.vue';
import viewPlan from '@/components/Agent/MyPlans/view.vue'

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
    VuePerfectScrollbar,
    Pagination,
    "edit-plan":edit,
    "font-awesome-icon": FontAwesomeIcon,
    viewPlan,
    Spinner,
    VueElementLoading
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Plans Management"
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function() {
    // this.getAllPlan();
  },
  props: {
    plans: {},
  },

  data: function() {
    return {
      loading: false,
      PPloading: false,
      heading: "My Plans",
      subheading: "Manage all plans",
      icon: "pe-7s-plugin icon-gradient bg-tempting-azure",
      current_plan: null,
      filter: {},
      packages: {},
      plan_name:'',
      single_pack : '',
      search: ''
    };
  },
  filters: {
    toNumber(value) {
      return Number(value).toLocaleString();
    },
    getLimit(value) {
      var limit = JSON.parse(value);
      return limit.students_limit;
    },
  },
  methods: {
  ///// This method when triggered gets the data of the selected plan
    setCurrent(pln) {
      this.current_plan = pln;
    },

     //function to bind the plan name to the modal title
    setPlanName(mode){
            this.plan_name=mode.display_name.charAt(0).toUpperCase()
             + mode.name.slice(1);

             this.single_pack = mode.id
    },

  ///// This method  passes the id and status to the plan controller to change the status of a plan
    changeAppointmentStatus(pln, status) {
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
                .get("/agent/my_plan/manage_status?id=" + pln.id + "&status=" + status)
                .catch(error => {
                this.$swal("Error", error, "error");
                this.errored = true;
                })
                .finally(() => {
                this.$inertia.visit("/agent/my_plan/", { preserveScroll: true });
                this.loading = false;
                });
                    this.$swal('Success', 'Operation Successful', 'success')
          } else {
                    this.$swal('Cancelled', 'Operation Canceled', 'info')
          }
        })
    },


  }


};
</script>

<style scoped>
</style>
