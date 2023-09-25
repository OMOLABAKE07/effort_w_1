<template>
  <div>
    <VueElementLoading :active="SchLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="UpdateSubSchool" @keydown="form.onKeydown($event)">
      <div class="row mb-3">
        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.sub_sch_name"
              name="name"
              :class="{ 'is-invalid': form.errors.has('sub_sch_name') }"
              
            />
            <has-error :form="form" field="sub_sch_name"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Acronym</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.sub_sch_title"
              name="acronym"
              :class="{ 'is-invalid': form.errors.has('sub_sch_title') }"
              
            />
            <has-error :form="form" field="sub_sch_title"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Contact Email</span>
            </div>
            <input
              type="email"
              class="form-control"
              v-model="form.sub_sch_email"
              name="email"
              :class="{ 'is-invalid': form.errors.has('sub_sch_email') }"
              
            />
            <has-error :form="form" field="sub_sch_email"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Contact Phone</span>
            </div>
            <input
              type="text"
              class="form-control"
              placeholder="(+234)-801-2345-678"
              v-mask="'(+###)-###-####-###'"
              
              v-model="form.sub_sch_phone"
              name="phone"
              :class="{ 'is-invalid': form.errors.has('sub_sch_phone') }"
            />
            <has-error :form="form" field="sub_sch_phone"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Type</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.sub_sch_type"
              name="schooltype"
              :class="{ 'is-invalid': form.errors.has('sub_sch_type') }"
              disabled
            >
              <option value>-- choose --</option>
              <option value="1">Nursery & Primary</option>
              <option value="2">Secondary (JUNIOR)</option>
              <option value="3">Secondary (SENIOR)</option>
              <option value="4">Secondary (COMBINED)</option>
            </select>
            <has-error :form="form" field="sub_sch_type"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">State</span>
            </div>
            <select
              v-if="form.lgas == null"
              class="form-control custom-select"
              v-model="selected_state"
              @change="getLga(selected_state)"
              name="state"
              :class="{ 'is-invalid': form.errors.has('selected_state') }"
              
            >
              <option value>-- Choose --</option>
              <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
            </select>
            <select
              v-if="form.lgas != null"
              class="form-control custom-select"
              v-model="form.lgas.state_id"
              @change="getLga(form.lgas.state_id)"
              name="state"
              :class="{ 'is-invalid': form.errors.has('state') }"
              
            >
              <option value>-- Choose --</option>
              <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
            </select>
            <has-error :form="form" field="selected_state"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Lga</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.lga_id"
              name="lga"
              :class="{ 'is-invalid': form.errors.has('lga_id') }"
              
            >
              <option>-- Choose --</option>
              <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
            </select>
            <has-error :form="form" field="lga_id"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Address</span>
            </div>
            <textarea
              class="form-control"
              v-model="form.sub_sch_address"
              name="address"
              :class="{ 'is-invalid': form.errors.has('sub_sch_address') }"
              
            ></textarea>
            <has-error :form="form" field="sub_sch_address"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-3">
          <b-button variant="primary" type="submit" class="float-right">Save</b-button>
          <button
            type="button"
            v-show="schoolPage"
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
    currentsubsch: {},
    schoolPage: Boolean,
  },
  data: function () {
    return {
      form: new Form(this.currentsubsch),
      SchLoading: false,
      states: {},
      selected_state: "",
      lgas: {},
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("add-sub-school");
    },
    UpdateSubSchool() {
      this.SchLoading = true;
      this.form
        .post("/sub-school/update")
        .then(({ data }) => {
          this.SchLoading = false;
          if (this.schoolPage == true) {
            this.my_modal.hide("update-sub-school");
            this.$emit("subschoolUpdated");            
          }
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          eventBus.$emit("subschoolUpdatedGlobal");
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
          this.SchLoading = false;
        })
        .finally((res) => {
            
        });
    },
    getAllState() {
      this.SchLoading = true;
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.SchLoading = false;
        });
    },
    getLga(data) {
      this.SchLoading = true;
      axios
        .get(this.$route("app.lgas", data))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Local Govt. Data ", "error");
        })
        .finally(() => {
          this.SchLoading = false;
        });
    },
  },
  mounted() {
    this.getAllState();
    if (this.form.lgas != null) {
      this.getLga(this.form.lgas.state_id);
    }
  },
};
</script>

<style scoped>
</style>