<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setConfigLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="setConfig">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Config. Name</span>
              </div>
              <select
                class="custom-select form-control"
                v-model= "form.name"
                required
              >
                <option value="attendance_type">Attendance Type</option>
              </select>
              <!-- <has-error :form="form" field="session_id"></has-error> -->
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Value</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.value"
                @change="setDesc(form.value)"
              >
               <option value="simple">Simple</option>
               <option value="extended">Extended</option>
              </select>
              <!-- <has-error :form="form" field="prog_id"></has-error> -->
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Description</span>
              </div>
              <textarea name="" id=""  class="form-control" v-model="form.description" disabled></textarea>
              <!-- <has-error :form="form" field="status"></has-error> -->
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Done</button>
      </div>
    </form>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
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
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  data() {
    return {
      setConfigLoading: false,
      form: {},
      config:{}
    };
  },
  methods: {
    setDesc(val){
      if(val == 'simple') {
          this.form.description = 'Simple & easy to use; Take attendance for each student in real time';
      } 
      else if (val=='extended') {
         this.form.description = 'Allows you state reasons for each attendance taken';
      }
    },
    // function to create new admission
    setConfig(){
      this.setConfigLoading = true;
      this.form
        .post("/attendance/set_configuration")
        .then(({ data }) => {
          this.setConfigLoading = false;
          this.$emit("setConfig");
          toastr["success"](
            this.getMessage("SuccessMessage"),
            "success"
          );
          this.closeMe();
        })
        .catch((err) => {
          this.setConfigLoading = false;
          this.$swal(
            "Error",
            this.getMessage("failedMessage"),
            "error"
          );
        });
    },
    getConfig (){
      this.setConfigLoading = true;
        axios({
          method: 'get',
          url: this.$route("app.weekterm"),        
        })   
        .then((res) => {
          this.config = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch configuration data", "error");
        })
        .finally(() => {
          this.setConfigLoading = false;
        });
    },
  closeMe() {
      this.my_modal.hide("attendance-config");
    },
  },
  mounted: function () {
    
  },
};
</script>
<style scoped>
</style>