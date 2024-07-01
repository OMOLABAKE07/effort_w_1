<template>
  <div class="text-right">
    <button type="submit" class="btn btn-lg btn-primary" v-if="submitLoading == true"><span><i
          class="fa fa-spinner fa-pulse fa-2x"></i></span></button>
    <button type="submit" class="btn-shadow btn-lg btn-primary" :disabled="$page.appform.stage4 == false"
      v-if="submitLoading == false" @click="submitForm()"> Submit Form</button>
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
    batch: {}
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  data() {
    return {
      submitLoading: false,
      prospective: {},
      form: {}
    }
  },
  methods: {
    submitForm() {
      this.submitLoading = true;
      this.form = new Form(this.prospective);
      axios
        .post("/admission/application/submit_appform?id=" + this.batch.batchid, this.form)
        .then(res => {
          eventBus.$emit("submitForm");
          toastr["success"](
            this.getMessage("formSubmitSuccess"),
            "Success"
          );
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");

        })
        .finally(() => {
          this.submitLoading = false;

        });
    },
    getProspective() {
      // this.AdmLoading = true;
      axios
        .get(this.$route("app.admission.application.prospective_details", this.batch.batchid))
        .then(res => {
          this.prospective = res.data;
        })
        .catch((err) => {

        })
        .finally(() => {
          // this.AdmLoading = false;
        });
    },
  },
  mounted: function () {
    this.getProspective();
    eventBus.$on('updateDetails', () => {
      this.getProspective();
    });
  },
};
</script>
<style scoped></style>