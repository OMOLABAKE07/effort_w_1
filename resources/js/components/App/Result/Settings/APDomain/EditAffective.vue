<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setAffectiveLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="UpdateAffective">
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
    affective: Object,    
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Set Grade",
    };
  },
  data() {
    return {
      form: new Form(this.affective),
      setAffectiveLoading: false,
      sesterms: [],
      
    };
  },
  methods: {
    UpdateAffective() {
      this.setAffectiveLoading = true;
      this.form
        .post("/result/admin/update_affective")
        .then(({ data }) => {
          this.setAffectiveLoading  = false;
          toastr["success"](
            this.getMessage("editSuccess", ["Affective Domain"]),
            "Success"
          );
          eventBus.$emit("affectiveUpdated");
          this.closeMe();
        })
        .catch((err) => {
          this.setAffectiveLoading  = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Affective Domain"]),
            "error"
          );
          // console.log(err)
        });
    },
    closeMe() {
      this.my_modal.hide("edit-affective");
    },
  },
  mounted: function () {
     
  },
};
</script>
<style scoped>
</style>