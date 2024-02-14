<template>
  <div class="main-card card">
    <VueElementLoading :active="CreateTenantLoading" spinner="line-scale" color="var(--primary)" />

    <form @submit.prevent="createTenant">
      <div class="card-body">
        <!-- Checks if the commission has been set for the agent -->
        <div v-if="$page.auth.user.commission == null" class="alert alert-danger">
          <h5>Commission is not set for your account yet. Kindly contact your referrer to settle this.</h5>
        </div>

        <!-- Checks if the agent has set bank account details -->
        <div
          v-if="$page.auth.user.account_number == null && $page.auth.user.bank_name == null && $page.auth.user.access_level > 1"
          class="alert alert-danger"
        >
          <h5>You are yet to set your bank details.Kindly go back to your profile to update and try again.</h5>
        </div>

        <div
          class="row"
          v-if="$page.auth.user.commission != null && $page.auth.user.bank_name != null || $page.auth.user.access_level == 1"
        >
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Institution Name</span>
              </div>
              <input type="text" class="form-control" v-model="form.tenant_name" required 
                :class="{ 'is-invalid': form.errors.has('tenant_name') }" name="tenant_name"
              />
              <has-error :form="form" field="tenant_name"></has-error>
            </div>
            <p style="color:red">{{validationError('tenant_name')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Institution Shortname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.tenant_short_name"
                required
                @keydown.space.prevent
                @change="removeSpecialChars(form.tenant_short_name)"
                :class="{ 'is-invalid': form.errors.has('tenant_short_name') }" name="tenant_short_name"
              />
              <has-error :form="form" field="tenant_short_name"></has-error>
            </div>
            <p style="color:red">{{validationError('tenant_short_name')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Institution Address</span>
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
                <span class="input-group-text">Administrator First Name</span>
              </div>
              <input type="text" class="form-control" v-model="form.admin_fname" required 
                :class="{ 'is-invalid': form.errors.has('admin_fname') }" name="admin_fname"
              />
              <has-error :form="form" field="admin_fname"></has-error>
            </div>
            <p style="color:red">{{validationError('admin_fname')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator Last Name</span>
              </div>
              <input type="text" class="form-control" v-model="form.admin_lname" required 
                :class="{ 'is-invalid': form.errors.has('admin_lname') }" name="admin_lname"
              />
              <has-error :form="form" field="admin_lname"></has-error>
            </div>
            <p style="color:red">{{validationError('admin_lname')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator Email</span>
              </div>
              <input
                type="email"
                class="form-control"
                v-model="form.admin_email"
                required
                :class="{ 'is-invalid': form.errors.has('admin_email') }" name="admin_email"
              />
              <has-error :form="form" field="admin_email"></has-error>
            </div>
            <p style="color:red">{{validationError('admin_email')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator Phone</span>
              </div>
              <input
                type="text"
                class="form-control"
                placeholder="(+234)-801-2345-678"
                v-mask="'(+###)-###-####-###'"
                v-model="form.admin_phone"
                required
                :class="{ 'is-invalid': form.errors.has('admin_phone') }" name="admin_phone"
              />
              <has-error :form="form" field="admin_phone"></has-error>
            </div>
            <p style="color:red">{{validationError('admin_phone')}}</p>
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
            <p style="color:red">{{validationError('state')}}</p>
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
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Module Type</span>
              </div>
              <select class="form-control custom-select" v-model="form.payModuleType">
                <option value="">-- Choose --</option>
                <option value="full">School Manager</option>
                <option value="mini">School Payment</option>
              </select>
            </div>
            <p style="color:red">{{validationError('payModuleType')}}</p>
          </div>
          <div class="col-sm-12">
            <CustomColorPicker
              v-on:selectedTenantColorSide="getSelectedColorSide($event)"
              v-on:selectedTenantColorHead="getSelectedColorHead($event)"
              v-on:selectedTenantColorBody="getSelectedColorBody($event)"
            />
          </div>
        </div>

        <div class="d-block text-right card-footer">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button
            v-if="$page.auth.user.commission != null && $page.auth.user.bank_name != null || $page.auth.user.access_level == 1"
            type="submit"
            class="btn btn-primary btn-sm"
          >Save</button>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import Vue from "vue";
import VueMask from "v-mask";
Vue.use(VueMask);
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import CustomColorPicker from "@/AgentLayouts/Components/CustomColorPicker.vue";
export default {
  props: {
    agent: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    CustomColorPicker
  },
  data: () => ({
    loading: false,
    getLgaLoading: false,
    CreateTenantLoading:false,
    form: new Form({
      tenant_name: "",
      tenant_short_name: "",
      admin_lname: "",
      admin_fname: "",
      admin_email: "",
      admin_phone: "",
      address: "",
      lga_id: "",
      id: "",
      sidecolor: "",
      headcolor: "",
      bodycolor: "",
      payModuleType: '',
    }),
    states: {},
    lgas: {},
    filter: {},
    current_agent: null,
    
    Loading: false
  }),
  mounted: function() {
    this.getAllState();
  },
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
    setCurrent(agent) {
      this.current_agent = agent;
    },
    getAllState() {
      this.loading = true;
      axios
        .get(this.$route("app.states"))
        .then(res => {
          this.states = res.data;
          // this.states= this.states.filter(el=>el.id !=27)
        })
        .catch(err => {
          swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    removeSpecialChars(data){
      this.form.tenant_short_name = data.replace(/[&\/\\#, +()$~%.'"`@:*?<>{}^]/g, '').toLowerCase()
    },
    async createTenant() {
      this.CreateTenantLoading = true;
        this.form
        .post(this.$route("agent.tenant.create"))
        .then(({ data }) => { 
          //handle success
          this.CreateTenantLoading = false;
          this.$swal(
              "Done",
              "School account created successfully. A welcome email has been sent to the Admin Email you submitted.",
              "success"
          );
          this.$inertia.reload({
            method: "get",
            data: {},
            preserveState: false,
            preserveScroll: false,
            only: []
          });
        })
        .catch(() => {
          //handle error
          this.$swal("Error", "Error Submiting Form ", "error");
          this.CreateTenantLoading = false;
        })
    },

    getLga() {
      this.getLgaLoading = true;
      axios
        .get(this.$route("app.lgas", this.form.state))
        .then(res => {
          this.lgas = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          this.getLgaLoading = false
        });
    },

    closeMe() {
      this.my_modal.hide("create-tenant");
    }
  }
};
</script>

<style scoped>
</style>
