<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="editCategory">
      <div class="row mb-3">
        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.name"
              name="name"
              :class="{ 'is-invalid': form.errors.has('name') }"
              required
            />
            <has-error :form="form" field="name"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Description</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.description"
              name="description"
              :class="{ 'is-invalid': form.errors.has('description') }"
              required
            />
            <has-error :form="form" field="description"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.status"
                :class="{ 'is-invalid': form.errors.has('status') }"
                required
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="status"></has-error>
            </div>
        </div>

        <div class="col-md-12 mb-3">
          <b-button variant="primary" type="submit" class="float-right">Save</b-button>
          <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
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
    category: Object,
  },
  data: function () {
    return {
      form: new Form(
          this.category,
      ),
      loading: false,
    };
  },

  methods: {
    //function to edit pay category
    editCategory() {
            this.loading = true;
            this.form
                .post("/bursary/category/edit")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("editSuccess", ["Pay Category"]),
                    "Success"
                );
                this.$emit("category-Edited");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    err.response.data.message,
                    "error"
                );
                console.log(err)
                });
    },
    closeMe() {
      this.my_modal.hide("edit-category");
    },
    },
  mounted() {

  },
};
</script>

<style scoped>
</style>