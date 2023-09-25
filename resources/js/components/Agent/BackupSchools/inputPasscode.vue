<template>
  <div class="main-card card">
    <form @submit.prevent="">
      <VueElementLoading
        :active="CreateLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Passcode</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="filter.passcode"
                required
              />
            </div>
            <p style="color: red" class="ml-2">
              {{ validationError("sess_name") }}
            </p>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button
          v-if="filter.passcode"
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe"
        >
          Cancel
        </button>
        <button
          v-if="filter.passcode"
          type="submit"
          @click="changeSessionStatus()"
          class="btn btn-primary btn-sm"
        >
          Continue
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
export default {
  props: {
    my_modal: Object,
    curr_bckup_sch: {},
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data: () => ({
    session_details: {
      name: "",
      status: "",
    },
    errors: null,
    CreateLoading: false,
    filter: {
      passcode: "",
    },
  }),

  methods: {
    // Method to change session status
    changeSessionStatus(session, status) {
      this.$swal({
        icon: "warning",
        title: "Restore School",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          (this.CreateLoading = true),
            axios
              .post("/agent/restore_backup", {
                bckup_id: this.curr_bckup_sch.id,
                passcode: this.filter.passcode,
              })
              .then((res) => {
                this.$swal("Success", res.data.message, "success");
                (this.CreateLoading = false), this.closeMe();
                this.$emit("tenant_restored");
              })
              .catch((error) => {
                this.$swal("Error", error.response.data.message, "error");
                this.loading = false;
                this.errored = true;
              });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("input-passcode");
    },
  },

  mounted: function () {
    console.log(this.curr_bckup_sch, 222);
  },
};
</script>

<style scoped>
</style>
