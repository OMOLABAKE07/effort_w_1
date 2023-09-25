<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setPsyLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="UpdatePsychomotor">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Key</span>
              </div>
                <input type="text" class="form-control" v-model="form.name">
              <!-- <has-error :form="form" field="remark"></has-error> -->
            </div>
            <!-- <p style="color:red">{{validationError('remark')}}</p> -->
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
    psychomotor: Object,    
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },

  data() {
    return {
      form: new Form(this.psychomotor),
      setPsyLoading: false,
      sesterms: [], 
    };
  },
  methods: {
    UpdatePsychomotor() {
      this.setPsyLoading = true;
      this.form
        .post("/result/admin/update_psychomotor")
        .then(({ data }) => {
          this.setPsyLoading = false;
          toastr["success"](
            this.getMessage("editSuccess", ["Psychomotor Skill"]),
            "Success"
          );
          eventBus.$emit("psychomotorUpdated");
          this.closeMe();
        })
        .catch((err) => {
          this.setPsyLoading = false;
          this.$swal(
            "Error",
            this.getMessage("editFailed", ["Psychomotor Skill"]),
            "error"
          );
          // console.log(err)
        });
    },
    closeMe() {
      this.my_modal.hide("edit-psychomotor");
    },
  },
  mounted: function () {
     
  },
};
</script>
<style scoped>
</style>