<template>
  <div class="main-card card">
    <VueElementLoading
      :active="editAppBatchLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="editAppBatch">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend" style="display:none">
                
                <span class="input-group-text">Batch ID</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.admission_batch_id"
                :class="{ 'is-invalid': form.errors.has('batchname') }"
                name="batchname"
                style="display:none"
              />
              <has-error :form="form" field="batchname"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                
                <span class="input-group-text">Batch Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.batchname"
                :class="{ 'is-invalid': form.errors.has('batchname') }"
                name="batchname"
                required
              />
              <has-error :form="form" field="batchname"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Admission</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.admission_id"
                :class="{ 'is-invalid': form.errors.has('admission_id') }" disabled
              >
                <option value="">-Choose-</option>
                <option :value="admission.id">{{admission.sesname + ' - ' + admission.prog_name}}</option>
              </select>
              <has-error :form="form" field="admission_id"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Enable Entrance Exam</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.use_assessment"
                :class="{ 'is-invalid': form.errors.has('use_assessment') }"
              >
                <option value="">-Choose-</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
              </select>
              <has-error :form="form" field="use_assessment"></has-error>
            </div>
            <p></p>
          </div>
          <div v-show="form.use_assessment=='yes'" class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Pass Mark / 100</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.assessment_passmark"
                :class="{ 'is-invalid': form.errors.has('assessment_passmark') }"
                name="batchName"
                v-mask="'#########'"
              />
              <has-error :form="form" field="assessment_passmark"></has-error>
            </div>
            <p></p>
          </div>
          <div v-show="form.require_payment=='best'" class="col-sm-12 mb-3 font-size-lg table-info">
            <span class="mr-3 ml-2">Application require payment?</span>
              <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" class="custom-control-input" v-model="form.require_payment" id="customRadio1" name="example1" value="yes">
                <label class="custom-control-label" for="customRadio1">Yes</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" class="custom-control-input" v-model="form.require_payment" id="customRadio2" name="example1" value="no">
                <label class="custom-control-label" for="customRadio2">No</label>
              </div>
              <has-error :form="form" field="entranceExam"></has-error>
            <p></p>
          </div>
          <div v-show="form.applicationAmount !=null" class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Application Fee Amount</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.applicationAmount"
                placeholder="(e.g. 5000)"
                :class="{ 'is-invalid': form.errors.has('appamount') }"
                v-mask="'###############'"
                name="appAmount"
              />
              <has-error :form="form" field="appamount"></has-error>
            </div>
            <p></p>
          </div>
          <div v-show="form.acceptanceAmount !=null " class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Acceptance Fee Amount</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.acceptanceAmount"
                placeholder="(e.g. 5000)"
                :class="{ 'is-invalid': form.errors.has('appAmount') }"
                v-mask="'###############'"
                name="appAmount"
              />
              <has-error :form="form" field="appAmount"></has-error>
            </div>
            <p></p>
          </div>
          <div v-show="form.require_payment=='best'" class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Acceptance Fee Amount</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.acceptanceAmount"
                placeholder="(e.g. 5000)"
                :class="{ 'is-invalid': form.errors.has('appAmount') }"
                v-mask="'###############'"
                name="appAmount"
              />
              <has-error :form="form" field="appAmount"></has-error>
            </div>
            <p></p>
          </div>
          <div v-show="form.require_payment=='best'" class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Late Registration Fee Amount</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.penalty_fee"
                placeholder="(e.g. 5000)"
                :class="{ 'is-invalid': form.errors.has('penalty_fee') }"
                v-mask="'###############'"
                name="penalty_fee"
              />
              <has-error :form="form" field="penalty_fee"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.adm_status"
                :class="{ 'is-invalid': form.errors.has('status') }"
              >
                <option value="">-Choose-</option>
                <option value="open">Open</option>
                <option value="close">Close</option>
              </select>
              <has-error :form="form" field="status"></has-error>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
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
  props: {
    my_modal: Object,
    admBatch:{},
    admission:{}
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Update Admission Batch details",
    };
  },
  data() {
    return {
      editAppBatchLoading: false,
      form: new Form(
        this.admBatch
      ),
    };
  },
  methods: {
    editAppBatch(){
      this.editAppBatchLoading = true;
      this.form
        .post("/admission/setup/update_admission_batch")
        .then(({ data }) => {
          this.editAppBatchLoading = false;
          this.$emit("app-batch-updated");
          toastr["success"](this.getMessage("editSuccess", ['Admission Batch details']), "success");
          this.closeMe();
        })
        .catch((err) => {
          this.editAppBatchLoading = false;
          this.$swal("Error", this.getMessage("editFailed", ['Admission Batch details']), "error");
        });
    },
    closeMe() {
      this.my_modal.hide("edit-application-batch");
    },
  },
  mounted: function () {
    
  },
};
</script>
<style scoped>
</style>