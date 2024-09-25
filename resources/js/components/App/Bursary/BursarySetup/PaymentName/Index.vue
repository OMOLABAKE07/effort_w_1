<template>
  <div>
    <div
      class="main-card mb-4 mt-4 card"
      v-if="userHasPermission('bursary.paymentname.view')"
    >
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header">
        <i class="header-icon pe-7s-ribbon icon-gradient bg-primary"></i>Payment
        Name &nbsp;
        <b-badge href="#" variant="primary" id="classManager" pill
          ><i class="fa fa-question" aria-hidden="true"></i
        ></b-badge>
        <b-popover
          :target="'classManager'"
          :placement="'right'"
          title="Payment Name"
          triggers="hover focus"
          :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'"
        >
        </b-popover>

        <div
          class="btn-actions-pane-right text-capitalize actions-icon-btn"
          v-if="userHasPermission('bursary.paymentname.create')"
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
                @click="$bvModal.show('add-paynamet')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add New Payment Name</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Name Filter</span>
              </div>
              <input
                type="text"
                v-model="search"
                v-on:keyup.enter="searchData"
                placeholder
                class="form-control"
              />
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12 table-responsive">
            <div
              v-if="filteredPayNames.length == 0"
              class="alert alert-info text-center"
            >
              <b>No Record</b>
            </div>
            <table
              class="table table-sm table-striped table-bordered table-hover"
              v-else
            >
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="15%">Name</th>
                  <th width="10%">Pay Option</th>
                  <th width="20%">Settlement Account</th>
                  <th width="15%">Fee Bearer</th>
                  <th width="30%">Modules</th>
                  <th width="10%">Status</th>
                  <th width="10%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(payname, index) in filteredPayNames"
                  :key="payname.id"
                >
                  <td>{{ index + 1 }}</td>
                  <td>{{ payname.name }}</td>
                  <td>
                    <div
                      class="mb-2 mr-2 badge badge-pill"
                      :class="{
                        'badge-success': payname.pay_option == 'COMPULSORY',
                        'badge-secondary': payname.pay_option == 'OPTIONAL',
                      }"
                    >
                      {{ payname.pay_option }}
                    </div>
                  </td>
                  <td>
                    {{ payname.bank_name }} <br />
                    {{ payname.account_number }} <br />
                    {{ payname.rev_code }}
                  </td>
                  <td>
                    <b-badge variant="secondary">{{
                      payname.fee_bearer
                    }}</b-badge>
                  </td>
                  <td v-if="payname.modules != null">
                    <div v-if="JSON.parse(payname.modules).length > 0">
                      <span
                        v-for="pac in JSON.parse(payname.modules)"
                        :key="pac.id"
                      >
                        <b-badge variant="secondary">{{
                          pac.pac_name
                        }}</b-badge>
                        &nbsp;
                      </span>
                    </div>
                    <div v-else>
                      <span>
                        <b-badge variant="info">None</b-badge> &nbsp;
                      </span>
                    </div>
                  </td>
                  <td v-else>
                    <span> <b-badge variant="info">None</b-badge> &nbsp; </span>
                  </td>
                  <td>
                    <div
                      class="mb-2 mr-2 badge badge-pill"
                      :class="{
                        'badge-success': payname.status == 'active',
                        'badge-danger': payname.status == 'inactive',
                      }"
                    >
                      {{ payname.status }}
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
                        <div
                          v-if="userHasPermission('bursary.paymentname.edit')"
                        >
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            v-if="payname.is_sys == 'NO'"
                            @click="
                              $bvModal.show('edit-payname');
                              setCurrent(payname);
                            "
                          >
                            <i
                              class="pe-7s-config icon-gradient bg-secondary mr-2"
                            ></i>
                            <span>Edit</span>
                          </button>
                        </div>
                        <div
                          v-if="
                            userHasPermission('bursary.paymentname.bankedit')
                          "
                        >
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                              $bvModal.show('edit-bank-details');
                              setCurrent(payname);
                            "
                          >
                            <i
                              class="pe-7s-shuffle icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>Edit Bank Details</span>
                          </button>
                        </div>
                        <div
                          v-if="userHasPermission('bursary.paymentname.status')"
                        >
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            v-if="payname.status == 'inactive'"
                            @click="changePayNameStatus(payname, 'active')"
                          >
                            <i
                              class="pe-7s-check icon-gradient bg-success mr-2"
                            ></i>
                            <span>Activate</span>
                          </button>
                        </div>
                        <div
                          v-if="userHasPermission('bursary.paymentname.status')"
                        >
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            v-if="payname.status == 'active'"
                            @click="changePayNameStatus(payname, 'inactive')"
                          >
                            <i
                              class="pe-7s-switch icon-gradient bg-love-kiss mr-2"
                            ></i>
                            <span>Deactivate</span>
                          </button>
                        </div>

                        <div
                          v-if="userHasPermission('bursary.paymentname.status')"
                        >
                          <div v-if="$page.auth.user.is_admin == 1">
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              v-if="
                                payname.status == 'active' &&
                                payname.old_revenue_code == null
                              "
                              @click="updateRevenueCode(payname)"
                            >
                              <i
                                class="pe-7s-switch icon-gradient bg-love-kiss mr-2"
                              ></i>
                              <span>Update Revenue Code</span>
                            </button>
                          </div>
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
          :links="paymentNames.links"
          v-on:fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>

    <!-- Create payname modal  here -->
    <b-modal
      id="add-paynamet"
      hide-footer
      v-if="userHasPermission('bursary.paymentname.create')"
    >
      <template v-slot:modal-title>
        Add New Payment Name
        <b-badge href="#" variant="primary" id="payname" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'payname'"
        :placement="'right'"
        title="Add Payment Name"
        triggers="hover focus"
        :content="'Here allows you to add various kind of your school payment name. e.g. Uniform Fee.'"
      ></b-popover>

      <AddPayName
        :my_modal="this.$bvModal"
        @paymentNameCreated="getPaymentNames"
      />
    </b-modal>

    <!-- Edit payname bank modal  here -->
    <b-modal
      id="edit-bank-details"
      hide-footer
      v-if="userHasPermission('bursary.paymentname.bankedit')"
    >
      <template v-slot:modal-title>
        Edit {{ currentPayname.name }} bank details
        <b-badge href="#" variant="primary" id="bankdetails" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'bankdetails'"
        :placement="'right'"
        title="bank details"
        triggers="hover focus"
        :content="'Here you can edit your bank details e.g bank name/account number.'"
      ></b-popover>

      <EditBankDetails
        :my_modal="this.$bvModal"
        :payname="currentPayname"
        @bankdetailsUpdated="getPaymentNames"
      />
    </b-modal>

    <!-- Edit payname bank modal  here -->
    <b-modal
      id="edit-payname"
      hide-footer
      v-if="userHasPermission('bursary.paymentname.edit')"
    >
      <template v-slot:modal-title>
        Edit {{ currentPayname.name }}
        <b-badge href="#" variant="info" id="editpayname" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'editpayname'"
        :placement="'right'"
        title="Edit Payment Name"
        triggers="hover focus"
        :content="'Here allows you to edit/rename your school payment name. e.g. uniform Fee to gown fee.'"
      ></b-popover>

      <EditPayname
        :my_modal="this.$bvModal"
        :payname="currentPayname"
        @paymentNameUpdated="getPaymentNames"
      />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
import AddPayName from "./AddPayName";
import EditBankDetails from "./EditBankDetails";
import EditPayname from "./EditPayname";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    AddPayName,
    pagination: Pagination,
    EditBankDetails,
    EditPayname,
  },
  data() {
    return {
      loading: false,
      paymentNames: { data: [] },
      search: "",
      filter: {},
      currentPayname: {},
    };
  },
  methods: {
    getPaymentNames(filters = null, url = false) {
      this.loading = true;
      this.$emit("loading", this.loading);
      let uri = url ? url : this.$route("bursary.payment-name.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.paymentNames = res.data;
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");
        })
        .finally((er) => {
          this.loading = false;
          this.$emit("loading", this.loading);
        });
    },
    setCurrent(data) {
      this.currentPayname = data;
    },
    searchData() {
      this.filter.search = this.search;
      this.getPaymentNames(this.filter);
    },
    getNextPage(k) {
      this.getPaymentNames(this.filter, k);
    },
    // Method Payment Name module status
    changePayNameStatus(payname, status) {
      this.$swal({
        icon: "warning",
        title: "Change Payment Name Status",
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
              "/bursary/payname/manage_status?id=" +
                payname.id +
                "&status=" +
                status
            )
            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getPaymentNames();
            })
            .catch((error) => {
              this.$swal("Error", this.getMessage("failedMessage"), "error");
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    updateRevenueCode(payname) {
      this.$swal({
        icon: "warning",
        title: "Update Revenue Code",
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
            .post("/bursary/payname/updateRevenueCode", { paydata: payname })
            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getPaymentNames();
            })
            .catch((error) => {
              this.$swal("Error", this.getMessage("failedMessage"), "error");
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted() {
    this.getPaymentNames();
  },
  computed: {
    filteredPayNames: function () {
      return this.paymentNames.data.filter((payname) => {
        return payname.name.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped>
</style>