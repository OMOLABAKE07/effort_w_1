<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="row"></div>
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                <span v-if="subschools.data.length > 0"
                  >All Sub Schools in
                  <b>{{ subschools.data[0].school.sch_name }}</b></span
                >
              </div>
            </div>

            <div class="card-body">
              <VueElementLoading
                :active="SSLoading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <table
                class="table table-sm table-striped table-bordered table-hover"
                v-if="filteredSchools.length > 0"
              >
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Sub School Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Subscription Method</th>
                    <th scope="col">Amount Per User</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(ss, index) in filteredSchools" :key="ss.id">
                    <th scope="row">{{ index + 1 }}</th>
                    <td>{{ ss.sub_sch_name }}</td>
                    <td>{{ ss.sub_sch_email }}</td>
                    <td>{{ ss.subscription_method }}</td>
                    <td>{{ ss.subscription_amount == null ? '-' : ss.subscription_amount}}</td>
                    <td>
                      <div
                        class="mb-2 mr-2 badge badge-pill badge-success"
                        v-bind:class="{
                          'badge-success': ss.stage.status == 'live',
                          'badge-dark': ss.stage.status == 'preview',
                          'badge-info': ss.stage.status == 'pending',
                          'badge-danger': ss.stage.status == 'inactive',
                        }"
                      >
                        {{ ss.stage.status }}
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
                              v-if="agentHasPermission('add_tenant')"
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSubschool(ss);
                                  checkStage(ss);
                                  $bvModal.show('tenant-stage');
                                "
                              >
                                View School Stage
                              </button>
                            </li>

                            <li
                              class="nav-item"
                              v-if="
                                agentHasPermission('add_tenant') &&
                                ss.stage.status == 'pending'
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSubschool(ss);
                                  checkStage(ss);
                                  setToLive();
                                "
                              >
                                Set To Live
                              </button>
                            </li>

                            <li
                              class="nav-item"
                              v-if="agentHasPermission('add_tenant')"
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSubschool(ss);

                                  $bvModal.show('manage-subscription');
                                "
                              >
                                Manage Subscription
                              </button>
                            </li>

                            <li
                              class="nav-item"
                              v-if="agentHasPermission('add_tenant')"
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSubschool(ss);

                                  $bvModal.show('subscription-method');
                                "
                              >
                                Update Subscription Method
                              </button>
                            </li>
                          </ul>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
              <div class="alert alert-info" v-else>
                <h3><b>No school registered yet</b></h3>
              </div>
            </div>
            <div class="d-block text-right card-footer">
              <pagination
                :links="subschools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Details of tenant modal  -->
    <b-modal
      id="tenant-stage"
      size="lg"
      :title="current_ss.sub_sch_name + ' Stage'"
    >
      <previewSetup :my_modal="this.$bvModal" :tenant="false" />
      <template v-slot:modal-footer="{ cancel }">
        <b-button
          size="sm"
          variant="secondary"
          @click="
            cancel();
            unCheckStage();
          "
        >
          Close
        </b-button>
        <b-button
          size="sm"
          variant="primary"
          @click="setToLive()"
          v-if="current_ss.stage.status == 'pending'"
        >
          Set To Live
        </b-button>
      </template>
    </b-modal>
    <!-- End Details of tenant modal -->

    <!-- Manage subschool subscription  -->
    <b-modal
      id="manage-subscription"
      size="lg"
      :title="current_ss.sub_sch_name + ' Subscriptions'"
    >
      <manageSubscription
        :my_modal="this.$bvModal"
        :tenant="false"
        :subSchool="current_ss"
      />
    </b-modal>
    <!-- Manage subschool subscription -->

    <!-- Manage subschool subscription  -->
    <b-modal
      id="subscription-method"
      size="md"
      hide-footer
      :title="current_ss.sub_sch_name + ' Subscription Method'"
    >
      <subscription-method
        :my_modal="this.$bvModal"
        :tenant="false"
        :subSchool="current_ss"
        @method-updated="addUpdated"
      />
    </b-modal>
    <!-- Manage subschool subscription -->
  </div>
</template>

<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import previewSetup from "@/components/App/Setup/previewSetup.vue";
import manageSubscription from "@/components/Agent/Subscription/ManageSubscription/manage-subscription.vue";
import subscriptionMethod from '@/components/Agent/Subscription/ManageSubscription/subscription-method';
import VueElementLoading from "vue-element-loading";
import PageTitle from "@/AppLayouts/Components/PageTitle";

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
    previewSetup,
    manageSubscription,
    Pagination,
    VueElementLoading,
    PageTitle,
    "subscription-method": subscriptionMethod
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Sub-Schools",
    };
  },
  layout: (h, page) => h(Main, [page]),

  props: {
    sch_title: "",
  },

  data: function () {
    return {
      heading: "List of Schools",
      subheading: "Manage all schools in the institution",
      icon: "vsm-icon pe-7s-display2",
      subschools: { data: [] },
      search: "",
      current_ss: "",
      SSLoading: false,
    };
  },
  methods: {
    getNextPage(k) {
      this.getSubschools(this.sch_title, k);
    },
    setToLive() {
      this.$swal({
        icon: "info",
        title: "Set to live",
        text: "Are you sure you?",
        type: "info",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#6c757d",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.SCLoading = true;
          this.SSLoading = true;
          axios
            .post("/sub-school/live", { id: this.current_ss.id })
            .then(({ data }) => {
              swal("Success", this.getMessage("SuccessMessage"), "success");
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
            })
            .catch((err) => {
              this.SCLoading = false;
              this.SSLoading = false;
              swal("Error", this.getMessage("failedMessage"), "error");
            });
        } else {
          this.$swal("Canceled", "Operation Canceled", "info");
        }
      });
    },
    setCurrentSubschool(subschool) {
      this.current_ss = subschool;
    },
    addUpdated(){
      this.getSubschools(this.sch_title);
    },
    checkStage(ss) {
      this.$cookies.set("school_title", this.sch_title);
      this.$cookies.set("current_sub_school", ss.id);
    },
    unCheckStage() {
      this.$cookies.remove("current_sub_school");
      this.$cookies.remove("school_title");
    },
    getSubschools(id, url = false) {
      this.SSLoading = true;
      let uri = url ? url : "/agent/tenant/all/sub-schools/" + id;
      axios
        .get(uri)
        .then((res) => {
          this.subschools = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.SSLoading = false;
        });
    },
  },
  mounted: function () {
    this.getSubschools(this.sch_title);
  },
  //function to filter the schools by name
  computed: {
    filteredSchools: function () {
      return this.subschools.data.filter((ss) => {
        return ss.sub_sch_name.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped>
</style>
