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
                class="card-header-title font-size-lg text-capitalize font-weight-normal col-md-8"
              >
                <i
                  class="header-icon lnr-question-circle icon-gradient bg-amy-crisp"
                ></i>
                FAQ
              </div>

              <div class="btn-actions-pane-right text-capitalize mt-3 mb-3">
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
                      @click="$bvModal.show('create-faq')"
                    >
                      <i
                        class="pe-7s-plus icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New</span>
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
                      <th width="30%">Question</th>
                      <th width="30%">Answer</th>
                      <th width="20%">Link</th>
                      <th width="10%">Status</th>
                      <th width="7%">Action</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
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
    <b-modal id="create-faq" hide-footer title="Add Frequently Asked Questions">
      <create-faq :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Edit Plan modal  -->
    <b-modal
      id="edit-plan"
      hide-footer
      :title="'Update ' + plan_name + ' Plan'"
    >
      <edit-plan :my_modal="this.$bvModal" :plan="current_plan" />
    </b-modal>

    <!-- Manage Package modal  -->
    <!-- <b-modal
      id="show-packages"
      size="xl"
      hide-footer
      :title="'Manage ' + plan_name + '  Plan'"
    >
      <VueElementLoading
        :active="PPloading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <showPackages
        :my_modal="this.$bvModal"
        :packages="packages.data"
        :single_pack="single_pack"
      />
    </b-modal> -->
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/FrequentlyAskedQuestions/create.vue";
import edit from "@/components/Agent/Plan/edit.vue";
import showPackages from "@/components/Agent/Plan/show-packages.vue";
import { ToggleButton } from "vue-js-toggle-button";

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
    "create-faq": create,
    "edit-plan": edit,
    "font-awesome-icon": FontAwesomeIcon,
    showPackages,
    // Permission,
    Spinner,
    VueElementLoading,
    ToggleButton,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Plans Management",
    };
  },
  layout: (h, page) => h(Main, [page]),

  mounted: function () {
    // this.getAllPlan();
  },
  props: {
    plans: {},
  },
  data: function () {
    return {
      loading: false,
      PPloading: false,
      heading: "Frequently Asked Questions",
      subheading: "Manage all questions",
      icon: "pe-7s-plugin icon-gradient bg-tempting-azure",
      current_plan: null,
      filter: {},
      packages: {},
      plan_name: "",
      single_pack: "",
      search: "",
      lock_subscription_status: "",
      // lock_status:$page.auth.user.lock_subscription,
    };
  },

  methods: {},
};
</script>

<style scoped>
</style>
