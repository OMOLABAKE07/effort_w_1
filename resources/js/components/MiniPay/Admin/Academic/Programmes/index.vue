<template>
  <div class="main-card mb-3 card" v-if="userHasPermission('setup.academics.programme.view')">
    <VueElementLoading :active="PLoading" spinner="line-scale" color="var(--primary)" />
    <div class="card-header">
      <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
      Programme Manager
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
              @click="$bvModal.show('add-program')"
               v-if="userHasPermission('setup.academics.programme.create')"
            >
              <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
              <span>Add New Programme</span>
            </button>
          </div>
        </b-dropdown>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Division Filter</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="filter.division"
                @change="requery()"
              >
                <option value>-- Choose --</option>
                <option
                  v-for="div in divisions"
                  :key="div.id"
                  :value="div.id"
                >{{div.div_name}}</option>
              </select>
            </div>
          </div>
      </div>
      <table class="table table-sm table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th width="40%">Programme Name</th>
            <th width="40%">Classes</th>
            <th width="10%">Status</th>
            <th width="5%">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(prog, index) in programs" :key="prog.id">
            <td>{{index + 1}}</td>
            <td>{{prog.prog_name}}</td>
            <td>
                <small v-if="prog.classes.length == 0">
                    <b-badge  variant="danger">NO RECORD</b-badge> &nbsp;
                </small>
                <small v-for="cl in prog.classes" :key="cl.id" v-else>
                    <b-badge  variant="secondary">{{cl.class_name}}</b-badge> &nbsp;
                </small>
            </td>
            <td>
              <div
                class="mb-2 mr-2 badge badge-pill badge-success"
                :class="{ 'badge-success': prog.status == 'active',
                                        'badge-danger': prog.status == 'inactive' }"
              >{{prog.status}}</div>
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
                      @click="$bvModal.show('update-program'); SelectedProgram(prog)"
                      v-if="userHasPermission('setup.academics.programme.edit')"
                    >
                      <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                      <span>Edit Program</span>
                    </button>
                  </div> 
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('manage-program-class-m'); SelectedProgram(prog)"
                       v-if="userHasPermission('setup.academics.programme.manage')"
                    >
                      <i class="pe-7s-notebook icon-gradient bg-secondary mr-2"></i>
                      <span>Manage Classes</span>
                    </button>
                  </div> 
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item" v-if="prog.status == 'inactive' && userHasPermission('setup.academics.programme.status')" @click="changeProgramStatus(prog, 'active')">
                      <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                      <span>Activate</span>
                    </button>
                  </div>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item" v-if="prog.status == 'active' && userHasPermission('setup.academics.programme.status')" @click="changeProgramStatus(prog, 'inactive')">
                      <i class="pe-7s-switch icon-gradient bg-warning mr-2"></i>
                      <span>Deactivate</span>
                    </button>
                  </div>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item" @click="deleteProg(prog);" v-if="userHasPermission('setup.academics.programme.delete')">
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

    <!-- Edit program modal -->
    <b-modal id="update-program" hide-footer  v-if="userHasPermission('setup.academics.programme.edit')">
      <template v-slot:modal-title>
        Edit {{selected_program.prog_name}}
        <b-badge href="#" variant="primary" id="edit-subschool" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'edit-subschool'"
        :placement="'right'"
        title="Edit Programme"
        triggers="hover focus"
        :content="'Here, you can edit/rename already existing programme to your preference e.g Creche to Reception.'"
      ></b-popover>
      <EditProgram
        :my_modal="this.$bvModal"
        @programUpdated="getPrograms"
        :currentprog="selected_program"
        :subschid="subschid"
      />
    </b-modal>

    <!-- Add program modal -->
    <b-modal id="add-program" hide-footer  v-if="userHasPermission('setup.academics.programme.create')">
      <template v-slot:modal-title>
        Add New Program
        <b-badge href="#" variant="primary" id="add-proghelp" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'add-proghelp'"
        :placement="'right'"
        title="Add Programme"
        triggers="hover focus"
        :content="'Here, you can add programmes to your already created divisions’ e.g. senior secondary school (Humanities, Science and Business etc).'"
      ></b-popover>
      <AddProgram
        :my_modal="this.$bvModal"
        @programUpdated="getPrograms"
        :subschid="subschid"
      />
    </b-modal>

    <!-- Manage classes in modal -->
    <b-modal id="manage-program-class-m"  v-if="userHasPermission('setup.academics.programme.manage')">
      <template v-slot:modal-title>
       {{selected_program.prog_name}}       
      </template>
      <ManageProgramClasses
        :my_modal="this.$bvModal"
        @programUpdated="getPrograms"
        :subschid="subschid"
        :currentprog="selected_program"
      />
      <template v-slot:modal-footer="{ cancel }">
          <b-button size="sm" variant="secondary" @click="cancel()">
              Close
          </b-button>        
      </template>
    </b-modal>

  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import EditProgram from "@/components/App/Academic/Programmes/edit-program.vue";
import AddProgram from "@/components/App/Academic/Programmes/add-program.vue";
import ManageProgramClasses from "@/components/App/Academic/Programmes/manage-program-classes.vue";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    EditProgram,
    AddProgram,
    ManageProgramClasses,
  },
   props: {
    subschid: '',
    subschName: '',
  },
  data: () => ({  
    PLoading : false,
    selected_program: null,
    programs: [],
    divisions: [],
    filter: {},
  }),  
  methods: {
    getPrograms(filters = null){
        this.PLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid), {data: filters})
            .then((res) => {
                this.programs = res.data;           
            })
            .catch((err) => {
                swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
                this.PLoading = false;
            });
      },
      SelectedProgram(data){
        this.selected_program = data
      },
       requery() {
        this.getPrograms(this.filter);
      },
      getDivisions(){
          this.PLoading = true;
        axios
            .get(this.$route("academics.subschool.divisions", this.subschid))
            .then((res) => {
                this.divisions = res.data;           
            })
            .catch((err) => {
                swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
                this.PLoading = false;
            });
      },
       // Method to chanege Program status
        changeProgramStatus(prog, status) {
          this.$swal({
            icon: "warning",
            title: "Change Program Status",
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
                  "/academics/subschool/program/manage_status?id=" + prog.id + "&status=" + status
                )
                .then((data) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getPrograms();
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
        // Delete Program
        deleteProg(prog) {
          this.$swal({
            icon: "warning",
            title: "Delete Program",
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
                .post("/academics/subschool/program/delete/" + prog.id)
                .then((data) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getPrograms();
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
      this.getPrograms(); 
      this.getDivisions();
  }
};
</script>

<style scoped>
</style>