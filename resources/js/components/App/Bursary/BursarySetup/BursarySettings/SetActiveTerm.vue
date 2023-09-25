<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="setActiveTerm" >
      <div class="row mb-3">

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Session & Term</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.value"
              name="ses_term"
              :class="{ 'is-invalid': form.errors.has('ses_term') }"              
            >
              <option value="">-- Select Session Term -- </option>
              <option v-for="st in sesterm" :key="st.id" :value="st.id">
                  {{st.session.sesname}} - {{st.term.term_name}}
              </option>
            </select>
            <has-error :form="form" field="ses_term"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-3">
          <b-button variant="primary" type="submit" class="float-right">Set</b-button>
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm float-right"
            @click="closeMe"
          >Cancel</button>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    VueElementLoading,
  },
  props: {
    my_modal: Object,
    payterm:Object,
  },
  data: function () {
    return {
      sesterm:{},
      loading: false,
      form: new Form(
        this.payterm,
      )
    };
  },

  methods: {
    setActiveTerm() {
      this.loading = true;
      this.form
          .post("/bursary/payment/term")
          .then(({ data }) => {
          this.loading = false;
          toastr["success"](
              this.getMessage("createSuccess", ["Payment Term"]),
              "Success"
          );
          this.$emit("pay-term");
          this.closeMe();
          })
          .catch((err) => {
          this.loading = false;
          this.$swal(
              "Error",
              err.response.data.message,
              "error"
          );
          // console.log(err)
          });
    },
    //function to get all session term
      getSessionTerm() {
      axios
        .get("/bursary/sessionterm")
        .then((st) => {
          this.sesterm = st.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch session-term", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("set-active-term");
    },       
  },
  mounted() {
      this.getSessionTerm();
  },
};
</script>

<style scoped>
</style>