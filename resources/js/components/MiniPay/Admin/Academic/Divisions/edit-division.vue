<template>
  <div>
    <VueElementLoading :active="EDLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="UpdateDivision" @keydown="form.onKeydown($event)">
      <div class="row mb-3">
        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Division Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.div_name"
              name="div_name"
              :class="{ 'is-invalid': form.errors.has('div_name') }"
              required
            />
            <has-error :form="form" field="div_name"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Division Title</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.div_title"
              name="div_title"
              :class="{ 'is-invalid': form.errors.has('div_title') }"
              required
            />
            <has-error :form="form" field="div_title"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-3">
          <b-button variant="primary" type="submit" class="float-right">Save</b-button>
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
    currentdiv: {},
  },
  data: function () {
    return {
      form: new Form(this.currentdiv),
      EDLoading: false,
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("update-division");
    },
    UpdateDivision() {
      this.EDLoading = true;
      this.form
        .post(this.$route("academics.subschool.division.edit", this.currentdiv.id))
        .then(({ data }) => {
            this.EDLoading = false;
            this.closeMe();
            this.$emit("divivionUpdated");            
            toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
          this.EDLoading = false;
        })        
    },
  },
  mounted() {
   
  },
};
</script>

<style scoped>
</style>