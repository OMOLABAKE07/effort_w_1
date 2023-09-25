<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Vendors
        </div>

        <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('finance.vendor.create')">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-vendor')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add New Vendor</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <!-- <div v-if="duplicates.length" class="alert alert-danger alert-dismissible fade show">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Note:</strong> The following Parent(s) you tried uploading already exists in the database
          <ul class="mt-2">
            <li
              v-for="parent_details in duplicates"
              :key="parent_details.id"
            >{{ parent_details.duplicate}}</li>
          </ul>
        </div> -->
        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input type="text" @keyup.enter="searchData" v-model="filter.search" class="form-control" placeholder="Name, Company Name or Phone Number"/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading
            :active="createVendorLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="5%">#</th>
                <th>Passport</th>
                <th width="25%">Fullname</th>
                <th width="20%">Company Name</th>
                <th width="10%">Phone No.</th>
                <th width="20%">Bank Account Details</th>
                <th width="10%">Account Type</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(vend, index) in vendors.data" :key="vend.id">
                <td>{{index+1}}</td>
                <td>
                  <div class="img float-left mr-3">
                    <a :href="vend.image" target="_blank"><img class="img-fluid rounded-circle" :src="vend.image" alt="Vendor Image"></a>
                  </div>
                </td>
                <td>
                  {{vend.fullname}}
                </td>
                <td>{{vend.org_name}}</td>
                <td>{{vend.phone}}</td>
                <td>
                    {{vend.bank_name}} <br>
                    {{vend.account_name}} <br>
                    {{vend.account_no}}
                </td>
                <td>
                    <div
                        class="mb-2 mr-2 badge badge-pill badge-success"
                        :class="{'badge-success': vend.account_type == 'savings',
                                                    'badge-info': vend.account_type == 'current' }"
                        >{{vend.account_type}}
                    </div>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="userHasPermission('finance.vendor.view')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-vendor'); setCurrentVendor(vend, 'View')"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>View Vendor Details</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('finance.vendor.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-vendor'); setCurrentVendor(vend, 'Edit')"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit Vendor Details</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('finance.vendor.view')">
                        <inertia-link
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          :href="'vendor/transactions/index/' + vend.id"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>View Transactions</span>
                        </inertia-link>
                      </div>
                      <div v-if="userHasPermission('finance.vendor.delete')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deleteVendor(vend)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete Vendor</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="vendors.data == ''" class="text-center">
                <td colspan="8" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Record Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="vendors.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>
    <!-- </div> -->

    <!-- Create New Vendor Modal  -->
    <b-modal size="lg" id="create-vendor" hide-footer title="Add New Vendor">
      <create-vendor
        :my_modal="this.$bvModal"
        @vendor-created="addCreated"
      />
    </b-modal>

    <!-- Edit Vendor Details  -->
    <b-modal
      size="lg"
      id="edit-vendor"
      hide-footer
      :title="modalName + ' ' + currentVendor.fullname + '\'s Details'"
    >
      <edit-vendor
        :my_modal="this.$bvModal"
        @vendor-updated="addCreated"
        :currentvendor="currentVendor"
        :modalname="modalName"
      />
    </b-modal>
  </div>
</template>
<script>
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import CreateVendor from './Create-vendor';
import EditVendor from './Edit-vendor';
//import ImageUpload from "@/components/App/Academic/Schools/ImageUpload";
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
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    stats: Statistics,
    "create-vendor": CreateVendor,
    "edit-vendor": EditVendor
    //ImageUpload,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Vendor Management",
    };
  },
  created() {
    this.getAllVendors();
  },
  data() {
    return {
      createVendorLoading: false,
      picLoading: false,
      vendors: {},
      states: {},
      filter: {
        search: "",
      },
      currentVendor: {},
      stats: [
        { heading: "Total", user_type: "Parents", value: 0 },
        { heading: "Male", user_type: "Parents", value: 0 },
        { heading: "Female", user_type: "Parents", value: 0 },
      ],
      componentKey: 0,
      formTitle: "Change Picture ",
      imgType: "image/x-png,image/gif,image/jpeg",
      image: "",
      form: new Form({
        img: "",
        id: "",
      }),
      duplicates: {},
      currentPg: false,
      modalName: ''
    };
  },
  methods: {
    getAllVendors(filters = null, url = false){
      this.createVendorLoading = true;
      let uri = url ? url : this.$route("vendor.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.vendors = res.data;
            res.data.data.forEach(vendor => {
              if(vendor.mname == null){
                  Object.assign(vendor, { fullname: vendor.lname + '  ' + vendor.fname   });
              }     else{
                  Object.assign(vendor, { fullname: vendor.lname + '  ' + vendor.fname + '  ' + vendor.mname   });
              }           
            });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['vendor']), "error");
        })
        .finally(() => {
          this.createVendorLoading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllVendors(this.filter, k);
      this.currentPg = k
    },
    searchData() {
      this.getAllVendors(this.filter);
    },
    addCreated(data) {
      this.getAllVendors(this.filter, this.currentPg);
    },
    setCurrentVendor(vendor, name) {
      this.currentVendor = vendor;
      this.modalName = name;
    },
    getParentsStats() {
      axios
        .get(this.$route("users.statistics"))
        .then((res) => {
          this.stats[0].value = res.data.data.parents;
          this.stats[1].value = res.data.data.male_parents;
          this.stats[2].value = res.data.data.female_parents;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Users Statistics ", "error");
        })
        .finally(() => {});
    },
    resetPassword(id, surname) {
      this.createvendorLoading = true;
      this.$swal({
        icon: "warning",
        title: "Reset Password",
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
            .get("/users/password_reset?id=" + id + "&surname=" + surname)
            .then(() => {
              this.$swal(
                "Success",
                "Password has been successfully reset to your surname (in lowercase)",
                "success"
              );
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
          this.createvendorLoading = false;
        }
      });
    },
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.currentParent.id;
    },
    changeImage() {
      this.picLoading = true;
      this.form
        .post("/user/changeimage")
        .then(({ data }) => {
          this.getAllParents();
          this.picLoading = false;
          this.$bvModal.hide("change-parent-image");
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.picLoading = false;
          swal("Error", "Error", "error");
        });
    },
    deleteVendor(rec) {
      this.createvendorLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Vendor",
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
          axios.post('/vendor/delete', rec)
            .then(({ data }) => {
                this.createVendorLoading = false;
                // if(data[0]){
                //     this.$swal("Error", data[0], "error");
                // }else{
                  toastr["success"]("operation Successful", "success"); 
                //}
                this.addCreated(rec)
                this.closeMe();
            })
            .catch((err) => {
                this.createVendorLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.createvendorLoading = false;
          }
      });
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
};
</script>

<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>