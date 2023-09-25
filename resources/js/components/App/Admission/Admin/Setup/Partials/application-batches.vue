<template>
  <div>
    <div class="main-card mb-3 mt-3 card shadow-none">
      <VueElementLoading :active="ApplLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-header-tab card-header">
        <div v-if="admission == ''" class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage Admission Batches
        </div>
        <div v-else class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage Admission Batches for {{admission.sesname + ' - ' + admission.prog_name}}
        </div>
        <div v-show="admission !=''" class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('admission.manage_admission_batch.create')">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-application-batch')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Admission Batch</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
          <!-- <div class="row mb-3">
            <div class="col-12  col-md-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Filter</span>
                </div>
                  <select class="form-control custom-select" v-model="filter.sessId" @change="searchBatches">
                    <option value="">-- Select Session -- </option>
                    <option v-for="s in all_sessions" :key="s.id" :value="s.id">
                      {{s.sesname}}
                    </option>
                  </select>
                </div>
              </div>
               <div class="col-12  col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Programme Filter</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.prog_id" @change="searchBatches">
                      <option value="">--Select Programme--</option>
                      <option v-for="program in programmes" :key="program.id" :value="program.id">
                          {{program.prog_name}}
                      </option>
                  </select>
                </div>
              </div>
          </div>-->
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="(admission != '') && (allAdmBatches.length != 0)">
          <thead>
            <tr>
              <th width="3%">#</th>
              <th width="18%">Batch Name</th>
              <!-- <th>Session</th> -->
              <th>Entrance Exam</th>
              <th>Require Payment</th>
              <th>App. Instruction</th>
              <th>Admission Letter</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(adm_batch, i) in allAdmBatches" :key="adm_batch.i">
              <td>{{i +1}}</td>
              <td>{{adm_batch.batchname}}</td>
              <!-- <td>2019/2020</td> -->
              <td>
                <inertia-link v-if="(adm_batch.use_assessment == 'yes')&&(adm_batch.assessment_id == null)"
                  :href="$route('app.admission.setup',{id: adm_batch.id})"
                  class="mb-2 mr-2 badge badge-pill badge-warning p-2 exam"
                >Set e-Exam</inertia-link>
                <div v-else
                  class="mb-2 mr-2 badge badge-pill badge-success"
                  :class="{'badge-success': adm_batch.use_assessment == 'yes',
                  'badge-danger': adm_batch.use_assessment == 'no'}"
                >{{adm_batch.use_assessment}}</div>
              </td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill badge-success"
                  :class="{'badge-success': adm_batch.require_payment == 'yes',
                  'badge-danger': adm_batch.require_payment == 'no'}"
                >{{adm_batch.require_payment}}
                </div>
                <div v-if = "(adm_batch.require_payment == 'yes') && (adm_batch.applicationAmount != null)"
                  class="mb-2 mr-2 badge badge-pill badge-success"
                >Application Fee ₦{{adm_batch.applicationAmount}}
                </div>
                <div v-if = "(adm_batch.require_payment == 'yes') && (adm_batch.acceptanceAmount != null)"
                  class="mb-2 mr-2 badge badge-pill badge-success"
                >Acceptance Fee ₦{{adm_batch.acceptanceAmount}}</div>
              </td>
              <td>
                 <inertia-link
                  :href="'/admission/setup/admission_docs_view/app-instruction/'+adm_batch.admission_batch_id" class="btn btn-sm btn-info mr-1"
                  >
                  <i class="fa fa-eye"></i></inertia-link>
                <inertia-link
                  :href="'/admission/setup/admission_editor/app-instruction/'+adm_batch.admission_batch_id" class="btn btn-sm btn-alternate"
                >
                <i class="fa fa-edit"></i></inertia-link>
              </td>
              <td>
                 <inertia-link
                  :href="'/admission/setup/admission_docs_view/admission-letter/'+adm_batch.admission_batch_id" class="btn btn-sm btn-info mr-1"
                  >
                  <i class="fa fa-eye"></i></inertia-link>
                <inertia-link
                  :href="'/admission/setup/admission_editor/admission-letter/'+adm_batch.admission_batch_id" class="btn btn-sm btn-alternate"
                >
                <i class="fa fa-edit"></i></inertia-link>
              </td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill badge-success"
                  :class="{'badge-success': adm_batch.adm_status == 'open',
                  'badge-danger': adm_batch.adm_status == 'close'}"
                >{{adm_batch.adm_status}}</div>
              </td>
              <td>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                  <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                    <span slot="button-content">
                      <font-awesome-icon icon="th" />
                    </span>
                    <div v-if="adm_batch.status == 'open' && userHasPermission('admission.manage_admission_batch.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAppStatus(adm_batch, 'close')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Close Application</span>
                      </button>
                    </div>
                    <div v-if="adm_batch.status == 'close' && userHasPermission('admission.manage_admission_batch.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAppStatus(adm_batch, 'open')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Re-open Application</span>
                      </button>
                    </div>
                    <div v-if="userHasPermission('admission.manage_admission_batch.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('edit-application-batch');setCurrentAdmBatch(adm_batch)"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Edit</span>
                      </button>
                    </div>
                    <div v-if="userHasPermission('admission.manage_admission_batch.edit')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('edit-application-batch')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Manage e-Exam</span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="alert alert-info text-center"  v-if="admission == ''">
            <h5>Select an admission to manage the application batches attached to it</h5>
        </div>
        <div class="alert alert-info text-center"  v-if="(admission != '')&&(allAdmBatches.length == 0)">
            <h5>You are yet to set an application batch for this admission</h5>
        </div>
      </div>
      <!-- <div class="card-footer">
        <pagination :links="sesterm.links" @fetchDataFrom="getNextPage($event)"></pagination>
     </div> -->
    </div>

    <!-- Create Application Batch Modal  -->
    <b-modal id="create-application-batch" v-if="userHasPermission('admission.manage_admission_batch.create')" hide-footer>
        <template v-slot:modal-title>
          Set-up New Admission Batch
          <b-badge href="#" variant="info" id="appBatchCreate" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'appbatchCreate'"
          :placement="'right'"
          title="Create App. Batch Help"
          triggers="hover focus"
          :content="'Here, you can setup new addmission batches of your preference.'"
        ></b-popover>
        <create-app-batch
          :my_modal="this.$bvModal"
          :admission="admission"
          @app-batch-created="showUpdated"
          :appAmount="appAmount"
        />
    </b-modal>

    <!-- Edit Application Batch Modal  -->
    <b-modal id="edit-application-batch" v-if="userHasPermission('admission.manage_admission_batch.edit')" hide-footer>
        <template v-slot:modal-title>
          Update Admission Batch details
          <b-badge href="#" variant="info" id="appBatchEdit" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'appbatchEdit'"
          :placement="'right'"
          title="Edit App. Batch Help"
          triggers="hover focus"
          :content="'Here, you can edit already created admission batches then click on update.'"
        ></b-popover>
        <edit-app-batch
          :my_modal="this.$bvModal"
          :admBatch="currentAdmBatch"
          :admission="admission"
          @app-batch-updated="reloadData"
        />
    </b-modal>

  </div>
</template>
<script>
import Vue from "vue";
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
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
import createAppBatch from '@/components/App/Admission/Admin/Setup/Partials/create-app-batch';
import editAppBatch from '@/components/App/Admission/Admin/Setup/Partials/edit-app-batch'

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    "create-app-batch": createAppBatch,
    "edit-app-batch": editAppBatch,
    Spinner,
    // Pagination
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {},
  data(){
    return {
      ApplLoading: false,
      sessions: {},
      terms: {},
      all_sessions: {},
      sesterm: {},
      ses: {},
      admission: '',
      allAdmBatches: {},
      currentAdmBatch: {},
      appAmount: ''
    }
  },

  methods: {
    //  function to get Admission Batches
    getAdmBatches(data){
      this.ApplLoading = true
      this.admission = data
      let url = this.$route("app.admission.setup.fetch_admission_batches");
      axios
        .post(url, { admId: data.id })
        .then((res) => {
          this.allAdmBatches = res.data;
          if(this.allAdmBatches.length > 0){
            this.appAmount = this.allAdmBatches[0].appamount
          }else{
            this.appAmount = '';
          }
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Admission Batch']), "error");
        })
        .finally(() => {
          this.ApplLoading = false;
        });
    },

    //  function to set current admission atch
    setCurrentAdmBatch(batch){
      this.currentAdmBatch = batch
    },

    //  function to set admission variable to data from edit admission batch event
    showUpdated(data){
      this.reloadData();
    },
    // searchBatches() {
    //   this.getSessionTerm(this.filter);
    // },
    // getAllSession() {
    //   axios
    //     .get(this.$route("app.sessions"))
    //     .then((res) => {
    //       this.all_sessions = res.data;
    //     })
    //     .catch((err) => {
    //       swal("Error", "Unable to fetch all sessions", "error");
    //     })
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },
    getNextPage(k) {
      this.getSessionTerm(k);

    },
    closeMe() {
      this.my_modal.hide("Create-session-term");
    },
    changeAppStatus(data, status) {
      this.$swal({
        icon: "warning",
        title: "Change Admission Batch Status",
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
          this.ApplLoading = true;
          axios
            .get(
              "/admission/setup/manage_admission_batch_status?id=" +
                data.id +
                "&status=" +
                status
            )
            .then((response) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getAdmBatches(response.data[0]);
              this.ApplLoading = false;
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.ApplLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    reloadData() {
      //this.getAllProgrammes();
      //this.getAllSession();
      let admission = JSON.parse(window.localStorage.getItem('admission'));
      if(admission != null){
        this.getAdmBatches(admission);
      }
    },
  },
  created: function () {
    this.reloadData()
    eventBus.$on('showAdmBatch', (data)=>{
        this.getAdmBatches(data);
    });
  },
};
</script>
<style scoped>
  .exam{
    position: relative;
    animation-name: example;
    animation-duration: 1s;
    animation-iteration-count: infinite;
    animation-direction: alternate;
  }
  @keyframes example {
    0%   {left:0px}
    50%  {left:12px}
    100% {left:0px}
  }
</style>>
