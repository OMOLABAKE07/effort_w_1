<template>
  <div>
    <div class="main-card mb-3 mt-3 card shadow-none">
      <VueElementLoading :active="admLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage Admissions
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div v-if="userHasPermission('admission.manage_admission.create')">
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-admission')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Admission</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
          <div class="row mb-3">
            <div class="col-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Filter</span>
                </div>
                <select class="form-control custom-select" v-model="filter.sessId" @change="searchAdmission">
                  <option value="">-- Select Session -- </option>
                  <option v-for="s in sessions" :key="s.id" :value="s.id">
                    {{s.sesname}}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Programme Filter</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.prog_id" @change="searchAdmission">
                      <option value="">--Select Programme--</option>
                      <option v-for="program in programmes" :key="program.id" :value="program.id">
                          {{program.prog_name}}
                      </option>                  
                  </select>
                </div>
            </div>
          </div>
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
          <thead>
            <tr>
              <th>#</th>
              <th width="20%">Session</th>
              <th>Programme</th>
              <th width="10%">Status</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(adm, index) in allAdmissions.data" :key="adm.id" :id="'row'+index">
              <td>
                <span :id="'check'+index" style="display:none">👉 </span>{{index + 1}}
              </td>
              <td>{{adm.sesname}}</td>
              <td>{{adm.prog_name}}</td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill badge-success"
                  :class="{'badge-success': adm.status == 'active',
                  'badge-danger': adm.status == 'inactive'}"
                >{{adm.status}}</div>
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
                        @click="manageAdmBatch(adm); setSelected(index)"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Manage Admission Batches</span>
                      </button>
                    </div>
                    <div v-if="userHasPermission('admission.manage_admission.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('edit-admission');setCurrentAdmission(adm)"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Edit</span>
                      </button>
                    </div>
                    <div v-if="adm.status == 'inactive' && userHasPermission('admission.manage_admission.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAdmissionStatus(adm, 'active')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Activate</span>
                      </button>
                    </div>
                    <div v-if="adm.status == 'active' && userHasPermission('admission.manage_admission.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        v-if="userHasPermission('admission.manage_admission.edit')"
                        @click="changeAdmissionStatus(adm, 'inactive')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Deactivate</span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="alert alert-info text-center" v-if="allAdmissions.length == 0">
            <p>No record found!!!</p>
        </div>
      </div>
      <div class="card-footer">
        <pagination :links="allAdmissions.links" @fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>

    <!-- Create Admission Modal  -->
    <b-modal id="create-admission" v-if="userHasPermission('admission.manage_admission.create')" hide-footer>
        <template v-slot:modal-title>
          Set-up New Admission
          <b-badge href="#" variant="info" id="sessTermCreate" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'sessTermCreate'"
          :placement="'right'"
          title="Set-up New Admission"
          triggers="hover focus"
          :content="'Here allows you to setup a new session admission for programme categories and set the status as active.'"
        ></b-popover>
        <create-admission
          :my_modal="this.$bvModal"
          :sessions="sessions"
          :programmes="programmes"
          @admission-created="getAllAdmissions"
        />
    </b-modal>
    <!-- Edit Admission Modal  -->
    <b-modal id="edit-admission" v-if="userHasPermission('admission.manage_admission.edit')" hide-footer>
        <template v-slot:modal-title>
          Edit Admission Details
          <b-badge href="#" variant="info" id="editAdmission" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'editAdmission'"
          :placement="'right'"
          title="Edit Admission Details"
          triggers="hover focus"
          :content="'Here you can edit already created admission to your preference.'"
        ></b-popover>
        <edit-admission
          :my_modal="this.$bvModal"
          :session_all="sessions"
          :programmes="programmes"
          :current_admission="currentAdmission"
          @admission-updated="getAllAdmissions"
        />
    </b-modal>

  </div>
</template>
<script>
import Vue from "vue";
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
// import Pagination from "@/AppLayouts/Components/Pagination.vue";
import CreateAdmission from "@/components/App/Admission/Admin/Setup/Partials/create-admission";
import editAdmission from '@/components/App/Admission/Admin/Setup/Partials/edit-admission';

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
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    "create-admission": CreateAdmission,
    "edit-admission": editAdmission,
    Spinner,
    Pagination
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {},
  data (){
    return {
      admLoading: false,
      sessions: {},
      subschid: this.$cookies.get("current_sub_school"),
      programmes: {},
      allAdmissions: {},
      currentAdmission: {},
      filter:{
          sessId: '',                 //  variable to hold session Id
          prog_id:'',                 //  variabke to hold programme Id
      },
    }
  },

  methods: {
    //function to get all admissions
    getAllAdmissions(filters = null, url = false){
      this.admLoading = true;
      let uri = url ? url : this.$route("app.admission.setup.fetch_admissions");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.allAdmissions = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Admissions']), "error");
        })
        .finally(() => {
          this.admLoading = false;
        });
    },

    //  filter list of admissions
    searchAdmission(){
      this.getAllAdmissions(this.filter);
    },

    //  set current admission for editing
    setCurrentAdmission(data){
      this.currentAdmission = data;
    },
    
    //  function to get all programmes
    getAllProgrammes(){
        this.overviewLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data;         
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.overviewLoading = false;
            });
    },
    getAllSession() {
      axios
        .get(this.$route("app.sessions"))
        .then((res) => {
          this.sessions = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch all sessions", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    }, 
    getNextPage(k) {
      this.getAllAdmissions(k);  
    },
    
    //  function to change admission status
    changeAdmissionStatus(admission, status) {
      this.$swal({
        icon: "warning",
        title: "Change Admission Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.admLoading = true;
          axios
            .get(
              "/admission/setup/manage_admission_status?id=" +
                admission.id +
                "&status=" +
                status
            )
            .then((response) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getAllAdmissions();
              this.admLoading = false;
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.admLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },

    //  function to show admission batch component
    manageAdmBatch(data){
      window.localStorage.setItem("admission", JSON.stringify(data));
      eventBus.$emit('showAdmBatch', data)
    },

    setSelected(id){
      for (let i=0; i<this.allAdmissions.data.length; i++){
          let row = 'row'+i;
          let check = 'check'+i; 
          let sel_row = document.getElementById(row);
          let sel_check = document.getElementById(check);
          sel_row.classList.remove('selected-row');
          sel_check.style.display = 'none';  
      }

      let row = 'row'+id;
      let check = 'check'+id;
      let sel_row = document.getElementById(row);
      let sel_check = document.getElementById(check);
      sel_row.classList.add('selected-row');
      sel_check.style.display = 'inline';      
    },

    reloadData() {
      this.getAllSession();
      this.getAllProgrammes();
      this.getAllAdmissions(this.filter);
    },
    closeMe() {
      this.my_modal.hide("Create-admission");
    },
  },
  created: function () {
    this.reloadData() 
  },
  mounted(){
    window.localStorage.clear();
  }
};
</script>
<style scoped>
  .selected-row{
    background-color: rgb(181, 253, 223) !important;
  }
</style>