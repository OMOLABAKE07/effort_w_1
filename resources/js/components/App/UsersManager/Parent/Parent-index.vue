<template>
  <div v-if="userHasPermission('setup.user_management.parents.view')">
    <div class="col-sm-12 mt-2">
      <stats :statistics="stats" :key="componentKey" />
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Parents
        </div>

        <div v-if="userHasPermission('setup.user_management.parents.create')" class="btn-actions-pane-right text-capitalize actions-icon-btn">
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
                <span>Add Single Parent</span>
              </button>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-multiple-parents')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Multiple Parents</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div v-if="duplicates.length" class="alert alert-danger alert-dismissible fade show">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Note:</strong> The following Parent(s) you tried uploading already exists in the database
          <ul class="mt-2">
            <li
              v-for="parent_details in duplicates"
              :key="parent_details.id"
            >{{ parent_details.duplicate}}</li>
          </ul>
        </div>
        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input type="text" @keyup.enter="searchData" v-model="search" class="form-control" placeholder="Name, email or Phone Number"/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading
            :active="createParentLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="45%">Fullname</th>
                <th width="35%">Email</th>
                <th width="10%">Phone No.</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(parent, index) in parents.data" :key="parent.id">
                <td>{{index+1}}</td>
                <td>
                  <div class="img float-left mr-3">
                    <a :href="parent.image" target="_blank">
                      <img class="img-fluid rounded-circle" :src="parent.image" alt="Parent Image" />
                    </a>
                  </div>
                  <div class="float-left">{{parent.fullname}}</div>
                </td>
                <td>{{parent.email == null ? '-' : parent.email}}</td>
                <td>{{parent.phone}}</td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="userHasPermission('setup.user_management.parents.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-parent'); setCurrentParent(parent)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit Parent Details</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('setup.user_management.parents.view_details')">
                        <button type="button" tabindex="0" class="dropdown-item">
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <inertia-link
                            style="width: 100% !important"
                            :href="'/app/profile/'+parent.id"
                            class="profile"
                          >View Details</inertia-link>
                        </button>
                      </div>
                      <div v-if="userHasPermission('setup.user_management.parents.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-parent-image');setCurrentParent(parent)"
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
                          @click="resetPassword(parent.id, parent.lname)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Reset Password</span>
                        </button>
                      </div>
                      <!-- <div v-if="userHasPermission('setup.user_management.parents.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-parent'); setCurrentParent(parent)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Manage Roles</span>
                        </button>
                      </div>-->
                      <div v-if="userHasPermission('setup.user_management.parents.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-parent'); setCurrentParent(parent)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Send Message</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('setup.user_management.parents.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deleteParent(parent)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete Parent</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="parents.data==''" class="text-center">
                <td colspan="6" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Parent record uploaded yet. Click on the Add menu to start uploading</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="parents.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>
    <!-- </div> -->

    <!-- Create Single Entry Modal  -->
    <b-modal v-if="userHasPermission('setup.user_management.parents.create')" size="lg" id="create-single-parent" hide-footer title="Add New Parent">
      <create-single-parent
        :my_modal="this.$bvModal"
        :states="states"
        @parent-created="addCreated"
      />
    </b-modal>

    <!-- Create Multiple Entry  -->
    <b-modal v-if="userHasPermission('setup.user_management.parents.create')" id="create-multiple-parents" hide-footer>
      <template v-slot:modal-title>
        Add Multiple Parents
        <b-badge href="#" variant="primary" id="multiParent" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'multiParent'"
        :placement="'right'"
        title="Create Multiple Parent Help"
        triggers="hover focus"
        :content="'Click on the download sample excel format in step1, fill in your parent details appropriately then upload.'"
      ></b-popover>
      <create-multiple-parent @multiple-parents-created="showMultiple" :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Edit Parent Details  -->
    <b-modal v-if="userHasPermission('setup.user_management.parents.edit')"
      size="lg"
      id="edit-parent"
      hide-footer
      :title="'Edit '+ currentParent.fullname + '\'s Details'"
    >
      <edit-parent
        :my_modal="this.$bvModal"
        :states="states"
        @parent-updated="addCreated"
        :currentparent="currentParent"
      />
    </b-modal>

    <!-- Update user picture  here -->
    <b-modal v-if="userHasPermission('setup.user_management.parents.edit')" id="change-parent-image" hide-footer>
      <template v-slot:modal-title>
        Change {{currentParent.fullname}}'s Picture
        <b-badge href="#" variant="info" id="changeimage" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'changeimage'"
        :placement="'right'"
        title="Change Image"
        triggers="hover focus"
        :content="'Select your preference picture from your device then click on upload.'"
      ></b-popover>
      <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
      <ImageUpload :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)"></ImageUpload>
      <div class="d-block text-right card-footer">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe('change-parent-image')"
        >Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
      </div>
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
import CreateSingleParent from "@/components/App/UsersManager/Parent/Create-single-parent";
import CreateMultipleParent from "@/components/App/UsersManager/Parent/Create-multiple-parent";
import EditParentDetails from "@/components/App/UsersManager/Parent/Edit-parent-details";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import ImageUpload from "@/components/App/Academic/Schools/ImageUpload";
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
    "create-single-parent": CreateSingleParent,
    "create-multiple-parent": CreateMultipleParent,
    "edit-parent": EditParentDetails,
    stats: Statistics,
    ImageUpload,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Parents Management",
    };
  },
  created() {
    this.getAllParents(this.filter);
    this.getAllState();
    this.getParentsStats();
  },
  data() {
    return {
      createParentLoading: false,
      picLoading: false,
      search: "",
      states: {},
      parents: { data: [] },
      currentParent: {},
      filter: {},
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
      currentPg: false
    };
  },
  methods: {
    getAllState() {
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.createParentLoading = false;
        });
    },
    searchData() {
      this.filter.search = this.search;
      this.getAllParents(this.filter);
    },
    getAllParents(filters = null, url = false) {
      this.createParentLoading = true;
      let uri = url ? url : this.$route("users.parent");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.parents = res.data;
          res.data.data.forEach((parent) => {
            if (parent.mname == null) {
              Object.assign(parent, {
                fullname: parent.lname + "  " + parent.fname,
              });
            } else {
              Object.assign(parent, {
                fullname:
                  parent.lname + "  " + parent.fname + "  " + parent.mname,
              });
            }
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Parent"]), "error");
        })
        .finally(() => {
          this.createParentLoading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllParents(this.filter, k);
      this.currentPg = k
    },
    addCreated(data) {
      this.getAllParents(this.filter, this.currentPg);
      this.getParentsStats();
      this.componentKey += 1;
    },
    showMultiple(data){
      this.getAllParents(this.filter);
      this.getParentsStats();
      this.componentKey += 1;
      if(data.data.length){
        this.duplicates = data.data.filter((element)=>{
          return element.duplicate
        });
      }
    },
    setCurrentParent(parent) {
      this.currentParent = parent;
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
          this.createStaffLoading = false;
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
    deleteParent(rec) {
      this.createStaffLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Parent",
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
          axios.post('/users/parent/delete', {data:rec})
            .then(({ data }) => {
                this.editParentLoading = false;
                if(data[0]){
                    this.$swal("Error", data[0], "error");
                }else{
                  toastr["success"]("operation Successful", "success"); 
                }
                this.addCreated(rec)
                this.closeMe();
            })
            .catch((err) => {
                this.editParentLoading = false;
                this.$swal("Error", "Operation Failed", "error");
                console.log(err)
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.createStaffLoading = false;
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
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  computed: {
    filteredParents: function () {
      return this.parents.data.filter((parent) => {
        return parent.fullname.toLowerCase().match(this.search.toLowerCase());
      });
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