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
                All Transfered Student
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
                      @click="$bvModal.show('create-term')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New Term</span>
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
                      <span class="input-group-text">Session/Term</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light">State</span>
                    </div>
                    <select
                      class="form-control text-center custom-select"
                      id="sel1"
                    >
                      <option class="text-dark text-center">
                        -- Select LGA --
                      </option>
                      <option>Abia</option>
                      <option>Adamawa</option>
                      <option>Akwa-ibom</option>
                      <option>Anambra</option>
                      <option>Bauchi</option>
                      <option>Benue</option>
                      <option>Bornu</option>
                      <option>Cross-river</option>
                      <option>Delta</option>
                      <option>Edo</option>
                      <option>Enugu</option>
                      <option selected>Ogun</option>
                      <option>Osun</option>
                      <option>Port-harcourt</option>
                      <option>Remo North</option>
                      <option>Sagamu</option>
                      <option>Imo</option>
                      <option>Kaduna</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light">Lga</span>
                    </div>
                    <select
                      class="form-control text-center custom-select"
                      id="sel1"
                    >
                      <option class="text-dark text-center">
                        -- Select LGA --
                      </option>
                      <option>Abeokuta North</option>
                      <option>Abeokuta South</option>
                      <option>Ado-Odo/Ota</option>
                      <option>Ewekoro</option>
                      <option>Ifo</option>
                      <option>Ijebu East</option>
                      <option>Ijebu North</option>
                      <option>Ijebu North East</option>
                      <option>Imeko Afon</option>
                      <option>Ipokia</option>
                      <option>Obafemi Owode</option>
                      <option>Odeda</option>
                      <option>Odogbolu</option>
                      <option>Ogun Waterside</option>
                      <option>Remo North</option>
                      <option>Sagamu</option>
                      <option>Yewa North</option>
                      <option>Yewa South</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light">School</span>
                    </div>
                    <select
                      class="form-control text-center custom-select"
                      id="sel1"
                    >
                      <option class="text-dark text-center">
                        -- Select School --
                      </option>
                      <option>Triumphant College</option>
                      <option>Adeola Odutola college</option>
                      <option>Royal King College</option>
                      <option>Hopewell Model College</option>
                      <option>Divine Int'l College</option>
                      <option>Ceasar College</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search School</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search Student</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <!-- <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" /> -->
                <div class="table-responsive">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <!-- table-responsive -->
                    <thead>
                      <tr>
                        <th>S/N</th>
                        <th>Name of student</th>
                        <th>Present class</th>
                        <th>Transferred from</th>
                        <th>Transferring to</th>
                        <th>Date of Transfer</th>
                        <th>Reason for transfer</th>
                        <th>Transfer Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>1</td>
                        <td>Dele Alli</td>
                        <td>JSS 3</td>
                        <td>Triumphant Model College</td>
                        <td>Hopewell Model Academy</td>
                        <td>26/04/2020</td>
                        <td>Change of environment</td>
                        <td>
                          <span class="badge badge-pill badge-warning"
                            >Pending</span
                          >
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
                              <!-- <div>
                                            <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="studentInfo"
                                            >
                                            <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                            <span>View Student Details</span>
                                            </button>
                                        </div>                          -->
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="studentApproved"
                                >
                                  <i
                                    class="pe-7s-check icon-gradient bg-success mr-2"
                                  ></i>
                                  <span>Approve Transfer</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="studentDecline"
                                >
                                  <i
                                    class="pe-7s-check icon-gradient bg-success mr-2"
                                  ></i>
                                  <span>Decline Transfer</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>2</td>
                        <td>Adeola Babtunde</td>
                        <td>JSS1</td>
                        <td>Adeola Odutola School</td>
                        <td>Divine Int'l School</td>
                        <td>22/03/2020</td>
                        <td>Needs a new challenge</td>
                        <td>
                          <span class="badge badge-pill badge-success"
                            >Approved</span
                          >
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
                              <!-- <div>
                                            <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="studentInfo"
                                            >
                                            <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                            <span>View Student Details</span>
                                            </button>
                                        </div>                          -->
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="studentApproved"
                                >
                                  <i
                                    class="pe-7s-check icon-gradient bg-success mr-2"
                                  ></i>
                                  <span>Approve Transfer</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="studentDecline"
                                >
                                  <i
                                    class="pe-7s-check icon-gradient bg-success mr-2"
                                  ></i>
                                  <span>Decline Transfer</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>3</td>
                        <td>Odutola Kuku</td>
                        <td>SSS1(Science)</td>
                        <td>Royal Kings College</td>
                        <td>Ceasar group of Schools</td>
                        <td>24/12/2020</td>
                        <td>School fees cost too high</td>
                        <td>
                          <span class="badge badge-pill badge-danger"
                            >Declined</span
                          >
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
                              <!-- <div>
                                            <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="studentInfo"
                                            >
                                            <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                            <span>View Student Details</span>
                                            </button>
                                        </div>                          -->
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="studentApproved"
                                >
                                  <i
                                    class="pe-7s-check icon-gradient bg-success mr-2"
                                  ></i>
                                  <span>Approve Transfer</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="studentDecline"
                                >
                                  <i
                                    class="pe-7s-check icon-gradient bg-success mr-2"
                                  ></i>
                                  <span>Decline Transfer</span>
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
              <pagination
                :links="terms.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Term/create.vue";
import edit from "@/components/Agent/Term/edit.vue";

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
    "create-term": create,
    "edit-term": edit,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Terms Management",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllTerms();
  },
  data: function () {
    return {
      loading: false,
      MPloading: false,
      heading: "Transfer",
      subheading: "This where to manage all Student Transfer Information",
      icon: "pe-7s-safe icon-gradient bg-tempting-azure",
      current_term: null,
      terms: { data: [] },
      search: "",
    };
  },
  methods: {
    // method to get all sessions
    getAllTerms(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.terms");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.terms = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchTermError"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllTerms(this.filter, k);
    },

    // Method to change session status
    changeTermStatus(term, status) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Change Term Status",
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
              "/agent/term/manage_status?id=" + term.id + "&status=" + status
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
    setCurrentTerm(term) {
      this.current_term = term;
    },
    studentInfo() {
      this.$swal({
        icon: "warning",
        title: "Approve Transfer",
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
          this.$swal("Success", "Operation Successful", "success");
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    studentApproved() {
      this.$swal({
        icon: "warning",
        title: "Approve Transfer",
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
          this.$swal("Success", "Operation Successful", "success");
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    studentDecline() {
      this.$swal({
        icon: "warning",
        title: "Decline Transfer",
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
          this.$swal("Success", "Operation Successful", "success");
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
  },
  computed: {
    filteredTerms: function () {
      return this.terms.data.filter((term) => {
        return term.term_name.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped>
</style>
