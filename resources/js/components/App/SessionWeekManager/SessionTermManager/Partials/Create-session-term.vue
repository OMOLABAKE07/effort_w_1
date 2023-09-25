<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createSessionTermLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createSessionTerm">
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
                <option value="">-- Select --</option>
                <option v-for="session in sessions" :key="session.id"
                  :value="session.id"
                >{{session.sesname}}</option>
              </select>
              <has-error :form="form" field="session_id"></has-error>
            </div>
            <p style="color:red">{{validationError('sess_name')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Term</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.term_id"
                :class="{ 'is-invalid': form.errors.has('term_id') }"
              >
                <option value="">-- Select --</option>
                <option v-for="ter in term.terms" :value="ter.id" :key="ter.id">{{ter.term_name}}</option>
              </select>
              <has-error :form="form" field="term_id"></has-error>
            </div>
            <p style="color:red">{{validationError('term_name')}}</p>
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
                <option value="">-- Select --</option>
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
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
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
    sessions: Array,
    term: Object,
    subschid: '',
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    toastr,
    
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Add Session/Term",
    };
  },
  data() {
    return {
      createSessionTermLoading: false,
      form: new Form({
        session_id: "",
        term_id: "",
        status: "",
        sub_school_id: this.subschid,
      }),
    };
  },
  methods: {
    createSessionTerm() {
      this.createSessionTermLoading = true;
      this.form
        .post("/sessionterm/create")
        .then(({ data }) => {
          this.createSessionTermLoading = false;
          // toastr["success"]("Session term created successfully",
          //   "Success"
          // );
          this.$swal(
            "Success",
            this.getMessage("createSuccess", ["Session-term"]),
            "Success"
          );
          this.closeMe();
          eventBus.$emit("sestermCreated");
        })
        .catch((err) => {
          this.createSessionTermLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Session-term"]),
            "error"
          );
          // console.log(err)
        });
    },
    closeMe() {
      this.my_modal.hide("create-session-term");
    },
  },
  mounted: function () {
  },
};
</script>
<style scoped>
</style>