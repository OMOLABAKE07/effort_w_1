<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setConfigLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
      <table class="table table-sm table-bordered table-responsive-sm" v-if="config.length != 0">
        <thead>
         <tr>
           <th>#</th>
           <th>Config. Name</th>
           <th>Value</th>
           <th>Description</th>
           <th>Status</th>
           <th>Action</th>
         </tr>
        </thead>
        <tbody>
          <tr v-for="(cf,index) in config" :key="cf.id">
            <td>{{index+1}}</td>
            <td>{{cf.name}}</td>
            <td>{{cf.value}}</td>
            <td>{{cf.description}}</td>
            <td>
              <div
                  class="mb-2 mr-2 badge badge-pill badge-success"
                  :class="{'badge-success': cf.status == 'active',
                  'badge-danger': cf.status == 'inactive'}"
                >{{cf.status}}</div>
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
                        v-if="cf.status == 'inactive'"
                        @click="setConfig(cf, 'active')"
                      >
                        <i class="pe-7s-check icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Activate</span>
                      </button>
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        v-if="cf.status == 'active'"
                        @click="setConfig(cf, 'inactive')"
                      >
                        <i class="pe-7s-check icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Deactivate</span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>             
            </td>
          </tr>
        </tbody>
      </table>
      <div class="alert alert-warning" v-if="config.length == 0">
         <p>No configuration is set yet for this school, click the <b>Sync Configuration</b> button below to synchronize attendance configurations</p>
         <button class="btn btn-success" @click="syncConfig">Sync Configuration</button>
      </div>
  </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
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
    setConfig(config, status) {
      this.$swal({
        icon: "warning",
        title: "Change Attendance Type",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.setConfigLoading = true;
          axios
            .get(
              "/attendance/set_configuration?id=" +
                config.id +
                "&status=" +
                status
            )
            .then((response) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.setConfigLoading  = false;
              this.$emit("setConfig");
              this.closeMe();
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.setConfigLoading  = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    getConfig (){
      this.setConfigLoading = true;
        axios({
          method: 'get',
          url: this.$route("app.attendance.setup.config.all"),        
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
    syncConfig (){
      this.setConfigLoading = true;
        axios({
          method: 'get',
          url: this.$route("app.attendance.sync_configuration"),        
        })   
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.setConfigLoading  = false;
          this.$emit("setConfig");
          this.closeMe();
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch configuration data", "error");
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
    this.getConfig();
  },
};
</script>
<style scoped>
</style>