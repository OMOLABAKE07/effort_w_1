<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addPayCategory">
      <div class="row mb-3">
        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Vehicle</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.vehicle"
                :class="{ 'is-invalid': form.errors.has('vehicle') }"
                required
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="vehicle"></has-error>
            </div>
        </div>

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Route</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.route"
                :class="{ 'is-invalid': form.errors.has('route') }"
                required
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="route"></has-error>
            </div>
        </div>

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Batch</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.batch"
                :class="{ 'is-invalid': form.errors.has('batch') }"
                required
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="batch"></has-error>
            </div>
        </div>

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Driver</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.driver"
                :class="{ 'is-invalid': form.errors.has('driver') }"
                required
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="driver"></has-error>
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
  },
  data: function () {
    return {
      form: new Form({
        name: "",
        description: "",       
        status: "",     
      }),
      loading: false,
    };
  },

  methods: {
    //function to add pay category
    addPayCategory() {
            this.loading = true;
            this.form
                .post("/bursary/category/create")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("createSuccess", ["Pay Category"]),
                    "Success"
                );
                this.$emit("category-Created");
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
    closeMe() {
      this.my_modal.hide("add-pay-category");
    },
    },
  mounted() {

  },
  computed : {
        years () {
        const year = new Date().getFullYear()
        return Array.from({length: year - 1900}, (value, index) => 1901 + index)
        }
    }
};
</script>

<style scoped>
</style>