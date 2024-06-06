<template>
  <div class="main-card mb-3 card" v-if="userHasPermission('setup.academics.school.view')">
    <VueElementLoading :active="SubSchLoading" spinner="line-scale" color="var(--primary)" />
    <div class="card-header">
      <i class="header-icon lnr-laptop-phone icon-gradient" style="background-color: #981d87;"></i>Sub-Schools Manager
      <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="$page.tenant.state != 27">
        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
          <span slot="button-content">
            <font-awesome-icon icon="th" />
          </span>
          <div>
            <button
              type="button"
              tabindex="0"
              class="dropdown-item"
              @click="$bvModal.show('add-sub-school')"
              v-if="userHasPermission('setup.academics.school.create')"
            >
              <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
              <span>Add New School</span>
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
      <table class="table table-sm table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th width="60%">School Name</th>
            <th width="20%">Type</th>
            <th width="10%">Status</th>
            <th width="5%">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(subsch, index) in filteredSubSchol" :key="subsch.id">
            <td>{{index + 1}}</td>
            <td>{{subsch.sub_sch_name}}</td>
            <td v-if="subsch.sub_sch_type == 1">Nursery & Primary</td>
            <td v-if="subsch.sub_sch_type == 2">Secondary (JUNIOR)</td>
            <td v-if="subsch.sub_sch_type == 3">Secondary (SENIOR)</td>
            <td v-if="subsch.sub_sch_type == 4">Secondary (COMBINED)</td>
            <td>
              <div
                class="mb-2 mr-2 badge badge-pill badge-primary"
                :class="{ 'badge-success': subsch.status == 'active', 'badge-danger':  subsch.status == 'inactive' }"
              >{{subsch.status}}</div>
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
                      @click="$bvModal.show('view-sub-school'); setCurrent(subsch);"
                    >
                      <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                      <span>View Information</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('update-sub-school'); setCurrent(subsch);"
                      v-if="userHasPermission('setup.academics.school.edit')"
                    >
                      <i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
                      <span>Edit Information</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('changeimage-sub-school'); setCurrent(subsch);"
                      v-if="userHasPermission('setup.academics.school.edit')"
                    >
                      <i class="pe-7s-airplay icon-gradient bg-primary mr-2"></i>
                      <span>Change Logo</span>
                    </button>
                  </div>
                  <!-- <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      v-if="subsch.status == 'inactive' && userHasPermission('setup.academics.school.status')"
                      @click="changeSubSchoolStatus(subsch, 'active')"
                    >
                      <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                      <span>Activate</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      v-if="subsch.status == 'active' && userHasPermission('setup.academics.school.status')"
                      @click="changeSubSchoolStatus(subsch, 'inactive')"
                    >
                      <i class="pe-7s-switch icon-gradient bg-love-kiss mr-2"></i>
                      <span>Deactivate</span>
                    </button>
                  </div> -->
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="deleteSub(subsch); setCurrent(subsch);"
                      v-if="userHasPermission('setup.academics.school.delete')"
                    >
                      <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                      <span>Delete</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="d-block text-right card-footer" style="color: #981d87;">
      <pagination :links="subschools.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
    </div>

    <!-- Create school modal  here -->
    <b-modal id="add-sub-school" hide-footer  v-if="userHasPermission('setup.academics.school.create')">
      <template v-slot:modal-title>
        Create New School
        <b-badge href="#" variant="info" id="create-subschool" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'create-subschool'"
        :placement="'right'"
        title="Create School"
        triggers="hover focus"
        :content="'Here, you can create sub school by filling your data appropriately then click on save button.'"
      ></b-popover>

      <AddSubSchool :my_modal="this.$bvModal" @subschoolCreated="getSubSch" />
    </b-modal>

    <!-- Create school modal  here -->
    <b-modal id="update-sub-school" hide-footer v-if="userHasPermission('setup.academics.school.edit')">
      <template v-slot:modal-title>
        Edit {{currentsubschName}}
        <b-badge href="#" variant="info" id="edit-subschool" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'edit-subschool'"
        :placement="'right'"
        title="Edit Sub School"
        triggers="hover focus"
        :content="'You can edit your sub-school information then click on save button to effect the change.'"
      ></b-popover>

      <EditSubSchool
        :my_modal="this.$bvModal"
        @subschoolUpdated="getSubSch"
        :currentsubsch="currentsubsch"
        :schoolPage="true"
      />
    </b-modal>

    <!-- view school modal  here -->
    <b-modal id="view-sub-school" hide-footer>
      <template v-slot:modal-title>
        {{currentsubschName}} Details
        <b-badge href="#" variant="info" id="view-subschool" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'view-subschool'"
        :placement="'right'"
        title="View Sub School"
        triggers="hover focus"
        :content="'Here you can view your sub-school information you filled earlier.'"
      ></b-popover>

      <ViewSubSchool :my_modal="this.$bvModal" :currentsubsch="currentsubsch" />
    </b-modal>

    <!-- Update school logo  here -->
    <b-modal id="changeimage-sub-school" hide-footer v-if="userHasPermission('setup.academics.school.edit')">
      <template v-slot:modal-title>
        Change {{currentsubschName}} Logo
        <b-badge href="#" variant="info" id="changeimage" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'changeimage'"
        :placement="'right'"
        title="Change Logo"
        triggers="hover focus"
        :content="'You can upload your sub-school logo to your own preference.'"
      ></b-popover>
      <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
      <ImageUpload :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)"></ImageUpload>
       <div class="d-block text-right card-footer">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe('upload-logo')"
        >Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
      </div>
    </b-modal>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import AddSubSchool from "./add-sub-school";
import EditSubSchool from "@/components/App/Academic/Sub-Schools/edit-sub-school";
import ViewSubSchool from "./view-sub-school";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import ImageUpload from "@/components/App/Setup/InstitutionSetup/ImageUpload.vue";
import toastr from "toastr";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    AddSubSchool,
    EditSubSchool,
    VueElementLoading,
    ViewSubSchool,
    pagination: Pagination,
    ImageUpload,
  },
  data: function () {
    return {
      SubSchLoading: false,
      picLoading: false,
      subschools: { data: [] },
      search: "",
      filter: {},
      currentsubsch: {},
      currentsubschName: "",
      formTitle: "Change School Logo ",
      imgType: "image/x-png,image/gif,image/jpeg",
      image: "",
      form: new Form({
        img: "",
        id: "",
        title: "",
      }),
    };
  },
  methods: {
    setCurrent(data) {
      this.currentsubsch = data;
      this.currentsubschName = data.sub_sch_name;
    },
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.currentsubsch.id;
      this.form.title = this.currentsubsch.sub_sch_title;
    },
    getNextPage(k) {
      this.getSubSch(this.filter, k);
    },
    searchData() {
      this.filter.search = this.search;
      this.getSubSch(this.filter);
    },

    getSubSch(filters = null, url = false) {
      let uri = url ? url : this.$route("app.sub-schools");
      this.SubSchLoading = true;
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.subschools = res.data;
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.SubSchLoading = false;
        });
    },

      ////////change Sub School Image
     changeImage() {
        this.picLoading = true;
        this.form
          .post("/sub-school/changeimage")
          .then(({ data }) => {
            this.getSubSch();
            this.picLoading = false;
             this.$bvModal.hide("changeimage-sub-school");
            toastr["success"](this.getMessage("SuccessMessage"), "Success");
          })
          .catch((err) => {
            this.picLoading = false;
            swal("Error", "Error", "error");
          });
      },

    // Method subSchool module status
    changeSubSchoolStatus(subsch, status) {
      this.$swal({
        icon: "warning",
        title: "Change School Status",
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
          this.SubSchLoading = true;
          axios
            .get(
              "/sub-school/manage_status?id=" + subsch.id + "&status=" + status
            )
            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getSubSch();
            })
            .catch((error) => {
              this.$swal("Error", this.getMessage("failedMessage"), "error");
              this.SubSchLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    // Delete subsch
    deleteSub(subsch) {
      this.$swal({
        icon: "warning",
        title: "Delete School",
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
          this.SubSchLoading = true;
          axios
            .post("/academics/sub-school/delete/" + subsch.id)
            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getSubSch();
            })
            .catch((error) => {
              this.$swal("Error", error.response.data.error, "error");
              this.SubSchLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    closeMe(param) {
      this.$bvModal.hide("upload-logo");
    },
  },

  mounted() {
    this.getSubSch();
  },

  computed: {
    filteredSubSchol: function () {
      return this.subschools.data.filter((subsch) => {
        return subsch.sub_sch_name
          .toLowerCase()
          .match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style scoped>
</style>
