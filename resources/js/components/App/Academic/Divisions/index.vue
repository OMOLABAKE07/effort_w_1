<template>
  <div class="main-card mb-3 card" v-if="userHasPermission('setup.academics.division.view')">
    <VueElementLoading :active="DLoading" spinner="line-scale" color="var(--primary)" />
    <div class="card-header">
      <i class="header-icon lnr-laptop-phone icon-gradient bg-primary"></i>
      Divisions Manager
    </div>
    <div class="card-body">
      <div class="row">
          
      </div>
      <table class="table table-sm table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th width="60%">Division Name</th>
            <th width="10%">Title</th>
            <th width="20%">Status</th>
            <th width="5%">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(div, index) in divisions" :key="div.id">
            <td>{{index + 1}}</td>
            <td>{{div.div_name}}</td>
            <td>{{div.div_title}}</td>
            <td>
              <div
                class="mb-2 mr-2 badge badge-pill badge-success"
                :class="{ 'badge-success': div.status == 'active',
                                        'badge-danger': div.status == 'inactive' }"
              >{{div.status}}</div>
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
                      @click="$bvModal.show('update-division'); SelectedDivision(div)"
                      v-if="userHasPermission('setup.academics.division.edit')"
                    >
                      <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                      <span>Edit Division</span>
                    </button>
                  </div>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item" v-if="div.status == 'inactive' && userHasPermission('setup.academics.division.status')" @click="changeDivisionStatus(div, 'active')">
                      <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                      <span>Activate</span>
                    </button>
                  </div>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item" v-if="div.status == 'active' && userHasPermission('setup.academics.division.status')" @click="changeDivisionStatus(div, 'inactive')">
                      <i class="pe-7s-switch icon-gradient bg-warning mr-2"></i>
                      <span>Deactivate</span>
                    </button>
                  </div>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item" @click="deleteDiv(div);" v-if="userHasPermission('setup.academics.division.delete')">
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
    <!-- edit division modal  here -->
    <b-modal id="update-division" hide-footer v-if="userHasPermission('setup.academics.division.edit')">
      <template v-slot:modal-title>
        Edit {{selected_division.div_name}}
        <b-badge href="#" variant="primary" id="edit-subschool" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'edit-subschool'"
        :placement="'right'"
        title="Edit Division"
        triggers="hover focus"
        :content="'Here, you can edit/rename already created division to your preference e.g Creche to Reception.'"
      ></b-popover>
      <EditDivison
        :my_modal="this.$bvModal"
        @divivionUpdated="getDivisions"
        :currentdiv="selected_division"
      />
    </b-modal>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import EditDivison from "@/components/App/Academic/Divisions/edit-division.vue";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    EditDivison,
  },
  props: {
    subschid: '',
    subschName: '',
  },
  data: () => ({  
    DLoading : false,
    selected_division: null,
    divisions: [],
  }),  
  methods: {
    getDivisions(){
        this.DLoading = true;
      axios
          .get(this.$route("academics.subschool.divisions", this.subschid))
          .then((res) => {
              this.divisions = res.data;           
          })
          .catch((err) => {
              swal("Error", err.response.data.message, "error");
          })
          .finally(() => {
              this.DLoading = false;
          });
    },
    // Method to chanege division status
    changeDivisionStatus(div, status) {
      this.$swal({
        icon: "warning",
        title: "Change Division Status",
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
          this.DLoading = true;
          axios
            .get(
              "/academics/subschool/division/manage_status?id=" + div.id + "&status=" + status
            )
            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getDivisions();
            })
            .catch((error) => {
              this.$swal("Error", this.getMessage("failedMessage"), "error");
              this.DLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    SelectedDivision(data){
        this.selected_division = data
    },    
    // Delete division
    deleteDiv(div) {
      this.$swal({
        icon: "warning",
        title: "Delete Division",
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
          this.DLoading = true;
          axios
            .post("/academics/subschool/division/delete/" + div.id)
            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getDivisions();
            })
            .catch((error) => {
              this.$swal("Error", error.response.data.error, "error");
              this.DLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted: function() {
    this.getDivisions();      
  }
};
</script>

<style scoped>
</style>