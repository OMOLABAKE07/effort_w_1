<template>
    <div v-if="userHasPermission('setup.user_management.staff.view')">
        <div class="col-sm-12 mt-2">
          <stats :statistics="stats" :key="componentKey"/>
        </div>
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Staff
              </div>

              <div v-if="userHasPermission('setup.user_management.staff.create')" class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-single-staff')"
                    >
                      <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                      <span>Add Single Staff</span>
                    </button>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-multiple-staffs')"
                    >
                      <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                      <span>Add Multiple Staff</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <div v-if="duplicates.length" class="alert alert-danger alert-dismissible fade show">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  <strong>Note:</strong> The following staff you tried uploading already exists in the database
                  <ul class="mt-2">
                    <li v-for="staff_details in duplicates" :key="staff_details.id">
                      {{ staff_details.duplicate}}
                    </li>
                  </ul>
              </div>
              <div class="row mb-3">
                <div class="col-md-6 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search Filter</span>
                    </div>
                    <input type="text" @keyup.enter="searchData" v-model="search" class="form-control"
                      placeholder="Name, Staff ID, email or Phone Number" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="10%">Staff Id</th>
                      <th width="30%">Fullname</th>
                      <th width="20%">Email</th>
                      <th width="20%">Phone No.</th>
                      <th width="10%">Staff Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(staff, index) in  staffs.data" :key="staff.user_id">
                      <td>
                        {{index+1}}
                      </td>
                      <td>
                        {{staff.user_id == null ? '-' : staff.user_id}}
                      </td>
                      <td>
                        <div class="img float-left mr-3">
                          <a :href="staff.image" target="_blank"><img class="img-fluid rounded-circle" :src="staff.image" alt="Staff Image"></a>
                        </div>
                        <div class="float-left">{{staff.fullname}}</div>
                      </td>
                      <td>
                        {{staff.email == null ? '-' : staff.email}}
                      </td>
                      <td>
                        {{staff.phone == null ? '-' : staff.phone}}
                      </td>
                      <td>
                        <div class="badge badge-pill badge-alternate">
                          {{ staff.staff_status }}
                        </div>
                      </td>
                      <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div v-if="userHasPermission('setup.user_management.staff.edit')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="$bvModal.show('edit-staff'); setCurrentStaff(staff)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Edit Staff Details</span>
                              </button>
                            </div>
                            <div v-if="userHasPermission('setup.user_management.staff.view_details')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <inertia-link style="width: 100% !important"
                                  :href="'/app/profile/'+staff.id" class="profile"
                                >View Details</inertia-link>
                              </button>
                            </div>
                            <div v-if="userHasPermission('setup.user_management.staff.edit')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="$bvModal.show('change-staff-image');setCurrentStaff(staff)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Change Profile Picture</span>
                              </button>
                            </div>
                            <div v-if="userHasPermission('setup.user_management.password_reset')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="resetPassword(staff.id, staff.lname)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Reset Password</span>
                              </button>
                            </div>
                            <div v-if="userHasPermission('setup.user_management.staff.edit')">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="$bvModal.show('edit-parent'); setCurrentParent(parent)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Manage Roles</span>
                              </button>
                            </div>
                            <div v-if="userHasPermission('setup.user_management.staff.edit') && staff.parent_id == null">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="makeParent(staff)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Make Staff a Parent</span>
                              </button>
                            </div>
                            <div v-if="userHasPermission('setup.user_management.staff.edit') && staff.parent_id != null">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="removeParent(staff)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Remove Staff as Parent</span>
                              </button>
                            </div>

                            <div v-if="userHasPermission('setup.user_management.staff.edit') && staff.google2fa_enable ==='yes'">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="disable2fa(staff.id)"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Disable 2fa</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                    <tr v-if="staffs.data==''" class="text-center">
                      <td colspan="6" class="container px-5 pt-3 pb-1">
                        <div class="alert alert-info">
                          <h5>No Staff record uploaded yet. Click on the Add menu to start uploading</h5>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="text-right card-footer">
              <pagination :links="staffs.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        <!-- </div> -->

        <!-- Create Single Entry Modal  -->
        <b-modal v-if="userHasPermission('setup.user_management.staff.create')" size="lg" id="create-single-staff" hide-footer title="Add New Staff">
          <create-single-staff :my_modal="this.$bvModal" @staff-created="addCreated" :states="states" />
        </b-modal>

        <!-- Create Multiple Entry  -->
        <b-modal v-if="userHasPermission('setup.user_management.staff.create')" id="create-multiple-staffs" hide-footer>
          <template v-slot:modal-title>Add Multiple Staff <b-badge href="#" variant="info" id="multiStaff" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
            <b-popover :target="'multiStaff'"
                        :placement="'right'"
                        title="Add Multiple Staff Help"
                        triggers="hover focus"
                        :content="'Click on the download sample excel format in step1, fill in your staff details appropriately then upload.'">
            </b-popover>
          <create-multiple-staff @multiple-staff-created="showMultiple" :my_modal="this.$bvModal"/>
        </b-modal>

        <!-- Edit Staff Details  -->
        <b-modal v-if="userHasPermission('setup.user_management.staff.edit')" size="lg" id="edit-staff" hide-footer :title="'Edit '+ currentStaff.fullname + '\'s Details'">
          <edit-staff :my_modal="this.$bvModal" @staff-updated="addCreated" :current_staff="currentStaff" :states="states"/>
        </b-modal>


        <!-- Update user picture  here -->
        <b-modal v-if="userHasPermission('setup.user_management.staff.edit')" id="change-staff-image" hide-footer>
          <template v-slot:modal-title>
            Change {{currentStaff.fullname}}'s Picture
            <b-badge href="#" variant="info" id="changeimage" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'changeimage'"
            :placement="'right'"
            title="Change Logo"
            triggers="hover focus"
            :content="'Select your preference picture from your device then click on upload.'"
          ></b-popover>
          <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
          <ImageUpload :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)"></ImageUpload>
          <div class="d-block text-right card-footer">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe('change-staff-image')"
            >Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
          </div>
        </b-modal>
    </div>
</template>
<script>

import Pagination from "@/AppLayouts/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import CreateSingleStaff from '@/components/App/UsersManager/Staff/Create-single-staff';
import CreateMultipleStaff from '@/components/App/UsersManager/Staff/Create-multiple-staff';
import EditStaffDetails from '@/components/App/UsersManager/Staff/Edit-staff-details';
import Statistics from '@/components/App/UsersManager/Partials/Statistics';
import ImageUpload from '@/components/App/Academic/Schools/ImageUpload';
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
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "create-single-staff": CreateSingleStaff,
    "create-multiple-staff": CreateMultipleStaff,
    "edit-staff": EditStaffDetails,
    "stats": Statistics,
    ImageUpload
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Staff Management"
    };
  },
  created(){
    this.getAllStaffs();
    this.getAllState();
    this.getStaffStats();
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return { 
      loading: false,
      picLoading: false,
      search: '',
      staffs: {data:[]},
      currentStaff: {},
      filter: {},
      states: {},
      stats: [
        {heading: 'Total', user_type: 'Staffs', value: 0},
        {heading: 'Male', user_type: 'Staffs', value: 0},
        {heading: 'Female', user_type: 'Staffs', value: 0},
      ],
      componentKey: 0,
      formTitle: "Change Picture ",
      imgType: "image/x-png,image/gif,image/jpeg",
      image: "",
      form: new Form({
        img: "",
        id: "",
      }),
      duplicates:{},
      currentPg: false,
    }
  },
  methods: {
    //disable 2fa
    disable2fa(id){
      this.createStaffLoading = true;
      this.$swal({
        icon: "warning",
        title: "Disable 2fa",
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
              "/users/disable_2fa?id=" + id 
            )
            .then((res) => {
              this.$swal("Success", "2fa has been successfully disabled", "success");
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
          this.createStaffLoading = false;
        }
      });
    },
    searchData() {
      this.filter.search = this.search;
      this.getAllStaffs(this.filter);
    },
    getAllStaffs(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("users.staff");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.staffs = res.data;
            res.data.data.forEach(staff => {
              if(staff.mname == null){
                  Object.assign(staff, { fullname: staff.lname + '  ' + staff.fname   });
              }     else{
                  Object.assign(staff, { fullname: staff.lname + '  ' + staff.fname + '  ' + staff.mname   });
              }           
            });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Staff']), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllStaffs(this.filter, k);
      this.currentPg = k
    },
    setCurrentStaff(staff) {
      this.currentStaff = staff;
    },
    getAllState() {
        axios
            .get(this.$route("app.states"))
            .then((res) => {
            this.states = res.data;
            })
            .catch((err) => {
               
            })
            .finally(() => {
                this.createStaffLoading = false;
            });
    },
    addCreated(data){
      this.getAllStaffs(this.filter, this.currentPg);
      this.getStaffStats();
      this.componentKey += 1;
    },
    showMultiple(data){
      this.getAllStaffs();
      this.getStaffStats();
      this.componentKey += 1;
      if(data.data.length){
        this.duplicates = data.data.filter((element)=>{
          return element.duplicate
        });
      }
    },
    getStaffStats() {
        axios
            .get(this.$route("users.statistics"))
            .then((res) => {
              this.stats[0].value = res.data.data.staffs;
              this.stats[1].value = res.data.data.male_staffs;
              this.stats[2].value = res.data.data.female_staffs;
            })
            .catch((err) => {
                swal("Error", "Unable to fetch Users Statistics ", "error");
            })
            .finally(() => {
               
            });
    },
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.currentStaff.id;
    },
    resetPassword(id, surname){
      this.createStaffLoading = true;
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
            .get(
              "/users/password_reset?id=" +
                id +
                "&surname=" +
                surname
            )
            .then((res) => {
              this.$swal("Success", "Password has been successfully reset to your surname (in lowercase)", "success");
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
          this.createStaffLoading = false;
        }
      });
    },
    changeImage() {
      this.picLoading = true;
      this.form
        .post('/user/changeimage')
        .then(({ data }) => {
          this.getAllStaffs();
          this.picLoading = false;
            this.$bvModal.hide("change-staff-image");
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.picLoading = false;
          swal("Error", "Error", "error");
        });
    },
    makeParent(staff){
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Make " + staff.fullname + " a Parent?",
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
            .post(
              "/users/staff/make_parent", staff
            )
            .then((res) => {
              this.$swal("Success", "Staff has been made a Parent", "success");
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
    removeParent(staff){
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Remove " + staff.fullname + " as a Parent?",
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
            .post(
              "/users/staff/remove_parent", staff
            )
            .then((res) => {
              this.$swal("Success", "Staff has been removed as a Parent", "success");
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
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  mounted() {
  
  },
  computed:{
    filteredStaffs:function(){
      return this.staffs.data.filter((staff)=>{
        return  staff.fullname.toLowerCase().match(this.search.toLowerCase());
      });
    }
  } 
}
</script>



<style scoped>
  .profile{
    color: #16181b !important;
  }
  .profile:hover{
    text-decoration: none !important;
  }
  .img{
    width: 40px;
    height: 40px;
  }
</style>