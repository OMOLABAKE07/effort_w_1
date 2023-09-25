
<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addPayCategory">
      <div class="row mb-3">
        <div class="col-sm-6 mb-3">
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

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Model</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.model"
              name="model"
              :class="{ 'is-invalid': form.errors.has('model') }"
              required
            />
            <has-error :form="form" field="model"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Plate Number</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.plate_number"
              name="plate_number"
              :class="{ 'is-invalid': form.errors.has('plate_number') }"
              required
            />
            <has-error :form="form" field="plate_number"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Engine Number</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.engine_number"
              name="engine_number"
              :class="{ 'is-invalid': form.errors.has('engine_number') }"
              required
            />
            <has-error :form="form" field="engine_number"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Colour</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.colour"
              name="colour"
              :class="{ 'is-invalid': form.errors.has('colour') }"
              required
            />
            <has-error :form="form" field="colour"></has-error>
          </div>
        </div>

       <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Odometer</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.odometer"
              name="odometer"
              :class="{ 'is-invalid': form.errors.has('odometer') }"
              required
            />
            <has-error :form="form" field="odometer"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Tank Capacity</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.tank_capacity"
              name="tank_capacity"
              :class="{ 'is-invalid': form.errors.has('tank_capacity') }"
              required
            />
            <has-error :form="form" field="tank_capacity"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Fuel Type</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.fuel_type"
                :class="{ 'is-invalid': form.errors.has('fuel_type') }"
                required
                >
                <option>-Choose-</option>
                <option value="Petrol">Petrol</option>
                <option value="Deisel">Deisel</option>
                </select>
                <has-error :form="form" field="fuel_type"></has-error>
            </div>
        </div>

        <div class="col-sm-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Year</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.year"
                :class="{ 'is-invalid': form.errors.has('year') }"
                required
                >
                <option>-Choose-</option>
                <option v-for="year in years" :value="year" :key="year">{{year}}</option>
                </select>
                <has-error :form="form" field="year"></has-error>
            </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Policy Number</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.policy_number"
              name="policy_number"
              :class="{ 'is-invalid': form.errors.has('policy_number') }"
              required
            />
            <has-error :form="form" field="policy_number"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Chassis Nnumber</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.chassis_number"
              name="chassis_number"
              :class="{ 'is-invalid': form.errors.has('chassis_number') }"
              required
            />
            <has-error :form="form" field="chassis_number"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Vehicle Capacity</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.vehicle_capacity"
              name="vehicle_capacity"
              :class="{ 'is-invalid': form.errors.has('vehicle_capacity') }"
              required
            />
            <has-error :form="form" field="vehicle_capacity"></has-error>
          </div>
        </div>

        <div class="col-sm-6 mb-3">
           <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupFileAddon01">Images</span>
              </div>
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" :accept="'.jpg, .jpeg'">
                <label class="custom-file-label" for="inputGroupFile01"></label>
              </div>
            </div>
        </div>

        <div class="col-sm-6 mb-3">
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
        model: "",
        plate_number: "",
        engine_number: "",
        colour: "",
        odometer: "",
        fuel_type: "",
        year: "",
        policy_number: "",
        chassis_number: "",
        vehicle_capacity: "",
        images: "",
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