<template>
  <div class="main-card card shadow-none">
    <VueElementLoading
      :active="verifyLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
        <div class="col-sm-12">
          <form @submit.prevent="processParent">
            <div class="row">
              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Surname</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="parent.lname"
                    required
                  />
                  <b class="text-danger">*</b>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Firstname</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="parent.fname"
                    required
                  />
                  <b class="text-danger">*</b>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Middlename</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="parent.mname"
                  />
                </div>
              </div>

              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Phone</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="parent.phone"
                    placeholder="(e.g. 08051111111)"
                    v-mask="'###########'"
                    required
                  />
                  <b class="text-danger">*</b>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Email</span>
                  </div>
                  <input
                    type="email"
                    class="form-control"
                    v-model="parent.email"
                  />
                </div>
              </div>

              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Gender</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="parent.sex"
                    required
                  >
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                  <b class="text-danger">*</b>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Address</span>
                  </div>
                  <textarea
                    name=""
                    class="form-control"
                    v-model="parent.address"
                  ></textarea>
                </div>
              </div>
            </div>
            <div class="text-right">
              <button type="submit" class="btn-shadow btn-lg btn-primary">
                Save & Continue
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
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
    batchid: "",
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {};
  },
  data() {
    return {
      verifyLoading: false,
      parent: {},
      form: {},
    };
  },
  methods: {
    async processParent() {
      await this.parentDetailsByPhone();
      await this.$swal({
        icon: "warning",
        title: "Submit Details",
        html:
          "<b>Are you sure the following information supplied are correct?<br><b>Name: </b>" +
          this.parent.lname +
          " " +
          this.parent.fname +
          " " +
          this.parent.mname +
          "<br><b>Phone Number: </b>" +
          this.parent.phone,
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.verifyLoading = true;
          // console.log(this.parent);
          this.form = new Form(this.parent);
          this.$inertia
            .post("/admission/application/form/" + this.batchid, this.form)
            .finally(() => {
              this.verifyLoading = false;
              eventBus.$emit("verifyParent");
              toastr["success"](
                this.getMessage("processParentSuccess"),
                "Success"
              );
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.verifyLoading = false;
        }
      });
    },
    parentDetails() {
      axios
        .get(this.$route("admission.application.parent_details"))
        .then((res) => {
          this.parent = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    async parentDetailsByPhone() {
      await axios
        .post(this.$route("admission.application.verify_parent"), {
          phone: this.parent.phone,
        })
        .then((res) => {
          if (res.data) {
            this.parent = res.data;
          }
        })
        .catch((err) => {})
        .finally(() => {});
    },
  },
  created() {
    this.parentDetails();
  },
  mounted: function () {},
};
</script>
<style scoped>
</style>