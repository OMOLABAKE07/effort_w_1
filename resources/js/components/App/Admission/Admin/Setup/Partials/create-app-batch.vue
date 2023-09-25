<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createAppBatchLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createAppBatch">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Batch Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.batchName"
                :class="{ 'is-invalid': form.errors.has('batchName') }"
                name="batchName"
                required
              />
              <has-error :form="form" field="batchName"></has-error>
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
                v-model="form.admissionId"
                :class="{ 'is-invalid': form.errors.has('admissionId') }"
              >
                <option value="">-Choose-</option>
                <option :value="admission.id">{{admission.sesname + ' - ' + admission.prog_name}}</option>
              </select>
              <has-error :form="form" field="admissionId"></has-error>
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
                v-model="form.entranceExam"
                :class="{ 'is-invalid': form.errors.has('entranceExam') }"
              >
              <option value="">-Choose-</option>
              <option value="yes">Yes</option>
              <option value="no">No</option>
              </select>
              <has-error :form="form" field="entranceExam"></has-error>
            </div>
            <p></p>
          </div>
          <div v-show="form.entranceExam=='yes'" class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Pass Mark / 100</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.passMark"
                :class="{ 'is-invalid': form.errors.has('passMark') }"
                name="batchName"
                v-mask="'#########'"
              />
              <has-error :form="form" field="passMark"></has-error>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12 mb-3 font-size-lg table-info">
            <span class="mr-3 ml-2">Application require payment?</span>
              <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" class="custom-control-input" v-model="form.payCondition" id="customRadio1" name="example1" value="yes">
                <label class="custom-control-label" for="customRadio1">Yes</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline mt-2">
                <input type="radio" class="custom-control-input" v-model="form.payCondition" id="customRadio2" name="example1" value="no">
                <label class="custom-control-label" for="customRadio2">No</label>
              </div>
              <has-error :form="form" field="payCondition"></has-error>
            <p></p>
          </div>
          <div v-show="form.payCondition=='yes'" class="col-sm-12">
            <div>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Application Fee Amount</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.appAmount"
                  placeholder="(e.g. 5000)"
                  :class="{ 'is-invalid': form.errors.has('appAmount') }"
                  v-mask="'###############'"
                  name="appAmount"
                />
                <has-error :form="form" field="appAmount"></has-error>
              </div>
              <p></p>
            </div>
              <div class="col-sm-12 mb-3 font-size-lg pb-1 table-info">
                <span class="mr-3 ml-2">Application require Acceptance Fee?</span>
                  <div class="custom-control custom-radio custom-control-inline mt-2">
                    <input type="radio" class="custom-control-input" v-model="form.payAcceptance" id="customRadio3" name="example2" value="yes">
                    <label class="custom-control-label" for="customRadio3">Yes</label>
                  </div>
                  <div class="custom-control custom-radio custom-control-inline mt-2">
                    <input type="radio" class="custom-control-input" v-model="form.payAcceptance" id="customRadio4" name="example2" value="no">
                    <label class="custom-control-label" for="customRadio4">No</label>
                  </div>
                  <has-error :form="form" field="entranceExam"></has-error>
                <p></p>
              </div>
              <div>
                <div class="input-group" v-show="form.payAcceptance=='yes'">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Acceptance Fee Amount</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.acceptanceAmount"
                    placeholder="(e.g. 5000)"
                    :class="{ 'is-invalid': form.errors.has('acceptanceAmount') }"
                    v-mask="'###############'"
                    name="acceptanceAmount"
                  />
                  <has-error :form="form" field="acceptanceAmount"></has-error>
                </div>
                <p></p>
              </div>
            <div v-show="1 == 2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Late Registration Fee Amount</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.penaltyAmount"
                  placeholder="(e.g. 5000)"
                  :class="{ 'is-invalid': form.errors.has('penaltyAmount') }"
                  v-mask="'###############'"
                  name="penaltyAmount"
                />
                <has-error :form="form" field="penaltyAmount"></has-error>
              </div>
              <p></p>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.status"
                :class="{ 'is-invalid': form.errors.has('status') }"
              >
                <option value="">-Choose-</option>
                <option value="open">Open</option>
                <option value="close">Closed</option>
              </select>
              <has-error :form="form" field="status"></has-error>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Create Admission Batch</button>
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
    admission:{},
    appAmount:''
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
      title: "EDUTAMS - Create Admission Batch",
    };
  },
  data() {
    return {
      createAppBatchLoading: false,
      form: new Form({
        batchName:'',
        admissionId:'',
        payCondition:'',
        status: "",
        entranceExam: '',
        appAmount:'',
        acceptanceAmount: '',
        passMark:'',
        penaltyAmount: 0,
        progName: this.admission.prog_name,
        sessionName: this.admission.sesname,
        progId: this.admission.prog_id,
        sessionId: this.admission.session_id,
        payAcceptance:''
      }),
    };
  },
  methods: {
    //function to create admission batch
    createAppBatch(){
      this.createAppBatchLoading = true;
      this.form
        .post("/admission/setup/create_admission_batch")
        .then(({ data }) => {
          this.createAppBatchLoading = false;
          this.$emit("app-batch-created");
          toastr["success"](
            this.getMessage("createSuccess", ["New Admission Batch"]),
            "success"
          );
          this.closeMe();
        })
        .catch((err) => {
          this.createAppBatchLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["New Admission Batch"]),
            "error"
          );
        });
    },
    closeMe() {
      this.my_modal.hide("create-application-batch");
    },
  },
  mounted: function () {
    this.form.appAmount = this.appAmount;
  },
};
</script>
<style scoped>
</style>