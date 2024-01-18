<template>
  <div class="main-card card">
    <VueElementLoading
      :active="editAdmissionLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="updateAdmission">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.session_id"
                :class="{ 'is-invalid': form.errors.has('session_id') }"
              >
                <option value="">-Choose-</option>
                <option v-for="sess in session_all" :key="sess.id"
                  :value="sess.id"
                >{{sess.sesname}}</option>
              </select>
              <has-error :form="form" field="session_id"></has-error>
            </div>
            <p style="color:red">{{validationError('sess_name')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Programme</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.prog_id"
                :class="{ 'is-invalid': form.errors.has('prog_id') }"
              >
                <option value="">-Choose-</option>
                <option v-for="prog in programmes" :key="prog.id"
                  :value="prog.id"
                >{{prog.prog_name}}</option>
              </select>
              <has-error :form="form" field="prog_id"></has-error>
            </div>
            <p style="color:red">{{validationError('sess_name')}}</p>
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
                <!-- <option value="">-Choose-</option> -->
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
              <has-error :form="form" field="status"></has-error>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Update Admission</button>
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
    session_all: {},
    programmes:{},
    term: Object,
    subschid: '',
    current_admission:{}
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
      title: "EDUTAMS -Update Admission",
    };
  },
  data() {
    return {
      editAdmissionLoading: false,
      form: new Form(
        this.current_admission
      ),
    };
  },
  methods: {
    updateAdmission(){
      this.editAdmissionLoading = true;
      this.form
        .post("/admission/setup/update_admission")
        .then(({ data }) => {
          this.editAdmissionLoading = false;
          this.$emit("admission-updated", data);
          toastr["success"](this.getMessage("editSuccess", ['Admission details']), "success");
          this.closeMe();
        })
        .catch((err) => {
          this.editAdmissionLoading = false;
          this.$swal("Error", this.getMessage("editFailed", ['Admission details']), "error");
        });
    },
    closeMe() {
      this.my_modal.hide("edit-admission");
    },
  },
  mounted: function () {
    
  },
};
</script>
<style scoped>
</style>