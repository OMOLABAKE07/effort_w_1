<template>
    <div>
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Subject Bank
              </div>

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
                      @click="$bvModal.show('create-single-parent')"
                    >
                      <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                      <span>Add Subject</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Department</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>-- Choose --</option>
                      <option value="1">Science</option>
                      <option value="2">Technology</option>
                      <option value="2">Humanities</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Curriculum</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>-- Choose --</option>
                      <option value="1">Active Curriculum</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Category</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>-- Choose --</option>
                      <option value="1">General</option>
                      <option value="2">Trade</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Subject</span>
                    </div>
                      <input type="text" class="form-control"/>
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="10%">Subject Code</th>
                      <th width="16%">Subject</th>
                      <th width="16%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        1
                      </td>
                      <td>
                        ENG
                      </td>
                      <td>
                        English Studies
                      </td>
                      <td>
                        <div class="mb-2 mr-2 badge badge-pill badge-success">
                          Compulsory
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
                                @click="$bvModal.show('edit-parent')"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Edit Subject</span>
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
        <!-- </div> -->

        <!-- Add New Subject  -->
        <!-- <b-modal size="lg" id="create-single-parent" hide-footer title="Add New Parent">
          <create-single-parent :my_modal="this.$bvModal" />
        </b-modal> -->

        <!-- Edit Subject Details  -->
        <!-- <b-modal size="lg" id="edit-parent" hide-footer title="Edit Parent Details">
          <edit-parent :my_modal="this.$bvModal"/>
        </b-modal> -->
    </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
// import CreateSingleParent from '@/components/App/UsersManager/Partials/Create-single-parent';
// import CreateMultipleParent from '@/components/App/UsersManager/Partials/Create-multiple-parent';
// import EditParentDetails from '@/components/App/UsersManager/Partials/Edit-parent-details';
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
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    // "create-single-parent": CreateSingleParent,
    // "create-multiple-parent": CreateMultipleParent,
    // "edit-parent": EditParentDetails
  },
  metaInfo() {
    return {
      title: "Subject Bank"
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      search: ''
    }
  }
}
</script>



<style scoped>

</style>