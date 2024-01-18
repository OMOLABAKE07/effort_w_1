<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createAdmissionLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createAdmission">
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
                @change="setSessName(form.session_id)"
                required
              >
                <option value="">-Choose-</option>
                <option v-for="sess in sessions" :key="sess.id"
                  :value="sess.id"
                >{{sess.sesname}}</option>
              </select>
              <has-error :form="form" field="session_id"></has-error>
            </div>
            <p style="color:red">{{validationError('sess_id')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Programme</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.programme_id"
                :class="{ 'is-invalid': form.errors.has('prog_id') }"
                @change="setProgName(form.prog_id)"
                required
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
                required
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
        <button type="submit" class="btn btn-primary btn-sm">Create Admission</button>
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
    sessions: {},
    programmes:{},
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
      title: "EDUTAMS - Add Session/Term",
    };
  },
  data() {
    return {
      createAdmissionLoading: false,
      form: new Form({
        session_id: "",                     //  variable to hold session ID
        status: "",                         //  variable to hold admission status
        programme_id: '',                        //  variable to hold the programme ID
        progName: '',                       //  variable to hold programme name
        sessionName: ''                     //  variable to hold session name
      }),
    };
  },
  methods: {
    // function to create new admission
    createAdmission(){
      this.createAdmissionLoading = true;
      this.form
        .post("/admission/setup/create_admission")
        .then(({ data }) => {
          this.createAdmissionLoading = false;
          this.$emit("admission-created", data);
          toastr["success"](
            this.getMessage("createSuccess", ["New Admission"]),
            "success"
          );
          this.closeMe();
        })
        .catch((err) => {
          this.createAdmissionLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["New Admission"]),
            "error"
          );
        });
    },
    setProgName(id){
        this.programmes.forEach(prog => {
            if (id == ''){
                this.form.progName = '';
            }
            if(prog.id == id){
                this.form.progName = prog.prog_code;
            }
        });
    },
    setSessName(id){
        this.sessions.forEach(sess => {
            if (id == ''){
                this.form.sessionName = '';
            }
            if(sess.id == id){
                this.form.sessionName = sess.sesname;
            }
        });
    },
    closeMe() {
      this.my_modal.hide("create-admission");
    },
  },
  mounted: function () {
    
  },
};
</script>
<style scoped>
</style>