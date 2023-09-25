<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addPayCategory">
      <div class="row mb-3">
         <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">User</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.user_id"
                :class="{ 'is-invalid': form.errors.has('user_id') }"
                required
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="user_id"></has-error>
            </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">License Number</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.license_number"
              name="license_number"
              :class="{ 'is-invalid': form.errors.has('license_number') }"
              required
            />
            <has-error :form="form" field="license_number"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">License Class</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.license_class"
              name="license_class"
              :class="{ 'is-invalid': form.errors.has('license_class') }"
              required
            />
            <has-error :form="form" field="license_class"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">license Exp. Date</span>
            </div>
            <input
              type="date"
              class="form-control"
              v-model="form.license_exp_date"
              name="license_exp_date"
              :class="{ 'is-invalid': form.errors.has('license_exp_date') }"
              required
            />
            <has-error :form="form" field="license_exp_date"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Years Of Experience</span>
            </div>
             <select
                class="custom-select form-control"
                v-model="form.years_of_experience"
                :class="{ 'is-invalid': form.errors.has('years_of_experience') }"
                required
                >
                <option>-Choose-</option>
                <option value="3 Years">3 Years</option>
                <option value="4-5 Years">4-5 Years</option>
                <option value="6-7 Years">6-7 Years</option>
                </select>
                <has-error :form="form" field="years_of_experience"></has-error>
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
        user_id: "",
        license_number: "",
        license_class: "",
        license_exp_date: "",
        years_of_experience: "",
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