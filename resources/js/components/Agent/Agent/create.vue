<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createAgent">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Organization Name</span>
              </div>
              <input type="text" class="form-control" v-model="form.org_name" required 
                :class="{ 'is-invalid': form.errors.has('org_name') }" name="org_name"
              />
              <has-error :form="form" field="org_name"></has-error>
            </div>
            <p style="color:red">{{validationError('org_name')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Organization Title</span>
              </div>
              <input type="text" class="form-control" v-model="form.org_title" required 
              :class="{ 'is-invalid': form.errors.has('org_title') }" name="org_title"
              />
              <has-error :form="form" field="org_title"></has-error>
            </div>
            <p style="color:red">{{validationError('org_title')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Agent Name</span>
              </div>
              <input type="text" class="form-control" v-model="form.name" required 
              :class="{ 'is-invalid': form.errors.has('name') }" name="name"
              />
              <has-error :form="form" field="name"></has-error>
            </div>
            <p style="color:red">{{validationError('name')}}</p>
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Agent Email</span>
              </div>
              <input type="email" class="form-control" v-model="form.email" required 
              :class="{ 'is-invalid': form.errors.has('email') }" name="email"
              />
              <has-error :form="form" field="email"></has-error>
            </div>
            <p style="color:red">{{validationError('email')}}</p>
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Agent Phone</span>
              </div>
              <input
                type="text"
                class="form-control"
                placeholder="(+234)-801-2345-678"
                v-mask="'(+###)-###-####-###'"
                v-model="form.phone"
                required
                :class="{ 'is-invalid': form.errors.has('phone') }" name="phone"
              />
              <has-error :form="form" field="phone"></has-error>
            </div>
            <p style="color:red">{{validationError('phone')}}</p>
          </div>

          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Contact Address</span>
              </div>
              <textarea class="form-control" v-model="form.address" required
              :class="{ 'is-invalid': form.errors.has('address') }" name="address"
              ></textarea>
              <has-error :form="form" field="address"></has-error>
            </div>
            <p style="color:red">{{validationError('address')}}</p>
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">State Filter</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.state"
                @change="getLga()"
              >
                <option value>-- Choose --</option>
                <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
              </select>
            </div>
            <p style="color:red">{{validationError('address')}}</p>
          </div>

          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getLgaLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Lga</span>
              </div>
              <select class="form-control custom-select" v-model="form.lga_id">
                <option>-- Choose --</option>
                <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
              </select>
            </div>
            <p style="color:red">{{validationError('lga_id')}}</p>
          </div>
          <div class="col-sm-12">
            <CustomColorPicker
              v-on:selectedTenantColorSide="getSelectedColorSide($event)"
              v-on:selectedTenantColorHead="getSelectedColorHead($event)"
              v-on:selectedTenantColorBody="getSelectedColorBody($event)"
            />
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>

<script>
import Vue from "vue";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import CustomColorPicker from "@/AgentLayouts/Components/CustomColorPicker.vue";
export default {
  props: {
    states: {},
    my_modal: Object,
  },
  components: {
    VueElementLoading,
    CustomColorPicker,
  },
  data: () => ({
    loading: false,
    form: new Form({
      org_name: "",
      org_title: "",
      name: "",
      phone: "",
      email: "",
      address: "",
      referer: "",
      lga_id: "",
      state: "",
      sidecolor: "",
      headcolor: "",
      bodycolor: "",
    }),
    referrers: {},
    lgas: {},
    filter: {},
    getLgaLoading: false
  }),

  methods: {
    /////function to get selected color
    getSelectedColorSide(data) {
      this.form.sidecolor = data;
    },
    getSelectedColorHead(data) {
      this.form.headcolor = data;
    },
    getSelectedColorBody(data) {
      this.form.bodycolor = data;
    },
    async createAgent() {
      this.loading = true;

      this.form
        .post(this.$route("agent.agent.create"))
        .then(({ data }) => {
          //handle success
          this.loading = false;
          this.$swal(
            "Success",
            this.getMessage("agentCreatedSuccess"),
            "success"
          );
          this.$inertia.reload({
            method: "get",
            data: {},
            preserveState: false,
            preserveScroll: false,
            only: [],
          });
        })
        .catch(() => {
          //handle error
          this.loading = false;
          this.$swal("Error", this.getMessage("agentCreatedError"), "error");
        })
    },

    get_referer() {
      axios
        .get(this.$route("agent.agent.referer"))
        .then((res) => {
          this.referrers = res.data;
        })
        .catch((err) => {
          swal("Error! ", err.message, "danger");
        });
    },
    getLga() {
      this.getLgaLoading = true;
      axios
        .get(this.$route("app.lgas", this.form.state))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchLgaError"), "error");
        })
        .finally(() => {
          this.getLgaLoading = false;
        });
    },

    closeMe() {
      this.my_modal.hide("create-agent");
    },
  },

  mounted: function () {},
};
</script>

<style scoped>
</style>
